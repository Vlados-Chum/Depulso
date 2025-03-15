<?php
    wp_nonce_field('goat_gallery_meta_box', 'goat_gallery_meta_box_nonce');
    $gallery_data = get_post_meta($post->ID, '_goat_gallery_gallery_data', true);
?>

<div id="goat_gallery_gallery_container">
    <ul class="goat_gallery_gallery">
        <?php
            if (!empty($gallery_data)) {
                foreach ($gallery_data as $attachment) {
                    $isVideo = str_contains($attachment, 'mp4');
                    ?>
                    <li class="attachment">
                        <div class="attachment-preview">
                            <div class="thumbnail">
                                    <?php if($isVideo) : ?>
                                        <video autoplay loop muted playsinline src="<?php echo esc_url($attachment) ?>"></video>
                                    <?php else : ?>
                                        <img src="<?php echo esc_url($attachment) ?>"/>
                                    <?php endif; ?>
                            </div>
                        </div>
                        <input type="hidden" name="goat_gallery_gallery_data[]" value="<?php echo esc_attr($attachment) ?>"/>
                        <a href="#" class="delete">×</a>
                    </li>
                    <?php
                }
            }
        ?>
    </ul>
    <div class="clear"></div>
    <p>
        <a href="#" class="button add_media"><?php _e('Add Media') ?></a>
        <a href="#" class="button add_video"><?php _e('Add Video') ?></a>
    </p>
</div>