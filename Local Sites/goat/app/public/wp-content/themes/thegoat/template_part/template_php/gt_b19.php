<?php
	$this_id='gt_b19_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';
?>

<section id="<?php echo $this_id ?>" class="gt_b19" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container gt_b19__container">
        <div class="gt_b19__inner">
            <div class="gt_b19__decor gt_b19__decor_1"></div>
            <div class="gt_b19__decor gt_b19__decor_2"></div>
            <div class="gt_b19__decor gt_b19__decor_3"></div>
            <div class="gt_b19__decor gt_b19__decor_4"></div>
            <div class="gt_b19__decor gt_b19__decor_5"></div>
            <div class="gt_b19__content">
                <?php 
                    get_template_part('template_part/flexible/flexible', 'title', [
                        'tag' => get_sub_field('title_tag'),
                        'title' => get_sub_field('title'),
                        'class' => 'gt_b19__title h2'
                    ]);
                ?>
                <div class="text gt_b19__text">
                    <?php the_sub_field('text') ?>
                </div>
                <?php 
                    if(get_sub_field('button_text')) :
                        get_template_part('template_part/btn/btn', 'sign', [
                            'link' =>  get_sub_field('button_link'),
                            'text' => get_sub_field('button_text'),
                            'class' => 'gt_b19__btn'
                        ]);
                    endif 
                ?>   
            </div>
            <?php 
                $image1 = get_sub_field('image_1');
                echo wp_get_attachment_image($image1, 'full', [], ['class' => 'gt_b19__img gt_b19__img_1']);

                $image2 = get_sub_field('image_2');
                echo wp_get_attachment_image($image2, 'full', [], ['class' => 'gt_b19__img gt_b19__img_2']);

                $image2 = get_sub_field('image_3');
                echo wp_get_attachment_image($image2, 'full', [], ['class' => 'gt_b19__img gt_b19__img_3']);
            ?>
        </div>
    </div>
</section>
