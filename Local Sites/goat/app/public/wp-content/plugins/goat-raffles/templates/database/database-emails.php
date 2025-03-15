<div class="wrap">
            <h1>Custom Email Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('custom_emails_group');
                do_settings_sections('custom_emails_group');

                foreach ($emails as $key => $label) {
                    ?>
                    <h2><?php echo $label; ?></h2>
                    <?php
                    wp_editor(get_option("custom_email_{$key}_content"), "custom_email_{$key}_content");
                }
            submit_button();
        ?>
    </form>
</div>