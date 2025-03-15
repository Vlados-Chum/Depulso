<?php
get_header();

if ( have_posts() ) :
    if ( 'product' === get_query_var( 'post_type' ) ) {
        wc_get_template_part( 'archive-product' ); 
    } else {
        while ( have_posts() ) : the_post();
            get_template_part( 'template-parts/content', 'search' );
        endwhile;
    }
else :
    get_template_part( 'template-parts/content', 'none' );
endif;

get_footer();
?>
