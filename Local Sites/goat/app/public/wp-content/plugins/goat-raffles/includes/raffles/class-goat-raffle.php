<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_raffle') ) :
    class Goat_raffle {
        public function __construct() {
            add_shortcode('goat_raffle_shortcode', array($this, 'goat_raffle_shortcode'));
            add_shortcode('goat_raffle_small_shortcode', array($this, 'goat_raffle_small_shortcode'));
            add_action('wp_footer', array($this, 'goat_raffle_scripts'));

            add_action('wp_ajax_get_winner_html', array($this, 'get_winner'));
            add_action('wp_ajax_nopriv_get_winner_html', array($this, 'get_winner'));
        }

        public function get_winner() {
            if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'get_winner')) {
                wp_send_json_error(['message' => 'Nonce verification failed']);
            }

    $raffleId = $_POST['id'];
    $raffleMeta = get_post_meta($raffleId);
    $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));

        $query = new WP_Query([
            'post_type' => 'previous_winners',
            'posts_per_page' => -1   
        ]);
        $raffleCurrent = $_POST['id'];
        
        $winnerId = '';
        $winnerImg = '';
        $winnerName = '';
        $winnerUser = '';
        $winnerEntryNumber = '';
        $winnerCombinedSeed = '';

        if($query -> have_posts()) {
            while ($query -> have_posts()) {
                $query -> the_post();

                $winnerRaffleId = get_post_meta(get_the_ID(), '_raffle_id', true);
                if($winnerRaffleId == $raffleCurrent) {
                    $winnerImg = get_post_meta(get_the_ID(), '_winner_img', true);
                    $winnerName = get_post_meta(get_the_ID(), '_winner_name', true);
                    $winnerUser = get_post_meta(get_the_ID(), '_winner_id', true);
                    $winnerEntryNumber = get_post_meta(get_the_ID(), '_entry_number', true);
                    $winnerCombinedSeed = get_post_meta(get_the_ID(), '_combined_seed', true);
                }

            }
            wp_reset_postdata();
        }
        ob_start();
    ?>

            <?php 
            
            if($winnerUser && strtotime($time->format('d.m.Y, H:i:s')) + 3 > strtotime($raffleMeta['_goat_raffle_end_date'][0])) :  ?>
                <div class="raffle-winner__content">
                    <h3 class="raffle-winner__title"><?php _e('Winner') ?></h3>
                    <div class="raffle-winner__cols">
                        <p><?php echo get_the_title($raffleId) ?></p>
                        <p><?php echo $winnerEntryNumber ?></p>
                    </div>
                    <p class="raffle-winner__seed">
                        <?php echo $winnerCombinedSeed ?>
                    </p>
                    <div class="raffle-winner__user">
                        <?php
                            $winnerImg  = wp_get_attachment_image($winnerImg , 'full', false, ['class' => 'box__img-cell']);
                            if(empty($winnerImg )) {
                                $winnerImg = get_avatar($winnerUser, 55, 'mysteryman', '', ['class' => 'box__img-cell']);
                            }
        
                            echo $winnerImg;
                        ?>
                        <h4><?php echo $winnerName ?></h4>
                    </div>
                    <img src="<?php echo goat_raffles_url ?>/assets/img/single-raffle-winner.png" alt="winner decoration" class="raffle-winner__img">
                </div>
            <?php endif ?>
    <?php   
        $html = ob_get_clean();
        wp_send_json_success(['html' => $html]);
    }

        public function goat_raffle_shortcode($atts) {
            $atts = shortcode_atts(array(
                'id' => '',
            ), $atts);

            $data_to_extract = array('raffleId' => $atts['id']);
            extract($data_to_extract);

            ob_start(); 
            include realpath(dirname(__FILE__) . '/../../templates/shortcodes/goat-raffle.php');
            return ob_get_clean();
        }


        public function goat_raffle_small_shortcode($atts) {
            $atts = shortcode_atts(array(
                'id' => '',
                'class' => ''
            ), $atts);

            $data_to_extract = array('class' => $atts['class'], 'raffleId' => $atts['id']);
            extract($data_to_extract);

            ob_start(); 
            include realpath(dirname(__FILE__) . '/../../templates/shortcodes/goat-raffle-small.php');
            return ob_get_clean();
        }

        public function goat_raffle_scripts(){
            // wp_enqueue_style('goat-raffle-shortcode-script', goat_raffles_url . 'assets/css/goat-raffle.css');
        }
    }
endif;
$Goat_raffle = new Goat_raffle();