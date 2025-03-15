<?php
if (!defined('ABSPATH')) exit;

if (!class_exists('Goat_User_migration')) :
    class Goat_User_migration {
        private $conn;
        private $conn2;
        private $fields;
        private $users = [];
        private $usersInfo = [];
        private $feedback = [];
        private $entries = [];
        private $winners = [];
        private $meta_keys = [];
        private $response = [];
        private $batch_size = 100; // Number of items to process per batch
        private $secret_key = '';

        public function __construct($db1_config, $db2_config, $fields, $secret_key = '') {
            $this->fields = $fields;
            $this->conn = $this->createConnection($db1_config['servername'], $db1_config['username'], $db1_config['password'], $db1_config['dbname']);
            $this->conn2 = $this->createConnection($db2_config['servername'], $db2_config['username'], $db2_config['password'], $db2_config['dbname']);
            $this->secret_key = $secret_key;

            require_once realpath(dirname(__FILE__) . '/../points/class-goat-sync.php');
            $this->sync = new Goat_sync();

            if (!class_exists('\Stripe\StripeClient')) {
                require_once realpath(dirname(__FILE__) . '/../../libs/stripe-php-14.6.0/init.php');
            }
        }

        private function createConnection($servername, $username, $password, $dbname) {
     
            $conn = new mysqli($servername, $username, $password, $dbname);
            // Check connection
            if ($conn->connect_error) {
                goat_raffles_log_error($servername . " Connection failed: " . $conn->connect_error);
                return null;
            }
        
            // Log all tables in the database
//             $sql = "SHOW TABLES";
//             $result = $conn->query($sql);
        
//             if ($result) {
//                 while ($row = $result->fetch_row()) {
//                     goat_raffles_log_error("Table: " . $row[0]);
//                 }
//                 $result->free();
//             } else {
//                 goat_raffles_log_error("Error fetching tables: " . $conn->error);
//             }
        
            return $conn;
        }

        public function executeBatch($type, $index) {
            $start = ($index - 1) * $this->batch_size;

            switch ($type) {
                case 'users':
                    $this->response[] = $this->getUsersInfo($start, $this->batch_size);
                    $this->response[] = $this->migrateUsers();
                    break;

                case 'feedback':
                    $this->response[] = $this->getFeedbackInfo($start, $this->batch_size);
                    $this->response[] = $this->migrateFeedback();
                    break;

                // case 'entries':
                //     $this->response[] = $this->getEntriesInfo($start, $this->batch_size);
                //     $this->response[] = $this->migrateEntries();
                //     break;

                case 'winners':
                    $this->response[] = $this->getWinnersInfo($start, 1);
                    $this->response[] = $this->migrateWinners();
                    break;

                case 'stripe':
                    $this->response[] = $this->getStripeData($start, $this->batch_size);
                    $this->response[] = $this->sendStripeRequest();
                    break;

                default:
                    $this->response[] = "Invalid type.";
                    break;
            }

            // If there is more data to process, schedule the next batch
            if (!in_array("No more items to process.", $this->response)) {
                wp_schedule_single_event(time(), 'goat_migration_batch', [$type, $index + 1]);
            }

            $this->closeConnections();
        }

        public function getStripeData($start, $limit) {
            $sql = "SELECT * FROM wp_usermeta WHERE meta_key = 'subscription_id' LIMIT $limit OFFSET $start";
            $result = $this->conn->query($sql);
            $this->stripeData = [];

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $this->stripeData[] = $row;
                }
            }
			goat_raffles_log_error(print_r($this->stripeData, true));
            return count($this->stripeData) > 0 ? "Successfully received Stripe data from database." : "No more Stripe data to process.";
        }

        // public function sendStripeRequest() {
        //     $stripe = new \Stripe\StripeClient($this->secret_key);
            
        //     foreach ($this->stripeData as $data) {
        //         $user_id = $data['user_id'];
        //         $subscription_id = $data['meta_value']; // Stripe subscription ID stored in metadata
                
        //         try {
        //             // Calculate entries received by the user
        //             $entries_count = $this->getUserEntriesCount($user_id);
        //             $tier_id = 25;
        //             if($entries === 3) {
        //                 $tier_id = 26;
        //             }
        //             if($entries === 7) {
        //                 $tier_id = 27;
        //             }

        //             $product = wc_get_product($tier_id);
                    
        //             // Update Stripe subscription with new metadata
        //             goat_raffles_log_error('subscription: ' . $subscription_id);
        //             $stripe->subscriptions->update(
        //                 $subscription_id,
        //                 [
        //                     'metadata' => [
        //                         'user_id' => $user_id,
        //                         'entries' => json_encode([$entries_count, $entries_count, $entries_count, $entries_count]),
        //                         'tier_id' => $tier_id,
        //                         'sync_id' => get_user_meta($user_id, '_sync_id', $restResponse['id']),
        //                         'points_per_purchase' => get_post_meta($product->get_id(), '_points_per_purchase', true)
        //                     ]
        //                 ]
        //             );
        //             goat_raffles_log_error("Stripe subscription updated successfully for user {$user_id}.");
        //         } catch (\Exception $e) {
        //             goat_raffles_log_error("Stripe migration error for user {$user_id}: " . $e->getMessage());
        //         }
        //     }
        //     return "Stripe data migrated successfully.";
        // }

        public function getSubscriptionRenewals($subscription_id) {
            $stripe = new \Stripe\StripeClient($this->secret_key);
            
            try {
                // Retrieve the subscription from Stripe
                $subscription = $stripe->subscriptions->retrieve($subscription_id);
        
                // Initialize the renewal count
                $renewals = 0;
        
                // Get all invoices related to the subscription
                $invoices = $stripe->invoices->all(['subscription' => $subscription_id]);
        
                // Count the number of renewals by checking how many invoices exist for this subscription
                foreach ($invoices->data as $invoice) {
                    // If the invoice is for a renewal, we count it
                    if ($invoice->status === 'paid') {
                        $renewals++;
                    }
                }
        
                return $renewals; // Returns the number of renewals
            } catch (\Exception $e) {
                goat_raffles_log_error("Error fetching subscription renewals for subscription {$subscription_id}: " . $e->getMessage());
                return 0;
            }
        }
        
        
        public function sendStripeRequest() {
            $stripe = new \Stripe\StripeClient($this->secret_key);
            \Stripe\Stripe::setApiKey($this->secret_key);
        
            foreach ($this->stripeData as $data) {
                $user_id = $data['user_id'];

                $subscription_id = $data['meta_value']; // Stripe subscription ID stored in metadata
        
                try {
                    // Retrieve the Stripe subscription details
                    $subscription = $stripe->subscriptions->retrieve($subscription_id, []);
					$customer = $subscription->customer;
        
                    // Assuming that the subscription has items, we'll get the first item and fetch its associated product
                    if (!empty($subscription->items->data[0]->price->product)) {
                        $productId = $subscription->items->data[0]->price->product;
                        $product = \Stripe\Product::retrieve($productId); // Fetch product details from Stripe
        
                        // Based on product title, determine the tier_id
                        $tier_id = 25; // Default tier_id
                        $entries = 1;
                        if (strpos(strtolower($product->name), 'master tier') !== false) {
                            $tier_id = 25;
                            $entries = 1;
                        } elseif (strpos(strtolower($product->name), 'legendary tier') !== false) {
                            $tier_id = 26;
                            $entries = 3;
                        } elseif (strpos(strtolower($product->name), 'goat tier') !== false) {
                            $tier_id = 27;
                            $entries = 7;
                        }

                        // update_user_meta($user_id, '_tier_id', $tier_id);
        
                        // Get the WooCommerce product associated with the tier_id
                        $product_wc = wc_get_product($tier_id);
                        // $renewals = $this->getSubscriptionRenewals($subscription_id);

                        // goat_raffles_log_error('renewals: ' . $renewals);
                        // update_post_meta($user_id, '_raffles_interval', $renewals);
                        // update_post_meta($user_id, '_raffles_entries', $entries * $renewals);
                        // Update Stripe subscription with new metadata
                   
                        $paymentMethod = $stripe->customers->allPaymentMethods($customer, ['limit' => 1]);
						$paymentMethodId = $paymentMethod->data[0]->id;
						if($paymentMethodId) {
							// goat_raffles_log_error('stripe received payment method:' . $paymentMethodId);
							update_user_meta($user_id, '_stripe_payment_method', $paymentMethodId);
						}


                        // goat_raffles_log_error('subscription: ' . $subscription_id);
                        $stripe->subscriptions->update(
                            $subscription_id,
                            [
                                'metadata' => [
                                    'entries' => json_encode([$entries,$entries,$entries,$entries,$entries,$entries,$entries,$entries,$entries,$entries]),
                                    'entries_quan' => $entries,
                                    'user_id' => $user_id,
                                    'tier_id' => $tier_id,
                                    'sync_id' => get_user_meta($user_id, '_sync_id', true), // Corrected get_user_meta usage
                                    'points_per_purchase' => get_post_meta($product_wc->get_id(), '_points_per_purchase', true)
                                ]
                            ]
                        );
						
                        // goat_raffles_log_error("Stripe subscription updated successfully for user {$user_id}.");
                    }
                } catch (\Exception $e) {
                    update_user_meta($user_id, '_raffles_entries', 0);
                    update_user_meta($user_id, '_tier_id', '');
                    goat_raffles_log_error("Stripe migration error for user {$user_id}: " . $e->getMessage());
                }
            }
            return "Stripe data migrated successfully.";
        }
        

        // public function getUserEntriesCount($user_id) {
        //     // Initialize the entries count
        //     $entries_count = 0;
        
        //     // Get total number of subscription plans from Database 1
        //     $sqlTotalPlans = "SELECT COUNT(*) AS total_plans FROM wp_options WHERE option_name LIKE '%subscription_name_%'";
        //     $resultTotalPlans = $this->conn->query($sqlTotalPlans);
        
        //     if ($resultTotalPlans->num_rows > 0) {
        //         $total_plans = $resultTotalPlans->fetch_assoc()['total_plans'];
        
        //         // Iterate through all subscription plans
        //         for ($i = 1; $i <= $total_plans; $i++) {
        //             // Fetch the number of renewals for the user for the current plan
        //             $sqlRenewals = "SELECT meta_value FROM wp_usermeta WHERE user_id = ? AND meta_key = ?";
        //             $stmtRenewals = $this->conn->prepare($sqlRenewals);
        //             $meta_key = "plan_renewals_{$i}";
        //             $stmtRenewals->bind_param("is", $user_id, $meta_key);
        //             $stmtRenewals->execute();
        //             $resultRenewals = $stmtRenewals->get_result();
        //             $renewals = ($resultRenewals->num_rows > 0) ? (int)$resultRenewals->fetch_assoc()['meta_value'] : 0;
        //             goat_raffles_log_error('renewals for ' . $user_id . ' :' . print_r($resultRenewals->fetch_assoc(), true));
        //             $stmtRenewals->close();
        
        //             // Fetch the number of entries per plan from Database 1
        //             $sqlEntries = "SELECT option_value FROM wp_options WHERE option_name = ?";
        //             $stmtEntries = $this->conn->prepare($sqlEntries);
        //             $option_name = "subscription_entries_{$i}";
        //             $stmtEntries->bind_param("s", $option_name);
        //             $stmtEntries->execute();
        //             $resultEntries = $stmtEntries->get_result();
        //             $entries_per_plan = ($resultEntries->num_rows > 0) ? (int)$resultEntries->fetch_assoc()['option_value'] : 0;
        //             goat_raffles_log_error('result entris ' . $user_id . ' :' . print_r($resultEntries->fetch_assoc(), true));
        //             $stmtEntries->close();
        
        //             // Calculate entries for the current plan
        //             $entries_count = $entries_per_plan;
        //             update_post_meta($user_id, '_raffles_interval', $renewals);
        //             update_post_meta($user_id, '_raffles_entries', $entries_count * $renewals);
        //         }
        //     }
        
        //     return $entries_count;
        // }
        

        public function migrateUsers() {
            // goat_raffles_log_error(print_r($this->usersInfo, true));
            // $tempUsers = [];
            foreach($this->usersInfo as $userInfo) {
                $stmt = $this->conn2->prepare("INSERT INTO wp_users (ID, user_login, user_pass, user_nicename, user_email, user_url, user_registered, user_activation_key, user_status, display_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                // print_r($userInfo);
                $stmt->bind_param("isssssssss", $userInfo['ID'], $userInfo['user_login'], $userInfo['user_pass'], $userInfo['user_nicename'], $userInfo['user_email'], $userInfo['user_url'], $userInfo['user_registered'], $userInfo['user_activation_key'], $userInfo['user_status'], $userInfo['display_name']);
                $stmt->execute();

                            // goat_raffles_log_error(print_r($userInfo, true));

                // $tempUsers[$userInfo['ID']] = $userInfo['user_email'];
            }
            foreach ($this->users as $user_id => $user_meta) {
                $stmt = $this->conn2->prepare(
                    "INSERT INTO wp_usermeta (umeta_id, user_id, meta_key, meta_value) VALUES (?, ?, ?, ?)"
                );
        
                $umeta_id = null; // Set to null for auto-increment if required
                $renewals = 0;
                $finalEntries = 0;
                $history = [];
                $tierId = '';
                $isSubscribed = false;
                foreach ($user_meta as $meta_key => $meta_value) {
                    // goat_raffles_log_error($meta_key);
                    if($meta_key === 'current_plan_id') {
                        $tierId = 25;
                        if($meta_value == 2) {
                            $tierId = 26;
                        } elseif ($meta_value == 3) {
                            $tierId = 27;
                        } 
                    }
                    if($meta_key === 'is_subscribed') {
                        if($meta_value == 1) {
                            $isSubscribed = true;
                        }
                    }
                    if(str_contains($meta_key, 'plan_renewals_') && $user_meta['subscription_id']) {
                        $renewals = (int) $meta_value;
                        $tier = (int) str_replace('plan_renewals_', '', $meta_key);
                        $entries = 1;
                        if($tier == 2) {
                            $entries = 3;
                        }
                        if($tier == 3) {
                            $entries = 7;
                        }

                        $history[$tier] = [
                            'renewals' => $renewals,
                            'entries' => $entries * $renewals,
                        ];
                    
                        
                        // goat_raffles_log_error('renewals for ' .  $user_id . ' : ' . $renewals);
                        // goat_raffles_log_error('tier for ' . $user_id . ' : ' . $tier);
                        // goat_raffles_log_error('entries' . $tier . ' for ' . $user_id . ' : ' . $entries);
                        // goat_raffles_log_error('renewals' . $tier . ' for ' . $user_id . ' : ' . $renewals);
        
                        // update_post_meta($user_id, '_raffles_interval', $renewals);
                        // update_post_meta($user_id, '_raffles_entries', $entries * $renewals);
                        // goat_raffles_log_error('dgdfgdrtg');

                        // Log and prepare parameters for '_raffles_entries'

                        $finalEntries += ($entries * $renewals);
                        // goat_raffles_log_error('dgdfgdrtg');
                    }
                    if (isset($this->fields[$meta_key])) {
                        $meta_key_real = $this->fields[$meta_key];
                        $stmt->bind_param("isss", $umeta_id, $user_id, $meta_key_real, $meta_value);
                        $stmt->execute();
                    }
                }

                // goat_raffles_log_error('renewals for ' .  $user_id . ' : ' . $renewals);
                // goat_raffles_log_error('tier for ' . $user_id . ' : ' . $tier);
                // goat_raffles_log_error('entries for ' . $user_id . ' : ' . $finalEntries);

                if($isSubscribed) {
                    $meta_key_interval = '_raffles_interval';
                    $stmt->bind_param("iiss", $umeta_id, $user_id, $meta_key_interval, $renewals);
                    $stmt->execute();

                    // Log and prepare parameters for '_raffles_entries'
                    $meta_key_entries = '_raffles_entries';
                    // $finalEntries += $entries * $renewals;
                    $stmt->bind_param("iiss", $umeta_id, $user_id, $meta_key_entries, $finalEntries);
                    $stmt->execute();

                    $history_key = '_raffles_history';
                    $rafflesHistory = json_encode($history);
                    $stmt->bind_param("iiss", $umeta_id, $user_id,  $history_key, $rafflesHistory);
                    $stmt->execute();


                    
                    if($tierId) {
                        $tier_key = '_tier_id';
                        $stmt->bind_param("iiss", $umeta_id, $user_id, $tier_key, $tierId);
                        $stmt->execute();
                    }
                } else {
                    update_user_meta($user_id, '_raffles_entries', 0);
                    update_user_meta($user_id, '_tier_id', '');
                }

            $sync_key = '_sync_id';
            $stmt->bind_param("iiss", $umeta_id, $user_id, $sync_key, $user_id);
            $stmt->execute();


                // foreach ($user_meta as $meta_key => $meta_value) {
                //     if (isset($this->fields[$meta_key])) {
                //         $meta_key_real = $this->fields[$meta_key];
                //     }
                // }

                $stmt->close();
            }
            return "Data inserted into the second database successfully.";
        }

        public function getUsersInfo($start, $limit) {
            $sqlUsers = "SELECT * FROM wp_users LIMIT $limit OFFSET $start";

            $resultUsers = $this->conn->query($sqlUsers);
            
            $this->usersInfo = [];
            $this->users = [];
            $ids = [];
            // 
            if ($resultUsers->num_rows > 0) {
                while ($row = $resultUsers->fetch_assoc()) {
                    $this->usersInfo[] = $row;
                    $ids[] = $row['ID'];
                }
            }
            $inStr = implode(', ', $ids);
            $sqlMeta = "SELECT user_id, meta_key, meta_value FROM wp_usermeta WHERE user_id IN ($inStr)";
            $resultMeta = $this->conn->query($sqlMeta);

            if ($resultMeta->num_rows > 0) {
                while ($row = $resultMeta->fetch_assoc()) {
                    $user_id = $row['user_id'];
                    $meta_key = $row['meta_key'];
                    $meta_value = $row['meta_value'];

                    // if (!isset($this->users[$user_id])) {
                        $this->users[$user_id][$meta_key] = $meta_value;
                    // }
                }
            }

            // goat_raffles_log_error(print_r($this->users, true));

            return count($this->usersInfo) > 0 ? "Batch loaded successfully." : "No more items to process.";
        }

        public function getFeedbackInfo($start, $limit) {
            $sql = "SELECT * FROM wp_cancel_feedback LIMIT $limit OFFSET $start";
            $result = $this->conn->query($sql);

            $this->feedback = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $this->feedback[] = $row;
                }
            }

            return count($this->feedback) > 0 ? "Batch loaded successfully." : "No more items to process.";
        }

        public function getEntriesInfo($start, $limit) {
            $sql = "SELECT * FROM wp_entries LIMIT $limit OFFSET $start";
            $result = $this->conn->query($sql);
        
            $this->entries = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $this->entries[] = $row;
                }
                return "Batch of entries retrieved successfully.";
            } else {
                return "No more entries to process.";
            }
        }

        // public function migrateEntries() {
        //     foreach ($this->entries as $entry) {
        //         $imageId = '';
        //         $winner_drawn = '';
        //         $draw_time = '';
        //         $raffle_title = '';
        
        //         // Fetch raffle post title
        //         $sqlRaffle = "SELECT post_title FROM wp_posts WHERE ID = ?";
        //         $stmt = $this->conn->prepare($sqlRaffle);
        //         $stmt->bind_param("i", $entry['raffle_id']);
        //         $stmt->execute();
        //         $resultRaffle = $stmt->get_result();
                
        //         if ($resultRaffle->num_rows > 0) {
        //             $raffle_title = $resultRaffle->fetch_assoc()['post_title'];
        //         }
        //         $stmt->close();
        //         $argsT = [
        //             'post_type' => 'goat_raffles',
        //             'post_status' => 'publish',
        //             'title' => $raffle_title,
        //             'posts_per_page' => 1
        //         ];
        //         $postsT = get_posts($argsT);
        //         $post_idT = !empty($postsT) ? $postsT[0]->ID : 0;
        //         if($post_idT !== 0) {
        //             continue;
        //         }
        
        
        //         // Fetch metadata
        //         $sqlMeta = "SELECT meta_key, meta_value FROM wp_postmeta WHERE post_id = ?";
        //         $stmtMeta = $this->conn->prepare($sqlMeta);
        //         $stmtMeta->bind_param("i", $entry['raffle_id']);
        //         $stmtMeta->execute();
        //         $resultMeta = $stmtMeta->get_result();

        //         if ($resultMeta->num_rows > 0) {
        //             while ($metaRow = $resultMeta->fetch_assoc()) {
        //                 if ($metaRow['meta_key'] === 'winner_drawn') {
        //                     $winner_drawn = $metaRow['meta_value'];
        //                 } elseif ($metaRow['meta_key'] === 'draw_time') {
        //                     $draw_time = $metaRow['meta_value'];
        //                 } elseif ($metaRow['meta_key'] === '_thumbnail_id') {
        //                     // Fetch image
        //                     $sqlImage = "SELECT guid FROM wp_posts WHERE ID = ?";
        //                     $stmtImage = $this->conn->prepare($sqlImage);
        //                     $stmtImage->bind_param("i", $metaRow['meta_value']);
        //                     $stmtImage->execute();
        //                     $resultImage = $stmtImage->get_result();
                            
        //                     if ($resultImage->num_rows > 0) {
        //                         $imageUrl = $resultImage->fetch_assoc()['guid'];
        //                         if ($post_idT === 0) {
        //                             $imageId = $this->uploadImage($imageUrl);
        //                         }
        //                     }
        //                     $stmtImage->close();
        //                 }
        //             }
        //         }
        //         $stmtMeta->close();
        
        //         // Format datetime
        //         $datetime_string = $winner_drawn . ' ' . $draw_time;
        //         $datetime = DateTime::createFromFormat('Ymd H:i:s', $datetime_string);
        //         $datetime_local_format = $datetime ? $datetime->format('Y-m-d\TH:i') : '';
        
        //         // Prepare post meta
        //         $gallery = [];
        //         if($imageId) {
        //             $gallery = [wp_get_attachment_url($imageId)];
        //         }

        //         $postMeta = [
        //             [
        //                 'key' => '_goat_gallery_gallery_data',
        //                 'value' => $gallery
        //             ],
        //             [
        //                 'key' => '_goat_is_winner_selected',
        //                 'value' => true
        //             ],
        //             [
        //                 'key' => '_goat_raffle_end_date',
        //                 'value' => $datetime_local_format
        //             ]
        //         ];
        
        //         // Insert or update post
        //         if ($post_idT === 0) {
        //             $new_post = [
        //                 'post_title' => $raffle_title,
        //                 'post_status' => 'publish',
        //                 'post_author' => wp_get_current_user()->ID,
        //                 'post_type' => 'goat_raffles'
        //             ];
        //             $post_id = wp_insert_post($new_post);
        //         }
        
        //         // Update metadata
        //         foreach ($postMeta as $meta) {
        //             update_post_meta($post_id, $meta['key'], $meta['value']);
        //         }
        //     }
        
        //     return "Entries migrated successfully.";
        // }        
        // public function migrateEntries() {
        //     // Prepare for batch retrievals to reduce DB load
        //     $raffle_ids = array_column($this->entries, 'raffle_id');
        
        //     // Step 1: Get all raffle titles in one query
        //     $placeholders = implode(',', array_fill(0, count($raffle_ids), '?'));
        //     $sqlRaffle = "SELECT ID, post_title FROM wp_posts WHERE ID IN ($placeholders)";
        //     $stmt = $this->conn->prepare($sqlRaffle);
        //     $stmt->bind_param(str_repeat('i', count($raffle_ids)), ...$raffle_ids);
        //     $stmt->execute();
        //     $resultRaffle = $stmt->get_result();
        //     $raffle_titles = [];
        //     while ($row = $resultRaffle->fetch_assoc()) {
        //         $raffle_titles[$row['ID']] = $row['post_title'];
        //     }
        //     $stmt->close();
        
        //     // Step 2: Get all meta for raffles in one query
        //     $sqlMeta = "SELECT post_id, meta_key, meta_value FROM wp_postmeta WHERE post_id IN ($placeholders)";
        //     $stmtMeta = $this->conn->prepare($sqlMeta);
        //     $stmtMeta->bind_param(str_repeat('i', count($raffle_ids)), ...$raffle_ids);
        //     $stmtMeta->execute();
        //     $resultMeta = $stmtMeta->get_result();
        //     $raffle_meta = [];
        //     while ($metaRow = $resultMeta->fetch_assoc()) {
        //         $raffle_meta[$metaRow['post_id']][] = $metaRow;
        //     }
        //     $stmtMeta->close();
        
        //     // Step 3: Process each entry
        //     goat_raffles_log_error(print_r($this->entries, true));
        //     foreach ($this->entries as $entry) {
        //         $raffle_id = $entry['raffle_id'];
        
        //         // Check if raffle post title is available
        //         if (!isset($raffle_titles[$raffle_id])) {
        //             continue; // Skip if raffle title is not available
        //         }
                
        //         $raffle_title = $raffle_titles[$raffle_id];
        
        //         // Check if the raffle post already exists
        //         $argsT = [
        //             'post_type' => 'goat_raffles',
        //             'post_status' => 'publish',
        //             'title' => $raffle_title,
        //             'posts_per_page' => 1
        //         ];
        //         $postsT = get_posts($argsT);
        //         $post_idT = !empty($postsT) ? $postsT[0]->ID : 0;
        
        //         // Skip if the raffle post already exists
        //         if ($post_idT !== 0) {
        //             continue;
        //         }
        
        //         // Get meta for the current raffle entry
        //         $metaData = isset($raffle_meta[$raffle_id]) ? $raffle_meta[$raffle_id] : [];
        //         $winner_drawn = '';
        //         $draw_time = '';
        //         $imageId = '';
        //         $prizeValue = '';

        //         foreach ($metaData as $metaRow) {
        //             if ($metaRow['meta_key'] === 'winner_drawn') {
        //                 $winner_drawn = $metaRow['meta_value'];
        //             } elseif ($metaRow['meta_key'] === 'draw_time') {
        //                 $draw_time = $metaRow['meta_value'];
        //             } elseif ($metaRow['meta_key'] === '_thumbnail_id') {
        //                 // Fetch image only if necessary
        //                 $imageId = $this->uploadImage($metaRow['meta_value']);
        //             } elseif ($metaRow['meta_key'] === 'prize_amount') {
        //                 // Fetch image only if necessary
        //                 $prizeValue = $metaRow['meta_value'];
        //             }
        //         }  
        
        //         // Skip if no winner drawn or draw time is available
        //         if (empty($winner_drawn) || empty($draw_time)) {
        //             continue;
        //         }
        
        //         // Format datetime
        //         $datetime_string = $winner_drawn . ' ' . $draw_time;
        //         $datetime = DateTime::createFromFormat('Ymd H:i:s', $datetime_string);
        //         $datetime_local_format = $datetime ? $datetime->format('Y-m-d\TH:i') : '';
        
        //         // Prepare post meta
        //         $gallery = [];
        //         if ($imageId) {
        //             $gallery = [wp_get_attachment_url($imageId)];
        //         }
        
        //         $postMeta = [
        //             [
        //                 'key' => '_goat_gallery_gallery_data',
        //                 'value' => $gallery
        //             ],
        //             [
        //                 'key' => '_goat_is_winner_selected',
        //                 'value' => true
        //             ],
        //             [
        //                 'key' => '_goat_raffle_end_date',
        //                 'value' => $datetime_local_format
        //             ],
        //             [
        //                 'key' => '_goat_valued_at',
        //                 'value' => $prizeValue
        //             ],
        //             [
        //                 'key' => '_goat_type',
        //                 'value' => 'major',
        //             ]
        //         ];
        
        //         // Insert or update post
        //         if ($post_idT === 0) {
        //             $new_post = [
        //                 'post_title' => $raffle_title,
        //                 'post_status' => 'publish',
        //                 'post_author' => wp_get_current_user()->ID,
        //                 'post_type' => 'goat_raffles'
        //             ];
        //             $post_id = wp_insert_post($new_post);
        //         }
        
        //         // Update metadata
        //         foreach ($postMeta as $meta) {
        //             update_post_meta($post_id, $meta['key'], $meta['value']);
        //         }
        //     }
        
        //     return "Entries migrated successfully.";
        // }
        

        public function uploadImage($imageUrl) {
            if (empty($imageUrl)) {
                goat_raffles_log_error("Missing image URL.");
                return '';
            }
        
            $upload_dir = wp_upload_dir();
            $image_data = @file_get_contents($imageUrl);
        
            if ($image_data === false) {
                goat_raffles_log_error("Failed to fetch image from URL: $imageUrl");
                return '';
            }
        
            $filename = basename($imageUrl);
            $file = wp_mkdir_p($upload_dir['path']) ? $upload_dir['path'] . '/' . $filename : $upload_dir['basedir'] . '/' . $filename;
        
            file_put_contents($file, $image_data);
        
            $wp_filetype = wp_check_filetype($filename, null);
            $attachment = [
                'post_mime_type' => $wp_filetype['type'],
                'post_title' => sanitize_file_name($filename),
                'post_content' => '',
                'post_status' => 'inherit'
            ];
        
            $attach_id = wp_insert_attachment($attachment, $file);
            require_once ABSPATH . 'wp-admin/includes/image.php';
            $attach_data = wp_generate_attachment_metadata($attach_id, $file);
            wp_update_attachment_metadata($attach_id, $attach_data);
        
            return $attach_id;
        }

        public function getWinnersInfo($start, $limit) {
            // Fetch posts of type 'previous_winners' with pagination
            $sql = "SELECT * FROM wp_posts WHERE post_type = 'previous_winners' LIMIT $limit OFFSET $start";
            $stmt = $this->conn->prepare($sql);
            // $stmt->bind_param("ii", $start, $limit);
            $stmt->execute();
            $result = $stmt->get_result();
        
            $this->winners = []; // Reset winners array
        
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $meta = [];
                    
                    // Fetch postmeta for the current post
                    $sqlMeta = "SELECT meta_key, meta_value FROM wp_postmeta WHERE post_id = ?";
                    $stmtMeta = $this->conn->prepare($sqlMeta);
                    $stmtMeta->bind_param("i", $row['ID']);
                    $stmtMeta->execute();
                    $postmetaResult = $stmtMeta->get_result();
        
                    if ($postmetaResult->num_rows > 0) {
                        while ($metaRow = $postmetaResult->fetch_assoc()) {
                            $meta[$metaRow['meta_key']] = $metaRow['meta_value'];
                        }
                    }
        
                    $stmtMeta->close();
        
                    // Store winner details
                    $this->winners[$row['ID']] = [
                        'post_info' => $row,
                        'meta' => $meta,
                    ];
                }
        
                $stmt->close();
                return "Batch of winners retrieved successfully.";
            } else {
                $stmt->close();
                return "No more winners to process.";
            }
        }

        public function migrateFeedback() {
            foreach ($this->feedback as $i => $feedback) {
                $user = new WP_User($feedback['user_id']); 

                $new_post = [
                    'post_title' => ($user->first_name ? $user->first_name . ' ' . $user->last_name : $feedback['feedback']),
                    'post_content' => $feedback['reason'] . '<br>' . $feedback['other_reason'],
                    'post_status' => 'publish',
                    'post_date' => $feedback['created_at'],
                    'post_author' => wp_get_current_user()->ID,
                    'post_type' => 'goat_feedback',
                    'meta_input' => [
                        [
                            'key' => 'user_id',
                            'value' => $feedback['user_id']
                        ]
                    ],
                ];
                $post_id = wp_insert_post($new_post);
            }

            return "Data inserted into the second database successfully.";
        }

        public function getImageUrlById($thumbnailId) {
            $imageUrl = '';
        
            // Query to get the image URL by thumbnail ID
            $sqlImage = 'SELECT guid FROM wp_posts WHERE ID = ? AND post_type = "attachment"';
            $stmtImage = $this->conn->prepare($sqlImage);
            $stmtImage->bind_param("s", $thumbnailId);
            $stmtImage->execute();
            $resultImage = $stmtImage->get_result();
        
            if ($resultImage->num_rows > 0) {
                $imageUrl = $resultImage->fetch_assoc()['guid'];
            }
        
            $stmtImage->close();
            return $imageUrl;
        }
        
        
        public function migrateWinners() {
            // goat_raffles_log_error(print_r($this->winners, true));
            foreach ($this->winners as $winner) {
                $imageId = '';
        
                // Upload thumbnail image if it exists
                if (!empty($winner['meta']['_thumbnail_id'])) {
                    $sqlImage = 'SELECT guid FROM wp_posts WHERE ID = ?';
                    $stmtImage = $this->conn->prepare($sqlImage);
                    $stmtImage->bind_param("i", $winner['meta']['_thumbnail_id']);
                    $stmtImage->execute();
                    $resultImage = $stmtImage->get_result();
        
                    if ($resultImage->num_rows > 0) {
                        $imageUrl = $resultImage->fetch_assoc()['guid'];
                        $imageId = $this->uploadImage($imageUrl);
                    }
                    $stmtImage->close();
                }

                // goat_raffles_log_error('image:' . $imageId);

     
                // $sqlRaffle = 'SELECT ID FROM wp_posts WHERE post_title = ?';
                // $stmtRaffle = $this->conn->prepare($sqlRaffle);
                // // error_log($winner['meta']['raffle']);
                // $stmtRaffle->bind_param("s", $winner['meta']['raffle']);
                // $stmtRaffle->execute();
                // $resultRaffle = $stmtRaffle->get_result();
                // $raffleId = 0;
                // // goat_raffles_log_error(print_r($winner['meta']['raffle'], true));
    
                // if ($resultRaffle->num_rows > 0) {
                    // goat_raffles_log_error(print_r($winner['meta']['raffle'], true));
                    // goat_raffles_log_error(print_r($resultRaffle->fetch_assoc(), true));
                    // $raffleId = $resultRaffle->fetch_assoc()['ID'];
                // }
                // $stmtRaffle->close();

                // $metaData = [];
                   // Fetch postmeta for the current post
                //    $sqlMeta = "SELECT meta_key, meta_value FROM wp_postmeta WHERE post_id = ?";
                //    $stmtMeta = $this->conn->prepare($sqlMeta);
                //    $stmtMeta->bind_param("s", $raffleId);
                //    $stmtMeta->execute();
                //    $postmetaResult = $stmtMeta->get_result();
       
                //    goat_raffles_log_error('info' . $raffleId  . ':' . $sqlMeta);
                //    if ($postmetaResult->num_rows > 0) {
                //        while ($metaRow = $postmetaResult->fetch_assoc()) {
                //         $metaData[] = 
                //            [
                //             'meta_key' => $metaRow['meta_key'],
                //             'meta_value' => $metaRow['meta_value']
                //            ];
                //        }
                //    }
       
                //    $stmtMeta->close();

                   // Get meta for the current raffle entry
                // $winner_drawn = '';
                // $draw_time = '';
                // $imageIdRaffle = '';
        
                // goat_raffles_log_error(print_r($metaData, true));
                // error_log(print_r($metaData, true));
                // foreach ($metaData as $metaRow) {
                //     if ($metaRow['meta_key'] === 'winner_drawn') {
                //         $winner_drawn = $metaRow['meta_value'];
                //     } elseif ($metaRow['meta_key'] === 'draw_time') {
                //         $draw_time = $metaRow['meta_value'];
                //     } elseif ($metaRow['meta_key'] === '_thumbnail_id') {
                //         // Fetch image only if necessary
          
                //             $imageUrl = $this->getImageUrlById($metaRow['meta_value']);
                //             if (!empty($imageUrl)) {
                //                 $imageIdRaffle = $this->uploadImage($imageUrl);
                //             }
                       
                        
                //         // $imageId = $this->uploadImage($metaRow['meta_value']);
                //     }
                // }
        
                // Skip if no winner drawn or draw time is available
                // if (empty($winner_drawn) || empty($draw_time)) {
                //     continue;
                // }
        
                // Format datetime
                // $datetime_string = $winner_drawn . ' ' . $draw_time;
                // $datetime = DateTime::createFromFormat('Ymd H:i:s', $datetime_string);
                // $datetime_local_format = $datetime ? $datetime->format('Y-m-d\TH:i') : '';
        
                // Prepare post meta
                // $gallery = [];
                // if ($imageIdRaffle) {
                //     $gallery = [wp_get_attachment_url($imageIdRaffle)];
                // }
        
                // $postMeta = [
                //     [
                //         'key' => '_goat_gallery_gallery_data',
                //         'value' => $gallery
                //     ],
                //     [
                //         'key' => '_goat_is_winner_selected',
                //         'value' => true
                //     ],
                //     [
                //         'key' => '_goat_raffle_end_date',
                //         'value' => $datetime_local_format
                //     ],
                //     [
                //         'key' => '_goat_type',
                //         'value' => 'major',
                //     ]
                // ];
        
                    $new_raffle = [
                        'post_title' => $winner['meta']['raffle'],
                        'post_status' => 'publish',
                        'post_author' => wp_get_current_user()->ID,
                        'post_type' => 'goat_raffles'
                    ];
                    $raffle_id = wp_insert_post($new_raffle);
                    update_post_meta($raffle_id, '_goat_is_winner_selected', true);
                    update_post_meta($raffle_id, '_goat_type', 'major');
        
                    // Update metadata
                    // foreach ($postMeta as $meta) {
                    //     update_post_meta($raffle_id, $meta['key'], $meta['value']);
                    // }

        
                // Check if the raffle already exists
                // $args = [
                //     'post_type' => 'goat_raffles',
                //     'post_status' => 'publish',
                //     'title' => $raffle_title,
                //     'posts_per_page' => 1,
                // ];
                // $posts = get_posts($args);
                // $raffle_id = !empty($posts) ? $posts[0]->ID : 0;
        
                // Prepare metadata for the new winner post
                $postMeta = [
                    [
                        'key' => '_winner_img',
                        'value' => $imageId
                    ],
                    [
                        'key' => '_entry_number',
                        'value' => $winner['meta']['entry_number'] ?? ''
                    ],
                    [
                        'key' => '_winner_name',
                        'value' => $winner['post_info']['post_title'] ?? ''
                    ],
                    [
                        'key' => '_raffle_id',
                        'value' => $raffle_id
                    ],
                    [
                        'key' => '_winner_id',
                        'value' => $winner['meta']['participant'] ?? ''
                    ]
                ];
        
                // Insert new post for the winner
                $new_post = [
                    'post_title' => 'Winner: ' . ($winner['post_info']['post_title'] ?? 'Unknown'),
                    'post_status' => 'publish',
                    'post_author' => wp_get_current_user()->ID,
                    'post_type' => 'previous_winners',
                ];
                $post_id = wp_insert_post($new_post);
        
                // Add metadata to the new post
                foreach ($postMeta as $meta) {
                    if (!empty($meta['value'])) {
                        update_post_meta($post_id, $meta['key'], $meta['value']);
                    }
                }
            }
        
            return "Winners migrated successfully.";
        }

        private function closeConnections() {
            $this->conn->close();
            $this->conn2->close();
        }
    }
endif;

add_action('goat_migration_batch', function ($type, $index) {
    $db1_config = [
        'servername' => DB_MIGRATION_HOST,
        'username' => DB_MIGRATION_USER,
        'password' => DB_MIGRATION_PASSWORD,
        'dbname' => DB_MIGRATION_NAME
    ];

    $db2_config = [
        'servername' => DB_HOST,
        'username' => DB_USER,
        'password' => DB_PASSWORD,
        'dbname' => DB_NAME
    ];

    $fields = [
        "nickname" => "nickname",
        "first_name" => "first_name",
        "last_name" => "last_name",
        "phone" => "billing_phone",
        "address" => "billing_address",
        "city" => "billing_city",
        "state_id" => "billing_state",
        "country_id" => "billing_country",
        "postcode" => "billing_postcode",
        "customer_id" => "_stripe_customer_id",
        "subscription_id" => "_goat_subscription_active",
        "is_subscribed" => "is_subscribed",
        "start_date" => "start_date",
        "renewal_date" => "renewal_date",
        "invoice_id" => "invoice_id",
        "wp_capabilities" => "wp_capabilities",
        "wp_user_level" => "wp_user_level",
        // Add other fields...
    ];

    $migration = new Goat_User_Migration($db1_config, $db2_config, $fields, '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');
    $migration->executeBatch($type, $index);
}, 10, 2);