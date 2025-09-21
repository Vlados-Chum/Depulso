<?php
	$this_id='fb_b1_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';

    $text = get_sub_field('text_block');
    $media = get_sub_field('media_block');
?>

<section id="<?php echo $this_id ?>" class="fb_b1" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="fb_b1__container"> 
        <div class="fb_b1__head head">
            <h2 class="fb_b1__title title">
                <?php echo get_sub_field('title'); ?>
            </h2>
            <h3 class="fb_b1__subtitle subtitle">
                <?php echo get_sub_field('subtitle'); ?>
            </h3>
        </div>
        <div class="fb_b1__body">
            <div class="fb_b1__text-block">
                <?php foreach($text as $textItem) { ?>
                    <p class="fb_b1__text-item">
                        <?php echo $textItem['text_item']; ?>
                    </p>
                <?php } ?>
            </div>
            <div class="fb_b1__media-block">
                <?php foreach($media as $mediaItem) { ?>
                    <div class="fb_b1__media-item">
                        <?php echo $mediaItem['media_item']; ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

