<?php

function get_winners_handler() {
    // Initialize variables
    $paged = isset($_GET['paged']) ? intval($_GET['paged']) : 1;
    $type = isset($_GET['type']) ? sanitize_text_field($_GET['type']) : 'major';

    date_default_timezone_set('Australia/Sydney');
    $now = new DateTime("now", new DateTimeZone('Australia/Sydney')); 
    $today = $now->format('Y-m-d H:i:s');

    // Query for 'previous_winners' post type
    $args = [
        'post_type'      => 'previous_winners',
        'posts_per_page' => -1,
      //   'paged'          => $paged,
        'meta_query'     => [
            [
                'key'     => '_raffle_id',
                'compare' => 'EXISTS',
            ],
        ],
    ];

    $query = new WP_Query($args);
//     $args2 = [
//       'post_type'      => 'previous_winners',
//       'posts_per_page' => -1,
//       // 'paged'          => $paged + 1,
//       'meta_query'     => [
//           [
//               'key'     => '_raffle_id',
//               'compare' => 'EXISTS',
//           ],
//       ],
//   ];

//   $query2 = new WP_Query($args2);

    // Filter winners by associated raffle metadata
    $filtered_posts = [];
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $raffle_id = get_post_meta(get_the_ID(), '_raffle_id', true);
            $raffle_type = get_post_meta($raffle_id, '_goat_type', true);
            $raffle_end_date = get_post_meta($raffle_id, '_goat_raffle_end_date', true);

            if ($raffle_type === $type && strtotime($raffle_end_date) < strtotime($today)) {
                $filtered_posts[] = get_the_ID();
            }
        }
        wp_reset_postdata();
    }

   //  $filtered_posts2 = [];
   //  if ($query2->have_posts()) {
   //      while ($query2->have_posts()) {
   //          $query2->the_post();
   //          $raffle_id = get_post_meta(get_the_ID(), '_raffle_id', true);
   //          $raffle_type = get_post_meta($raffle_id, '_goat_type', true);
   //          $raffle_end_date = get_post_meta($raffle_id, '_goat_raffle_end_date', true);

   //          if ($raffle_type === $type && strtotime($raffle_end_date) < strtotime($today)) {
   //              $filtered_posts2[] = get_the_ID();
   //          }
   //      }
   //      wp_reset_postdata();
   //  }

    // Handle pagination
    $offset = ($paged - 1) * 9;
    $total_posts = count($filtered_posts);
    $filtered_posts = array_slice($filtered_posts, $offset, 9);

    // Prepare HTML output
    ob_start();
    if (!empty($filtered_posts)) {
        foreach ($filtered_posts as $post_id) {
            setup_postdata(get_post($post_id));
            $user_id = get_post_meta($post_id, '_user_id', true);
            $raffle_id = get_post_meta($post_id, '_raffle_id', true);
            ?>
            <div class="major__box box">
                <div class="box__row desktop">
                    <div class="box__group box__group--1">
                        <div class="box__cell-row box__cell-row--1">
                            <div class="box__pic-cell">
                                <div class="raffle-card__image">
                                    <?php
                                    $image = get_post_thumbnail_id($raffle_id);
                                    echo wp_get_attachment_image($image, 'full', false, ['style' => 'width: 100%; height: auto;']);
                                    ?>
                                </div>
                            </div>
                            <div class="box__prize-name">
                                <p class="box__name-prize"><?php echo get_the_title($raffle_id); ?></p>
                            </div>
                        </div>
                        <div class="box__cell-row box__cell-row--2">
                            <div class="box__pic-cell">
                                <?php
                                $img = get_post_meta($post_id, '_winner_img', true);
                                $img = wp_get_attachment_image($img, 'full', false, ['class' => 'box__img-cell']);
                                if (empty($img)) {
                                    $img = get_avatar($user_id, 96, 'mysteryman', '', ['class' => 'box__img-cell']);
                                }
                                echo $img;
                                ?>
                            </div>
                            <div class="box__prize-name">
                                <p class="box__name-prize"><?php echo get_post_meta($post_id, '_winner_name', true); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="box__group box__group--2">
                        <div class="box__cell-row box__cell-row--3">
                            <p class="box__cost-cell">
                                <?php echo get_woocommerce_currency_symbol() . get_post_meta($raffle_id, '_goat_valued_at', true); ?>
                            </p>
                        </div>
                        <div class="box__cell-row box__cell-row--4">
                            <p class="box__code-cell">
                                <?php echo get_post_meta($post_id, '_entry_number', true); ?>
                            </p>
                        </div>
                        <div class="box__cell-row box__cell-row--5">
                            <p class="box__date-cell">
                                <?php
                                $date = get_post_meta($raffle_id, '_goat_raffle_end_date', true);
                                echo date('d/m/Y', strtotime($date));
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
                                          $image = get_post_thumbnail_id($raffle_id);
                                          echo wp_get_attachment_image($image, 'full', false, ['style' => 'width: 100%; height: auto;']);
                                        ?>
                                       </div>
                                    <?php
                                       // }
                              ?>
                           </div>
                           <div class="box__prize-name">
                              <p class="box__name-prize">
                              <?php echo get_the_title($raffle_id) ?>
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
                                 $date = get_post_meta($raffle_id, '_goat_raffle_end_date', true);
                                 $formattedDate = date('d/m/Y', strtotime($date));
                                 echo $formattedDate;
                              ?>
                           </p>
                        </div>
                     </div>
                  </div>
            </div>
            <?php
        }
        wp_reset_postdata();
    } else {
        echo '<p>' . __('No winners found.', 'text-domain') . '</p>';
    }

    $html = ob_get_clean();

    // Return response
    wp_send_json_success([
        'html'        => $html,
        'isLastPage'  => empty($filtered_posts) ||  $offset + 1 === $total_posts,
    ]);
}

add_action('wp_ajax_get_winners', 'get_winners_handler');
add_action('wp_ajax_nopriv_get_winners', 'get_winners_handler');
