<?php
    $this_id = 'fb_b3_' . $args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:' . $ptm . 'px;padding-bottom:' . $pbm . 'px;"';
    $dStyle = 'style="padding-top:' . $pt . 'px;padding-bottom:' . $pb . 'px;"';

?>

<section id="<?php echo $this_id; ?>" class="fb_b3" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="fb_b3__container">
        <div class="fb_b3__head head">
            <h2 class="fb_b3__title title">
                <?php echo get_sub_field('title'); ?>
            </h2>
            <h3 class="fb_b3__subtitle subtitle">
                <?php echo get_sub_field('subtitle'); ?>
            </h3>
        </div>
        <div class="fb_b3__body">
                <?php if (have_rows('article')) : ?>
                    <?php while (have_rows('article')) : the_row(); ?>
                        <?php 
                            $article_title = get_sub_field('article_title');
                            $article_text = get_sub_field('article_text');
                            $article_link = get_sub_field('article_link');
                        ?>
                        <article class="fb_b3__card card">
                            <h3 class="card__title">
                                <?php echo $article_title; ?>
                            </h3>
                            <p class="card__text">
                                <?php echo $article_text; ?>
                            </p>
                            <a href="<?php echo $article_link['url']; ?>" class="card__link">
                                <?php echo $article_link['title']; ?>
                            </a>
                            <div class="card__triangle"></div>
                        </article>
                    <?php endwhile; ?>
                <?php endif; ?>
        </div>
    </div>
</section>
