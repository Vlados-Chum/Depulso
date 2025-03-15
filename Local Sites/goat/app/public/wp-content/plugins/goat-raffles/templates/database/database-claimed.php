<div class="wrap">
    <h1>Claimed Prizes</h1>
    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th>Prize Name</th>
                <th>Winner Name</th>
                <th>Claim Date</th>
                <th>Status</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch all previous winners
            $claimed_prizes = get_posts([
                'post_type' => 'previous_winners',  // Use previous_winners CPT
                'post_status' => 'publish',          // Only show published posts
                'numberposts' => -1                  // Get all winners
            ]);

            // Loop through each winner and display their prize details
            foreach ($claimed_prizes as $prize) {
                // Retrieve the prize and winner details
                $prize_name = get_the_title($prize);  // Use post title for prize name
                $winner_name = get_post_meta($prize->ID, '_winner_name', true);
                $prize_value = get_post_meta($prize->ID, '_prize_value', true);
                $claim_date = get_the_date('Y-m-d', $prize); // Format the claim date
                $status = get_post_meta($prize->ID, '_status', true); // Get prize status (claimed/unclaimed)
                $first_name = get_post_meta($prize->ID, '_first_name', true);
                $last_name = get_post_meta($prize->ID, '_last_name', true);
                $phone = get_post_meta($prize->ID, '_phone', true);
                $address = get_post_meta($prize->ID, '_address', true);
                if($first_name || $last_name) {
                ?>
                <tr>
                    <td><?php echo esc_html($prize_name); ?></td>
                    <td><?php echo esc_html($winner_name); ?></td>
                    <td><?php echo esc_html($claim_date); ?></td>
                    <td><?php echo esc_html($status); ?></td>
                    <td><?php echo esc_html($first_name); ?></td>
                    <td><?php echo esc_html($last_name); ?></td>
                    <td><?php echo esc_html($phone); ?></td>
                    <td><?php echo esc_html($address); ?></td>
                    <td><a href="<?php echo get_edit_post_link($prize->ID); ?>">View</a></td>
                </tr>
                <?php
                }
            }
            ?>
        </tbody>
    </table>
</div>
