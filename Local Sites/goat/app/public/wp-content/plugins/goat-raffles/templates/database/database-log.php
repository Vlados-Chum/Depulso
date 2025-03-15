<div class="wrap goat-log-wrap">
    <h1> <?php _e('Error log') ?> </h1>
    <?php 
        global $wpdb;
        $table_name = $wpdb->prefix . 'error_log';

        $errors = $wpdb->get_results("SELECT * FROM $table_name ORDER BY error_time DESC");
    
        if (empty($errors)) {
            echo '<p>No errors logged.</p>';
        } else {
            echo '<table class="widefat fixed" cellspacing="0">';
            echo '<thead>';
            echo '<tr>';
            echo '<th class="manage-column column-columnname" scope="col">Time</th>';
            echo '<th class="manage-column column-columnname" scope="col">Error Message</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
    
            foreach ($errors as $error) {
                echo '<tr>';
                echo '<td>' . esc_html($error->error_time) . '</td>';
                echo '<td>' . esc_html($error->error_message) . '</td>';
                echo '</tr>';
            }
    
            echo '</tbody>';
            echo '</table>';
        }
    ?>
</div>