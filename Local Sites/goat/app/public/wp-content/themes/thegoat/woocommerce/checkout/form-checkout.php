<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}

$product_type = '';
foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
	$product = wc_get_product($cart_item['data']->get_id()); 
	$product_type = $product->get_type();
}
$first_name = '';
$last_name = '';
if (is_user_logged_in()) {
    $user = wp_get_current_user();
    $first_name = $user->first_name;
    $last_name = $user->last_name;
}
?>
<button class="goat-products-modal__close">
	<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
	<g clip-path="url(#clip0_2887_20139)">
	<path d="M1 16C1 8.92893 1 5.3934 3.1967 3.1967C5.3934 1 8.92893 1 16 1C23.0711 1 26.6066 1 28.8033 3.1967C31 5.3934 31 8.92893 31 16C31 23.0711 31 26.6066 28.8033 28.8033C26.6066 31 23.0711 31 16 31C8.92893 31 5.3934 31 3.1967 28.8033C1 26.6066 1 23.0711 1 16Z" stroke="url(#paint0_linear_2887_20139)" stroke-width="1.2"/>
	<path d="M11 21L16 16L21 11M21 21L11 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
	</g>
	<defs>
	<linearGradient id="paint0_linear_2887_20139" x1="1" y1="1" x2="16.1617" y2="37.2126" gradientUnits="userSpaceOnUse">
	<stop stop-color="#3B393B"/>
	<stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
	</linearGradient>
	<clipPath id="clip0_2887_20139">
	<rect width="32" height="32" fill="white"/>
	</clipPath>
	</defs>
	</svg>
</button>
<form name="checkout" method="post" class="checkout woocommerce-checkout <?php echo ($product_type === 'simple' ? 'once' : '')?>" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

	<div class="checkout__sign <?php echo ($product_type === 'simple' ? 'once' : '')?>" <?php echo is_user_logged_in() ? 'style="display:none"' : ''?> >
		<?php if($product_type !== 'simple') : ?>
			<img src="<?php echo goat_assets_path ?>/img/checkout.jpg" alt="checout decoration image" class="checkout__sign-img" />
		<?php else : ?>
			<h3 class="checkout__title_once"><?php _e('Billing Details') ?></h3>
		<?php endif ?>
		<div class="checkout__sign-content">
		<?php if($product_type !== 'simple') : ?>
		<div class="checkout__sign-sso">
			<h3 class="checkout__sign-title"><?php _e('Create account')?></h3>
			<div class="checkout__sign-list">
				<a href="<?php echo get_home_url() ?>/wp-login.php?loginSocial=facebook" data-plugin="nsl" data-action="connect" data-redirect="current" data-provider="facebook" data-popupwidth="600" data-popupheight="679">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<g clip-path="url(#clip0_4611_9929)">
					<path d="M24 12C24 5.37264 18.6274 0 12 0C5.37264 0 0 5.37264 0 12C0 17.6275 3.87456 22.3498 9.10128 23.6467V15.6672H6.62688V12H9.10128V10.4198C9.10128 6.33552 10.9498 4.4424 14.9597 4.4424C15.72 4.4424 17.0318 4.59168 17.5685 4.74048V8.06448C17.2853 8.03472 16.7933 8.01984 16.1822 8.01984C14.2147 8.01984 13.4544 8.76528 13.4544 10.703V12H17.3741L16.7006 15.6672H13.4544V23.9122C19.3963 23.1946 24.0005 18.1354 24.0005 12H24Z" fill="#0866FF"/>
					<path d="M16.7002 15.6672L17.3737 12H13.454V10.703C13.454 8.76526 14.2143 8.01982 16.1818 8.01982C16.7929 8.01982 17.2849 8.0347 17.5681 8.06446V4.74046C17.0314 4.59118 15.7196 4.44238 14.9593 4.44238C10.9493 4.44238 9.10087 6.3355 9.10087 10.4198V12H6.62646V15.6672H9.10087V23.6467C10.0292 23.8771 11.0002 24 11.9996 24C12.4916 24 12.9769 23.9697 13.4535 23.9121V15.6672H16.6997H16.7002Z" fill="white"/>
					</g>
					<defs>
					<clipPath id="clip0_4611_9929">
					<rect width="24" height="24" fill="white"/>
					</clipPath>
					</defs>
					</svg>
					<span>
						<?php _e('Facebook') ?>
					</span>
				</a>
				<a href="<?php echo get_home_url() ?>/wp-login.php?loginSocial=google" rel="nofollow" aria-label="Continue with <b>Google</b>" data-plugin="nsl" data-action="connect" data-provider="google" data-popupwidth="600" data-popupheight="600">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="#4285F4" d="M20.64 12.2045c0-.6381-.0573-1.2518-.1636-1.8409H12v3.4814h4.8436c-.2086 1.125-.8427 2.0782-1.7959 2.7164v2.2581h2.9087c1.7018-1.5668 2.6836-3.874 2.6836-6.615z"></path><path fill="#34A853" d="M12 21c2.43 0 4.4673-.806 5.9564-2.1805l-2.9087-2.2581c-.8059.54-1.8368.859-3.0477.859-2.344 0-4.3282-1.5831-5.036-3.7104H3.9574v2.3318C5.4382 18.9832 8.4818 21 12 21z"></path><path fill="#FBBC05" d="M6.964 13.71c-.18-.54-.2822-1.1168-.2822-1.71s.1023-1.17.2823-1.71V7.9582H3.9573A8.9965 8.9965 0 0 0 3 12c0 1.4523.3477 2.8268.9573 4.0418L6.964 13.71z"></path><path fill="#EA4335" d="M12 6.5795c1.3214 0 2.5077.4541 3.4405 1.346l2.5813-2.5814C16.4632 3.8918 14.426 3 12 3 8.4818 3 5.4382 5.0168 3.9573 7.9582L6.964 10.29C7.6718 8.1627 9.6559 6.5795 12 6.5795z"></path></svg>
					<span><?php _e('Google') ?></span>
				</a>
			</div>
		</div>

		<p class="checkout__sign-or">
			<?php _e('or') ?>
		</p>
		<?php endif ?>
		
			<?php if ( $checkout->get_checkout_fields() ) : ?>
		
				<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
		
				<div class="checkout__fields" id="customer_details">
					<?php do_action( 'woocommerce_checkout_billing' ); ?>
					<?php do_action( 'woocommerce_checkout_shipping' ); ?>
				</div>
		
				<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
		
			<?php endif; ?>
			<?php if($product_type !== 'simple') : ?>
				<button type="button" data-anim-size="163" disabled id="checkout-create-account" class="checkout__btn btn-sign anim-btn">
					<span class="text-span">
						<?php _e('Create an account') ?>
					</span>
					<span class="icon">
						<svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M2.33325 11C2.33325 6.67877 2.33325 4.51817 3.67568 3.17574C5.01811 1.83331 7.17871 1.83331 11.4999 1.83331C15.8211 1.83331 17.9817 1.83331 19.3242 3.17574C20.6666 4.51817 20.6666 6.67877 20.6666 11C20.6666 15.3212 20.6666 17.4818 19.3242 18.8242C17.9817 20.1666 15.8211 20.1666 11.4999 20.1666C7.17871 20.1666 5.01811 20.1666 3.67568 18.8242C2.33325 17.4818 2.33325 15.3212 2.33325 11Z" stroke="#121012" stroke-width="1.5"/>
						</svg>
					</span>
				</button>
			<?php endif; ?>
		</div>

	</div>
	
	<div <?php echo !is_user_logged_in() ? 'style="display:none"' : ''?> class="checkout__order">
		<?php if($product_type !== 'simple') : ?>
			<h3 id="order_review_heading"><?php esc_html_e( 'Billing Details', 'woocommerce' ); ?></h3>
			<div class="checkout__order-names">
				<div class="checkout__order-name">
					<p>First name</p>
					<p class="fn"><?php echo $first_name;?></p>
				</div>
				<div class="checkout__order-divider">

				</div>
				<div class="checkout__order-name">
					<p>Last name</p>
					<p class="ln"><?php echo $last_name;?></p>
				</div>
			</div>
		<?php endif ?>
		<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
		
		
		<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
	
		<div id="order_review" class="woocommerce-checkout-review-order">
			<?php do_action( 'woocommerce_checkout_order_review' ); ?>
			<?php do_action( 'woocommerce_checkout_place_order_button' ); ?>
            <div class="secure-text">
                <p>Secure payments by <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="48px" height="20px" viewBox="0 0 47 20" version="1.1">
                        <g id="surface1">
                            <path style=" stroke:none;fill-rule:nonzero;fill:rgb(40.392157%,44.705883%,89.803922%);fill-opacity:1;" d="M 3.304688 7.800781 C 3.304688 7.285156 3.722656 7.085938 4.414062 7.085938 C 5.40625 7.085938 6.660156 7.390625 7.652344 7.933594 L 7.652344 4.8125 C 6.566406 4.375 5.496094 4.199219 4.414062 4.199219 C 1.761719 4.199219 0 5.609375 0 7.960938 C 0 11.628906 4.960938 11.046875 4.960938 12.628906 C 4.960938 13.238281 4.4375 13.4375 3.707031 13.4375 C 2.625 13.4375 1.242188 12.984375 0.144531 12.375 L 0.144531 15.539062 C 1.359375 16.070312 2.585938 16.296875 3.707031 16.296875 C 6.421875 16.296875 8.289062 14.925781 8.289062 12.546875 C 8.277344 8.585938 3.304688 9.289062 3.304688 7.800781 Z M 12.128906 1.542969 L 8.941406 2.234375 L 8.929688 12.878906 C 8.929688 14.847656 10.378906 16.296875 12.3125 16.296875 C 13.382812 16.296875 14.164062 16.097656 14.597656 15.855469 L 14.597656 13.160156 C 14.179688 13.332031 12.117188 13.941406 12.117188 11.976562 L 12.117188 7.257812 L 14.597656 7.257812 L 14.597656 4.425781 L 12.117188 4.425781 Z M 18.65625 5.410156 L 18.449219 4.425781 L 15.628906 4.425781 L 15.628906 16.054688 L 18.890625 16.054688 L 18.890625 8.175781 C 19.660156 7.152344 20.96875 7.335938 21.371094 7.484375 L 21.371094 4.425781 C 20.953125 4.265625 19.425781 3.976562 18.65625 5.410156 Z M 22.167969 4.425781 L 25.445312 4.425781 L 25.445312 16.054688 L 22.167969 16.054688 Z M 22.167969 3.417969 L 25.445312 2.699219 L 25.445312 0 L 22.167969 0.707031 Z M 32.261719 4.199219 C 30.980469 4.199219 30.160156 4.8125 29.703125 5.238281 L 29.53125 4.414062 L 26.660156 4.414062 L 26.660156 19.910156 L 29.921875 19.207031 L 29.9375 15.445312 C 30.40625 15.789062 31.097656 16.28125 32.246094 16.28125 C 34.585938 16.28125 36.710938 14.367188 36.710938 10.15625 C 36.699219 6.300781 34.546875 4.199219 32.261719 4.199219 Z M 31.476562 13.359375 C 30.707031 13.359375 30.25 13.078125 29.9375 12.734375 L 29.921875 7.800781 C 30.261719 7.417969 30.734375 7.152344 31.476562 7.152344 C 32.664062 7.152344 33.488281 8.507812 33.488281 10.246094 C 33.488281 12.027344 32.679688 13.359375 31.476562 13.359375 Z M 47 10.289062 C 47 6.886719 45.382812 4.199219 42.285156 4.199219 C 39.179688 4.199219 37.300781 6.886719 37.300781 10.261719 C 37.300781 14.261719 39.519531 16.28125 42.703125 16.28125 C 44.257812 16.28125 45.433594 15.921875 46.320312 15.417969 L 46.320312 12.761719 C 45.433594 13.210938 44.414062 13.492188 43.121094 13.492188 C 41.855469 13.492188 40.734375 13.039062 40.589844 11.472656 L 46.972656 11.472656 C 46.972656 11.296875 47 10.605469 47 10.289062 Z M 40.550781 9.023438 C 40.550781 7.523438 41.453125 6.898438 42.273438 6.898438 C 43.070312 6.898438 43.917969 7.523438 43.917969 9.023438 Z M 40.550781 9.023438 "/>
                        </g>
                    </svg></p>
            </div>
		</div>
	
		<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
	</div>
</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
