<?php
	$this_id='gt_b6_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';
?>

<section id="<?php echo $this_id ?>" class="gt_b6" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container gt_b6__container">
        <div class="gt_b6__content">
            <?php 
                get_template_part('template_part/flexible/flexible', 'title', [
                    'tag' => get_sub_field('title_tag'),
                    'title' => get_sub_field('title'),
                    'class' => 'gt_b6__title h2'
                ]);
            ?>
            <div class="text">
                <?php the_sub_field('text') ?>
            </div>
        </div>
    </div>
</section>