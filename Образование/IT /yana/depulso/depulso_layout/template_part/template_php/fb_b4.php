<?php
	$this_id='fb_b4_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';

    $mainMedia = get_sub_field('media_main');
    $mediaOne = get_sub_field('media_two');
    $mediaTwo = get_sub_field('media_three');
    $mediaThree = get_sub_field('media_four');
    $link = get_sub_field('link');
?>

<section id="<?php echo $this_id ?>" class="fb_b4" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="fb_b4__container"> 
        <div class="fb_b4__head head">
            <h2 class="fb_b4__title title">
                <?php echo get_sub_field('title'); ?>
            </h2>
            <h3 class="fb_b4__subtitle subtitle">
                <?php echo get_sub_field('subtitle'); ?>
            </h3>
        </div>
        <div class="fb_b4__body">
            <div class="fb_b4__left">
                <div class="fb_b4__media-one">
                    <?php echo $mediaOne; ?>
                </div>
                <div class="fb_b4__media-two">
                    <?php echo $mediaTwo; ?>
                </div>
                <div class="fb_b4__media-three">
                    <?php echo $mediaThree; ?>
                </div>
                <a href="<?php echo $link['url']; ?>" class="fb_b4__link">
                    <?php echo $link['title']; ?>
                </a>
            </div>
            <div class="fb_b4__right">
                <div class="fb_b4__media-main">
                    <?php echo $mainMedia; ?>
                </div>
            </div>
        </div>
    </div>
</section>

