<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_order_statuses') ) :
    class Goat_order_statuses {
        public function __construct() {
            add_action('woocommerce_order_status_changed', [$this, 'on_order_status_changed'], 10, 4);

            
            include realpath(dirname(__FILE__) . '/class-goat-emails.php');
            $this->emails = new Goat_Email_Sender();
        }

        public function on_order_status_changed($order_id, $old_status, $new_status, $order) {

            $source = $order->get_meta('_wc_order_attribution_utm_source');
            
            if ($source !== 'Remote') {
                error_log("Order #$order_id skipped because source is not 'Remote'. Source: $source");
                return;
            }

            $status_to_email_type = [
                'processing' => 'store_order_confirmed',
                'completed' => 'store_order_delivered',
                'failed' => 'payment_failed',
                'cancelled' => 'subscription_cancelled',
            ];
        
            if (!array_key_exists($new_status, $status_to_email_type)) {
                return;
                error_log('Email types:' . print_r($status_to_email_type, true));
            }
        
            $email_type = $status_to_email_type[$new_status];
        
            $to = $order->get_billing_email();
            $data = [
                'first_name' => $order->get_billing_first_name(),
                'subject' => ucfirst($new_status) . ' Order Update',
                'order_id' => $order_id,
                'order_status' => ucfirst($new_status),
                'order_total' => wc_price($order->get_total()),
                'date' => $order->get_date_created()->format('F j, Y'),
                'billing_address' => $order->get_formatted_billing_address(),
                'billing_email' => $order->get_billing_email(),
                'billing_phone' => $order->get_billing_phone(),
            ];
        
            $this->emails->send_email($email_type, $to, $data);
        }        

    }
endif;
$Goat_order_statuses = new Goat_order_statuses();