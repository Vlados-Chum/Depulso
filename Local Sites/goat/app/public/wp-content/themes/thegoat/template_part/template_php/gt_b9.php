<?php
$this_id = 'gt_b9_' . $args['wmns_flax_counter'];
$ptm = get_sub_field('pt_m');
$pbm = get_sub_field('pb_m');
$pt = get_sub_field('pt');
$pb = get_sub_field('pb');
$mStyle = 'style="padding-top:' . $ptm . 'px;padding-bottom:' . $pbm . 'px;"';
$dStyle = 'style="padding-top:' . $pt . 'px;padding-bottom:' . $pb . 'px;"';
$img = get_sub_field("banner_image");
$img_mobile = get_sub_field('banner_image_mobile');
if (wp_is_mobile() && $img_mobile) {
   $background_image = wp_get_attachment_url($img_mobile, 'full');
} else {
   $background_image = wp_get_attachment_url($img, 'full');
}
?>

<section id="<?php echo $this_id ?>" class="section">
   <div class="section__intro intro-section" style="background-image: url(<?php echo esc_url($background_image); ?>)">
      <div class="intro-section__headline headline">
         <h1 class="headline__title">
            <?php the_sub_field('headline_title') ?>
         </h1>
         <p class="headline__subtitle">
            <?php the_sub_field('headline_subtitle') ?>
         </p>
      </div>
   </div>
   <div class="section__line"></div>
   <div class="section__story story">
      <div class="story__container">
         <div class="story__intro intro">
            <?php
            $badge = get_sub_field('badge');
            $badgeImg = $badge["image"];
            $badgeText = $badge["text"];
            ?>
            <div class="intro__logo logo">
               <?php
               echo wp_get_attachment_image($badgeImg, 'full', false, [
                  'class' => 'logo__img'
               ]);
               ?>
               <p class="logo__year">
                  <?php echo $badgeText ?>
               </p>
            </div>
            <div class="intro__text text">
               <?php the_sub_field('history_text') ?>
            </div>
         </div>
         <div class="story__products">
            <?php
            $prizesImage = get_sub_field('prizes_image');
            echo wp_get_attachment_image($prizesImage, 'full', false, [
               'class' => 'story__pic-products'
            ]);
            ?>
         </div>
         <?php if (have_rows('partners_list')) { ?>
            <div class="story__partners partners">
               <?php while (have_rows('partners_list')) {
                  the_row() ?>
                  <a href="<?php the_sub_field('link') ?>">
                     <?php
                     $partnerImage = get_sub_field('image');
                     echo wp_get_attachment_image($partnerImage, 'full', false, [
                        'class' => 'partners__logo'
                     ]);
                     ?>
                  </a>
               <?php } ?>
            </div>
         <?php } ?>
         <div class="story__text text">
            <?php the_sub_field('prize_winners_text') ?>
         </div>
         <div class="story__cup">
            <?php
            $prizeImage = get_sub_field('prize_winners_image');
            echo wp_get_attachment_image($prizeImage, 'full', false, [
               'class' => 'story__img-cup'
            ]);
            ?>
         </div>
         <div class="story__text text">
            <?php the_sub_field('support_text') ?>
         </div>
         <div class="story__advertisment">
            <?php
            $supportImage = get_sub_field('support_image');
            echo wp_get_attachment_image($supportImage, 'full', false, [
               'class' => 'story__img-advertisment'
            ]);
            ?>
         </div>
         <div class="story__text text">
            <?php the_sub_field('support_families_text') ?>
         </div>
         <div class="story__award">
            <?php
            $supportFamiliesImage = get_sub_field('support_families_image');
            echo wp_get_attachment_image($supportFamiliesImage, 'full', false, [
               'class' => 'story__img-award'
            ]);
            ?>
         </div>
         <?php
         $founder1 = get_sub_field('founder_1');
         $founder2 = get_sub_field('founder_2');

         $founder1Image = $founder1['image'];
         $founder2Image = $founder2['image'];
         ?>
         <div class="story__text text">
            <div class="text__founders-block">
               <a href="<?php echo $founder1['link'] ?>" class="text__goat-founders">
                  <?php
                  echo wp_get_attachment_image($founder1Image, 'full', false, ['class' => 'text__img-founder'])
                  ?>
                  <span class="text__emphasis text__emphasis--underline">
                     <?php echo $founder1['name'] ?>
                  </span>
               </a>
               <div class="text__description--founder">
                  <?php _e('and', 'gt') ?>
               </div>
               <a href="<?php echo $founder2['link'] ?>" class="text__goat-founders">
                  <?php
                  echo wp_get_attachment_image($founder2Image, 'full', false, ['class' => 'text__img-founder'])
                  ?>
                  <span class="text__emphasis text__emphasis--underline">
                     <?php echo $founder2['name'] ?>
                  </span>
               </a>
               <span class="text__emphasis">
                  <?php the_sub_field('founders_first_line') ?>
               </span>
            </div>
            <?php the_sub_field('founders_text') ?>
         </div>
      </div>
   </div>
</section>