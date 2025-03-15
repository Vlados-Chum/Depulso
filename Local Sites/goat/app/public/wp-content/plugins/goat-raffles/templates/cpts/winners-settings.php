<?php wp_nonce_field(plugin_basename(goat_raffles_url_main), 'goat_meta_nonce'); ?>

<div style="margin-top: 30px">
    <div class="form-row">
        <label for="winner_name"><?php _e('Name:')?></label>
        <input disabled type="text" name="winner_name" id="winner_name" value="<?php echo get_post_meta($post->ID, '_winner_name', true) ?>">
    </div>
    <div class="form-row">
        <label for="winner_id"><?php _e('User id: ')?></label>
        <input disabled type="text" name="winner_id" id="winner_id" value="<?php echo get_post_meta($post->ID, '_winner_id', true) ?>">
    </div>
    <div class="form-row">
        <label for="raffle_id"><?php _e('Rafffle id: ')?></label>
        <input disabled type="text" name="raffle_id" id="raffle_id" value="<?php echo get_post_meta($post->ID, '_raffle_id', true) ?>">
        <a class="view-link" target="_blank" href="post.php?post=<?php echo get_post_meta($post->ID, '_raffle_id', true) ?>&action=edit">View</a>
    </div>
    <div class="form-row">
        <label for="entry_number"><?php _e('Entry number: ')?></label>
        <input disabled type="text" name="entry_number" id="entry_number" value="<?php echo get_post_meta($post->ID, '_entry_number', true) ?>">
    </div>
    <div class="form-row">
        <label for="winner_img"><?php _e('Winner image')?></label>
        <input type="hidden" id="winner_img" name="winner_img" id="winner_img" value="<?php echo get_post_meta($post->ID, '_winner_img', true) ?>">
        <img height="50" id="choose-winner-img-elem" src="<?php echo wp_get_attachment_url(get_post_meta($post->ID, '_winner_img', true)) ?>" alt="">

        <button id="choose-winner-img-btn"><?php _e('Choose') ?></button>
    </div>
</div>

<style>
    .form-row {
        position: relative;
    }

    .form-row .view-link {
        position: absolute;
        right: 20px;
    }
</style>