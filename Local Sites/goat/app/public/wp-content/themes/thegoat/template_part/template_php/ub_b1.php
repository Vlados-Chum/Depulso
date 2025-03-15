<?php
$this_id = 'ub_b1_' . $args['wmns_flax_counter'];
$ptm = get_sub_field('ptm');
$pt = get_sub_field('pt');
$pbm = get_sub_field('pbm');
$pb = get_sub_field('pb');
$mtm = get_sub_field('mtm');
$mt = get_sub_field('mt');
$mbm = get_sub_field('mbm');
$mb = get_sub_field('mb');
$heading = get_sub_field('heading');
$mStyle = 'style="padding-top:' . $ptm . 'px;padding-bottom:' . $pbm . 'px;margin-top:' . $mtm . 'px;margin-bottom:' . $mbm . 'px;"';
$dStyle = 'style="padding-top:' . $pt . 'px;padding-bottom:' . $pb . 'px;margin-top:' . $mt . 'px;margin-bottom:' . $mb . 'px;"';
$badgeValue = get_sub_field('_goat_badge');
?>

<section id="<?php echo $this_id ?>" class="hot-products" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container">
        <div class="partners__inner">
            <?php if (get_sub_field('title')) : ?>
                <h2 class="title">
                    <?php echo get_sub_field('title') ?>
                </h2>
            <?php endif ?>
            <div class="swiper hot-products__inner">
                <ul class="swiper-wrapper">
                <?php
                    $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => 5,
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'product_tag',
                                'field' => 'slug',
                                'terms' => 'hot',
                                'operator' => 'IN'
                            )
                        )
                    );
                    $query = new WP_Query($args);
                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                        global $product;
                    ?>
                    <li class="swiper-slide">
                        <a href="<?php the_permalink(); ?>" class="img-wrapper">
                            <?php echo get_the_post_thumbnail($post->ID, 'medium'); ?>
                        </a>
                        <h3 class="title-product"><?php the_title(); ?></h3>
                        <p class="price"><?php echo $product->get_price_html(); ?></p>
                        <a class="btn" href="<?php the_permalink(); ?>">Buy now</a>
                        <?php
                        $imagePath = get_template_directory_uri() . '/assets/img/';

                        if (!empty($badgeValue) && $badgeValue !== 'none') : ?>
                            <div class="badge <?php echo esc_attr($badgeValue); ?>">
                                <?php if (in_array($badgeValue, ['vip', 'hot', 'epic', 'rare', 'coveted', 'public'])) : ?>
                                    <img src="<?php echo esc_url($imagePath . $badgeValue . '-icon.svg'); ?>" alt="<?php echo esc_attr($badgeValue); ?> badge">
                                <?php endif; ?>
                                <span><?php echo esc_html($badgeValue); ?></span>
                            </div>
                        <?php else : ?>
                            <div class="badge none" style="display:none;">
                                <span></span>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php  endwhile;
                    endif;
                    wp_reset_postdata();
                ?>
                </ul>
                <div class="swiper-pagination"></div>
            </div>
        </div>
</section>