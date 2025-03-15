    <div class="goat-stipe-wrap">
        <?php if (isset($_GET['status']) && $_GET['status'] == 'success') : ?>
            <div class="notice notice-success is-dismissible">
                <p><?php _e('Webhook has been successfully added.', 'goat_raffles'); ?></p>
            </div>
        <?php endif; ?>
    
            <h1> <?php _e('Stripe status:') ?></h1>
            <p><?php 
                if(get_option('goat_raffles_signing_secret')) {
                    echo 'Your webhook is connected. Using button below you can reconnect it.';
                } else {
                    echo 'You need to connect webhook, using button below.';
                }
            ?></p>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php
                // Add a nonce field for security
                wp_nonce_field('goat_raffles_action', 'goat_raffles_nonce');
                ?>
                <input type="hidden" name="action" value="goat_raffles_run_code">
                <input type="submit" name="goat_raffles_submit" class="button button-primary" value="<?php echo (get_option('goat_raffles_signing_secret') ? 'Reconnect' : 'Connect') ?>">
            </form>
    </div>

    <style>
        .goat-stipe-wrap .notice {
            margin-left: 0;
        }
    </style>