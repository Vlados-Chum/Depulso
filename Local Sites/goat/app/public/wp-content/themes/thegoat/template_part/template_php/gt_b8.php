<?php
	$this_id='gt_b8_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';
?>

<section id="<?php echo $this_id ?>" class="gt_b8" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div class="container gt_b8__container">
        <?php 
            // title
            get_template_part('template_part/flexible/flexible', 'title', [
                'tag' => get_sub_field('title_tag'),
                'title' => get_sub_field('title'),
                'class' => 'gt_b8__title h2'
            ]);
        ?>
        <div class="gt_b8__text">
            <?php the_sub_field('text') ?>
        </div>
        
            <div class="gt_b8__video">
                <?php 
                    $img = get_sub_field('preview');
                    $videoFile = get_sub_field('video_file');
                    $video = get_sub_field('video');
    
                    if(get_sub_field('use_iframe')) : 
                        echo $video;
                    else : ?>
                    <video poster="<?php echo wp_get_attachment_url($img, 'full') ?>" src="<?php echo $videoFile ?>"></video>
                    <button class="gt_b8__video-btn">
                        <svg width="42" height="42" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M35.715 16.367C39.4283 18.3863 39.4283 23.6137 35.715 25.633L13.2941 37.8254C9.68512 39.788 5.25 37.2336 5.25 33.1924L5.25 8.80757C5.25 4.76644 9.68511 2.21204 13.2941 4.17458L35.715 16.367Z" fill="white"/>
                        </svg>
                    </button>
                <?php endif?>
            </div>
    </div>
</section>