<?php
/**
 * Lost password confirmation text.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/lost-password-confirmation.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.9.0
 */

defined( 'ABSPATH' ) || exit;
?>

<?php do_action( 'woocommerce_before_lost_password_confirmation_message' ); ?>
<?php if(get_field('reset_password_sent_title','option')) : ?>
    <h3 class="goat-login-modal__sent-title"><?php echo esc_html(get_field('reset_password_sent_title','option')); ?></h3>
<?php endif; ?>
<?php if(get_field('reset_password_sent_description','option')) : ?>
    <p class="goat-login-modal__sent-description"><?php echo get_field('reset_password_sent_description','option'); ?></p>
<?php endif; ?>
<?php $reset_password_img = get_field('reset_password_sent_image','option'); if($reset_password_img) : ?>
    <img src="<?php echo esc_url($reset_password_img['url']); ?>" alt="<?php echo esc_attr($reset_password_img['alt']);?>" class="goat-login-modal__sent-image">
<?php endif; ?>
<?php if(get_field('reset_password_sent_button_text','option')) : ?>
    <button class="goat-login-modal__sent-button"><?php echo esc_html(get_field('reset_password_sent_button_text','option')); ?></button>
<?php endif; ?>

<?php do_action( 'woocommerce_after_lost_password_confirmation_message' ); ?>
