<?php
    $this_id = 'fb_b2_' . $args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:' . $ptm . 'px;padding-bottom:' . $pbm . 'px;"';
    $dStyle = 'style="padding-top:' . $pt . 'px;padding-bottom:' . $pb . 'px;"';

    $img = get_sub_field('image');
?>

<section id="<?php echo $this_id ?>" class="fb_b2" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div id="fb_b2" class="fb_b2__container">
        <div class="fb_b2__head head">
            <h2 class="fb_b2__title title">
                <?php echo get_sub_field('title'); ?>
            </h2>
            <h3 class="fb_b2__subtitle subtitle">
                <?php echo get_sub_field('subtitle'); ?>
            </h3>
        </div>
        <div class="fb_b2__body">
            <div class="fb_b2__left-body body">
                <?php if(have_rows('data_block_left')): ?>
                    <?php while(have_rows('data_block_left')): the_row(); ?>
                        <div class="body__block">
                            <p class="body__number">
                                <?php echo get_sub_field('number'); ?>
                            </p>
                            <p class="body__text">
                                <?php echo get_sub_field('cryteria'); ?>
                            </p>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <div class="fb_b2__img">
                <?php if ($img) {
                    echo wp_get_attachment_image($img, 'medium'); 
                } ?>
            </div>
            <div class="fb_b2__right-body body">
                <?php if(have_rows('data_block_right')): ?>
                    <?php while(have_rows('data_block_right')): the_row(); ?>
                        <div class="body__block">
                            <p class="body__number">
                                <?php echo get_sub_field('number'); ?>
                            </p>
                            <p class="body__text">
                                <?php echo get_sub_field('cryteria'); ?>
                            </p>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
