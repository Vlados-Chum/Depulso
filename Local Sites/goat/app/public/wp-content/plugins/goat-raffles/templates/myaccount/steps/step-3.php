<div class="goat-membership-modal__offer">
    <h3><?php the_field('step3_title_1', 'option') ?></h3>
    <?php 
        $description = get_field('step3_title_2', 'option');
        $tierId = get_user_meta($user->ID, '_tier_id', true);
        $tierTitle = get_the_title($tierId);
        $description = str_replace('{tiertitle}',$tierTitle,$description);
    ?>
    <p class="goat-membership-modal__offer-description"><?php echo $description; ?></p>

    <div class="goat-membership-modal__offer-card">
        <div class="goat-membership-modal__offer-left">
            <p><?php _e('Subscription') ?></p>
            <p>
                <?php
                    $product = wc_get_product($tierId);
                    echo get_the_title($tierId);
                ?>
            </p>
        </div>
        <div class="goat-membership-modal__offer-right">
            <div class="goat-membership-modal__offer-price">
                <span> <?php echo get_woocommerce_currency_symbol() . $product->get_price() ?></span>
                <span><?php echo get_woocommerce_currency_symbol() . round($product->get_price() / 2, 2) ?> </span> 
            </div>
            <p>
                <?php _e('next month') ?>
            </p>
        </div>
    </div>

    <div class="goat-membership-modal__offer-btns">
        <button id="goat-membership-cancel"><?php the_field('step3_button_2', 'option') ?></button>
        <button id="goat-membership-sale" data-anim-size="163" class="btn-sign anim-btn"><span><?php the_field('step3_button_1', 'option') ?></span></button>
    </div>
</div>