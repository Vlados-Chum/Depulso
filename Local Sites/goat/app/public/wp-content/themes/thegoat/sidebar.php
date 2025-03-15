<?php if (is_shop() || is_post_type_archive() || is_product_category()) {
    echo '<div class="sidebar">';
    echo '<h3 class="sidebar-title">' . __('Categories', 'woocommerce') . '</h3>';
    display_product_categories_with_subcategories();
    echo '</div>';
}
