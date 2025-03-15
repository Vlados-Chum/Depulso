<?php
	$this_id='gt_b24_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';

    $info = get_sub_field("info");
    $infoItems = get_sub_field($info['items']);
?>

<section id="<?php echo $this_id ?>" class="gt_b24">
   <div class="gt_b24__container">
        <h2 class="gt_b24__title">
            <?php echo get_sub_field('title') ?>
        </h2>
        <div class="gt_b24__info info">
            <h3 class="info__title">
                <?php echo get_sub_field($info['title']) ?>
            </h3>
            <ul class="info__list">
                <?php foreach($infoItems as $infoItem) { ?>
                    <li class="info__item-list">
                        <p class="info__text-item">
                            <?php echo get_sub_field($infoItem['item']); ?>
                        </p>
                    </li>
                <?php } ?>
            </ul>
        </div>
        
   </div>
</section>