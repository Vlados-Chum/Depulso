<?php
/**
 * Customer Reset Password email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/customer-reset-password.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 9.3.0
 */

// Ensure the template is not being directly accessed
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$user = get_user_by('login', $user_login);
$user_firstname = $user->user_firstname;
$user_name = !empty($user_firstname) ? $user_firstname : $user_login;

// The dynamic content of the email (order details, customer name, etc.)
$email_content = '<p style="font-size: 18px; line-height: 1.2; color: #fff;">Hey ' . $user_name . '</p>
<p style="font-size: 18px; line-height: 1.2; color: #fff;">We got your request to reset your password</p>
<p style="font-size: 18px; line-height: 1.2; color: #fff;">Just click the link below to set up a new one and get back into the action</p>
<div class="btn-wrap" style="text-align: center; margin: 40px 0 20px;">
    <table role="presentation" border="0" cellspacing="0" cellpadding="0" align="center">
        <tr>
            <td align="center" bgcolor="#AFCA1F" style="border-radius: 12px;">
                <a class="btn" href="'. esc_url( add_query_arg( array( 'key' => $reset_key, 'id' => $user_id, 'login' => rawurlencode( $user_login ) ), wc_get_endpoint_url( 'lost-password', '', wc_get_page_permalink( 'myaccount' ) ) ) ).'"
                   style="display: inline-block; padding: 10px 22px; border-radius: 12px; font-size: 16px; font-weight: 600; text-decoration: none; color: #121012 !important; background: linear-gradient(90deg, #DEFF31 0%, #AFCA1F 100%); box-shadow: 4px 4px 15px 0px rgba(0, 0, 0, 0.10), 1px 1px 10px -1px #FFF inset;">
                    <span class="text" style="vertical-align: middle; color: #000">Password Reset Link</span>
                    <img class="icon" src="' . get_template_directory_uri() . '/assets/img/btn-icon2.png" width="22"
     height="22"  style="display: inline-block; margin-left: 8px; width: 22px; height: 22px; margin-bottom:6px; vertical-align: middle" />
                </a>
            </td>
        </tr>
    </table>
</div>
<div class="content__last" style="margin-top: 150px; font-size: 18px; line-height: 1.2; color: #fff;">
    <p style="margin: 0">If you didn\'t request a password reset, you can ignore this email - your current password will stay the same</p>
    <p style="margin: 15px 0 0 0 ">Goat Team</p>
</div>';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoatClub - Reset Your Password</title>
    <style>
        @font-face {
            font-family: "SF Pro Display";
            src:
                    url("<?php echo get_template_directory_uri() ?>/assets/fonts/SFPRODISPLAYMEDIUM.woff") format("woff"),
                    url("<?php echo get_template_directory_uri() ?>/assets/fonts/SFPRODISPLAYMEDIUM.woff2") format("woff2");
            font-weight: 500;
            font-display: swap;
            font-style: normal;
        }

        @font-face {
            font-family: "SF Pro Display";
            src:
                    url("<?php echo get_template_directory_uri() ?>/assets/fonts/SFPRODISPLAYREGULAR.woff") format("woff"),
                    url("<?php echo get_template_directory_uri() ?>/assets/fonts/SFPRODISPLAYREGULAR.woff2") format("woff2");
            font-display: swap;
            font-style: normal;
            font-weight: 400;
        }

        @font-face {
            font-family: "SF Pro Display";
            src:
                    url("<?php echo get_template_directory_uri() ?>/assets/fonts/SF-Pro-Display-Semibold.woff") format("woff"),
                    url("<?php echo get_template_directory_uri() ?>/assets/fonts/SF-Pro-Display-Semibold.woff2") format("woff2");
            font-display: swap;
            font-style: normal;
            font-weight: 600;
        }


        @font-face {
            font-family: 'Bebas Neue Pro';
            src: url('assets/fonts/Bebas-Neue-Pro/Bebas-Neue-Pro-Expanded-Regular.ttf') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-stretch: expanded;
        }

        @font-face {
            font-family: 'Bebas Neue Pro';
            src: url('assets/fonts/Bebas-Neue-Pro/Bebas-Neue-Pro-Expanded-Middle.ttf') format('truetype');
            font-weight: 500;
            font-style: normal;
            font-stretch: expanded;
        }

        @font-face {
            font-family: 'Bebas Neue Pro';
            src: url('assets/fonts/Bebas-Neue-Pro/Bebas-Neue-Pro-Expanded-Bold.ttf') format('truetype');
            font-weight: 700;
            font-style: normal;
            font-stretch: expanded;
        }

        @font-face {
            font-family: 'Bebas Neue Pro';
            src: url('assets/fonts/Bebas-Neue-Pro/Bebas-Neue-Pro-Expanded-ExtraBold.ttf') format('truetype');
            font-weight: 800;
            font-style: normal;
            font-stretch: expanded;
        }

        /* @font-face {
            font-family: "Kuunari";
            src:
                url("<?php echo get_template_directory_uri() ?>/assets/fonts/Kuunari-Bold.woff") format("woff"),
                url("<?php echo get_template_directory_uri() ?>/assets/fonts/Kuunari-Bold.woff2") format("woff2");
            font-display: swap;
            font-style: 700;
        } */
        /* @import url('https://fonts.cdnfonts.com/css/sf-pro-display'); */
        h2 {
            text-transform: uppercase;
            font-size: 45px;
            text-align: center;
            color: #fff;
            font-weight: 500;
            font-family: "Impact";
            line-height: 1.05;
        }
        p {
            color: #CBCBCB;
            text-align: center;
        }
        .content__last p {
            color: #fff;
            text-align: left;
        }
        .btn-wrap {
            text-align: center;
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            /* margin-top: 40px; */
            padding: 10px 22px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            color: #121012 !important;
            background: linear-gradient(90deg, #DEFF31 0%, #AFCA1F 100%);
            box-shadow: 4px 4px 15px 0px rgba(0, 0, 0, 0.10), 1px 1px 10px -1px #FFF inset;
        }
        .btn img {
            display: inline-block;
            margin-left: 8px;
            width: 22px;
            height: 22px;
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background: #121012; color: #CBCBCB; font-family: 'Bebas Neue Pro', sans-serif; font-stretch: expanded">
<div style="display:none; font-size:1px; line-height:1px; max-height:0px; max-width:0px; opacity:0; overflow:hidden;">
    Let's get you back in.
</div>
<table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" bgcolor="#121012">
    <tr>
        <td align="center" style="padding: 40px 0;">
            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="560" style="background-color: #1E1E1E; background-image: url('<?php echo get_template_directory_uri()?>/assets/img/email-bg.png'); background-size: cover; background-position: center; background-repeat: no-repeat; border-radius: 15px; text-align: center; padding: 40px 24px;">

                <!-- Logo -->
                <tr>
                    <td style="text-align: center;">
                        <img src="<?php echo wp_get_attachment_url(3878, 'full') ?>" alt="goat logo" style="max-width: 155px; height: auto;">
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding: 50px 20px;">
                        <?php echo $email_content; // Insert dynamic order details here ?>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="text-align: center; padding: 20px; color: #CBCBCB;">
                        <h4 style="font-size: 18px; font-weight: 400; color: #fff; margin-bottom: 10px;">
                            <?php _e('Follow us for the latest updates and announcements:') ?>
                        </h4>
                        <?php if( have_rows('footer_socials', 'options')) : ?>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="width: auto; margin: 0 auto;">

                                <tr style="text-align: center;">
                                    <?php while( have_rows('footer_socials', 'options')) : the_row()?>
                                        <td style=" padding-right: 7px; margin: 0">
                                            <a href="<?php the_sub_field('item_link') ?>" style="text-decoration: none; display: inline-block; width: 38px; height: 38px; line-height: 38px; background: linear-gradient(180deg, rgba(153, 153, 153, 0.32) 0%, rgba(255, 255, 255, 0.32) 51.5%, rgba(153, 153, 153, 0.32) 100%); border-radius: 14px; text-align: center;">
                                                <?php
                                                $icon = get_sub_field('item_icon');
                                                echo wp_get_attachment_image($icon, 'full', false, ['style' => 'height: 18px; width: auto; vertical-align: middle; margin-right: 0']);
                                                ?>
                                            </a>
                                        </td>

                                    <?php endwhile ?>
                                </tr></table>
                        <?php endif ?>
                        <p style="margin-top: 39px; font-size: 14px;">
                            &copy; <?php echo date('Y') ?> <?php _e('Goat Club All Rights Reserved') ?>
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>