<?php
	$this_id='gt_b21_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';

    $heroBackground = get_sub_field('background');
    $heroCtaButton = get_sub_field('cta_button');
?>

<section id="<?php echo $this_id ?>" class="gt_b21" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
   <div class="gt_b21__container">
        <div class="gt
        _b21__background background-hero">
            <?php echo wp_get_attachment_image($heroBackground, 'full'); ?>
            <div class="background-hero__headline">
                <h1 class="background-hero__title">
                <?php echo get_sub_field('title') ?>
                </h1>
                <?php if(get_sub_field('subtitle')) { ?>
                    <h2 class="background-hero__subtitle">
                    <?php echo get_sub_field('subtitle') ?>
                    </h2>
                <?php } ?>
                <a href="<?php echo $heroCtaButton['url']; ?>" class="background-hero__cta-bttn">
                <?php 
                    get_template_part('template_part/btn/btn', 'sign', [
                          'link' => get_home_url() . '/sign-up',
                          'text' => get_sub_field('button_text'),
                           'class' => 'gt_b1__btn'
                    ]);
                ?>

                   <?php echo $heroCtaButton['title']; ?>
                </a>
            </div>
        </div>
   </div>
</section>