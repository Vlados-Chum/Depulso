<?php
$this_id = 'ub_b3_' . $args['wmns_flax_counter'];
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

<section id="<?php echo $this_id ?>" class="vip-rewards" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container">
        <div class="vip-rewards__inner">
            <div class="vip-rewards__left">
                <?php $image = get_sub_field('image');
                if ($image) : ?>
                    <img src="<?php echo esc_url($image['url']) ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="">
                <?php endif; ?>
            </div>
            <div class="vip-rewards__right">
                <?php if (get_sub_field('title')) : ?>
                    <h2 class="title">
                        <?php echo get_sub_field('title') ?>
                    </h2>
                <?php endif ?>
                <?php if (get_sub_field('description')) : ?>
                    <div class="vip-rewards__description"><?php echo get_sub_field('description'); ?></div>
                <?php endif; ?>
                <?php if (get_sub_field('button_text')) : ?>
                    <a <?php if (get_sub_field('button_link')) : ?> href="<?php echo get_sub_field('button_link'); ?>" <?php endif; ?> target="_blank" class="btn">
                        <?php echo get_sub_field('button_text'); ?>
                        <svg class="arrow-btn" xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 23 23" fill="none">
                            <path d="M10.125 8.75L12.875 11.5L10.125 14.25" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M2.33325 11.5C2.33325 7.17879 2.33325 5.01818 3.67568 3.67576C5.01811 2.33333 7.17871 2.33333 11.4999 2.33333C15.8211 2.33333 17.9817 2.33333 19.3242 3.67576C20.6666 5.01818 20.6666 7.17879 20.6666 11.5C20.6666 15.8212 20.6666 17.9818 19.3242 19.3242C17.9817 20.6667 15.8211 20.6667 11.4999 20.6667C7.17871 20.6667 5.01811 20.6667 3.67568 19.3242C2.33325 17.9818 2.33325 15.8212 2.33325 11.5Z" stroke="#121012" stroke-width="1.5" />
                        </svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>