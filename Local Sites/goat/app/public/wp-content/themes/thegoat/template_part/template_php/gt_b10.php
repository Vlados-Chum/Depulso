<?php
$this_id = 'gt_b10_' . $args['wmns_flax_counter'];
$ptm = get_sub_field('pt_m');
$pbm = get_sub_field('pb_m');
$pt = get_sub_field('pt');
$pb = get_sub_field('pb');
$mStyle = 'style="padding-top:' . $ptm . 'px;padding-bottom:' . $pbm . 'px;"';
$dStyle = 'style="padding-top:' . $pt . 'px;padding-bottom:' . $pb . 'px;"';

$img = get_sub_field("hero_image");
$mobileImg = get_sub_field("hero_image_mobile");
?>

<style>
   #<?php echo $this_id ?> .section__hero {
      background-image: url(<?php echo wp_get_attachment_url($img, 'full') ?>)
   }
   @media (max-width: 576px) {
      #<?php echo $this_id ?> .section__hero {
      background-image: url(<?php echo wp_get_attachment_url($mobileImg, 'full') ?>)
      }
   }
</style>

<section id="<?php echo $this_id ?>" class="section gt_b10 <?php if(get_sub_field('hide_entire_section')) : ?>hidden<?php endif; ?>">
   <div class="section__container container">
      <div class="section__hero hero">
         <div class="hero__headline headline">
            <h1 class="headline__title">
               <?php the_sub_field('title'); ?>
            </h1>
            <p class="headline__subtitle">
               <?php the_sub_field('subtitle'); ?>
            </p>
            <?php 
            $button_link = get_sub_field('button_link');
            $enable_contact_form = get_sub_field('enable_contact_form');
            ?>
               <a <?php if (!$enable_contact_form && $button_link) : ?> href="<?php echo esc_url($button_link); ?>" <?php endif; ?> class="headline__button btn-sign anim-btn <?php if ($enable_contact_form) : ?>form-enabled<?php endif; ?>" data-anim-size="163">
                  <span>
                     <?php echo get_sub_field('button_label'); ?>
                     <?php $button_img = get_sub_field('button_image'); 
                     if ($button_img) : ?>
                        <img src="<?php echo esc_url($button_img['url']); ?>" alt="<?php echo esc_attr($button_img['alt']); ?>" class="headline__button-img">
                     <?php endif; ?>
                  </span>
               </a>
         </div>

      </div>
   </div">
   <?php if($enable_contact_form) : ?>
      <div class="section__popup">
         <div class="section__popup-form active">
            <svg class="section__popup-form-close" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
               <g clip-path="url(#clip0_2363_10869)">
                  <path d="M1 16C1 8.92893 1 5.3934 3.1967 3.1967C5.3934 1 8.92893 1 16 1C23.0711 1 26.6066 1 28.8033 3.1967C31 5.3934 31 8.92893 31 16C31 23.0711 31 26.6066 28.8033 28.8033C26.6066 31 23.0711 31 16 31C8.92893 31 5.3934 31 3.1967 28.8033C1 26.6066 1 23.0711 1 16Z" stroke="url(#paint0_linear_2363_10869)" stroke-width="1.2"/>
                  <path d="M11 21L16 16L21 11M21 21L11 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
               </g>
               <defs>
                  <linearGradient id="paint0_linear_2363_10869" x1="1" y1="1" x2="16.1617" y2="37.2126" gradientUnits="userSpaceOnUse">
                     <stop stop-color="#3B393B"/>
                     <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                  </linearGradient>
                  <clipPath id="clip0_2363_10869">
                     <rect width="32" height="32" fill="white"/>
                  </clipPath>
               </defs>
            </svg>
            <?php if(get_sub_field('contact_popup_title')) : ?>
               <h2 class="section__popup-form-title">
                  <?php echo esc_html(get_sub_field('contact_popup_title'));?>
               </h2>
            <?php endif; ?>
            <?php if(get_sub_field('contact_popup_description')) : ?>
               <p class="section__popup-form-description">
                  <?php echo esc_html(get_sub_field('contact_popup_description')); ?>
               </p>
            <?php endif; ?>
            <?php
               $form_code = get_sub_field('contact_form_shortcode');
               if ($form_code) :
                  echo do_shortcode($form_code);
               endif;
            ?>
         </div>
         <div class="section__popup-thank">
            <svg class="section__popup-thank-close" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
               <g clip-path="url(#clip0_2724_19127)">
                  <path d="M1 16C1 8.92893 1 5.3934 3.1967 3.1967C5.3934 1 8.92893 1 16 1C23.0711 1 26.6066 1 28.8033 3.1967C31 5.3934 31 8.92893 31 16C31 23.0711 31 26.6066 28.8033 28.8033C26.6066 31 23.0711 31 16 31C8.92893 31 5.3934 31 3.1967 28.8033C1 26.6066 1 23.0711 1 16Z" stroke="url(#paint0_linear_2724_19127)" stroke-width="1.2"/>
                  <path d="M11 21L16 16L21 11M21 21L11 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
               </g>
               <defs>
                  <linearGradient id="paint0_linear_2724_19127" x1="1" y1="1" x2="16.1617" y2="37.2126" gradientUnits="userSpaceOnUse">
                     <stop stop-color="#3B393B"/>
                     <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                  </linearGradient>
                  <clipPath id="clip0_2724_19127">
                     <rect width="32" height="32" fill="white"/>
                  </clipPath>
               </defs>
            </svg>
            <?php if(get_sub_field('thank_you_popup_title')) : ?>
               <h2 class="section__popup-thank-title">
                  <?php echo esc_html(get_sub_field('thank_you_popup_title'));?>
               </h2>
            <?php endif; ?>
            <?php if(get_sub_field('thank_you_popup_description')) : ?>
               <p class="section__popup-thank-description">
                  <?php echo esc_html(get_sub_field('thank_you_popup_description')); ?>
               </p>
            <?php endif; ?>
            <?php $thank_img = get_sub_field('thank_you_popup_image'); if($thank_img) : ?>
               <img src="<?php echo esc_url($thank_img['url']) ?>" alt="<?php echo esc_attr($thank_img['alt']) ?>" class="section__popup-thank-img">
            <?php endif; ?>
         </div>
      </div>
      <script>
         document.addEventListener('DOMContentLoaded', function () {
            const formEnabledButtons = document.querySelectorAll('.gt_b10 .form-enabled');
            formEnabledButtons.forEach(button => {
               button.addEventListener('click', function () {
                     const sectionPopup = this.closest('.gt_b10').querySelector('.section__popup');

                     if (sectionPopup) {
                        sectionPopup.classList.add('active');
                     }
               });
            });
            const closeButtons = document.querySelectorAll('.section__popup-form-close, .section__popup-thank-close');
            closeButtons.forEach(button => {
               button.addEventListener('click', function () {
                     const sectionPopup = this.closest('.section__popup');
                     if (sectionPopup) {
                        sectionPopup.classList.remove('active');
                     }
               });
            });
            const popups = document.querySelectorAll('.section__popup');
            popups.forEach(popup => {
               popup.addEventListener('click', function (event) {
                     if (event.target === popup) {
                        popup.classList.remove('active');
                     }
               });
            });
         });
      </script>
      <?php if(get_sub_field('thank_you_popup_title') || get_sub_field('thank_you_popup_description') || get_sub_field('thank_you_popup_image')) : ?>
         <script>
            document.addEventListener('DOMContentLoaded', function () {
               const wpcf7Element = document.querySelector('.gt_b10 .section__popup .wpcf7');
               let contactFormId = '';
               if (wpcf7Element) {
                     contactFormId = wpcf7Element.getAttribute('data-wpcf7-id'); 
               } 
               document.addEventListener('wpcf7mailsent', function (event) {
                     if (event.detail.contactFormId == contactFormId) {
                        const sectionPopupForm = document.querySelector('.gt_b10 .section__popup-form');
                        if (sectionPopupForm) {
                           sectionPopupForm.classList.remove('active');
                        }
                        const sectionPopupThank = document.querySelector('.gt_b10 .section__popup-thank');
                        if (sectionPopupThank) {
                           sectionPopupThank.classList.add('active');
                        }
                     }
               }, false);
            });
         </script>
      <?php endif; ?>
   <?php endif; ?>
</section>