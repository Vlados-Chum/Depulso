<?php
	$this_id='fb_b6_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';

    $brands = get_sub_field('brands');
?>

<section id="<?php echo $this_id ?>" class="fb_b6" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="fb_b6__container"> 
        <div class="fb_b6__head head">
            <h2 class="fb_b6__title title">
                <?php echo get_sub_field('title'); ?>
            </h2>
            <h3 class="fb_b6__subtitle subtitle">
                <?php echo get_sub_field('subtitle'); ?>
            </h3>
        </div>
        <div class="fb_b6__body">
            <div class="fb_b6__form">
                <?php echo do_shortcode('[contact-form-7 id="95f8ac2" title="Contact form 1"]'); ?>
            </div>
        </div>
    </div>
</section>

