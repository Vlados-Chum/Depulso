<div class="goat-membership-modal__entries">
    <?php
        $args = [
            'post_type' => 'goat_raffles',
            'posts_per_page' => -1,
            'order_by' => 'date',
        ];
        $query = new WP_Query($args);
        $totalEntries = 0;

        
        if($query -> have_posts()) {
            while($query -> have_posts()) {
                $query -> the_post();
                
                // $userRaffles = get_post_meta(get_the_ID(), '_goat_raffle_users', true);
                // if($userRaffles) {
                    //     foreach($userRaffles as $userRaffle){
                        //         if(isset($userRaffle['id'])) {
                            
                        //             if($user->ID == $userRaffle['id'] && !$userRaffle['is_public'] && !is_admin()) {
                            //                 $totalEntries += $userRaffle['entries'];
                            //             }
                            
                            //         }
                            //     }
                            // }
                            
                $raffleId = get_the_ID();
                $userId = $user->ID;

                $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
                $table_name = $wpdb->prefix . 'raffle_entries';

                $raffleEntries = $wpdb->get_results(
                    $wpdb->prepare(
                        "SELECT * FROM $table_name WHERE raffle_id = %d and user_id= %d",
                        $raffleId,
                        $userId
                    )
                );
                $wpdb->close();
    
                if ($raffleEntries) {
                    foreach ($raffleEntries as $raffleEntry) {
                        if(!$raffleEntry->is_public && !get_post_meta(get_the_ID(), '_goat_is_winner_selected', true)) {
                            $totalEntries += $raffleEntry->entries;
                        }
                    }
                }
            } wp_reset_postdata();
        }
    ?>
    <h3><?php the_field('step2_title', 'option') ?></h3>
    <?php 
        $description = get_field('step2_description', 'option');
        $description = str_replace('{entries}', $totalEntries, $description);
        echo $description;

        if ($query->have_posts()) {
            echo '<div class="goat-membership-modal__entries-container">';
            while ($query->have_posts()) {
                $query->the_post();

                $entries = 0;
                // $userRaffles = get_post_meta(get_the_ID(), '_goat_raffle_users', true);
                // if ($userRaffles) {
                //     foreach ($userRaffles as $userRaffle) {
                //         if (isset($userRaffle['id'])) {
                //             if (
                //                 $user->ID == $userRaffle['id'] &&
                //                 !$userRaffle['is_public'] &&
                //                 !is_admin() &&
                //                 empty(get_post_meta(get_the_ID(), '_goat_is_winner_selected', true))
                //             ) {
                //                 $entries += $userRaffle['entries'];
                //             }
                //         }
                //     }
                // }
                $raffleId = get_the_ID();
                $userId = $user->ID;

                $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
                $table_name = $wpdb->prefix . 'raffle_entries';

                $raffleEntries = $wpdb->get_results(
                    $wpdb->prepare(
                        "SELECT * FROM $table_name WHERE raffle_id = %d and user_id = %d",
                        $raffleId,
                        $userId
                    )
                );
                $wpdb->close();
    
                if ($raffleEntries) {
                    foreach ($raffleEntries as $raffleEntry) {
                        if(!$raffleEntry->is_public && !get_post_meta(get_the_ID(), '_goat_is_winner_selected', true)) {
                            $entries += $raffleEntry->entries;
                        }
                    }
                }
                if ($entries > 0 && !get_post_meta(get_the_ID(), '_goat_is_winner_selected', true)) {
                    ?>
                    <div class="goat-membership-modal__entries-item">
                          <?php
                            $raffleImg = get_post_thumbnail_id(get_the_ID());
                            echo wp_get_attachment_image($raffleImg, 'full', false, ['class' => 'item__img']);
                        ?>
                        <div class="goat-membership-modal__entries-item-inner">
                            <div class="goat-membership-modal__entries-item-left">
                                <div class="goat-membership-modal__entries-item-content">
                                    <h4 class="no-input"><?php the_title(); ?></h4>  
                                    <p class="goat-membership-modal__entries-item-price">
                                        <?php echo get_woocommerce_currency_symbol() . get_post_meta(get_the_ID(), '_goat_valued_at', true) ?>
                                    </p>
                                </div>
                            </div>
                            <div class="goat-membership-modal__entries-item-middle"></div>
                            <div class="goat-membership-modal__entries-item-right">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                    <path d="M10.603 3.5H7.39704C4.37447 3.5 2.86319 3.5 1.9242 4.37868C1.22129 5.03644 1.04456 5.99429 1.00013 7.62083C0.994433 7.82936 1.17696 7.99601 1.39261 8.04888C2.08059 8.21755 2.58816 8.80331 2.58816 9.5C2.58816 10.1967 2.08059 10.7824 1.39261 10.9511C1.17696 11.004 0.994433 11.1706 1.00013 11.3792C1.04456 13.0057 1.22129 13.9636 1.9242 14.6213C2.86319 15.5 4.37447 15.5 7.39704 15.5H10.603C13.6255 15.5 15.1368 15.5 16.0758 14.6213C16.7787 13.9636 16.9554 13.0057 16.9999 11.3792C17.0056 11.1706 16.823 11.004 16.6074 10.9511C15.9194 10.7824 15.4118 10.1967 15.4118 9.5C15.4118 8.80331 15.9194 8.21755 16.6074 8.04888C16.823 7.99601 17.0056 7.82936 16.9999 7.62083C16.9554 5.99429 16.7787 5.03644 16.0758 4.37868C15.1368 3.5 13.6255 3.5 10.603 3.5Z" fill="white"/>
                                    <path d="M8.14595 7.52251C8.52594 6.84084 8.71594 6.5 9 6.5C9.28406 6.5 9.47406 6.84084 9.85405 7.52251L9.95236 7.69887C10.0603 7.89258 10.1143 7.98944 10.1985 8.05334C10.2827 8.11725 10.3875 8.14097 10.5972 8.18841L10.7881 8.23161C11.526 8.39857 11.895 8.48205 11.9828 8.76432C12.0706 9.04659 11.819 9.34072 11.316 9.92898L11.1858 10.0812C11.0429 10.2483 10.9714 10.3319 10.9392 10.4353C10.9071 10.5387 10.9179 10.6502 10.9395 10.8733L10.9592 11.0763C11.0352 11.8612 11.0733 12.2536 10.8435 12.4281C10.6136 12.6025 10.2682 12.4435 9.5773 12.1254L9.39855 12.0431C9.20222 11.9527 9.10406 11.9075 9 11.9075C8.89594 11.9075 8.79778 11.9527 8.60145 12.0431L8.4227 12.1254C7.7318 12.4435 7.38635 12.6025 7.15654 12.4281C6.92674 12.2536 6.96476 11.8612 7.04082 11.0763L7.0605 10.8733C7.08211 10.6502 7.09291 10.5387 7.06076 10.4353C7.0286 10.3319 6.95713 10.2483 6.81418 10.0812L6.68403 9.92898C6.18097 9.34072 5.92945 9.04659 6.01723 8.76432C6.10501 8.48205 6.47396 8.39857 7.21186 8.23161L7.40277 8.18841C7.61246 8.14097 7.7173 8.11725 7.80148 8.05334C7.88567 7.98944 7.93966 7.89258 8.04764 7.69887L8.14595 7.52251Z" fill="#121012"/>
                                </svg>
                                <p>
                                    <?php 
                                        echo $entries . ' ' . ($entries == 1 ? 'entry' : 'entries'); 
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            echo '</div>';
            wp_reset_postdata();
        }
    ?>

    <div class="goat-membership-modal__entries-btns">
        <button id="goat-membership-forfeit"><?php the_field('step2_button_2', 'option') ?></button>
        <button id="goat-membership-stay" data-anim-size="163" class="btn-sign anim-btn"><span><?php the_field('step2_button_1', 'option') ?></span></button>
    </div>
</div>