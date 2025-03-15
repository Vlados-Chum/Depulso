<?php

/*
 * ACF-pro add API GOOGLE KEY
 */

function custom_pagination_trailingslash($link) {
    // Check if it's the first page. Adjust the condition based on your URL structure
    if ($link === home_url('/blog/') || $link === home_url('/blog')) {
        return rtrim($link, '/');
    }
    return $link;
}
add_filter('paginate_links', 'custom_pagination_trailingslash');

function siteDefPaging( \WP_Query $wp_query=null, $echo=true, $params=[] ){
    if ( null === $wp_query ) {
        global $wp_query;
    }
    $add_args = [];
    $pages = paginate_links( array_merge( [
            'ia'           => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
            'format'       => 'page/%#%',
            'current'      => max( 1, get_query_var( 'paged' ) ),
            'total'        => $wp_query->max_num_pages,
            'type'         => 'array',
            'show_all'     => true,
            'end_size'     => 4,
            'mid_size'     => 1,
            'prev_next'    => true,
            'prev_text'    => __( '<svg width="24" height="22" viewBox="0 0 24 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.0814 1.92334L2.12472 10.9238L11.2862 20.13" stroke="#FEFEFE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.23949 10.8082L21.8753 10.9236" stroke="#FEFEFE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>' , 'mp'),
            'next_text'    => __( '<svg width="24" height="22" viewBox="0 0 24 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.9207 1.92065L21.8991 10.8991L12.7154 20.0829" stroke="#FEFEFE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21.784 10.7845L2.10039 10.8996" stroke="#FEFEFE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>' , 'mp'),
            'add_args'     => $add_args,
            'add_fragment' => ''
        ], $params )
    );

    if( is_array( $pages ) ) {
        $pagination = '<ul class="blog-pagination">';

        if(max( 1, get_query_var( 'paged' ) ) === 1){
           $pagination .= '<li class="blog_page"><a class="prev disabled"><svg width="24" height="22" viewBox="0 0 24 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.0814 1.92334L2.12472 10.9238L11.2862 20.13" stroke="#FEFEFE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.23949 10.8082L21.8753 10.9236" stroke="#FEFEFE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>';
        }

        foreach ( $pages as $page ) {
            $pagination .= '<li class="blog_page' . ( strpos( $page, 'current') !== false ? ' mp_active' : '') . '"> ' . str_replace('page-numbers', 'page-link', $page ) . '</li>';
        }

        if(get_query_var( 'paged' ) === intval($wp_query->max_num_pages)){
            $pagination .= '<li class="blog_page"><a class="next disabled"><svg width="24" height="22" viewBox="0 0 24 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.9207 1.92065L21.8991 10.8991L12.7154 20.0829" stroke="#FEFEFE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21.784 10.7845L2.10039 10.8996" stroke="#FEFEFE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></a></li>';
        }

        $pagination .= '</ul>';
        if ( $echo ) {
            echo $pagination;
        } else {
            return $pagination;
        }
    }

    return null;
}

// excerpt
function theme_excerpt_length( $length ) {
    return 16;
}
add_filter( 'excerpt_length', 'theme_excerpt_length' );

// add_filter('excerpt_more', '__return_false');

// add_filter('wp_nav_menu_objects', 'theme_custom_submenu');

// function theme_custom_submenu($items){
//     // loop
//     $last_top = 0;
//     foreach ( $items as $key => $obj ) {
//         // it is a top lv item?
//         if ( 0 == $obj->menu_item_parent ) {
//             // set the key of the parent
//             $last_top = $key;
//         } else {
//             if(!strpos($items[$last_top]->title, 'svg')){
//                 $items[$last_top]->title .= '<svg width="11" height="6" viewBox="0 0 11 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.625 1L5.625 5L9.625 1" stroke="#D0D5DD" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/></svg>';
//             }
//         }
//     }

//     foreach( $items as $item ) {
//         // print_r($item);
//         if($item->post_content){
//             // append field
//             $item->title .= '<span class="desc">' . $item->post_content. '</span>';
//         }
//     }

//     // return
//     return $items;
// }

add_filter('wp_nav_menu_objects', 'theme_custom_anchors');

function theme_custom_anchors($items){
    // loop
    foreach( $items as $item ) {;
        if(str_contains($item->title, 'Shop Merch')){
            $user = wp_get_current_user();
        
            // Generate a token or secure hash to validate login on Website 2
            $token = hash_hmac('sha256', $user->user_email, 'eE25jy3QqAUYRRBGV1BuPJk2niuyq7Rg');    
            $item->url = $item->url . '/wp-login.php?action=auto_login&user_email=' . urlencode($user->user_email) . '&token=' . $token;
            // $item->title = $item->title . '<span class="soon-text">Soon<span>';
            // $item->classes[] = 'soon';
        }     
    }
    // return
    return $items;
}

// function wp_get_attachment_image_no_srcset($attachment_id, $size = 'thumbnail', $icon = false, $attr = '') {
//     // add a filter to return null for srcset
//     add_filter( 'wp_calculate_image_srcset_meta', '__return_null' );
//     // get the srcset-less img html
//     $html = wp_get_attachment_image($attachment_id, $size, $icon, $attr);
//     // remove the above filter
//     remove_filter( 'wp_calculate_image_srcset_meta', '__return_null' );
//     return $html;
// }

// add_action( 'wpcf7_init', 'custom_add_form_tag_current_url' );
 
// function custom_add_form_tag_current_url() {
//   wpcf7_add_form_tag( 'current_url', 'custom_add_form_tag_current_url_handler' ); // "clock" is the type of the form-tag
// }
 
// function custom_add_form_tag_current_url_handler( $tag ) {
// 	global $wp;
//     $url = get_home_url();
//     return $url;
// }

// function theme_truncate($string, $length, $append = "...") {
//     if (strlen($string) <= $length) {
//         return $string;
//     }
    
//     return substr($string, 0, $length - strlen($append)) . $append;
// }

// function reading_time($postID) {
// 	$content = get_post_field( 'post_content', $postID );
// 	$word_count = str_word_count( strip_tags( $content ) );
// 	$readingtime = ceil($word_count / 200);
// 	$timer = ' minuntes';
// 	$totalreadingtime = $readingtime . $timer;

// 	return $totalreadingtime;
// }

// function load_template_part($template_name, $part_name=null, $args) {
//     ob_start();
//     get_template_part($template_name, $part_name, $args);
//     $var = ob_get_contents();
//     ob_end_clean();
//     return $var;
// }


// function mappitall_blog_cta_func() { 
//     $shortcodeContent =  '<section class="mp_b6">';
//     $shortcodeContent .= '<div class="container">';
//         $img = get_field('cta_background', 'options');
//         $shortcodeContent .= wp_get_attachment_image($img, 'full', [], ["class" => "mp_b6__bg"]);
        
//         $shortcodeContent .= load_template_part('template_part/flexible/flexible', 'title', [
//             "title" => get_field('cta_title', 'options'),
//             "tag" => get_field('cta_title_tag', 'options'),
//             "class" => "h2 mp_b6__title"
//         ]);
        
//         $shortcodeContent .= '<div class="mp_b6__text text">';
//         $shortcodeContent .= get_field('cta_text_content', 'options');
//         $shortcodeContent .= '</div>';
//             if(get_field('cta_button_link', 'options')){
//                 $shortcodeContent .= load_template_part('template_part/btn/btn', 'primary', [
//                     "text" => get_field('cta_button_text', 'options'),
//                     "link" => get_field('cta_button_link', 'options'),
//                 ]);
//             };
//     $shortcodeContent .= '</div>';
//     $shortcodeContent .='</section>';

//     return $shortcodeContent;
//  }

// add_shortcode('mappitall_blog_cta', 'mappitall_blog_cta_func');

// function custom_breadcrumbs() {
//     // Settings
//     $home_title = 'Home';
//     $blog_page_id = get_option('page_for_posts'); // Ensure you have set a blog page in your Reading settings
//     $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" viewBox="8 5 8 14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
//   <polyline points="9 18 15 12 9 6"></polyline>
// </svg>';

//     // Do not display on the homepage
//     if (is_front_page()) {
//         return;
//     }

//     // Start the breadcrumbs
//     echo '<ul class="breadcrumbs-list" aria-label="Breadcrumbs" class="breadcrumbs" itemscope itemtype="https://schema.org/BreadcrumbList">';

//     // Home page link
//     echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
//     echo '<a itemprop="item" href="' . home_url() . '"><span itemprop="name">' . $home_title . '</span>' . $icon . '</a>';
//     echo '<meta itemprop="position" content="1">';
//     echo '</li>';

//     // Blog page link
//     if (is_single() || is_category()) {
//         echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
//         echo '<a itemprop="item" href="' . get_permalink($blog_page_id) . '"><span itemprop="name">' . get_the_title($blog_page_id) . '</span>' . $icon . '</a>';
//         echo '<meta itemprop="position" content="2">';
//         echo '</li>';
//     }

//     // Single post link
//     if (is_single()) {
//         echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
//         echo '<span itemprop="name">' . get_the_title() . '</span>';
//         echo '<meta itemprop="position" content="3">';
//         echo '</li>';
//     }

//     // Close the breadcrumbs
//     echo '</ul>';
// }

// add_filter('rewrite_rules_array', 'no_author_base_rewrite_rules');
// function no_author_base_rewrite_rules($rewrite_rules) {
//     global $wp_rewrite;
//     // Constructs a new set of rewrite rules without the custom base
//     $author_rewrite = array();
//     foreach ($rewrite_rules as $rule => $template) {
//         if (strpos($rule, 'author/') !== false) {
//             // Remove the custom base 'blog' from the author rules
//             $new_rule = str_replace('blog/', '', $rule);
//             $author_rewrite[$new_rule] = $template;
//         }
//     }
//     // Merge with existing rules
//     return $author_rewrite + $rewrite_rules;
// }

if( ! function_exists('is_woocommerce_page') ){
    function is_woocommerce_page( $page = '', $endpoint = '' ){
        if( ! $page ){
            return ( is_cart() || is_checkout() || is_account_page() || is_wc_endpoint_url() );
        }

        switch ( $page ) {
            case 'cart':
                return is_cart();
                break;

            case 'checkout':
                return is_checkout();
                break;

            case 'account':
                return is_account_page();
                break;

            case 'endpoint':
                if( $endpoint ) {
                    return is_wc_endpoint_url( $endpoint );
                }

                return is_wc_endpoint_url();
                break;
        }

        return false;
    }
}

// Custom WC Hook to change a place for Checkout Submit Button

add_action( 'woocommerce_checkout_place_order_button', function() {
    $order_button_text = esc_html__( 'Confirm', 'woocommerce' );
    echo '<button type="submit" class="button alt anim-btn btn-sign" data-anim-size="163" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr( $order_button_text ) . '" data-value="' . esc_attr( $order_button_text ) . '">
        <span>' . esc_html( $order_button_text ) . '</span>
    </button>';
    wp_nonce_field( 'woocommerce-process_checkout', 'woocommerce-process-checkout-nonce' );
});

// My Account/Edit Profile Tab. Settings for saving fields

add_action( 'woocommerce_save_account_details', 'save_account_information_fields', 10, 1 );
function save_account_information_fields( $user_id ) {
    if ( ! isset( $_POST['save-account-details-nonce'] ) || ! wp_verify_nonce( $_POST['save-account-details-nonce'], 'save_account_details' ) ) {
        return;
    }
    if ( isset( $_POST['account_first_name'] ) ) {
        update_user_meta( $user_id, 'first_name', sanitize_text_field( $_POST['account_first_name'] ) );
    }
    if ( isset( $_POST['account_last_name'] ) ) {
        update_user_meta( $user_id, 'last_name', sanitize_text_field( $_POST['account_last_name'] ) );
    }
    if ( isset( $_POST['account_email'] ) ) {
        wp_update_user( [
            'ID' => $user_id,
            'user_email' => sanitize_email( $_POST['account_email'] ),
        ] );
    }
    if ( isset( $_POST['account_display_name'] ) ) {
        wp_update_user( [
            'ID' => $user_id,
            'display_name' => sanitize_text_field( $_POST['account_display_name'] ),
        ] );
    }
    if ( isset( $_POST['account_phone'] ) ) {
        update_user_meta( $user_id, 'billing_phone', sanitize_text_field( $_POST['account_phone'] ) );
    }
    if ( isset( $_POST['account_state'] ) ) {
        update_user_meta( $user_id, 'billing_state', sanitize_text_field( $_POST['account_state'] ) );
    }
    if ( isset( $_POST['account_city'] ) ) {
        update_user_meta( $user_id, 'billing_city', sanitize_text_field( $_POST['account_city'] ) );
    }
    if ( isset( $_POST['account_address'] ) ) {
        update_user_meta( $user_id, 'billing_address_1', sanitize_text_field( $_POST['account_address'] ) );
    }
    if ( isset( $_POST['account_postcode'] ) ) {
        update_user_meta( $user_id, 'billing_postcode', sanitize_text_field( $_POST['account_postcode'] ) );
    }
}

add_action( 'template_redirect', 'save_password_change_fields' );
function save_password_change_fields() {
    if ( isset( $_POST['action'] ) && $_POST['action'] === 'save_password_details' ) {
        if ( ! isset( $_POST['save-password-details-nonce'] ) || ! wp_verify_nonce( $_POST['save-password-details-nonce'], 'save_password_details' ) ) {
            wc_add_notice( __( 'Security check failed. Please try again.', 'woocommerce' ), 'error' );
            return;
        }

        $current_password = isset( $_POST['password_current'] ) ? sanitize_text_field( $_POST['password_current'] ) : '';
        $new_password     = isset( $_POST['password_1'] ) ? sanitize_text_field( $_POST['password_1'] ) : '';
        $confirm_password = isset( $_POST['password_2'] ) ? sanitize_text_field( $_POST['password_2'] ) : '';

        $errors = [];
        $values = [
            'password_current' => $current_password,
            'password_1'       => $new_password,
            'password_2'       => $confirm_password,
        ];

        // Проверяем поля
        if ( empty( $current_password ) ) {
            $errors['password_current']['class'] = 'error';
            $errors['password_current']['message'] = 'Empty Current Password';
        }
        if ( empty( $new_password ) ) {
            $errors['password_1']['class'] = 'error';
            $errors['password_1']['message']  = 'Empty New Password';
        }
        if ( empty( $confirm_password ) ) {
            $errors['password_2']['class'] = 'error';
            $errors['password_2']['message']  = 'Empty Confirm Password';
        }
        if ( $new_password !== $confirm_password ) {
            $errors['password_2']['class'] = 'error';
            $errors['password_2']['message']  = 'Passwords do not match';
        }
        $user = wp_get_current_user();
        if ( ! wp_check_password( $current_password, $user->user_pass, $user->ID ) ) {
            $errors['password_current']['class'] = 'error';
            $errors['password_current']['message'] = 'Incorrect current password';
        } else if ( $new_password == $current_password ) {
            $errors['password_1']['class'] = 'error';
            $errors['password_1']['message']  = 'New password cannot be the same as current password.';
        }

        if ( ! empty( $errors ) ) {
            WC()->session->set( 'password_errors', $errors );
            WC()->session->set( 'password_values', $values );
            wp_safe_redirect( wc_get_account_endpoint_url( 'edit-account' ) .'?tab=change-password' );
            exit;
        }

        // Устанавливаем новый пароль
        wp_update_user( [
            'ID'        => $user->ID,
            'user_pass' => $new_password,
        ] );

        wc_add_notice( __( 'Your password has been changed successfully.', 'woocommerce' ) );
        WC()->session->__unset( 'password_errors' );
        WC()->session->__unset( 'password_values' );
        wp_safe_redirect( wc_get_account_endpoint_url( 'edit-account' ) );
        exit;
    }
}


add_action( 'wp_footer', function () {
    if ( is_account_page() ) {
        // Получаем ошибки и значения из сессии
        $errors = WC()->session->get( 'password_errors', [] );
        $values = WC()->session->get( 'password_values', [] );

        if ( ! empty( $errors ) || ! empty( $values ) ) {
            ?>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    // Добавляем классы ошибок
                    document.querySelectorAll('form.change-password .woocommerce-form-row').forEach(row => {
                        const input = row.querySelector('input[type="password"]');
                        input.classList.remove('error')
                        input.closest('.woocommerce-form-row').classList.remove('has-error')
                        if (document.querySelector(".error-message")){
                            document.querySelector(".error-message").remove();
                        }
                    });
                    <?php if ( ! empty( $errors ) ) : ?>
                        <?php foreach ( $errors as $field => $class ) : ?>
                            (function() {
                                const field = document.querySelector('input[name="<?php echo esc_js( $field ); ?>"]');
                                if (field) {
                                    field.classList.add('<?php echo esc_js( $class['class'] ); ?>');
                                    field.closest('.woocommerce-form-row').classList.add('has-error')
                                    if (!document.querySelector(".<?php echo esc_js( $field ).'_error'; ?>")) {
                                        field.insertAdjacentHTML("afterend", "<p class='error-message <?php echo esc_js( $field ).'_error'; ?>'><?php echo esc_js( $class['message'] ); ?></p>");
                                    }
                                }
                            })();
                        <?php endforeach; ?>
                    <?php endif; ?>

                    // Устанавливаем значения
                    <?php if ( ! empty( $values ) ) : ?>
                        <?php foreach ( $values as $field => $value ) : ?>
                            (function() {
                                const field = document.querySelector('input[name="<?php echo esc_js( $field ); ?>"]');
                                if (field) {
                                    field.value = '<?php echo esc_js( $value ); ?>';
                                }
                            })();
                        <?php endforeach; ?>
                    <?php endif; ?>
                });
            </script>
            <?php
        }

        WC()->session->__unset( 'password_errors' );
        WC()->session->__unset( 'password_values' );
    }
});


// Change Redirect After Reset Password Mail either was sent or not sent

function custom_redirect_after_lost_password() {
    if ( isset( $_GET['reset-link-sent'] ) && $_GET['reset-link-sent'] === 'true' ) {
        if ( ! is_front_page() ) {
            wp_redirect( home_url( "?reset-link-sent=true" ) );
            exit;
        }
    }
}
add_action( 'template_redirect', 'custom_redirect_after_lost_password' );

// function custom_redirect_after_lost_password() {
//     if ( isset( $_GET['reset-link-sent'] ) && $_GET['reset-link-sent'] === 'true' ) {
//         if ( ! is_front_page() ) {
//             wp_redirect( home_url( "?reset-link-sent=true" ) );
//             exit;
//         }
//     }
// }
// add_action( 'template_redirect', 'custom_redirect_after_lost_password' );

// Check if the required GET parameters exist
// Get the current URL path (excluding domain and protocol)
// $current_url = $_SERVER['REQUEST_URI'];
// if (strpos($current_url, 'lost-password') !== false) {
//     // Capture the GET parameters
//     $key = $_GET['key'];
//     echo 'df';
//     $id = $_GET['id'];
    
//     // Redirect to the homepage with the captured parameters
//     header("Location: /?key=" . urlencode($key) . "&id=" . urlencode($id));
//     exit(); // Make sure to stop further script execution after the redirect
// }


function redirect_my_account() {
    if (is_account_page() && !is_user_logged_in() && !isset($_GET['login']) && !is_lost_password_page()) {
        wp_redirect(home_url('/?login=true'));
        exit;
    }
}
add_action('template_redirect', 'redirect_my_account');


add_filter('acf/load_value/name=gt', 'add_starting_repeater', 10, 3);
  function  add_starting_repeater($value, $post_id, $field) {
    // echo 'df';
    // goat_raffles_log_error(get_post_type($post_id));
    if(get_post_type($post_id) !== 'goat_raffles') {
        return $value;
    }
    if ($value !== NULL) {
      // $value will only be NULL on a new post
      return $value;
    }
    
    // add default layouts
    $value = array(
      array(
        'acf_fc_layout' => 'gt_b7',
        'field_66e9422cc8db5' => 1,
        'field_66e9421ac8db1' => 'Previous Winners'
      ),
    );
    return $value;
  }


/**************************************************
 * Replace WooCommerce's default logout link with a modal trigger
 */
add_action('wp_footer', 'goat_modal_logout_modal');
function goat_modal_logout_modal() {
    ?>
    <!-- Modal HTML -->
    <div id="goat-logout-modal">
        <div class="goat-logout-modal-content">
            <p><?php esc_html_e('Are you sure you want to log out?', 'woocommerce'); ?></p>
            <a href="<?php echo esc_url(wc_logout_url()); ?>" class="confirm-logout"><?php esc_html_e('Yes', 'woocommerce'); ?></a>
            <button class="close-modal"><?php esc_html_e('No', 'woocommerce'); ?></button>
        </div>
    </div>

    <style>
        #goat-logout-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }
        #goat-logout-modal .goat-logout-modal-content {
            padding: 20px;
            border-radius: 18px;
            border: 1px solid var(--Gradients-Linear, #3B393B);
            background: var(--Main-Black-01, #1E1E1E);
            text-align: center;
        }
        #goat-logout-modal .goat-logout-modal-content p {
            color: #fff;
            text-align: center;
            font-family: "Bebas Neue Pro", sans-serif;
            font-size: 24px;
            font-weight: 500;
            line-height: 28px;
            font-variant: all-small-caps;
            margin-bottom: 32px;
        }
        #goat-logout-modal .confirm-logout {
            display: inline-block;
            padding: 11.5px 25px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(90deg, #DEFF31 0%, #AFCA1F 100%);
            box-shadow: 4px 4px 15px 0px rgba(0, 0, 0, .1), 1px 1px 10px -1px #fff inset;
            font-size: 14px;
            color: #121012;
            line-height: 1;
            font-weight: 600;
            text-decoration: none;
            margin-right: 10px;
            min-width: 90px;
        }
        #goat-logout-modal .close-modal {
            padding: 11.5px 25px;
            border-radius: 12px;
            border: none;
            font-size: 14px;
            color: #121012;
            line-height: 1;
            font-weight: 600;
            background: #2d2d2d;
            color: #cbcbcb;
            cursor: pointer;
            min-width: 90px;
        }
        @media screen and (max-width:767px) {
            #goat-logout-modal .goat-logout-modal-content {
                max-width: 90%;
            }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var logoutLink = document.getElementById("modal-logout-link");
            var modal = document.getElementById("goat-logout-modal");
            var closeModal = document.querySelector(".close-modal");

            if (logoutLink && modal) {
                logoutLink.addEventListener("click", function(event) {
                    event.preventDefault();
                    modal.style.display = "flex";
                });

                closeModal.addEventListener("click", function() {
                    modal.style.display = "none";
                });
            }
        });
    </script>
    <?php
}


/**************************************************
 * Validate phone number on account creation
 */
add_action('wp_footer', 'custom_checkout_phone_validation');
function custom_checkout_phone_validation() { ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            function attachValidationEvents() {

                var createAccountBtn = document.querySelector("#checkout-create-account");
                var phoneInput = document.querySelector("#billing_phone");
                var checkoutOrderSection = document.querySelector(".checkout__order");
                var checkoutSignSection = document.querySelector(".checkout__sign");

                if (!createAccountBtn || !phoneInput || !checkoutOrderSection || !checkoutSignSection) {
                    console.warn("Modal elements not found yet.");
                    return;
                }

                if (createAccountBtn.dataset.bound === "true") return;
                createAccountBtn.dataset.bound = "true";

                var phoneError = document.createElement("p");
                phoneError.style.color = "red";
                phoneError.style.fontSize = "12px";
                phoneError.style.lineHeight = "1";
                phoneError.style.paddingTop = "5px";
                phoneError.style.paddingLeft = "15px";
                phoneError.style.display = "none";
                phoneError.classList.add("phone-error-message");
                phoneInput.parentNode.appendChild(phoneError);

                createAccountBtn.addEventListener("click", function (event) {
                    event.preventDefault();
                    var phoneNumber = phoneInput.value.trim();

                    // Disable button immediately to prevent accidental clicks
                    createAccountBtn.disabled = true;

                    // **DO NOT SHOW `.checkout__order` UNTIL VALIDATION PASSES**
                    checkoutOrderSection.style.display = "none";
                    checkoutSignSection.style.display = "flex";

                    if (!phoneNumber) {
                        phoneError.innerText = "Please enter your phone number.";
                        phoneError.style.display = "block";
                        createAccountBtn.disabled = false;
                        return;
                    }

                    if (!/^\+?[0-9]{7,15}$/.test(phoneNumber)) {
                        phoneError.innerText = "Please enter a valid phone number.";
                        phoneError.style.display = "block";
                        createAccountBtn.disabled = false;
                        return;
                    }

                    fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: 'action=validate_phone_number&phone=' + encodeURIComponent(phoneNumber)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success || data.data.exists) {
                            phoneError.innerText = data.data.message || "There is already an account using these details.";
                            phoneError.style.display = "block";
                            console.log("❌ Phone already registered. Blocking form progression.");
                            createAccountBtn.disabled = false; // Re-enable button
                            checkoutSignSection.style.display = "flex";
                            return;
                        } 

                        // Phone is unique, allow UI to change
                        phoneError.style.display = "none";
                        console.log("✅ Phone is unique. Proceeding to next step.");

                        // **🚀 SHOW `.checkout__order` ONLY IF VALIDATION PASSES**
                        checkoutSignSection.style.display = "none";
                        checkoutOrderSection.style.display = "block"; // ✅ Show next step
                        createAccountBtn.disabled = false; // Re-enable button for further use
                    })
                    .catch(error => {
                        console.error("Error validating phone:", error);
                        createAccountBtn.disabled = false; // Re-enable button in case of error
                    });
                });
            }

            document.body.addEventListener("click", function (event) {
                if (event.target.closest(".goat-products-modal.active")) {
                    setTimeout(attachValidationEvents, 500);
                }
            });
        });
    </script>
    <?php
}


add_action('wp_ajax_validate_phone_number', 'validate_phone_number_ajax');
add_action('wp_ajax_nopriv_validate_phone_number', 'validate_phone_number_ajax');

function validate_phone_number_ajax() {
    if (!isset($_POST['phone']) || empty($_POST['phone'])) {
        wp_send_json_error(['message' => 'Invalid request. Phone number is missing.']);
        return;
    }

    // Normalize phone number (Remove non-numeric characters except +)
    $phone = sanitize_text_field($_POST['phone']);
    $normalized_phone = preg_replace('/\D/', '', $phone); 
    if (strpos($phone, '+') === 0) {
        $normalized_phone = '+' . $normalized_phone;
    }

    error_log("Checking phone number: " . $normalized_phone);

    // Query WooCommerce Users
    $existing_users = get_users([
        'meta_query' => [
            'relation' => 'OR',
            [
                'key'   => 'billing_phone',
                'value' => $normalized_phone,
                'compare' => 'LIKE'
            ],
            [
                'key'   => 'billing_phone',
                'value' => $phone,
                'compare' => 'LIKE'
            ]
        ],
        'number' => 1,
    ]);

    error_log("Existing users found: " . count($existing_users));

    if (!empty($existing_users)) {
        wp_send_json_error(['message' => 'There is already an account using these details.', 'exists' => true]);
        return; // Stop execution
    } 

    wp_send_json_success(['exists' => false]);
}
function override_checkout_field(
        $fields ) {
    if (is_user_logged_in()){
        $user = wp_get_current_user();
        $first_name = $user->first_name;
        $last_name = $user->last_name;

        $fields['billing']['billing_first_name']['default'] = $first_name;
        $fields['billing']['billing_last_name']['default'] = $last_name;
    }
    return $fields;
}

add_filter( 'woocommerce_checkout_fields' , 'override_checkout_field' );
add_action('wp_footer', 'test_new');
function test_new() {
    if ($_GET['new_account'] == 'yes') {
        $Goat_Email_Sender = new Goat_Email_Sender();
        $Goat_Email_Sender->send_email('vip_created', 'haiyen09clc@gmail.com', [
            'first_name' => 'test',
            'subject' => "VIP Club, You're In",
        ]);

    }

}