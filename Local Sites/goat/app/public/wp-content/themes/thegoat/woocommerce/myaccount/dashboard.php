<?php
/**
 * My Account Dashboard
 *
 * Shows the first intro screen on the account dashboard.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/dashboard.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 4.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$allowed_html = array(
	'a' => array(
		'href' => array(),
	),
);
?>

<section class="gt_b">
   <div class="gt_b__container">
      <div class="dashboard">
         <div class="dashboard__upload">
            <div class="dashboard__upload-inner">
               <svg class="dashboard__upload-close" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                  <g clip-path="url(#clip0_3922_31073)">
                     <path d="M1 16C1 8.92893 1 5.3934 3.1967 3.1967C5.3934 1 8.92893 1 16 1C23.0711 1 26.6066 1 28.8033 3.1967C31 5.3934 31 8.92893 31 16C31 23.0711 31 26.6066 28.8033 28.8033C26.6066 31 23.0711 31 16 31C8.92893 31 5.3934 31 3.1967 28.8033C1 26.6066 1 23.0711 1 16Z" stroke="url(#paint0_linear_3922_31073)" stroke-width="1.2"/>
                     <path d="M11 21L16 16L21 11M21 21L11 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                  </g>
                  <defs>
                     <linearGradient id="paint0_linear_3922_31073" x1="1" y1="1" x2="16.1617" y2="37.2126" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#3B393B"/>
                        <stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
                     </linearGradient>
                     <clipPath id="clip0_3922_31073">
                        <rect width="32" height="32" fill="white"/>
                     </clipPath>
                  </defs>
               </svg>
               <h2 class="dashboard__upload-title">
                  <?php _e('Upload photo') ?>
               </h2>
               <label class="dashboard__upload-attach" id="upload-label" style="cursor:pointer">
                  <input type="file" class="dashboard__upload-attach-input" style="display: none;" onchange="previewImageUpload(event)">
                  <p class="dashboard__upload-attach-text">
                     <?php
                     if (wp_is_mobile()) {
                        echo __('Click on the circle to upload', 'your-text-domain');
                     } else {
                        echo __('Attach or Drop photo here', 'your-text-domain');
                     }
                     ?>
                  </p>
                  <img id="preview-image" src="" alt="" style="display: none; width:100%; height:100%;object-fit:cover;">
               </label>
               <p class="dashboard__upload-description">
                  <?php _e('250x250 Min size/ 5 MB Max');?>
               </p>
               <div class="dashboard__upload-buttons">
                  <button class="dashboard__upload-btn-cancel active">
                     <?php _e('Cancel') ?>
                  </button>
                  <button class="dashboard__upload-btn-change">
                     <?php _e('Change') ?>
                  </button>
                  <button class="dashboard__upload-btn-attach active">
                     <?php _e('Attach photo') ?>
                  </button>
                  <button class="dashboard__upload-btn-save">
                     <?php _e('Save photo') ?>
                  </button>
               </div>
            </div>
         </div>
         <h1 class="dashboard__title">
            Welcome Back, <?php echo $current_user->first_name ?>!
         </h1>
         <div class="dashboard__info info">
            <div class="info__user user">
               <div class="user__data">
                  <div class="user__box-data">
                     <div class="user__pic">
					 <?php 
                            $img = get_avatar($current_user->ID, 70, 'mysteryman', '', ['class' => 'user__img']);

                            echo $img;
                        ?>
                     </div>
                     <div class="user__personal">
                        <h2 class="user__name">
                           <?php echo $current_user->first_name . ' ' . $current_user->last_name ?>
                        </h2>
                        <p class="user__e-mail">
                           <?php echo $current_user->user_email ?>
                        </p>
                     </div>
                  </div>
                  <div class="user__btn-box">
                     <a href="#" class="user__photo-link">
                        Upload Photo
                     </a>
                     <div class="user__pick-avatar">
                        <a href="#" class="user__avatar-link">
                           Pick Avatar
                        </a>
                        
                        <?php if (have_rows('available_avatars', 'option')) : ?>
                           <div class="user__pick-avatar-inner">
                              <?php while (have_rows('available_avatars', 'option')) : the_row(); ?>
                                    <?php 
                                       $avatar = get_sub_field('avatar'); 
                                       if ($avatar && isset($avatar['url'])) : 
                                          $unique_id = uniqid('avatar_'); // Уникальный ID для радиокнопки
                                    ?>
                                       <label for="<?php echo $unique_id; ?>" class="user__pick-avatar-label">
                                          <input type="radio" id="<?php echo $unique_id; ?>" name="selected_avatar" value="<?php echo esc_url($avatar['url']); ?>" />
                                          <img src="<?php echo esc_url($avatar['url']); ?>" alt="<?php echo esc_attr($avatar['title']); ?>">
                                       </label>
                                    <?php endif; ?>
                              <?php endwhile; ?>
                              <div class="user__pick-avatar-figure">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="19" height="12" viewBox="0 0 19 12" fill="none">
                                    <path d="M16.193 10.7475H17.1747L16.5974 9.95353L10.1112 1.03146C9.59606 0.322847 8.59697 0.322847 8.08181 1.03146L1.59558 9.95353L1.01834 10.7475H2H16.193Z" fill="#1E1E1E" stroke="#2F2D2F"/>
                                 </svg>
                                 <div class="user__pick-avatar-line"></div>
                              </div>
                           </div>
                        <?php endif; ?>


                     </div>
                  </div>
               </div>
			   <?php 
// Get the winner's details from the custom post
$winner_post = get_posts([
    'post_type' => 'previous_winners',
    'meta_key' => '_winner_id',
    'meta_value' => get_current_user_id(),
    'posts_per_page' => 1,
]);

if ($winner_post) :
   $winner_post_id = $winner_post[0]->ID;
   $raffleId = get_post_meta($winner_post_id, '_raffle_id', true);
   $prize_name = get_the_title($raffleId);  // Assuming the raffle ID is the prize name
   $prize_value = get_post_meta($winner_post_id, '_prize_value', true);
   $entry_number = get_post_meta($winner_post_id, '_entry_number', true);
   $claim_status = get_post_meta($winner_post_id, '_status', true);  // Check if the prize has been claimed
   
    // If prize is claimed, do not show the widget or modal
    if (!$claim_status && get_post_meta($raffleId, '_goat_type', true) === 'minor') : 
        ?>
        <div class="user__prize prize">
            <!-- <h2 class="prize__title"><?php echo $prize_name; ?></h2> -->
            <div class="prize__box box-prize">
                <div class="box-prize__congratulation">
                    <div class="box-prize__pic">
                     <?php 
                        $image = get_post_thumbnail_id($raffleId);
                        echo wp_get_attachment_image($image, 'full', false, ['class' => 'box-prize__img']);
                     ?>
                    </div>
                    <p class="box-prize__text">
                        Congratulations, you have won the <?php echo $prize_name; ?>!
                    </p>
                </div>
                <div class="box-prize__claim">
                    <a class="box-prize__link-claim" data-toggle="modal" id="claimPrizeButton">
                        <?php _e('Claim your prize') ?>
                    </a>
                </div>
            </div>
        </div>

        <!-- Modal for Prize Claim -->
        <div class="modal modal-prize" id="claimPrizeModal" tabindex="-1" role="dialog" aria-labelledby="claimPrizeModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
						<h3><?php _e('Prize ') ?></h3>
						<div class="text">
							<p>
								<?php _e('Enter your prize details') ?>
							</p>
						</div>
                        <button type="button" class="close">
							<svg width="33" height="32" viewBox="0 0 33 32" fill="none" xmlns="http://www.w3.org/2000/svg">
									<g clip-path="url(#clip0_3884_31160)">
									<path d="M1.5 16C1.5 8.92893 1.5 5.3934 3.6967 3.1967C5.8934 1 9.42893 1 16.5 1C23.5711 1 27.1066 1 29.3033 3.1967C31.5 5.3934 31.5 8.92893 31.5 16C31.5 23.0711 31.5 26.6066 29.3033 28.8033C27.1066 31 23.5711 31 16.5 31C9.42893 31 5.8934 31 3.6967 28.8033C1.5 26.6066 1.5 23.0711 1.5 16Z" stroke="url(#paint0_linear_3884_31160)" stroke-width="1.2"/>
									<path d="M11.5 21L16.5 16L21.5 11M21.5 21L11.5 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
									</g>
									<defs>
									<linearGradient id="paint0_linear_3884_31160" x1="1.5" y1="1" x2="16.6617" y2="37.2126" gradientUnits="userSpaceOnUse">
									<stop stop-color="#3B393B"/>
									<stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
									</linearGradient>
									<clipPath id="clip0_3884_31160">
									<rect width="32" height="32" fill="white" transform="translate(0.5)"/>
									</clipPath>
									</defs>
								</svg>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="claimPrizeForm" method="POST">
                            <!-- <label for="first_name">First Name</label> -->
                            <input placeholder="First Name" type="text" id="first_name" name="first_name" required><br>
                            <!-- <label for="last_name">Last Name</label> -->
                            <input placeholder="Last Name" type="text" id="last_name" name="last_name" required><br>
                            <!-- <label for="phone">Phone Number</label> -->
                            <input placeholder="Phone" type="tel" id="phone" name="phone" required><br>
                            <!-- <label for="address">Address</label> -->
                            <input placeholder="Address" id="address" name="address" required></input><br>
                            <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('claim_prize_nonce') ?>">
                            <input type="hidden" name="prize_id" value="<?php echo $winner_post_id; ?>">
                            <button class="btn-sign" type="submit">
								<span class="text-span">
									<?php _e('Leave a request') ?>
								</span>
							</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>


            </div>
            <div class="info__status status">
               <div class="status__box-balance">
                  <div class="status__ballance ballance">
                     <div class="ballance__name">
                        <div class="ballance__pic-name">
                           <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/dashboard/g-dollar.png" alt="ballance_img" class="ballance__img-name">
                        </div>
                        <p class="ballance__text-name">
                           G-Cash Balance
                        </p>
                     </div>
                     <div class="ballance__qnty">
                        <p class="ballance__count">
                           G <?php 
                              if(get_user_meta($current_user->ID, '_points', true)) {
                                 echo get_user_meta($current_user->ID, '_points', true);
                              } else {
                                 echo '0';
                                 
                              }
                           ?>
                        </p>
                     </div>
                  </div>
                  <div class="status__entries entries">
                     <div class="entries__name">
                        <div class="entries__pic-name">
                           <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/dashboard/ticket.png" alt="entries_img" class="entries__img-name">
                        </div>
                        <p class="entries__text-name">
                           Entries Accumulated
                        </p>
                     </div>
                     <div class="entries__qnty">
                        <div class="entries__pic-qnty">
                           <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/dashboard/star.svg" alt="entries_img" class="entries__img-qnty">
                        </div>
                        <p class="entries__count">
							<?php echo get_user_meta($current_user->ID, '_raffles_entries', true) ?> entries
                        </p>
                     </div>
                  </div>
               </div>
               <?php
               if ($winner_post) :
               if (!$claim_status && get_post_meta($raffleId, '_goat_type', true) === 'minor') : 
        ?>
        <div class="user__prize prize user__prize--hidden">
            <!-- <h2 class="prize__title"><?php echo $prize_name; ?></h2> -->
            <div class="prize__box box-prize">
                <div class="box-prize__congratulation">
                    <div class="box-prize__pic">
                        <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/dashboard/giftbox.png" alt="prize_img" class="box-prize__img">
                    </div>
                    <p class="box-prize__text">
                        Congratulations, you have won the <?php echo $prize_name; ?>!
                    </p>
                </div>
                <div class="box-prize__claim">
                    <a class="box-prize__link-claim" data-toggle="modal" id="claimPrizeButton2">
                        <?php _e('Claim your prize') ?>
                    </a>
                </div>
            </div>
        </div>
        <script>
			document.addEventListener("DOMContentLoaded", function() {
    const claimPrizeButton = document.getElementById("claimPrizeButton")
    const claimPrizeButton2 = document.getElementById("claimPrizeButton2")
    const claimPrizeForm = document.getElementById("claimPrizeForm")

	const tempModal = document.querySelector('.modal-prize')
	const close = document.querySelector('.modal-prize .close')

	close.addEventListener('click', (e) => {
		e.preventDefault()

		tempModal.classList.remove('active')
	})

	tempModal.addEventListener('click', (e) => {
		if(e.target === e.currentTarget) {
			tempModal.classList.remove('active')
		}
	})

    // Open the modal when the 'Claim your prize' button is clicked
    claimPrizeButton.addEventListener("click", function(e) {
         e.preventDefault();

         // Display the modal
         const modal = document.getElementById("claimPrizeModal")
		   modal.classList.add('active')
    })

    claimPrizeButton2.addEventListener("click", function(e) {
         e.preventDefault();

         // Display the modal
         const modal = document.getElementById("claimPrizeModal")
		   modal.classList.add('active')
    })

	 // Get the AJAX URL from WordPress
	 const ajaxurl = window.ajaxurl || '<?php echo admin_url("admin-ajax.php"); ?>'; // Make sure it's available


    // Submit the claim form via AJAX
    claimPrizeForm.addEventListener("submit", function(e) {
        e.preventDefault();

        const formData = new FormData(claimPrizeForm);
        const prizeId = formData.get("prize_id");
        const nonce = formData.get("nonce");

        // Perform AJAX request to save the claimed prize
        fetch(ajaxurl, {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: new URLSearchParams({
                action: "claim_prize", // WordPress action hook
                prize_id: prizeId,
                first_name: formData.get("first_name"),
                last_name: formData.get("last_name"),
                phone: formData.get("phone"),
                address: formData.get("address"),
                nonce: nonce
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Handle success (close modal, show success message, etc.)
                alert("Prize claimed successfully!");
				const modal = document.getElementById("claimPrizeModal");
				modal.classList.remove('active')
				modal.remove()
				document.querySelector('.user__prize').remove()
            } else {
                // Handle failure
                alert("Failed to claim prize. Please try again.");
            }
        })
        .catch(error => {
            console.error("Error claiming prize:", error);
            alert("An error occurred. Please try again.");
        });
    });
});

		</script>
        <?php 
        endif;
      endif ?>
               <!-- <div class="status__vip-claim claim">
                  <h3 class="claim__title">
                     Upgrade your VIP Status!
                  </h3>
                  <p class="claim__subtitle">
                     Get more privileges and features with an enhanced VIP account.
                  </p>
                  <div class="claim__btn">
                     <a href="#" class="claim__link">
                        <p class="claim__text-link">
                           Boost Your Account
                        </p>
                        <img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/dashboard/arrow.svg" alt="arrow" class="claim__img-link">
                     </a>
                  </div>
               </div> -->
            </div>
         </div>
      </div>
   </div>
</section>
<?php if(get_user_meta($current_user->ID, '_created_during_checkout', true)) : ?>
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