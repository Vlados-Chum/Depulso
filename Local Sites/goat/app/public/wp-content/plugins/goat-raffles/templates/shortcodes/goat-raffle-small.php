<?php 
    $raffleMeta = get_post_meta($raffleId);

    $end = strtotime($raffleMeta['_goat_raffle_end_date'][0]); 
    $secondsLeft = $end - time();
    $days = floor($secondsLeft / (60*60*24)); // here the brackets

    
    date_default_timezone_set('Australia/Sydney');
    $now = new DateTime("now", new DateTimeZone('Australia/Sydney')); 
    $date1 = $raffleMeta['_goat_raffle_end_date'][0];
    $date2 = $now->format('Y-m-d H:i:s');
    
    // Normalize the formats if necessary
    $date1 = str_replace('T', ' ', $date1);
    
    // Convert strings to DateTime objects
    $datetime1 = new DateTime($date1);
    $datetime2 = new DateTime($date2);
    if($datetime1 < $datetime2) {
        $class .= ' over';
    }

    // if($days == 0 && $raffleMeta['_goat_raffle_end_date'][0] > date('Y-m-d H:i:s')) {
    //     $class .= ' hot';
    // }

    $badgeValue = get_post_meta($raffleId, '_goat_badge', true);
    if($datetime1 > $datetime2) {
        $class .= ' ' . $badgeValue;
    }
?>

<?php if($datetime1 < $datetime2) : ?>
    <div class="raffle-card <?php echo $class ?>">
<?php else : ?>
    <a href="<?php echo get_the_permalink($raffleId) ?>" class="raffle-card <?php echo $class ?>">
<?php endif ?>
    <span class="bg"></span>
    <span class="bg-hover"></span>
    <?php
        // $badgeValue = get_post_meta($raffleId, '_goat_badge', true);
        $imagePath = get_template_directory_uri() . '/assets/img/';

        if (!empty($badgeValue) && $badgeValue !== 'none') : ?>
            <div class="badge <?php echo esc_attr($badgeValue); ?>">
                <?php if (in_array($badgeValue, ['vip', 'hot', 'epic', 'rare', 'coveted', 'public'])) : ?>
                    <img src="<?php echo esc_url($imagePath . $badgeValue . '-icon.svg'); ?>" alt="<?php echo esc_attr($badgeValue); ?> badge">
                <?php endif; ?>
                <span><?php echo esc_html($badgeValue); ?></span>
            </div>
        <?php else : ?>
            <div class="badge none" style="display:none;">
                <span></span>
            </div>
    <?php endif; ?>
    <div class="raffle-card__top">
        <?php
            // if (!empty($raffleGallery)) {
            //     $attachment = $raffleGallery[0];
            //     $isVideo = str_contains($attachment, 'mp4');
            ?>
                <div class="raffle-card__image">
                  <?php
                    $image = get_post_thumbnail_id($raffleId);
                    echo wp_get_attachment_image($image, 'full');
                  ?>
                </div>
            <?php
                // }
        ?>
        <div class="raffle-card__content">
            <h3 class="raffle-card__title"><?php echo get_the_title($raffleId) ?></h3>
            <p>
                <?php 
                    echo get_woocommerce_currency_symbol();
                    echo $raffleMeta['_goat_valued_at'][0] 
                ?>
            </p>
        </div>
    </div>
    <div class="raffle-card__bottom">
        <?php 
        if($datetime1 > $datetime2) : ?>
            <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <ellipse cx="9" cy="9.25" rx="7" ry="6.75" stroke="#707070" stroke-width="1.5"/>
                <path d="M9 6.25V9.25L10.9444 11.125" stroke="#707070" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M2.38892 2.875L5.50005 1" stroke="#707070" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M15.6111 2.875L12.5 1" stroke="#707070" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        <?php endif ?>

         <?php
            if($datetime1 < $datetime2) : ?>
            <div class="raffle-card__winner">
                <?php
                    $winnersQuery = new WP_Query([
                        'post_type' => 'previous_winners',
                        'posts_per_page' => -1,
                        'meta_query' => [
                            [
                                'key' => '_raffle_id',
                                'value' => $raffleId,
                                'compare' => 'EQUALS',
                            ],
                        ],
                    ]);

                    $winnerPostId = 0;
                    if($winnersQuery -> have_posts()) {
                        while($winnersQuery -> have_posts()) {
                            $winnersQuery -> the_post();

                            $winnerPostId = get_the_ID();
                        }
                        wp_reset_postdata();
                    }
                ?>
                <h4><?php echo get_post_meta($winnerPostId, '_winner_name', true) ?></h4>
                <div class="raffle-card__winner-cols">
                    <p>
                        <?php 
                            $date = get_post_meta($raffleId, '_goat_raffle_end_date', true);
                            $formattedDate = date('d/m/Y', strtotime($date));
                            echo $formattedDate;
                            ?>
                    </p>
                    <p><?php echo get_post_meta($winnerPostId, '_entry_number', true) ?></p>
                </div>
            </div>
         <?php else:
            include realpath(dirname(__FILE__) . '/../../includes/countdown/class-goat-countdown.php');
            $goat_countdown = new Goat_countdown($raffleMeta['_goat_raffle_start_date'][0], $raffleMeta['_goat_raffle_end_date'][0], $raffleId);
            $goat_countdown_info = $goat_countdown->init();
            if($goat_countdown_info['status']) :
                echo $goat_countdown_info['content']; 
            endif;
        endif;
        ?>

       
    </div>
<?php if($datetime1 < $datetime2) : ?>
    </div>
<?php else : ?>
    </a>
<?php endif ?>