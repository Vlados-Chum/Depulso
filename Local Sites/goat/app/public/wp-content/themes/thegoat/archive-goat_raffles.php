<?php get_header(); ?>
<section class="goat-raffles">
    <div class="container">
        <h1 class="goat-raffles__title"><?php echo esc_html(get_field('giveaways_title','option')); ?></h1>
        <p class="goat-raffles__description"><?php echo esc_html(get_field('giveaways_description','option')); ?></p>
        <div class="goat-raffles__buttons">
            <button class="goat-raffles__button upcoming active">
                <?php _e('Upcoming') ?>
            </button>
            <button class="goat-raffles__button previous">
                <?php _e('Previous') ?>
            </button>
        </div>
    </div>
</section>
<section class="goat-raffles-upcoming active">
        <div class="goat-raffles-upcoming__major">
            <div class="container">
                <div class="goat-raffles-upcoming__major-top">
                    <h2 class="goat-raffles-upcoming__major-title">
                        <span class="icon"></span>
                        <?php _e('Major Prizes') ?>
                    </h2>
                    <div class="swiper-navigation">
                        <div class="swiper-navigation-raffle-prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                            <g clip-path="url(#clip0_4151_29140)">
                                <path d="M23 14L17 20L23 26" stroke="#CBCBCB" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M1 20C1 11.0433 1 6.56497 3.78249 3.78249C6.56497 1 11.0433 1 20 1C28.9567 1 33.435 1 36.2175 3.78249C39 6.56497 39 11.0433 39 20C39 28.9567 39 33.435 36.2175 36.2175C33.435 39 28.9567 39 20 39C11.0433 39 6.56497 39 3.78249 36.2175C1 33.435 1 28.9567 1 20Z" stroke="url(#paint0_linear_4151_29140)" stroke-width="1.2"/>
                            </g>
                            <defs>
                                <linearGradient id="paint0_linear_4151_29140" x1="1" y1="1" x2="20.2048" y2="46.8693" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#3B393B"/>
                                <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                                </linearGradient>
                                <clipPath id="clip0_4151_29140">
                                <rect width="40" height="40" fill="white"/>
                                </clipPath>
                            </defs>
                            </svg>
                        </div>
                        <div class="swiper-navigation-raffle-next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                            <g clip-path="url(#clip0_4151_29143)">
                                <path d="M17 14L23 20L17 26" stroke="white" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M1 20C1 11.0433 1 6.56497 3.78249 3.78249C6.56497 1 11.0433 1 20 1C28.9567 1 33.435 1 36.2175 3.78249C39 6.56497 39 11.0433 39 20C39 28.9567 39 33.435 36.2175 36.2175C33.435 39 28.9567 39 20 39C11.0433 39 6.56497 39 3.78249 36.2175C1 33.435 1 28.9567 1 20Z" stroke="url(#paint0_linear_4151_29143)" stroke-width="1.2"/>
                            </g>
                            <defs>
                                <linearGradient id="paint0_linear_4151_29143" x1="1" y1="1" x2="20.2048" y2="46.8693" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#3B393B"/>
                                <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                                </linearGradient>
                                <clipPath id="clip0_4151_29143">
                                <rect width="40" height="40" fill="white"/>
                                </clipPath>
                            </defs>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="goat-raffles-upcoming__inner">
                <?php
                $args = array(
                    'post_type'      => 'goat_raffles',
                    'posts_per_page' => -1,
                    'meta_query'     => array(
                        'relation' => 'AND',
                        array(
                            'key'     => '_goat_type',
                            'value'   => 'major',
                            'compare' => '='
                        ),
                        // array(
                        //     'key'     => '_goat_is_winner_selected',
                        //     'compare' => 'NOT EXISTS',
                        // ) 
                    ),
                    'meta_key'       => '_goat_raffle_end_date', // Указываем мета-ключ для сортировки
                    'orderby'        => 'meta_value',           // Сортировка по значению мета-поля
                    'order'          => 'ASC',                  // Указание порядка сортировки (ASC или DESC)
                );


                $query = new WP_Query($args);

                if ($query->have_posts()) : ?>
                    <div class="swiper raffle-major">
                        <ul class="swiper-wrapper">
                            <?php while ($query->have_posts()) : $query->the_post(); ?>
                                <?php
                                    $raffleMeta = get_post_meta(get_the_ID());
                                    $endDate = get_post_meta(get_the_ID(), '_goat_raffle_end_date', true);
                                    $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));
                                
                                    if(strtotime($time->format('d.m.Y, H:i:s')) < strtotime($endDate)) : 
                                ?>
                                <?php                                     
                                    $badgeValue = get_post_meta(get_the_ID(), '_goat_badge', true);
                                ?>
                                <li class="swiper-slide giveaway-card <?php echo esc_html( $badgeValue ) ?>">
                                    <span class="bg"></span>
                                    <span class="bg-hover"></span>
                                    <?php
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

                                    <div class="item-img-wrapper">
                                        <?php 
                                            $image = get_post_thumbnail_id(get_the_ID());
                                            echo wp_get_attachment_image($image, 'full');

                                            // print_r(get_post_meta(get_the_ID()));
                                            $dispayGlow = get_post_meta(get_the_ID(), '_goat_display_glow', true);
                                            $glowColor = get_post_meta(get_the_ID(), '_goat_color_picker', true);
                                            if($dispayGlow === 'on') :
                                        ?>
                                        <div class="item-img-wrapper__glow" style="--glow: radial-gradient(50% 50% at 50% 50%, <?php echo $glowColor ?> 18.17%, rgba(18, 16, 18, 0.00) 100%) "></div>
                                        <?php endif ?>

                                    </div>
                                    <div class="item-content">
                                        <h3 class="item-title"><?php the_title(); ?></h3>
                                        <p class="item-value">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none">
                                                <path d="M13.5745 10.7015C13.4633 10.3758 13.2559 10.0937 12.9812 9.89433C12.7064 9.695 12.378 9.58837 12.0415 9.58923H10.7845C10.4263 9.5885 10.0806 9.72371 9.81381 9.96881C9.54703 10.2139 9.37811 10.5516 9.33956 10.9168C9.30101 11.282 9.39556 11.6489 9.60501 11.9469C9.81446 12.2449 10.124 12.4529 10.474 12.5308L12.3895 12.9615C12.7798 13.0508 13.1244 13.2845 13.3573 13.6179C13.5902 13.9513 13.6952 14.361 13.6521 14.7688C13.609 15.1766 13.421 15.5538 13.1239 15.8283C12.8267 16.1028 12.4414 16.2554 12.0415 16.2569H10.96C10.252 16.2569 9.6505 15.7923 9.427 15.1462M11.5 9.58923V7.92308M11.5 17.9231V16.2569M11.5 21C16.75 21 20.5 19.0954 20.5 14.8554C20.5 10.2477 18.25 7.17538 13.75 4.87077L15.52 2.53538C15.6101 2.3822 15.6591 2.20724 15.6619 2.02833C15.6646 1.84943 15.6211 1.67296 15.5357 1.51692C15.4504 1.36088 15.3262 1.23084 15.1759 1.14003C15.0256 1.04923 14.8545 1.00091 14.68 1H8.32C8.14592 1.00186 7.97539 1.05076 7.82561 1.14179C7.67584 1.23281 7.55212 1.36274 7.46692 1.51845C7.38173 1.67417 7.33808 1.85018 7.34038 2.02872C7.34267 2.20726 7.39083 2.38203 7.48 2.53538L9.25 4.88615C4.75 7.20615 2.5 10.2785 2.5 14.8862C2.5 19.0954 6.25 21 11.5 21Z" stroke="#DEFF31" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <?php printf(__('Valued at $%s'), esc_html(get_post_meta(get_the_ID(), '_goat_valued_at', true))); ?>
                                        </p>
                                        <div class="item-date">
                                        </div>
                                        <?php
                                            include realpath(WP_PLUGIN_DIR . '/goat-raffles/includes/countdown/class-goat-countdown.php');
                                            $goat_countdown = new Goat_countdown($raffleMeta['_goat_raffle_end_date'][0], strtotime($time->format('d.m.Y, H:i:s')), get_the_ID(), true);
                                            $goat_countdown_info = $goat_countdown->init();
                                            if($goat_countdown_info['status']) :
                                                echo $goat_countdown_info['content']; 
                                            endif;
                                        ?>
                                        <a class="item-link btn-sign anim-btn" data-anim-size="163" href="<?php the_permalink(); ?>">
                                            <span><?php echo esc_html__('Win me'); ?></span>
                                        </a>
                                    </div>
                                </li>
                                <?php endif ?>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                <?php 
                endif; 
                wp_reset_postdata(); 
                ?>
            </div>
        </div>
        <div class="goat-raffles-upcoming__minor">
            <div class="container">
                <h2 class="goat-raffles-upcoming__minor-title">
                <span class="icon"></span>
                    <?php _e('Minor Prizes') ?>
                </h2>
                <!-- <div class="goat-raffles-upcoming__minor-condition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <g clip-path="url(#clip0_4139_31195)">
                            <circle cx="10.3333" cy="10.3324" r="8.33333" stroke="#DEFF31" stroke-width="1.5"/>
                            <path d="M10.332 14.499V9.49902" stroke="#DEFF31" stroke-width="1.5" stroke-linecap="round"/>
                            <circle cx="0.833333" cy="0.833333" r="0.833333" transform="matrix(1 0 0 -1 9.5 7.8324)" fill="#DEFF31"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_4139_31195">
                            <rect width="20" height="20" fill="white" transform="translate(0 -0.000976562)"/>
                            </clipPath>
                        </defs>
                    </svg>
                    <p>
                        <?php 
                        echo sprintf(
                            esc_html__('You must be a %1$sGoat VIP Member%2$s to receive automatic %3$sentry to win these prizes%4$s', 'text-domain'),
                            '<span>', '</span>', '<span>', '</span>'
                        ); 
                        ?>
                    </p>
                </div> -->

                <?php
                $args = array(
                    'post_type' => 'goat_raffles',
                    'posts_per_page' => -1,
                    'orderby' => 'meta_value', // or 'meta_value_num' if it's numeric
                    'order' => 'ASC',
                    'meta_key' => '_goat_raffle_end_date', // the custom meta field you want to order by
                    'meta_query'     => array(
                        'relation' => 'AND',
                        array(
                            'key'     => '_goat_type',
                            'value'   => 'minor',
                            'compare' => '='
                        ),
                        // array(
                        //     'key'     => '_goat_is_winner_selected',
                        //     'compare' => 'NOT EXISTS',
                        // ) 
                    )
                );

                $query = new WP_Query($args);

                if ($query->have_posts()) : ?>
                    <div class="raffle-minor">
                        <?php while($query->have_posts()) : $query->the_post() ?>
                            <?php
                                $endDate = get_post_meta(get_the_ID(), '_goat_raffle_end_date', true);
                                $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));
                            
                                if(strtotime($time->format('d.m.Y, H:i:s')) < strtotime($endDate)) :
                            ?>
                                <?php echo do_shortcode('[goat_raffle_small_shortcode id="' . get_the_ID(). '" class=""]') ?>
                            <?php endif ?>
                        <?php endwhile ?>
                    </div>
                <?php 
                wp_reset_postdata(); 
                endif; 
                ?>
            </div>
        </div>
</section>
<section class="goat-raffles-previous">
    <div class="goat-raffles-previous__major">
        <div class="container">
            <div class="goat-raffles-previous__major-top">
                <div class="goat-raffles-previous__major-title">
                    <h2><?php _e('Major Prizes');?></h2>
                </div>
                <div class="swiper-navigation">
                    <div class="swiper-navigation-previous-prev">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <g clip-path="url(#clip0_5087_91355)">
                        <path d="M23 14L17 20L23 26" stroke="#CBCBCB" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M1 20C1 11.0433 1 6.56497 3.78249 3.78249C6.56497 1 11.0433 1 20 1C28.9567 1 33.435 1 36.2175 3.78249C39 6.56497 39 11.0433 39 20C39 28.9567 39 33.435 36.2175 36.2175C33.435 39 28.9567 39 20 39C11.0433 39 6.56497 39 3.78249 36.2175C1 33.435 1 28.9567 1 20Z" stroke="url(#paint0_linear_5087_91355)" stroke-width="1.2"/>
                    </g>
                    <defs>
                        <linearGradient id="paint0_linear_5087_91355" x1="1" y1="1" x2="20.2048" y2="46.8693" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#3B393B"/>
                        <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                        </linearGradient>
                        <clipPath id="clip0_5087_91355">
                        <rect width="40" height="40" fill="white"/>
                        </clipPath>
                    </defs>
                    </svg>
                    </div>
                    <div class="swiper-navigation-previous-next">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <g clip-path="url(#clip0_5087_91358)">
                        <path d="M17 14L23 20L17 26" stroke="white" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M1 20C1 11.0433 1 6.56497 3.78249 3.78249C6.56497 1 11.0433 1 20 1C28.9567 1 33.435 1 36.2175 3.78249C39 6.56497 39 11.0433 39 20C39 28.9567 39 33.435 36.2175 36.2175C33.435 39 28.9567 39 20 39C11.0433 39 6.56497 39 3.78249 36.2175C1 33.435 1 28.9567 1 20Z" stroke="url(#paint0_linear_5087_91358)" stroke-width="1.2"/>
                    </g>
                    <defs>
                        <linearGradient id="paint0_linear_5087_91358" x1="1" y1="1" x2="20.2048" y2="46.8693" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#3B393B"/>
                        <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                        </linearGradient>
                        <clipPath id="clip0_5087_91358">
                        <rect width="40" height="40" fill="white"/>
                        </clipPath>
                    </defs>
                    </svg>
                    </div>
                </div>
            </div>
        </div>
        <div class="raffle-major-previous__inner">
    <?php
    // Step 1: Fetch all winners associated with raffles
    $winner_meta_query = new WP_Query([
        'post_type'      => 'previous_winners',
        'posts_per_page' => -1,
        'meta_query'     => [
            [
                'key'     => '_raffle_id',
                'compare' => 'EXISTS',
            ],
        ],
    ]);

    $winners_data = [];
    if ($winner_meta_query->have_posts()) {
        while ($winner_meta_query->have_posts()) {
            $winner_meta_query->the_post();
            $raffle_id = get_post_meta(get_the_ID(), '_raffle_id', true);
            $winners_data[$raffle_id] = [
                'winner_name' => get_post_meta(get_the_ID(), '_winner_name', true),
                'entry_number' => get_post_meta(get_the_ID(), '_entry_number', true),
                'user_id' => get_post_meta(get_the_ID(), '_winner_id', true),
            ];
        }
        wp_reset_postdata();
    }

    // Step 2: Fetch major raffles
    $args = [
        'post_type'      => 'goat_raffles',
        'posts_per_page' => -1,
        'meta_query'     => [
            'relation' => 'AND',
            [
                'key'     => '_goat_type',
                'value'   => 'major',
                'compare' => '=',
            ],
        ],
    ];

    $query = new WP_Query($args);

    if ($query->have_posts()) : ?>
        <div class="swiper raffle-major-previous">
            <ul class="swiper-wrapper">
                <?php
                while ($query->have_posts()) :
                    $query->the_post();
                    $endDate = get_post_meta(get_the_ID(), '_goat_raffle_end_date', true);
                    $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));
                    $winner = $winners_data[get_the_ID()];

                    $date1 =  $endDate;
                    $date2 =  $time->format('Y-m-d H:i:s');
                    
                    // Normalize the formats if necessary
                    $date1 = str_replace('T', ' ', $date1);
                    
                    // Convert strings to DateTime objects
                    $datetime1 = new DateTime($date1);
                    $datetime2 = new DateTime($date2);

                    if ($datetime2 > $datetime1) : ?>
                        <li class="swiper-slide">
                            <div class="inner">
                                <div class="item-img-wrapper">
                                    <?php
                                    $image = get_post_thumbnail_id(get_the_ID());
                                    echo wp_get_attachment_image($image, 'full');
                                    ?>
                                </div>
                                <div class="item-content">
                                    <h3 class="item-title"><?php the_title(); ?></h3>
                                </div>
                                <div class="item-winner">
                                    <div class="item-winner-img-wrapper">
                                        <?php
                                        $image = get_post_thumbnail_id(get_the_ID());
                                        echo wp_get_attachment_image($image, 'full');
                                        ?>
                                    </div>
                                    <div class="item-winner-bottom">
                                        <h3 class="item-winner-title"><?php the_title(); ?></h3>
                                        <div class="item-winner-inner">
                                            <h4>
                                                <span class="icon">
                                                    <?php
                                                    $img = get_avatar($winner['user_id'], 34, 'mysteryman');
                                                    echo $img;
                                                    ?>
                                                </span>
                                                <span class="text"><?php echo $winner['winner_name'] ?? 'N/A'; ?></span>
                                            </h4>
                                            <div class="item-winner__info">
                                                <p class="number"><?php echo $winner['entry_number'] ?? 'N/A'; ?></p>
                                                <p class="date">
                                                    <?php
                                                    $date = get_post_meta(get_the_ID(), '_goat_raffle_end_date', true);
                                                    $formattedDate = date('d/m/Y', strtotime($date));
                                                    echo $formattedDate;
                                                    ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php endif; ?>
                <?php endwhile; ?>
            </ul>
        </div>
    <?php
    endif;
    wp_reset_postdata();
    ?>
</div>

            
    </div>
    <div class="container">
        <div class="goat-raffles-previous__minor">
            <h2 class="goat-raffles-previous__minor-title">
                <?php _e('Minor Prizes') ?>
            </h2>
            <?php
            $args = array(
                'post_type' => 'goat_raffles',
                'posts_per_page' => -1,
                'orderby' => 'meta_value', // or 'meta_value_num' if it's numeric
                'order' => 'ASC',
                'meta_key' => '_goat_raffle_end_date', // the custom meta field you want to order by
                'meta_query'     => array(
                    'relation' => 'AND',
                    array(
                        'key'     => '_goat_type',
                        'value'   => 'minor',
                        'compare' => '='
                    ),
                    // array(
                    //     'key'     => '_goat_is_winner_selected',
                    //     'compare' => 'EXISTS',
                    // ) 
                )
            );

            $query = new WP_Query($args);

            if ($query->have_posts()) : ?>
                <div class="raffle-minor-previous">
                    <?php while($query->have_posts()) : $query->the_post() ?>
                        <?php 
                            $endDate = get_post_meta(get_the_ID(), '_goat_raffle_end_date', true);
                            $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));
                        
                            if(strtotime($time->format('d.m.Y, H:i:s')) > strtotime($endDate)) :
                        ?>
                            <?php echo do_shortcode('[goat_raffle_small_shortcode id="' . get_the_ID(). '" class=""]') ?>
                        <?php endif ?>
                    <?php endwhile ?>
                </div>
            <?php 
            wp_reset_postdata(); 
            endif; 
            ?>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const swiperSlides = document.querySelectorAll('.raffle-major-previous .swiper-slide');

            swiperSlides.forEach(slide => {
                slide.addEventListener('click', () => {
                    if (slide.classList.contains('active')) {
                        slide.classList.remove('active');
                    } else {
                        swiperSlides.forEach(slide => slide.classList.remove('active'));
                        slide.classList.add('active');
                    }
                });
            });
        });
    </script>
</section>
<?php get_footer(); ?>