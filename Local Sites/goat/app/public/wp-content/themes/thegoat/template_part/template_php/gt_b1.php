<?php
	$this_id='gt_b1_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';
?>

<section id="<?php echo $this_id ?>" class="gt_b1" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container gt_b1__container">
        <?php if(have_rows('slider')) : ?>
            <div class="gt_b1__swiper swiper">
                <div class="swiper-wrapper">
                    <?php while(have_rows('slider')) : the_row() ?>
                        <?php
                            $bg = wp_get_attachment_image(get_sub_field('image'), 'full', false, ['class' => 'gt_b1__img']);
                            if(!empty(get_sub_field('image_mobile')) && wp_is_mobile()) {
                                $bg = wp_get_attachment_image(get_sub_field('image_mobile'), 'full', false, ['class' => 'gt_b1__img']);
                            }
                        ?>
                        <?php if(get_sub_field('link')) : ?>
                            <a href="<?php echo get_sub_field('link') ?>" class="swiper-slide gt_b1__slide">
                        <?php else : ?>
                            <div class="swiper-slide gt_b1__slide">
                        <?php endif; ?>
                            <?php
                               $gif_id = get_sub_field('gif');
                               if ($gif_id) {
                                   echo wp_get_attachment_image($gif_id, 'full', false, [
                                       'class' => 'gt_b1__gif'
                                   ]);
                               }
                                echo $bg;
                                // get_template_part('template_part/flexible/flexible', 'title', [
                                //     'tag' => 'h2',
                                //     'title' => get_sub_field('title'),
                                //     'class' => 'gt_b1__title h1'
                                // ]);
                            ?>
                            <!-- <div class="text">
                                <?php the_sub_field('text') ?>
                            </div> -->
                            <?php 
                                // get_template_part('template_part/btn/btn', 'sign', [
                                //     'link' => get_home_url() . '/sign-up',
                                //     'text' => get_sub_field('button_text'),
                                //     'class' => 'gt_b1__btn'
                                // ]);
                            ?>
                        <?php if(get_sub_field('link')) : ?>
                            </a>
                        <?php else : ?>
                            </div>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </div>
            </div>
            <div class="gt_b1__pagination">
                
            </div>
        <?php endif ?>
    </div>
</section>
