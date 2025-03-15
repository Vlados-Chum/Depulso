<?php
	$this_id='gt_b3_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';
?>

<section id="<?php echo $this_id ?>" class="gt_b3" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container gt_b3__container">
        <?php 
            get_template_part('template_part/flexible/flexible', 'title', [
                'tag' => get_sub_field('title_tag'),
                'title' => get_sub_field('title'),
                'class' => 'gt_b3__title h2'
            ]);
            ?>
        <?php if(have_rows('list')) : ?>
            <div class="gt_b3__items">
                <div class="gt_b3__inner">
                <?php while(have_rows('list')) : the_row() ?>
                <?php 
                    $color = get_sub_field('color');
                    $rgb = '';
                    if(!empty($color)) {
                        $rgb = $color['red'] . ',' . $color['green'] . ',' . $color['blue'];
                    }
                ?>
                    <div class="gt_b3__item" style="--rgb: <?php echo $rgb ?>">
                        <?php
                            $image = get_sub_field('image');
                            $icon = get_sub_field('icon');
                            echo wp_get_attachment_image($image, 'full', [], ['class' => 'gt_b3__item-img']);
                            echo wp_get_attachment_image($icon, 'full', [], ['class' => 'gt_b3__item-icon']);
                        ?>
                        <h3 class="h3 gt_b3__item-title"><?php the_sub_field('title') ?></h3>
                        <div class="text gt_b3__item-text">
                            <?php the_sub_field('text') ?>
                        </div>
                    </div>
                <?php endwhile ?>
        </div>
        <div class="overlay gt_b3__inner"></div>
        </div>
        <?php endif ?>
        <?php 
            if(get_sub_field('button_text')) :
                get_template_part('template_part/btn/btn', 'sign', [
                    'link' =>  get_sub_field('button_link'),
                    'text' => get_sub_field('button_text'),
                    'class' => 'gt_b3__btn'
                ]);
            endif 
        ?>              
    </div>
</section>
