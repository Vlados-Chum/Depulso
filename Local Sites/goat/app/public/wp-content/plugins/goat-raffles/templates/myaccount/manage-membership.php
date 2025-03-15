<?php 
    $user = wp_get_current_user();
    $tierId = get_user_meta($user->ID, '_tier_id', true);
    if($tierId) :
?>

    <div class="goat-manage-membership">
        <h1 class="h1 section-title section-title_centered"><?php _e('Billing') ?></h1>
        <div class="goat-yearly__subscription">
            <p class="goat-yearly__subscription-text"><?php _e('Monthly') ?></p>
            <?php 
                // title
                get_template_part('template_part/functional/functional', 'switcher', [
                    'class' => 'goat-yearly__switcher',
                    'monthly_id' => 'goat-products',
                    'yearly_id' => 'goat-products-yearly',
                    'is_yearly' => get_post_meta($tierId, '_raffles_interval', true)
                ]);
            ?>
            <p class="goat-yearly__subscription-text">
                <?php _e('Yearly') ?>
                <span><?php _e('save up to 20%') ?></span>
            </p>
        </div>
        <div class="goat-products goat-manage-membership__products" id="goat-products" style="<?php echo (get_post_meta($tierId, '_raffles_interval', true) === 'year' ? 'display: none' : '') ?>">
            <?php 
                $args = [
                    'post_type' => 'product',
                    'posts_per_page' => -1,
                    'meta_key'       => '_price', // Meta key for product price
                    'orderby'        => 'meta_value_num', // Order by numeric meta value
                    'order'          => 'ASC', // ASC for ascending order, DESC for descending order
                    'meta_query'     => array(
                        array(
                            'key'     => '_price',
                            'compare' => 'EXISTS',
                        ),
                        array(
                            'key'     => '_raffles_interval',
                            'compare' => 'EQUALS',
                            'value' => 'month'
                        ),
                    ),
                ];
                $query = new WP_Query($args);
                
                if($query -> have_posts()) :
                    ?>
            <?php
            $productArr = [];

            while($query -> have_posts()) { 
                $query -> the_post();

                $product = wc_get_product(get_the_ID());
                if($product->get_type() !== 'goat_subscription') continue;
                $productArr[] = get_the_ID();
            }
            wp_reset_postdata();

            while($query -> have_posts()) : $query -> the_post();
                $product = wc_get_product(get_the_ID());
                $btnText = 'Select';

                $activeIndex = array_search($tierId, $productArr);
                $currentIndex = array_search(get_the_ID(), $productArr);

                
                if($currentIndex - $activeIndex > 0) {
                    $btnText = 'Upgrade';
                } else if($activeIndex === $currentIndex){
                    $btnText = 'Already Selected';
                } else {
                    $btnText = 'Downgrade';
                }
                
                $isPublic = false;
                if(is_singular('goat_raffles')) {
                    $rafflePost = get_queried_object();
                    $isPublic = get_post_meta($rafflePost->ID, '_goat_is_public_raffle', '')[0] === 'yes';
                }

                if($product->get_type() !== 'goat_subscription') continue;
            ?>
        <div class="goat-product__wrapper <?php echo $activeIndex === $currentIndex ? 'current' : '' ?>"> <!-- Add current/expired class to wrapper -->
            <div class="goat-product__inner">
            <p class="current-top">Current subscription</p>
            <p class="expired-top">Subscription Expired</p>
            <div class="goat-product">
            <div class="goat-product__cols">
                    <div class="goat-product__content">
                    <h3 class="goat-product__title"><?php echo get_the_title() ?></h3>
                    <div class="goat-product__price">
                            <span>
                            <?php echo get_woocommerce_currency_symbol() . $product->get_price() ?></span> / <?php
                                $interval = get_post_meta(get_the_ID(), '_raffles_interval', true);
                                $interval_count = (int) get_post_meta(get_the_ID(), '_raffles_interval_count', true);
                                
                                if($interval_count === 1) {
                                    echo $interval;
                                } else {
                                    echo $interval_count . ' ' . $interval . 's';
                                }
                            ?>
                        </div>


                        <button data-name="<?php echo get_the_title(get_the_ID()) ?>" data-isuod="<?php echo strtolower($btnText) ?>" <?php echo ($activeIndex === $currentIndex ? 'disabled' : '') ?> data-subscription="<?php echo get_user_meta($user->ID, '_goat_subscription_active', true) ?>" data-sale="true" data-id="<?php echo get_the_ID() ?>" data-anim-size="163" data-id="<?php echo get_the_ID() ?>" class="goat-product__select btn-sign anim-btn <?php echo ($btnText !== 'Already Selected' ? 'light' : '') ?>">
                            <span class="text-span">
                                <?php _e($btnText) ?>
                            </span>
                            <span class="icon">
                                <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2.33325 11C2.33325 6.67877 2.33325 4.51817 3.67568 3.17574C5.01811 1.83331 7.17871 1.83331 11.4999 1.83331C15.8211 1.83331 17.9817 1.83331 19.3242 3.17574C20.6666 4.51817 20.6666 6.67877 20.6666 11C20.6666 15.3212 20.6666 17.4818 19.3242 18.8242C17.9817 20.1666 15.8211 20.1666 11.4999 20.1666C7.17871 20.1666 5.01811 20.1666 3.67568 18.8242C2.33325 17.4818 2.33325 15.3212 2.33325 11Z" stroke="#121012" stroke-width="1.5"/>
                                </svg>
                            </span>
                        </button>

                        <div class="goat-product__text">
                            <h3 class="goat-product__text-title">
                                <?php _e('Benefits') ?>
                            </h3>
                            <?php the_excerpt() ?>
                        </div>
                        </div>
                        </div>
            </div>
            </div>
            <p class="current-bottom">Next Scheduled <span>Payment <?php echo get_user_meta($user->ID, 'renewal_date', true) ?></span></p>
            <!-- <p class="expired-bottom">Subscription expired on <span>November 5th.</span></p> -->
        </div>

            <?php endwhile; wp_reset_postdata() ?>

            </div>
            <?php endif;
            
            if($query -> have_posts()) :
                    ?>
                    <div style="<?php echo (get_post_meta($tierId, '_raffles_interval', true) !== 'year' ? 'display: none' : '') ?>" class="goat-products goat-manage-membership__products" id="goat-products-yearly">
            <?php
            $productArr = [];
            $args = [
                'post_type' => 'product',
                'posts_per_page' => -1,
                'meta_key'       => '_price', // Meta key for product price
                'orderby'        => 'meta_value_num', // Order by numeric meta value
                'order'          => 'ASC', // ASC for ascending order, DESC for descending order
                'meta_query'     => array(
                    array(
                        'key'     => '_price',
                        'compare' => 'EXISTS',
                    ),
                    array(
                        'key'     => '_raffles_interval',
                        'compare' => 'EQUALS',
                        'value' => 'year'
                    ),
                ),
            ];
            $query = new WP_Query($args);

            while($query -> have_posts()) { 
                $query -> the_post();

                $product = wc_get_product(get_the_ID());
                if($product->get_type() !== 'goat_subscription') continue;
                $productArr[] = get_the_ID();
            }
            wp_reset_postdata();

            while($query -> have_posts()) : $query -> the_post();
                $product = wc_get_product(get_the_ID());
                $btnText = 'Select';

                $activeIndex = array_search($tierId, $productArr);
                $currentIndex = array_search(get_the_ID(), $productArr);

                
                if($currentIndex - $activeIndex > 0) {
                    $btnText = 'Upgrade';
                } else if($activeIndex === $currentIndex){
                    $btnText = 'Already Selected';
                } else {
                    $btnText = 'Downgrade';
                }
                
                $isPublic = false;
                if(is_singular('goat_raffles')) {
                    $rafflePost = get_queried_object();
                    $isPublic = get_post_meta($rafflePost->ID, '_goat_is_public_raffle', '')[0] === 'yes';
                }

                if($product->get_type() !== 'goat_subscription') continue;
            ?>
        <div class="goat-product__wrapper <?php echo $activeIndex === $currentIndex ? 'current' : '' ?>"> <!-- Add current/expired class to wrapper -->
            <div class="goat-product__inner">
            <p class="current-top">Current subscription</p>
            <p class="expired-top">Subscription Expired</p>
            <div class="goat-product">
            <div class="goat-product__cols">
                    <div class="goat-product__content">
                    <h3 class="goat-product__title"><?php echo get_the_title() ?></h3>
                        <div class="goat-product__price">
                            <?php if($product->get_sale_price()) { ?>
                                <span class="old"><?php  echo get_woocommerce_currency_symbol() . $product->get_regular_price() ?></span>
                            <?php } ?>
                            <span>
                            <?php echo get_woocommerce_currency_symbol() . $product->get_price() ?></span>
                            </span> 
                            <?php _e(' / year') ?>
                        </div>

                        <button data-name="<?php echo get_the_title(get_the_ID()) ?>" data-isuod="<?php echo strtolower($btnText) ?>" <?php echo ($btnText === 'Current Plan' ? 'disabled' : '') ?> data-subscription="<?php echo get_user_meta($user->ID, '_goat_subscription_active', true) ?>" data-anim-size="163" data-sale="true" data-id="<?php echo get_the_ID() ?>" data-anim-size="163" data-id="<?php echo get_the_ID() ?>" class="goat-product__select btn-sign anim-btn <?php echo ($btnText !== 'Already Selected' ? 'light' : '') ?>">
                            <span class="text-span">
                                <?php _e($btnText) ?>
                            </span>
                            <span class="icon">
                                <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2.33325 11C2.33325 6.67877 2.33325 4.51817 3.67568 3.17574C5.01811 1.83331 7.17871 1.83331 11.4999 1.83331C15.8211 1.83331 17.9817 1.83331 19.3242 3.17574C20.6666 4.51817 20.6666 6.67877 20.6666 11C20.6666 15.3212 20.6666 17.4818 19.3242 18.8242C17.9817 20.1666 15.8211 20.1666 11.4999 20.1666C7.17871 20.1666 5.01811 20.1666 3.67568 18.8242C2.33325 17.4818 2.33325 15.3212 2.33325 11Z" stroke="#121012" stroke-width="1.5"/>
                                </svg>
                            </span>
                        </button>

                        <div class="goat-product__text">
                            <h3 class="goat-product__text-title">
                                <?php _e('Benefits') ?>
                            </h3>
                            <?php the_excerpt() ?>
                        </div>
                    </div>
                    </div>
                    </div>
                    </div>
                    <p class="current-bottom">Next Scheduled <span>Payment <?php echo get_user_meta($user->ID, 'renewal_date', true) ?></span></p>
            <!-- <p class="expired-bottom">Subscription expired on <span>November 5th.</span></p> -->
            </div>            
            <?php endwhile; wp_reset_postdata() ?>
            </div>
            <?php endif; ?>
            <div class="goat-manage-membership__btns">
                <button class="goat-manage-membership__btn_1" id="goat-membership-billing-history">
                    <span><?php _e('Billing History');?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                        <path d="M12 7.3335V11.0002L14.2917 13.2918" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M6.13713 5.13713L5.6068 4.6068L5.6068 4.6068L6.13713 5.13713ZM4.97628 6.29798L4.22629 6.30175C4.22836 6.71301 4.56124 7.0459 4.97251 7.04797L4.97628 6.29798ZM7.30593 7.05969C7.72014 7.06178 8.05761 6.72768 8.05969 6.31347C8.06178 5.89926 7.72768 5.56179 7.31347 5.55971L7.30593 7.05969ZM5.71455 3.96079C5.71246 3.54658 5.37499 3.21248 4.96079 3.21456C4.54658 3.21665 4.21248 3.55412 4.21456 3.96832L5.71455 3.96079ZM4.56964 9.89466C4.62589 9.48429 4.33882 9.10601 3.92844 9.04976C3.51806 8.99351 3.13979 9.28059 3.08354 9.69096L4.56964 9.89466ZM18.3346 4.66543C14.8087 1.1396 9.1103 1.1033 5.6068 4.6068L6.66746 5.66746C9.57515 2.75977 14.3238 2.77597 17.2739 5.72609L18.3346 4.66543ZM5.66543 17.3346C9.19126 20.8604 14.8897 20.8967 18.3932 17.3932L17.3325 16.3325C14.4249 19.2402 9.67621 19.224 6.72609 16.2739L5.66543 17.3346ZM18.3932 17.3932C21.8967 13.8897 21.8604 8.19126 18.3346 4.66543L17.2739 5.72609C20.224 8.67621 20.2402 13.4249 17.3325 16.3325L18.3932 17.3932ZM5.6068 4.6068L4.44595 5.76765L5.50661 6.82831L6.66746 5.66746L5.6068 4.6068ZM4.97251 7.04797L7.30593 7.05969L7.31347 5.55971L4.98005 5.54799L4.97251 7.04797ZM5.72627 6.29421L5.71455 3.96079L4.21456 3.96832L4.22629 6.30175L5.72627 6.29421ZM3.08354 9.69096C2.713 12.3943 3.57593 15.2451 5.66543 17.3346L6.72609 16.2739C4.97986 14.5277 4.26056 12.1496 4.56964 9.89466L3.08354 9.69096Z" fill="white"/>
                    </svg>
                </button>
                <button class="goat-manage-membership__btn_2" id="goat-membership-card-details"><span><?php _e('Update card details') ?></span></button>
                <button class="goat-manage-membership__btn_3" id="goat-membership-unsubscribe"><span><?php _e('Unsubscribe') ?></span></button>
            </div>
            <div class="goat-billing-history">
                <h3><?php _e('Billing History'); ?></h3>
                <button class="goat-billing-history__close">
                    <svg width="33" height="32" viewBox="0 0 33 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_1981_5994)">
                            <path d="M1.5 16C1.5 8.92893 1.5 5.3934 3.6967 3.1967C5.8934 1 9.42893 1 16.5 1C23.5711 1 27.1066 1 29.3033 3.1967C31.5 5.3934 31.5 8.92893 31.5 16C31.5 23.0711 31.5 26.6066 29.3033 28.8033C27.1066 31 23.5711 31 16.5 31C9.42893 31 5.8934 31 3.6967 28.8033C1.5 26.6066 1.5 23.0711 1.5 16Z" stroke="url(#paint0_linear_1981_5994)" stroke-width="1.2"></path>
                            <path d="M11.5 21L16.5 16L21.5 11M21.5 21L11.5 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                        <defs>
                            <linearGradient id="paint0_linear_1981_5994" x1="1.5" y1="1" x2="16.6617" y2="37.2126" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#3B393B"></stop>
                                <stop offset="1" stop-color="#3B393B" stop-opacity="0"></stop>
                            </linearGradient>
                            <clipPath id="clip0_1981_5994">
                                <rect width="32" height="32" fill="white" transform="translate(0.5)"></rect>
                            </clipPath>
                        </defs>
                    </svg>
                </button>
                <div class="goat-billing-history__inner">
                    <table class="goat-billing-history__table">
                        <thead class="goat-billing-history__thead">
                            <tr>
                                <th class="goat-billing-history__thead-subscription">Subscription</th>
                                <th class="goat-billing-history__thead-price">Price</th>
                                <th class="goat-billing-history__thead-type">Type</th>
                                <th class="goat-billing-history__thead-date">Date</th>
                                <th class="goat-billing-history__thead-status">Status</th>
                                <th class="goat-billing-history__thead-due">Due Date</th>
                            </tr>
                        </thead>
                        <tbody class="goat-billing-history__tbody">
                            <?php
                            // Assuming you have the Stripe API client initialized as $stripe
                            $user_id = get_current_user_id();
                            if (!class_exists('\Stripe\Stripe')) {
                                require_once realpath(dirname(__FILE__) . '/../../libs/stripe-php-14.6.0/init.php');
                            }
                            if (class_exists('WC_Payment_Gateway')) {
                                require_once realpath(dirname(__FILE__) . '/../../includes/checkout/class-goat-payments.php');
                                $Goat_Stripe_Gateway = new Goat_Stripe_Gateway();
                            } else {
                                goat_raffles_log_error("Couldn't retreive stripe credentials");
                            }
                
                            $stripe = new \Stripe\StripeClient($Goat_Stripe_Gateway->secret_key);
                            $stripe_customer_id = get_user_meta($user_id, '_stripe_customer_id', true);
                            try {
                                $subscriptions = $stripe->subscriptions->all(['customer' => $stripe_customer_id, 'limit' => -1]); // Get the latest 3 subscriptions
                            } catch (\Stripe\Exception\ApiErrorException $e) {

                            }
                            
                            // Loop through subscriptions and display them
                            foreach ($subscriptions->data as $subscription) {
                                $status = $subscription->status;
                                $subscription_name = ''; // Variable to store the subscription product name
                                $amount = $subscription->plan->amount / 100; // Convert from cents to dollars
                                $interval = $subscription->plan->interval; // monthly or yearly
                                $start_date = date('m/d/Y', $subscription->start_date);

                                // Get the product name from the plan details (it is linked through the `plan->product` field)
                                try {
                                    $product = $stripe->products->retrieve($subscription->plan->product);
                                    $subscription_name = $product->name; // Get the product name
                                } catch (\Stripe\Exception\ApiErrorException $e) {
                                    // Handle error if the product retrieval fails
                                    $subscription_name = 'Unknown Product';
                                }

                                // Fetch invoices for this subscription
                                $invoices = $stripe->invoices->all(['subscription' => $subscription->id]);

                                // Loop through invoices (payments)
                                foreach ($invoices->data as $invoice) {
                                    $payment_status = $invoice->status;
                                    $payment_date = date('m/d/Y', $invoice->created);
                                    $due_date = date('m/d/Y', $invoice->due_date);
                                    $invoice_amount = $invoice->amount_paid / 100; // Convert from cents to dollars
                                    ?>
                                    <tr>
                                        <td class="goat-billing-history__tbody-subscription"><?php echo esc_html($subscription_name); ?></td>
                                        <td class="goat-billing-history__tbody-price"><?php echo '$' . esc_html($invoice_amount); ?></td>
                                        <td class="goat-billing-history__tbody-type"><?php echo esc_html(ucfirst($interval)); ?></td>
                                        <td class="goat-billing-history__tbody-date"><?php echo esc_html($payment_date); ?></td>
                                        <td class="goat-billing-history__tbody-status">
                                            <span class="status <?php echo esc_attr($payment_status == 'paid' ? 'paid' : 'failed'); ?>">
                                                <?php echo ucfirst($payment_status); ?>
                                            </span>
                                        </td>
                                        <td class="goat-billing-history__tbody-due"><?php echo esc_html($due_date); ?></td>
                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <div class="goat-renewals-modal">
            <div class="goat-renewals-modal__body">
                <button class="goat-renewals-modal__close">
                   <svg width="33" height="32" viewBox="0 0 33 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                       <g clip-path="url(#clip0_1981_5994)">
                           <path d="M1.5 16C1.5 8.92893 1.5 5.3934 3.6967 3.1967C5.8934 1 9.42893 1 16.5 1C23.5711 1 27.1066 1 29.3033 3.1967C31.5 5.3934 31.5 8.92893 31.5 16C31.5 23.0711 31.5 26.6066 29.3033 28.8033C27.1066 31 23.5711 31 16.5 31C9.42893 31 5.8934 31 3.6967 28.8033C1.5 26.6066 1.5 23.0711 1.5 16Z" stroke="url(#paint0_linear_1981_5994)" stroke-width="1.2"/>
                           <path d="M11.5 21L16.5 16L21.5 11M21.5 21L11.5 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                       </g>
                       <defs>
                           <linearGradient id="paint0_linear_1981_5994" x1="1.5" y1="1" x2="16.6617" y2="37.2126" gradientUnits="userSpaceOnUse">
                               <stop stop-color="#3B393B"/>
                               <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                           </linearGradient>
                           <clipPath id="clip0_1981_5994">
                               <rect width="32" height="32" fill="white" transform="translate(0.5)"/>
                           </clipPath>
                       </defs>
                   </svg>
                   </button>   
                <h3><?php _e('Warning:') ?></h3>
                <div class="text">
                    <p>
                        <?php _e('You cannot upgrade or downgrade your tier untill you have zero renewals for current one.') ?>
                    </p>
                </div>
            </div>
        </div>
</div>


        </div>
<?php else : ?>
    <div class="goat-manage-membership">
        <h1 class="h1 section-title section-title_centered"><?php _e('Billing') ?></h1>
        <div class="text" style="text-align: center">
            <?php if(isset($_GET['free-vip']) && !get_user_meta($user->ID, '_applied_free_vip', true)) : ?>
                <p>
                    <?php _e("You can apply any tier below for free") ?>
                </p>
            <?php else : ?>
                <p>
                    <?php _e("You haven't applied any tiers yet. You can choose any below") ?>
                </p>
            <?php endif; ?>
        </div>
        <div class="goat-yearly__subscription">
            <p class="goat-yearly__subscription-text"><?php _e('Monthly') ?></p>
            <?php 
                // title
                get_template_part('template_part/functional/functional', 'switcher', [
                    'class' => 'goat-yearly__switcher',
                    'monthly_id' => 'goat-products',
                    'yearly_id' => 'goat-products-yearly',
                ]);
            ?>
            <p class="goat-yearly__subscription-text">
                <?php _e('Yearly') ?>
                <span><?php _e('save up to 20%') ?></span>
            </p>
        </div>
        <?php
            if(isset($_GET['free-vip']) && !get_user_meta($user->ID, '_applied_free_vip', true)) {
                extract([
                    'free_vip' => true,      
                    'atts' => [
                        'mode' => '',
                        'class' => '',
                        'monthly_id' => 'goat-products',
                        'yearly_id' => 'goat-products-yearly',
                    ]
                ]);
            } else {
                extract([    
                    'atts' => [
                        'mode' => '',
                        'class' => '',
                        'monthly_id' => 'goat-products',
                        'yearly_id' => 'goat-products-yearly',
                    ]
                ]);
            }
            include realpath(dirname(__FILE__) . '/../shortcodes/goat-products.php');
        ?>
    </div>
<?php endif; ?>

<?php
    $postPurchasesCondition = (isset($_GET['post-purchase-offers']) && get_user_meta($user->ID, '_applied_double_package', true) && !get_user_meta($user->ID, '_paid_double_package', true));
    $postVIPCondition = (isset($_GET['post-purchases-vip']) && empty(get_user_meta($user->ID, '_applied_free_trial', true)));
?>

<?php if($tierId) : ?>
    <div class="goat-membership-modal <?php echo ($postPurchasesCondition || $postVIPCondition ? 'active' : '') ?>">
        <div class="goat-membership-modal__body">
            <button class="goat-membership-modal__close">
                <svg width="33" height="32" viewBox="0 0 33 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_1981_5994)">
                        <path d="M1.5 16C1.5 8.92893 1.5 5.3934 3.6967 3.1967C5.8934 1 9.42893 1 16.5 1C23.5711 1 27.1066 1 29.3033 3.1967C31.5 5.3934 31.5 8.92893 31.5 16C31.5 23.0711 31.5 26.6066 29.3033 28.8033C27.1066 31 23.5711 31 16.5 31C9.42893 31 5.8934 31 3.6967 28.8033C1.5 26.6066 1.5 23.0711 1.5 16Z" stroke="url(#paint0_linear_1981_5994)" stroke-width="1.2"/>
                        <path d="M11.5 21L16.5 16L21.5 11M21.5 21L11.5 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                        <linearGradient id="paint0_linear_1981_5994" x1="1.5" y1="1" x2="16.6617" y2="37.2126" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#3B393B"/>
                            <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                        </linearGradient>
                        <clipPath id="clip0_1981_5994">
                            <rect width="32" height="32" fill="white" transform="translate(0.5)"/>
                        </clipPath>
                    </defs>
                </svg>
            </button>   
            <?php for ($i = 1; $i < 10; $i++) : ?>
                <div class="goat-membership-modal__step <?php echo ($postVIPCondition && $i == 9 ? 'active' : '') ?> <?php echo ($postPurchasesCondition && $i === 6 ? 'active' : '') ?>" data-step="<?php echo $i ?>">
                    <?php
                    // Define file path
                    $file_path = realpath(dirname(__FILE__) . '/steps/step-' . $i . '.php');
                    include $file_path;
                    ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>
<?php endif; ?>


<?php if(isset($_GET['setup-password']) && get_user_meta($user->ID, '_created_during_checkout', true)) : ?>
    <div class="goat-password-modal">
        <div class="goat-password-modal__body">
            <h3><?php _e('Setup your password')?></h3>
        
            <div class="form-row">
                <input name="password" type="password" placeholder="Your password">
                    <svg class="show-pass active" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M2.1474 12.8837C1.38247 11.9175 1 11.4345 1 10C1 8.56555 1.38247 8.08246 2.1474 7.11629C3.67477 5.18711 6.2363 3 10 3C13.7637 3 16.3252 5.18711 17.8526 7.11629C18.6175 8.08246 19 8.56555 19 10C19 11.4345 18.6175 11.9175 17.8526 12.8837C16.3252 14.8129 13.7637 17 10 17C6.2363 17 3.67477 14.8129 2.1474 12.8837Z" stroke="#9C9C9C" stroke-width="1.5"></path>
                        <path d="M13 10C13 11.6569 11.6569 13 10 13C8.34315 13 7 11.6569 7 10C7 8.34315 8.34315 7 10 7C11.6569 7 13 8.34315 13 10Z" stroke="#9C9C9C" stroke-width="1.5"></path>
                    </svg>
                    <svg class="hide-pass" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M1.69463 5.71718C1.53844 5.33355 1.10082 5.14917 0.717185 5.30537C0.333549 5.46156 0.149172 5.89918 0.305367 6.28282L1.69463 5.71718ZM13.2285 11.9956L12.9414 11.3027L13.2285 11.9956ZM7.40949 12.39C7.62728 12.0376 7.51821 11.5754 7.16588 11.3577C6.81354 11.1399 6.35137 11.2489 6.13357 11.6013L7.40949 12.39ZM4.86204 13.6583C4.64425 14.0106 4.75332 14.4728 5.10565 14.6906C5.45799 14.9084 5.92017 14.7993 6.13796 14.447L4.86204 13.6583ZM19.6946 6.28281C19.8508 5.89918 19.6665 5.46156 19.2828 5.30537C18.8992 5.14917 18.4616 5.33355 18.3054 5.71719L19.6946 6.28281ZM16.3 9.91153L15.7729 9.37801V9.37801L16.3 9.91153ZM17.1063 11.8491C17.3915 12.1495 17.8663 12.1616 18.1666 11.8763C18.4669 11.591 18.479 11.1163 18.1937 10.816L17.1063 11.8491ZM9.25 15C9.25 15.4142 9.58579 15.75 10 15.75C10.4142 15.75 10.75 15.4142 10.75 15H9.25ZM13.862 14.447C14.0798 14.7993 14.542 14.9084 14.8943 14.6906C15.2467 14.4728 15.3557 14.0106 15.138 13.6583L13.862 14.447ZM4.24375 10.4281C4.52904 10.1278 4.51687 9.65307 4.21656 9.36778C3.91626 9.08249 3.44154 9.09466 3.15625 9.39497L4.24375 10.4281ZM1.80625 10.816C1.52096 11.1163 1.53313 11.591 1.83344 11.8763C2.13374 12.1616 2.60846 12.1494 2.89375 11.8491L1.80625 10.816ZM10 11.8816C7.14119 11.8816 5.07952 10.3835 3.69994 8.81964C3.01145 8.03917 2.50609 7.25577 2.17316 6.66701C2.00714 6.37342 1.88519 6.13035 1.80578 5.96316C1.7661 5.87962 1.73712 5.81521 1.71865 5.77311C1.70941 5.75206 1.70281 5.73661 1.69881 5.72715C1.69682 5.72242 1.69547 5.7192 1.69478 5.71752C1.69443 5.71668 1.69424 5.71623 1.69422 5.71617C1.69421 5.71614 1.69424 5.71621 1.6943 5.71638C1.69434 5.71646 1.69442 5.71667 1.69444 5.71671C1.69453 5.71693 1.69463 5.71718 1 6C0.305367 6.28282 0.30549 6.28312 0.305623 6.28344C0.305681 6.28359 0.305826 6.28394 0.305943 6.28423C0.306177 6.2848 0.306453 6.28547 0.306771 6.28625C0.307407 6.2878 0.308212 6.28975 0.309186 6.2921C0.311134 6.29679 0.313757 6.30308 0.317061 6.3109C0.323667 6.32653 0.332994 6.34832 0.345073 6.37584C0.369226 6.43089 0.404409 6.50895 0.450862 6.60674C0.543712 6.80222 0.681923 7.07724 0.867463 7.40536C1.23766 8.06002 1.80105 8.93452 2.57506 9.81194C4.12048 11.5638 6.55881 13.3816 10 13.3816V11.8816ZM12.9414 11.3027C12.0791 11.66 11.1023 11.8816 10 11.8816V13.3816C11.3096 13.3816 12.481 13.1171 13.5155 12.6885L12.9414 11.3027ZM6.13357 11.6013L4.86204 13.6583L6.13796 14.447L7.40949 12.39L6.13357 11.6013ZM19 6C18.3054 5.71719 18.3054 5.71704 18.3055 5.7169C18.3055 5.71686 18.3056 5.71673 18.3056 5.71666C18.3056 5.71652 18.3057 5.7164 18.3057 5.71632C18.3058 5.71616 18.3058 5.71612 18.3058 5.71621C18.3057 5.71638 18.3054 5.71704 18.3049 5.71819C18.304 5.72049 18.3022 5.72472 18.2996 5.73083C18.2944 5.74303 18.286 5.7627 18.2742 5.78927C18.2507 5.84242 18.2139 5.92307 18.1637 6.02675C18.0632 6.23427 17.9091 6.53297 17.6994 6.88727C17.2785 7.5983 16.6411 8.5202 15.7729 9.37801L16.8271 10.445C17.8116 9.47233 18.5243 8.43846 18.9902 7.65136C19.2239 7.2566 19.3974 6.92064 19.5136 6.68077C19.5718 6.56075 19.6157 6.46452 19.6457 6.39672C19.6607 6.36281 19.6723 6.33598 19.6804 6.31681C19.6845 6.30722 19.6877 6.29955 19.6901 6.29386C19.6913 6.29102 19.6922 6.28867 19.693 6.28682C19.6934 6.2859 19.6937 6.28511 19.694 6.28444C19.6941 6.2841 19.6942 6.2838 19.6943 6.28353C19.6944 6.2834 19.6945 6.28322 19.6945 6.28315C19.6946 6.28298 19.6946 6.28281 19 6ZM15.7729 9.37801C15.0036 10.1381 14.0632 10.838 12.9414 11.3027L13.5155 12.6885C14.8553 12.1334 15.9533 11.3084 16.8271 10.445L15.7729 9.37801ZM15.7563 10.4281L17.1063 11.8491L18.1937 10.816L16.8437 9.39497L15.7563 10.4281ZM9.25 12.6316V15H10.75V12.6316H9.25ZM12.5905 12.39L13.862 14.447L15.138 13.6583L13.8664 11.6013L12.5905 12.39ZM3.15625 9.39497L1.80625 10.816L2.89375 11.8491L4.24375 10.4281L3.15625 9.39497Z" fill="#9C9C9C"></path>
                    </svg>
            </div>
            <div class="form-row">
                <input name="confirm-password" type="password" placeholder="Confirm your password">
                <svg class="show-pass active" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M2.1474 12.8837C1.38247 11.9175 1 11.4345 1 10C1 8.56555 1.38247 8.08246 2.1474 7.11629C3.67477 5.18711 6.2363 3 10 3C13.7637 3 16.3252 5.18711 17.8526 7.11629C18.6175 8.08246 19 8.56555 19 10C19 11.4345 18.6175 11.9175 17.8526 12.8837C16.3252 14.8129 13.7637 17 10 17C6.2363 17 3.67477 14.8129 2.1474 12.8837Z" stroke="#9C9C9C" stroke-width="1.5"></path>
                    <path d="M13 10C13 11.6569 11.6569 13 10 13C8.34315 13 7 11.6569 7 10C7 8.34315 8.34315 7 10 7C11.6569 7 13 8.34315 13 10Z" stroke="#9C9C9C" stroke-width="1.5"></path>
                </svg>
                <svg class="hide-pass" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M1.69463 5.71718C1.53844 5.33355 1.10082 5.14917 0.717185 5.30537C0.333549 5.46156 0.149172 5.89918 0.305367 6.28282L1.69463 5.71718ZM13.2285 11.9956L12.9414 11.3027L13.2285 11.9956ZM7.40949 12.39C7.62728 12.0376 7.51821 11.5754 7.16588 11.3577C6.81354 11.1399 6.35137 11.2489 6.13357 11.6013L7.40949 12.39ZM4.86204 13.6583C4.64425 14.0106 4.75332 14.4728 5.10565 14.6906C5.45799 14.9084 5.92017 14.7993 6.13796 14.447L4.86204 13.6583ZM19.6946 6.28281C19.8508 5.89918 19.6665 5.46156 19.2828 5.30537C18.8992 5.14917 18.4616 5.33355 18.3054 5.71719L19.6946 6.28281ZM16.3 9.91153L15.7729 9.37801V9.37801L16.3 9.91153ZM17.1063 11.8491C17.3915 12.1495 17.8663 12.1616 18.1666 11.8763C18.4669 11.591 18.479 11.1163 18.1937 10.816L17.1063 11.8491ZM9.25 15C9.25 15.4142 9.58579 15.75 10 15.75C10.4142 15.75 10.75 15.4142 10.75 15H9.25ZM13.862 14.447C14.0798 14.7993 14.542 14.9084 14.8943 14.6906C15.2467 14.4728 15.3557 14.0106 15.138 13.6583L13.862 14.447ZM4.24375 10.4281C4.52904 10.1278 4.51687 9.65307 4.21656 9.36778C3.91626 9.08249 3.44154 9.09466 3.15625 9.39497L4.24375 10.4281ZM1.80625 10.816C1.52096 11.1163 1.53313 11.591 1.83344 11.8763C2.13374 12.1616 2.60846 12.1494 2.89375 11.8491L1.80625 10.816ZM10 11.8816C7.14119 11.8816 5.07952 10.3835 3.69994 8.81964C3.01145 8.03917 2.50609 7.25577 2.17316 6.66701C2.00714 6.37342 1.88519 6.13035 1.80578 5.96316C1.7661 5.87962 1.73712 5.81521 1.71865 5.77311C1.70941 5.75206 1.70281 5.73661 1.69881 5.72715C1.69682 5.72242 1.69547 5.7192 1.69478 5.71752C1.69443 5.71668 1.69424 5.71623 1.69422 5.71617C1.69421 5.71614 1.69424 5.71621 1.6943 5.71638C1.69434 5.71646 1.69442 5.71667 1.69444 5.71671C1.69453 5.71693 1.69463 5.71718 1 6C0.305367 6.28282 0.30549 6.28312 0.305623 6.28344C0.305681 6.28359 0.305826 6.28394 0.305943 6.28423C0.306177 6.2848 0.306453 6.28547 0.306771 6.28625C0.307407 6.2878 0.308212 6.28975 0.309186 6.2921C0.311134 6.29679 0.313757 6.30308 0.317061 6.3109C0.323667 6.32653 0.332994 6.34832 0.345073 6.37584C0.369226 6.43089 0.404409 6.50895 0.450862 6.60674C0.543712 6.80222 0.681923 7.07724 0.867463 7.40536C1.23766 8.06002 1.80105 8.93452 2.57506 9.81194C4.12048 11.5638 6.55881 13.3816 10 13.3816V11.8816ZM12.9414 11.3027C12.0791 11.66 11.1023 11.8816 10 11.8816V13.3816C11.3096 13.3816 12.481 13.1171 13.5155 12.6885L12.9414 11.3027ZM6.13357 11.6013L4.86204 13.6583L6.13796 14.447L7.40949 12.39L6.13357 11.6013ZM19 6C18.3054 5.71719 18.3054 5.71704 18.3055 5.7169C18.3055 5.71686 18.3056 5.71673 18.3056 5.71666C18.3056 5.71652 18.3057 5.7164 18.3057 5.71632C18.3058 5.71616 18.3058 5.71612 18.3058 5.71621C18.3057 5.71638 18.3054 5.71704 18.3049 5.71819C18.304 5.72049 18.3022 5.72472 18.2996 5.73083C18.2944 5.74303 18.286 5.7627 18.2742 5.78927C18.2507 5.84242 18.2139 5.92307 18.1637 6.02675C18.0632 6.23427 17.9091 6.53297 17.6994 6.88727C17.2785 7.5983 16.6411 8.5202 15.7729 9.37801L16.8271 10.445C17.8116 9.47233 18.5243 8.43846 18.9902 7.65136C19.2239 7.2566 19.3974 6.92064 19.5136 6.68077C19.5718 6.56075 19.6157 6.46452 19.6457 6.39672C19.6607 6.36281 19.6723 6.33598 19.6804 6.31681C19.6845 6.30722 19.6877 6.29955 19.6901 6.29386C19.6913 6.29102 19.6922 6.28867 19.693 6.28682C19.6934 6.2859 19.6937 6.28511 19.694 6.28444C19.6941 6.2841 19.6942 6.2838 19.6943 6.28353C19.6944 6.2834 19.6945 6.28322 19.6945 6.28315C19.6946 6.28298 19.6946 6.28281 19 6ZM15.7729 9.37801C15.0036 10.1381 14.0632 10.838 12.9414 11.3027L13.5155 12.6885C14.8553 12.1334 15.9533 11.3084 16.8271 10.445L15.7729 9.37801ZM15.7563 10.4281L17.1063 11.8491L18.1937 10.816L16.8437 9.39497L15.7563 10.4281ZM9.25 12.6316V15H10.75V12.6316H9.25ZM12.5905 12.39L13.862 14.447L15.138 13.6583L13.8664 11.6013L12.5905 12.39ZM3.15625 9.39497L1.80625 10.816L2.89375 11.8491L4.24375 10.4281L3.15625 9.39497Z" fill="#9C9C9C"></path>
                </svg>
            </div>
            <p class="error"></p>
            <button type="submit" class="btn-sign anim-btn" data-anim-size="163"><span class="text-span"><?php _e('Confirm') ?></span></button>
        </div>
    </div>
<?php endif; ?>