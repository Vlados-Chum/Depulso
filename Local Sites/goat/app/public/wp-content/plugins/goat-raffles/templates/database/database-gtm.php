<div class="wrap">
    <h1>Custom GTM Settings</h1>
    <form method="post" action="options.php">
        <?php
            settings_fields('custom_gtm_group');
            do_settings_sections('custom_gtm_group');
        ?>

        <div class="form-row">
            <label for="gtm_head">GTM head:</label>
            <textarea type="password" id="gtm_head" name="gtm_head"><?php echo esc_html(get_option('gtm_head')) ?></textarea>
        </div>

        <div class="form-row">
            <label for="gtm_body">GTM body:</label>
            <textarea id="gtm_body" name="gtm_body"><?php echo esc_html(get_option('gtm_body')) ?></textarea>
        </div>

        <?php
            submit_button();
        ?>
    </form>
</div>