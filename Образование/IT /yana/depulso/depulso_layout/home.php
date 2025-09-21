<?php get_header(); ?>

<section class="blog-posts">
    <div class="blog-posts__container">
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article class="blog-posts__post post">
                    <h2 class="post__title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <div class="post__meta">
                        <span><?php the_time('F j, Y'); ?></span>
                        <span><?php the_author(); ?></span>
                    </div>
                    <div class="post__excerpt">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>

            <!-- Пагинация -->
            <div class="blog-posts__pagination">
                <?php
                echo paginate_links([
                    'prev_text' => __('« Previous'),
                    'next_text' => __('Next »'),
                ]);
                ?>
            </div>   
        <?php else : ?>
            <p><?php _e('No posts found.', 'your-theme'); ?></p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
