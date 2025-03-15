<div class="goat-membership-modal__feedback">
    <h3><?php _e('Your feedback') ?></h3>
    <?php if(have_rows('reasons', 'option')) : ?>
        <select id="feedback-select">
            <option value="" disabled selected class="placeholder-option">Choose a reason</option>
            <?php while(have_rows('reasons', 'option')) : the_row() ?>
                <option value="<?php the_sub_field('text') ?>"><?php the_sub_field('text') ?></option>
            <?php endwhile ?>
        </select>
    <?php endif ?>
    <textarea id="feedback-field" placeholder="Enter your feedback..."></textarea>
    <button id="goat-membership-feedback" data-anim-size="163" class="btn-sign anim-btn"><span><?php the_field('step8_button', 'option') ?></span></button>
</div>