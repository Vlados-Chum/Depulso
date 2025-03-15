<?php
	$this_id='gt_b2_'.$args['wmns_flax_counter'];
    // $ptm = get_sub_field('pt_m');
    // $pbm = get_sub_field('pb_m');
    // $pt = get_sub_field('pt');
    // $pb = get_sub_field('pb');
    // $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    // $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';

    $ptm = get_sub_field('pt_m') ? get_sub_field('pt_m') : '0';
    $pbm = get_sub_field('pb_m') ? get_sub_field('pb_m') : '0';
    $pt = get_sub_field('pt') ? get_sub_field('pt') : '60';
    $pb = get_sub_field('pb') ? get_sub_field('pb') : '0';

    $mStyle = 'style="padding-top:' . esc_attr($ptm) . 'px; padding-bottom:' . esc_attr($pbm) . 'px;"';
    $dStyle = 'style="padding-top:' . esc_attr($pt) . 'px; padding-bottom:' . esc_attr($pb) . 'px;"';
    
?>

<section id="<?php echo $this_id ?>" class="gt_b2" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container gt_b2__container">
        <div class="gt_b2__inner">
            <!-- <div class="gt_b2__decor"  style="background-image: url(<?php echo get_template_directory_uri() ?>/assets/img/lined_bg.svg)"></div> -->
            <!-- <div class="gt_b2__mobile-circle"></div> -->
            <?php
                $image_1 = get_sub_field('image_1');
                $image_2 = get_sub_field('image_2');
                $image_mobile = get_sub_field('image_mobile');

                echo wp_get_attachment_image($image_1, 'full', [], ['class' => 'gt_b2__img gt_b2__img_1']);
                echo wp_get_attachment_image($image_2, 'full', [], ['class' => 'gt_b2__img gt_b2__img_2']);
                echo wp_get_attachment_image($image_mobile, 'full', [], ['class' => 'gt_b2__mob-img']);
            ?>
            <div class="gt_b2__content">
                <?php 
                    get_template_part('template_part/flexible/flexible', 'title', [
                        'tag' => get_sub_field('title_tag'),
                        'title' => get_sub_field('title'),
                        'class' => 'gt_b2__title h2'
                    ]);
                ?>
                <div class="text">
                    <?php the_sub_field('text') ?>
                </div>
                <?php if(have_rows('list')) : ?>
                    <div class="gt_b2__list gt_b2__list_desktop">
                        <?php while(have_rows('list')) : the_row();
                            $title = get_sub_field('title');
                            
                            if(get_sub_field('data_format')) {
                                switch(get_sub_field('data_format')) {
                                    case 'draws';
                                    $query = new WP_Query([
                                        'post_type' => 'goat_raffles',
                                        'posts_per_page'
                                    ]);
                                    $title = intval($title) + $query->found_posts;
                                    wp_reset_postdata();

                                    break;

                                    case 'values in prizers';
                                    $money = 0;
                                    $query = new WP_Query([
                                        'post_type' => 'goat_raffles',
                                        'posts_per_page'
                                    ]);
                                    if($query->have_posts()) {
                                        while($query->have_posts()) {
                                            $query->the_post();

                                            if(!empty(get_post_meta(get_the_ID(), '_goat_is_winner_selected', true))) {
                                                $money += intval(get_post_meta(get_the_ID(), '_goat_valued_at', true));
                                            }

                                        }
                                    }
                                    wp_reset_postdata();
                                    $title = intval($title) + $money;
                                    break;

                                    case 'Winners';
                                    $query = new WP_Query([
                                        'post_type' => 'previous_winners',
                                        'posts_per_page'
                                    ]);
                                    $title = intval($title) + $query->found_posts;
                                    wp_reset_postdata();

                                    break;
                                }
                            }
                        ?>
                            <div class="gt_b2__item">
                                <?php
                                    get_template_part('template_part/flexible/flexible', 'title', [
                                        'tag' => 'h3',
                                        'title' =>  '<span data-num="' . $title . '" class="h2">' . get_sub_field('title') . '</span>' . get_sub_field('text'),
                                        'class' => 'gt_b2__title'
                                    ]);
                                ?>
                            </div>
                        <?php endwhile; wp_reset_postdata() ?>
                    </div>
                <?php endif ?>
            </div>
        </div>

        <?php if(have_rows('list')) : ?>
                    <div class="gt_b2__list gt_b2__list_mobile">
                        <?php while(have_rows('list')) : the_row();
                            $title = get_sub_field('title');
                            
                            if(get_sub_field('data_format')) {
                                switch(get_sub_field('data_format')) {
                                    case 'draws';
                                    $query = new WP_Query([
                                        'post_type' => 'goat_raffles',
                                        'posts_per_page'
                                    ]);
                                    $title = intval($title) + $query->found_posts;
                                    wp_reset_postdata();

                                    break;

                                    case 'values in prizers';
                                    $money = 0;
                                    $query = new WP_Query([
                                        'post_type' => 'goat_raffles',
                                        'posts_per_page'
                                    ]);
                                    if($query->have_posts()) {
                                        while($query->have_posts()) {
                                            $query->the_post();

                                            if(!empty(get_post_meta(get_the_ID(), '_goat_is_winner_selected', true))) {
                                                $money += intval(get_post_meta(get_the_ID(), '_goat_valued_at', true));
                                            }

                                        }
                                    }
                                    wp_reset_postdata();
                                    $title = intval($title) + $money;
                                    break;

                                    case 'Winners';
                                    $query = new WP_Query([
                                        'post_type' => 'previous_winners',
                                        'posts_per_page'
                                    ]);
                                    $title = intval($title) + $query->found_posts;
                                    wp_reset_postdata();

                                    break;
                                }
                            }
                        ?>
                            <div class="gt_b2__item">
                                <?php
                                    get_template_part('template_part/flexible/flexible', 'title', [
                                        'tag' => 'h3',
                                        'title' =>  '<span data-num="' . $title . '" class="h2">' . get_sub_field('title') . '</span>' . get_sub_field('text'),
                                        'class' => 'gt_b2__title'
                                    ]);
                                ?>
                            </div>
                        <?php endwhile; wp_reset_postdata() ?>
                    </div>
                <?php endif ?>
    </div>
</section>
