<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_verify') ) :
    class Goat_verify {
        public function __construct() {
            add_shortcode('goat_verify', array($this, 'goat_verify_shortcode'));

            add_action('wp_ajax_verify_winner', [$this, 'verify_winner']);
            add_action('wp_ajax_nopriv_verify_winner', [$this, 'verify_winner']);
        }

        public function goat_verify_shortcode($atts) {
            ob_start(); 
            include realpath(dirname(__FILE__) . '/../../templates/shortcodes/goat-verify.php');
            return ob_get_clean();
        }

        public function verify_winner() {
            $input = json_decode(file_get_contents('php://input'));

            $errors = [];
        
            $cls = trim($input->entry_seed);
            $ses = trim($input->server_seed);
            $nonce = trim($input->nonce);

            $args = [
                'post_type' => 'goat_raffles',
                'posts_per_page' => -1
            ];
            $isValidClientSeed = false;
            // $message = '';
            $isValidNonce = false;
            $raffleId = 0;
            $isValidServerSeed = false;
            $query = new WP_Query($args);
            if($query -> have_posts()) {
                while($query -> have_posts()) {
                    $query -> the_post();
             
                    
                
                    if(get_post_meta(get_the_ID(), '_nonce', true) == $nonce) {
                        $isValidNonce = true;
                    }
                    
                    
                    // $message .= get_post_meta(get_the_ID(), '_server_seed', true) . '   ';
                    if(get_post_meta(get_the_ID(), '_server_seed', true) == $ses) {
                        $isValidServerSeed = true;
                        $raffleId=get_the_ID();
                    }
                }
                wp_reset_postdata();
            }

    $separate_db = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);

        // Define the table name
        $table_name = $separate_db->prefix . 'raffle_entries';

        // SQL for MySQL 5.6 workaround
        $sql = "
           SELECT * FROM $table_name WHERE client_seed = %s and raffle_id = %d
        ";

        // Prepare and execute query
        $results = $separate_db->get_results(
            $separate_db->prepare($sql, $cls, $raffleId)
        );

        
        if(!empty($results)) {
            $isValidClientSeed = true;
        }
        
            if(empty($cls) || !$isValidClientSeed) {
                array_push($errors, 'entry_seed');
            }

            if(empty($ses) || !$isValidServerSeed) {
                array_push($errors, 'server_seed');
            }

            if(empty($nonce) || !$isValidNonce) {
                array_push($errors, 'nonce');
            }

            if(!empty($errors)) {
                wp_send_json_error([
                    'errors' => $errors,
                    // 'message' => $message
                ]);
            }

            $combinedSeed = $ses . $cls . $nonce;
            $hashedSeed = hash('sha256', $combinedSeed);

            // $debug = $separate_db->prepare($sql, $cls, $raffleId);
            $separate_db->close();
            
            wp_send_json_success([
                'hashedSeed' => $hashedSeed,
                // 'debug' => $debug
            ]);
        }
    }
endif;
$Goat_verify = new Goat_verify();