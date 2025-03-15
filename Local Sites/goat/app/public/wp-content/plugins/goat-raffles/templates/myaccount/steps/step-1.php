<div class="goat-membership-modal__password">

    <h3><?php the_field('step1_title', 'option') ?></h3>
    
    <div class="goat-membership-modal__password-input">
        <input type="password" placeholder="Your password">
    </div>
    <p class="error no-input"></p>
    <button data-anim-size="163" class="goat-membership-modal__password-btn btn-sign anim-btn" type="submit">
        <span class="text-span">
            <?php the_field('step1_button', 'option') ?>
        </span>
    </button>
</div>