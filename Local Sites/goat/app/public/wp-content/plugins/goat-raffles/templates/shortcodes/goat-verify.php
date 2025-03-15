<?php 
    $is_disabled = !is_user_logged_in();
?>

<div class="goat-verify">
    <form class="goat-verify__form">
        <div class="goat-verify__question">
            <span class="icon">
                <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10.8333" cy="10.3333" r="8.33333" stroke="#DEFF31" stroke-width="1.5"/>
                        <path d="M9.271 7.72913C9.271 6.86618 9.97055 6.16663 10.8335 6.16663C11.6964 6.16663 12.396 6.86618 12.396 7.72913C12.396 8.302 12.0877 8.80286 11.628 9.07486C11.2319 9.30921 10.8335 9.66472 10.8335 10.125V11.1666" stroke="#DEFF31" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="10.8333" cy="13.6666" r="0.833333" fill="#DEFF31"/>
                </svg>
            </span>
            <div class="hovered">
                        <?php _e('You can find these values within the entries section of your dashboard.') ?>
                        <div class="hovered__figure">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="12" viewBox="0 0 19 12" fill="none">
                                <path d="M16.193 10.7475H17.1747L16.5974 9.95353L10.1112 1.03146C9.59606 0.322847 8.59697 0.322847 8.08181 1.03146L1.59558 9.95353L1.01834 10.7475H2H16.193Z" fill="#1E1E1E" stroke="#2F2D2F"/>
                            </svg>
                            <div class="hovered__line"></div>
                        </div>
                    </div>
        </div>
        <div class="goat-verify__row">
            <label for="client_seed">
                <span><?php _e('Draw seed:') ?></span>
                <?php _e('Enter the Revealed Draw Seed for the draw you want to verify') ?>
            </label>
            <div class="goat-verify__input">
                <input <?php echo ($is_disabled ? 'disabled' : '') ?> type="text" placeholder="Draw Seed" name="server_seed" id="server_seed">
                <span class="goat-verify__error">
                    <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_3742_29949)">
                            <path d="M9.5 15.75C13.2279 15.75 16.25 12.7279 16.25 9C16.25 5.27208 13.2279 2.25 9.5 2.25C5.77208 2.25 2.75 5.27208 2.75 9C2.75 12.7279 5.77208 15.75 9.5 15.75Z" stroke="#FF3932" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 6V9" stroke="#FF3932" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 12H9.50667" stroke="#FF3932" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_3742_29949">
                                <rect width="18" height="18" fill="white" transform="translate(0.5)"/>
                            </clipPath>
                        </defs>
                    </svg>
                
                </span>
                <?php if(!$is_disabled) : ?>
                    <button class="goat-verify__paste">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.41675 9.16699C5.41675 6.80997 5.41675 5.63146 6.14898 4.89923C6.88121 4.16699 8.05973 4.16699 10.4167 4.16699H12.9167C15.2738 4.16699 16.4523 4.16699 17.1845 4.89923C17.9167 5.63146 17.9167 6.80997 17.9167 9.16699V13.3337C17.9167 15.6907 17.9167 16.8692 17.1845 17.6014C16.4523 18.3337 15.2738 18.3337 12.9167 18.3337H10.4167C8.05973 18.3337 6.88121 18.3337 6.14898 17.6014C5.41675 16.8692 5.41675 15.6907 5.41675 13.3337V9.16699Z" stroke="#9C9C9C" stroke-width="1.5"/>
                            <path d="M5.41675 15.8337C4.03604 15.8337 2.91675 14.7144 2.91675 13.3337V8.33366C2.91675 5.19096 2.91675 3.61961 3.89306 2.6433C4.86937 1.66699 6.44072 1.66699 9.58341 1.66699H12.9167C14.2975 1.66699 15.4167 2.78628 15.4167 4.16699" stroke="#9C9C9C" stroke-width="1.5"/>
                        </svg>
                    </button>
                <?php endif ?>
                <span class="goat-verify__success">
                    <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="7.91602" cy="7.41699" r="6.75" stroke="#53D532"/>
                        <path d="M6 7.8L7.14286 9L10 6" stroke="#7FFF31" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
        </div>
        
        <div class="goat-verify__row">
            <label for="entry_seed">
                <span><?php _e('Entry seed:') ?></span>
                <?php _e('Enter your Entry Seed') ?>
            </label>
            <div class="goat-verify__input">
                <input <?php echo ($is_disabled ? 'disabled' : '') ?> type="text" placeholder="Entry Seed" name="entry_seed" id="entry_seed">
                <span class="goat-verify__error">
                    <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_3742_29949)">
                            <path d="M9.5 15.75C13.2279 15.75 16.25 12.7279 16.25 9C16.25 5.27208 13.2279 2.25 9.5 2.25C5.77208 2.25 2.75 5.27208 2.75 9C2.75 12.7279 5.77208 15.75 9.5 15.75Z" stroke="#FF3932" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 6V9" stroke="#FF3932" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 12H9.50667" stroke="#FF3932" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_3742_29949">
                                <rect width="18" height="18" fill="white" transform="translate(0.5)"/>
                            </clipPath>
                        </defs>
                    </svg>
                </span>
                <?php if(!$is_disabled) : ?>
                    <button class="goat-verify__paste">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.41675 9.16699C5.41675 6.80997 5.41675 5.63146 6.14898 4.89923C6.88121 4.16699 8.05973 4.16699 10.4167 4.16699H12.9167C15.2738 4.16699 16.4523 4.16699 17.1845 4.89923C17.9167 5.63146 17.9167 6.80997 17.9167 9.16699V13.3337C17.9167 15.6907 17.9167 16.8692 17.1845 17.6014C16.4523 18.3337 15.2738 18.3337 12.9167 18.3337H10.4167C8.05973 18.3337 6.88121 18.3337 6.14898 17.6014C5.41675 16.8692 5.41675 15.6907 5.41675 13.3337V9.16699Z" stroke="#9C9C9C" stroke-width="1.5"/>
                            <path d="M5.41675 15.8337C4.03604 15.8337 2.91675 14.7144 2.91675 13.3337V8.33366C2.91675 5.19096 2.91675 3.61961 3.89306 2.6433C4.86937 1.66699 6.44072 1.66699 9.58341 1.66699H12.9167C14.2975 1.66699 15.4167 2.78628 15.4167 4.16699" stroke="#9C9C9C" stroke-width="1.5"/>
                        </svg>
                    </button>
                <?php endif ?>
                <span class="goat-verify__success">
                    <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="7.91602" cy="7.41699" r="6.75" stroke="#53D532"/>
                        <path d="M6 7.8L7.14286 9L10 6" stroke="#7FFF31" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
        </div>

        <div class="goat-verify__row">
            <label for="nonce">
                <span><?php _e('Draw ID:') ?></span>
                <?php _e('Enter the Draw ID for the draw you want to verify') ?>
            </label>
            <div class="goat-verify__input">
                <input <?php echo ($is_disabled ? 'disabled' : '') ?> type="text" placeholder="Draw ID" name="nonce" id="nonce">
                <span class="goat-verify__error">
                    <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_3742_29949)">
                            <path d="M9.5 15.75C13.2279 15.75 16.25 12.7279 16.25 9C16.25 5.27208 13.2279 2.25 9.5 2.25C5.77208 2.25 2.75 5.27208 2.75 9C2.75 12.7279 5.77208 15.75 9.5 15.75Z" stroke="#FF3932" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 6V9" stroke="#FF3932" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 12H9.50667" stroke="#FF3932" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_3742_29949">
                                <rect width="18" height="18" fill="white" transform="translate(0.5)"/>
                            </clipPath>
                        </defs>
                    </svg>
                </span>
                <span class="goat-verify__success">
                    <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="7.91602" cy="7.41699" r="6.75" stroke="#53D532"/>
                        <path d="M6 7.8L7.14286 9L10 6" stroke="#7FFF31" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <?php if(!$is_disabled) : ?>
                    <button class="goat-verify__paste">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.41675 9.16699C5.41675 6.80997 5.41675 5.63146 6.14898 4.89923C6.88121 4.16699 8.05973 4.16699 10.4167 4.16699H12.9167C15.2738 4.16699 16.4523 4.16699 17.1845 4.89923C17.9167 5.63146 17.9167 6.80997 17.9167 9.16699V13.3337C17.9167 15.6907 17.9167 16.8692 17.1845 17.6014C16.4523 18.3337 15.2738 18.3337 12.9167 18.3337H10.4167C8.05973 18.3337 6.88121 18.3337 6.14898 17.6014C5.41675 16.8692 5.41675 15.6907 5.41675 13.3337V9.16699Z" stroke="#9C9C9C" stroke-width="1.5"/>
                            <path d="M5.41675 15.8337C4.03604 15.8337 2.91675 14.7144 2.91675 13.3337V8.33366C2.91675 5.19096 2.91675 3.61961 3.89306 2.6433C4.86937 1.66699 6.44072 1.66699 9.58341 1.66699H12.9167C14.2975 1.66699 15.4167 2.78628 15.4167 4.16699" stroke="#9C9C9C" stroke-width="1.5"/>
                        </svg>
                    </button>
                <?php endif ?>
            </div>
        </div>

        <?php if(!$is_disabled) :  ?>
            <button data-anim-size="163" class="goat-verify__form-btn btn-sign anim-btn light" type="submit">
                <span class="text-span">
                    <?php _e('Verify') ?>
                </span>
                <span class="icon">
                    <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M2.33325 11C2.33325 6.67877 2.33325 4.51817 3.67568 3.17574C5.01811 1.83331 7.17871 1.83331 11.4999 1.83331C15.8211 1.83331 17.9817 1.83331 19.3242 3.17574C20.6666 4.51817 20.6666 6.67877 20.6666 11C20.6666 15.3212 20.6666 17.4818 19.3242 18.8242C17.9817 20.1666 15.8211 20.1666 11.4999 20.1666C7.17871 20.1666 5.01811 20.1666 3.67568 18.8242C2.33325 17.4818 2.33325 15.3212 2.33325 11Z" stroke="#121012" stroke-width="1.5"></path>
                    </svg>
                </span>
            </button>
        <?php else : ?>
            <button type="button" data-anim-size="163" class="goat-verify__form-btn btn-sign anim-btn light dis btn-login">
                <span class="text-span">
                    <?php _e('Log In To Verify') ?>
                </span>
                <span class="icon">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M1.83331 11C1.83331 6.67883 1.83331 4.51823 3.17574 3.1758C4.51817 1.83337 6.67877 1.83337 11 1.83337C15.3212 1.83337 17.4818 1.83337 18.8242 3.1758C20.1666 4.51823 20.1666 6.67883 20.1666 11C20.1666 15.3212 20.1666 17.4819 18.8242 18.8243C17.4818 20.1667 15.3212 20.1667 11 20.1667C6.67877 20.1667 4.51817 20.1667 3.17574 18.8243C1.83331 17.4819 1.83331 15.3212 1.83331 11Z" stroke="#121012" stroke-width="1.5"/>
<g clip-path="url(#clip0_7914_35907)">
<path d="M6.83331 12.3334C6.83331 11.037 6.83331 10.3888 7.19943 9.9861C7.56555 9.58337 8.1548 9.58337 9.33331 9.58337H12.6666C13.8452 9.58337 14.4344 9.58337 14.8005 9.9861C15.1666 10.3888 15.1666 11.037 15.1666 12.3334C15.1666 13.6297 15.1666 14.2779 14.8005 14.6806C14.4344 15.0834 13.8452 15.0834 12.6666 15.0834H9.33331C8.1548 15.0834 7.56555 15.0834 7.19943 14.6806C6.83331 14.2779 6.83331 13.6297 6.83331 12.3334Z" stroke="#0A0A0A"/>
<path d="M11 11.4166V13.25" stroke="#0A0A0A" stroke-width="1.5" stroke-linecap="round"/>
<path d="M8.5 9.58329V8.66663C8.5 7.14784 9.61929 5.91663 11 5.91663C12.3807 5.91663 13.5 7.14784 13.5 8.66663V9.58329" stroke="#0A0A0A" stroke-linecap="round"/>
</g>
<defs>
<clipPath id="clip0_7914_35907">
<rect width="10" height="11" fill="white" transform="translate(6 5)"/>
</clipPath>
</defs>
</svg>

                </span>
            </button>
        <?php endif ?>
    </form>
</div>