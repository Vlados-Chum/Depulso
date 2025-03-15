<?php
	$this_id='gt_b4_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';
?>

<section id="<?php echo $this_id ?>" class="gt_b4" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container gt_b4__container">
        <?php 
            get_template_part('template_part/flexible/flexible', 'title', [
                'tag' => get_sub_field('title_tag'),
                'title' => get_sub_field('title'),
                'class' => 'gt_b4__title h2' 
            ]);
        ?>
        <div class="text gt_b4__text">
            <?php the_sub_field('text') ?>
        </div>
        <?php 
            // get_template_part('template_part/flexible/flexible', 'title', [
            //     'tag' => 'h2',
            //     'title' => 'Our partners',
            //     'class' => 'gt_b4__title_add'
            // ]);
        ?>
        <?php if(have_rows('list')) : ?>
            <div class="gt_b4__swiper swiper">
                <div class="swiper-wrapper">
                    <?php while(have_rows('list')) : the_row() ?>
                        <a href="<?php the_sub_field('link') ?>" class="swiper-slide gt_b4__slide">
                            <?php
                                $image = get_sub_field('image');
                                echo wp_get_attachment_image($image, 'full');
                            ?>
                        </a>
                    <?php endwhile ?>
                </div>
            </div>
        <?php endif ?> 
    </div>
</section>
