<div class="goat-raffles-wrap__users" data-raffle="<?php echo esc_attr($raffleId); ?>">
    <div class="goat-raffles-wrap__controls">
        <?php if($raffleId) { ?>
            <a href="?page=goat_database_settings&raffles=true" class="goat-raffles-wrap__back"><?php _e('Go back'); ?></a>
        <?php } else { ?>
            <a href="?page=goat_database_settings" class="goat-raffles-wrap__back"><?php _e('Go back'); ?></a>
        <?php } ?>
        <button onclick="exportTableToCSV('users.csv', '#raffles-users-table-<?php echo esc_attr($raffleId); ?>')"><?php _e('To csv'); ?></button>
    </div>
    <table class="goat-raffles-wrap__users-table goat-raffles-wrap__table" id="raffles-users-table-<?php echo esc_attr($raffleId); ?>">
        <thead>
            <tr>
                <?php if($raffleId) { ?>
                    <th><?php _e('Name:'); ?></th>
                    <th><?php _e('Email:'); ?></th>
                    <th><?php _e('Phone:'); ?></th>
                    <th><?php _e('Tier:'); ?></th>
                    <th><?php _e('Actions:'); ?></th>
                <?php } else { ?>
                    <th><?php _e('Name:'); ?></th>
                    <th><?php _e('Email:'); ?></th>
                    <th><?php _e('Phone:'); ?></th>
                    <th><?php _e('Tier:'); ?></th>
                    <td><?php _e('Entries:') ?></td>
                    <th><?php _e('Actions:'); ?></th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php
            if($raffleId) {
            $wpdb = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);
            $table_name = $wpdb->prefix . 'raffle_entries';

            // Pagination parameters
            $per_page = 100; // Entries per page
            $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
            $offset = ($current_page - 1) * $per_page;

            // Total entries for the raffle
            $total_entries = $wpdb->get_var(
                $wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE raffle_id = %d", $raffleId)
            );

            // Fetch paginated entries
            $raffleEntries = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT * FROM $table_name WHERE raffle_id = %d ORDER BY id ASC LIMIT %d OFFSET %d",
                    $raffleId,
                    $per_page,
                    $offset
                )
            );
            $wpdb->close();

            if ($raffleEntries) {
                foreach ($raffleEntries as $raffleEntry) {
                    $userId = $raffleEntry->user_id;

                    // Fetch user data
                    $user = get_userdata($userId);

                    if ($user) {
                        $username = esc_html($user->first_name . ' ' . $user->last_name);
                        $email = esc_html($user->user_email);
                        $phone = get_user_meta($userId, 'billing_phone', true);
                        $tier = get_the_title(get_user_meta($userId, '_tier_id', true));
                        ?>
                 
                        <tr>
                            <td><?php echo $username ?></td>
                            <td><?php echo $email ?></td>
                            <td><?php echo $phone ?></td>
                            <td><?php echo $tier ?></td>
                            <td>
                                <a href="?page=goat_database_settings&user-id=<?php echo $userId ?>">  
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4 11.5V5.71231C4 5.05041 4 4.71946 4.05548 4.44379C4.29971 3.23023 5.31225 2.28098 6.60671 2.05201C6.90076 2 7.25377 2 7.9598 2C8.26914 2 8.42381 2 8.57246 2.01303C9.21332 2.06921 9.82122 2.30528 10.3168 2.69039C10.4317 2.77971 10.5411 2.88224 10.7598 3.08731L11.2 3.5C11.8526 4.11183 12.1789 4.41775 12.5697 4.62157C12.7844 4.73353 13.012 4.82195 13.2483 4.88508C13.6783 5 14.1398 5 15.0627 5H15.3617C17.4676 5 18.5205 5 19.2049 5.5771C19.2679 5.63018 19.3278 5.68635 19.3844 5.74537C20 6.38701 20 7.37415 20 9.34843V11.5" stroke="#1C274C" stroke-width="1.5"/>
                                        <path d="M10 17H14" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
                                        <path d="M3.47674 17.4839C2.99958 14.7678 2.761 13.4097 3.33908 12.433C3.4866 12.1838 3.66852 11.9582 3.87908 11.7634C4.7042 11 6.0379 11 8.7053 11H15.2947C17.9621 11 19.2958 11 20.1209 11.7634C20.3315 11.9582 20.5134 12.1838 20.6609 12.433C21.239 13.4097 21.0004 14.7678 20.5233 17.4839C20.1798 19.4391 20.008 20.4167 19.4129 21.0655C19.2585 21.2338 19.0858 21.383 18.8982 21.5101C18.175 22 17.2149 22 15.2947 22H8.70531C6.7851 22 5.825 22 5.10183 21.5101C4.9142 21.383 4.74145 21.2338 4.58706 21.0655C3.99198 20.4167 3.82024 19.4391 3.47674 17.4839Z" stroke="#1C274C" stroke-width="1.5"/>
                                    </svg>
                                </a>
                                <a href="<?php echo wp_nonce_url(admin_url('admin-post.php?action=impersonate_user&user_id=' . $userId), 'impersonate_user') ?>">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="12" cy="9" r="3" stroke="#1C274C" stroke-width="1.5"/>
                                        <circle cx="12" cy="12" r="10" stroke="#1C274C" stroke-width="1.5"/>
                                        <path d="M17.9696 20C17.8105 17.1085 16.9252 15 12.0004 15C7.0757 15 6.1904 17.1085 6.03125 20" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                }
            } else {
                echo '<tr><td colspan="5">' . __('No users found for this raffle.') . '</td></tr>';
            }
        } else {
            $per_page = 100; // Entries per page
            $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
            $offset = ($current_page - 1) * $per_page;

            $users = array_slice($users, $offset, 100);
            foreach($users as $user) { 
                $username = esc_html($user->first_name . ' ' . $user->last_name);
                $email = esc_html($user->user_email);
                $phone = get_user_meta($user->ID, 'billing_phone', true);
                $tier = get_the_title(get_user_meta($user->ID, '_tier_id', true));
                $entries = get_user_meta($user->ID, '_raffles_entries', true);
                ?>
                 <tr>
                            <td><?php echo $username ?></td>
                            <td><?php echo $email ?></td>
                            <td><?php echo $phone ?></td>
                            <td><?php echo $tier ?></td>
                            <td><?php echo $entries ?></td>
                            <td>
                                <a href="?page=goat_database_settings&user-id=<?php echo $user->ID ?>">  
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4 11.5V5.71231C4 5.05041 4 4.71946 4.05548 4.44379C4.29971 3.23023 5.31225 2.28098 6.60671 2.05201C6.90076 2 7.25377 2 7.9598 2C8.26914 2 8.42381 2 8.57246 2.01303C9.21332 2.06921 9.82122 2.30528 10.3168 2.69039C10.4317 2.77971 10.5411 2.88224 10.7598 3.08731L11.2 3.5C11.8526 4.11183 12.1789 4.41775 12.5697 4.62157C12.7844 4.73353 13.012 4.82195 13.2483 4.88508C13.6783 5 14.1398 5 15.0627 5H15.3617C17.4676 5 18.5205 5 19.2049 5.5771C19.2679 5.63018 19.3278 5.68635 19.3844 5.74537C20 6.38701 20 7.37415 20 9.34843V11.5" stroke="#1C274C" stroke-width="1.5"/>
                                        <path d="M10 17H14" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
                                        <path d="M3.47674 17.4839C2.99958 14.7678 2.761 13.4097 3.33908 12.433C3.4866 12.1838 3.66852 11.9582 3.87908 11.7634C4.7042 11 6.0379 11 8.7053 11H15.2947C17.9621 11 19.2958 11 20.1209 11.7634C20.3315 11.9582 20.5134 12.1838 20.6609 12.433C21.239 13.4097 21.0004 14.7678 20.5233 17.4839C20.1798 19.4391 20.008 20.4167 19.4129 21.0655C19.2585 21.2338 19.0858 21.383 18.8982 21.5101C18.175 22 17.2149 22 15.2947 22H8.70531C6.7851 22 5.825 22 5.10183 21.5101C4.9142 21.383 4.74145 21.2338 4.58706 21.0655C3.99198 20.4167 3.82024 19.4391 3.47674 17.4839Z" stroke="#1C274C" stroke-width="1.5"/>
                                    </svg>
                                </a>
                                <a href="<?php echo wp_nonce_url(admin_url('admin-post.php?action=impersonate_user&user_id=' . $user->ID), 'impersonate_user') ?>">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="12" cy="9" r="3" stroke="#1C274C" stroke-width="1.5"/>
                                        <circle cx="12" cy="12" r="10" stroke="#1C274C" stroke-width="1.5"/>
                                        <path d="M17.9696 20C17.8105 17.1085 16.9252 15 12.0004 15C7.0757 15 6.1904 17.1085 6.03125 20" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
             <?php
            }
        }
            ?>
        </tbody>
    </table>

    <?php
$total_pages = ceil($total_entries / $per_page);
$max_visible_links = 5; // Maximum number of page links to show
$start_page = max(1, $current_page - floor($max_visible_links / 2));
$end_page = min($total_pages, $start_page + $max_visible_links - 1);

// Adjust start page if at the end of the range
if ($end_page - $start_page < $max_visible_links - 1) {
    $start_page = max(1, $end_page - $max_visible_links + 1);
}

if ($total_pages > 1) {
    echo '<div class="pagination">';

    // "First" button
    if ($current_page > 1) {
        echo "<a href='?page=goat_database_settings&raffle=" . $_GET['raffle'] . "&paged=1'>« First</a>";
    }

    // "Previous" button
    if ($current_page > 1) {
        echo "<a href='?page=goat_database_settings&raffle=" . $_GET['raffle'] . "&paged=" . ($current_page - 1) . "'>‹ Previous</a>";
    }

    // Page number links
    for ($i = $start_page; $i <= $end_page; $i++) {
        $current = $i === $current_page ? 'class="current"' : '';
        echo "<a href='?page=goat_database_settings&raffle=" . $_GET['raffle'] . "&paged=$i' $current>$i</a>";
    }

    // "Next" button
    if ($current_page < $total_pages) {
        echo "<a href='?page=goat_database_settings&raffle=" . $_GET['raffle'] . "&paged=" . ($current_page + 1) . "'>Next ›</a>";
    }

    // "Last" button
    if ($current_page < $total_pages) {
        echo "<a href='?page=goat_database_settings&raffle=" . $_GET['raffle'] . "&paged=$total_pages'>Last »</a>";
    }

    echo '</div>';
}
?>

</div>
