<?php
	$this_id='fb_b0_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';

    $link = get_sub_field('link');
?>

<section id="<?php echo $this_id ?>" class="fb_b0" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="fb_b0__background">
        <img src="<?php echo get_sub_field('hero_background', 'full'); ?>" alt="bg-image">
    </div>
    <div class="fb_b0__container">
        <div class="fb_b0__body">
            <h1 class="fb_b0__title">
                <?php echo get_sub_field('title'); ?>
            </h1>
            <h2 class="fb_b0__subtitle">
                <?php echo get_sub_field('subtitle'); ?>
            </h2>
            <a href="<?php echo $link['url']; ?>" class="fb_b0__link">
                <?php echo $link['title']; ?>
            </a>
        </div>
    </div>
</section>


