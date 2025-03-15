<?php
// Include the necessary files manually
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_raffles') ) :
    

    class Goat_raffles {
        public function __construct() {
            add_shortcode('goat_raffles_shortcode', array($this, 'goat_raffles_shortcode'));
            // add_action('process_goat_raffle_users',  array($this, 'process_goat_raffle_users_in_batches'), 10, 1);
            add_action('save_post', array($this, 'custom_post_published_action'), 10, 3);
            add_action('admin_enqueue_scripts', array($this, 'enqueue_custom_modal_script'));
            add_action('process_goat_raffle_entries', array($this, 'process_goat_raffle_entries'));
        }
        
        public function enqueue_custom_modal_script($hook) {
            // Load the script only on the post edit screen
            if ($hook === 'post-new.php') {
               wp_enqueue_script('custom-modal-script', goat_raffles_url . '/assets/js/goat-accum-entries.js', ['jquery'], '1.0', true);

                // Pass data to JavaScript
                wp_localize_script('custom-modal-script', 'customModalData', [
                    'postType' => get_post_type(),
                    'gif' => wp_get_attachment_image(1901, 'full', false, ['style' => 'width: 300px; height: auto']),
                ]);
            }
        }


        public function goat_raffles_shortcode($atts) {
            $custom_atts = shortcode_atts( array(
                'class' => ''    
            ), $atts ); 

            if(class_exists('Goat_raffle')){
                $args = [
                    'post_type' => 'goat_raffles',
                    'posts_per_page' => -1,
                    'orderby' => 'meta_value', // or 'meta_value_num' if it's numeric
                    'order' => 'ASC',
                    'meta_key' => '_goat_raffle_end_date', // the custom meta field you want to order by
                    'meta_query' => array(
                        array(
                            'key' => '_goat_is_attached',
                            'compare' => 'EXISTS', // check that _goat_is_attached does not exist
                        ),
                    ),
                ];
                $query = new WP_Query($args);
                if($query -> have_posts()) {
                    while($query -> have_posts()) {
                        $query -> the_post();

                        $endDate = get_post_meta(get_the_ID(), '_goat_raffle_end_date', true);
                        $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));
                  
                        if(strtotime($time->format('d.m.Y, H:i:s')) < strtotime($endDate)) {
                            echo do_shortcode('[goat_raffle_small_shortcode class="' . $custom_atts['class'] .'" id="' . get_the_ID() . '"]');
                        }
                    }
                    wp_reset_postdata();
                }
                $args = [
                    'post_type' => 'goat_raffles',
                    'posts_per_page' => -1,
                    'orderby' => 'meta_value', // or 'meta_value_num' if it's numeric
                    'order' => 'ASC',
                    'meta_key' => '_goat_raffle_end_date', // the custom meta field you want to order by
                    'meta_query' => array(
                        array(
                            'key' => '_goat_is_attached',
                            'compare' => 'NOT EXISTS', // check that _goat_is_attached does not exist
                        ),
                    ),
                ];
                $query = new WP_Query($args);
                if($query -> have_posts()) {
                    while($query -> have_posts()) {
                        $query -> the_post();

                        $endDate = get_post_meta(get_the_ID(), '_goat_raffle_end_date', true);
                        $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));
                  
                        if(strtotime($time->format('d.m.Y, H:i:s')) < strtotime($endDate)) {
                            echo do_shortcode('[goat_raffle_small_shortcode class="' . $custom_atts['class'] .'" id="' . get_the_ID() . '"]');
                        }
                    }
                    wp_reset_postdata();
                }
            } else {
                echo 'Goat_raffle shortcode is missing in the plugin.';
            }
        }

        // function custom_post_published_action( $post_id, $post, $update ) {
        //     if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
        //         return;
        //     }

        //      // Ensure this is for the specific custom post type (replace 'my_custom_post_type')
        //      if ('goat_raffles' === get_post_type( $post_id ) ) {
                
        //         // Check if the post is being published for the first time
        //         if ($update && 'publish' === $post->post_status ) {
        //             if (!get_post_meta($post_id, '_server_seed', true)) {
                   
                       
        //                 // Generate initial meta fields
        //                 update_post_meta($post_id, '_nonce', generate_short_id());
        //                 update_post_meta($post_id, '_client_seed_prefix', generate_short_id());
        //                 update_post_meta($post_id, '_server_seed', generate_short_id($length = 8));
        
        //                 // Schedule the batch process if not already scheduled
        //                 // if (!wp_next_scheduled('process_goat_raffle_users', [$post_id, 0])) {
        //                     // goat_raffles_log_error('bbbb');
        //                     // wp_schedule_single_event(time() + 10, 'process_goat_raffle_users', [$post_id, 0, 0]);
        //                 // }
        //                  // Schedule all parallel processes
        //                 // $parallel_batches = 1;
        //                 // for ($i = 0; $i < $parallel_batches; $i++) {
        //                     // wp_schedule_single_event(time(), 'process_goat_raffle_users', [$post_id]);
        //                 // }

        //                 set_time_limit(0);
        //                 $users = get_users();
        //                 // $total_users = count($users);
        //                 // $batch_size = 10000; // Define batch size
        //                 // $parallel_batches = 1; // Number of parallel batches
        //                 // $users_per_parallel = ceil($total_users / $parallel_batches);
                    
        //                 // // Calculate the range of users for this parallel index
        //                 // $start_index = $parallel_index * $users_per_parallel;
        //                 // $end_index = min(($parallel_index + 1) * $users_per_parallel, $total_users);
                    
        //                 // // Get the subset of users for this parallel process
        //                 // $parallel_users = array_slice($users, $start_index, $users_per_parallel);
                    
        //                 // // Divide the users for the current batch within this parallel process
        //                 // $offset = $batch_index * $batch_size;
        //                 // $user_batch = array_slice($parallel_users, $offset, $batch_size);
            
        //                 $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
        //                 $table_name = $wpdb->prefix . 'raffle_entries';
            
                        
                        
        //                 // Process this batch
        //                 $values = [];
        //             //     if(!empty($users)) {
        //             //       update_option('started_entries_' . $post_id, true);
        //             //   }
            
        //     foreach ( $users as $user) {
        //         $user_entries = get_user_meta($user->ID, '_raffles_entries', true);
        //         for ($i = 0; $i < $user_entries; $i++) {
        //             $entry_number = generate_short_id();
        //             $client_seed_prefix = get_post_meta($post_id, '_client_seed_prefix', true);
        //             while ($client_seed_prefix === $entry_number) {
        //                 $entry_number = generate_short_id();
        //             }
        //             $values[] = $wpdb->prepare(
        //                 "(%d, %d, %d, %s, %s, %d)",
        //                 $user->ID,
        //                 1,
        //                 0,
        //                 $entry_number,
        //                 $entry_number . '-' . $client_seed_prefix,
        //                 $post_id
        //             );
        //         }
        //     }
        //     if (!empty($values)) {
        //         $query = "INSERT INTO $table_name (user_id, entries, is_public, entry_code, client_seed, raffle_id) VALUES " . implode(', ', $values);
        //         $wpdb->query($query);
        //     }
        //             }
        //         }
        //     }
        // }
        public function custom_post_published_action($post_id, $post, $update) {
            if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
                return;
            }
        
            if ('goat_raffles' === get_post_type($post_id)) {
                if ($update && 'publish' === $post->post_status) {
                    update_post_meta($post_id, '_nonce', generate_short_id());
                    update_post_meta($post_id, '_client_seed_prefix', generate_short_id());
                    update_post_meta($post_id, '_server_seed', generate_short_id($length = 8));

                    $end_date = get_post_meta($post_id, '_goat_raffle_end_date', true);
        
                    if ($end_date) {
                        // Convert the end date to a timestamp in the 'Australia/Sydney' timezone
                        $datetime = new DateTime($end_date, new DateTimeZone('Australia/Sydney'));
                        $end_timestamp = $datetime->getTimestamp();
        
                        // Calculate the timestamp for one week before the raffle end date
                        $week_before_timestamp = $end_timestamp - WEEK_IN_SECONDS;
        
                        // Ensure the timestamp is in the future
                        $current_time = (new DateTime("now", new DateTimeZone('Australia/Sydney')))->getTimestamp();
                        if ($week_before_timestamp > $current_time) {
                            wp_schedule_single_event(
                                $week_before_timestamp,
                                'process_goat_raffle_entries',
                                [$post_id]
                            );
                        } else {
                            // Optionally log or handle cases where the week-before time is in the past
                            // goat_raffles_log_error("The scheduled time for post $post_id is in the past.");

                             // Add your existing code to process and insert raffle entries here.
                            set_time_limit(0);

                            $users = get_users();
                            $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
                            $table_name = $wpdb->prefix . 'raffle_entries';

                            $values = [];
                            foreach ($users as $user) {
                                $user_entries = get_user_meta($user->ID, '_raffles_entries', true);
                                for ($i = 0; $i < $user_entries; $i++) {
                                    $entry_number = generate_short_id();
                                    $client_seed_prefix = get_post_meta($post_id, '_client_seed_prefix', true);
                                    while ($client_seed_prefix === $entry_number) {
                                        $entry_number = generate_short_id();
                                    }
                                    $values[] = $wpdb->prepare(
                                        "(%d, %d, %d, %s, %s, %d)",
                                        $user->ID,
                                        1,
                                        0,
                                        $entry_number,
                                        $entry_number . '-' . $client_seed_prefix,
                                        $post_id
                                    );
                                }
                            }

                            if (!empty($values)) {
                                $query = "INSERT INTO $table_name (user_id, entries, is_public, entry_code, client_seed, raffle_id) VALUES " . implode(', ', $values);
                                $wpdb->query($query);
                            }
                        }
                    }
                }
            }
        }

        public function process_goat_raffle_entries($post_id) {
            // Add your existing code to process and insert raffle entries here.
            set_time_limit(0);

            $users = get_users();
            $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
            $table_name = $wpdb->prefix . 'raffle_entries';

            $values = [];
            foreach ($users as $user) {
                $user_entries = get_user_meta($user->ID, '_raffles_entries', true);
                for ($i = 0; $i < $user_entries; $i++) {
                    $entry_number = generate_short_id();
                    $client_seed_prefix = get_post_meta($post_id, '_client_seed_prefix', true);
                    while ($client_seed_prefix === $entry_number) {
                        $entry_number = generate_short_id();
                    }
                    $values[] = $wpdb->prepare(
                        "(%d, %d, %d, %s, %s, %d)",
                        $user->ID,
                        1,
                        0,
                        $entry_number,
                        $entry_number . '-' . $client_seed_prefix,
                        $post_id
                    );
                }
            }

            if (!empty($values)) {
                $query = "INSERT INTO $table_name (user_id, entries, is_public, entry_code, client_seed, raffle_id) VALUES " . implode(', ', $values);
                $wpdb->query($query);
            }
        }
        

        // function process_goat_raffle_users_in_batches($post_id, $batch_index, $isFinal) {
        //     // goat_raffles_log_error('cccc:' . $batch_index);
        //     $users = get_users();
        //     $batch_size = 10; // Define batch size
        //     $total_users = count($users);
        //     $batches = ceil($total_users / $batch_size);
        
        //     if ($batch_index < $batches) {
        //         $offset = ($batch_index) * $batch_size;
        //         $user_batch = array_slice($users, $offset, $batch_size);
        
        //         $usersInfo = get_post_meta($post_id, '_goat_raffle_users', true) ?: [];
        
        //         foreach ($user_batch as $user) {
        //             $userEntries = get_user_meta($user->ID, '_raffles_entries', true);
        //             if (get_user_meta($user->ID, '_tier_id', true)) {
        //                 for ($i = 0; $i < $userEntries; $i++) {
        //                     $entryNumber = generate_short_id();
        //                     $clientSeedPrefix = get_post_meta($post_id, '_client_seed_prefix', true);
        //                     while ($clientSeedPrefix === $entryNumber) {
        //                         $entryNumber = generate_short_id();
        //                     }
        //                     $usersInfo[] = [
        //                         'id' => $user->ID,
        //                         'entries' => 1,
        //                         'is_public' => false,
        //                         'entry_code' => $entryNumber,
        //                         'client_seed' => $entryNumber . '-' . $clientSeedPrefix
        //                     ];
        //                 }
        //             }
        //         }
        //         update_post_meta($post_id, '_goat_raffle_users', $usersInfo);
        
        //         // Schedule next batch
        //         // if($isFinal < 10000) {
        //             wp_schedule_single_event(time(), 'process_goat_raffle_users', [$post_id, $batch_index+1, $isFinal++]);
        //         // }
        //     }
        // }
        
        // public function process_goat_raffle_users_in_batches($post_id, $parallel_index, $batch_index) {
        //     // Fetch all users
        //     $users = get_users();
        //     $total_users = count($users);
        //     $batch_size = 1; // Define batch size
        //     $parallel_batches = 100; // Number of parallel batches
        //     $users_per_parallel = ceil($total_users / $parallel_batches);
        
        //     // Calculate the range of users for this parallel index
        //     $start_index = $parallel_index * $users_per_parallel;
        //     $end_index = min(($parallel_index + 1) * $users_per_parallel, $total_users);
        
        //     // Get the subset of users for this parallel process
        //     $parallel_users = array_slice($users, $start_index, $users_per_parallel);
        
        //     // Divide the users for the current batch within this parallel process
        //     $offset = $batch_index * $batch_size;
        //     $user_batch = array_slice($parallel_users, $offset, $batch_size);
        
        //     // Process this batch
        //     $usersInfo = get_post_meta($post_id, '_goat_raffle_users', true) ?: [];
        
        //     foreach ($user_batch as $user) {
        //         $userEntries = get_user_meta($user->ID, '_raffles_entries', true);
        //         // if (get_user_meta($user->ID, '_tier_id', true)) {
        //             for ($i = 0; $i < $userEntries; $i++) {
        //                 $entryNumber = generate_short_id();
        //                 $clientSeedPrefix = get_post_meta($post_id, '_client_seed_prefix', true);
        //                 while ($clientSeedPrefix === $entryNumber) {
        //                     $entryNumber = generate_short_id();
        //                 }
        //                 $usersInfo[] = [
        //                     'id' => $user->ID,
        //                     'entries' => 1,
        //                     'is_public' => false,
        //                     'entry_code' => $entryNumber,
        //                     'client_seed' => $entryNumber . '-' . $clientSeedPrefix
        //                 ];
        //             }
        //         // }
        //     }
        
        //     update_post_meta($post_id, '_goat_raffle_users', $usersInfo);
        
        //     // Schedule the next batch within this parallel process
        //     if (($batch_index + 1) * $batch_size < count($parallel_users)) {
        //         wp_schedule_single_event(time(), 'process_goat_raffle_users', [$post_id, $parallel_index, $batch_index + 1]);
        //     }
        // }

        // public function process_goat_raffle_users_in_batches($post_id, $parallel_index, $batch_index) {
        //     // Fetch all users
        //     $users = get_users();
        //     $total_users = count($users);
        //     $batch_size = 50; // Define batch size
        //     $parallel_batches = 1; // Number of parallel batches
        //     $users_per_parallel = ceil($total_users / $parallel_batches);
        
        //     // Calculate the range of users for this parallel index
        //     $start_index = $parallel_index * $users_per_parallel;
        //     $end_index = min(($parallel_index + 1) * $users_per_parallel, $total_users);
        
        //     // Get the subset of users for this parallel process
        //     $parallel_users = array_slice($users, $start_index, $users_per_parallel);
        
        //     // Divide the users for the current batch within this parallel process
        //     $offset = $batch_index * $batch_size;
        //     $user_batch = array_slice($parallel_users, $offset, $batch_size);

        //     $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
        //     $table_name = $wpdb->prefix . 'raffle_entries';
        
        
        //     // Process this batch
        //     foreach ($user_batch as $user) {
        //         // goat_raffles_log_error(print_r($user, true));
        //         $user_entries = get_user_meta($user->ID, '_raffles_entries', true);
        
        //         for ($i = 0; $i < $user_entries; $i++) {
        //             $entry_number = generate_short_id();
        //             $client_seed_prefix = get_post_meta($post_id, '_client_seed_prefix', true);
        //             while ($client_seed_prefix === $entry_number) {
        //                 $entry_number = generate_short_id();
        //             }
        
        //             // Insert entry into custom table
        //             $wpdb->insert(
        //                 $table_name,
        //                 [
        //                     'user_id' => $user->ID,
        //                     'entries' => 1,
        //                     'is_public' => 0,
        //                     'entry_code' => $entry_number,
        //                     'client_seed' => $entry_number . '-' . $client_seed_prefix,
        //                     'raffle_id' => $post_id,
        //                 ],
        //                 [
        //                     '%d', // user_id
        //                     '%d', // entries
        //                     '%d', // is_public
        //                     '%s', // entry_code
        //                     '%s', // client_seed
        //                     '%d', // raffle_id
        //                 ]
        //             );
        //         }
        //     }
        
        //     // Schedule the next batch within this parallel process
        //     if (($batch_index + 1) * $batch_size < count($parallel_users)) {
        //         wp_schedule_single_event(time(), 'process_goat_raffle_users', [$post_id, $parallel_index, $batch_index + 1]);
        //     }
        // }

//         public function process_goat_raffle_users_in_batches($post_id) {
//             // Fetch all users
//             set_time_limit(0);
//             $users = get_users();
//             // $total_users = count($users);
//             // $batch_size = 10000; // Define batch size
//             // $parallel_batches = 1; // Number of parallel batches
//             // $users_per_parallel = ceil($total_users / $parallel_batches);
        
//             // // Calculate the range of users for this parallel index
//             // $start_index = $parallel_index * $users_per_parallel;
//             // $end_index = min(($parallel_index + 1) * $users_per_parallel, $total_users);
        
//             // // Get the subset of users for this parallel process
//             // $parallel_users = array_slice($users, $start_index, $users_per_parallel);
        
//             // // Divide the users for the current batch within this parallel process
//             // $offset = $batch_index * $batch_size;
//             // $user_batch = array_slice($parallel_users, $offset, $batch_size);

//             $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
//             $table_name = $wpdb->prefix . 'raffle_entries';

            
            
//             // Process this batch
//             $values = [];
//             if(!empty($users)) {
//               update_option('started_entries_' . $post_id, true);
//           }

// foreach ( $users as $user) {
//     $user_entries = get_user_meta($user->ID, '_raffles_entries', true);
//     for ($i = 0; $i < $user_entries; $i++) {
//         $entry_number = generate_short_id();
//         $client_seed_prefix = get_post_meta($post_id, '_client_seed_prefix', true);
//         while ($client_seed_prefix === $entry_number) {
//             $entry_number = generate_short_id();
//         }
//         $values[] = $wpdb->prepare(
//             "(%d, %d, %d, %s, %s, %d)",
//             $user->ID,
//             1,
//             0,
//             $entry_number,
//             $entry_number . '-' . $client_seed_prefix,
//             $post_id
//         );
//     }
// }
// if (!empty($values)) {
//     $query = "INSERT INTO $table_name (user_id, entries, is_public, entry_code, client_seed, raffle_id) VALUES " . implode(', ', $values);
//     $wpdb->query($query);
// }

// update_option('started_entries_' . $post_id, false);
//             // // Schedule the next batch within this parallel process
//             // if (($batch_index + 1) * $batch_size < count($parallel_users)) {
//             //     wp_schedule_single_event(time() + 1, 'process_goat_raffle_users', [$post_id, $parallel_index, $batch_index + 1]);
//             // }
//         }
        
    }
endif;
$Goat_raffles = new Goat_raffles();