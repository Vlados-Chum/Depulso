<?php
	$this_id='gt_b7_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';

    $list = get_sub_field('list');
?>

<section id="<?php echo $this_id ?>" class="gt_b7" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container gt_b7__container">
        <?php 
            get_template_part('template_part/flexible/flexible', 'title', [
                'tag' => get_sub_field('title_tag'),
                'title' => get_sub_field('title'),
                'class' => 'gt_b7__title h2'
            ]);
        ?>

        <?php if(have_rows('list')) : ?>
            <div id="gt_b7__swiper" class="gt_b7__swiper swiper">
                <div class="swiper-wrapper">
                    <?php while (have_rows('list')) : the_row(); ?>
                    <div class="swiper-slide gt_b7__slide">
                        <div class="gt_b7__slide-top">
                            <div class="gt_b7__slide-content">
                                <h3 class="gt_b7__slide-title">
                                    <?php the_sub_field('name') ?>
                                </h3>

                                <div class="gt_b7__slide-raffle_img">
                                    <?php
                                        $img = get_sub_field('prize_image');
                                        echo wp_get_attachment_image($img, 'full');
                                    ?>
                                </div>

                                <h4 class="gt_b7__slide-raffle">
                                    <?php the_sub_field('prize_name') ?>
                                </h4>
                                <p class="gt_b7__slide-date">
                                    <?php the_sub_field('end_date') ?>
                                </p>
                            </div>
                            <div class="gt_b7__slide-image">
                                <?php
                                    $reviewImg = get_sub_field('review_image');
                                    echo wp_get_attachment_image($reviewImg, 'full');
                                ?>
                            </div>
                        </div>
                        <?php if(get_sub_field('review_text')) : ?>
                            <div class="gt_b7__slide-testimonial text">
                                <?php the_sub_field('review_text') ?>
                            </div>
                        <?php endif ?>
                    </div>
                    <?php endwhile; ?>
                </div>
                <div class="gt_b7__pagination" style="display: <?php echo (count($list) < 5 ? 'none' : 'inline-flex'); ?>"></div>
            </div>
        <?php endif; ?>
    </div>
</section>