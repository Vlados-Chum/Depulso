<?php
/**
 * Login Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-login.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

do_action( 'woocommerce_before_customer_login_form' ); ?>

<?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>

<div class="u-columns col2-set" id="customer_login">

	<div class="u-column1 col-1">

<?php endif; ?>
		<form class="woocommerce-form woocommerce-form-login login" method="post">

			<?php do_action( 'woocommerce_login_form_start' ); ?>
			<div class="goat-login-modal__main-fields">
				<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
					<input placeholder="Email Address" type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" autocomplete="email" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" /><?php // @codingStandardsIgnoreLine ?>
				</p>
				<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide password">
					<input placeholder="Your password" class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" autocomplete="current-password" />
					<svg class="show-pass" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
						<path d="M2.1474 12.8837C1.38247 11.9175 1 11.4345 1 10C1 8.56555 1.38247 8.08246 2.1474 7.11629C3.67477 5.18711 6.2363 3 10 3C13.7637 3 16.3252 5.18711 17.8526 7.11629C18.6175 8.08246 19 8.56555 19 10C19 11.4345 18.6175 11.9175 17.8526 12.8837C16.3252 14.8129 13.7637 17 10 17C6.2363 17 3.67477 14.8129 2.1474 12.8837Z" stroke="#9C9C9C" stroke-width="1.5"/>
						<path d="M13 10C13 11.6569 11.6569 13 10 13C8.34315 13 7 11.6569 7 10C7 8.34315 8.34315 7 10 7C11.6569 7 13 8.34315 13 10Z" stroke="#9C9C9C" stroke-width="1.5"/>
					</svg>
					<svg class="hide-pass active" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
						<path d="M1.69463 5.71718C1.53844 5.33355 1.10082 5.14917 0.717185 5.30537C0.333549 5.46156 0.149172 5.89918 0.305367 6.28282L1.69463 5.71718ZM13.2285 11.9956L12.9414 11.3027L13.2285 11.9956ZM7.40949 12.39C7.62728 12.0376 7.51821 11.5754 7.16588 11.3577C6.81354 11.1399 6.35137 11.2489 6.13357 11.6013L7.40949 12.39ZM4.86204 13.6583C4.64425 14.0106 4.75332 14.4728 5.10565 14.6906C5.45799 14.9084 5.92017 14.7993 6.13796 14.447L4.86204 13.6583ZM19.6946 6.28281C19.8508 5.89918 19.6665 5.46156 19.2828 5.30537C18.8992 5.14917 18.4616 5.33355 18.3054 5.71719L19.6946 6.28281ZM16.3 9.91153L15.7729 9.37801V9.37801L16.3 9.91153ZM17.1063 11.8491C17.3915 12.1495 17.8663 12.1616 18.1666 11.8763C18.4669 11.591 18.479 11.1163 18.1937 10.816L17.1063 11.8491ZM9.25 15C9.25 15.4142 9.58579 15.75 10 15.75C10.4142 15.75 10.75 15.4142 10.75 15H9.25ZM13.862 14.447C14.0798 14.7993 14.542 14.9084 14.8943 14.6906C15.2467 14.4728 15.3557 14.0106 15.138 13.6583L13.862 14.447ZM4.24375 10.4281C4.52904 10.1278 4.51687 9.65307 4.21656 9.36778C3.91626 9.08249 3.44154 9.09466 3.15625 9.39497L4.24375 10.4281ZM1.80625 10.816C1.52096 11.1163 1.53313 11.591 1.83344 11.8763C2.13374 12.1616 2.60846 12.1494 2.89375 11.8491L1.80625 10.816ZM10 11.8816C7.14119 11.8816 5.07952 10.3835 3.69994 8.81964C3.01145 8.03917 2.50609 7.25577 2.17316 6.66701C2.00714 6.37342 1.88519 6.13035 1.80578 5.96316C1.7661 5.87962 1.73712 5.81521 1.71865 5.77311C1.70941 5.75206 1.70281 5.73661 1.69881 5.72715C1.69682 5.72242 1.69547 5.7192 1.69478 5.71752C1.69443 5.71668 1.69424 5.71623 1.69422 5.71617C1.69421 5.71614 1.69424 5.71621 1.6943 5.71638C1.69434 5.71646 1.69442 5.71667 1.69444 5.71671C1.69453 5.71693 1.69463 5.71718 1 6C0.305367 6.28282 0.30549 6.28312 0.305623 6.28344C0.305681 6.28359 0.305826 6.28394 0.305943 6.28423C0.306177 6.2848 0.306453 6.28547 0.306771 6.28625C0.307407 6.2878 0.308212 6.28975 0.309186 6.2921C0.311134 6.29679 0.313757 6.30308 0.317061 6.3109C0.323667 6.32653 0.332994 6.34832 0.345073 6.37584C0.369226 6.43089 0.404409 6.50895 0.450862 6.60674C0.543712 6.80222 0.681923 7.07724 0.867463 7.40536C1.23766 8.06002 1.80105 8.93452 2.57506 9.81194C4.12048 11.5638 6.55881 13.3816 10 13.3816V11.8816ZM12.9414 11.3027C12.0791 11.66 11.1023 11.8816 10 11.8816V13.3816C11.3096 13.3816 12.481 13.1171 13.5155 12.6885L12.9414 11.3027ZM6.13357 11.6013L4.86204 13.6583L6.13796 14.447L7.40949 12.39L6.13357 11.6013ZM19 6C18.3054 5.71719 18.3054 5.71704 18.3055 5.7169C18.3055 5.71686 18.3056 5.71673 18.3056 5.71666C18.3056 5.71652 18.3057 5.7164 18.3057 5.71632C18.3058 5.71616 18.3058 5.71612 18.3058 5.71621C18.3057 5.71638 18.3054 5.71704 18.3049 5.71819C18.304 5.72049 18.3022 5.72472 18.2996 5.73083C18.2944 5.74303 18.286 5.7627 18.2742 5.78927C18.2507 5.84242 18.2139 5.92307 18.1637 6.02675C18.0632 6.23427 17.9091 6.53297 17.6994 6.88727C17.2785 7.5983 16.6411 8.5202 15.7729 9.37801L16.8271 10.445C17.8116 9.47233 18.5243 8.43846 18.9902 7.65136C19.2239 7.2566 19.3974 6.92064 19.5136 6.68077C19.5718 6.56075 19.6157 6.46452 19.6457 6.39672C19.6607 6.36281 19.6723 6.33598 19.6804 6.31681C19.6845 6.30722 19.6877 6.29955 19.6901 6.29386C19.6913 6.29102 19.6922 6.28867 19.693 6.28682C19.6934 6.2859 19.6937 6.28511 19.694 6.28444C19.6941 6.2841 19.6942 6.2838 19.6943 6.28353C19.6944 6.2834 19.6945 6.28322 19.6945 6.28315C19.6946 6.28298 19.6946 6.28281 19 6ZM15.7729 9.37801C15.0036 10.1381 14.0632 10.838 12.9414 11.3027L13.5155 12.6885C14.8553 12.1334 15.9533 11.3084 16.8271 10.445L15.7729 9.37801ZM15.7563 10.4281L17.1063 11.8491L18.1937 10.816L16.8437 9.39497L15.7563 10.4281ZM9.25 12.6316V15H10.75V12.6316H9.25ZM12.5905 12.39L13.862 14.447L15.138 13.6583L13.8664 11.6013L12.5905 12.39ZM3.15625 9.39497L1.80625 10.816L2.89375 11.8491L4.24375 10.4281L3.15625 9.39497Z" fill="#9C9C9C"/>
					</svg>
				</p>
			</div>

			<?php do_action( 'woocommerce_login_form' ); ?>

			<p class="form-row">
				<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
				<button type="submit" data-anim-size="163" class="anim-btn btn-sign woocommerce-button button woocommerce-form-login__submit<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>">
					<span class="span-text">
						<?php esc_html_e( 'Log in', 'woocommerce' ); ?>
						<svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none">
							<path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M2.33301 11C2.33301 6.67877 2.33301 4.51817 3.67544 3.17574C5.01786 1.83331 7.17847 1.83331 11.4997 1.83331C15.8209 1.83331 17.9815 1.83331 19.3239 3.17574C20.6663 4.51817 20.6663 6.67877 20.6663 11C20.6663 15.3212 20.6663 17.4818 19.3239 18.8242C17.9815 20.1666 15.8209 20.1666 11.4997 20.1666C7.17847 20.1666 5.01786 20.1666 3.67544 18.8242C2.33301 17.4818 2.33301 15.3212 2.33301 11Z" stroke="#121012" stroke-width="1.5"/>
						</svg>
					</span>
				</button>
			</p>
			<div class="goat-login-modal__main-btns">
				<p class="woocommerce-LostPassword lost_password">
					<button><?php esc_html_e( 'Forgot password?', 'woocommerce' ); ?></button>
				</p>
				<p class="join">
					<?php echo esc_html_e('Not registered yet?');?>
					<a href="/sign-up/">Join now</a>
				</p>
			</div>
			<?php if(get_field('login_modal_bottom_info','option')) : ?>
				<p class="goat-login-modal__main-info"><?php echo get_field('login_modal_bottom_info','option'); ?></p>
			<?php endif; ?>
			<?php do_action( 'woocommerce_login_form_end' ); ?>

		</form>

<?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>
	</div>
</div>
<?php endif; ?>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
