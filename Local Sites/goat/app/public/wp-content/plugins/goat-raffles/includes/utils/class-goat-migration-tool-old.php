<?php
    if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

    if( ! class_exists('Goat_User_migration') ) :
    class Goat_User_migration {
        private $conn;
        private $conn2;
        private $fields;
        private $users = [];
        private $usersInfo = [];
        private $feedback = [];
        private $meta_keys = [];
        private $response = [];
        private $entries = [];
        private $secret_key = '';

        // Constructor to initialize fields and database connections
        public function __construct($db1_config, $db2_config, $fields, $secret_key = '') {
            $this->fields = $fields;
            $this->conn = $this->createConnection($db1_config['servername'], $db1_config['username'], $db1_config['password'], $db1_config['dbname']);
            $this->conn2 = $this->createConnection($db2_config['servername'], $db2_config['username'], $db2_config['password'], $db2_config['dbname']);
            $this->secret_key = $secret_key;

            require_once realpath(dirname(__FILE__) . '/../points/class-goat-sync.php');
            $this->sync = new Goat_sync();

            // Stripe SDK
            // if (!class_exists('\Stripe\Stripe')) {
            //     require_once realpath(dirname(__FILE__) . '/../../libs/stripe-php-14.6.0/init.php');
            // }
        }

        // Function to create and check database connection
        private function createConnection($servername, $username, $password, $dbname) {
            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            return $conn;
        }

        // Function to send a request to Stripe (stub for now)
        private function sendStripeRequest() {
            // \Stripe\Stripe::setApiKey($this->secret_key);
            $stripe = new \Stripe\StripeClient($this->secret_key);
            
            // $i = 0;
            foreach ($this->users as $user_id => $user_meta) {  
                $restResponse = $this->sync->custom_rest_create_user([
                    'username' => $userObj->user_login,
                    'email'    => $input->fields->billing_email,
                    'password' => $password,
                    'first_name' => $input->fields->billing_first_name,
                    'last_name' =>$input->fields->billing_last_name,
                    'meta' => $user_meta
                ]);
                if($restResponse) {
                    update_user_meta($user_id, '_sync_id', $restResponse['id']);
                }

                foreach ($user_meta as $meta_key => $meta_value) {
                    if($meta_key === 'subscription_id') {
                        try {
                            $stripe->subscriptions->update(
                                $meta_value,
                                [
                                    'metadata' => [
                                        'user_id' => $user_id,
                                        'entries' => [],
                                        'tier_id' => '',
                                        'sync_id' => $restResponse['id'],
                                        'points_per_purchase' => get_post_meta($orderProduct->get_id(), '_points_per_purchase', true)
                                    ]
                                ]
                              );
                              goat_raffles_log_error('Stripe migration successfull: ' . $meta_value);
                        } catch(Exception $e) {
                            goat_raffles_log_error('Stripe migration tool Error: ' . $e->getMessage());
                            // exit();
                        }
                    }
                }
            }
        }

        // Function to retrieve users' information and store it
        public function getUsersInfo($index) {
            $sqlUsers = "SELECT * FROM SERVMASK_PREFIX_users";
            $sql = "SELECT user_id, meta_key, meta_value FROM SERVMASK_PREFIX_usermeta";
            $result = $this->conn->query($sql);
            $resultUsers = $this->conn->query($sqlUsers);
            // $i = 0;
            
            if ($result->num_rows > 0 && $resultUsers->num_rows > 0) {
                while ($row = $resultUsers->fetch_assoc()) {
                    // if($i === $index || $index === -1) {
                        $this->usersInfo[] = $row;
                    // }
                    // $i++;
                }
                // $i = 0;
                while ($row = $result->fetch_assoc()) {
                    $user_id = $row['user_id'];
                    $meta_key = $row['meta_key'];
                    $meta_value = $row['meta_value'];

                    // Collect unique meta_keys
                    if (!in_array($meta_key, $this->meta_keys)) {
                        $this->meta_keys[] = $meta_key;
                    }

                    // Store user meta data
                    // if($i === $index || $index === -1) {
                    $this->users[$user_id][$meta_key] = $meta_value;
                    // }
                    // $i++;
                }
                return "Successfully received users from database.";
            } else {
                return "0 results";
            }
        }

        // Function to migrate user meta data to second database
        public function migrateUsers() {
            foreach($this->usersInfo as $userInfo) {
                $stmt = $this->conn2->prepare("INSERT INTO wp_users (ID, user_login, user_pass, user_nicename, user_email, user_url, user_registered, user_activation_key, user_status, display_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                // print_r($userInfo);
                $stmt->bind_param("isssssssss", $userInfo['ID'], $userInfo['user_login'], $userInfo['user_pass'], $userInfo['user_nicename'], $userInfo['user_email'], $userInfo['user_url'], $userInfo['user_registered'], $userInfo['user_activation_key'], $userInfo['user_status'], $userInfo['display_name']);
                $stmt->execute();
            }
            foreach ($this->users as $user_id => $user_meta) {
                $stmt = $this->conn2->prepare("INSERT INTO wp_usermeta (user_id, meta_key, meta_value) VALUES (?, ?, ?)");


                foreach ($user_meta as $meta_key => $meta_value) {
                    if (isset($this->fields[$meta_key])) {
                        $meta_key_real = $this->fields[$meta_key];
                        $stmt->bind_param("iss", $user_id, $meta_key_real, $meta_value);
                        $stmt->execute();
                    }
                }

                foreach ($user_meta as $meta_key => $meta_value) {
                    if (isset($this->fields[$meta_key])) {
                        $meta_key_real = $this->fields[$meta_key];
                    }
                }

                $stmt->close();
            }
            return "Data inserted into the second database successfully.";
        }

        // Function to retrieve feedback information (stub)
        public function getFeedbackInfo() {
            $sql = "SELECT * FROM SERVMASK_PREFIX_cancel_feedback";
            $result = $this->conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $this->feedback[] = $row;
                }
                return "Successfully received feedbacks from database.";
            } else {
                return "0 results";
            }
        }

        // Function to migrate feedback data to second database (stub)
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

        public function getWinnersInfo() {
            $sql = "SELECT * FROM SERVMASK_PREFIX_posts";
            $result = $this->conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    if($row['post_type'] !== 'previous_winners') continue;

                    $meta = [];
                    $sql = "SELECT * FROM SERVMASK_PREFIX_postmeta WHERE post_id=" . $row['ID'];
                    $postmetaResult = $this->conn->query($sql);
                    if ($postmetaResult->num_rows > 0) {
                        while ($metaRow = $postmetaResult->fetch_assoc()) {
                            $meta[$metaRow['meta_key']] = $metaRow['meta_value'];
                        }
                    }

                    $this->winners[$row['ID']] = [
                        'post_info' => $row,
                        'meta' => $meta,
                    ];
                }

                return "Successfully received winners from database.";
            } else {
                return "0 results";
            }
        }

        public function uploadImage($imageUrl) {
            $upload_dir = wp_upload_dir();

            $image_data = file_get_contents($imageUrl);

            $filename = basename($imageUrl);

            if ( wp_mkdir_p( $upload_dir['path'] ) ) {
            $file = $upload_dir['path'] . '/' . $filename;
            }
            else {
            $file = $upload_dir['basedir'] . '/' . $filename;
            }

            file_put_contents( $file, $image_data );

            $wp_filetype = wp_check_filetype( $filename, null );

            $attachment = array(
            'post_mime_type' => $wp_filetype['type'],
            'post_title' => sanitize_file_name( $filename ),
            'post_content' => '',
            'post_status' => 'inherit'
            );

            $attach_id = wp_insert_attachment( $attachment, $file );
            require_once( ABSPATH . 'wp-admin/includes/image.php' );
            $attach_data = wp_generate_attachment_metadata( $attach_id, $file );
            wp_update_attachment_metadata( $attach_id, $attach_data );
            return $attach_id;
        }

        public function migrateWinners() {
            foreach($this->winners as $winner) {
                $img = $winner['meta']['_thumbnail_id'];

                $sql = "SELECT * FROM SERVMASK_PREFIX_posts WHERE ID=" . $img;
                $result = $this->conn->query($sql);
    
                $imageId = '';
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $imageId = $this->uploadImage($row['guid']);
                    }
                }

                $raffle_title = '';

                foreach($this->entries as $entry) {
                    if($entry['entry'] === $winner['meta']['entry_number']) {
                        $sqlRaffle = "SELECT * FROM SERVMASK_PREFIX_posts WHERE ID=" . $entry['raffle_id'];
                        $resultRaffle = $this->conn->query($sqlRaffle);
            
                        if ($resultRaffle->num_rows > 0) {
                            while ($row = $resultRaffle->fetch_assoc()) {
                                $raffle_title = $row['post_title'];
                            }
                        }
                    }
                }

                $args = array(
                    'post_type'   => 'goat_raffles', // or specify the post type if needed
                    'post_status' => 'publish', // you can limit to 'publish' if needed
                    'title'       => $raffle_title,
                    'posts_per_page' => 1,
                );
            
                // Query posts with the provided title
                $posts = get_posts($args);
                $raffle_id = 0;

                if(!empty($posts)) {
                    $raffle_id = $posts[0]->ID;
                }

                $postMeta = [
                        [
                            'key' => '_winner_img',
                            'value' => $imageId
                        ],
                        [
                            'key' => '_entry_number',
                            'value' => $winner['meta']['entry_number']
                        ],
                        [
                            'key' =>  '_winner_name',
                            'value' => $winner['post_info']['post_title']
                        ],
                        [
                            'key' => '_raffle_id',
                            'value' => $raffle_id
                        ],
                        [
                            'key' => '_winner_id',
                            'value' => $winner['meta']['participant']
                        ]
                ];
                    $new_post = [
                            'post_title' => 'Winner: ' . $winner['post_info']['post_title'],
                            'post_status' => 'publish',
                            'post_author' => wp_get_current_user()->ID,
                            'post_type' => 'previous_winners',
                        ];

                        $post_id = wp_insert_post($new_post);
                        foreach($postMeta as $meta) {
                            update_post_meta($post_id, $meta['key'], $meta['value']);
                        }
            }
            return "Data inserted into the second database successfully.";
        }

        // Function to close database connections
        public function closeConnections() {
            $this->conn->close();
            $this->conn2->close();
        }

        public function getEntriesInfo() {
            $sql = "SELECT * FROM SERVMASK_PREFIX_entries";
            $result = $this->conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $this->entries[] = $row;
                }
                return "Successfully received entries from database.";
            } else {
                return "0 results";
            }
        }

        public function migrateEntries() {    
            foreach($this->entries as $entry) {
                $imageId = '';
                $winner_drawn = ''; // YYYYMMDD format
                $draw_time = ''; // HH:MM format

                $sqlRaffle = "SELECT * FROM SERVMASK_PREFIX_posts WHERE ID=" . $entry['raffle_id'];
                $resultRaffle = $this->conn->query($sqlRaffle);
    
                $raffle_title = '';
                if ($resultRaffle->num_rows > 0) {
                    while ($row = $resultRaffle->fetch_assoc()) {
                        $raffle_title = $row['post_title'];
                    }
                }

                $args = array(
                    'post_type'   => 'goat_raffles', // or specify the post type if needed
                    'post_status' => 'publish', // you can limit to 'publish' if needed
                    'title'       => $raffle_title,
                    'posts_per_page' => 1,
                );
            
                // Query posts with the provided title
                $posts = get_posts($args);

                $sql = "SELECT * FROM SERVMASK_PREFIX_postmeta WHERE post_id=" . $entry['raffle_id'];
                $result = $this->conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                    if($row['meta_key'] === 'winner_drawn') {
                        $winner_drawn = $row['meta_value'];
                    }

                    if($row['meta_key'] === 'draw_time') {
                        $draw_time = $row['meta_value'];
                    }

                    if($row['meta_key'] === '_thumbnail_id') {
                        $sqlImage = "SELECT * FROM SERVMASK_PREFIX_posts WHERE ID=" . $row['meta_value'];
                        $imageResult = $this->conn->query($sqlImage);

                        if ($imageResult->num_rows > 0 && empty($posts)) {
                            while ($row = $imageResult->fetch_assoc()) {
                                $imageId = $this->uploadImage($row['guid']);
                            }
                        }
                    }

                }
            }

            $datetime_string = $winner_drawn . ' ' . $draw_time;
            $datetime = DateTime::createFromFormat('Ymd H:i:s', $datetime_string);
            $datetime_local_format = $datetime->format('Y-m-d\TH:i');

            $postMeta = [
                [
                    'key' => '_goat_gallery_gallery_data',
                    'value' =>[wp_get_attachment_url($imageId)],
                ],
                [
                    'key' => '_goat_is_winner_selected',
                    'value' => true
                ],
                [
                    'key' => '_goat_raffle_end_date',
                    'value' => $datetime_local_format
                ],
            ];

            $post_id = 0;

            if(!empty($posts)) {
                $post_id = $posts[0]->ID;
            } else {
                $new_post = [
                    'post_title' => $raffle_title,
                    'post_status' => 'publish',
                    'post_author' => wp_get_current_user()->ID,
                    'post_type' => 'goat_raffles',
                ];

                $post_id = wp_insert_post($new_post);
                foreach($postMeta as $meta) {
                    update_post_meta($post_id, $meta['key'], $meta['value']);
                }
            }

            // $users = get_post_meta($post_id, '_goat_raffle_users', true);
            // if($users){
            //     array_push($users, [
            //         'id' => $entry['user_id'],
            //         'entries' => 1,
            //         'is_public' => false,
            //         'entry_code' => $entry['entry'],
            //     ]);
            // } else {
            //     $users = [[
            //         'id' => $entry['user_id'],
            //         'entries' => 1,
            //         'is_public' => false,
            //         'entry_code' => $entry['entry'],
            //     ]];
            // }

            // update_post_meta($post_id, '_goat_raffle_users', $users);
            }

            return "Data inserted into the second database successfully.";
        }

        // Function to execute the migration process
        public function executeMigration($index) {
            $this->response[] = $this->getUsersInfo($index);
            $this->response[] = $this->migrateUsers();
            // $this->response[] = $this->getFeedbackInfo();
            // $this->response[] = $this->migrateFeedback();
            // $this->response[] = $this->getWinnersInfo();
            // $this->response[] = $this->migrateWinners();
            // $this->response[] = $this->getEntriesInfo();
            // $this->response[] = $this->migrateEntries();

            // Display the responses
            foreach ($this->response as $info) {
                echo '<div style="padding: 10px; border-radius: 10px; width: 400px; border: 1px solid #000; margin-bottom: 10px">' . $info . '</div>';
            }

            // Close connections at the end
            $this->closeConnections();
        }
        public function executeFeedbackMigration() {
            // $this->response[] = $this->getUsersInfo();
            // $this->response[] = $this->migrateUsers();
            $this->response[] = $this->getFeedbackInfo();
            $this->response[] = $this->migrateFeedback();
            // $this->response[] = $this->getWinnersInfo();
            // $this->response[] = $this->migrateWinners();
            // $this->response[] = $this->getEntriesInfo();
            // $this->response[] = $this->migrateEntries();

            // Display the responses
            foreach ($this->response as $info) {
                echo '<div style="padding: 10px; border-radius: 10px; width: 400px; border: 1px solid #000; margin-bottom: 10px">' . $info . '</div>';
            }

            // Close connections at the end
            $this->closeConnections();
        }

        public function executeWinnersMigration() {
            // $this->response[] = $this->getUsersInfo();
            // $this->response[] = $this->migrateUsers();
            // $this->response[] = $this->getFeedbackInfo();
            // $this->response[] = $this->migrateFeedback();
            $this->response[] = $this->getWinnersInfo();
            $this->response[] = $this->migrateWinners();
            // $this->response[] = $this->getEntriesInfo();
            // $this->response[] = $this->migrateEntries();

            // Display the responses
            foreach ($this->response as $info) {
                echo '<div style="padding: 10px; border-radius: 10px; width: 400px; border: 1px solid #000; margin-bottom: 10px">' . $info . '</div>';
            }

            // Close connections at the end
            $this->closeConnections();
        }

        public function executeEntriesMigration() {
            // $this->response[] = $this->getUsersInfo();
            // $this->response[] = $this->migrateUsers();
            // $this->response[] = $this->getFeedbackInfo();
            // $this->response[] = $this->migrateFeedback();
            // $this->response[] = $this->getWinnersInfo();
            // $this->response[] = $this->migrateWinners();
            $this->response[] = $this->getEntriesInfo();
            $this->response[] = $this->migrateEntries();

            // Display the responses
            foreach ($this->response as $info) {
                echo '<div style="padding: 10px; border-radius: 10px; width: 400px; border: 1px solid #000; margin-bottom: 10px">' . $info . '</div>';
            }

            // Close connections at the end
            $this->closeConnections();
        }


        // Function to execute the stripe migration process
        public function executeStripeMigration() {
            $this->response[] = $this->getUsersInfo();
            $this->response[] = $this->sendStripeRequest();
        }

        public function execute($value, $index) {
            switch($value) {
                case 'start-users-migration':
                $this->executeMigration($index);
                break;

                case 'start-feedback-migration':
                $this->executeFeedbackMigration($index);
                break;

                case 'start-entries-migration':
                $this->executeEntriesMigration($index);
                break;

                case 'start-winners-migration':
                $this->executeWinnersMigration($index);
                break;

                case 'stripe-migration':
                $this->executeStripeMigration($index);
                break;

                // case 'check-progress':
                // $this->executeCheck();
                // break;
            }
// sleep(500);
//             wp_redirect('admin.php?page=goat_migration_tool&' . $value . '=true&index=' . $index + 1); 
        }
    }
endif;