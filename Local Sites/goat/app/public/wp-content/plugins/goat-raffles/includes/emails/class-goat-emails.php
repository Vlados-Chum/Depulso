<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_Email_Sender') ) :
    class Goat_Email_Sender {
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
            'store_order_delivered' => 'Store Order Delivered',
            'minor_prize_won' => 'Minor Prize Won',
            'minor_prize_reminder' => 'Minor Prize Reminder'
        ];

        public function __construct() {

        }

        public function send_email($email_type, $to, $data) {
            error_log('Function send_email starded with email type: ' . $email_type);

            if (!isset($this->emails[$email_type])) {
                return false;
            }
            
            $index = 0;
            foreach($this->emails as $i => $email) {
                $index++;

                if($i === $email_type) {
                    break;
                }
            }

            $content = get_option("custom_email_{$email_type}_content");
            $content = apply_filters('the_content', $content);

            if (!$content) {
                return 'no content';
            }

            // Replace placeholders.
            $content = $this->replace_placeholders($content, $data);

            ob_start();
            extract(['text' => $content]);
            include realpath(dirname(__FILE__) . '/../../templates/emails/email-' . $index . '.php');
            $finalContent = ob_get_clean();

            ob_start();
            extract(['content' => $finalContent]);
            include realpath(dirname(__FILE__) . '/../../templates/emails/email.php');
            $emailContent = ob_get_clean();

            // Send email.
            wp_mail(
                $to,
                $data['subject'] ?? $this->emails[$email_type],
                $emailContent,
                ['Content-Type: text/html; charset=UTF-8']
            );

            return 'sended';
        }

        private function replace_placeholders($content, $data) {
            foreach ($data as $key => $value) {
                $content = str_replace("{" . strtoupper($key) . "}", $value, $content);
            }

            return $content;
        }
    }
endif;