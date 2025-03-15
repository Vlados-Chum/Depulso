<?php
	$this_id='gt_b22_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';

?>

<section id="<?php echo $this_id ?>" class="gt_b22">
   <div class="gt_b22__container">
        <h2 class="gt_b22__title">
            <?php echo get_sub_field('title') ?>
        </h2>
        <p class="gt_b22__text">
            <?php echo get_sub_field('text') ?>
        </p>
   </div>
</section>