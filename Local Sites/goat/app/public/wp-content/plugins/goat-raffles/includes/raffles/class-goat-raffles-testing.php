<?php
if (!defined('ABSPATH')) exit;

if (!class_exists('Goat_Raffles_Processor')):

    class Goat_Raffles_Processor {
        private $batch_size = 500; // Number of entries to process in each batch

        public function __construct() {
            // Hook for processing raffles
            add_action('goat_process_raffles', [$this, 'process_all_raffles']);
            
            // Schedule the event if not already scheduled
            add_action('admin_init', [$this, 'add_event']);

            // Add custom interval for 30 seconds
            add_filter('cron_schedules', [$this, 'add_cron_intervals']);
        }

        public function add_event() {
            if (!wp_next_scheduled('goat_process_raffles')) {
                wp_schedule_event(time() + 30, 'thirty_seconds', 'goat_process_raffles');
            }
        }

        /**
         * Add custom cron interval for 30 seconds
         */
        public function add_cron_intervals($schedules) {
            $schedules['thirty_seconds'] = [
                'interval' => 30,
                'display' => __('Every 30 Seconds')
            ];
            return $schedules;
        }

        /**
         * Process all active raffles
         */
        public function process_all_raffles() {
            global $wpdb;

            // Query all active raffles
            $args = [
                'post_type' => 'goat_raffles',
                'posts_per_page' => -1,
                'post_status' => 'publish',
            ];
            $raffle_query = new WP_Query($args);

            if ($raffle_query->have_posts()) {
                while ($raffle_query->have_posts()) {
                    $raffle_query->the_post();
                    $raffle_id = get_the_ID();

                    if (get_post_meta($raffle_id, '_goat_end_date', true) < date('Y-m-d H:i:s')) {
                        // Process this raffle's entries
                        $this->process_raffle_entries($raffle_id);
                    }
                }
                wp_reset_postdata();
            }
        }

        /**
         * Process entries for a single raffle in batches
         */
        private function process_raffle_entries($raffle_id) {
            $offset = (int) get_post_meta($raffle_id, '_raffle_last_offset', true);
            global $wpdb;
            $custom_db = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
            $table_name = 'raffle_entries';

            // Query the next batch of users for processing
            $results = $wpdb->get_results($wpdb->prepare(
                "SELECT user_id, meta_value AS entries 
                FROM {$wpdb->usermeta} 
                WHERE meta_key = '_raffles_entries' 
                AND meta_value > 0 
                LIMIT %d OFFSET %d",
                $this->batch_size,
                $offset
            ));

            if (empty($results)) {
                // No more users to process, mark raffle as completed
                update_post_meta($raffle_id, '_raffle_processing_complete', 1);
                return;
            }

            foreach ($results as $result) {
                $user_id = $result->user_id;
                $user_entries = (int) $result->entries;
                $client_seed_prefix = get_post_meta($raffle_id, '_client_seed_prefix', true);

                // Process user entries
                for ($i = 0; $i < $user_entries; $i++) {
                    $entry_number = $this->generate_unique_entry($raffle_id, $client_seed_prefix);

                    // Insert into raffle entries table
                    $custom_db->insert(
                        $table_name,
                        [
                            'user_id' => $user_id,
                            'raffle_id' => $raffle_id,
                            'entries' => 1,
                            'entry_code' => $entry_number,
                            'client_seed' => "{$entry_number}-{$client_seed_prefix}",
                            'is_public' => 0,
                        ],
                        [
                            '%d', '%d', '%d', '%s', '%s', '%d'
                        ]
                    );
                }

                // Reset user's entries after processing
                update_user_meta($user_id, '_raffles_entries', 0);
            }

            // Update offset for the next batch
            $new_offset = $offset + $this->batch_size;
            update_post_meta($raffle_id, '_raffle_last_offset', $new_offset);
        }

        /**
         * Generate a unique entry number
         */
        private function generate_unique_entry($raffle_id, $client_seed_prefix) {
            do {
                $entry_number = wp_generate_password(8, false);
            } while ($entry_number === $client_seed_prefix);

            return $entry_number;
        }
    }

endif;

// Initialize the class
new Goat_Raffles_Processor();
