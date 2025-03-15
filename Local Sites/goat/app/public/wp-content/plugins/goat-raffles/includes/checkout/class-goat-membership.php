<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_subscriptions_cancel') ) :
    class Goat_subscriptions_cancel {
        public function __construct() {   
            // Stripe SDK
            if (!class_exists('\Stripe\Stripe')) {
                require_once realpath(dirname(__FILE__) . '/../../libs/stripe-php-14.6.0/init.php');
            }

            require_once realpath(dirname(__FILE__) . '/../points/class-goat-sync.php');
            $this->sync = new Goat_sync();

            add_action('wp_ajax_cancel_subscription', array($this, 'cancel_subscription'));
            add_action('wp_ajax_nopriv_cancel_subscription', array($this, 'cancel_subscription'));
            
            add_action('wp_ajax_give_feedback', array($this, 'give_feedback'));
            add_action('wp_ajax_nopriv_give_feedback', array($this, 'give_feedback'));

            add_action('wp_ajax_membership_password', [$this, 'membership_password_handler']);
            add_action('wp_ajax_nopriv_membership_password', [$this, 'membership_password_handler']);

            add_action('wp_ajax_setup_password', array($this, 'setup_password'));
            add_action('wp_ajax_nopriv_setup_password', array($this, 'setup_password'));

            // add_action('wp_ajax_trial_subscription', array($this, 'trial_subscription'));
            // add_action('wp_ajax_nopriv_trial_subscription', array($this, 'trial_subscription'));
            
            add_action('wp_ajax_sale_subscription', array($this, 'sale_subscription'));
            add_action('wp_ajax_nopriv_sale_subscription', array($this, 'sale_subscription'));
            
            add_action('wp_ajax_load_more_entries', array($this, 'load_more_entries'));
            add_action('wp_ajax_nopriv_load_more_entries', array($this, 'load_more_entries'));


            // =================================
            add_filter('woocommerce_account_menu_items', [$this, 'custom_add_my_account_tab']);
            add_action('init', [$this, 'custom_add_endpoint']);
            add_action('woocommerce_account_manage-membership_endpoint', [$this, 'custom_tab_content']);
            add_action('woocommerce_account_current-entries_endpoint', [$this, 'custom_entries_content']);
            add_action('woocommerce_account_discounts_endpoint', [$this, 'custom_discounts']);

            // =================================
            add_action('wp_enqueue_scripts', [$this, 'membership_scripts']);

            // =================================
            add_action('woocommerce_thankyou', [$this, 'custom_redirect_after_purchase']);
        }

        public function custom_discounts() {
            ob_start(); 
            include realpath(dirname(__FILE__) . '/../../templates/myaccount/discount.php');
            echo ob_get_clean();
        }

        public function custom_add_my_account_tab($items) {
            $items = [ 
                'dashboard' => 'dashboard-icon.svg',
                'current-entries' => 'entries-icon.svg',
                'orders' => 'purchase-icon.svg',
                'manage-membership' => 'membership-icon.svg',
                'discounts' => 'discount-icon.svg',
                'edit-account' => 'settings-icon.svg',
                'customer-logout' => 'logout-icon.svg'
            ];

            return $items;
        }
        
        // Add endpoint for the new tab
        public function custom_add_endpoint() {
            add_rewrite_endpoint('current-entries', EP_ROOT | EP_PAGES );
            add_rewrite_endpoint('discounts', EP_ROOT | EP_PAGES );
            add_rewrite_endpoint('manage-membership', EP_ROOT | EP_PAGES );

            $user = wp_get_current_user();
            if (!empty(get_user_meta($user->ID, '_applied_free_trial', true)) && isset($_GET['free-vip'])) {
                $custom_redirect_url = get_home_url() . '/my-account/manage-membership/';
                wp_redirect($custom_redirect_url);
                exit;
            }
        }
        
        // Content for the new tab
        public function custom_tab_content() {
            ob_start(); 
            include realpath(dirname(__FILE__) . '/../../templates/myaccount/manage-membership.php');
            echo ob_get_clean();
        }

        public function load_more_entries() {

            // Verify Nonce
               if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'load_more_entries_nonce')) {
                   wp_send_json_error(['message' => 'Invalid nonce']);
                   wp_die();
               }

            $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);

            $user_id = get_current_user_id();
            $table_name = $wpdb->prefix . 'raffle_entries';

            $offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;
            $raffleId = isset($_POST['raffle_id']) ? intval($_POST['raffle_id']) : 0;
            $limit = 10; // Load 5 more entries each time

            $entries = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT * FROM $table_name WHERE user_id = %d AND raffle_id = %d LIMIT %d OFFSET %d",
                    $user_id,
                    $raffleId,
                    $limit,
                    $offset
                )
            );

            $endDate = get_post_meta($raffleId, '_goat_raffle_end_date', true);
            $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));

            if ($entries) {
                foreach ($entries as $user) {
                    ?>
                    <div class="body__row row">
                        <p class="row__id"><?php echo $user->entry_code; ?></p>
                        <?php if(get_post_meta($raffleId, '_goat_is_winner_selected', true) && strtotime($time->format('d.m.Y, H:i:s')) > strtotime($endDate)){ ?>
                            <p class="row__nonce">
                                <span class="row__nonce-text"><?php _e('Hashed Result:') ?></span>
                                <?php
                                    $cls = $user->client_seed;
                                    $ses = get_post_meta($raffleId, '_server_seed', true);
                                    $nonce = get_post_meta($raffleId, '_nonce', true);
                                    $combinedSeed = $ses . $cls . $nonce;
                                    $hashedSeed = hash('sha256', $combinedSeed);
                                ?>
                                <span class="row__nonce-copy"><?php echo $hashedSeed; ?></span>
                            </p>
                        <?php } ?>
                        <p class="row__ceed">
                            <span class="row__ceed-text"><?php _e('Entry Seed: ') ?></span>
                            <span class="row__ceed-copy"><?php echo $user->client_seed; ?></span>
                        </p>
                        <p class="row__type">
                            <?php echo $user->is_public ? 'One-time' : 'VIP'; ?>
                        </p>
                        <p class="row__date">
                            <?php
                                $date = get_post_meta($raffleId, '_goat_raffle_end_date', true);
                                $dateObj = new DateTime($date);
                                echo $dateObj->format("d/m/Y");
                            ?>
                        </p>
                        <hr>
                    </div>
                    <?php
                }
            } else {
                echo 'no_more';
            }

            wp_die();
        }


        public function custom_entries_content() {
            ob_start(); 
            if(isset($_GET['draw'])) {
                extract(['raffleId' => $_GET['draw']]);
                include realpath(dirname(__FILE__) . '/../../templates/myaccount/current-entries-draw.php');
            } else {
                include realpath(dirname(__FILE__) . '/../../templates/myaccount/current-entries.php');
            }
            echo ob_get_clean();
        }

        public function membership_scripts() {
            if (is_checkout()) {
                wp_enqueue_script('goat-submit-checkout', goat_raffles_url . '/assets/js/goat-auto-submit.js', [], goat_raffles_version, false);
            }
            wp_enqueue_style('goat-membership-style', goat_raffles_url . 'assets/css/goat-membership.css');
            wp_enqueue_script('goat-membership-script', goat_raffles_url . 'assets/js/goat-membership.js', [], goat_raffles_version, true);

            if (class_exists('WC_Payment_Gateway')) {
                require_once realpath(dirname(__FILE__) . '/../checkout/class-goat-payments.php');
                $Goat_Stripe_Gateway = new Goat_Stripe_Gateway();
            }

            wp_localize_script('goat-membership-script', 'goatInfoMembership', [
                'ajax_url' => admin_url('admin-ajax.php'),
                'public_key' => $Goat_Stripe_Gateway->public_key,
                // 'raffle_id' => get_the_ID()
            ]);
        }

        public function setup_password() {
            $_POST = json_decode(file_get_contents("php://input"), true);

            // Get current user
            $user = wp_get_current_user();
            if (!$user->ID) {
                wp_send_json_error(['message' => 'User not logged in']);
            }

            // Get the new password from POST data
            $new_password = sanitize_text_field($_POST['password']);

            // Validate passwords
            if (empty($new_password)) {
                wp_send_json_error(['message' => 'Password should not be empty.']);
            }
        
            // Update the user password
            $creds = [
                'user_login' => $user->user_email,
                'user_password' => $new_password,
                'remember' => true,
            ];
            wp_set_password($new_password, $user->ID);
            $user = wp_signon($creds, false);
            if (is_wp_error($user)) {
                goat_raffles_log_error($user->get_error_message());
                wp_send_json_error(['message' => $user->get_error_message()]);
            }

            update_user_meta($user->ID, '_created_during_checkout', '');
            wp_send_json_success(['message' => 'Password updated successfully']);
        }

        public function give_feedback() {
            $_POST = json_decode(file_get_contents("php://input"), true);

            $user = wp_get_current_user();
            $reason = $_POST['reason'];
            $message = $_POST['message'];
            
            $post_ID = wp_insert_post([
                'post_type'     => 'goat_feedback',
                'post_content'  => 'Reason: ' . $reason .  '<br> <br>' . $message,
                'post_title'    => $user->first_name . ' ' . $user->last_name,
                'post_name'     => 'feedback-' . uniqid(),
                'post_status'   => 'publish',
            ], true);

            wp_send_json_success(['message' => 'success']);
        }

        public function membership_password_handler() {
            $_POST = json_decode(file_get_contents("php://input"), true);

            $password = $_POST['password'];
            if(empty($password)) wp_send_json_error(['message' => 'Password should not be empty']);

            $userInfo = wp_get_current_user();
            $user = wp_authenticate($userInfo->user_email, $password);
	
            // Check if authentication was successful
        
            if(is_wp_error($user)) {
                wp_send_json_error(['message' => 'Wrong password. Please try again']);
            } else {
                wp_send_json_success(['message' => 'success']);
            }
        }
        

        // public function upgrade_downgrade_subscription() {
        //     $_POST = json_decode(file_get_contents("php://input"), true);

        //     $orderId = $_POST['order_id'];
        //     $subscriptionId = $_POST['subscription_id'];

        //     if (!isset($orderId)) {
        //         wp_send_json_error(array('message' => 'Order ID is missing.'));
        //     }

        //     if (!isset($subscriptionId)) {
        //         wp_send_json_error(array('message' => 'Subscription ID is missing.'));
        //     }

        //     if (class_exists('WC_Payment_Gateway')) {
        //         require_once realpath(dirname(__FILE__) . '/class-goat-payments.php');
        //         $Goat_Stripe_Gateway = new Goat_Stripe_Gateway();
        //     } else {
        //         wp_send_json_error(array('message' => 'Cannot retreive stripe secret key.'));
        //     }

        //     $stripe = new \Stripe\StripeClient($Goat_Stripe_Gateway->secret_key);
        //     $stripe->subscriptions->cancel($subscriptionId, []);

        //     $order = wc_get_order($orderId);
        //     $order->update_status('wc-on-hold', __('Order cancelled by upgrade or downgrade.', 'woocommerce'));
            
        //     wp_send_json_success(array('message' => 'Sucessfully upgraded subscription'));
        // }

        // public function handle_order_cancellation() {
        //     if (isset($_GET['cancel_order']) && isset($_GET['_wpnonce'])) {
        //         if (!wp_verify_nonce($_GET['_wpnonce'], 'woocommerce-cancel_order')) {
        //             wc_add_notice(__('Action failed. Please refresh the page and retry.', 'woocommerce'), 'error');
        //             return;
        //         }
        
        //         $order_id = absint($_GET['cancel_order']);
        //         $order = wc_get_order($order_id);
        
        //         if ($order && $order->has_status(array('pending', 'failed', 'processing'))) {
        //             // Update order status to cancelled
        //             $order->update_status('cancelled', __('Order cancelled by customer.', 'woocommerce'));
        
        //             wc_add_notice(__('Your order was cancelled.', 'woocommerce'));
        
        //             // Redirect to the orders page
        //             wp_redirect(wc_get_account_endpoint_url('orders'));
        //             exit;
        //         } else {
        //             wc_add_notice(__('Order cannot be cancelled.', 'woocommerce'), 'error');
        //         }
        //     }
        // }
        
        public function cancel_subscription() {
            $_POST = json_decode(file_get_contents("php://input"), true);

            $order_id = $_POST['order_id'];
            if (!isset($order_id)) {
                goat_raffles_log_error('Order id should not be empty');
                wp_send_json_error(['message' => 'Order id should not be empty']);
            }

            $user = wp_get_current_user();
            $subscription_id = get_user_meta($user->ID, '_goat_subscription_active', true);

            if (class_exists('WC_Payment_Gateway')) {
                require_once realpath(dirname(__FILE__) . '/class-goat-payments.php');
                $Goat_Stripe_Gateway = new Goat_Stripe_Gateway();
            } else {
                goat_raffles_log_error("Couldn't retreive stripe credentials");
                wp_send_json_error(['message' => "Couldn't retreive stripe credentials"]);
            }

            $stripe = new \Stripe\StripeClient($Goat_Stripe_Gateway->secret_key);
            $total_value = 0;

            try {
                // Fetch all invoices for the subscription
                $invoices = $stripe->invoices->all([
                    'subscription' => $subscription_id,
                    'limit' => 100, // Adjust if needed
                ]);

                $totalSpent = 0;

                foreach ($invoices->autoPagingIterator() as $invoice) {
                    $totalSpent += $invoice->amount_paid; // amount_paid is in cents
                }

                // Convert to dollars (if currency is USD)
                $total_value = number_format($totalSpent / 100, 2);
            } catch (\Stripe\Exception\ApiErrorException $e) {
                goat_raffles_log_error("Error: " . $e->getMessage());
            }

            $stripe->subscriptions->cancel($subscription_id, []);

            $order = wc_get_order($order_id);
            update_user_meta($order->get_user_id(), '_tier_id', '');
            update_user_meta($order->get_user_id(), '_raffles_interval', 0);
            update_user_meta($order->get_user_id(), '_raffles_entries', 0);
            update_user_meta($order->get_user_id(), '_subscription_ever_cancelled', 1);

            $updateResponse = $this->sync->custom_rest_update_user([
                'id' => $order->get_user_id(),
                'points' => 0,
            ]);

            $order->update_status('cancelled', 'Membership is terminated by user');

            wp_send_json_success([
                'message' => 'success',
                'total_value' => $total_value
            ]);
        }

        public function sale_subscription() {
            if (class_exists('WC_Payment_Gateway')) {
                require_once realpath(dirname(__FILE__) . '/class-goat-payments.php');
                $Goat_Stripe_Gateway = new Goat_Stripe_Gateway();
            } else {
                goat_raffles_log_error("Couldn't retreive stripe credentials");
                wp_send_json_error(['message' => "Couldn't retreive stripe credentials"]);
            }

            \Stripe\Stripe::setApiKey($Goat_Stripe_Gateway->secret_key);
            
            $coupon = \Stripe\Coupon::create([
              'percent_off' => 50,
              'duration' => 'once', // This means the coupon is applied only once
            ]);
            
            $user = wp_get_current_user();
            $subscription_id = get_user_meta($user->ID, '_goat_subscription_active', true);

            $subscription = \Stripe\Subscription::retrieve($subscription_id);
            $customer_id = $subscription->customer;

            // Create a subscription schedule with a phase that includes the coupon
            $schedule = \Stripe\SubscriptionSchedule::create([
                'customer' => $customer_id,
                'start_date' => 'now', // Schedule starts immediately
                'end_behavior' => 'release', // Subscription continues as normal after schedule ends
                'phases' => [
                    [
                    'items' => [
                        [
                        'price' => $subscription->items->data[0]->price->id, // Use the existing price ID
                        'quantity' => 1,
                        ],
                    ],
                    'coupon' => $coupon->id,
                    'iterations' => 1, // Apply this phase for one billing cycle
                    ],
                    [
                    'items' => [
                        [
                        'price' => $subscription->items->data[0]->price->id, // Use the existing price ID
                        'quantity' => 1,
                        ],
                    ],
                    ],
                ],
            ]);

            include realpath(dirname(__FILE__) . '/../emails/class-goat-emails.php');
            $Goat_Email_Sender = new Goat_Email_Sender();
            $Goat_Email_Sender->send_email('claimed_50_percent_discount', $user->user_email, [
                'first_name' => $user->first_name,
                'subject' => "Claimed 50% offnext VIP month",
            ]);

            wp_send_json_success(['message' => 'success']);
        }
       
        public function custom_redirect_after_purchase($order_id){
            // Replace URL with the URL of your custom page
            $custom_redirect_url = get_home_url() . '/my-account/manage-membership/';

            if (!$order_id) {
                return;
            }

            $order = wc_get_order($order_id);
            $product_id = 0;
            foreach($order->get_items() as $item) {
                $product = $item->get_product();
                $product_id = $product->get_id();
            }

            // Ensure we only redirect for successful orders
            $user = wp_get_current_user();
            if ($order->get_status() === 'completed' && !get_user_meta($user->ID, '_applied_double_package', true)) {
                update_user_meta($user->ID, '_applied_double_package', true);
                if(get_user_meta($user->ID, '_created_during_checkout', true)){
                    update_user_meta($user->ID, '_created_during_checkout', '');
                    wp_redirect($custom_redirect_url . '?post-purchase-offers=true&product-id=' . $product_id . '&setup-password=true');
                } else {
                    wp_redirect($custom_redirect_url . '?post-purchase-offers=true&product-id=' . $product_id);
                }
                exit;
            } else {
                if(get_user_meta($user->ID, '_created_during_checkout', true)){
                    // update_user_meta($user->ID, '_created_during_checkout', '');
                    wp_redirect($custom_redirect_url . '?setup-password=true');
                } else {
                    if(get_user_meta($user->ID, '_paid_double_package', true)) {
                        $custom_redirect_url = $custom_redirect_url . '?post-purchases-vip=true';
                    }
                    wp_redirect($custom_redirect_url);
                }
                exit;
            }
        }
    }
endif;

$Goat_subscriptions_cancel = new Goat_subscriptions_cancel();