<div class="goat-fields-editor">
    <form action='options.php' method='post'>
        <div class="goat-fields-header">
            <h3><?php _e('Remember to save') ?></h3>
            <?php submit_button() ?>
        </div>
        <?php
            settings_fields('checkoutFieldsEditor');
            do_settings_sections('checkoutFieldsEditor');
        ?>
    </form>
</div>

<style>
    .goat-fields-editor .checkout-fields-editor-item {
        opacity: 0.4;
    }
    .goat-fields-editor .checkout-fields-editor-item.active {
        opacity: 1;
    }

    .goat-fields-editor {
        padding-top: 80px;
    }

    .goat-fields-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: fixed;
        top: 33px;
        z-index: 101;
        right: 0;
        width: calc(100% - 200px);
        background: #fff;
        padding: 20px;
    }

    .goat-fields-header > * {
        margin: 0 !important;
        padding: 0 !important;
    }

    body.goat-database_page_goat_checkout_fields .notice {
        display: none;
    }

</style>