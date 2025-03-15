<?php

defined( 'ABSPATH' ) or exit;

    class Goat_Stripe_Gateway extends WC_Payment_Gateway {
        public function __construct() {
            $this->id = 'goat_stripe';
            $this->icon = '';
            $this->has_fields = true;
            $this->method_title = 'Stripe Gateway';
            $this->method_description = 'Stripe Payment Gateway for handling credit cards.';

            $this->init_form_fields();
            $this->init_settings();

            $this->title = $this->get_option('title');
            $this->description = $this->get_option('description');
            $this->enabled = $this->get_option('enabled');
            $this->secret_key = $this->get_option('stripe_secret_key');
            $this->secret_key_live = $this->get_option('stripe_secret_key_live');
            $this->public_key = $this->get_option('stripe_public_key');

            require_once realpath(dirname(__FILE__) . '/../points/class-goat-sync.php');
            $this->sync = new Goat_sync();
            // $this->webhook_secret = $this->get_option('stripe_webhook_new_secret');

            // Save settings
            add_action('woocommerce_update_options_payment_gateways_' . $this->id, array($this, 'process_admin_options'));

            // Stripe SDK
            if (!class_exists('\Stripe\Stripe')) {
                require_once realpath(dirname(__FILE__) . '/../../libs/stripe-php-14.6.0/init.php');
            }

            // ajax actions
            // add_action('wp_ajax_stripe_intent_create', [$this, 'stripe_create_intent']);
            // add_action('wp_ajax_nopriv_stripe_intent_create', [$this, 'stripe_create_intent']);

            add_action('wp_ajax_stripe_setup_intent', [$this, 'stripe_setup_intent']);
            add_action('wp_ajax_nopriv_stripe_setup_intent', [$this, 'stripe_setup_intent']);

            add_action('wp_ajax_stripe_attach_method', [$this, 'stripe_attach_method']);
            add_action('wp_ajax_nopriv_stripe_attach_method', [$this, 'stripe_attach_method']);
            
            add_action('wp_ajax_ajax_order', [$this,'submited_ajax_order_data']);
            add_action('wp_ajax_nopriv_ajax_order', [$this,'submited_ajax_order_data']);


            // webhook
            add_action('init', array($this, 'register_stripe_webhook_rewrite_rule'));
            add_filter('query_vars', array($this, 'add_stripe_webhook_query_vars'));
            add_action('template_redirect', array($this, 'handle_stripe_webhook_endpoint'));
            add_action('woocommerce_api_stripe_webhook', array($this, 'handle_stripe_webhook'));

            // add_action('woocommerce_review_order_before_payment', [$this, 'stripe_payment_form']);
        }

        public function register_stripe_webhook_rewrite_rule() {
            add_rewrite_rule('^stripe_webhook/?$', 'index.php?stripe_webhook=1', 'top');
        }
        
        public function add_stripe_webhook_query_vars($vars) {
            $vars[] = 'stripe_webhook';
            return $vars;
        }
        
        public function handle_stripe_webhook_endpoint() {
            if (get_query_var('stripe_webhook')) {
                do_action('woocommerce_api_stripe_webhook');
            }
        }

        public function init_form_fields() {
            $this->form_fields = array(
                'enabled' => array(
                    'title'       => 'Enable/Disable',
                    'label'       => 'Enable Stripe Gateway',
                    'type'        => 'checkbox',
                    'description' => '',
                    'default'     => 'no'
                ),
                'title' => array(
                    'title'       => 'Title',
                    'type'        => 'text',
                    'description' => 'This controls the title which the user sees during checkout.',
                    'default'     => 'Credit Card (Stripe)',
                    'desc_tip'    => true,
                ),
                'description' => array(
                    'title'       => 'Description',
                    'type'        => 'textarea',
                    'description' => 'This controls the description which the user sees during checkout.',
                    'default'     => 'Pay with your credit card via our super-cool payment gateway.',
                ),
                'stripe_secret_key' => array(
                    'title'       => 'Secret Key',
                    'type'        => 'text'
                ),
                'stripe_secret_key_live' => array(
                    'title'       => 'Secret Key Live',
                    'type'        => 'text'
                ),
                'stripe_public_key' => array(
                    'title'       => 'Public Key',
                    'type'        => 'text'
                ),
                // 'stripe_webhook_new_secret' => array(
                //     'title'       => 'Webhook Signing Secret',
                //     'type'        => 'text'
                // )
            );
        }

        function process_payment($order_id) {
            global $woocommerce;
            $order = new WC_Order($order_id);
            
            $isSimple = false;
            foreach($order->get_items() as $item){
                $orderProduct = $item->get_product();
                $isSimple = $orderProduct->is_type('simple');
            }
            if($isSimple) {
                $order->payment_complete();
                $order->update_status('completed');
            } else {
                $order->payment_complete();
            }
            
            // Remove cart
            $woocommerce->cart->empty_cart();
            
            // Return thankyou redirect
            return array(
                'result' => 'success',
                'redirect' => $this->get_return_url($order)
            );
        }

        // public function process_payment($order_id) {
        //     $order = wc_get_order($order_id);
        //     $stripe_secret_key = $this->secret_key;
        //     \Stripe\Stripe::setApiKey($stripe_secret_key);
        
        //     try {
        //         $session = $this->create_stripe_session($order);
        
        //         return array(
        //             'result'   => 'success',
        //             'redirect' => $session->url
        //         );
        //     } catch (Exception $e) {
        //         wc_add_notice($e->getMessage(), 'error');
        //         return array(
        //             'result'   => 'fail',
        //             'redirect' => ''
        //         );
        //     }
        // }

        public function stripe_setup_intent() {
            \Stripe\Stripe::setApiKey($this->secret_key);
            $stripe = new \Stripe\StripeClient($this->secret_key);
            $user = wp_get_current_user();


            $setupIntent = \Stripe\SetupIntent::create();
            $isSaved = (empty(get_user_meta($user->ID, '_stripe_payment_method', true)) ? false : true);

            wp_send_json_success([
                'clientSecret' => $setupIntent->client_secret, 
                // 'customerId' => get_user_meta($user->ID, '_stripe_customer_id', true),
                'isSaved' => $isSaved
            ]);
            
        }
        
        public function submited_ajax_order_data(){
            $_POST = json_decode(file_get_contents('php://input'), true);
            if( isset($_POST['fields']) && ! empty($_POST['fields']) ) {

                    $order    = new WC_Order();
                    $cart     = WC()->cart;
                    $checkout = WC()->checkout;
                    $data     = [];

                    // Loop through posted data array transmitted via jQuery
                    foreach( $_POST['fields'] as $values ){
                        // Set each key / value pairs in an array
                        $data[$values['name']] = $values['value'];
                    }

                    $cart_hash          = md5( json_encode( wc_clean( $cart->get_cart_for_session() ) ) . $cart->total );
                    $available_gateways = WC()->payment_gateways->get_available_payment_gateways();

                    // Loop through the data array
                    foreach ( $data as $key => $value ) {
                        // Use WC_Order setter methods if they exist
                        if ( is_callable( array( $order, "set_{$key}" ) ) ) {
                            $order->{"set_{$key}"}( $value );

                        // Store custom fields prefixed with wither shipping_ or billing_
                        } elseif ( ( 0 === stripos( $key, 'billing_' ) || 0 === stripos( $key, 'shipping_' ) )
                            && ! in_array( $key, array( 'shipping_method', 'shipping_total', 'shipping_tax' ) ) ) {
                            $order->update_meta_data( '_' . $key, $value );
                        }
                    }

                    $order->set_created_via( 'checkout' );
                    $order->set_cart_hash( $cart_hash );
                    $order->set_customer_id( apply_filters( 'woocommerce_checkout_customer_id', isset($_POST['user_id']) ? $_POST['user_id'] : '' ) );
                    $order->set_currency( get_woocommerce_currency() );
                    $order->set_prices_include_tax( 'yes' === get_option( 'woocommerce_prices_include_tax' ) );
                    $order->set_customer_ip_address( WC_Geolocation::get_ip_address() );
                    $order->set_customer_user_agent( wc_get_user_agent() );
                    $order->set_customer_note( isset( $data['order_comments'] ) ? $data['order_comments'] : '' );
                    $order->set_payment_method( isset( $available_gateways[ $data['payment_method'] ] ) ? $available_gateways[ $data['payment_method'] ]  : $data['payment_method'] );
                    $order->set_shipping_total( $cart->get_shipping_total() );
                    $order->set_discount_total( $cart->get_discount_total() );
                    $order->set_discount_tax( $cart->get_discount_tax() );
                    $order->set_cart_tax( $cart->get_cart_contents_tax() + $cart->get_fee_tax() );
                    $order->set_shipping_tax( $cart->get_shipping_tax() );
                    $order->set_total( $cart->get_total( 'edit' ) );

                    $checkout->create_order_line_items( $order, $cart );
                    $checkout->create_order_fee_lines( $order, $cart );
                    $checkout->create_order_shipping_lines( $order, WC()->session->get( 'chosen_shipping_methods' ), WC()->shipping->get_packages() );
                    $checkout->create_order_tax_lines( $order, $cart );
                    $checkout->create_order_coupon_lines( $order, $cart );

                    /**
                     * Action hook to adjust order before save.
                     * @since 3.0.0
                     */
                    do_action( 'woocommerce_checkout_create_order', $order, $data );

                    // Save the order.
                    $order_id = $order->save();

                    do_action( 'woocommerce_checkout_update_order_meta', $order_id, $data );

                wp_send_json_success(['message' => 'New order created', 'redirect' => get_home_url() . '/my-account']);
                }
            wp_send_json_error(['message' => 'Not succeed. Payload:' . print_r($_POST, true)]);
                die();
        }

        public function stripe_attach_method() {
            // Decode JSON input
            $input = json_decode(file_get_contents('php://input'));
        
            if (!$input) {
                wp_send_json_error(['message' => 'Invalid input']);
            }
            $restResponse = [
                'id' => ''
            ];

            include realpath(dirname(__FILE__) . '/../emails/class-goat-emails.php');
        
            // Check if user is logged in, otherwise create a new user account
            $tierName = '';
            $isRegistered = false;
            $prodType = '';
            $prodId = 0;
            $currentTier = '';

            foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                $product = $cart_item['data'];
                $prodId = $product->get_id();
                $tierName = $product->get_title();
                $prodType = $product->get_type();
            }
            if (is_user_logged_in()) {
                $user = wp_get_current_user();
            

                if ($prodType === 'goat_subscription' && !empty($input->sign) && empty($input->is_upgrade_or_downgrade)) {
                    $Goat_Email_Sender = new Goat_Email_Sender();
                    $Goat_Email_Sender->send_email('vip_subscription_purchase', $input->fields->billing_email, [
                        'first_name' => $input->fields->billing_first_name,
                        'subject' => "VIP Status Confirmed",
                        'tier_name' => $tierName
                    ]);
                }

                if($prodType !== 'goat_subscription') {
                    $Goat_Email_Sender = new Goat_Email_Sender();
                    $Goat_Email_Sender->send_email('once_off_purchase', $input->fields->billing_email, [
                        'first_name' => $input->fields->billing_first_name,
                        'subject' => "Entries Secured",
                        'draw_name' => get_the_title($input->raffle_id ?? get_user_meta($user->ID, '_postpurchase_raffle_id', true)),
                        'tier_name' => $tierName,
                        'num_entries' => get_post_meta($prodId, '_raffles_entries', true)
                    ]);
                }
            } else {
                // Validate input fields for new user creation
                if (empty($input->fields->billing_email) || empty($input->fields->billing_first_name) || empty($input->fields->billing_last_name)) {
                    wp_send_json_error(['message' => 'Email, and display name are required', 'input' => $input->fields]);
                }
        
                // Check if the email is already in use
                if (email_exists($input->email)) {
                    wp_send_json_error(['message' => 'Email is already in use']);
                }
        
                // Create a new user
                $password = uniqid();

                $user_id = wp_create_user($input->fields->billing_email, $password, $input->fields->billing_email);
                if (is_wp_error($user_id)) {
                    goat_raffles_log_error($user_id->get_error_message());
                    wp_send_json_error(['message' => $user_id->get_error_message()]);
                }
        
                // Set display name
                wp_update_user([
                    'ID' => $user_id,
                    'display_name' => sanitize_text_field($input->fields->billing_first_name . ' ' . $input->fields->billing_last_name)
                ]);
                $isRegistered = true;

                // goat_raffles_log_error('type:' . $prodType);
                // goat_raffles_log_error('sign: ' . $input->sign);
                if ($prodType === 'goat_subscription' && !empty($input->sign) && empty($input->is_upgrade_or_downgrade)) {
                    // goat_raffles_log_error('test emails by Onyxer');

                    $Goat_Email_Sender = new Goat_Email_Sender();
                    $Goat_Email_Sender->send_email('vip_created', $input->fields->billing_email, [
                        'first_name' => $input->fields->billing_first_name,
                        'subject' => "VIP Club, You're In",
                    ]);
                }

                if($prodType !== 'goat_subscription') {
                    $Goat_Email_Sender = new Goat_Email_Sender();
                    $Goat_Email_Sender->send_email('once_off_first_purchase', $input->fields->billing_email, [
                        'first_name' => $input->fields->billing_first_name,
                        'subject' => "You're In",
                        'draw_name' => get_the_title($input->raffle_id ?? get_user_meta($user->ID, '_postpurchase_raffle_id', true))
                    ]);
                }

                $userObj = get_user_by('id', $user_id);
                $meta = [];
                foreach($input->fields as $key => $value) {
                    update_user_meta($user_id, $key, $value);
                    $meta[$key] = $value;
                }
                $restResponse = $this->sync->custom_rest_create_user([
                    'username' => $userObj->user_login,
                    'email'    => $input->fields->billing_email,
                    'password' => $password,
                    'first_name' => $input->fields->billing_first_name,
                    'last_name' =>$input->fields->billing_last_name,
                    'meta' => $meta
                ]);

                // goat_raffles_log_error('test sync');
                // goat_raffles_log_error(print_r($restResponse, true));
                
                if(isset($restResponse['id'])) {
                    update_user_meta($user_id, '_sync_id', $restResponse['id']);
                }

                update_user_meta($user_id, '_created_during_checkout', true);

                // Log in the newly created user
                $creds = [
                    'user_login' => $input->fields->billing_email,
                    'user_password' => $password,
                    'remember' => true,
                ];
                $user = wp_signon($creds, false);
                if (is_wp_error($user)) {
                    goat_raffles_log_error($user->get_error_message());
                    wp_send_json_error(['message' => $user->get_error_message()]);
                }
            }

            if (!empty($input->is_upgrade_or_downgrade)) {
                $currentTier = get_the_title(get_user_meta($user->ID, '_tier_id', true));
                if($input->is_upgrade_or_downgrade === 'upgrade') {
                    $Goat_Email_Sender = new Goat_Email_Sender();
                    $Goat_Email_Sender->send_email('subscription_upgraded', $input->fields->billing_email, [
                        'first_name' => $input->fields->billing_first_name,
                        'subject' => "You've Levelled Up!",
                        'tier_name' => $tierName,
                    ]);
                } else {
                    $Goat_Email_Sender = new Goat_Email_Sender();
                    $Goat_Email_Sender->send_email('subscription_downgraded', $input->fields->billing_email, [
                        'first_name' => $input->fields->billing_first_name,
                        'subject' => "Subscription Updated",
                        'tier_name' => $tierName,
                    ]);
                }
            }


        
            // Initialize Stripe client
            $stripe = new \Stripe\StripeClient($this->secret_key);
            \Stripe\Stripe::setApiKey($this->secret_key);
        
            $paymentMethod = $input->paymentMethod ? $input->paymentMethod : get_user_meta($user->ID, '_stripe_payment_method', true);
        
            // if (empty($paymentMethod)) {
            //     wp_send_json_error(['message' => 'Payment method should not be empty']);
            // }
        
            $is_off_session = !empty(get_user_meta($user->ID, '_stripe_payment_method', true));
        
            if (!$is_off_session) {
                update_user_meta($user->ID, '_stripe_payment_method', $paymentMethod);
            }

            // print_r("Payment method: " . get_user_meta($user->ID, '_stripe_payment_method', true));
        
            if (!get_user_meta($user->ID, '_stripe_customer_id', true)) {
                $customer = $stripe->customers->create([
                    'email' => $user->user_email,
                    'name' => $user->display_name,
                    'payment_method' => $paymentMethod,
                    'invoice_settings' => [
                        'default_payment_method' => $paymentMethod,
                    ],
                ]);
                update_user_meta($user->ID, '_stripe_customer_id', $customer->id);
            }
        
            if (!$is_off_session) {
                $stripe->paymentMethods->attach($paymentMethod, ['customer' => get_user_meta($user->ID, '_stripe_customer_id', true)]);
            }
        
            try {
                $isSubscription = false;
                $items = [];
                $orderProduct = [];
                $entries = [];
        
                foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                    $product = $cart_item['data'];
                    $product_type = $product->get_type();
                    $price = (float) ($product->get_price() * 100);
        
                    // $productAPI = get_post_meta($product->get_id(), '_stripe_api_product', true);
                    // if (!$productAPI) {
                    //     $productAPI = $stripe->products->create(['name' => $product->get_title()])->id;
                    //     update_post_meta($product->get_id(), '_stripe_api_product', $productAPI);
                    // }
                    $productAPI = get_post_meta($product->get_id(), '_stripe_api_product', true);
                    // goat_raffles_log_error("🔍 Checking Stored Product ID for WC Product ID {$product->get_id()}: " . ($productAPI ?: 'Not Found'));

                    $recreateProduct = false;

                    if ($productAPI) {
                        try {
                            // Check if product exists in Stripe
                            $stripeProduct = $stripe->products->retrieve($productAPI);
                            // goat_raffles_log_error("✅ Verified Product in Stripe: " . json_encode($stripeProduct));
                        } catch (\Exception $e) {
                            // Product does not exist in Stripe, so recreate it
                            // goat_raffles_log_error("❌ Product Not Found in Stripe, will recreate: " . $e->getMessage());
                            $recreateProduct = true;
                        }
                    } else {
                        // goat_raffles_log_error("❌ No Stripe Product ID stored in WooCommerce.");
                        $recreateProduct = true;
                    }

                    // If the product doesn't exist in Stripe, recreate it
                    if ($recreateProduct) {
                        try {
                            $stripeProduct = $stripe->products->create([
                                'name' => $product->get_title(),
                            ]);

                            $productAPI = $stripeProduct->id;
                            update_post_meta($product->get_id(), '_stripe_api_product', $productAPI);

                            // goat_raffles_log_error("✅ Recreated Stripe Product: " . $productAPI);
                        } catch (\Exception $e) {
                            // goat_raffles_log_error("❌ Failed to create product in Stripe: " . $e->getMessage());
                            wp_send_json_error(['error' => 'Failed to create product in Stripe: ' . $e->getMessage()]);
                        }
                    }
  
                    $priceObj = [
                        'currency' => strtolower(get_woocommerce_currency()),
                        'product' => $productAPI,
                        'unit_amount' => $price,
                    ];
                    // goat_raffles_log_error("🛠 Creating Price with: " . json_encode($priceObj));
                    
                    try {
                        $finalPrice = $stripe->prices->create($priceObj);
                        // goat_raffles_log_error("✅ Stripe Price Created: " . json_encode($finalPrice));
                    } catch (\Exception $e) {
                        // goat_raffles_log_error("❌ Stripe Price Creation Error: " . $e->getMessage());
                        wp_send_json_error(['error' => 'Failed to create price in Stripe: ' . $e->getMessage()]);
                    }
                    

                    if ($product_type === 'goat_subscription') {
                        $isSubscription = true;
                        $priceObj['recurring'] = [
                            'interval' => get_post_meta($product->get_id(), '_raffles_interval', true),
                            'interval_count' => get_post_meta($product->get_id(), '_raffles_interval_count', true),
                        ];
                    }

                    $finalPrice = $stripe->prices->create($priceObj);
   

                    $items[] = ['price' => $finalPrice->id];

                    $orderProduct = $product;
                    $entries = get_post_meta($product->get_id(), '_goat_entries_table', true);
                    if (!empty($input->yearly)) {
                        foreach($entries as $i => $entry) {
                            $entries[$i] = $entry * 12;
                        }
                    }
                }
        
                if ($isSubscription) {
                    $subscriptionObj = [
                        'customer' => get_user_meta($user->ID, '_stripe_customer_id', true),
                        'items' => $items,
                        'expand' => ['latest_invoice.payment_intent'],
                        'metadata' => [
                            'user_id' => $user->ID,
                            'entries' => json_encode($entries),
                            'tier_id' => $orderProduct->get_id(),
                            'sync_id' => $restResponse['id'],
                            'points_per_purchase' => get_post_meta($orderProduct->get_id(), '_points_per_purchase', true)
                        ],
                    ];

                    if(!empty($input->free) && empty(get_user_meta($user->ID, '_applied_free_trial', true))) {
                        $current_date = new DateTime();
                        $current_date->modify('+1 month');
                        $trial_end = $current_date->getTimestamp();
                        $subscriptionObj['trial_end'] = $trial_end;

                        update_user_meta($user->ID, '_applied_free_trial', true);
                    }

                    if(!empty($input->is_upgrade_or_downgrade)) {
                        // if(!get_user_meta($user->ID, '_raffles_interval', true)) {
                        //     wp_send_json_error(['message' => 'No renewals']);
                        // }
                     
                        update_user_meta($user->ID, '_raffles_interval', 0);
                        update_user_meta($user->ID, '_tier_id', $orderProduct->get_id());
                        
                        // $subscriptionObj['metadata']['no_entries'] = true;
                        $subscription = \Stripe\Subscription::retrieve($input->cancel_subscription);
                        $nextRenewalDate = $subscription->current_period_end;
                        $current_date = new DateTime();
                        $current_date->setTimestamp($nextRenewalDate);
                        $trial_end = $current_date->getTimestamp(); 

                        update_user_meta($user->ID, 'renewal_date', date('j F Y', $trial_end));
                        $subscriptionObj['billing_cycle_anchor'] = $nextRenewalDate;
                        $subscriptionObj['proration_behavior'] = 'none';
                    }
                    

                    $subscription = $stripe->subscriptions->create($subscriptionObj);
        
                    update_user_meta($user->ID, '_goat_subscription_active', $subscription->id);
        
                    if (!empty($input->cancel_subscription)) {
                        $stripe->subscriptions->cancel($input->cancel_subscription, []);
                    }
                    
                    $user_id = $user->ID;

                    $email = $current_user->user_email;
                    $first_name = get_user_meta($user_id, 'first_name', true);
                    $last_name = get_user_meta($user_id, 'last_name', true);
                    $phone = get_user_meta($user_id, 'billing_phone', true);
                    $state = get_user_meta($user_id, 'billing_state', true);
                    $country = 'Australia';
        
                    wp_send_json_success([
                        'subscriptionId' => $subscription->id,
                        'clientSecret' => $subscription->latest_invoice->payment_intent->client_secret,
                        'is_registered' => $isRegistered,
                        'product_info' => [
                            'content_type' => 'subscription',
                            'content_id' => $orderProduct->get_id(),
                            'num_items' => 1,
                            'content_name' => $orderProduct->get_name(),
                            'content_category' => 'VIP Member',
                            'value' => $orderProduct->get_price(),
                            'currency' => 'AUD'
                        ],
                        'user_info' => [
                            'em' => $email,
                            'fn' => $first_name,
                            'ln' => $last_name,
                            'ph' => $phone,
                            'st' => $state,
                            'country' => $country,
                            'external_id' => $user->ID,
                        ],
                        'current_tier' => $currentTier
                    ]);
                    // goat_raffles_log_error($isSubscription);
                } else {
                    $priceAll = array_reduce(WC()->cart->get_cart(), function ($total, $cart_item) use ($input) {
                        $price = (int) ($cart_item['data']->get_price() * 100);
                        if (!empty($input->half_sale)) {
                            $price = (int) ($cart_item['data']->get_price() * 50);
                        }
                        return $total + $price;
                    }, 0);
        
                    if (!empty($input->raffle_id)) {
                        update_user_meta($user->ID, '_postpurchase_raffle_id', $input->raffle_id);
                    }

                    if (!empty($input->half_sale)) {
                        $Goat_Email_Sender = new Goat_Email_Sender();
                        $Goat_Email_Sender->send_email('discounted_offer', $input->fields->billing_email, [
                            'first_name' => $input->fields->billing_first_name,
                            'subject' => "Bonus Offer Confirmed",
                            'draw_name' => get_the_title($input->raffle_id ?? get_user_meta($user->ID, '_postpurchase_raffle_id', true)),
                            'num_entries' => get_post_meta($prodId, '_raffles_entries', true)
                        ]);
                    }

                    $paymentIntent = \Stripe\PaymentIntent::retrieve($input->paymentIntentId);
                    if ($paymentIntent->status !== 'succeeded' && $paymentIntent->status !== 'canceled') {
                        $paymentIntent->confirm();
                    } else {
                        goat_raffles_log_error("PaymentIntent already succeeded: " . $paymentIntent->id);
                    }

        
                    $paymentIntent = \Stripe\PaymentIntent::create([
                        'amount' => $priceAll,
                        'currency' => strtolower(get_woocommerce_currency()),
                        'metadata' => [
                            'user_id' => $user->ID,
                            'product_id' => $orderProduct->get_id(),
                            'raffle_id' => $input->raffle_id ?? get_user_meta($user->ID, '_postpurchase_raffle_id', true),
                            'sync_id' => $restResponse['id'],
                            'points_per_purchase' => get_post_meta($orderProduct->get_id(), '_points_per_purchase', true)
                        ],
                        'customer' => get_user_meta($user->ID, '_stripe_customer_id', true),
                        'payment_method' => $paymentMethod,
                        // 'off_session' => $is_off_session,
                        'confirm' => true,
                        'off_session' => true,
                        'return_url' => get_home_url() . '/checkout/?auto-submit=true',
                    ]);
        
                    if (!empty($input->half_sale)) {
                        update_user_meta($user->ID, '_paid_double_package', true);
                    }
        
                    wp_send_json_success([
                        'clientSecret' => $paymentIntent->client_secret,
                        'sale' => $input->half_sale,
                        'is_registered' => $isRegistered,
                        'product_info' => [
                            'content_type' => 'product',
                            'content_id' => $orderProduct->get_id(),
                            'num_items' => 1,
                            'content_name' => $orderProduct->get_name(),
                            'content_category' => 'One Time ' . $orderProduct->get_name(),
                            'value' =>$orderProduct->get_price(),
                            'currency' => 'AUD'
                        ],
                    ]);

                    goat_raffles_log_error("PaymentIntent status before confirmation: " . $paymentIntent->status);

                }
            } catch (\Exception $e) {
                goat_raffles_log_error($e->getMessage());
                wp_send_json_error(['error' => $e->getMessage()]);
            }
        }

        public function handle_stripe_webhook() {
            // $payload = @file_get_contents('php://input');
            $payload = file_get_contents('php://input');
            // $sig_header = isset($_SERVER['HTTP_STRIPE_SIGNATURE']) ? $_SERVER['HTTP_STRIPE_SIGNATURE'] : '';
            $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? getallheaders()['Stripe-Signature'] ?? '';
            //$endpoint_secret = get_option('goat_raffles_signing_secret');
            $endpoint_secret = 'whsec_xRFrdDvgdztGfbMyImx2y3lpSAC9peJK';
            // goat_raffles_log_error($endpoint_secret);
            
            if (!$sig_header) {
                goat_raffles_log_error('Error: Stripe signature header missing.');
                http_response_code(400);
                exit();
            }
        
            try {
                $event = \Stripe\Webhook::constructEvent(
                    $payload, $sig_header, $endpoint_secret
                );
                goat_raffles_log_error("🔍 Webhook received: " . $event->type);
                goat_raffles_log_error("🔍 Full Webhook Payload: " . print_r($event, true));

            } catch(\Stripe\Exception\SignatureVerificationException $e) {
                goat_raffles_log_error('Stripe Webhook Error: Signature Verification Failed');
                goat_raffles_log_error('Error message: ' . $e->getMessage());
                http_response_code(400);
                exit();
            } catch(\UnexpectedValueException $e) {
                goat_raffles_log_error('Stripe Webhook Error: Invalid Payload');
                goat_raffles_log_error('Error message: ' . $e->getMessage());
                http_response_code(400);
                exit();
            } catch(Exception $e) {
                goat_raffles_log_error('Stripe Webhook Error: ' . $e->getMessage());
                http_response_code(400);
                exit();
            }
        
            if ($event->type == 'payment_intent.succeeded') {

                $info = $event->data->object;
                $raffleId = (int) $info->metadata->raffle_id;
                $userId = (int) $info->metadata->user_id;
                $syncId = get_user_meta($userId, '_sync_id', true) ? get_user_meta($userId, '_sync_id', true) : $invoice->lines->data[0]->metadata->sync_id;
                $raffleProducts = get_post_meta($raffleId, '_goat_raffle_products', true);
                $productId = (int) $info->metadata->product_id;

                $currentPoints = (int) get_user_meta($userId, '_points', true);
                $points = (int) $info->metadata->points_per_purchase;
                if(isset($currentPoints)) {
                    $points += $currentPoints;
                }
                
                update_user_meta($userId, '_points', $points);
                goat_raffles_log_error($points);
                if(isset($syncId)){
                    $updateResponse = $this->sync->custom_rest_update_user([
                        'id' => $syncId,
                        'points' => $points
                    ]);
                }
        
                $raffleMeta = get_post_meta($raffleId);
        
                $startDate = get_post_meta($raffleId, '_goat_raffle_start_date', true);
                $endDate = get_post_meta($raffleId, '_goat_raffle_end_date', true);
                $entries = get_post_meta($productId, '_raffles_entries', true);
                // $users = get_post_meta($raffleId, '_goat_raffle_users', true);

                $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
                $table_name = $wpdb->prefix . 'raffle_entries';

                if($endDate > $startDate) {
                        for($i = 0; $i < $entries; $i++) {
                            $entryNumber = generate_short_id();
                            $clientSeedPrefix = get_post_meta($raffleId, '_client_seed_prefix', true);
                            
                            while ($clientSeedPrefix === $entryNumber) {
                                $entryNumber = generate_short_id();
                            }                
                            // array_push($users, [
                            //     'id' => $userId,
                            //     'entries' => 1,
                            //     'is_public' => true,
                            //     'entry_code' => $entryNumber,
                            //     'client_seed' => $entryNumber . '-' . $clientSeedPrefix
                            // ]);
                            $wpdb->insert(
                                $table_name,
                                [
                                    'user_id' => $userId,
                                    'entries' => 1,
                                    'is_public' => 1,
                                    'entry_code' => $entryNumber,
                                    'client_seed' => $entryNumber . '-' . $clientSeedPrefix,
                                    'raffle_id' => $raffleId,
                                ],
                                [
                                    '%d', // user_id
                                    '%d', // entries
                                    '%d', // is_public
                                    '%s', // entry_code
                                    '%s', // client_seed
                                    '%d', // raffle_id
                                ]
                            );
                        }
                        
                    // $users = array_unique($users);
                    // error_log($raffleId);
                    // update_post_meta($raffleId, '_goat_raffle_users', $users);
                }
                goat_raffles_log_error('payment_intent.succeeded');
            }

            if ($event->type == 'invoice.paid') {
                goat_raffles_log_error("✅ Received invoice.paid event from Stripe!");
                $invoice = $event->data->object;
            
                $subscription_id = $invoice->subscription;
                $next_payment_attempt = $invoice->next_payment_attempt;
                $period_start = $invoice->lines->data[0]->period->start;
                $period_end = $invoice->lines->data[0]->period->end;

                $userId = $invoice->lines->data[0]->metadata->user_id;
                // $noEntries = $invoice->lines->data[0]->metadata->no_entries;
                $tierId = $invoice->lines->data[0]->metadata->tier_id;
                $syncId = get_user_meta($userId, '_sync_id', true) ? get_user_meta($userId, '_sync_id', true) : $invoice->lines->data[0]->metadata->sync_id;

                $currentPoints = (int) get_user_meta($userId, '_points', true);
                $points = (int) $invoice->lines->data[0]->metadata->points_per_purchase;
                if(isset($currentPoints)) {
                    $points += $currentPoints;
                }

                update_user_meta($userId, '_points', $points);
                goat_raffles_log_error("✅ Successfully updated points for user {$userId}: {$currentPoints} ➝ " . ($currentPoints + $points));
                if(isset($syncId)){
                    $updateResponse = $this->sync->custom_rest_update_user([
                        'id' => $syncId,
                        'points' => $points,
                        'tier' => get_the_title($tierId)
                    ]);
                    // goat_raffles_log_error(print_r($updateResponse, true));
                }
                // $orderId = $invoice->lines->data[0]->metadata->order_id;

                // $order = wc_get_order($orderId);
                // if ($order) {
                //     $order->payment_complete();
                //     wc_reduce_stock_levels($orderId);
                //     update_post_meta($orderId, '_transaction_id', $invoice->id);

                //     error_log('Order #' . $orderId . ' has been marked as completed.');
                // } else {
                //     error_log('Stripe Webhook Error: Order not found - ID: ' . $orderId);
                // }

                $currentInterval = (int) (get_user_meta($userId, '_raffles_interval', true) ? get_user_meta($userId, '_raffles_interval', true) : 0);

                $entriesObj = json_decode($invoice->lines->data[0]->metadata->entries);
                $entriesPlus = (int) $entriesObj[$currentInterval];
                if(!isset($entriesPlus)) {
                    $entriesPlus = $entriesObj(count($entriesObj) - 1);
                }

                $currentEntries = get_user_meta($userId, '_raffles_entries', true);
    
                $currentEntries = $currentEntries ? $currentEntries : 0;

                $currentInterval += 1;
         
                $currentEntries += $entriesPlus;
            

                update_user_meta($userId, '_raffles_entries', $currentEntries);
                update_user_meta($userId, '_tier_id',  $tierId);
                update_user_meta($userId, '_raffles_interval',  $currentInterval);

                $args = [
                    'post_type' => 'goat_raffles',
                    'posts_per_page' => -1
                ];
                $rafflesArr = [];
                $query = new WP_Query($args);
                if($query -> have_posts()) {
                    while($query -> have_posts()) {
                        $query -> the_post();

                        $raffleMeta = get_post_meta(get_the_ID());

                        $startDate = $raffleMeta['_goat_raffle_start_date'][0];
                        $endDate = $raffleMeta['_goat_raffle_end_date'][0];
                        // $users = get_post_meta(get_the_ID(), '_goat_raffle_users', true);


                        $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
                        $table_name = $wpdb->prefix . 'raffle_entries';
                        
                        if ($endDate) {
                            // Convert the end date to a timestamp in the 'Australia/Sydney' timezone
                            $datetime = new DateTime($endDate, new DateTimeZone('Australia/Sydney'));
                            $end_timestamp = $datetime->getTimestamp();
            
                            // Calculate the timestamp for one week before the raffle end date
                            $week_before_timestamp = $end_timestamp - WEEK_IN_SECONDS;
            
                            // Ensure the timestamp is in the future
                            $current_time = (new DateTime("now", new DateTimeZone('Australia/Sydney')))->getTimestamp();
                            
//                            today is 1, raffle ends 28
//                            Today date: 1.03.2025
//                            Week_timestap: 21.02.2025
//                            
//                            Today date: 26.02.2025
//                            Week_timestap: 21.02.2025
                            
                            if ($week_before_timestamp < $current_time && $end_timestamp > $current_time && !get_post_meta(get_the_ID(), '_goat_is_winner_selected', true)) {
                                for($i = 0; $i < $entriesPlus; $i++) {
                                    $entryNumber = generate_short_id();
                                    $clientSeedPrefix = get_post_meta(get_the_ID(), '_client_seed_prefix', true);
                                    
                                    while ($clientSeedPrefix === $entryNumber) {
                                        $entryNumber = generate_short_id();
                                    }
                                    // array_push($users, [
                                    //     'id' => $userId,
                                    //     'entries' => 1,
                                    //     'is_public' => false,
                                    //     'entry_code' => $entryNumber,
                                    //     'client_seed' => $entryNumber . '-' . $clientSeedPrefix
                                    // ]);

                                    $wpdb->insert(
                                        $table_name,
                                        [
                                            'user_id' => $userId,
                                            'entries' => 1,
                                            'is_public' => 0,
                                            'entry_code' => $entryNumber,
                                            'client_seed' => $entryNumber . '-' . $clientSeedPrefix,
                                            'raffle_id' => get_the_ID(),
                                        ],
                                        [
                                            '%d', // user_id
                                            '%d', // entries
                                            '%d', // is_public
                                            '%s', // entry_code
                                            '%s', // client_seed
                                            '%d', // raffle_id
                                        ]
                                    );
                                }
                            // $users = array_unique($users);

                            // update_post_meta(get_the_ID(), '_goat_raffle_users', $users);
                            }
                        }
                    }
                }
                // update_user_meta($userId, '_raffles_ids', implode(', ', $rafflesArr));
                
                // $stripe = new \Stripe\StripeClient($this->secret_key);
                // $subs = $stripe->subscriptions->all(['limit' => 1]);
                // $subsId = $subs->data[0]->id;
                // update_post_meta($orderId, '_stripe_subscription_id' , $subscription_id);
                
                // Log details or update the database with subscription information
                update_user_meta($userId, 'renewal_date', date('j F Y', $next_payment_attempt));
                // error_log('Subscription ' . $subscription_id . ' paid. Next payment attempt: ' . date('Y-m-d H:i:s', $next_payment_attempt));
                // error_log('Period starts: ' . date('Y-m-d', $period_start) . ', ends: ' . date('Y-m-d', $period_end));
            }
            
            if ($event->type == 'invoice.payment_failed') {
                $invoice = $event->data->object;
                $subscription_id = $invoice->subscription;
                goat_raffles_log_error('Payment failed for Subscription ' . $subscription_id);
            }
        
            http_response_code(200);
        }

        public function payment_fields() {
            ob_start(); 
            include realpath(dirname(__FILE__) . '/../../templates/checkout/stripe-payment-form.php');
            echo ob_get_clean();
        }
    }
    $Goat_Stripe_Gateway = new Goat_Stripe_Gateway();
