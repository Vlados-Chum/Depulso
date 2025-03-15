<?php if (isset($_GET['product-id'])) :  ?>
    <div class="goat-membership-modal__postpurchase">
        <h3><?php the_field('step6_title_1', 'option') ?></h3>
        <h4><?php the_field('step6_title_2', 'option') ?></h4>
        <p class="goat-membership-modal__postpurchase no-input">
            <?php

            $productId = $_GET['product-id'];

            $product = wc_get_product($productId);
            echo '<span style="display: inline-block; margin-right: 4px; text-decoration: line-through">' . wc_price($product->get_price()) . '</span>';
            echo wc_price($product->get_price() / 2);
        ?></p>
        <div class="goat-membership-modal__offer-btns">
            <button data-sale="half" data-id="<?php echo $_GET['product-id'] ?>" class="goat-product__select" id="goat-membership-additional"><?php the_field('step6_button_1', 'option') ?></button>
            <button id="goat-membership-postpurchase-cancel"><?php the_field('step6_button_2', 'option') ?></button>
        </div>
    </div>
<?php endif ?>