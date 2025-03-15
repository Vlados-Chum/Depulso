<div class="goat-products <?php echo $atts['class'] ?>" id="<?php echo $atts['monthly_id'] ?>">
    <?php 
        $args = [
            'post_type' => 'product',
            'posts_per_page' => -1,
            'meta_key'       => '_price', // Meta key for product price
            'orderby'        => 'meta_value_num', // Order by numeric meta value
            'order'          => 'ASC', // ASC for ascending order, DESC for descending order
            'meta_query'     => array(
                array(
                    'key'     => '_price',
                    'compare' => 'EXISTS',
                ),
                array(
                    'key'     => '_raffles_interval',
                    'compare' => 'EQUALS',
                    'value' => 'month'
                ),
            ),
        ];
        if(is_singular('goat_raffles')) {
            $rafflePost = get_queried_object();
            if(get_post_meta($rafflePost->ID, '_goat_is_public_raffle', '')[0] === 'yes') {
                $args = [
                    'post_type' => 'product',
                    'posts_per_page' => -1,
                    'meta_key'       => '_price', // Meta key for product price
                    'orderby'        => 'meta_value_num', // Order by numeric meta value
                    'order'          => 'ASC', // ASC for ascending order, DESC for descending order
                    'meta_query'     => array(
                        array(
                            'key'     => '_price',
                            'compare' => 'EXISTS',
                        ),
                    ),
                ];
            }
        }
        $query = new WP_Query($args);

        if($query -> have_posts()) :
            ?>
    <?php while($query -> have_posts()) : $query -> the_post();
    $product = wc_get_product(get_the_ID());
    
    $isPublic = false;
        if(is_singular('goat_raffles')) {
            $rafflePost = get_queried_object();
            $raffleProducts = get_post_meta($rafflePost->ID, '_goat_raffle_products', true);
            if($raffleProducts) {
                if(!in_array(get_the_ID(), $raffleProducts)) continue;
            }

            $isPublic = get_post_meta($rafflePost->ID, '_goat_is_public_raffle', '')[0] === 'yes';
        }
        $wrongType = (is_singular('goat_raffles') && $isPublic ? 'simple' : 'goat_subscription');
        if($product->get_type() !== $wrongType) continue;
    ?>
        <div class="goat-product">
            <div class="goat-product__cols">
                <div class="goat-product__content">
                    <div class="goat-product__inner-big <?php echo (!get_post_meta(get_the_ID(), '_raffles_interval', true) ? 'public' : '') ?>">
                        <?php if(get_post_meta(get_the_ID(), '_raffles_interval', true)) : ?>
                            <div class="goat-product__inner-small">
                                <h3 class="goat-product__title"><?php echo get_the_title() ?></h3>
                                <div class="goat-product__price">
                                    <span>
                                    <?php echo get_woocommerce_currency_symbol() . $product->get_price() ?></span> / <?php
                                        $interval = get_post_meta(get_the_ID(), '_raffles_interval', true);
                                        $interval_count = (int) get_post_meta(get_the_ID(), '_raffles_interval_count', true);
                                        
                                        if($interval_count === 1) {
                                            echo $interval;
                                        } else {
                                            echo $interval_count . ' ' . $interval . 's';
                                        }
                                    ?>
                                </div>
                            </div>
                        <?php else : ?>
                            <div class="goat-product__once">
                                <h3 class="goat-product__title"><?php echo get_the_title() ?></h3>
                                <h4 class="goat-product__entry">
                                    <?php echo get_post_meta(get_the_ID(), '_raffles_entries', true) ?> 
                                    <?php if( get_post_meta(get_the_ID(), '_raffles_entries', true) == 1) {
                                        _e(' Entry');
                                    } else {
                                        _e(' Entries');
                                    } ?>
                                </h4>
                            </div>
                        <?php endif ?>

                        <?php if(isset($free_vip)) : ?>
                            <button data-sign="true" data-anim-size="163" data-free="true" data-id="<?php echo get_the_ID() ?>" class="goat-product__select anim-btn btn-sign light">
                                <span class="text-span">
                                    <?php _e('Select') ?>
                                </span>
                                <span class="icon">
                                    <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M2.33325 11C2.33325 6.67877 2.33325 4.51817 3.67568 3.17574C5.01811 1.83331 7.17871 1.83331 11.4999 1.83331C15.8211 1.83331 17.9817 1.83331 19.3242 3.17574C20.6666 4.51817 20.6666 6.67877 20.6666 11C20.6666 15.3212 20.6666 17.4818 19.3242 18.8242C17.9817 20.1666 15.8211 20.1666 11.4999 20.1666C7.17871 20.1666 5.01811 20.1666 3.67568 18.8242C2.33325 17.4818 2.33325 15.3212 2.33325 11Z" stroke="#121012" stroke-width="1.5"/>
                                    </svg>
                                </span>
                            </button>
                        <?php else : ?>
                            <button data-once="<?php echo !get_post_meta(get_the_ID(), '_raffles_interval', true) ?>" data-sign="true" data-anim-size="163" data-id="<?php echo get_the_ID() ?>" class="goat-product__select anim-btn btn-sign anim-text">
                                <span class="text-span">
                                    <?php if(!get_post_meta(get_the_ID(), '_raffles_interval', true)) : ?>
                                        <?php _e('Pay one time ') ?>
                                        <?php echo wc_price($product->get_price()) ?>
                                    <?php else : ?>
                                        <?php _e('Get started') ?>
                                    <?php endif ?>
                                </span>
                                <span class="icon">
                                    <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M2.33325 11C2.33325 6.67877 2.33325 4.51817 3.67568 3.17574C5.01811 1.83331 7.17871 1.83331 11.4999 1.83331C15.8211 1.83331 17.9817 1.83331 19.3242 3.17574C20.6666 4.51817 20.6666 6.67877 20.6666 11C20.6666 15.3212 20.6666 17.4818 19.3242 18.8242C17.9817 20.1666 15.8211 20.1666 11.4999 20.1666C7.17871 20.1666 5.01811 20.1666 3.67568 18.8242C2.33325 17.4818 2.33325 15.3212 2.33325 11Z" stroke="#121012" stroke-width="1.5"/>
                                    </svg>
                                </span>
                            </button>
                        <?php endif ?>
                    </div>

                    <?php if($atts['mode'] === 'sign-up') : ?>
                        <div class="goat-product__acum">
                            <!-- <h4 class="goat-product__acum-text"><?php _e('Entry Accum') ?></h4> -->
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
                        </div>
                    <?php endif ?>

                    <?php if(get_post_meta(get_the_ID(), '_raffles_interval', true)) : ?>
                        <p class="goat-product__entries">
                            <?php _e('Entries:') ?>
                            <strong>
                                <?php if(get_post_meta(get_the_ID(), '_goat_entries_table', true)) :?>
                                    <span class="goat-product__entries-quan">
                                        <?php echo get_post_meta(get_the_ID(), '_goat_entries_table', true)[0] * 12 ?>
                                </span>
                                <?php endif; 
                                _e(' per draw') ?>
                            </strong>
                        </p>
                    <?php endif ?>
                    <div class="goat-product__text">
                        <h3 class="goat-product__text-title">
                            <?php _e('Benefits') ?>
                        </h3>
                        <?php the_excerpt() ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; wp_reset_postdata() ?>
    <?php endif ?>
</div>

<?php 
    $args = [
        'post_type' => 'product',
        'posts_per_page' => -1,
        'meta_key'       => '_price', // Meta key for product price
        'orderby'        => 'meta_value_num', // Order by numeric meta value
        'order'          => 'ASC', // ASC for ascending order, DESC for descending order
        'meta_query'     => array(
            array(
                'key'     => '_price',
                'compare' => 'EXISTS',
            ),
            array(
                'key'     => '_raffles_interval',
                'compare' => 'EQUALS',
                'value' => 'year'
            ),
        ),
    ];
    $query = new WP_Query($args);

    if($query -> have_posts()) : ?>
        <div style="display: none" class="goat-products <?php echo $atts['class'] ?>" id="<?php echo $atts['yearly_id'] ?>">
            <?php while($query -> have_posts()) : $query -> the_post();
            $product = wc_get_product(get_the_ID());
            
            $isPublic = false;
                if(is_singular('goat_raffles')) {
                    $rafflePost = get_queried_object();
                    $raffleProducts = get_post_meta($rafflePost->ID, '_goat_raffle_products', true);
                    if($raffleProducts) {
                        if(!in_array(get_the_ID(), $raffleProducts)) continue;
                    }

                    $isPublic = get_post_meta($rafflePost->ID, '_goat_is_public_raffle', '')[0] === 'yes';
                }
                $wrongType = (is_singular('goat_raffles') && $isPublic ? 'simple' : 'goat_subscription');
                if($product->get_type() !== $wrongType) continue;
            ?>
                <div class="goat-product">
                    <div class="goat-product__cols">
                        <div class="goat-product__content">
                            <div class="goat-product__inner-big">
                                <div class="goat-product__inner-small">
                                    <h3 class="goat-product__title"><?php echo get_the_title() ?></h3>
                                    <div class="goat-product__price">
                                    <?php if($product->get_sale_price()) { ?>
                                        <span class="old"><?php  echo get_woocommerce_currency_symbol() . $product->get_regular_price() ?></span>
                                    <?php } ?>
                                    <span>
                                    <?php echo get_woocommerce_currency_symbol() . $product->get_price() ?></span>
                                    </span> 
                                    <?php _e(' / year') ?>
                                </div>
                                </div>

                                <?php if(isset($free_vip)) : ?>
                                    <button data-sign="true" data-anim-size="163" data-free="true" data-id="<?php echo get_the_ID() ?>" class="goat-product__select anim-btn btn-sign light">
                                        <span class="text-span">
                                            <?php _e('Select') ?>
                                        </span>
                                        <span class="icon">
                                            <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M2.33325 11C2.33325 6.67877 2.33325 4.51817 3.67568 3.17574C5.01811 1.83331 7.17871 1.83331 11.4999 1.83331C15.8211 1.83331 17.9817 1.83331 19.3242 3.17574C20.6666 4.51817 20.6666 6.67877 20.6666 11C20.6666 15.3212 20.6666 17.4818 19.3242 18.8242C17.9817 20.1666 15.8211 20.1666 11.4999 20.1666C7.17871 20.1666 5.01811 20.1666 3.67568 18.8242C2.33325 17.4818 2.33325 15.3212 2.33325 11Z" stroke="#121012" stroke-width="1.5"/>
                                            </svg>
                                        </span>
                                    </button>
                                <?php else : ?>
                                    <button data-sign="true" data-anim-size="163" data-id="<?php echo get_the_ID() ?>" class="goat-product__select anim-btn btn-sign anim-text">
                                        <span class="text-span">
                                            <?php _e('Get started') ?>
                                        </span>
                                        <span class="icon">
                                            <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M2.33325 11C2.33325 6.67877 2.33325 4.51817 3.67568 3.17574C5.01811 1.83331 7.17871 1.83331 11.4999 1.83331C15.8211 1.83331 17.9817 1.83331 19.3242 3.17574C20.6666 4.51817 20.6666 6.67877 20.6666 11C20.6666 15.3212 20.6666 17.4818 19.3242 18.8242C17.9817 20.1666 15.8211 20.1666 11.4999 20.1666C7.17871 20.1666 5.01811 20.1666 3.67568 18.8242C2.33325 17.4818 2.33325 15.3212 2.33325 11Z" stroke="#121012" stroke-width="1.5"/>
                                            </svg>
                                        </span>
                                    </button>
                                <?php endif ?>
                            </div>

                            <?php if($atts['mode'] === 'sign-up') : ?>
                                <div class="goat-product__acum">
                                    <!-- <h4 class="goat-product__acum-text"><?php _e('Entry Accum') ?></h4> -->
                                    <div class="range">
                                        <div class="value"><?php _e('1 year') ?></div>
                                        <div class="range-slider">
                                            <input
                                            type="range"
                                            min="1"
                                            max="3"
                                            value="1"
                                            class="range-input"
                                            step="1"
                                            />
                                            <div class="sliderticks">
                                            <span class="active"></span>
                                            <span></span>
                                            <span></span>
                                            </div>
                                        </div>
                                    
                                    </div>   
                                </div>
                            <?php endif ?>

                            <p class="goat-product__entries">
                                <?php _e('Entries:') ?>
                                <strong>
                                    <?php if(get_post_meta(get_the_ID(), '_goat_entries_table', true)) :?>
                                        <span class="goat-product__entries-quan">
                                            <?php echo get_post_meta(get_the_ID(), '_goat_entries_table', true)[0] ?>
                                    </span>
                                    <?php endif; 
                                    _e(' per draw') ?>
                                </strong>
                            </p>
                            <div class="goat-product__text">
                                <h3 class="goat-product__text-title">
                                    <?php _e('Benefits') ?>
                                </h3>
                                <?php the_excerpt() ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata() ?>
        </div>
    <?php endif ?>