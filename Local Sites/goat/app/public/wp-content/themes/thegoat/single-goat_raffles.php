<?php get_header() ?>

<?php echo do_shortcode('[goat_raffle_shortcode id="' . get_the_ID() . '"]') ?>

<section class="gt_b7_winners">
    <div class="container gt_b7_winners__container">
        <?php 
            get_template_part('template_part/flexible/flexible', 'title', [
                'tag' => 'h2',
                'title' => __('Previous Winners'),
                'class' => 'gt_b7_winners__title h2'
            ]);
        ?>

        <?php 
		$list = get_field('testimonials_list', 'options');
		if(have_rows('testimonials_list', 'options')) : ?>
            <div id="gt_b7_winners__swiper" class="gt_b7_winners__swiper swiper">
                <div class="swiper-wrapper">
                    <?php while (have_rows('testimonials_list', 'options')) : the_row(); ?>
                    <div class="swiper-slide gt_b7_winners__slide">
                        <div class="gt_b7_winners__slide-top">
                            <div class="gt_b7_winners__slide-content">
                                <h3 class="gt_b7_winners__slide-title">
                                    <?php the_sub_field('name', 'options') ?>
                                </h3>

                                <div class="gt_b7_winners__slide-raffle_img">
                                    <?php
                                        $img = get_sub_field('prize_image', 'options');
                                        echo wp_get_attachment_image($img, 'full');
                                    ?>
                                </div>

                                <h4 class="gt_b7_winners__slide-raffle">
                                    <?php the_sub_field('prize_name', 'options') ?>
                                </h4>
                                <p class="gt_b7_winners__slide-date">
                                    <?php the_sub_field('end_date', 'options') ?>
                                </p>
                            </div>
                            <div class="gt_b7_winners__slide-image">
                                <?php
                                    $reviewImg = get_sub_field('review_image', 'options');
                                    echo wp_get_attachment_image($reviewImg, 'full');
                                ?>
                            </div>
                        </div>
                        <?php if(get_sub_field('review_text', 'options')) : ?>
                            <div class="gt_b7_winners__slide-testimonial text">
                                <?php the_sub_field('review_text', 'options') ?>
                            </div>
                        <?php endif ?>
                    </div>
                    <?php endwhile; ?>
                </div>
                <div class="gt_b7_winners__pagination" style="display: <?php echo (count($list) < 5 ? 'none' : 'inline-flex'); ?>"></div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php 
	if( have_rows('gt', get_the_ID()) ){
		$wmns_flax_counter = 0;
		while( have_rows('gt', get_the_ID()) ){
			the_row();
			get_template_part('template_part/template_php/'.get_row_layout(), null, array( 'wmns_flax_counter'=>$wmns_flax_counter++ ) );
		}
	} 
?>

<?php get_footer() ?>