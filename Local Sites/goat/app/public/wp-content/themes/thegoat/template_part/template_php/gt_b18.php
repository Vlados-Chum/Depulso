<section class="gt_b">
   <div class="container">
      <?php if(have_rows('draws', 'option')) :  ?>
      <div class="draw">
         <div class="draw__headline headline-draw">
            <h1 class="headline-draw__title">
               <?php the_field('title', 'option') ?>
            </h1>
            <div class="headline-draw__subtitle">
               <p class="headline-draw__text">
                  <?php the_field('text_content', 'option') ?>
               </p>
               <a target="_blank" href="<?php the_field('youtube_link', 'option') ?>" class="headline-draw__link">
                  <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/live_draw/youtube_icon.svg" alt="youtube-pic" class="headline-draw__img-link">
                  <p class="headline-draw__text-link">
                     <?php _e('YouTube') ?>
                  </p>
               </a>
            </div>
         </div>
         <div class="draw__block block">
            <div class="block__head">
               <p class="block__prize-head">
                  <?php echo esc_html(get_field('draws_first_column_title','option'));?>
               </p>
               <div class="block__group-head">
                  <p class="block__date-head">
                  <?php echo esc_html(get_field('draws_second_column_title','option'));?>
                  </p>
                  <p class="block__time-head">
                     <?php echo esc_html(get_field('draws_third_column_title','option'));?>
                  </p>
                  <p class="block__reminder-head">
                     <?php echo esc_html(get_field('draws_fourth_сolumn_title','option'));?>
                  </p>
               </div>
            </div>
            <?php while(have_rows('draws', 'option')) : the_row();
               $raffle = get_sub_field('raffle', 'option');

               if($raffle) : 

                  $raffleMeta = get_post_meta($raffle);
                  if(isset($raffleMeta['_goat_gallery_gallery_data'])) {
                     $raffleGallery = $raffleMeta['_goat_gallery_gallery_data'];
                     if($raffleGallery) {
                        $raffleGallery = unserialize($raffleGallery[0]);
                     }
                  }
             ?>
               <div class="block__row <?php echo (false ? 'block__row--complete' : '') ?>">
                  <div class="block__name-row">
                     <div class="block__pic-row">
                     <?php
                                    if (!empty($raffleGallery)) {
                                       $attachment = $raffleGallery[0];
                                       $isVideo = str_contains($attachment, 'mp4');
                                    ?>
                                          <?php if($isVideo) : ?>
                                                <video class="block__img-row" autoplay loop muted playsinline src="<?php echo esc_url($attachment) ?>"></video>
                                          <?php else : ?>
                                                <img class="block__img-row" src="<?php echo esc_url($attachment) ?>"/>
                                          <?php endif; ?>
                                    <?php
                                       }
                              ?>
                     </div>
                     <p class="block__textname-row">
                        <?php echo get_the_title($raffle) ?>
                     </p>
                  </div>
                  <div class="block__group-row">
                     <div class="block__date-row">
                        <?php echo get_sub_field('date') ?>
                     </div>
                     <div class="block__time-row" style="text-transform: uppercase">
                        <?php echo get_sub_field('time') ?> <br>
                        <?php _e('AEDT (summer time) ') ?>
                     </div>
                     <div class="block__reminder-row reminder-row">
                        <?php
                           $inputTime = get_sub_field('time', 'option');
                           $dateTime = DateTime::createFromFormat('h:i a', $inputTime);
                           $formattedTime = $dateTime->format('H:i:s');

                           // Input date and time
                           $date = str_replace('/', '-', get_sub_field('date', 'option')) . ' ' . $formattedTime;
                           $dateTime = new DateTime($date);
                           $formattedDate = $dateTime->format('Ymd\THis\Z');
                        ?>
                        <button data-link="<?php the_sub_field('youtube_link', 'option') ?>" data-start="<?php echo $formattedDate ?>" data-title="Goat Club live draw for <?php echo get_the_title($raffle) ?>" class="reminder-row__link">
                           <p class="reminder-row__text">
                              <?php _e('Notify Me') ?>
                           </p>
                           <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/live_draw/bell_icon.svg" alt="bell_img" class="reminder-row__img">
                        </button>
                     </div>
                  </div>
               </div>
               <?php endif ?>
               <?php endwhile?>
               <div class="block__btn btn">
               <button type="button" class="btn__more-draws">
                  <p class="btn__text-draws">
                     <?php _e('More draws') ?>
                  </p>
                  <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/cross.svg" alt="plus_img" class="btn__img-draws">
               </button>
            </div>
         </div>
      </div>
      <?php endif ?>
   </div>
</section>

<script>
  const calendarBtns = document.querySelectorAll('.reminder-row__link')
  calendarBtns.forEach(calendarBtn => {
   calendarBtn.addEventListener('click', (e) => {
      e.preventDefault()

      const title = encodeURIComponent(calendarBtn.dataset.title)
      const details = encodeURIComponent(calendarBtn.dataset.link)
      const startDate = calendarBtn.dataset.start 
      
      const googleCalendarUrl = `https://calendar.google.com/calendar/r/eventedit?text=${title}&details=${details}&dates=${startDate}/${startDate}`;
      window.open(googleCalendarUrl, "_blank");
   })
  })
</script>
