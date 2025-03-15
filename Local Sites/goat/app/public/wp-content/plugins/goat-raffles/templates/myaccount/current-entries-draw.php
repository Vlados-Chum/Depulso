<section class="gt_b">
   <div class="gt_b__container">
      <div class="entries">
<div class="code-copied">
           <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                 <path d="M6 11.2L8.85714 14L16 7" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
           </svg>
           <?php
              _e('Successfully Copied!');
           ?>
        </div>
        <div class="entries__headline">
           <h1 class="entries__title">
              <?php _e('Current entries') ?>
           </h1>
        </div>
        <a href="<?php echo get_home_url() ?>/my-account/current-entries/" class="entries__button">
           <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/arrow.svg" alt="return_icon" class="entries__img-btn">
           <p class="entries__text-btn">
           <?php _e('Back') ?>
        </p>
        </a>

         <div class="entries__body body" id="entries-container">
<div class="body__item item">
              <div class="item__pic">
                 <?php
                    $raffleMeta = get_post_meta($raffleId);
                    $image = get_post_thumbnail_id($raffleId);
                    echo wp_get_attachment_image($image, 'full', false, ['style' => 'width: 100%; height: auto']);
                 ?>
              </div>
                 <div class="item__name">
                   <?php echo get_the_title($raffleId) ?>
                 </div>
                 <div class="item__group">
                    <div class="item__draw item__draw--first">
                       <?php
                           $label = __('Revealed draw seed:');
                           $seed = get_post_meta($raffleId, '_server_seed', true);

                           $endDate = get_post_meta($raffleId, '_goat_raffle_end_date', true);
                           $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));

                           if(!get_post_meta($raffleId, '_goat_is_winner_selected', true) && strtotime($time->format('d.m.Y, H:i:s')) < strtotime($endDate)){
                               $seed = hash('sha256', $seed);
                               $label = __('Hashed draw seed:');
                           }
                       ?>
                       <p class="item__seed">
                          <?php _e($label) ?>
                       </p>
                       <p class="item__num">
                         <?php _e($seed) ?>
                       </p>
                    </div>
                    <div class="item__draw">
                       <p class="item__seed">
                          <?php _e('Draw ID') ?>
                       </p>
                       <p class="item__num item__num--orange">
                           <?php
                               _e(get_post_meta($raffleId, '_nonce', true))
                           ?>
                       </p>
                    </div>
                 </div>
           </div>
           <div class="body__hidden hidden">
              <div class="hidden__draw hidden__draw--first">
                 <p class="hidden__seed">
                    <?php echo $label ?>
                 </p>
                 <p class="hidden__num">
                  <?php echo $seed ?>
                 </p>
              </div>
              <div class="hidden__draw">
                 <p class="hidden__seed">
                    <?php _e('Nonce Seed') ?>
                 </p>
                 <p class="hidden__num hidden__num--orange">
                 <?php _e(get_post_meta($raffleId, '_nonce', true)) ?>
                 </p>
              </div>
           </div>
           <div class="body__head head">
              <div class="head__row row-head">
                 
                    <p class="row-head__id">
                       <?php _e('Record ID') ?>
                    </p>
                    <?php if(get_post_meta($raffleId, '_goat_is_winner_selected', true) && strtotime($time->format('d.m.Y, H:i:s')) > strtotime($endDate)){ ?>
                        <p class="row-head__nonce">
                           <?php _e('Hashed Result') ?>
                        </p>
                    <?php } ?>
                    <p class="row-head__ceed">
                       <?php _e('Entry Seed') ?>
                    </p>
                 
                    <p class="row-head__type">
                       <?php _e('Entry Type') ?>
                    </p>
                    <p class="row-head__name">
                       <?php _e('Draw Date') ?>
                    </p>
              </div>
           </div>
            <?php
                $user_id = get_current_user_id();
                $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
                $table_name = $wpdb->prefix . 'raffle_entries';
                
                $limit = 10; // Initial number of entries to load

                $entries = $wpdb->get_results(
                    $wpdb->prepare(
                        "SELECT * FROM $table_name WHERE user_id = %d AND raffle_id = %d LIMIT %d",
                        $user_id,
                        $raffleId,
                        $limit
                    )
                );

                if($entries) :
                    foreach($entries as $user) :
                    ?>
                        <div class="body__row row">
                            <p class="row__id"><?php echo $user->entry_code; ?></p>
                        <?php if(get_post_meta($raffleId, '_goat_is_winner_selected', true) && strtotime($time->format('d.m.Y, H:i:s')) > strtotime($endDate)){ ?>
                            <p class="row__nonce">
                                <span class="row__nonce-text"><?php _e('Hashed Result:') ?></span>
                                <?php
                                    $cls = $user->client_seed;
                                    $ses = get_post_meta($raffleId, '_server_seed', true);
                                    $nonce = get_post_meta($raffleId, '_nonce', true);
                                    $combinedSeed = $ses . $cls . $nonce;
                                    $hashedSeed = hash('sha256', $combinedSeed);
                                ?>
                                <span class="row__nonce-copy"><?php echo $hashedSeed; ?></span>
                            </p>
                            <?php } ?>
                            <p class="row__ceed">
                                <span class="row__ceed-text"><?php _e('Entry Seed: ') ?></span>
                                <span class="row__ceed-copy"><?php echo $user->client_seed; ?></span>
                            </p>
                            <p class="row__type">
                                <?php echo $user->is_public ? 'One-time' : 'VIP'; ?>
                            </p>
                            <p class="row__date">
                                <?php
                                    $date = get_post_meta($raffleId, '_goat_raffle_end_date', true);
                                    $dateObj = new DateTime($date);
                                    echo $dateObj->format("d/m/Y");
                                ?>
                            </p>
                            <hr>
                        </div>
            <?php endforeach; endif; ?>
         </div>

         <!-- Load More Button -->
            <div class="btn">
         <?php $nonce = wp_create_nonce('load_more_entries_nonce'); ?>
         <button class="btn__more-entries" id="load-more-btn" data-offset="<?php echo $limit; ?>" data-raffle-id="<?php echo $raffleId; ?>" data-nonce="<?php echo $nonce; ?>">
                <span class="btn__text-entries">
                    <?php _e('Load More') ?>
                </span>
                <svg class="btn__img-entries" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1.83398 10.9997C1.83398 6.67847 1.83398 4.51786 3.17641 3.17544C4.51884 1.83301 6.67944 1.83301 11.0007 1.83301C15.3219 1.83301 17.4825 1.83301 18.8249 3.17544C20.1673 4.51786 20.1673 6.67847 20.1673 10.9997C20.1673 15.3209 20.1673 17.4815 18.8249 18.8239C17.4825 20.1663 15.3219 20.1663 11.0007 20.1663C6.67944 20.1663 4.51884 20.1663 3.17641 18.8239C1.83398 17.4815 1.83398 15.3209 1.83398 10.9997Z" stroke="white" stroke-width="1.5"/>
                <path d="M13.75 11L11 11M11 11L8.25 11M11 11L11 8.25M11 11L11 13.75" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                </svg>

         </button>
</div>
      </div>
   </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const loadMoreBtn = document.getElementById("load-more-btn");

    if (!loadMoreBtn) return;

    loadMoreBtn.addEventListener("click", function() {
        document.querySelector('body').classList.add('goat-loading')
        let offset = parseInt(loadMoreBtn.getAttribute("data-offset"));
        let raffleId = loadMoreBtn.getAttribute("data-raffle-id");
        let nonce = loadMoreBtn.getAttribute("data-nonce");


        let formData = new FormData();
        formData.append("action", "load_more_entries");
        formData.append("offset", offset);
        formData.append("raffle_id", raffleId);
        formData.append("nonce", nonce);

        fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
            method: "POST",
            body: formData,
        })
        .then(response => response.text())
        .then(data => {
            document.querySelector('body').classList.remove('goat-loading')
            if (data.trim() === "no_more") {
                loadMoreBtn.style.display = "none"; // Hide button if no more entries
            } else {
                document.getElementById("entries-container").insertAdjacentHTML("beforeend", data);
                loadMoreBtn.setAttribute("data-offset", offset + 10);
            }
        })
        .catch(error => {
            document.querySelector('body').classList.add('goat-loading')
            console.error("Error:", error)
        });
    });
});
</script>
