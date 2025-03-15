<?php get_header() ?>

<?php if(get_the_content() && !is_woocommerce_page()) : ?>
	<section class="text-page text">
		<div class="container">
			<h1 class="h1"><?php the_title()?></h1>
			<?php the_content() ?>
		</div>
	</section>
<?php elseif(is_woocommerce_page()) : ?>
  <?php the_content() ?>
<?php endif ?>

<?php get_footer() ?>