<?php
    $user = wp_get_current_user();
    $productArr = [];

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
    $query = new WP_Query($args);
    
    if($query -> have_posts()) {
        while($query -> have_posts()) { 
            $query -> the_post();

            $product = wc_get_product(get_the_ID());
            if($product->get_type() !== 'goat_subscription') continue;
            $productArr[] = get_the_ID();
        }
        wp_reset_postdata();

        $downgradeID = 0;
        while($query -> have_posts()) { 
            $query -> the_post();
            $product = wc_get_product(get_the_ID());
            if($product->get_type() !== 'goat_subscription') continue;

            $activeIndex = array_search(get_user_meta($user->ID, '_tier_id', true), $productArr);
            $currentIndex = array_search(get_the_ID(), $productArr);

            if($currentIndex - $activeIndex > 0) {
            
            } else if($activeIndex === $currentIndex){
        
            } else {
                $downgradeID = get_the_ID();
            }
        }
        wp_reset_postdata();
    }
?>

<?php if($downgradeID) : ?>
    <div class="goat-membership-modal__downgrade">
        <h3 style="text-align: center"><?php the_field('step7_title', 'option') ?></h3>
        <?php if(get_field('step7_description','option')) : ?>
            <p class="goat-membership-modal__downgrade-description"><?php the_field('step7_description','option'); ?></p>
        <?php endif; ?>
        <div class="goat-membership-modal__downgrade-product">
            <?php $product = wc_get_product($downgradeID); ?>
            <div class="goat-membership-modal__downgrade-product-left">
                <p><?php _e('Subscription') ?></p>
                <p class="no-input"><?php echo get_the_title($downgradeID) ?></p>
            </div>
            <div class="goat-membership-modal__downgrade-product-right">
                <p class="no-input">
                    <?php echo wc_price($product->get_price()) ?>
                    <span class="date">/ month</span>
                </p>
            </div>
        </div>
        <div class="goat-membership-modal__downgrade-btns">
            <button id="goat-downgrade-no"><?php the_field('step7_button_1', 'option') ?></button>
            <button data-sale="true" data-subscription="<?php echo get_user_meta($user->ID, '_goat_subscription_active', true) ?>" data-id="<?php echo $downgradeID ?>" data-anim-size="163" class="goat-product__select btn-sign anim-btn"><span><?php the_field('step7_button_2', 'option') ?></span></button>
        </div>
    </div>
<?php endif ?>