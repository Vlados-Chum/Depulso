<?php
  get_header();
?>

	<section class="error-page">
		<div class="container">
			<div class="error-box">
				<h1 class="h1 section-title">404</h1>
				<div class="error-frame">
					<h4 class="h4">
						<?php _e('oops.. looks like you are lost') ?>
					</h4>
					<a href="<?php echo get_home_url() ?>" class="error-button">
						<p id="text" class="error-button__text">
							<?php _e('Go home') ?>
						</p>
						<img src="<?php echo get_template_directory_uri() ?>/assets/img/partners_img/chevron.svg" alt="chevron" class="error-button__img">
					</a>
				</div>
			</div>
		</div>
	</section>

<?php
  get_footer();
?>