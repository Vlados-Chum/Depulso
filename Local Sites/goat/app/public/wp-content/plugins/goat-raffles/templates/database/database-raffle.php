

<tr class="goat-raffles-wrap__item database-raffle-item <?php echo (!empty(get_post_meta(get_the_ID(), '_goat_is_winner_selected', true)) ? 'database-raffle-item__selected' : '') ?>">
    <td>
        <?php 
            $imgs = get_post_meta($raffleId, '_goat_gallery_gallery_data', true);
            if($imgs) :
        ?>
        <img src="<?php echo $imgs[0] ?>" alt="raffle <?php echo $raffleId ?>">
        <?php else : ?>
            <img style="border-radius: 50%" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTKzS55qxh2KlpuDvKi8xbE18NU_Yoc0VVWCLkL13YLljUJ87lvia1xGkxrG4dtLip15-M&usqp=CAU" alt="">
        <?php endif ?>
    </td>
    <td>
        <h3><?php echo get_the_title($raffleId) ?></h2>
    </td>
    <td>
        <?php
            $startDate = get_post_meta($raffleId, '_goat_raffle_start_date', true);
            $endDate = get_post_meta($raffleId, '_goat_raffle_end_date', true);

            include realpath(dirname(__FILE__) . '/../../includes/countdown/class-goat-countdown.php');
            $goat_countdown = new Goat_countdown($startDate, $endDate, $raffleId);
            $goat_countdown_info = $goat_countdown->init();
            if($goat_countdown_info['status']) :
                echo $goat_countdown_info['content']; 
            else : 
        ?>

        <?php endif ?>
    </td>
    <td class="database-raffle-status">
        <?php _e('Started') ?>
    </td>
    <td>
        <?php 
            if(get_post_meta($raffleId, '_goat_is_public_raffle', true)) { 
                echo get_post_meta($raffleId, '_goat_is_public_raffle', true);
            } else {
                echo 'no';
            }
        ?>
    </td>
    <td>
        <?php
            $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
            $table_name = $wpdb->prefix . 'raffle_entries';
        
            // Query to count the total number of entries for the given raffle ID
            $total_entries = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT SUM(entries) FROM $table_name WHERE raffle_id = %d",
                    $raffleId
                )
            );  
            if($total_entries) {
                echo $total_entries;
            } else {
                echo '0';
            }

            $wpdb->close();
            ?>
    </td>
    <td>
        <a href="?page=goat_database_settings&raffle=<?php echo $raffleId ?>" class="database-raffle-button">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4 11.5V5.71231C4 5.05041 4 4.71946 4.05548 4.44379C4.29971 3.23023 5.31225 2.28098 6.60671 2.05201C6.90076 2 7.25377 2 7.9598 2C8.26914 2 8.42381 2 8.57246 2.01303C9.21332 2.06921 9.82122 2.30528 10.3168 2.69039C10.4317 2.77971 10.5411 2.88224 10.7598 3.08731L11.2 3.5C11.8526 4.11183 12.1789 4.41775 12.5697 4.62157C12.7844 4.73353 13.012 4.82195 13.2483 4.88508C13.6783 5 14.1398 5 15.0627 5H15.3617C17.4676 5 18.5205 5 19.2049 5.5771C19.2679 5.63018 19.3278 5.68635 19.3844 5.74537C20 6.38701 20 7.37415 20 9.34843V11.5" stroke="#1C274C" stroke-width="1.5"/>
                <path d="M10 17H14" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
                <path d="M3.47674 17.4839C2.99958 14.7678 2.761 13.4097 3.33908 12.433C3.4866 12.1838 3.66852 11.9582 3.87908 11.7634C4.7042 11 6.0379 11 8.7053 11H15.2947C17.9621 11 19.2958 11 20.1209 11.7634C20.3315 11.9582 20.5134 12.1838 20.6609 12.433C21.239 13.4097 21.0004 14.7678 20.5233 17.4839C20.1798 19.4391 20.008 20.4167 19.4129 21.0655C19.2585 21.2338 19.0858 21.383 18.8982 21.5101C18.175 22 17.2149 22 15.2947 22H8.70531C6.7851 22 5.825 22 5.10183 21.5101C4.9142 21.383 4.74145 21.2338 4.58706 21.0655C3.99198 20.4167 3.82024 19.4391 3.47674 17.4839Z" stroke="#1C274C" stroke-width="1.5"/>
            </svg>
        </a>
        <a href="post.php?post=<?php echo $raffleId ?>&action=edit" class="database-raffle-button">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
                <path d="M2 12.5001L3.75159 10.9675C4.66286 10.1702 6.03628 10.2159 6.89249 11.0721L11.1822 15.3618C11.8694 16.0491 12.9512 16.1428 13.7464 15.5839L14.0446 15.3744C15.1888 14.5702 16.7369 14.6634 17.7765 15.599L21 18.5001" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
                <path d="M18.562 2.9354L18.9791 2.5183C19.6702 1.82723 20.7906 1.82723 21.4817 2.5183C22.1728 3.20937 22.1728 4.32981 21.4817 5.02087L21.0646 5.43797M18.562 2.9354C18.562 2.9354 18.6142 3.82172 19.3962 4.60378C20.1783 5.38583 21.0646 5.43797 21.0646 5.43797M18.562 2.9354L14.7275 6.76995C14.4677 7.02968 14.3379 7.15954 14.2262 7.30273C14.0945 7.47163 13.9815 7.65439 13.8894 7.84776C13.8112 8.01169 13.7532 8.18591 13.637 8.53437L13.2651 9.65M21.0646 5.43797L17.23 9.27253C16.9703 9.53225 16.8405 9.66211 16.6973 9.7738C16.5284 9.90554 16.3456 10.0185 16.1522 10.1106C15.9883 10.1888 15.8141 10.2468 15.4656 10.363L14.35 10.7349M14.35 10.7349L13.6281 10.9755C13.4567 11.0327 13.2676 10.988 13.1398 10.8602C13.012 10.7324 12.9673 10.5433 13.0245 10.3719L13.2651 9.65M14.35 10.7349L13.2651 9.65" stroke="#1C274C" stroke-width="1.5"/>
            </svg>
        </a>
        <a href="<?php echo get_the_permalink($raffleId) ?>" class="database-raffle-button">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M13 11L22 2M22 2H16.6562M22 2V7.34375" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </a>
    </td>
</div>