<?php
/**
 * Lost password form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-lost-password.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.0.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_lost_password_form' );
?>

<form method="post" class="woocommerce-ResetPassword lost_reset_password">
	<h3 class="goat-login-modal__reset-title"><?php _e('Reset Password') ?></h3>
	<p class="goat-login-modal__reset-description"><?php echo apply_filters( 'woocommerce_lost_password_message', esc_html__( 'Lost your password? Please enter your email address. You will receive a link to create a new password via email.', 'woocommerce' ) ); ?></p><?php // @codingStandardsIgnoreLine ?>

	<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first">
		<label style="display:none;" for="user_login"><?php esc_html_e( 'Username or email', 'woocommerce' ); ?>&nbsp;<span class="required">*</span></label>
		<input placeholder="youremail@domain.com" class="woocommerce-Input woocommerce-Input--text input-text" type="text" name="user_login" id="user_login" autocomplete="email" aria-required="true" />
	</p>

	<div class="clear"></div>

	<?php do_action( 'woocommerce_lostpassword_form' ); ?>

	<p class="woocommerce-form-row form-row button">
		<input type="hidden" name="wc_reset_password" value="true" />
		<button type="submit" data-anim-size="163" class="btn-sign anim-btn woocommerce-Button button<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" value="<?php esc_attr_e( 'Reset password', 'woocommerce' ); ?>">
			<span class="text-span">
				<?php esc_html_e( 'Send link', 'woocommerce' ); ?>
				<svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none">
					<path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M2.33301 10.9999C2.33301 6.67871 2.33301 4.51811 3.67544 3.17568C5.01786 1.83325 7.17847 1.83325 11.4997 1.83325C15.8209 1.83325 17.9815 1.83325 19.3239 3.17568C20.6663 4.51811 20.6663 6.67871 20.6663 10.9999C20.6663 15.3211 20.6663 17.4817 19.3239 18.8242C17.9815 20.1666 15.8209 20.1666 11.4997 20.1666C7.17847 20.1666 5.01786 20.1666 3.67544 18.8242C2.33301 17.4817 2.33301 15.3211 2.33301 10.9999Z" stroke="#121012" stroke-width="1.5"/>
				</svg>
			</span>
		</button>
	</p>

	<p class="remember-pass">
		<?php _e('Remember Password?');?>
		<button class="remember-pass__login"><?php _e('Login') ?></button>
	</p>

	<?php wp_nonce_field( 'lost_password', 'woocommerce-lost-password-nonce' ); ?>

</form>
<?php
do_action( 'woocommerce_after_lost_password_form' );