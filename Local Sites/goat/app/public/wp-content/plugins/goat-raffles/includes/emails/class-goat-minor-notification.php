<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_minor_notification') ) :
    class Goat_minor_notification {
        public function __construct() {
            add_action('send_weekly_email_reminder', [$this, 'weekly_email_reminder_callback']);
        }
   
        public function weekly_email_reminder_callback($first_name, $unique_id, $email, $phone, $raffle_id, $winner_id) {
            $option_name = "weekly_email_reminder_count_{$unique_id}";
        
            // Logic to track the number of reminders sent (1 through 4)
            $max_reminders = 4;
            $current_reminder = get_option($option_name, 0);
            $days_left_map = [21, 14, 7, 1];
        
            goat_raffles_log_error($current_reminder . ' - ' . $max_reminders);
            goat_raffles_log_error(get_post_meta($winner_id, '_first_name', true));
            if ($current_reminder < $max_reminders && !get_post_meta($winner_id, '_first_name', true)) {
                goat_raffles_log_error('email sended');
                $current_reminder++;
                update_option($option_name, $current_reminder);
        
                // Calculate days left
                $days_left = $days_left_map[$current_reminder - 1];    
                
                include realpath(dirname(__FILE__) . '/includes/emails/class-goat-emails.php');
                $Goat_Email_Sender = new Goat_Email_Sender();
                $Goat_Email_Sender->send_email('minor_prize_reminder', $email, [
                    'first_name' => $first_name,
                    'days' => $days_left,
                    'prize_name' => get_the_title($raffle_id),
                    'subject' => "Don't Forget You Prize"
                ]);

                include realpath(dirname(__FILE__) . '/includes/emails/class-goat-sms.php');
                $Goat_Sms = new Goat_Sms();
                $Goat_Sms->send_message('minor_prize_reminder', $phone, [
                    'first_name' => $first_name,
                    'days' => $days_left,
                    'prize_name' => get_the_title($raffle_id)
                ]);

            } else {
                wp_clear_scheduled_hook('send_weekly_email_reminder');
                delete_option($option_name);
            }
        }
    }
endif;
$Goat_minor_notification = new Goat_minor_notification();