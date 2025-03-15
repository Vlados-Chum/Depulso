<?php 
    $raffleMeta = get_post_meta($raffleId);
    $raffleGallery = $raffleMeta['_goat_gallery_gallery_data'];
    if($raffleGallery) {
        $raffleGallery = unserialize($raffleGallery[0]);
    }
    $specs = get_post_meta($raffleId,'_custom_spec_fields', true);
    $devices = get_post_meta($raffleId,'_custom_devices_fields', true);

    $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));
?>

<?php 
        $query = new WP_Query([
            'post_type' => 'previous_winners',
            'posts_per_page' => -1   
        ]);
        $raffleCurrent = get_the_ID();
        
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
    ?>

<div class="raffle-winner">
        <div class="raffle-winner__body">
            <button class="raffle-winner__close">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_3598_19742)">
                <path d="M1 16C1 8.92893 1 5.3934 3.1967 3.1967C5.3934 1 8.92893 1 16 1C23.0711 1 26.6066 1 28.8033 3.1967C31 5.3934 31 8.92893 31 16C31 23.0711 31 26.6066 28.8033 28.8033C26.6066 31 23.0711 31 16 31C8.92893 31 5.3934 31 3.1967 28.8033C1 26.6066 1 23.0711 1 16Z" stroke="url(#paint0_linear_3598_19742)" stroke-width="1.2"/>
                <path d="M11 21L16 16L21 11M21 21L11 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                <defs>
                <linearGradient id="paint0_linear_3598_19742" x1="1" y1="1" x2="16.1617" y2="37.2126" gradientUnits="userSpaceOnUse">
                <stop stop-color="#3B393B"/>
                <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                </linearGradient>
                <clipPath id="clip0_3598_19742">
                <rect width="32" height="32" fill="white"/>
                </clipPath>
                </defs>
                </svg>
            </button>
            <?php if($winnerUser &&  strtotime($time->format('d.m.Y, H:i:s')) > strtotime($raffleMeta['_goat_raffle_end_date'][0])) :  ?>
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

            <?php else : ?>
                <div class="raffle-winner-content-loading">
                    <div class="loader" style="display: none"></div>
                    <!-- <video style="display: none" playsinline autoplay preload muted src="<?php echo get_template_directory_uri() ?>/assets/img/trophy_10sec_video.mp4" alt="winner decoration" class="raffle-winner__img"></video> -->
                </div>
            <?php endif ?>
        </div>
    </div>

<div class="raffle-sec">
    <?php if(is_singular('goat_raffles')) : ?>
        <ul itemscope itemtype="https://schema.org/BreadcrumbList" class="container raffle-sec__breadcrumbs">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a itemprop="item" href="<?php echo get_home_url()?>">
                <span itemprop="name"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_675_2612)">
<path d="M1.57621 8.63871C1.32325 6.88068 1.19677 6.00166 1.55707 5.2501C1.91738 4.49853 2.68429 4.04169 4.2181 3.12801L5.14133 2.57805C6.53419 1.74833 7.23062 1.33347 8.00016 1.33347C8.7697 1.33347 9.46613 1.74833 10.859 2.57805L11.7822 3.128C13.316 4.04169 14.0829 4.49853 14.4433 5.2501C14.8036 6.00166 14.6771 6.88068 14.4241 8.63871L14.2383 9.93028C13.9133 12.1886 13.7509 13.3177 12.9675 13.9923C12.1841 14.6668 11.0352 14.6668 8.73755 14.6668H7.26278C4.96508 14.6668 3.81622 14.6668 3.03285 13.9923C2.24947 13.3177 2.087 12.1886 1.76205 9.93028L1.57621 8.63871Z" stroke="#696969" stroke-width="1.5"/>
<path d="M6 10.6667C6.56692 11.0869 7.25638 11.3333 8 11.3333C8.74362 11.3333 9.43308 11.0869 10 10.6667" stroke="#696969" stroke-width="1.5" stroke-linecap="round"/>
</g>
<defs>
<clipPath id="clip0_675_2612">
<rect width="16" height="16" fill="white"/>
</clipPath>
</defs>
    </svg> 
</span></a>
                <meta itemprop="position" content="1" />
            </li>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a itemprop="item" href="<?php echo get_home_url() ?>/giveaways">
                <span itemprop="name"><?php _e('Giveaways') ?></span></a>
                <meta itemprop="position" content="2" />
            </li>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <span itemprop="name"><?php the_title() ?></span>
                <meta itemprop="position" content="3" />
            </li>
        </ul>
    <?php endif ?>
    <div class="raffle-sec__container container">
        <?php  $badgeValue = get_post_meta(get_the_ID(), '_goat_badge', true); 
                $imagePath = get_template_directory_uri() . '/assets/img/';
        ?>
        <?php  if (!empty($badgeValue) && $badgeValue !== 'none') : ?>
            <div class="badge <?php echo esc_attr($badgeValue); ?> mobile">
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
        <div class="raffle-sec__image">
            <div class="raffle-sec__swiper swiper">
                <div class="swiper-wrapper">
                    <?php
                        if (!empty($raffleGallery)) {
                            $i = 0;
                            foreach ($raffleGallery as $attachment) {
                                $i++;
                                /* if($i === 1) continue; */
                                $isVideo = str_contains($attachment, 'mp4');
                                ?>
                                    <div class="swiper-slide">
                                        <?php if($isVideo) : ?>
                                            <video autoplay loop muted playsinline src="<?php echo esc_url($attachment) ?>"></video>
                                        <?php else : ?>
                                            <img src="<?php echo esc_url($attachment) ?>"/>
                                        <?php endif; ?>
                                    </div>
                                <?php
                            }
                        }
                    ?>
                </div>
            </div>
            <div class="raffle-sec__pagination"></div>
        </div>
        <div class="raffle-sec__content">
            <div class="raffle-sec__info">
                <?php  $badgeValue = get_post_meta(get_the_ID(), '_goat_badge', true); 
                        $imagePath = get_template_directory_uri() . '/assets/img/';
                ?>
                <?php  if (!empty($badgeValue) && $badgeValue !== 'none') : ?>
                    <div class="badge <?php echo esc_attr($badgeValue); ?> desktop">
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
                
                <h2 class="raffle-sec__title h2">
                    <?php echo get_the_title($raffleId) ?>
                </h2>
                <?php if($raffleMeta['_goat_valued_at']) : ?>
                    <div class="raffle-sec__valued">
                        <span class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none">
                                <path d="M13.5745 10.7015C13.4633 10.3758 13.2559 10.0937 12.9812 9.89433C12.7064 9.695 12.378 9.58837 12.0415 9.58923H10.7845C10.4263 9.5885 10.0806 9.72371 9.81381 9.96881C9.54703 10.2139 9.37811 10.5516 9.33956 10.9168C9.30101 11.282 9.39556 11.6489 9.60501 11.9469C9.81446 12.2449 10.124 12.4529 10.474 12.5308L12.3895 12.9615C12.7798 13.0508 13.1244 13.2845 13.3573 13.6179C13.5902 13.9513 13.6952 14.361 13.6521 14.7688C13.609 15.1766 13.421 15.5538 13.1239 15.8283C12.8267 16.1028 12.4414 16.2554 12.0415 16.2569H10.96C10.252 16.2569 9.6505 15.7923 9.427 15.1462M11.5 9.58923V7.92308M11.5 17.9231V16.2569M11.5 21C16.75 21 20.5 19.0954 20.5 14.8554C20.5 10.2477 18.25 7.17538 13.75 4.87077L15.52 2.53538C15.6101 2.3822 15.6591 2.20724 15.6619 2.02833C15.6646 1.84943 15.6211 1.67296 15.5357 1.51692C15.4504 1.36088 15.3262 1.23084 15.1759 1.14003C15.0256 1.04923 14.8545 1.00091 14.68 1H8.32C8.14592 1.00186 7.97539 1.05076 7.82561 1.14179C7.67584 1.23281 7.55212 1.36274 7.46692 1.51845C7.38173 1.67417 7.33808 1.85018 7.34038 2.02872C7.34267 2.20726 7.39083 2.38203 7.48 2.53538L9.25 4.88615C4.75 7.20615 2.5 10.2785 2.5 14.8862C2.5 19.0954 6.25 21 11.5 21Z" stroke="#DEFF31" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <?php _e('Valued at '); echo get_woocommerce_currency_symbol() . $raffleMeta['_goat_valued_at'][0]; ?>
                    </div>
                <?php endif ?>
                <!-- <div class="raffle-sec__image mobile">
                    <div class="raffle-sec__swiper swiper">
                        <div class="swiper-wrapper">
                            <?php
                                if (!empty($raffleGallery)) {
                                    $i = 0;
                                    foreach ($raffleGallery as $attachment) {
                                        $i++;
                                        /* if($i === 1) continue; */
                                        $isVideo = str_contains($attachment, 'mp4');
                                        ?>
                                            <div class="swiper-slide">
                                                <?php if($isVideo) : ?>
                                                    <video autoplay loop muted playsinline src="<?php echo esc_url($attachment) ?>"></video>
                                                <?php else : ?>
                                                    <img src="<?php echo esc_url($attachment) ?>"/>
                                                <?php endif; ?>
                                            </div>
                                        <?php
                                    }
                                }
                            ?>
                        </div>
                    </div>
                    <div class="raffle-sec__pagination"></div>
                </div> -->
                <p class="raffle-sec__closed hidden">
                    <?php _e('Draw Closed') ?>
                </p>
                <?php
                    include realpath(dirname(__FILE__) . '/../../includes/countdown/class-goat-countdown.php');
                    $goat_countdown = new Goat_countdown($raffleMeta['_goat_raffle_start_date'][0], $raffleMeta['_goat_raffle_end_date'][0], $raffleId, true);
                    $goat_countdown_info = $goat_countdown->init();
                    if($goat_countdown_info['status']) :
                        echo $goat_countdown_info['content']; 
                    endif;
                ?>
    
                <?php 
                    get_template_part('template_part/btn/btn', 'primary', [
                        'link' => get_the_permalink($raffleId),
                        'text' => $winnerUser && strtotime($time->format('d.m.Y, H:i:s')) > strtotime($raffleMeta['_goat_raffle_end_date'][0]) ? __('View the winner') : __('Win me'),
                        'class' => 'raffle-sec__button' . ($winnerUser && strtotime($time->format('d.m.Y, H:i:s')) > strtotime($raffleMeta['_goat_raffle_end_date'][0]) ? ' raffle-winner__open' : '')
                    ]);
                ?>
                <?php if(get_post_meta($raffleId, '_goat_licences', true)) : ?>
                    <p class="raffle-sec__licences">
                        <?php echo __('Licenses: ') . get_post_meta($raffleId, '_goat_licences', true) ?>
                    </p>
                <?php endif ?>
                <div class="raffle-sec__seed raffle-sec__seed_desk">
                    <span class="icon">
                        <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.5 9.01388C2.5 6.34923 2.5 5.0169 2.8146 4.56867C3.12919 4.12045 4.38194 3.69163 6.88743 2.83399L7.36477 2.6706C8.67082 2.22353 9.32384 2 10 2C10.6762 2 11.3292 2.22353 12.6352 2.6706L13.1126 2.83399C15.6181 3.69163 16.8708 4.12045 17.1854 4.56867C17.5 5.0169 17.5 6.34923 17.5 9.01388C17.5 9.41637 17.5 9.85285 17.5 10.3261C17.5 15.0245 13.9675 17.3046 11.7512 18.2727C11.15 18.5354 10.8494 18.6667 10 18.6667C9.15062 18.6667 8.85001 18.5354 8.2488 18.2727C6.03247 17.3046 2.5 15.0245 2.5 10.3261C2.5 9.85285 2.5 9.41637 2.5 9.01388Z" stroke="url(#paint0_linear_4305_31285)" stroke-width="1.5"/>
                            <path d="M7.9165 10.6666L9.10698 12L12.0832 8.66663" stroke="url(#paint1_linear_4305_31285)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <defs>
                            <linearGradient id="paint0_linear_4305_31285" x1="1.03856" y1="14.7289" x2="11.6787" y2="-6.96261" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#01E8FF"/>
                            <stop offset="0.61" stop-color="#0C7EFB"/>
                            </linearGradient>
                            <linearGradient id="paint1_linear_4305_31285" x1="7.51055" y1="11.2124" x2="9.20058" y2="6.42714" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#01E8FF"/>
                            <stop offset="0.61" stop-color="#0C7EFB"/>
                            </linearGradient>
                            </defs>
                        </svg>
                    </span>
                    <p><?php _e('We use a SecureDraw™ System.') ?></p>
                    <span class="icon-2">
                        <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="10.8333" cy="10.3333" r="8.33333" stroke="#707070" stroke-width="1.5"/>
                            <path d="M9.271 7.72913C9.271 6.86618 9.97055 6.16663 10.8335 6.16663C11.6964 6.16663 12.396 6.86618 12.396 7.72913C12.396 8.302 12.0877 8.80286 11.628 9.07486C11.2319 9.30921 10.8335 9.66472 10.8335 10.125V11.1666" stroke="#707070" stroke-width="1.5" stroke-linecap="round"/>
                            <circle cx="10.8333" cy="13.6666" r="0.833333" fill="#707070"/>
                        </svg>
                    </span>
                    <div class="hovered">
                        <?php _e('Our SecureDraw™ System ensures fair and random results using cryptographic seed data. Each draw is verified for integrity and fairness.') ?>
                        <div class="hovered__figure">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="12" viewBox="0 0 19 12" fill="none">
                                <path d="M16.193 10.7475H17.1747L16.5974 9.95353L10.1112 1.03146C9.59606 0.322847 8.59697 0.322847 8.08181 1.03146L1.59558 9.95353L1.01834 10.7475H2H16.193Z" fill="#1E1E1E" stroke="#2F2D2F"/>
                            </svg>
                            <div class="hovered__line"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="raffle-sec__tabs">
                <?php if(!empty($specs)) : ?>
                    <button class="raffle-sec__tab">
                        <span class="icon">
                            <svg width="25" height="26" viewBox="0 0 25 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12.5" cy="13" r="3.125" stroke="#DEFF31" stroke-width="1.5"/>
                                <path d="M14.3387 2.7419C13.9558 2.58331 13.4705 2.58331 12.4998 2.58331C11.5291 2.58331 11.0437 2.58331 10.6608 2.7419C10.1504 2.95334 9.74479 3.35891 9.53335 3.86939C9.43682 4.10242 9.39905 4.37342 9.38427 4.76872C9.36254 5.34965 9.06463 5.88737 8.56118 6.17803C8.05773 6.46869 7.4431 6.45783 6.92915 6.18619C6.57941 6.00133 6.32582 5.89854 6.07575 5.86562C5.52794 5.7935 4.97392 5.94195 4.53557 6.27831C4.2068 6.53058 3.96412 6.95091 3.47877 7.79158C2.99341 8.63224 2.75073 9.05257 2.69664 9.46342C2.62452 10.0112 2.77297 10.5652 3.10933 11.0036C3.26286 11.2037 3.47863 11.3719 3.81351 11.5823C4.30582 11.8916 4.62258 12.4186 4.62255 13C4.62252 13.5814 4.30576 14.1082 3.81351 14.4175C3.47857 14.628 3.26278 14.7962 3.10923 14.9963C2.77287 15.4346 2.62442 15.9887 2.69654 16.5365C2.75063 16.9473 2.99331 17.3677 3.47867 18.2083C3.96402 19.049 4.2067 19.4693 4.53547 19.7216C4.97382 20.0579 5.52784 20.2064 6.07565 20.1343C6.32571 20.1013 6.57928 19.9986 6.92898 19.8137C7.44297 19.5421 8.05765 19.5312 8.56113 19.8219C9.06461 20.1126 9.36254 20.6503 9.38427 21.2313C9.39905 21.6266 9.43683 21.8976 9.53335 22.1306C9.74479 22.641 10.1504 23.0466 10.6608 23.2581C11.0437 23.4166 11.5291 23.4166 12.4998 23.4166C13.4705 23.4166 13.9558 23.4166 14.3387 23.2581C14.8492 23.0466 15.2547 22.641 15.4662 22.1306C15.5627 21.8975 15.6005 21.6265 15.6153 21.2312C15.637 20.6503 15.9349 20.1126 16.4383 19.8219C16.9418 19.5312 17.5565 19.542 18.0705 19.8137C18.4202 19.9985 18.6737 20.1013 18.9238 20.1342C19.4716 20.2063 20.0256 20.0579 20.464 19.7215C20.7927 19.4692 21.0354 19.0489 21.5208 18.2082C22.0061 17.3676 22.2488 16.9473 22.3029 16.5364C22.375 15.9886 22.2266 15.4346 21.8902 14.9962C21.7367 14.7961 21.5209 14.6279 21.186 14.4175C20.6937 14.1082 20.377 13.5813 20.377 12.9999C20.377 12.4186 20.6937 11.8917 21.186 11.5825C21.5209 11.372 21.7367 11.2038 21.8903 11.0037C22.2267 10.5653 22.3751 10.0113 22.303 9.46349C22.2489 9.05264 22.0062 8.63231 21.5209 7.79165C21.0355 6.95099 20.7928 6.53066 20.4641 6.27838C20.0257 5.94202 19.4717 5.79357 18.9239 5.86569C18.6738 5.89861 18.4203 6.00139 18.0705 6.18623C17.5566 6.45789 16.9419 6.46875 16.4384 6.17806C15.9349 5.88738 15.637 5.34963 15.6153 4.76867C15.6005 4.37339 15.5627 4.10241 15.4662 3.86939C15.2547 3.35891 14.8492 2.95334 14.3387 2.7419Z" stroke="#DEFF31" stroke-width="1.5"/>
                            </svg>
                        </span>
                        <span class="text-span">
                            <?php _e('Specs') ?>
                        </span>
                    </button>
                <?php endif ?>
                <?php if(!empty($devices)) : ?>
                    <button class="raffle-sec__tab">
                        <span class="icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7 9C7 9.55228 6.55228 10 6 10C5.44772 10 5 9.55228 5 9C5 8.44772 5.44772 8 6 8C6.55228 8 7 8.44772 7 9Z" fill="#DEFF31"/>
                                <path d="M7 12C7 12.5523 6.55228 13 6 13C5.44772 13 5 12.5523 5 12C5 11.4477 5.44772 11 6 11C6.55228 11 7 11.4477 7 12Z" fill="#DEFF31"/>
                                <path d="M10 12C10 12.5523 9.55228 13 9 13C8.44772 13 8 12.5523 8 12C8 11.4477 8.44772 11 9 11C9.55228 11 10 11.4477 10 12Z" fill="#DEFF31"/>
                                <path d="M10 9C10 9.55228 9.55228 10 9 10C8.44772 10 8 9.55228 8 9C8 8.44772 8.44772 8 9 8C9.55228 8 10 8.44772 10 9Z" fill="#DEFF31"/>
                                <path d="M13 9C13 9.55228 12.5523 10 12 10C11.4477 10 11 9.55228 11 9C11 8.44772 11.4477 8 12 8C12.5523 8 13 8.44772 13 9Z" fill="#DEFF31"/>
                                <path d="M13 12C13 12.5523 12.5523 13 12 13C11.4477 13 11 12.5523 11 12C11 11.4477 11.4477 11 12 11C12.5523 11 13 11.4477 13 12Z" fill="#DEFF31"/>
                                <path d="M16 9C16 9.55228 15.5523 10 15 10C14.4477 10 14 9.55228 14 9C14 8.44772 14.4477 8 15 8C15.5523 8 16 8.44772 16 9Z" fill="#DEFF31"/>
                                <path d="M16 12C16 12.5523 15.5523 13 15 13C14.4477 13 14 12.5523 14 12C14 11.4477 14.4477 11 15 11C15.5523 11 16 11.4477 16 12Z" fill="#DEFF31"/>
                                <path d="M19 9C19 9.55228 18.5523 10 18 10C17.4477 10 17 9.55228 17 9C17 8.44772 17.4477 8 18 8C18.5523 8 19 8.44772 19 9Z" fill="#DEFF31"/>
                                <path d="M19 12C19 12.5523 18.5523 13 18 13C17.4477 13 17 12.5523 17 12C17 11.4477 17.4477 11 18 11C18.5523 11 19 11.4477 19 12Z" fill="#DEFF31"/>
                                <path d="M2 11C2 8.17157 2 6.75736 2.87868 5.87868C3.75736 5 5.17157 5 8 5H16C18.8284 5 20.2426 5 21.1213 5.87868C22 6.75736 22 8.17157 22 11V13C22 15.8284 22 17.2426 21.1213 18.1213C20.2426 19 18.8284 19 16 19H8C5.17157 19 3.75736 19 2.87868 18.1213C2 17.2426 2 15.8284 2 13V11Z" stroke="#DEFF31" stroke-width="1.5"/>
                                <path d="M7 16H17" stroke="#DEFF31" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="text-span">
                            <?php _e('Peripherals') ?>
                        </span>
                    </button>
                <?php endif ?>
                <button class="raffle-sec__tab">
                    <span class="icon">
                        <svg width="25" height="26" viewBox="0 0 25 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.5007 17.1666C6.50075 17.1666 5.43785 11.187 5.24956 6.44422C5.19718 5.12495 5.171 4.46532 5.66653 3.85501C6.16207 3.2447 6.75516 3.14464 7.94134 2.9445C9.11224 2.74695 10.6428 2.58331 12.5007 2.58331C14.3585 2.58331 15.8891 2.74695 17.06 2.9445C18.2462 3.14464 18.8393 3.2447 19.3348 3.85501C19.8304 4.46532 19.8042 5.12495 19.7518 6.44422C19.5635 11.187 18.5006 17.1666 12.5007 17.1666Z" stroke="#DEFF31" stroke-width="1.5"/>
                            <path d="M19.7917 5.70831L20.7798 6.0377C21.8111 6.38147 22.3268 6.55335 22.6217 6.96256C22.9167 7.37178 22.9167 7.91532 22.9166 9.00242L22.9166 9.07796C22.9166 9.97457 22.9166 10.4229 22.7008 10.7897C22.4849 11.1564 22.0931 11.3742 21.3093 11.8096L18.2292 13.5208" stroke="#DEFF31" stroke-width="1.5"/>
                            <path d="M5.20825 5.70831L4.2201 6.0377C3.18879 6.38147 2.67314 6.55335 2.3782 6.96256C2.08327 7.37178 2.08328 7.91532 2.08331 9.00242L2.08332 9.07796C2.08334 9.97457 2.08335 10.4229 2.29917 10.7897C2.515 11.1564 2.90688 11.3742 3.69065 11.8096L6.77075 13.5208" stroke="#DEFF31" stroke-width="1.5"/>
                            <path d="M12.5 18.2083V20.2916" stroke="#DEFF31" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M16.1459 23.4167H8.85419L9.20754 21.6499C9.30492 21.163 9.73244 20.8125 10.229 20.8125H14.7711C15.2676 20.8125 15.6951 21.163 15.7925 21.6499L16.1459 23.4167Z" stroke="#DEFF31" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M18.75 23.4167H6.25" stroke="#DEFF31" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="text-span">
                        <?php _e('Draw Details') ?>
                    </span>
                </button>
                <button class="raffle-sec__tab">
                    <span class="icon">
                        <svg width="25" height="26" viewBox="0 0 25 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.5 23.625C18.368 23.625 23.125 18.868 23.125 13C23.125 7.13197 18.368 2.375 12.5 2.375C6.63197 2.375 1.875 7.13197 1.875 13C1.875 18.868 6.63197 23.625 12.5 23.625Z" stroke="#DEFF31" stroke-width="1.5"/>
                            <path d="M8.95801 9.62694C8.95801 7.94741 10.3156 5.91663 12.4997 5.91663C14.6837 5.91663 16.0413 7.89051 16.0413 9.62694C16.0413 12.3169 12.4997 12.1735 12.4997 15.1924M12.4997 18.9027V17.666" stroke="#DEFF31" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="text-span">
                        <?php _e('FAQs') ?>
                    </span>
                </button>
            </div>
            <div class="raffle-sec__seed raffle-sec__seed_mob">
                    <span class="icon">
                        <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.5 9.01388C2.5 6.34923 2.5 5.0169 2.8146 4.56867C3.12919 4.12045 4.38194 3.69163 6.88743 2.83399L7.36477 2.6706C8.67082 2.22353 9.32384 2 10 2C10.6762 2 11.3292 2.22353 12.6352 2.6706L13.1126 2.83399C15.6181 3.69163 16.8708 4.12045 17.1854 4.56867C17.5 5.0169 17.5 6.34923 17.5 9.01388C17.5 9.41637 17.5 9.85285 17.5 10.3261C17.5 15.0245 13.9675 17.3046 11.7512 18.2727C11.15 18.5354 10.8494 18.6667 10 18.6667C9.15062 18.6667 8.85001 18.5354 8.2488 18.2727C6.03247 17.3046 2.5 15.0245 2.5 10.3261C2.5 9.85285 2.5 9.41637 2.5 9.01388Z" stroke="url(#paint0_linear_4305_312855)" stroke-width="1.5"/>
                            <path d="M7.9165 10.6666L9.10698 12L12.0832 8.66663" stroke="url(#paint1_linear_4305_312855)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <defs>
                            <linearGradient id="paint0_linear_4305_312855" x1="1.03856" y1="14.7289" x2="11.6787" y2="-6.96261" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#01E8FF"/>
                            <stop offset="0.61" stop-color="#0C7EFB"/>
                            </linearGradient>
                            <linearGradient id="paint1_linear_4305_312855" x1="7.51055" y1="11.2124" x2="9.20058" y2="6.42714" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#01E8FF"/>
                            <stop offset="0.61" stop-color="#0C7EFB"/>
                            </linearGradient>
                            </defs>
                        </svg>
                    </span>
                    <p><?php _e('We use a SecureDraw™ System.') ?></p>
                    <span class="icon-2">
                        <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="10.8333" cy="10.3333" r="8.33333" stroke="#707070" stroke-width="1.5"/>
                            <path d="M9.271 7.72913C9.271 6.86618 9.97055 6.16663 10.8335 6.16663C11.6964 6.16663 12.396 6.86618 12.396 7.72913C12.396 8.302 12.0877 8.80286 11.628 9.07486C11.2319 9.30921 10.8335 9.66472 10.8335 10.125V11.1666" stroke="#707070" stroke-width="1.5" stroke-linecap="round"/>
                            <circle cx="10.8333" cy="13.6666" r="0.833333" fill="#707070"/>
                        </svg>
                    </span>
                    <div class="hovered">
                        <?php _e('Our SecureDraw™ System ensures fair and random results using cryptographic seed data. Each draw is verified for integrity and fairness.') ?>
                        <div class="hovered__figure">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="12" viewBox="0 0 19 12" fill="none">
                                <path d="M16.193 10.7475H17.1747L16.5974 9.95353L10.1112 1.03146C9.59606 0.322847 8.59697 0.322847 8.08181 1.03146L1.59558 9.95353L1.01834 10.7475H2H16.193Z" fill="#1E1E1E" stroke="#2F2D2F"/>
                            </svg>
                            <div class="hovered__line"></div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
    <div class="raffle-sec__modals">
        <div class="raffle-sec__modal">
            <div class="raffle-sec__modal-body">
            <div class="raffle-sec__modal-header">
                <h3><?php _e('System Specs') ?></h2>
                <button class="raffle-sec__modal-close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 16.5C2 9.66463 2 6.24695 4.12348 4.12348C6.24695 2 9.66463 2 16.5 2C23.3354 2 26.753 2 28.8765 4.12348C31 6.24695 31 9.66463 31 16.5C31 23.3354 31 26.753 28.8765 28.8765C26.753 31 23.3354 31 16.5 31C9.66463 31 6.24695 31 4.12348 28.8765C2 26.753 2 23.3354 2 16.5Z" stroke="url(#paint0_linear_789_2434)" stroke-width="1.2"/>
                    <path d="M12 21L16.5 16.5L21 12M21 21L12 12" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <defs>
                    <linearGradient id="paint0_linear_789_2434" x1="2" y1="2" x2="16.6563" y2="37.0055" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#3B393B"/>
                    <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                    </linearGradient>
                    </defs>
                    </svg>
                </button>
            </div>
                <?php if(!empty($specs)) : ?>
                    <div class="raffle-sec__specs">
                        <?php foreach($specs as $spec) : ?>
                            <div class="raffle-sec__spec">
                                <h4><?php echo $spec['field1'] ?></h4>
                                <p><?php echo $spec['field2'] ?></p>
                            </div>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
            </div>
        </div>
        <div class="raffle-sec__modal">
            <div class="raffle-sec__modal-body">
            <div class="raffle-sec__modal-header">
                <h3><?php _e('Peripherals') ?></h2>
                <button class="raffle-sec__modal-close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 16.5C2 9.66463 2 6.24695 4.12348 4.12348C6.24695 2 9.66463 2 16.5 2C23.3354 2 26.753 2 28.8765 4.12348C31 6.24695 31 9.66463 31 16.5C31 23.3354 31 26.753 28.8765 28.8765C26.753 31 23.3354 31 16.5 31C9.66463 31 6.24695 31 4.12348 28.8765C2 26.753 2 23.3354 2 16.5Z" stroke="url(#paint0_linear_789_2434)" stroke-width="1.2"/>
                    <path d="M12 21L16.5 16.5L21 12M21 21L12 12" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <defs>
                    <linearGradient id="paint0_linear_789_2434" x1="2" y1="2" x2="16.6563" y2="37.0055" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#3B393B"/>
                    <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                    </linearGradient>
                    </defs>
                    </svg>
                </button>
            </div>
                <?php if(!empty($devices)) : ?>
                    <div class="raffle-sec__specs">
                        <?php foreach($devices as $device) : ?>
                            <div class="raffle-sec__spec">
                                <h4><?php echo $device['field1'] ?></h4>
                                <p><?php echo $device['field2'] ?></p>
                            </div>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
            </div>
        </div>
        <div class="raffle-sec__modal">
            <div class="raffle-sec__modal-body">
            <div class="raffle-sec__modal-header">
                <h3><?php _e('Draw Details') ?></h2>
                <button class="raffle-sec__modal-close">
                    <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 16.5C2 9.66463 2 6.24695 4.12348 4.12348C6.24695 2 9.66463 2 16.5 2C23.3354 2 26.753 2 28.8765 4.12348C31 6.24695 31 9.66463 31 16.5C31 23.3354 31 26.753 28.8765 28.8765C26.753 31 23.3354 31 16.5 31C9.66463 31 6.24695 31 4.12348 28.8765C2 26.753 2 23.3354 2 16.5Z" stroke="url(#paint0_linear_789_2434)" stroke-width="1.2"/>
                    <path d="M12 21L16.5 16.5L21 12M21 21L12 12" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <defs>
                    <linearGradient id="paint0_linear_789_2434" x1="2" y1="2" x2="16.6563" y2="37.0055" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#3B393B"/>
                    <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                    </linearGradient>
                    </defs>
                    </svg>
                </button>
            </div>
            <div class="raffle-sec__draw">
                <ul class="raffle-sec__draw-list">
                    <li>
                        <span class="icon">
                            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.10409 2.29166C7.10409 1.91196 6.79628 1.60416 6.41659 1.60416C6.03689 1.60416 5.72909 1.91196 5.72909 2.29166V3.73931C4.4097 3.84496 3.54354 4.10425 2.90719 4.7406C2.27085 5.37695 2.01156 6.2431 1.9059 7.56249H20.0939C19.9883 6.2431 19.729 5.37695 19.0926 4.7406C18.4563 4.10425 17.5901 3.84496 16.2708 3.73931V2.29166C16.2708 1.91196 15.9629 1.60416 15.5833 1.60416C15.2036 1.60416 14.8958 1.91196 14.8958 2.29166V3.67848C14.2859 3.66666 13.6024 3.66666 12.8333 3.66666H9.16659C8.39747 3.66666 7.71391 3.66666 7.10409 3.67848V2.29166Z" fill="#DEFF31"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M1.83325 11C1.83325 10.2309 1.83325 9.54732 1.84508 8.93749H20.1548C20.1666 9.54732 20.1666 10.2309 20.1666 11V12.8333C20.1666 16.2903 20.1666 18.0188 19.0926 19.0927C18.0187 20.1667 16.2902 20.1667 12.8333 20.1667H9.16658C5.70962 20.1667 3.98114 20.1667 2.90719 19.0927C1.83325 18.0188 1.83325 16.2903 1.83325 12.8333V11ZM15.5833 12.8333C16.0895 12.8333 16.4999 12.4229 16.4999 11.9167C16.4999 11.4104 16.0895 11 15.5833 11C15.077 11 14.6666 11.4104 14.6666 11.9167C14.6666 12.4229 15.077 12.8333 15.5833 12.8333ZM15.5833 16.5C16.0895 16.5 16.4999 16.0896 16.4999 15.5833C16.4999 15.0771 16.0895 14.6667 15.5833 14.6667C15.077 14.6667 14.6666 15.0771 14.6666 15.5833C14.6666 16.0896 15.077 16.5 15.5833 16.5ZM11.9166 11.9167C11.9166 12.4229 11.5062 12.8333 10.9999 12.8333C10.4937 12.8333 10.0833 12.4229 10.0833 11.9167C10.0833 11.4104 10.4937 11 10.9999 11C11.5062 11 11.9166 11.4104 11.9166 11.9167ZM11.9166 15.5833C11.9166 16.0896 11.5062 16.5 10.9999 16.5C10.4937 16.5 10.0833 16.0896 10.0833 15.5833C10.0833 15.0771 10.4937 14.6667 10.9999 14.6667C11.5062 14.6667 11.9166 15.0771 11.9166 15.5833ZM6.41659 12.8333C6.92285 12.8333 7.33325 12.4229 7.33325 11.9167C7.33325 11.4104 6.92285 11 6.41659 11C5.91032 11 5.49992 11.4104 5.49992 11.9167C5.49992 12.4229 5.91032 12.8333 6.41659 12.8333ZM6.41659 16.5C6.92285 16.5 7.33325 16.0896 7.33325 15.5833C7.33325 15.0771 6.92285 14.6667 6.41659 14.6667C5.91032 14.6667 5.49992 15.0771 5.49992 15.5833C5.49992 16.0896 5.91032 16.5 6.41659 16.5Z" fill="#DEFF31"/>
                            </svg>
                        </span>
                        <?php
                            $date = new DateTime($raffleMeta['_goat_raffle_end_date'][0]);
                            echo $date->format('d/m/Y');  
                        ?>
                    </li>
                    <li>
                        <span class="icon">
                            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M11 20.1667C15.4332 20.1667 19.0269 16.6065 19.0269 12.2149C19.0269 7.82327 15.4332 4.26314 11 4.26314C6.56684 4.26314 2.97306 7.82327 2.97306 12.2149C2.97306 16.6065 6.56684 20.1667 11 20.1667ZM11 8.01814C11.3694 8.01814 11.6689 8.31482 11.6689 8.68079V11.9404L13.7027 13.9552C13.9639 14.214 13.9639 14.6335 13.7027 14.8923C13.4415 15.1511 13.0179 15.1511 12.7567 14.8923L10.527 12.6835C10.4016 12.5592 10.3311 12.3907 10.3311 12.2149V8.68079C10.3311 8.31482 10.6306 8.01814 11 8.01814Z" fill="#DEFF31"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.55379 2.14488C7.74958 2.45522 7.65435 2.86404 7.34107 3.058L3.77352 5.26683C3.46025 5.46079 3.04756 5.36645 2.85176 5.05611C2.65597 4.74576 2.7512 4.33694 3.06448 4.14298L6.63203 1.93415C6.94531 1.74019 7.35799 1.83454 7.55379 2.14488Z" fill="#DEFF31"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M14.4462 2.14488C14.642 1.83454 15.0547 1.74019 15.368 1.93416L18.9355 4.14298C19.2488 4.33694 19.344 4.74576 19.1482 5.05611C18.9524 5.36645 18.5398 5.46079 18.2265 5.26683L14.6589 3.058C14.3457 2.86404 14.2504 2.45522 14.4462 2.14488Z" fill="#DEFF31"/>
                            </svg>
                        </span>
                        <?php echo $date->format('h:i A') ?>
                    </li>
                    <li>
                        <span class="icon">
                            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.0001 1.83334C6.94999 1.83334 3.66675 5.50238 3.66675 9.62501C3.66675 13.7153 6.0073 18.1614 9.65906 19.8683C10.5103 20.2662 11.4898 20.2662 12.3411 19.8683C15.9929 18.1614 18.3334 13.7153 18.3334 9.62501C18.3334 5.50238 15.0502 1.83334 11.0001 1.83334ZM11.0001 11C12.0126 11 12.8334 10.1792 12.8334 9.16668C12.8334 8.15415 12.0126 7.33334 11.0001 7.33334C9.98756 7.33334 9.16675 8.15415 9.16675 9.16668C9.16675 10.1792 9.98756 11 11.0001 11Z" fill="#DEFF31"/>
                            </svg>
                        </span>
                        <?php _e('Live on Facebook and Instagram') ?>
                    </li>
                </ul>
                <div class="raffle-sec__draw-text text">
                    <?php
                        echo wpautop(get_post_meta($raffleId, '_goat_raffle_description', true));
                    ?>
                </div>
            </div>
            </div>
        </div>
        <?php if( have_rows('footer_socials', 'options')) : ?>
            <div class="raffle-sec__modal">
                <div class="raffle-sec__modal-body">
                <div class="raffle-sec__modal-header">
                    <h3><?php _e('FAQs') ?></h2>
                    <button class="raffle-sec__modal-close">
                        <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2 16.5C2 9.66463 2 6.24695 4.12348 4.12348C6.24695 2 9.66463 2 16.5 2C23.3354 2 26.753 2 28.8765 4.12348C31 6.24695 31 9.66463 31 16.5C31 23.3354 31 26.753 28.8765 28.8765C26.753 31 23.3354 31 16.5 31C9.66463 31 6.24695 31 4.12348 28.8765C2 26.753 2 23.3354 2 16.5Z" stroke="url(#paint0_linear_789_2434)" stroke-width="1.2"/>
                        <path d="M12 21L16.5 16.5L21 12M21 21L12 12" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <defs>
                        <linearGradient id="paint0_linear_789_2434" x1="2" y1="2" x2="16.6563" y2="37.0055" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#3B393B"/>
                        <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                        </linearGradient>
                        </defs>
                        </svg>
                    </button>
                </div>
                
                    <ul class="raffle-sec__faq">
                        <?php while( have_rows('faq', 'options')) : the_row() ?>
                            <li class="raffle-sec__faq-item">
                                <h3 class="raffle-sec__faq-title">
                                    <span class="text-span">
                                        <?php the_sub_field('title', 'options') ?>
                                    </span>

                                    <span class="icon">
                                        <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_512_653)">
                                        <path d="M1 15.5C1 8.90034 1 5.60051 3.05025 3.55025C5.10051 1.5 8.40034 1.5 15 1.5C21.5997 1.5 24.8995 1.5 26.9497 3.55025C29 5.60051 29 8.90034 29 15.5C29 22.0997 29 25.3995 26.9497 27.4497C24.8995 29.5 21.5997 29.5 15 29.5C8.40034 29.5 5.10051 29.5 3.05025 27.4497C1 25.3995 1 22.0997 1 15.5Z" stroke="url(#paint0_linear_512_653)" stroke-width="1.2"/>
                                        <path d="M15 10.5V20.5M20 15.5H10" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                                        </g>
                                        <defs>
                                        <linearGradient id="paint0_linear_512_653" x1="1" y1="1.5" x2="15.1509" y2="35.2984" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#3B393B"/>
                                        <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                                        </linearGradient>
                                        <clipPath id="clip0_512_653">
                                        <rect width="30" height="29" fill="white" transform="translate(0 0.5)"/>
                                        </clipPath>
                                        </defs>
                                        </svg>
                                    </span>
                                </h3>
                                <div class="raffle-sec__faq-content">
                                    <?php the_sub_field('text', 'options') ?>
                                </div>
                            </li>
                        <?php endwhile ?>
                    </ul>
                </div>
            </div>
        <?php endif ?>
    </div>
</div>

<?php if(!$winnerUser) :  ?>
    <div class="raffle-sec__packages">
        <div class="raffle-sec__packages-body">
            <div class="raffle-sec__packages-header">
                <?php if ( $raffleMeta['_goat_is_public_raffle'][0] == 'yes') : ?>
                    <h3><?php _e('Choose your Package') ?></h2>
                    <button class="raffle-sec__packages-close">
                        <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 16.5C2 9.66463 2 6.24695 4.12348 4.12348C6.24695 2 9.66463 2 16.5 2C23.3354 2 26.753 2 28.8765 4.12348C31 6.24695 31 9.66463 31 16.5C31 23.3354 31 26.753 28.8765 28.8765C26.753 31 23.3354 31 16.5 31C9.66463 31 6.24695 31 4.12348 28.8765C2 26.753 2 23.3354 2 16.5Z" stroke="url(#paint0_linear_789_2434)" stroke-width="1.2"/>
                            <path d="M12 21L16.5 16.5L21 12M21 21L12 12" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <defs>
                            <linearGradient id="paint0_linear_789_2434" x1="2" y1="2" x2="16.6563" y2="37.0055" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#3B393B"/>
                                <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                            </linearGradient>
                            </defs>
                        </svg>
                    </button>
                <?php else : ?>
                    <h3><?php _e('Choose your Tier') ?></h2>
                    <button class="raffle-sec__packages-close">
                        <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 16.5C2 9.66463 2 6.24695 4.12348 4.12348C6.24695 2 9.66463 2 16.5 2C23.3354 2 26.753 2 28.8765 4.12348C31 6.24695 31 9.66463 31 16.5C31 23.3354 31 26.753 28.8765 28.8765C26.753 31 23.3354 31 16.5 31C9.66463 31 6.24695 31 4.12348 28.8765C2 26.753 2 23.3354 2 16.5Z" stroke="url(#paint0_linear_789_2434)" stroke-width="1.2"/>
                            <path d="M12 21L16.5 16.5L21 12M21 21L12 12" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <defs>
                            <linearGradient id="paint0_linear_789_2434" x1="2" y1="2" x2="16.6563" y2="37.0055" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#3B393B"/>
                                <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                            </linearGradient>
                            </defs>
                        </svg>
                    </button>
                <?php endif; ?>
            </div>
            <?php if ( $raffleMeta['_goat_is_public_raffle'][0] == 'yes') : 
               echo do_shortcode('[goat_products_shortcode]');
            else : ?>
                <div class="gt_b14__text text">
                    <p>All membership tiers include access to our <strong>exclusive VIP giveaways</strong> and discount database</p>
                </div>
                <div class="goat-yearly__subscription">
                    <p class="goat-yearly__subscription-text"><?php _e('Monthly') ?></p>
                    <?php 
                        // title
                        get_template_part('template_part/functional/functional', 'switcher', [
                            'class' => 'gt_b14__switcher',
                            'monthly_id' => 'gt-b14-monthly',
                            'yearly_id' => 'gt-b14-yearly',
                        ]);
                    ?>
                    <p class="goat-yearly__subscription-text">
                        <?php _e('Yearly') ?>
                        <span><?php _e('save up to 20%') ?></span>
                    </p>
                </div>
                <?php echo do_shortcode('[goat_products_shortcode class="gt_b14__list" mode="sign-up" monthly_id="gt-b14-monthly" yearly_id="gt-b14-yearly"]'); ?>
                <section class="entry-calculator">
                    <div class="container">
                        <h2 class="entry-calculator__title">
                            <?php _e('Entry Calculator') ?>
                        </h2>
                        <p class="entry-calculator__description">
                            <?php _e('Calculate your entries by subscription duration.') ?>
                        </p>
                        <div class="entry-calculator__warning">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <g clip-path="url(#clip0_4139_70537)">
                                    <circle cx="10.0003" cy="9.99984" r="8.33333" stroke="#DEFF31" stroke-width="1.5"/>
                                    <path d="M10 14.1667V9.16675" stroke="#DEFF31" stroke-width="1.5" stroke-linecap="round"/>
                                    <circle cx="0.833333" cy="0.833333" r="0.833333" transform="matrix(1 0 0 -1 9.16699 7.5)" fill="#DEFF31"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_4139_70537">
                                    <rect width="20" height="20" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                            <p>Entries continue to increase after <span>24 months</span>.</p>
                        </div>
                        <div id="monthly_calculator_mobile" class="entry-calculator__box active">
                            <div class="range">
                                <div class="value"><?php _e('12 mo') ?></div>
                                <div class="range-slider">
                                    <input
                                    type="range"
                                    min="0"
                                    max="24"
                                    value="12"
                                    class="range-input"
                                    step="3"
                                    />
                                    <div class="sliderticks">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span class="active"></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    </div>
                                </div>
                            </div>
                            <ul class="entry-calculator__list">
                                <?php 
                                    $products = new WP_Query([
                                        'post_type' => 'product',
                                        'posts_per_page' => -1,
                                        'meta_key'       => '_price',
                                        'orderby'        => 'meta_value_num',
                                        'order'          => 'ASC',
                                        'meta_query'     => array(
                                            array(
                                                'key'     => '_raffles_interval',
                                                'compare' => 'EQUALS',
                                                'value' => 'month'
                                            ),
                                        ),
                                    ]);

                                    if($products->have_posts()):
                                ?>
                                <?php while ($products->have_posts()) : $products->the_post();
                                    $product = wc_get_product(get_the_ID());
                                    if($product->get_type() === 'goat_subscription') : 
                                ?>
                                    <li class="entry-calculator__item">
                                        <h3 class="entry-calculator__item-title"><?php echo $product->get_name(); ?></h3>
                                        <div class="entry-calculator__item-info">
                                            <span class="entry-calculator__item-number" data-inital="<?php echo get_post_meta(get_the_ID(), '_goat_entries_table', true)[0]; ?>">
                                                <?php echo get_post_meta(get_the_ID(), '_goat_entries_table', true)[0] * 12; ?>
                                            </span>
                                            <p class="entry-calculator__item-text"><?php _e('entries per draw')?></p>
                                        </div>
                                    </li>
                                    <?php endif; ?>
                                <?php endwhile; wp_reset_postdata() ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div id="yearly_calculator_mobile" class="entry-calculator__box" style="display: none;">
                            <div class="range">
                                <div class="value"><?php _e('1 year') ?></div>
                                <div class="range-slider">
                                    <input type="range" min="1" max="3" value="1" class="range-input"
                                    step="1"
                                    />
                                    <div class="sliderticks">
                                    <span class="active"></span>
                                    <span></span>
                                    <span></span>
                                    </div>
                                </div>
                            </div>
                            <ul class="entry-calculator__list">
                                <?php 
                                    $products = new WP_Query([
                                        'post_type' => 'product',
                                        'posts_per_page' => -1,
                                        'meta_key'       => '_price',
                                        'orderby'        => 'meta_value_num',
                                        'order'          => 'ASC',
                                        'meta_query'     => array(
                                            array(
                                                'key'     => '_raffles_interval',
                                                'compare' => 'EQUALS',
                                                'value' => 'year'
                                            ),
                                        ),
                                    ]);

                                    if($products->have_posts()):
                                ?>
                                <?php while ($products->have_posts()) : $products->the_post();
                                    $product = wc_get_product(get_the_ID());
                                    if($product->get_type() === 'goat_subscription') : 
                                ?>
                                    <li class="entry-calculator__item">
                                        <h3 class="entry-calculator__item-title"><?php echo $product->get_name(); ?></h3>
                                        <div class="entry-calculator__item-info">
                                            <span class="entry-calculator__item-number" data-inital="<?php echo get_post_meta(get_the_ID(), '_goat_entries_table', true)[0]; ?>">
                                                <?php echo get_post_meta(get_the_ID(), '_goat_entries_table', true)[0]; ?>
                                            </span>
                                            <p class="entry-calculator__item-text"><?php _e('entries per draw')?></p>
                                        </div>
                                    </li>
                                    <?php endif; ?>
                                <?php endwhile; wp_reset_postdata() ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        </div>
    </div>
<?php endif ?>
<script>
    const winnerModal = document.querySelector('.raffle-winner')
    const winnerOpen = document.querySelector('.raffle-winner__open')
    

        const winnerClose = document.querySelector('.raffle-winner__close')
        winnerClose.addEventListener('click', (e) => {
            e.preventDefault()

            winnerModal.classList.remove('active')
        })
        winnerModal.addEventListener('click', (e) => {
            if(e.target === e.currentTarget) {
                winnerModal.classList.remove('active')
            }
        })


    if(winnerOpen) {
        winnerOpen.addEventListener('click', (e) => {
            e.preventDefault()

            winnerModal.classList.add('active')
        })
    }

    const packageButton = document.querySelector('.raffle-sec__button')
    const packageModal = document.querySelector('.raffle-sec__packages')
    const packageModalClose = document.querySelector('.raffle-sec__packages-close')
    if(packageModal) {
        packageButton.addEventListener('click', (e) => {
            e.preventDefault()

            packageModal.classList.add('active')
        })

        packageModalClose.addEventListener('click', (e) => {
            e.preventDefault()

            packageModal.classList.remove('active')
        })

        packageModal.addEventListener('click', (e) => {
            if(e.target === e.currentTarget) {
                packageModal.classList.remove('active')
            }
        })
    }
</script>
<script>
    const monthlyCalculator = document.getElementById("monthly_calculator_mobile");
    const yearlyCalculator = document.getElementById("yearly_calculator_mobile");
    const switcher = document.querySelector(".gt_b14__switcher input");

    function updateSliderValues(calculatorBox) {
        const numbers = calculatorBox.querySelectorAll('.entry-calculator__item-number');
        const range = calculatorBox.querySelector('.range');
        const value = range.querySelector('.value');
        const slider = range.querySelector('input');
        const ticks = range.querySelectorAll('.sliderticks span');

        function updateEntries(tempSliderValue) {
            if (tempSliderValue == 0) tempSliderValue = 1;

            if (calculatorBox === yearlyCalculator) {
                value.textContent = tempSliderValue + ' year';
                // Yearly gradient: 1 year (0%), 2 years (50%), 3 years (100%)
                let progress = ((tempSliderValue - 1) / 2) * 100;
                slider.style.background = `linear-gradient(to right, #753BFD ${progress}%, transparent ${progress}%)`;
            } else {
                value.textContent = tempSliderValue + ' mo';
                // Monthly gradient: standard linear scale
                let maxValue = parseInt(slider.max, 10);
                let progress = (tempSliderValue / maxValue) * 100;
                slider.style.background = `linear-gradient(to right, #753BFD ${progress}%, transparent ${progress}%)`;
            }

            numbers.forEach(number => {
                number.textContent = number.dataset.inital * tempSliderValue;
            });

            ticks.forEach((tick, i) => {
                tick.classList.toggle('active', i === tempSliderValue / slider.step);
            });
        }

        updateEntries(slider.value);

        slider.addEventListener("input", (event) => {
            updateEntries(event.target.value);
        });
    }

    function toggleCalculator() {
        if (switcher.checked) {
            monthlyCalculator.style.display = "none";
            yearlyCalculator.style.display = "block";
            updateSliderValues(yearlyCalculator);
            document.querySelector(".entry-calculator__warning p span").textContent = "3 years";
        } else {
            monthlyCalculator.style.display = "block";
            yearlyCalculator.style.display = "none";
            updateSliderValues(monthlyCalculator);
            document.querySelector(".entry-calculator__warning p span").textContent = "24 months";
        }
    }

    switcher.addEventListener("change", toggleCalculator);

    toggleCalculator();
</script>