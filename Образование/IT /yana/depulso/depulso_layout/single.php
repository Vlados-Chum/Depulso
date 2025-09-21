<?php get_header(); ?>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

<section class="single-post">
    <div class="single-post__container">
        <h1 class="single-post__title"><?php the_title(); ?></h1>
        <div class="single-post__meta">
            <span class="single-post__date"><?php the_date(); ?></span>
            <span class="single-post__author"><?php the_author(); ?></span>
        </div>
        <div class="single-post__content">
            <?php the_content(); ?>
        </div>
    </div>
</section>

<?php endwhile; else: ?>
<p><?php _e('Sorry, no posts matched your criteria.', 'yourtheme'); ?></p>
<?php endif; ?>

<?php get_footer(); ?>
