<?php
    $user = wp_get_current_user();
    $tierId = get_user_meta($user->ID, '_tier_id', true);
    if($tierId) : ?>
    <div class="goat-partners-discount">
        <?php if(get_field('partners_discount_title','option')) : ?>
            <h1 class="goat-partners-discount__title"><?php echo esc_html(get_field('partners_discount_title', 'option')); ?></h1>
        <?php endif; ?>
        <?php if(get_field('partners_discount_description','option')) : ?>
            <p class="goat-partners-discount__description"><?php echo esc_html(get_field('partners_discount_description', 'option')); ?></p>
        <?php endif; ?>
        <?php if(get_field('partners_discount_list','option')) : ?>
            <ul class="goat-partners-discount__list">
                <?php while(have_rows('partners_discount_list','option')) : the_row() ?>
                <li class="goat-partners-discount__item">
                    <?php $parnter_img = get_sub_field('partner_logo'); if($parnter_img) : ?>
                        <div class="img-wrapper">
                            <img src="<?php echo esc_url($parnter_img['url']) ?>" alt="<?php echo esc_attr($parnter_img['alt']); ?>">
                        </div>
                    <?php endif; ?>
                    <?php if(get_sub_field('partner_title')) : ?>
                        <p class="goat-partners-discount__item-title"><?php echo esc_html(get_sub_field('partner_title')); ?></p>
                    <?php endif; ?>
                    <?php if(get_sub_field('coupon_list')) : ?>
                        <div class="goat-partners-discount__item-wrapper">
                            <div class="goat-partners-discount__item-box">
                                <?php if(get_sub_field('coupon_box_title')) : ?>
                                    <h3><?php echo esc_html(get_sub_field('coupon_box_title')); ?></h3>
                                <?php endif; ?>
                                <ul class="goat-partners-discount__item-box-list">
                                    <?php while(have_rows('coupon_list')) : the_row(); ?>
                                        <li>
                                            <?php if(get_sub_field('coupon_title')) : ?>
                                                <p><?php echo esc_html(get_sub_field('coupon_title')); ?></p>
                                            <?php endif; ?>
                                            <?php if(get_sub_field('coupon_code') || get_sub_field('coupon_button_text')) : ?>
                                                <div class="btns">
                                                    <?php if(get_sub_field('coupon_code')) : ?>
                                                        <div class="coupon-code">
                                                            <span><?php echo esc_html(get_sub_field('coupon_code'));?></span>
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewBox="0 0 21 20" fill="none">
                                                                <path d="M5.91699 9.16699C5.91699 6.80997 5.91699 5.63146 6.64923 4.89923C7.38146 4.16699 8.55997 4.16699 10.917 4.16699H13.417C15.774 4.16699 16.9525 4.16699 17.6848 4.89923C18.417 5.63146 18.417 6.80997 18.417 9.16699V13.3337C18.417 15.6907 18.417 16.8692 17.6848 17.6014C16.9525 18.3337 15.774 18.3337 13.417 18.3337H10.917C8.55997 18.3337 7.38146 18.3337 6.64923 17.6014C5.91699 16.8692 5.91699 15.6907 5.91699 13.3337V9.16699Z" stroke="#CBCBCB" stroke-width="1.5"/>
                                                                <path d="M5.91699 15.8337C4.53628 15.8337 3.41699 14.7144 3.41699 13.3337V8.33366C3.41699 5.19096 3.41699 3.61961 4.3933 2.6433C5.36961 1.66699 6.94096 1.66699 10.0837 1.66699H13.417C14.7977 1.66699 15.917 2.78628 15.917 4.16699" stroke="#CBCBCB" stroke-width="1.5"/>
                                                            </svg>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if(get_sub_field('coupon_button_text')) : ?>
                                                        <a <?php if(get_sub_field('coupon_button_link')) : ?> href="<?php echo esc_url(get_sub_field('coupon_button_link'));?>"<?php endif; ?> class="shop-external">
                                                            <?php echo esc_html(get_sub_field('coupon_button_text'));?>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                                <button class="goat-partners-discount__item-box-close">
                                    <svg width="33" height="32" viewBox="0 0 33 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_1981_5994)">
                                            <path d="M1.5 16C1.5 8.92893 1.5 5.3934 3.6967 3.1967C5.8934 1 9.42893 1 16.5 1C23.5711 1 27.1066 1 29.3033 3.1967C31.5 5.3934 31.5 8.92893 31.5 16C31.5 23.0711 31.5 26.6066 29.3033 28.8033C27.1066 31 23.5711 31 16.5 31C9.42893 31 5.8934 31 3.6967 28.8033C1.5 26.6066 1.5 23.0711 1.5 16Z" stroke="url(#paint0_linear_1981_5994)" stroke-width="1.2"></path>
                                            <path d="M11.5 21L16.5 16L21.5 11M21.5 21L11.5 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </g>
                                        <defs>
                                            <linearGradient id="paint0_linear_1981_5994" x1="1.5" y1="1" x2="16.6617" y2="37.2126" gradientUnits="userSpaceOnUse">
                                                <stop stop-color="#3B393B"></stop>
                                                <stop offset="1" stop-color="#3B393B" stop-opacity="0"></stop>
                                            </linearGradient>
                                            <clipPath id="clip0_1981_5994">
                                                <rect width="32" height="32" fill="white" transform="translate(0.5)"></rect>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </button>
                                <div class="code-copied">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                                        <path d="M6 11.2L8.85714 14L16 7" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <?php
                                        $code = '<span></span>';
                                        _e('The code "' . $code . '" has been copied!');
                                    ?>
                                </div>
                            </div>
                        </div>
                        
                    <?php endif; ?>
                </li>
                <?php endwhile; ?>
            </ul>
        <?php endif; ?>
    </div>
<?php else : ?>
    <div class="goat-partners-discount">
        <?php if(get_field('partners_discount_title','option')) : ?>
            <h1 class="goat-partners-discount__title"><?php echo esc_html(get_field('partners_discount_title', 'option')); ?></h1>
        <?php endif; ?>
        <?php if(get_field('partners_discount_description','option')) : ?>
            <p class="goat-partners-discount__description"><?php echo esc_html(get_field('partners_discount_description', 'option')); ?></p>
        <?php endif; ?>
        <?php if(get_field('partner_discount_not_subscriber_image','option') || get_field('partner_discount_not_subscriber_title','option') || get_field('partner_discount_not_subscriber_description','option') || get_field('partner_discount_not_subscriber_button_text','option') || get_field('partner_discount_not_subscriber_button_link','option')) : ?>
            <div class="goat-partners-discount__not-sub">
                <?php $not_sub_img = get_field('partner_discount_not_subscriber_image','option'); if($not_sub_img) : ?>
                    <img class="goat-partners-discount__not-sub-image" src="<?php echo esc_url($not_sub_img['url'])?>" alt="<?php echo esc_attr($not_sub_img['alt']) ?>">
                <?php endif; ?>
                <?php if(get_field('partner_discount_not_subscriber_title','option')) : ?>
                    <h3 class="goat-partners-discount__not-sub-title"><?php echo esc_html(get_field('partner_discount_not_subscriber_title','option')) ?></h3>
                <?php endif; ?>
                <?php if(get_field('partner_discount_not_subscriber_description','option')) : ?>
                    <p class="goat-partners-discount__not-sub-description"><?php echo esc_html(get_field('partner_discount_not_subscriber_description','option')) ?></p>
                <?php endif; ?>
                <?php if(get_field('partner_discount_not_subscriber_button_text','option')) : ?>
                    <a class="goat-partners-discount__not-sub-btn anim-btn btn-sign" data-anim-size="163" href="<?php echo get_home_url()?>/my-account/manage-membership">
                        <span>
                            <?php echo esc_html(get_field('partner_discount_not_subscriber_button_text','option')); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none">
                                <path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2.33398 10.9997C2.33398 6.67847 2.33398 4.51786 3.67641 3.17544C5.01884 1.83301 7.17944 1.83301 11.5007 1.83301C15.8219 1.83301 17.9825 1.83301 19.3249 3.17544C20.6673 4.51786 20.6673 6.67847 20.6673 10.9997C20.6673 15.3209 20.6673 17.4815 19.3249 18.8239C17.9825 20.1663 15.8219 20.1663 11.5007 20.1663C7.17944 20.1663 5.01884 20.1663 3.67641 18.8239C2.33398 17.4815 2.33398 15.3209 2.33398 10.9997Z" stroke="#121012" stroke-width="1.5"/>
                            </svg>
                        </span>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif ?>