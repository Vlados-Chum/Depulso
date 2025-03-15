<?php
function generate_uuid_v4() {
    // Generate 16 random bytes
    $data = random_bytes(16);

    // Set version to 0100 (UUID v4)
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    
    // Set the variant to 10xx (RFC 4122 variant)
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

    // Convert the byte array to a UUID string
    return sprintf(
        '%08s-%04s-%04s-%04s-%12s',
        bin2hex(substr($data, 0, 4)),
        bin2hex(substr($data, 4, 2)),
        bin2hex(substr($data, 6, 2)),
        bin2hex(substr($data, 8, 2)),
        bin2hex(substr($data, 10, 6))
    );
}

function generate_short_id($length = 5) {
    // Генеруємо UUID v4
    $uuid = bin2hex(random_bytes(16));
        
    // Обрізаємо до 5 символів
    return substr($uuid, 0, $length);
}

function render_pagination($current_page, $total_entries, $per_page, $page_url, $query_args = []) {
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

        // Add query arguments to the URL
        $query_string = http_build_query(array_merge($query_args, ['paged' => 1]));

        // "First" button
        if ($current_page > 1) {
            echo "<a href='{$page_url}?{$query_string}'>« First</a>";
        }

        // "Previous" button
        if ($current_page > 1) {
            $prev_query = http_build_query(array_merge($query_args, ['paged' => $current_page - 1]));
            echo "<a href='{$page_url}?{$prev_query}'>‹ Previous</a>";
        }

        // Page number links
        for ($i = $start_page; $i <= $end_page; $i++) {
            $current = $i == $current_page ? 'class="current"' : '';
            $page_query = http_build_query(array_merge($query_args, ['paged' => $i]));
            echo "<a href='{$page_url}?{$page_query}' $current>$i</a>";
        }

        // "Next" button
        if ($current_page < $total_pages) {
            $next_query = http_build_query(array_merge($query_args, ['paged' => $current_page + 1]));
            echo "<a href='{$page_url}?{$next_query}'>Next ›</a>";
        }

        // "Last" button
        if ($current_page < $total_pages) {
            $last_query = http_build_query(array_merge($query_args, ['paged' => $total_pages]));
            echo "<a href='{$page_url}?{$last_query}'>Last »</a>";
        }

        echo '</div>';
    }
}

// Example Usage