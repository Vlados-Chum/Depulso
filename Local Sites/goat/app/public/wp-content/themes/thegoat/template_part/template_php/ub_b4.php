<?php
$this_id = 'ub_b4_' . $args['wmns_flax_counter'];
$ptm = get_sub_field('ptm');
$pt = get_sub_field('pt');
$pbm = get_sub_field('pbm');
$pb = get_sub_field('pb');
$mtm = get_sub_field('mtm');
$mt = get_sub_field('mt');
$mbm = get_sub_field('mbm');
$mb = get_sub_field('mb');
$heading = get_sub_field('heading');
$mStyle = 'style="padding-top:' . $ptm . 'px;padding-bottom:' . $pbm . 'px;margin-top:' . $mtm . 'px;margin-bottom:' . $mbm . 'px;"';
$dStyle = 'style="padding-top:' . $pt . 'px;padding-bottom:' . $pb . 'px;margin-top:' . $mt . 'px;margin-bottom:' . $mb . 'px;"';
$background_image =  get_sub_field('background_image');
?>

<section id="<?php echo $this_id ?>" class="register-email" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container">
        <?php $image_url = get_post_meta(get_the_ID(), 'background_image', true); ?>
        <div class="background" style="background-image: url('<?php echo $background_image['url']; ?>')">
            <div class="register-email__inner">
                <?php if (get_sub_field('title')) : ?>
                    <h2 class="title">
                        <?php echo get_sub_field('title') ?>
                    </h2>
                <?php endif ?>
                <div class="contact-form">
                    <?php echo do_shortcode('[contact-form-7 id="035567b" title="Register your email"]') ?>
                </div>
            </div>
        </div>
    </div>
</section>