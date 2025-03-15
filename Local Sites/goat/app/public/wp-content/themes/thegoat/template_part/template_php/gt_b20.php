<?php
	$this_id='gt_b19_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';
    $background_img = get_sub_field('background_image');
    $background_img_mobile = get_sub_field('background_image_mobile');
?>

<section id="<?php echo $this_id ?>" class="gt_b20" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="gt_b20_container container">
        <div class="gt_b20__hero <?php if(wp_is_mobile()) : ?> mobile <?php endif; ?>" style="background-image: url(<?php echo wp_is_mobile() && $background_img_mobile ? esc_url($background_img_mobile['url']) : esc_url($background_img['url']); ?>);">
            <div class="gt_b20__inner">
                <?php if(get_sub_field('title')) : ?>
                    <h1 class="gt_b20__title"><?php echo esc_html(get_sub_field('title'));?></h1>
                <?php endif; ?>
                <?php if(get_sub_field('subtitle')) : ?>
                    <h2 class="gt_b20__subtitle">
                        <?php echo esc_html(get_sub_field('subtitle')); ?>
                    </h2>
                <?php endif;?>
                <?php if(get_sub_field('description')) : ?>
                    <div class="gt_b20__description"><?php echo get_sub_field('description');?></div>
                <?php endif; ?>
                <?php if(get_sub_field('button_text')) : ?>
                    <a <?php if(get_sub_field('button_link')):?> href="<?php echo esc_url(get_sub_field('button_link')) ?>"<?php endif; ?> class="gt_b20__button btn-sign anim-btn" data-anim-size="163">
                        <span>
                            <?php echo esc_html(get_sub_field('button_text'));?>
                            <?php $button_img = get_sub_field('button_image'); if($button_img) :?> 
                                <img src="<?php echo esc_url($button_img['url'])?>" alt="<?php echo esc_attr($button_img['alt']) ?>">    
                            <?php endif; ?>
                        </span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php if(get_sub_field('list')) : ?>
            <ul class="gt_b20__list">
                <?php while(have_rows('list')) : the_row() ?>
                    <li class="gt_b20__item">
                        <?php echo get_sub_field('item');?>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>
