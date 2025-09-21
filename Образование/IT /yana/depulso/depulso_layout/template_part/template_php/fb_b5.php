<?php
    $this_id = 'fb_b5_' . $args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:' . $ptm . 'px;padding-bottom:' . $pbm . 'px;"';
    $dStyle = 'style="padding-top:' . $pt . 'px;padding-bottom:' . $pb . 'px;"';

?>

<section id="<?php echo $this_id ?>" class="fb_b5" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="fb_b5__container"> 
        <div class="fb_b5__head head">
            <h2 class="fb_b5__title title">
                <?php echo get_sub_field('title'); ?>
            </h2>
            <h3 class="fb_b5__subtitle subtitle">
                <?php echo get_sub_field('subtitle'); ?>
            </h3>
        </div>
        <div class="fb_b5__body">
        <?php if (have_rows('slider')) : ?>
            <div class="fb_5__swiper swiper-container">
                <div class="fb_b5__wrapper swiper-wrapper">
                <?php while (have_rows('slider')) : the_row(); ?>
                    <div class="fb_b5__slide swiper-slide">
                        <div class="swiper-slide__img">
                            <?php $photo_id = get_sub_field('photo'); 
                            echo wp_get_attachment_image($photo_id, 'medium'); 
                            ?>
                        </div>
                        <div class="swiper-slide__info">
                            <p class="swiper-slide__name">
                                <?php echo get_sub_field('name'); ?>
                            </p>
                            <p class="swiper-slide__position">
                                <?php echo get_sub_field('position'); ?>
                            </p>
                        </div>
                    </div>
                <?php endwhile; ?>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        <?php endif; ?>
        </div>
    </div>
</section>
