<?php

/**
 * woo support
 */

function woocommerce_setup()
{
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'woocommerce_setup');

// function custom_woocommerce_gallery_modifications() {
//     wp_add_inline_script('wc-single-product', '
//         jQuery(document).ready(function ($) {
//             // Включення перетягування для Swiper галереї
//             if (typeof $.fn.wc_product_gallery !== "undefined") {
//                 $(".woocommerce-product-gallery").wc_product_gallery({
//                     flexslider: {
//                         touch: true,
//                         smoothHeight: true
//                     }
//                 });
//             }

//             // Заборона кліків на зображеннях
//             $(".woocommerce-product-gallery__image a").on("click", function (e) {
//                 e.preventDefault();
//             });
//         });
//     ');
// }
// add_action('wp_enqueue_scripts', 'custom_woocommerce_gallery_modifications', 20);


/**
 * Change Stok statuses names
 */
add_filter('woocommerce_product_stock_status_options', 'custom_stock_status_labels');
function custom_stock_status_labels($status_options)
{
    // rename
    $status_options['outofstock'] = __('Sold Out', 'thegoat');
    $status_options['onbackorder'] = __('Pre-order', 'thegoat');

    // add new
    $status_options['demo'] = __('Demo', 'thegoat');
    $status_options['with_suplier'] = __('Stock with Supplier', 'thegoat');
    $status_options['call_for_eta'] = __('Call for ETA', 'thegoat');

    return $status_options;
}

add_filter('woocommerce_get_availability', 'custom_stock_status_labels_frontend', 10, 2);
function custom_stock_status_labels_frontend($availability, $product) {
    $stock_status = $product->get_stock_status();

    switch ($stock_status) {
        case 'instock':
            $availability['availability'] = __('In Stock', 'thegoat');
            break;

        case 'outofstock':
            $availability['availability'] = __('Sold Out', 'thegoat');
            break;

        case 'onbackorder':
            $availability['availability'] = __('Pre-order', 'thegoat');
            break;

        case 'demo':
            $availability['availability'] = __('Demo', 'thegoat');
            break;

        case 'with_suplier':
            $availability['availability'] = __('Stock with Supplier', 'thegoat');
            break;

        case 'call_for_eta':
            $availability['availability'] = __('Call for ETA', 'thegoat');
            break;
    }

    return $availability;
}


/**
 * Block Demo stock to purchase
 */
add_filter('woocommerce_is_purchasable', 'disable_purchase_for_demo_products', 10, 2);
function disable_purchase_for_demo_products($is_purchasable, $product)
{
    if ($product->get_stock_status() === 'demo') {
        $is_purchasable = false;
    }
    return $is_purchasable;
}


/**
 * Single product gellery dots
 */
add_filter('woocommerce_single_product_carousel_options', 'customize_woocommerce_gallery_slider');
function customize_woocommerce_gallery_slider($options) {
    $options['controlNav'] = true;
    $options['directionNav'] = false;
    return $options;
}


/**
 * Get categories & subcategories
 */
function display_product_categories_with_subcategories()
{

    $args = array(
        'taxonomy'   => 'product_cat',
        'orderby'    => 'name',
        'order'      => 'ASC',
        'hide_empty' => false,
    );

    $categories = get_terms($args);

    if ($categories) {
        echo '<ul class="categories-menu">';

        foreach ($categories as $key => $category) {
            
            if( $key === 0 && !is_shop() ) {
                echo '<li class="categories-menu__item"><a href="' . wc_get_page_permalink('shop') . '">' . __('All products', 'thegoat') . '</a>';
            }

            $subcategories = get_terms(array(
                'taxonomy'   => 'product_cat',
                'parent'     => $category->term_id,
                'orderby'    => 'name',
                'order'      => 'ASC',
                'hide_empty' => false,
            ));

            $has_submenu_class = $subcategories ? true : false;

            if ($subcategories) {
                echo '<li class="categories-menu__item has-submenu"><a href="' . get_term_link($category) . '"><span>' . $category->name . '</span>';
                echo '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                        <g clip-path="url(#clip0_6195_3081)">
                            <path d="M9.5 3.5L5 8L0.5 3.5" stroke="#9C9C9C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_6195_3081">
                            <rect width="10" height="10" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg></a>';
            } else {
                echo '<li class="categories-menu__item"><a href="' . get_term_link($category) . '">' . $category->name . '</a>';
            }

            if ($subcategories) {
                echo '<ul class="categories-menu__submenu submenu">';

                foreach ($subcategories as $subcategory) {
                    echo '<li class="submenu-item"><a href="' . get_term_link($subcategory) . '">' . $subcategory->name . '</a></li>';
                }

                echo '</ul>';
            }

            echo '</li>';
        }

        echo '</ul>';
    }
}

add_filter('woocommerce_enqueue_styles', '__return_empty_array');

add_filter('woocommerce_before_quantity_input_field', 'custom_quantity_input_minus', 10);
add_filter('woocommerce_after_quantity_input_field', 'custom_quantity_input_plus', 10);

function custom_quantity_input_plus() {
    if (! is_product()) return;
    $product = wc_get_product(get_the_ID());

    if ($product->get_stock_quantity() === 1) {
        echo '<button type="button" disabled class="plus">
		<svg width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M14 8.00005L7.5 8.00005M7.5 8.00005L1 8.00005M7.5 8.00005L7.5 1.5M7.5 8.00005L7.5 14.5" stroke="url(#paint0_linear_5389_34762)" stroke-width="1.5" stroke-linecap="round"/>
		<defs>
		<linearGradient id="paint0_linear_5389_34762" x1="1.00001" y1="7.99908" x2="14" y2="7.99908" gradientUnits="userSpaceOnUse">
		<stop stop-color="#5C1DC5"/>
		<stop offset="1" stop-color="#9832DF"/>
		</linearGradient>
		</defs>
		</svg>
	</button>';
    echo '<input value="1" disabled>';
    } else {
        echo '<button type="button" class="plus">
		<svg width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M14 8.00005L7.5 8.00005M7.5 8.00005L1 8.00005M7.5 8.00005L7.5 1.5M7.5 8.00005L7.5 14.5" stroke="url(#paint0_linear_5389_34762)" stroke-width="1.5" stroke-linecap="round"/>
		<defs>
		<linearGradient id="paint0_linear_5389_34762" x1="1.00001" y1="7.99908" x2="14" y2="7.99908" gradientUnits="userSpaceOnUse">
		<stop stop-color="#5C1DC5"/>
		<stop offset="1" stop-color="#9832DF"/>
		</linearGradient>
		</defs>
		</svg>
	</button>';
    }
}

function custom_quantity_input_minus() {
    if (! is_product()) return;
    $product = wc_get_product(get_the_ID());

    if ($product->get_stock_quantity() === 1) {
        echo '<button type="button" disabled class="minus">
		<svg width="15" height="2" viewBox="0 0 15 2" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M14 1H7.5L1 1" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
		</svg>
	</button>';
    } else {
        echo '<button type="button" class="minus">
		<svg width="15" height="2" viewBox="0 0 15 2" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M14 1H7.5L1 1" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
		</svg>
	</button>';
    }
}

add_filter('woocommerce_product_tabs', 'misha_rename_description_tab');

function misha_rename_description_tab($tabs)
{
    $tabs['description']['title'] = 'Features';
    $tabs['additional_information']['title'] = 'Specs';

    return $tabs;
}


/**
 * Cart quantity changing
 */
add_action('wp_ajax_update_cart_item_quantity', 'update_cart_item_quantity');
add_action('wp_ajax_nopriv_update_cart_item_quantity', 'update_cart_item_quantity');

function update_cart_item_quantity() {
    error_log('Cart Ajax: ' . print_r($_POST, true));

    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'cart_nonce')) {
        die('Permission denied');
    }

    if ( isset($_POST['cart_item_key']) && isset($_POST['quantity']) ) {
        $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
        $quantity = intval($_POST['quantity']);

        WC()->cart->set_quantity($cart_item_key, $quantity, true);
        error_log('Updated Cart Quantity: ' . WC()->cart->get_cart_item($cart_item_key)['quantity']);

        WC()->cart->calculate_totals();
        WC()->cart->maybe_set_cart_cookies();

        $cart_total = WC()->cart->get_total('raw');

        wp_send_json_success(array(
            'new_cart_total' => $cart_total,
        ));
    }
    wp_send_json_error();
}


/**
 * Remove labels from checkout form
 */
add_filter('woocommerce_checkout_fields', 'customize_checkout_fields_placeholders');

function customize_checkout_fields_placeholders($fields) {
    foreach ($fields as $section => $field_group) {
        foreach ($field_group as $field_key => $field) {
            if (isset($field['label'])) {
                $fields[$section][$field_key]['placeholder'] = $field['label'];
                unset($fields[$section][$field_key]['label']);
            }
        }
    }
    $fields['billing']['billing_phone']['custom_attributes'] = [
        'minlength' => '10', // Minimum 10 characters
        'maxlength' => '12'  // Maximum 15 characters
    ];
    return $fields;
}


/**
 * Hide Downloads from user account
 */
add_filter('woocommerce_account_menu_items', 'remove_downloads_from_account_menu');

function remove_downloads_from_account_menu($menu_items) {
    unset($menu_items['downloads']);
    return $menu_items;
}


/**
 * Move Stripe payment iframe
 */
function remove_payment_from_order_review() {
    remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
}
add_action( 'woocommerce_checkout_order_review', 'remove_payment_from_order_review', 1 );


function add_stripe_payment_form_after_shipping_details() {
    echo '<div class="stripe-payment-form">';
    do_action( 'woocommerce_credit_card_form_start', 'stripe' );
    woocommerce_checkout_payment();
    do_action( 'woocommerce_credit_card_form_end', 'stripe' );
    echo '</div>';
}
add_action( 'woocommerce_after_shipping_details', 'add_stripe_payment_form_after_shipping_details' );


function remove_place_order_button_under_stripe() {
    if ( is_checkout() ) {
        remove_action( 'woocommerce_review_order_before_submit', 'woocommerce_checkout_payment', 20 );
    }
}
add_action( 'woocommerce_before_checkout_form', 'remove_place_order_button_under_stripe', 10 );


function move_place_order_button_to_right() {
    echo '<div class="form-row place-order">';
    echo '<button type="submit" class=" button alt" name="woocommerce_checkout_place_order" id="place_order" value="Place order">' . esc_html__( 'Place order', 'woocommerce' ) . '</button>';
    echo '</div>';
}
add_action( 'woocommerce_review_order_after_order_total', 'move_place_order_button_to_right', 20 );


/**
 * Stripe iframe customization
 */
add_filter( 'wc_stripe_payment_icons', '__return_empty_array' );

/**
 * Ajax cart count to header
 */
add_action('wp_ajax_get_cart_count', 'update_cart_count');
add_action('wp_ajax_nopriv_get_cart_count', 'update_cart_count');

function update_cart_count() {
    $cart_count = WC()->cart->get_cart_contents_count();
    wp_send_json_success(['cart_count' => $cart_count]);
}


/**
 * Sale percentage
 */
add_filter( 'woocommerce_sale_flash', 'custom_woocommerce_sale_flash', 10, 3 );

function custom_woocommerce_sale_flash( $html, $post, $product ) {
    if ( $product->is_on_sale() ) {
        $regular_price = $product->get_regular_price();
        $sale_price = $product->get_sale_price();

        if ( $regular_price && $sale_price ) {
            $discount_percentage = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );

            $html = '<span class="onsale">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" viewBox="0 0 16 15" fill="none">
                <g clip-path="url(#clip0_5913_40736)">
                    <path d="M4.49348 6.52196L5.90847 4.11673C6.82312 2.562 7.28045 1.78463 7.79388 1.88478C8.30732 1.98494 8.40031 2.86965 8.58628 4.63907L8.60382 4.80591C8.67089 5.4441 8.70443 5.7632 8.92939 5.94192L8.94127 5.95116C9.17018 6.12519 9.50229 6.09028 10.1665 6.02047C11.3618 5.89484 11.9595 5.83202 12.1996 6.17331C12.2035 6.17896 12.2074 6.18467 12.2112 6.19043C12.4406 6.53852 12.1438 7.04308 11.5501 8.05219L10.1351 10.4574C9.22041 12.0121 8.76308 12.7895 8.24964 12.6893C7.7362 12.5892 7.64323 11.7045 7.45728 9.93502L7.43975 9.76826C7.37269 9.13005 7.33915 8.81095 7.1142 8.63222L7.10232 8.62299C6.8734 8.44896 6.54129 8.48386 5.87705 8.55368C4.68175 8.67931 4.08409 8.74212 3.84401 8.40084C3.84003 8.39519 3.83615 8.38948 3.83235 8.38372C3.60298 8.03563 3.89981 7.53108 4.49348 6.52196Z" stroke="white" stroke-width="1.5"/>
                </g>
                <defs>
                    <clipPath id="clip0_5913_40736">
                    <rect width="13" height="13" fill="white" transform="translate(0.878418 1.50195) rotate(-6)"/>
                    </clipPath>
                </defs>
            </svg><span>-' . $discount_percentage . '</span></span>';
        }
    }

    return $html;
}
/**
 * Refresh shipping information when updates info in Checkout
 */
add_filter('woocommerce_update_order_review_fragments', 'update_shipping_details_fragment');
function update_shipping_details_fragment($fragments) {
    ob_start();

    ?>
    <div class="shipping-details">
        <?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) :
            echo '<h3>' . __('Shipping options', 'woocommerce') . '</h3>';
            do_action( 'woocommerce_review_order_before_shipping' );
            wc_cart_totals_shipping_html();
            do_action( 'woocommerce_review_order_after_shipping' );
        endif; ?>
    </div>
    <?php

    $fragments['.shipping-details'] = ob_get_clean();
    return $fragments;
}
