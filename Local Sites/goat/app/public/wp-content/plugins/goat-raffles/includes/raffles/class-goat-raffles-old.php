<?php
// Include the necessary files manually
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_raffles') ) :
    

    class Goat_raffles {
        public function __construct() {
            add_shortcode('goat_raffles_shortcode', array($this, 'goat_raffles_shortcode'));
            add_action('save_post', array($this, 'custom_post_published_action'),  10, 3 );
        }

        public function goat_raffles_shortcode($atts) {
            $custom_atts = shortcode_atts( array(
                'class' => ''    
            ), $atts ); 

            if(class_exists('Goat_raffle')){
                $args = [
                    'post_type' => 'goat_raffles',
                    'posts_per_page' => -1,
                    'order_by' => 'date',
                    'order' => 'ASC',
                    'meta_key' => '_goat_is_attached',
                    'meta_compare'   => 'EXISTS',
                ];
                $query = new WP_Query($args);
                if($query -> have_posts()) {
                    while($query -> have_posts()) {
                        $query -> the_post();

                        echo do_shortcode('[goat_raffle_small_shortcode class="' . $custom_atts['class'] .'" id="' . get_the_ID() . '"]');
                    }
                    wp_reset_postdata();
                }
                $args = [
                    'post_type' => 'goat_raffles',
                    'posts_per_page' => -1,
                    'order_by' => 'date',
                    'order' => 'ASC',
                    'meta_key' => '_goat_is_attached',
                    'meta_compare'   => 'NOT EXISTS',
                ];
                $query = new WP_Query($args);
                if($query -> have_posts()) {
                    while($query -> have_posts()) {
                        $query -> the_post();

                        echo do_shortcode('[goat_raffle_small_shortcode class="' . $custom_atts['class'] .'" id="' . get_the_ID() . '"]');
                    }
                    wp_reset_postdata();
                }
            } else {
                echo 'Goat_raffle shortcode is missing in the plugin.';
            }
        }

        function custom_post_published_action( $post_id, $post, $update ) {
            // Check if it's an auto-save or a revision, and exit if so
            if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
                return;
            }
        
            // Ensure this is for the specific custom post type (replace 'my_custom_post_type')
            if ( 'goat_raffles' === get_post_type( $post_id ) ) {
                
                // Check if the post is being published for the first time
                if ($update && 'publish' === $post->post_status ) {
                    // Add your custom action here, such as updating meta fields
                    
                    if(!get_post_meta($post_id, '_server_seed', true)) {
                        update_post_meta($post_id, '_nonce', generate_short_id());
                        update_post_meta($post_id, '_client_seed_prefix', generate_short_id());
                        update_post_meta($post_id, '_server_seed', generate_uuid_v4());

                        
                        $users = get_users();
                        foreach ($users as $user) {
                            // goat_raffles_log_error($user->user_email . ' ' . get_user_meta($user->ID, '_tier_id', true));
                            $userEntries = get_user_meta($user->ID, '_raffles_entries', true);
                            if(get_user_meta($user->ID, '_tier_id', true)) {
                                $usersInfo = get_post_meta($post_id, '_goat_raffle_users', $usersInfo);
                                // goat_raffles_log_error("tier id:" . get_user_meta($user->ID, '_tier_id', true));
                                // goat_raffles_log_error("user entries:" . $userEntries);
                                for($i = 0; $i < $userEntries; $i++) {
                                    $entryNumber = generate_short_id();
                                    $clientSeedPrefix = get_post_meta(get_the_ID(), '_client_seed_prefix', true);
                                    
                                    while ($clientSeedPrefix === $entryNumber) {
                                        $entryNumber = generate_short_id();
                                    }
                                    array_push($usersInfo, [
                                        'id' => $user->ID,
                                        'entries' => 1,
                                        'is_public' => false,
                                        'entry_code' => $entryNumber,
                                        'client_seed' => $entryNumber . '-' . $clientSeedPrefix
                                    ]);
                                }

                                update_post_meta($post_id, '_goat_raffle_users', $usersInfo);
                            }
                        }
                    }
                }
            }
        }
    }
endif;
$Goat_raffles = new Goat_raffles();