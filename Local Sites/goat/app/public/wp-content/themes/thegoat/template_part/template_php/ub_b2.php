<?php
$this_id = 'ub_b2_' . $args['wmns_flax_counter'];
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
?>

<section id="<?php echo $this_id ?>" class="partners" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container">
        <div class="partners__inner">
            <?php if (get_sub_field('title')) : ?>
                <h2 class="title">
                    <?php echo get_sub_field('title') ?>
                </h2>
            <?php endif ?>

            <div class="swiper partners-slider">
                <ul class="swiper-wrapper">
                    <?php if (have_rows('list_partners')) : ?>
                        <?php while (have_rows('list_partners')) : the_row(); ?>
                            <li class="swiper-slide">
                                <?php
                                $image = get_sub_field('item_logo');
                                ?>

                                <?php if ($image) : ?>
                                    <div class="img-wrapp">
                                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                                    </div>
                                <?php endif; ?>

                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>

        </div>
    </div>
</section>