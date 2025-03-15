
<section class="gt_b">
   <div class="gt_b__container">
      <div class="raffles">
         <?php 
            $query = new WP_Query([
                'post_type' => 'goat_raffles',
                'posts_per_page' => -1,
                'meta_key'       => '_goat_raffle_end_date',
                'orderby'        => 'meta_value',
                'order'          => 'ASC',
                'meta_type'      => 'DATE'
            ]);

            $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
            $table_name = $wpdb->prefix . 'raffle_entries';
            $allEntries = 0; 
            $entries = [];
            while($query->have_posts()) : $query->the_post();

                // Query to count the total number of entries for the given raffle ID
                $entriesCurr = (int) $wpdb->get_var(
                     $wpdb->prepare(
                        "SELECT SUM(entries) FROM $table_name WHERE raffle_id = %d AND user_id = %d",
                        get_the_ID(),
                        wp_get_current_user()->ID,
                    )
                );

                $entries[get_the_ID()] = $entriesCurr;
                $allEntries += $entriesCurr;

                endwhile; wp_reset_postdata(); ?>

<?php if($allEntries < 1) : ?>
            <div class="empty">
         <h2 class="empty__title">
            <?php _e('Current Entries') ?>
         </h2>
         <div class="empty__body">
            <div class="empty__img">
               <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/paper.png" alt="blank_paper" class="empty__pic">
            </div>
            <div class="empty__bottom-body">
               <h3 class="empty__subtitle">
                  <?php _e("It's empty so far") ?>
               </h3>
               <p class="empty__text">
                  <?php _e('Your entry history is still empty. Discover our offers and start participating today!') ?>
               </p>
            </div>
            <?php 
                get_template_part('template_part/btn/btn', 'sign', [
                    'link' => get_home_url() . '/sign-up',
                    'text' => 'Go to the drawings',
                        
                ]);
            ?>
         </div>
      </div>
      <?php endif ?>

        <?php    if($allEntries > 0) :
         ?>
          <div class="raffles__headline">
            <h1 class="raffles__title">
               <?php _e('Your Entries') ?>
            </h1>
            <p class="raffles__subtitle">
               <?php _e('Tap a draw below to view your individual entries') ?>
            </p>
         </div>
         <div class="raffles__body body">
            <div class="body__head head">
               <div class="head__row row-head">
                  <p class="row-head__name">
                     <?php _e('Draw Name') ?>
                  </p>
                  <div class="row-head__box">
                     <p class="row-head__entries">
                        <?php _e('Total Entries') ?>
                     </p>
                     <p class="row-head__value">
                        <?php _e('Prize Value') ?>
                     </p>
                     <p class="row-head__date">
                        <?php _e('Draw Date') ?>
                     </p>
                  </div>
               </div>
            </div>
            <?php while($query->have_posts()) : $query->the_post();

                if($entries[get_the_ID()] > 0) :
                    $raffleMeta = get_post_meta(get_the_ID());
                    // if(isset($raffleMeta['_goat_gallery_gallery_data'])) {
                    //     $raffleGallery = $raffleMeta['_goat_gallery_gallery_data'];
                    // }
                    // if(isset($raffleGallery)) {
                    //     $raffleGallery = unserialize($raffleGallery[0]);
                    // }
            ?>
                <a href="?draw=<?php echo get_the_ID() ?>" class="body__row row">
                    <div class="row__name">
                        <div class="row__pic-name">
                            <?php
                                $image = get_post_thumbnail_id(get_the_ID());
                                echo wp_get_attachment_image($image, 'full', false, ['style' => 'width: 100%; height: auto']);
                            ?>
                        </div>
                        <p class="row__text-name">
                            <?php echo get_the_title(get_the_ID()) ?>
                        </p>
                    </div>
                    <div class="row__value value">
                        <p class="value__entry">
                            <?php 
                                echo $entries[get_the_ID()] . __(' entries');
                            ?>
                        </p>
                        <p class="value__prize">
                            <?php 
                                $price = get_post_meta(get_the_ID(), '_goat_valued_at', true);
                                if($price) {
                                    echo get_woocommerce_currency_symbol() . $price;
                                } else {
                                    echo '-';
                                }
                            ?>
                        </p>
                        <p class="value__date">
                            <?php 
                                $date = get_post_meta(get_the_ID(), '_goat_raffle_end_date', true);
                                
                                $dateObj = new DateTime($date); // Creating a DateTime object with a specific date
                                echo $dateObj->format("d/m/Y");
                                
                            ?>
                        </p>
                    </div>
                </a>
                <?php endif ?>
            <?php endwhile; wp_reset_postdata(); $wpdb->close();  ?>
         </div>
        <?php endif ?>
         <!-- <div class="raffles__btn btn">
            <button type="button" class="btn__more-raffles">
               <p class="btn__text-raffles">
                  More winners
               </p>
               <img src="<?php echo get_template_directory_uri(); ?>/assets/img/partners_img/cross.svg" alt="cross_img" class="btn__img-raffles">
            </button>
         </div> -->
      </div>
   </div>
</section>
