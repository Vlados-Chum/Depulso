jQuery(document).ready(function($) {
    $('.quantity-selector').on('click', '.quantity-btn', function() {
        var $input = $(this).closest('.quantity-selector').find('.input-qty');
        var currentQuantity = parseInt($input.val(), 10);
        var maxQuantity = parseInt($input.attr('max'), 10);
        var minQuantity = parseInt($input.attr('min'), 10);

        // Додаткові перевірки
        if (isNaN(currentQuantity)) {
            currentQuantity = minQuantity; // Якщо поточна кількість не числова, встановлюємо мінімум
        }

        if (isNaN(maxQuantity)) {
            maxQuantity = 9999; // Встановлюємо велике значення, якщо max не задано
        }

        if (isNaN(minQuantity)) {
            minQuantity = 0; // Встановлюємо мінімум, якщо min не задано
        }

        // Збільшення або зменшення кількості
        if ($(this).hasClass('quantity-minus') && currentQuantity > minQuantity) {
            $input.val(currentQuantity - 1);
        } else if ($(this).hasClass('quantity-plus') && currentQuantity < maxQuantity) {
            $input.val(currentQuantity + 1);
        }

        var updatedQuantity = $input.val();
        var cartItemKey = $input.data('cart-item-key');

        var data = {
            action: 'update_cart_item_quantity',
            cart_item_key: cartItemKey,
            quantity: updatedQuantity,
            nonce: cart_params.nonce,
        };

        $.post(cart_params.ajax_url, data, function(response) {
            if (response.success) {
                location.reload();
                // $('.woocommerce-Price-amount amount')
                // $('.cart-total').html(response.data.new_cart_total);

                // $('body').trigger('updated_cart_totals');
            }
        });
    });
});
