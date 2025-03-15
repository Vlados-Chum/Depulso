<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


if( ! class_exists('Goat_claimed') ) :
    class Goat_claimed {
        public function __construct() {
            add_action('wp_ajax_claim_prize', [$this, 'handle_claim_prize']);
            add_action('wp_ajax_nopriv_claim_prize', [$this, 'handle_claim_prize']);
        }
        public function handle_claim_prize() {
            // Check nonce for security
            if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'claim_prize_nonce')) {
                wp_send_json_error(['message' => 'Nonce verification failed']);
            }

            if (isset($_POST['prize_id'])) {
                $prize_id = $_POST['prize_id'];
                $first_name = sanitize_text_field($_POST['first_name']);
                $last_name = sanitize_text_field($_POST['last_name']);
                $phone = sanitize_text_field($_POST['phone']);
                $address = sanitize_textarea_field($_POST['address']);

                // Update the winner's details
                update_post_meta($prize_id, '_first_name', $first_name);
                update_post_meta($prize_id, '_last_name', $last_name);
                update_post_meta($prize_id, '_phone', $phone);
                update_post_meta($prize_id, '_address', $address);

                // Update the prize status to 'Ready to Send'
                update_post_meta($prize_id, '_status', 'Ready to Send');

                // Return success response
                wp_send_json_success();
            }

            wp_send_json_error();
        }
    }
endif;
$Goat_claimed = new Goat_claimed();

// Hook to display the notification in the admin panel
add_action('admin_notices', 'display_prize_claimed_notification');

// Function to display the notification
function display_prize_claimed_notification() {
    // Get the number of winners who claimed their prize
    $claimed_winners = get_posts([
        'post_type' => 'previous_winners',
        'meta_key' => '_status',  // Check status field
        'meta_value' => 'Ready to send',  // Only those with claimed status
        'posts_per_page' => -1,  // Get all claimed prizes
    ]);

    if ($claimed_winners) {
        $claimed_count = count($claimed_winners);

        // Display the notification if there are new claimed prizes
        echo '<div class="notice notice-success is-dismissible">';
        echo '<p><strong>' . $claimed_count . ' new winner(s) have claimed their prize(s)!</strong></p>';
        echo '</div>';
    }
}

// Optionally, you can clear the notification once it's been acknowledged
add_action('admin_init', 'clear_prize_claimed_notification');

// Function to clear the notification once acknowledged
function clear_prize_claimed_notification() {
    if (isset($_GET['dismiss_claimed_notification'])) {
        // Clear the flag or reset it when the notification is dismissed
        delete_transient('new_claimed_prizes_notification');
    }
}

// Trigger the notification once a new prize is claimed (after form submission)
add_action('save_post_previous_winners', 'check_and_trigger_claimed_notification', 10, 3);

function check_and_trigger_claimed_notification($post_id, $post, $update) {
    // Check if this is a new winner post and prize is marked as claimed
    if ('previous_winners' === get_post_type($post_id) && 'Ready to send' === get_post_meta($post_id, '_status', true)) {
        // Set a transient or custom flag to trigger the notification
        set_transient('new_claimed_prizes_notification', true, 60 * 60 * 48); // 1 hour expiry
    }
}
