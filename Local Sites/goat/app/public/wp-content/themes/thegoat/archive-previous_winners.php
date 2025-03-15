<?php get_header() ?>

<section class="gt_b">
   <div class="gt_b__container">
      <div class="winners">
         <div class="winners__headline headline">
            <h1 class="headline__title">
               <?php _e('Winners') ?>
            </h1>
            <p class="headline__subtitle">
               <?php _e('At Goat Club, luck is always in the air. Take a look at our recent champions who’ve hit the jackpot!') ?>
            </p>
            <div class="headline__choice choice">
               <div class="choice__box">
                  <button data-choice="major" class="active">
                     <?php _e('Major') ?>
                  </button>
                  <button data-choice="minor">
                        <?php _e('Minor') ?>
                  </button>
               </div>
            </div>
         </div>
         
         <?php 
         date_default_timezone_set('Australia/Sydney');
         $now = new DateTime("now", new DateTimeZone('Australia/Sydney')); 
         $today = $now->format('Y-m-d H:i:s');
         $args = [
             'post_type'      => 'previous_winners',
             'posts_per_page' => -1,
             'meta_query'     => [
                 [
                     'key'     => '_raffle_id', // Ensure the winner is linked to a raffle
                     'compare' => 'EXISTS',
                 ],
             ],
         ];
         
         $query = new WP_Query($args);
         
         $filtered_posts = []; // Array to hold valid winners
         $filtered_posts_minor = [];

         if ($query->have_posts()) {
             while ($query->have_posts()) {
                 $query->the_post();
         
                 // Get raffle ID associated with the winner
                 $raffleId = get_post_meta(get_the_ID(), '_raffle_id', true);
         
                 // Get meta data from the raffle post
                 $raffleType = get_post_meta($raffleId, '_goat_type', true);
                 $raffleEndDate = get_post_meta($raffleId, '_goat_raffle_end_date', true);
         
                 // Check if the raffle conditions are met
                 if ($raffleType === 'major' && strtotime($raffleEndDate) < strtotime($today)) {
                     $filtered_posts[] = get_the_ID(); // Store the winner post ID
                 }
                 if($raffleType === 'minor' && strtotime($raffleEndDate) < strtotime($today)) {
                  $filtered_posts_minor[] = get_the_ID(); // Store the winner post ID
                 }
             }
             wp_reset_postdata();
         }
         

         
         $posts_per_page = 9;
         $current_page = get_query_var('paged') ? get_query_var('paged') : 1;
         $total_posts = count($filtered_posts);
         $total_posts_minor = count($filtered_posts_minor);
         
         // Calculate pagination offsets
         $paged_posts = array_slice($filtered_posts, 0, $posts_per_page);
         $filtered_posts_minor = array_slice($filtered_posts_minor, 0, $posts_per_page);
         
         // Display the filtered posts
         if (!empty($paged_posts)) :
         ?>
         <div class="winners__major major active">
            <div class="loader"></div>
            <?php 
            foreach ($paged_posts as $post_id) :
                 setup_postdata(get_post($post_id));
            ?>
            <?php
               $userId = get_post_meta($post_id, '_user_id', true);
               $raffleId = get_post_meta($post_id, '_raffle_id', true);
               $raffleMeta = get_post_meta($raffleId);
               // if(isset($raffleMeta['_goat_gallery_gallery_data'])) {
               //    $raffleGallery = $raffleMeta['_goat_gallery_gallery_data'];
               //    if($raffleGallery) {
               //       $raffleGallery = unserialize($raffleGallery[0]);
               //    }
               // }

               // $endDate = get_post_meta($raffleId, '_goat_raffle_end_date', true);
               // $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));
         
               // if(get_post_meta($raffleId, '_goat_type', true) === 'major' && strtotime($time) > strtotime($endDate)) : 
            ?>
               <div class="major__box box">
                  <div class="box__row desktop">
                     <div class="box__group box__group--1">
                        <div class="box__cell-row box__cell-row--1">
                           <div class="box__pic-cell">
                              <?php
                                    // if (!empty($raffleGallery)) {
                                    //    $attachment = $raffleGallery[0];
                                    //    $isVideo = str_contains($attachment, 'mp4');
                                    ?>
                                       <div class="raffle-card__image">
                                         <?php
                                          $image = get_post_thumbnail_id($raffleId);
                                          echo wp_get_attachment_image($image, 'full', false, ['style' => 'width: 100%; height: auto;']);
                                         ?>
                                       </div>
                                    <?php
                                       // }
                              ?>
                           </div>
                           <div class="box__prize-name">
                              <p class="box__name-prize">
                              <?php echo get_the_title($raffleId) ?>
                              </p>
                           </div>
                        </div>
                        <div class="box__cell-row box__cell-row--2">
                           <div class="box__pic-cell">
                              <?php 
                                 $img = get_post_meta($post_id, '_winner_img', true);
                                 $img = wp_get_attachment_image($img, 'full', false, ['class' => 'box__img-cell']);
                                 if(empty($img)) {
                                    $img = get_avatar($userId, 96, 'mysteryman', '', ['class' => 'box__img-cell']);
                                 }

                                 echo $img;
                              ?>
                           </div>
                           <div class="box__prize-name">
                              <p class="box__name-prize">
                                 <?php echo get_post_meta($post_id, '_winner_name', true) ?>
                              </p>
                           </div>
                        </div>
                     </div>
                     <div class="box__group box__group--2">
                        <div class="box__group box__group--3">
                           <div class="box__cell-row box__cell-row--3">
                              <p class="box__cost-cell">
                                 <?php echo get_woocommerce_currency_symbol() . get_post_meta($raffleId, '_goat_valued_at', true) ?>
                              </p>
                           </div>
                           <div class="box__cell-row box__cell-row--4">
                           <p class="box__code-cell">
                              <?php echo get_post_meta($post_id, '_entry_number', true) ?>
                           </p>
                           </div>
                        </div>
                        <div class="box__cell-row box__cell-row--5">
                           <p class="box__date-cell">
                              <?php 
                                 $date = get_post_meta($raffleId, '_goat_raffle_end_date', true);
                                 $formattedDate = date('d/m/Y', strtotime($date));
                                 echo $formattedDate;
                              ?>
                           </p>
                        </div>
                     </div>
                  </div>
                  <div class="box__row mobile">
                     <div class="box__group box__group--1">
                        <div class="box__cell-row box__cell-row--1">
                           <div class="box__pic-cell">
                              <?php
                                    // if (!empty($raffleGallery)) {
                                    //    $attachment = $raffleGallery[0];
                                    //    $isVideo = str_contains($attachment, 'mp4');
                                    ?>
                                       <div class="raffle-card__image">
                                       <?php
                                          $image = get_post_thumbnail_id($raffleId);
                                          echo wp_get_attachment_image($image, 'full', false, ['style' => 'width: 100%; height: auto;']);
                                        ?>
                                       </div>
                                    <?php
                                       // }
                              ?>
                           </div>
                           <div class="box__prize-name">
                              <p class="box__name-prize">
                              <?php echo get_the_title($raffleId) ?>
                              </p>
                           </div>
                        </div>

                        <div class="box__group box__group--3">
                           <div class="box__cell-row box__cell-row--3">
                              <p class="box__cost-cell">
                                 <?php echo get_woocommerce_currency_symbol() . get_post_meta($raffleId, '_goat_valued_at', true) ?>
                              </p>
                           </div>
                           <div class="box__cell-row box__cell-row--4">
                           <p class="box__code-cell">
                              <?php echo get_post_meta($post_id, '_entry_number', true) ?>
                           </p>
                           </div>
                        </div>
                     </div>
                     <div class="box__group box__group--2">
                        <div class="box__cell-row box__cell-row--2">
                           <div class="box__pic-cell">
                              <?php 
                                 $img = get_post_meta($post_id, '_winner_img', true);
                                 $img = wp_get_attachment_image($img, 'full', false, ['class' => 'box__img-cell']);
                                 if(empty($img)) {
                                    $img = get_avatar($userId, 96, 'mysteryman', '', ['class' => 'box__img-cell']);
                                 }

                                 echo $img;
                              ?>
                           </div>
                           <div class="box__prize-name">
                              <p class="box__name-prize">
                                 <?php echo get_post_meta($post_id, '_winner_name', true) ?>
                              </p>
                           </div>
                        </div>
                        <div class="box__cell-row box__cell-row--5">
                           <p class="box__date-cell">
                              <?php 
                                 $date = get_post_meta($raffleId, '_goat_raffle_end_date', true);
                                 $formattedDate = date('d/m/Y', strtotime($date));
                                 echo $formattedDate;
                              ?>
                           </p>
                        </div>
                     </div>
                  </div>
               </div>
               <?php
               //  endif 
               ?>
            <?php endforeach; wp_reset_postdata() ?>
         </div>
         <div class="winners__major minor">
            <div class="loader"></div>  
                        <?php 
                        foreach ($filtered_posts_minor as $post_id) :
                             setup_postdata(get_post($post_id));
                        ?>
                        <?php
                           $userId = get_post_meta($post_id, '_user_id', true);
                           $raffleId = get_post_meta($post_id, '_raffle_id', true);
                           $raffleMeta = get_post_meta($raffleId);
                           // if(isset($raffleMeta['_goat_gallery_gallery_data'])) {
                           //    $raffleGallery = $raffleMeta['_goat_gallery_gallery_data'];
                           //    if($raffleGallery) {
                           //       $raffleGallery = unserialize($raffleGallery[0]);
                           //    }
                           // }
            
                           // $endDate = get_post_meta($raffleId, '_goat_raffle_end_date', true);
                           // $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));
                     
                           // if(get_post_meta($raffleId, '_goat_type', true) === 'major' && strtotime($time) > strtotime($endDate)) : 
                        ?>
                           <div class="major__box box">
                              <div class="box__row desktop">
                                 <div class="box__group box__group--1">
                                    <div class="box__cell-row box__cell-row--1">
                                       <div class="box__pic-cell">
                                          <?php
                                                // if (!empty($raffleGallery)) {
                                                //    $attachment = $raffleGallery[0];
                                                //    $isVideo = str_contains($attachment, 'mp4');
                                                ?>
                                                   <div class="raffle-card__image">
                                                     <?php
                                                      $image = get_post_thumbnail_id($raffleId);
                                                      echo wp_get_attachment_image($image, 'full', false, ['style' => 'width: 100%; height: auto;']);
                                                     ?>
                                                   </div>
                                                <?php
                                                   // }
                                          ?>
                                       </div>
                                       <div class="box__prize-name">
                                          <p class="box__name-prize">
                                          <?php echo get_the_title($raffleId) ?>
                                          </p>
                                       </div>
                                    </div>
                                    <div class="box__cell-row box__cell-row--2">
                                       <div class="box__pic-cell">
                                          <?php 
                                             $img = get_post_meta($post_id, '_winner_img', true);
                                             $img = wp_get_attachment_image($img, 'full', false, ['class' => 'box__img-cell']);
                                             if(empty($img)) {
                                                $img = get_avatar($userId, 96, 'mysteryman', '', ['class' => 'box__img-cell']);
                                             }
            
                                             echo $img;
                                          ?>
                                       </div>
                                       <div class="box__prize-name">
                                          <p class="box__name-prize">
                                             <?php echo get_post_meta($post_id, '_winner_name', true) ?>
                                          </p>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="box__group box__group--2">
                                    <div class="box__group box__group--3">
                                       <div class="box__cell-row box__cell-row--3">
                                          <p class="box__cost-cell">
                                             <?php echo get_woocommerce_currency_symbol() . get_post_meta($raffleId, '_goat_valued_at', true) ?>
                                          </p>
                                       </div>
                                       <div class="box__cell-row box__cell-row--4">
                                       <p class="box__code-cell">
                                          <?php echo get_post_meta($post_id, '_entry_number', true) ?>
                                       </p>
                                       </div>
                                    </div>
                                    <div class="box__cell-row box__cell-row--5">
                                       <p class="box__date-cell">
                                          <?php 
                                             $date = get_post_meta($raffleId, '_goat_raffle_end_date', true);
                                             $formattedDate = date('d/m/Y', strtotime($date));
                                             echo $formattedDate;
                                          ?>
                                       </p>
                                    </div>
                                 </div>
                              </div>
                              <div class="box__row mobile">
                                 <div class="box__group box__group--1">
                                    <div class="box__cell-row box__cell-row--1">
                                       <div class="box__pic-cell">
                                          <?php
                                                // if (!empty($raffleGallery)) {
                                                //    $attachment = $raffleGallery[0];
                                                //    $isVideo = str_contains($attachment, 'mp4');
                                                ?>
                                                   <div class="raffle-card__image">
                                                   <?php
                                                      $image = get_post_thumbnail_id($raffleId);
                                                      echo wp_get_attachment_image($image, 'full', false, ['style' => 'width: 100%; height: auto;']);
                                                    ?>
                                                   </div>
                                                <?php
                                                   // }
                                          ?>
                                       </div>
                                       <div class="box__prize-name">
                                          <p class="box__name-prize">
                                          <?php echo get_the_title($raffleId) ?>
                                          </p>
                                       </div>
                                    </div>
            
                                    <div class="box__group box__group--3">
                                       <div class="box__cell-row box__cell-row--3">
                                          <p class="box__cost-cell">
                                             <?php echo get_woocommerce_currency_symbol() . get_post_meta($raffleId, '_goat_valued_at', true) ?>
                                          </p>
                                       </div>
                                       <div class="box__cell-row box__cell-row--4">
                                       <p class="box__code-cell">
                                          <?php echo get_post_meta($post_id, '_entry_number', true) ?>
                                       </p>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="box__group box__group--2">
                                    <div class="box__cell-row box__cell-row--2">
                                       <div class="box__pic-cell">
                                          <?php 
                                             $img = get_post_meta($post_id, '_winner_img', true);
                                             $img = wp_get_attachment_image($img, 'full', false, ['class' => 'box__img-cell']);
                                             if(empty($img)) {
                                                $img = get_avatar($userId, 96, 'mysteryman', '', ['class' => 'box__img-cell']);
                                             }
            
                                             echo $img;
                                          ?>
                                       </div>
                                       <div class="box__prize-name">
                                          <p class="box__name-prize">
                                             <?php echo get_post_meta($post_id, '_winner_name', true) ?>
                                          </p>
                                       </div>
                                    </div>
                                    <div class="box__cell-row box__cell-row--5">
                                       <p class="box__date-cell">
                                          <?php 
                                             $date = get_post_meta($raffleId, '_goat_raffle_end_date', true);
                                             $formattedDate = date('d/m/Y', strtotime($date));
                                             echo $formattedDate;
                                          ?>
                                       </p>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <?php
                           //  endif 
                           ?>
                        <?php endforeach; wp_reset_postdata() ?>
         </div>
         <div class="major__btn btn">
            <?php if($total_posts > 9) : ?>
               <button data-choice="major" data-paged="1" class="btn__item-major">
                  <p class="btn__text-major">
                     <?php _e('More winners') ?>
                  </p>
                  <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/winners/major/cross.svg" alt="plus_img" class="btn__img">
               </button>
            <?php endif ?>

            <?php if($total_posts_minor > 9) : ?>
               <button style="display: none" data-choice="minor" data-paged="1" class="btn__item-major">
                  <p class="btn__text-major">
                     <?php _e('More winners') ?>
                  </p>
                  <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/winners/major/cross.svg" alt="plus_img" class="btn__img">
               </button>
            <?php endif ?>
         </div>
         <?php endif ?>
      </div>
   </div>

</section>

<?php get_footer() ?>