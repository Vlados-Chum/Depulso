<?php if(!empty(get_user_meta($user->ID, '_points', true))) : ?>
    <div class="goat-points-widget">
        <?php _e('You have') ?>
        <span><?php echo get_user_meta($user->ID, '_points', true) ?></span>
        <?php _e('points') ?>
    </div>
<?php endif ?>