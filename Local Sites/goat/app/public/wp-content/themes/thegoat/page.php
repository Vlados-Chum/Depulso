<?php 
	get_header();
	$logged_class = is_user_logged_in() ? 'logged' : 'unlogged';
?>

<div class="container page-container">

	<?php if ( !WC()->cart->is_empty() ) {
		echo '<h1 class="page-title">' . get_the_title() . '</h1>';
	} ?>
	<div class="page-content <?php echo $logged_class; ?>">
		<?php the_content(); ?>
	</div>
	
</div>


<?php get_footer(); ?>
