<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_database') ) :
    class Goat_database {
        private $emails = [
            'vip_created' => 'VIP Account Created',
            'vip_subscription_purchase' => 'VIP Subscription Purchase',
            'subscription_upgraded' => 'Subscription Upgraded',
            'subscription_downgraded' => 'Subscription Downgraded',
            'claimed_50_percent_discount' => 'Claimed 50% Discount',
            'once_off_first_purchase' => 'Once Off Package First Purchase',
            'once_off_purchase' => 'Once Off Package Purchase',
            'discounted_offer' => 'Discounted Offer',
            'payment_failed' => 'Payment Failed',
            'subscription_cancelled' => 'Subscription Cancelled',
            'reset_password' => 'Reset Password',
            'store_order_confirmed' => 'Store Order Confirmed',
            'store_order_in_transit' => 'Store Order In Transit',
            'store_order_delivered' => 'Store Order Delivered',
            'minor_prize_won' => 'Minor Prize Won',
            'minor_prize_reminder' => 'Minor Prize Reminder'
        ];

        public function __construct() {
            add_action('admin_menu', array($this, 'add_settings_page'));
            add_action('admin_enqueue_scripts', array($this, 'goat_enqueue_scripts'));
            add_filter('woocommerce_checkout_fields', array($this, 'customize_checkout_fields'));

            add_action('admin_init', array($this, 'settings_init'));
            add_action('admin_post_goat_raffles_run_code', array($this, 'goat_raffles_run_code'));
        }

        public function settings_section_callback() {
            echo __('Adjust the settings for WooCommerce checkout fields.', 'custom-checkout-fields-editor');
        }


    public function customize_checkout_fields($fields) {
        $options = get_option('checkout_fields_editor_settings');

        foreach ($fields as $section => $section_fields) {
            foreach ($section_fields as $field_key => $field) {
                if (!isset($options[$field_key . '_enabled'])) {
                    unset($fields[$section][$field_key]);
                    continue;
                }

                if (isset($options[$field_key . '_label'])) {
                    $fields[$section][$field_key]['label'] = $options[$field_key . '_label'];
                }

                if (isset($options[$field_key . '_placeholder'])) {
                    $fields[$section][$field_key]['placeholder'] = $options[$field_key . '_placeholder'];
                }

                $fields[$section][$field_key]['required'] = isset($options[$field_key . '_required']) ? (bool) $options[$field_key . '_required'] : false;
            }
        }

        return $fields;
    }

    public function settings_field_render($args) {
        $options = get_option('checkout_fields_editor_settings');
        ?>
        <div class="checkout-fields-editor-item active">
            <p><strong>Label:</strong><br>
            <input type='text' name='checkout_fields_editor_settings[<?php echo $args['field_key']; ?>_label]' value='<?php echo $options[$args['field_key'] . '_label'] ?? $args['label']; ?>'></p>
            
            <p><strong>Placeholder:</strong><br>
            <input type='text' name='checkout_fields_editor_settings[<?php echo $args['field_key']; ?>_placeholder]' value='<?php echo $options[$args['field_key'] . '_placeholder'] ?? $args['placeholder']; ?>'></p>
            
            <p><strong>Required:</strong><br>
            <input type='checkbox' name='checkout_fields_editor_settings[<?php echo $args['field_key']; ?>_required]' <?php echo (isset($options[$args['field_key'] . '_required']) ? 'checked' : '') ?>></p>
            
            <p><strong>Enable:</strong><br>
            <input class="checkout-fields-editor-enabled" type='checkbox' name='checkout_fields_editor_settings[<?php echo $args['field_key']; ?>_enabled]' <?php echo (isset($options[$args['field_key'] . '_enabled']) ? 'checked' : '') ?>></p>
        </div>
        <?php 
    }


        public function settings_init() {
            add_settings_section(
                'checkout_fields_editor_section',
                __('Checkout Fields editor:', 'custom-checkout-fields-editor'),
                array($this, 'settings_section_callback'),
                'checkoutFieldsEditor'
            );

            add_settings_section(
                'modal_fields_editor_section',
                __('Modal Fields editor:', 'custom-checkout-fields-editor'),
                array($this, 'settings_section_callback'),
                'modalFieldsEditor'
            );

            register_setting('checkoutFieldsEditor', 'checkout_fields_editor_settings');

            // for ($i = 1; $i < 10; $i++) {
            //     register_setting('modal_fields_editor_section', 'modal_' . $i . '_titles');
            //     register_setting('modal_fields_editor_section', 'modal_' . $i . '_paragraphs');
            // }
    
            // Add settings fields for each WooCommerce checkout field you want to customize
            $fields = WC()->checkout()->get_checkout_fields();
            if(get_option('checkout_fields_editor_initial')) {
                $fields = get_option('checkout_fields_editor_initial');
            } else {
                update_option('checkout_fields_editor_initial', $fields);
            }
            
            foreach ($fields as $section => $section_fields) {
                foreach ($section_fields as $field_key => $field) {
                    add_settings_field(
                        $field_key . '_label',
                        __($field['label'] . ' - ' . $section, 'custom-checkout-fields-editor'),
                        array($this, 'settings_field_render'),
                        'checkoutFieldsEditor',
                        'checkout_fields_editor_section',
                        array(
                            'field_key' => $field_key,
                            'section' => $section,
                            'label' => isset($field['label']) ? $field['label'] : '',
                            'placeholder' => isset($field['placeholder']) ? $field['placeholder'] : '',
                            'required' => isset($field['required']) ? $field['required'] : false,
                        )
                    );
                }
            }

            foreach ($this->emails as $key => $label) {
                register_setting('custom_emails_group', "custom_email_{$key}_content");
            }

            register_setting('custom_sms_group', 'auth_token');
            register_setting('custom_sms_group', 'accountSid');

            register_setting('custom_gtm_group', 'gtm_head');
            register_setting('custom_gtm_group', 'gtm_body');
        }

        public function add_settings_page() {
            add_menu_page(
                'Goat Database',    
                'Goat Database',             
                'manage_options',        
                'goat_database_settings',    
                array($this, 'display_settings_page'),  
                'dashicons-tickets',    
                99                      
            );

            add_submenu_page(
                'goat_database_settings',
                'Raffles',
                'Raffles',
                'manage_options',
                'edit.php?post_type=goat_raffles'
            );

            add_submenu_page(
                'goat_database_settings',
                'Feedback',
                'Feedback',
                'manage_options',
                'edit.php?post_type=goat_feedback'
            );

            add_submenu_page(
                'goat_database_settings',
                'Winners',
                'Winners',
                'manage_options',
                'edit.php?post_type=previous_winners'
            );

            add_submenu_page(
                'goat_database_settings',
                'Checkout fields',
                'Checkout fields',
                'manage_options',
                'goat_checkout_fields',
                array($this, 'display_editor_page')
            );

            add_submenu_page(
                'goat_database_settings',
                'Modals settings',
                'Modals settings',
                'manage_options',
                'admin.php?page=acf-options-modals'
            );
            add_submenu_page(
                'goat_database_settings',
                'Stripe',
                'Stripe',
                'manage_options',
                'goat_stripe_settings',
                array($this, 'display_stripe_page')
            );
            add_submenu_page(
                'goat_database_settings',
                'Emails',
                'Emails',
                'manage_options',
                'goat_emails',
                array($this, 'display_emails_page')
            );
            add_submenu_page(
                'goat_database_settings',
                'SMS',
                'SMS',
                'manage_options',
                'sms',
                array($this, 'display_sms_page')
            );
            add_submenu_page(
                'goat_database_settings',
                'GTM',
                'GTM',
                'manage_options',
                'gtm',
                array($this, 'display_gtm_page')
            );
            add_submenu_page(
                'goat_database_settings',
                'Claimed',
                'Claimed',
                'manage_options',
                'goat_claimed',
                array($this, 'display_claimed_page')
            );
            add_submenu_page(
                'goat_database_settings',
                'Log',
                'Log',
                'manage_options',
                'goat_log_page',
                array($this, 'display_log_page')
            );
            add_submenu_page(
                'goat_database_settings',
                'Migration tool',
                'Migration tool',
                'manage_options',
                'goat_migration_tool',
                array($this, 'display_migration_page')
            );

        }

        public function display_editor_page() {
            include realpath(dirname(__FILE__) . '/../../templates/checkout-fields-editor/fields-editor-page.php');
        }

        public function display_settings_page() {
            include realpath(dirname(__FILE__) . '/../../templates/database/database-page.php');
        }

        public function display_modals_page() {
            include realpath(dirname(__FILE__) . '/../../templates/database/database-modals-editor.php');
        }

        public function display_log_page() {
            include realpath(dirname(__FILE__) . '/../../templates/database/database-log.php');
        }

        public function display_stripe_page() {
            include realpath(dirname(__FILE__) . '/../../templates/database/database-stripe.php');
        }

        public function display_claimed_page() {
            include realpath(dirname(__FILE__) . '/../../templates/database/database-claimed.php');
        }

        public function display_emails_page() {
            extract(['emails' => $this->emails]);
            include realpath(dirname(__FILE__) . '/../../templates/database/database-emails.php');
        }

        public function display_sms_page() {
            include realpath(dirname(__FILE__) . '/../../templates/database/database-sms.php');
        }

        public function display_gtm_page() {
            include realpath(dirname(__FILE__) . '/../../templates/database/database-gtm.php');
        }


        // TODO: refactor many functions

        // public function display_documentation_page() {
        //     include realpath(dirname(__FILE__) . '/../../templates/database/database-documentation.php');
        // }

        public function display_migration_page() {
            include realpath(dirname(__FILE__) . '/../../templates/database/database-migration.php');
        }

        public function goat_enqueue_scripts() {
            wp_enqueue_style('goat-admin-styles', goat_raffles_url . '/assets/css/goat-admin.css?new-version-100');
            wp_enqueue_script('goat-fields-editor-scripts', goat_raffles_url . '/assets/js/goat-fields-editor.js', array('jquery'), '1.0', true);
        }

        public function goat_raffles_run_code() {
            // Verify the nonce for security
            if (isset($_POST['goat_raffles_nonce']) && wp_verify_nonce($_POST['goat_raffles_nonce'], 'goat_raffles_action')) {
                try {
                    if (class_exists('WC_Payment_Gateway')) {
                        require_once realpath(dirname(__FILE__) . '/../checkout/class-goat-payments.php');
                        $Goat_Stripe_Gateway = new Goat_Stripe_Gateway();
                    }

                    $stripe = new \Stripe\StripeClient($Goat_Stripe_Gateway->secret_key);
                    
                    $result = $stripe->webhookEndpoints->create([
                        'enabled_events' => ['payment_intent.succeeded', 'invoice.paid', 'invoice.payment_failed'],
                        'url' => get_home_url() . '?stripe_webhook=true',
                    ]);
                    
                    if(get_option('goat_raffles_webhook_id')) {
                        $stripe->webhookEndpoints->delete(get_option('goat_raffles_webhook_id'), []);
                    }
                    
                    update_option('goat_raffles_signing_secret', $result->secret);
                    update_option('goat_raffles_webhook_id', $result->id);
                    
                } catch (Exception $e) {
                    wp_die($e->getMessage());     
                }
                
                // After running the code, you can redirect back to the settings page
                wp_redirect(admin_url('admin.php?page=goat_stripe_settings&status=success'));
                exit;
            } else {
                wp_die('Invalid request');
            }
        }

    }
endif;

$Goat_database = new Goat_database();