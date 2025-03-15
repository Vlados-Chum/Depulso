<?php
$this_id = 'gt_b12_' . $args['wmns_flax_counter'];
$ptm = get_sub_field('pt_m');
$pbm = get_sub_field('pb_m');
$pt = get_sub_field('pt');
$pb = get_sub_field('pb');
$mStyle = 'style="padding-top:' . $ptm . 'px;padding-bottom:' . $pbm . 'px;"';
$dStyle = 'style="padding-top:' . $pt . 'px;padding-bottom:' . $pb . 'px;"';

$partners_list = get_sub_field('partners_list');
?>

<section class="brand-partners gt_b12">
   <div class="brand-partners__container container">
      <div class="brand-partners__headline headline">
         <?php if(get_sub_field('title')) : ?>
         <h2 class="headline__title">
         <?php 
            $title = get_sub_field('title');
            $allowed_tags = array(
               'span' => array(
                   'class' => true,   
                   'style' => true,   
                   'id' => true
               )
           );
            echo wp_kses($title, $allowed_tags);
         ?>
         </h2>
         <?php endif; ?>
         <?php if(get_sub_field('subtitle')) : ?>
         <p class="headline__text">
            <?php  
               $subtitle = get_sub_field('subtitle');
               $allowed_tags = array(
                  'span' => array(
                      'class' => true,   
                      'style' => true,   
                      'id' => true
                  )
              );
               echo wp_kses($subtitle, $allowed_tags);
            ?>         
         </p>
         <?php endif; ?>
      </div>

      <div class="brand-partners__block block">
         <?php if($partners_list) { ?>
            <?php 
            foreach($partners_list as $i => $item) { ?>
               <?php if(($i+1) % 4 === 0) { ?>
                  <div style="--order: <?php echo (($i + 1) / 4) -1 ?>" class="brand-partners__line"></div>
               <?php } ?>
          <?php } ?>
          <div style="--order: <?php echo (count($partners_list) / 4 )?>" class="brand-partners__line"></div>
   
            <?php 
            foreach($partners_list as $i => $item) { ?>
               <?php if(($i+1) % 2 === 0) { ?>
                  <div style="--order: <?php echo (($i + 1) / 2) - 1 ?>" class="brand-partners__line--mobile"></div>
               <?php } ?>
          <?php } ?>
         <div style="--order: <?php echo (count($partners_list) / 2 )?>" class="brand-partners__line--mobile"></div>
         
         <?php 
            foreach($partners_list as $i => $item) { 
               if (!empty($item['logo'])) {
            ?>
               <div class="block__item item">
                  <img class="item__img item__img--1" src="<?php echo goat_assets_path ?>/img/cross.svg" alt="cross">
                  <?php if($i < 4) { ?>
                        <img class="item__img item__img--2" src="<?php echo goat_assets_path ?>/img/cross.svg" alt="cross"> 
                  <?php } ?>
                  <?php if(($i+1) % 4 === 0) { ?>
                        <img class="item__img item__img--3" src="<?php echo goat_assets_path ?>/img/cross.svg" alt="cross"> 
                  <?php } ?>
                  <?php if(array_search($item, $partners_list) === count($partners_list) - 1) { ?>
                        <img class="item__img item__img--4" src="<?php echo goat_assets_path ?>/img/cross.svg" alt="cross"> 
                  <?php } ?>
                  <?php if(($i+1) % 2 === 0) { ?>
                        <img class="item__img item__img--5" src="<?php echo goat_assets_path ?>/img/cross.svg" alt="cross"> 
                  <?php } ?>
                  <?php echo wp_get_attachment_image($item['logo'], 'large', false, ['class'=>'item__logo']); ?>
               </div>
            <?php 
               }
            } 
            ?>
      </div>
      <?php } ?>
   </div>
</section>