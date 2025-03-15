<div class="goat-membership-modal__cancel">
    <h3><?php the_field('step4_title', 'option') ?></h3>
    <div class="goat-membership-modal__cancel-description">
        <?php the_field('step4_description', 'option') ?>
    </div>
    <p class="error no-input"></p>
    <?php
        $customer_orders = wc_get_orders(array(
            'limit' => 1,
            'customer_id' => $user->ID,
            'orderby' => 'date',
            'order' => 'DESC',
        ));
    
        $orderId = '';
        if (!empty($customer_orders)) {
            $orderId = $customer_orders[0]->get_id();
        }
    ?>
    <button data-order-id="<?php echo $orderId ?>" id="goat-membership-terminate" data-anim-size="163" class="btn-sign anim-btn"><span><?php the_field('step4_button', 'option') ?></span></button>
</div>