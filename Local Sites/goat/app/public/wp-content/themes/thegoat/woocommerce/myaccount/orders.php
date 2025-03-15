<?php
/**
 * Orders
 *
 * Shows orders on the account page.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/orders.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.1.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_orders', $has_orders ); 

$statuses = [
	[
		'type' => 'processing',
		'class' => 'row__status--processing',
		'img' => '/assets/img/partners_img/time.svg'
	],
	[
		'type' => 'shipped',
		'class' => 'row__status--shipped',
		'img' => '/assets/img/partners_img/shipped.svg'
	],
	[
		'type' => 'delivered',
		'class' => 'row__status--delivered',
		'img' => '/assets/img/partners_img/delivered.svg'
	],
]
?>


<section class="gt_b">
	<div class="gt_b__container">
	   <?php if ( $has_orders ) : ?>
      <div class="purchases">
         <div class="purchases__headline headline">
            <h1 class="headline__title">
               <?php _e('Purchases') ?>
            </h1>
         </div>
         <div class="purchases__body body">
            <div class="body__block desktop">
               <div class="body__headline headline">
                  <p class="headline__purchase">
                     <?php _e('Purchase') ?>
                  </p>
                  <p class="headline__type">
                     <?php _e('Type') ?>
                  </p>
                  <p class="headline__price">
                     <?php _e('Price') ?>
                  </p>
                  <p class="headline__date">
                     <?php _e('Date') ?>
                  </p>
                  <!-- <p class="headline__status">
                     <?php _e('Order Status') ?>
                  </p> -->
               </div>
			   <?php
			   foreach ( $customer_orders->orders as $customer_order ) {
				$order      = wc_get_order( $customer_order ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				$item_count = $order->get_item_count() - $order->get_item_count_refunded();

				$product = '';
				foreach ($order->get_items() as $item_id => $item ) {
					$product = $item->get_product();
				}

				if(!str_contains(get_the_title($product->get_id()),'tier') && !str_contains(get_the_title($product->get_id()),'Tier')) {

				?>
				<div class="body__row row">
					<p class="row__purchase">
						<?php 
							$lowercaseCondition = str_contains(get_the_title($product->get_id()),'tier') || str_contains(get_the_title($product->get_id()), 'package');
							$uppercaseCondition = str_contains(get_the_title($product->get_id()), 'Tier') || str_contains(get_the_title($product->get_id()), 'Package');

							if($lowercaseCondition || $uppercaseCondition) {
								echo get_the_title($product->get_id());
							} else {
								echo __('Order #') . $order->get_id();
							}
						?>
					</p>
					<p class="row__type">
						<?php
							if($lowercaseCondition || $uppercaseCondition) {
								echo __('Membership');
							} else {
								echo __('Single Payment');
							}
						?>
					</p>
					<p class="row__price">
						<?php echo $order->get_formatted_order_total() ?>
					</p>
					<p class="row__date">
					<?php echo esc_html( wc_format_datetime( $order->get_date_created())); ?>
					</p>
                  <!-- <div class="row__btn-status">
					<?php foreach($statuses as $status) :  ?>
						<?php if($status['type'] === $order->get_status()) : ?>
                     	<div class="row__status <?php echo $status['class']?>">
							<p class="row__text-status">
								<?php echo $order->get_status() ?>
							</p>
							<img src="<?php echo get_template_directory_uri() . $status['img'] ?>"
                         	alt="status-icon" class="row__img-status">
                     	</div>
						<?php endif ?>
					 <?php endforeach ?>
                  </div> -->
               </div>
				<?php
				}
			}
			?>
            </div>
			<div class="body__block mobile">
			   <?php
			   foreach ( $customer_orders->orders as $customer_order ) {
				$order      = wc_get_order( $customer_order ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				$item_count = $order->get_item_count() - $order->get_item_count_refunded();

				$product = '';
				foreach ($order->get_items() as $item_id => $item ) {
					$product = $item->get_product();
				}

				if(!str_contains(get_the_title($product->get_id()),'tier') && !str_contains(get_the_title($product->get_id()),'Tier')) {

				?>
				<div class="body__row row">
					<div class="row__left">
						<p class="row__purchase">
							<?php 
								$lowercaseCondition = str_contains(get_the_title($product->get_id()),'tier') || str_contains(get_the_title($product->get_id()), 'package');
								$uppercaseCondition = str_contains(get_the_title($product->get_id()), 'Tier') || str_contains(get_the_title($product->get_id()), 'Package');

								if($lowercaseCondition || $uppercaseCondition) {
									echo get_the_title($product->get_id());
								} else {
									echo __('Order #') . $order->get_id();
								}
							?>
						</p>
						<p class="row__type">
							<?php
								if($lowercaseCondition || $uppercaseCondition) {
									echo __('Membership');
								} else {
									echo __('Single Payment');
								}
							?>
						</p>
						<p class="row__price">
							<?php echo $order->get_formatted_order_total() ?>
						</p>
					</div>
					<div class="row__right">
						<!-- <div class="row__btn-status">
							<?php foreach($statuses as $status) :  ?>
								<?php if($status['type'] === $order->get_status()) : ?>
								<div class="row__status <?php echo $status['class']?>">
									<p class="row__text-status">
										<?php echo $order->get_status() ?>
									</p>
									<img src="<?php echo get_template_directory_uri() . $status['img'] ?>"
									alt="status-icon" class="row__img-status">
								</div>
								<?php endif ?>
							<?php endforeach ?>
						</div> -->
						<p class="row__date">
							<?php echo esc_html( wc_format_datetime( $order->get_date_created())); ?>
						</p>
					</div>
               </div>
				<?php
				}
			}
			?>
            </div>
         </div>
         <!-- <div class="purchases__btn btn">
            <button type="button" class="btn__more-entries">
               <p class="btn__text-entries">
                  More winners
               </p>
               <img src="<?php echo get_template_directory_uri(); ?>/assets/img/partners_img/cross.svg" alt="plus_img" class="btn__img-entries">
            </button>
         </div> -->
      	</div>
	  	<?php else : ?>
			<div class="empty">
			<h2 class="empty__title">
				Purchases
			</h2>
			<div class="empty__body">
				<div class="empty__img">
					<img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/basket.png" alt="blank_paper" class="empty__pic">
				</div>
				<div class="empty__bottom-body">
					<h3 class="empty__subtitle">
						It's empty so far
					</h3>
					<p class="empty__text">
						Your entry history is still empty. Discover our offers and start participating today!
					</p>
				</div>
				<div class="empty__links">
					<a href="#" class="empty__link empty__link--left">
						<h3 class="empty__text-link">
						Giveaways
						</h3>
						<img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/arrow-right.svg" alt="arrow" class="empty__pic-link">
					</a>
					<a href="#" class="empty__link empty__link--right">
						<h3 class="empty__text-link">
						Shop store
						</h3>
						<img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/cart.svg" alt="arrow" class="empty__pic-link">
					</a>
				</div>
			</div>
			</div>
		<?php endif; ?>
   </div>
</section>

<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
