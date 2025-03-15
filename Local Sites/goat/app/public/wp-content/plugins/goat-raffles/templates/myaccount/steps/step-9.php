<?php
    $user = wp_get_current_user();
    if(empty(get_user_meta($user->ID, '_applied_free_trial', true))) : ?>
    <div class="goat-membership-modal__vip-offer">
        <h3><?php the_field('step9_title_1', 'option') ?></h3>
        <h4><?php the_field('step9_title_2', 'option') ?></h4>
        <div class="goat-membership-modal__vip-offer-btns">
            <a href="<?php echo get_home_url()?>/my-account/manage-membership/?free-vip=true" id="goat-membership-vip-sale"><?php the_field('step9_button_2', 'option') ?></a>
            <button id="goat-membership-vip-cancel"><?php the_field('step9_button_2', 'option') ?></button>
        </div>
    </div>
<?php endif ?>