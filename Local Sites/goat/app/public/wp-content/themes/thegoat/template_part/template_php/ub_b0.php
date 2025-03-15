<?php
$this_id = 'ub_b0_' . $args['wmns_flax_counter'];
$background_img =  get_sub_field('background_image');
?>

<section id="<?php echo $this_id ?>" class="hero">
    <div class="container">
        <div class="hero__inner">
            <div class="hero__left-box">
                <?php if (get_sub_field('categories_title')) : ?>
                    <h3><?php echo get_sub_field('categories_title'); ?></h3>
                    <div class="hero__category-box">
                        <?php display_product_categories_with_subcategories(); ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="hero__right-box">
                <div class="hero__banner">
                    <?php $image = get_sub_field('banner_image');
                    if ($image) : ?>
                        <img src="<?php echo esc_url($image['url']) ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="">
                    <?php endif; ?>
                    <?php if (get_sub_field('banner_text')) : ?>
                        <?php echo get_sub_field('banner_text'); ?>
                    <?php endif; ?>
                </div>
                <div class="hero__slider">
                    <div class="swiper main-slider">
                        <ul class="swiper-wrapper">
                            <?php if (have_rows('list_slide')) : ?>
                                <?php while (have_rows('list_slide')) : the_row();
                                    $slide_background = get_sub_field('item_image');
                                ?>
                                    <li class="swiper-slide" style="background-image: url('<?php echo $slide_background['url']; ?>')">
                                        <?php
                                        $title = get_sub_field('item_title');
                                        $subtitle = get_sub_field('item_subtitle');
                                        $btn_link = get_sub_field('button_link');
                                        $btn_text = get_sub_field('button_text')
                                        ?>
                                        <div class="hero__slider-content">
                                            <?php if ($title) : ?>
                                                <h1><?php echo $title; ?></h1>
                                            <?php endif; ?>

                                            <?php if ($subtitle) : ?>
                                                <p><?php echo $subtitle; ?></P>
                                            <?php endif; ?>

                                            <a <?php if ($btn_link) : ?> href="<?php echo $btn_link; ?>" <?php endif; ?> target="_blank" class="btn">
                                                <?php echo $btn_text; ?>
                                                <svg class="arrow-btn" xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 23 23" fill="none">
                                                    <path d="M10.125 8.75L12.875 11.5L10.125 14.25" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M2.33325 11.5C2.33325 7.17879 2.33325 5.01818 3.67568 3.67576C5.01811 2.33333 7.17871 2.33333 11.4999 2.33333C15.8211 2.33333 17.9817 2.33333 19.3242 3.67576C20.6666 5.01818 20.6666 7.17879 20.6666 11.5C20.6666 15.8212 20.6666 17.9818 19.3242 19.3242C17.9817 20.6667 15.8211 20.6667 11.4999 20.6667C7.17871 20.6667 5.01811 20.6667 3.67568 19.3242C2.33325 17.9818 2.33325 15.8212 2.33325 11.5Z" stroke="#121012" stroke-width="1.5" />
                                                </svg>
                                            </a>
                                        </div>

                                    </li>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </ul>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
                <div class="hero__promotional">
                    <?php if (have_rows('promotional_items')) :
                        $i = 1; ?>
                        <div class="hero__promotional-container">
                            <?php while (have_rows('promotional_items')) : the_row(); ?>
                            <?php
                                $promotional_image = get_sub_field('promotional_image');
                                $promotional_title = get_sub_field('promotional_title');
                                $promotional_link = get_sub_field('promotional_link');
                                $promotional_color = get_sub_field('promotional_color');
                                $rgb = '';
                                if(!empty($promotional_color)) {
                                    $rgb = $promotional_color['red'] . ',' . $promotional_color['green'] . ',' . $promotional_color['blue'];
                                }
                            ?>
                                <a href="<?php echo esc_url($promotional_link); ?>" class="hero__promotional-card" style="--rgb: <?php echo $rgb ?>">
                                    <!-- <img class="card-bg" src="<?php //echo get_template_directory_uri() . '/assets/img/promo-card-bg-' . $i++ . '.svg'; ?>" alt="blure background"> -->
                                    <div class="card-thumbnail">
                                        <?php echo wp_get_attachment_image($promotional_image, 'medium'); ?>
                                    </div>
                                    <?php if ($promotional_title) : ?>
                                        <h3><?php echo esc_html($promotional_title); ?></h3>
                                    <?php endif; ?>
                                </a>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                    <div class="overlay hero__promotional-container"></div>
                </div>
            </div>
        </div>
    </div>
</section>