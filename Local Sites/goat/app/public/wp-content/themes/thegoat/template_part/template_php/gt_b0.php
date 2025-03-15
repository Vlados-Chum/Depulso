<?php
	$this_id='gt_b0_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';
?>

<section id="<?php echo $this_id ?>" class="gt_b0" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container gt_b0__container">
        <?php 
            // title
            get_template_part('template_part/flexible/flexible', 'title', [
                'tag' => get_sub_field('title_tag'),
                'title' => get_sub_field('title'),
                'class' => 'gt_b0__title'
            ]);
        ?>
        <div class="swiper gt_b0__swiper">
            <div class="swiper-wrapper">
                <?php echo do_shortcode('[goat_raffles_shortcode class="swiper-slide gt_b0__slide"]') ?>
            </div>
        </div>
    </div>
</section>
