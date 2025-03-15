<?php
$this_id = 'gt_b13_' . $args['wmns_flax_counter'];
$ptm = get_sub_field('pt_m');
$pbm = get_sub_field('pb_m');
$pt = get_sub_field('pt');
$pb = get_sub_field('pb');
$mStyle = 'style="padding-top:' . $ptm . 'px;padding-bottom:' . $pbm . 'px;"';
$dStyle = 'style="padding-top:' . $pt . 'px;padding-bottom:' . $pb . 'px;"';

$img = get_sub_field("cta_bg");
$mobileImg = get_sub_field("cta_bg_mobile");
?>

<style>
   #<?php echo $this_id ?> .section__cta {
      background-image: url(<?php echo wp_get_attachment_url($img, 'full') ?>)
   }
   @media (max-width: 576px) {
      #<?php echo $this_id ?> .section__cta {
      background-image: url(<?php echo wp_get_attachment_url($mobileImg, 'full') ?>)
      }
   }
</style>

<section id="<?php echo $this_id ?>" class="section">
   <div class="section__container">
      <div class="section__cta cta">
         <div class="cta__headline headline">
            <h1 class="headline__title">
               <?php the_sub_field('title') ?>
            </h1>
            <p class="headline__subtitle">
               <?php the_sub_field('subtitle') ?>
            </p>
            <?php 
     get_template_part('template_part/btn/btn', 'sign', [
           
           'text' => get_sub_field('button_label'),
            'class' => 'button-headline light'
     ]);
?>

         </div>
      </div>
   </div">
</section>