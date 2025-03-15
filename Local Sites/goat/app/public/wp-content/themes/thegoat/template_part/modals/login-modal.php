<div class="goat-login-modal <?php echo ( isset( $_GET['login'] ) && $_GET['login'] === 'true' ) ? 'active' : "" ?>">
    <div class="goat-login-modal__main active">
        <div class="goat-login-modal__main-close">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                <g clip-path="url(#clip0_2887_23341)">
                    <path d="M1 16C1 8.92893 1 5.3934 3.1967 3.1967C5.3934 1 8.92893 1 16 1C23.0711 1 26.6066 1 28.8033 3.1967C31 5.3934 31 8.92893 31 16C31 23.0711 31 26.6066 28.8033 28.8033C26.6066 31 23.0711 31 16 31C8.92893 31 5.3934 31 3.1967 28.8033C1 26.6066 1 23.0711 1 16Z" stroke="url(#paint0_linear_2887_23341)" stroke-width="1.2"/>
                    <path d="M11 21L16 16L21 11M21 21L11 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                <defs>
                    <linearGradient id="paint0_linear_2887_23341" x1="1" y1="1" x2="16.1617" y2="37.2126" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#3B393B"/>
                    <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                    </linearGradient>
                    <clipPath id="clip0_2887_23341">
                    <rect width="32" height="32" fill="white"/>
                    </clipPath>
                </defs>
            </svg>
        </div>
        <?php $login_modal_image = get_field('login_modal_image','option'); if($login_modal_image) : ?>
            <div class="goat-login-modal__main-img">
                <img src="<?php echo esc_url($login_modal_image['url']);?>" alt="<?php echo esc_attr($login_modal_image['alt']);?>">
            </div>
        <?php endif; ?>
        <div class="goat-login-modal__main-content">
            <?php if(get_field('login_modal_title','option')) : ?>
                <h3 class="goat-login-modal__main-title"><?php echo get_field('login_modal_title','option'); ?></h3>
            <?php endif; ?>
            <div class="goat-login-modal__main-list">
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
<!--                <div class="nsl-button nsl-button-default nsl-button-google" data-skin="light" ><div class="nsl-button-svg-container"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="#4285F4" d="M20.64 12.2045c0-.6381-.0573-1.2518-.1636-1.8409H12v3.4814h4.8436c-.2086 1.125-.8427 2.0782-1.7959 2.7164v2.2581h2.9087c1.7018-1.5668 2.6836-3.874 2.6836-6.615z"></path><path fill="#34A853" d="M12 21c2.43 0 4.4673-.806 5.9564-2.1805l-2.9087-2.2581c-.8059.54-1.8368.859-3.0477.859-2.344 0-4.3282-1.5831-5.036-3.7104H3.9574v2.3318C5.4382 18.9832 8.4818 21 12 21z"></path><path fill="#FBBC05" d="M6.964 13.71c-.18-.54-.2822-1.1168-.2822-1.71s.1023-1.17.2823-1.71V7.9582H3.9573A8.9965 8.9965 0 0 0 3 12c0 1.4523.3477 2.8268.9573 4.0418L6.964 13.71z"></path><path fill="#EA4335" d="M12 6.5795c1.3214 0 2.5077.4541 3.4405 1.346l2.5813-2.5814C16.4632 3.8918 14.426 3 12 3 8.4818 3 5.4382 5.0168 3.9573 7.9582L6.964 10.29C7.6718 8.1627 9.6559 6.5795 12 6.5795z"></path></svg></div><div class="nsl-button-label-container">--><?php //_e('Google')?><!--</div></div>-->
                <a href="<?php echo get_home_url() ?>/wp-login.php?loginSocial=google" rel="nofollow" aria-label="Continue with <b>Google</b>" data-plugin="nsl" data-action="connect" data-provider="google" data-popupwidth="600" data-popupheight="600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="#4285F4" d="M20.64 12.2045c0-.6381-.0573-1.2518-.1636-1.8409H12v3.4814h4.8436c-.2086 1.125-.8427 2.0782-1.7959 2.7164v2.2581h2.9087c1.7018-1.5668 2.6836-3.874 2.6836-6.615z"></path><path fill="#34A853" d="M12 21c2.43 0 4.4673-.806 5.9564-2.1805l-2.9087-2.2581c-.8059.54-1.8368.859-3.0477.859-2.344 0-4.3282-1.5831-5.036-3.7104H3.9574v2.3318C5.4382 18.9832 8.4818 21 12 21z"></path><path fill="#FBBC05" d="M6.964 13.71c-.18-.54-.2822-1.1168-.2822-1.71s.1023-1.17.2823-1.71V7.9582H3.9573A8.9965 8.9965 0 0 0 3 12c0 1.4523.3477 2.8268.9573 4.0418L6.964 13.71z"></path><path fill="#EA4335" d="M12 6.5795c1.3214 0 2.5077.4541 3.4405 1.346l2.5813-2.5814C16.4632 3.8918 14.426 3 12 3 8.4818 3 5.4382 5.0168 3.9573 7.9582L6.964 10.29C7.6718 8.1627 9.6559 6.5795 12 6.5795z"></path></svg>
                    <span><?php _e('Google') ?></span>
                </a>
            </div>
            <div class="goat-login-modal__main-or">
                <?php _e('or') ?>
            </div>
            <div class="goat-login-modal__main-form">
                <?php
                    wc_get_template('myaccount/form-login.php');
                ?>
            </div>
        </div>
    </div>
    <div class="goat-login-modal__reset">
        <div class="goat-login-modal__reset-close">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                <g clip-path="url(#clip0_2900_29884)">
                    <path d="M1 16C1 8.92893 1 5.3934 3.1967 3.1967C5.3934 1 8.92893 1 16 1C23.0711 1 26.6066 1 28.8033 3.1967C31 5.3934 31 8.92893 31 16C31 23.0711 31 26.6066 28.8033 28.8033C26.6066 31 23.0711 31 16 31C8.92893 31 5.3934 31 3.1967 28.8033C1 26.6066 1 23.0711 1 16Z" stroke="url(#paint0_linear_2900_29884)" stroke-width="1.2"/>
                    <path d="M11 21L16 16L21 11M21 21L11 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                <defs>
                    <linearGradient id="paint0_linear_2900_29884" x1="1" y1="1" x2="16.1617" y2="37.2126" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#3B393B"/>
                    <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                    </linearGradient>
                    <clipPath id="clip0_2900_29884">
                    <rect width="32" height="32" fill="white"/>
                    </clipPath>
                </defs>
            </svg>
        </div>
        <?php
            wc_get_template('myaccount/form-lost-password.php');
        ?>
    </div>
</div>

<?php if ( isset( $_GET['reset-link-sent'] ) && $_GET['reset-link-sent'] === 'true' ) : ?>
    <div class="goat-login-modal active">
        <div class="goat-login-modal__sent">
            <div class="goat-login-modal__sent-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <g clip-path="url(#clip0_2222_10383)">
                        <path d="M1 16C1 8.92893 1 5.3934 3.1967 3.1967C5.3934 1 8.92893 1 16 1C23.0711 1 26.6066 1 28.8033 3.1967C31 5.3934 31 8.92893 31 16C31 23.0711 31 26.6066 28.8033 28.8033C26.6066 31 23.0711 31 16 31C8.92893 31 5.3934 31 3.1967 28.8033C1 26.6066 1 23.0711 1 16Z" stroke="url(#paint0_linear_2222_10383)" stroke-width="1.2"/>
                        <path d="M11 21L16 16L21 11M21 21L11 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                        <linearGradient id="paint0_linear_2222_10383" x1="1" y1="1" x2="16.1617" y2="37.2126" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#3B393B"/>
                        <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                        </linearGradient>
                        <clipPath id="clip0_2222_10383">
                        <rect width="32" height="32" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
            </div>
            <?php
                wc_get_template('myaccount/lost-password-confirmation.php');
            ?>
        </div>
    </div>
<?php endif; ?>