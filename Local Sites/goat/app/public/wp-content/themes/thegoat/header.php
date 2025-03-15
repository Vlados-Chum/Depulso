<!DOCTYPE html>
<html <?php language_attributes() ?>>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
   <?php echo htmlspecialchars_decode(get_option('gtm_head'), ENT_QUOTES); ?>
   <?php
        $LastModified_unix = strtotime(date("D, d M Y H:i:s", filectime($_SERVER['SCRIPT_FILENAME'])));
        $LastModified = gmdate("D, d M Y H:i:s \G\M\T", $LastModified_unix);
        $IfModifiedSince = false;

        if (isset($_ENV['HTTP_IF_MODIFIED_SINCE']))
        $IfModifiedSince = strtotime(substr ($_ENV['HTTP_IF_MODIFIED_SINCE'], 5));

        if (isset($_SERVER['HTTP_IF_MODIFIED_SINCE']))
        $IfModifiedSince = strtotime(substr ($_SERVER['HTTP_IF_MODIFIED_SINCE'], 5));

        if ($IfModifiedSince && $IfModifiedSince -->= $LastModified_unix) {
            header($_SERVER['SERVER_PROTOCOL'] . ' 304 Not Modified');
        exit;
        }

        // header('Last-Modified: '. $LastModified);
        // header('Strict-Transport-Security: Strict-Transport-Security: max-age=31536000; includeSubDomains');
		// header('X-Frame-Options: SAMEORIGIN');
		// header('X-Content-Type-Options: nosniff');
		// header('Referrer-Policy: no-referrer-when-downgrade');
		// header("Content-Security-Policy: default-src * data:; script-src https: 'unsafe-inline' 'unsafe-eval'; style-src https: 'unsafe-inline'");
		// header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    ?>

    <?php wp_head() ?>
    <?php the_css_blocks(); ?>

    <!-- tracking scripts -->
    <?php if( get_field('code_into_head_enabled', 'option') ) {
        the_field('code_into_head', 'option');
    } ?>
    <link rel="preload" href="<?php echo get_template_directory_uri() ?>/assets/fonts/Kuunari-Bold.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo get_template_directory_uri() ?>/assets/fonts/Kuunari-Bold.woff" as="font" type="font/woff" crossorigin="anonymous">

    <link rel="preload" href="<?php echo get_template_directory_uri() ?>/assets/fonts/SF-Pro-Display-Semibold.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo get_template_directory_uri() ?>/assets/fonts/SF-Pro-Display-Semibold.woff" as="font" type="font/woff" crossorigin="anonymous">

    <link rel="preload" href="<?php echo get_template_directory_uri() ?>/assets/fonts/SFPRODISPLAYMEDIUM.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo get_template_directory_uri() ?>/assets/fonts/SFPRODISPLAYMEDIUM.woff" as="font" type="font/woff" crossorigin="anonymous">

    <link rel="preload" href="<?php echo get_template_directory_uri() ?>/assets/fonts/SFPRODISPLAYREGULAR.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo get_template_directory_uri() ?>/assets/fonts/SFPRODISPLAYREGULAR.woff" as="font" type="font/woff" crossorigin="anonymous">
</head>
<body <?php body_class() ?> id="top">
    <?php wp_body_open() ?>
    <?php echo htmlspecialchars_decode(get_option('gtm_head'), ENT_QUOTES); ?>

    <div class="header__mobile-body-overlay"></div>
    <div class="billing-history-overlay"></div>
    <div class="wrapper">
        <header class="header">
            <div class="header__inner">
                <?php if (isset($_SESSION['original_admin_id'])): ?>
                    <div class="impersonate container">
                        <p>You have impersonated user: <?php echo wp_get_current_user()->user_email ?>. To login back as administrator, you can log out here:<?php echo wp_loginout('index.php', false) ?></p>
                    </div>
                <?php endif; ?>
                <div class="container">
                    <?php $custom_logo_id = get_theme_mod( 'custom_logo' );?>
                    <a <?php echo (is_front_page() ? '' : 'href="' . get_home_url() . '"') ?> class="custom-logo-link"><?php
                        if( !empty( $custom_logo_id ) ) {
                            echo wp_get_attachment_image( $custom_logo_id, 'full' );
                        } else {
                            bloginfo('name');
                        } ?>
                    </a>
                    <?php 
                        // the_custom_logo();

                        echo wp_nav_menu(
                            ['theme_location' => 'HeaderMenu']
                        );
                    ?>

                    <div class="header__btns <?php echo (is_user_logged_in() ? 'special' : '') ?>">
                        <?php 
                            if(!is_user_logged_in()) {
/*                                 get_template_part('template_part/btn/btn', 'login', [
                                    'link' => get_home_url() . '/login',
                                    'text' => __('Log in'),
                                    'class' => 'header__btn header__btn_1'
                                ]); */
                                ?>
                                <a class="header__btn header__btn_1 btn-login" style="cursor:pointer;"><?php _e('Log In') ?></a>
                                <?php
                                get_template_part('template_part/btn/btn', 'register', [
                                    'link' => get_home_url() . '/sign-up',
                                    'text' => __('Join'),
                                    'class' => 'header__btn header__btn_2 btn-sign'
                                ]);
                            } else {
                                $user = wp_get_current_user();
                                $points = get_user_meta($user->ID, '_points', true);
                                if(!empty($points)) :
                            ?>
                                <!-- <div class="header__points">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.49494 2.42227C11.2334 1.31229 12.1027 0.757303 12.771 1.10125C13.4393 1.4452 13.464 2.4603 13.5134 4.4905L13.5262 5.01573C13.5403 5.59265 13.5473 5.88111 13.6662 6.13024C13.785 6.37936 14.0023 6.56095 14.4369 6.92413L14.8325 7.25477C16.3616 8.5328 17.1262 9.17182 16.983 9.92826C16.8398 10.6847 15.8836 11.0576 13.9714 11.8034L13.4766 11.9963C12.9332 12.2083 12.6615 12.3142 12.4578 12.5135C12.254 12.7127 12.1413 12.9826 11.9158 13.5225L11.7105 14.014C10.9171 15.9139 10.5204 16.8638 9.76359 16.9874C9.00681 17.1109 8.39115 16.3263 7.15985 14.757L6.8413 14.351C6.4914 13.9051 6.31645 13.6821 6.07165 13.5561C5.82685 13.4301 5.53991 13.4154 4.96602 13.3859L4.44355 13.359C2.42402 13.2551 1.41426 13.2032 1.08974 12.5231C0.765227 11.843 1.34088 10.9852 2.49217 9.26954L2.79002 8.82568C3.11719 8.33814 3.28077 8.09437 3.33323 7.81727C3.38568 7.54017 3.32108 7.26111 3.19187 6.703L3.07423 6.19488C2.61954 4.23084 2.39219 3.24883 2.94841 2.70496C3.50463 2.16109 4.47605 2.41555 6.41889 2.92448L6.92153 3.05615C7.47362 3.20077 7.74967 3.27308 8.02689 3.22782C8.30412 3.18256 8.55113 3.02485 9.04516 2.70943L9.49494 2.42227Z" fill="white"/>
                                    </svg>
                                    <?php _e($points . ' points') ?>
                                </div> -->
                                <div class="header__gcash">
                                    G-Cash:
                                    <?php _e($points) ?>
                                </div>
                            <?php endif ?>
                                <a href="<?php echo get_home_url() ?>/my-account" class="header__account btn-sign anim-btn" data-anim-size="163">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="10" cy="5" r="3" stroke="white" stroke-width="1.5"/>
                                        <ellipse cx="10" cy="14.5" rx="6" ry="3.5" stroke="white" stroke-width="1.5"/>
                                    </svg>
                                </a>
                                <?php
                            }
                        ?>
                        <button class="header__menu-btn" aria-label="menu button">
                            <span></span><span></span><span></span>
                        </button>
                    </div>
                </div>
                <div class="header__mobile">
                    <div class="header__mobile-inner">
                        <svg class="header__mobile-close" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none">
                            <g clip-path="url(#clip0_2931_14935)">
                                <path d="M1 15C1 8.40034 1 5.1005 3.05025 3.05025C5.1005 1 8.40034 1 15 1C21.5997 1 24.8995 1 26.9497 3.05025C29 5.1005 29 8.40034 29 15C29 21.5997 29 24.8995 26.9497 26.9497C24.8995 29 21.5997 29 15 29C8.40034 29 5.1005 29 3.05025 26.9497C1 24.8995 1 21.5997 1 15Z" stroke="url(#paint0_linear_2931_14935)" stroke-width="1.2"/>
                                <path d="M12 18L15 15L18 12M18 18L12 12" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <linearGradient id="paint0_linear_2931_14935" x1="1" y1="1" x2="15.1509" y2="34.7984" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#3B393B"/>
                                <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                                </linearGradient>
                                <clipPath id="clip0_2931_14935">
                                <rect width="30" height="30" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                        <div class="header__mobile-btns">
                        <?php 
                            if(!is_user_logged_in()) {
                                ?>
                                <a class="header__btn header__btn_1 btn-login">Log In</a>
                                <?php
                                get_template_part('template_part/btn/btn', 'register', [
                                    'link' => get_home_url() . '/sign-up',
                                    'text' => __('Join'),
                                    'class' => 'header__btn header__btn_2 btn-sign'
                                ]);
                            } else {
                                $dashboard_url = get_permalink( get_option( 'woocommerce_myaccount_page_id' ) );
                                echo '<a href="' . esc_url( $dashboard_url ) . '" class="header__btn btn-sign anim-btn" data-anim-size="163">My Dashboard</a>';
                            }
                        ?>
                        </div>
                        <?php 
                            echo wp_nav_menu(
                                ['theme_location' => 'HeaderMobileMenu']
                            );
                        ?>
                        <?php
                            $mobile_banner = get_field('banner_mobile_menu', 'option');
                            if (!empty($mobile_banner)) {
                                echo '<div class="mobile-menu-banner"><img src="'.$mobile_banner.'" alt="Menu banner" /></div>';
                            }
                        ?>
                        <?php
                            echo wp_nav_menu(
                                ['theme_location' => 'HeaderMobileMenuHelp']
                            );
                        ?>
                        <?php 
                        if( is_user_logged_in() ) {
                            $logout_url = wp_logout_url( home_url() ); // После выхода перенаправляет на главную страницу
                            echo '<a href="' . esc_url( $logout_url ) . '" class="header__btn header__btn_signout">Sign out</a>';
                        }
                        ?>
                        <?php if( have_rows('footer_socials', 'options')) : ?>
                            <ul class="header__mobile-socials">
                                <?php while( have_rows('footer_socials', 'options')) : the_row()?>
                                    <li class="header__mobile-socials-item">
                                        <a class="anim-btn" data-anim-size="57" target="_blank" href="<?php the_sub_field('item_link') ?>">
                                            <?php 
                                                $icon = get_sub_field('item_icon');
                                                echo wp_get_attachment_image($icon, 'full');
                                            ?>
                                        </a>
                                    </li>
                                <?php endwhile ?>
                            </ul>
                        <?php endif ?>
                    </div>
                    <img class="header__mobile-gradient" src="<?php echo get_template_directory_uri(); ?>/assets/img/header-mobile-gradient.png" alt="Header Background Gradient">
                </div>
            </div>
        </header>
        <?php
            if ( !is_user_logged_in() ) {
                get_template_part( 'template_part/modals/login-modal' );
            } 
        ?>
    <main class="main">
    <div id="scroll"></div>