    </main>
    
        <footer class="footer">
            <div class="container">
                <div class="footer__cols">
                    <div class="footer__left">
                        <h2 class="footer__text text h2">
                            <?php the_field('footer_title', 'options') ?>
                        </h2>			
                        <?php 
                            if(get_field('footer_show_button', 'options')) {
                                get_template_part('template_part/btn/btn', 'sign', [
                                    'link' => get_home_url() . '/sign-up',
                                    'text' => __('Sign up now'),
                                    'class' => 'footer__btn'
                                ]);
                            }
                        ?>
                    </div>
                    <div class="footer__right">
                        <?php if(get_field('show_quick_links', 'options')) : ?>
                            <div class="footer__block">
                                <h3 class="footer__block-title">
                                    <?php the_field('quick_links_title', 'options') ?>
                                </h3>
                                <nav class="navbar footer__menu"><?php
                                    wp_nav_menu ( array ('theme_location'  => 'FooterMenu') ) ?>
                                </nav>
                            </div>
                        <?php endif ?>
                        <?php if(get_field('show_get_touch', 'options')) : ?>
                            <div class="footer__block footer_contacts">
                                <h3 class="footer__block-title">
                                    <?php the_field('get_touch_title', 'options') ?>
                                </h3>
                                <?php if( have_rows('footer_contacts_list', 'options')) : ?>
                                    <ul class="footer__contacts-list">
                                        <?php while( have_rows('footer_contacts_list', 'options')) : the_row() ?>
                                            <li>
                                                <a  href="<?php the_sub_field('item_link') ?>">
                                                    <div class="icon">
                                                        <?php 
                                                            $icon = get_sub_field('item_icon');
                                                            echo wp_get_attachment_image($icon, 'full');
                                                        ?>
                                                    </div>
                                                    <span>
                                                        <?php the_sub_field('item_text') ?>
                                                    </span>
                                                </a>
                                            </li>
                                        <?php endwhile ?>
                                    </ul>
                                <?php endif ?>
                                <?php if( have_rows('footer_socials', 'options')) : ?>
                                    <ul class="footer__socials">
                                        <?php while( have_rows('footer_socials', 'options')) : the_row();
                                            if (!get_sub_field('show_on_footer')) continue;?>
                                            <li class="footer__socials-item">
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
                        <?php endif ?>
                        <div class="footer__block footer__scroll">
                            <p>
                                <?php _e("I've gone too far, send me back up") ?>
                            </p>
                            <a href="#top">
                            <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19.9999 25.6409L19.9999 14.3589M19.9999 14.3589L24.6153 18.5897M19.9999 14.3589L15.3845 18.5897" stroke="#CBCBCB" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3.33325 19.9999C3.33325 12.1432 3.33325 8.21481 5.77403 5.77403C8.21481 3.33325 12.1432 3.33325 19.9999 3.33325C27.8567 3.33325 31.785 3.33325 34.2258 5.77403C36.6666 8.21481 36.6666 12.1432 36.6666 19.9999C36.6666 27.8567 36.6666 31.785 34.2258 34.2258C31.785 36.6666 27.8567 36.6666 19.9999 36.6666C12.1432 36.6666 8.21481 36.6666 5.77403 34.2258C3.33325 31.785 3.33325 27.8567 3.33325 19.9999Z" stroke="url(#paint0_linear_1231_588)" stroke-width="1.5"/>
                            <defs>
                            <linearGradient id="paint0_linear_1231_588" x1="3.33325" y1="3.33325" x2="20.1796" y2="43.5695" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#3B393B"/>
                            <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                            </linearGradient>
                            </defs>
                            </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="footer__bottom">
                    <?php $custom_logo_id = get_theme_mod( 'custom_logo' );?>
                    <a <?php echo (is_front_page() ? '' : 'href="' . get_home_url() . '"') ?> class="custom-logo-link"><?php
                        if( !empty( $custom_logo_id ) ) {
                            echo wp_get_attachment_image( $custom_logo_id, 'full' );
                        } else {
                            bloginfo('name');
                        } ?>
                    </a>
                    <ul class="footer__bottom-cols">
                        <li>
                            <a href="<?php echo get_home_url() ?>/privacy-policy"><?php _e('Privacy Policy') ?></a>
                        </li>
                        <li>
                            <a href="<?php echo get_home_url() ?>/terms-conditions"><?php _e('Terms & Conditions') ?></a>
                        </li>
                        <li>
                            <?php the_field('abn', 'options') ?>
                        </li>
                        <li>
                            &copy; <?php echo date('Y') ?> <?php _e('Goat Club All Rights Reserved') ?>
                        </li>
                    </div>
                </div>
            </div>
        </footer>

    </div>
    <?php wp_footer() ?>
</body>
</html>