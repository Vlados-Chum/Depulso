<div class="wrap">
    <h1>Custom SMS Settings</h1>
    <form method="post" action="options.php">
        <?php
            settings_fields('custom_sms_group');
            do_settings_sections('custom_sms_group');
        ?>

        <label for="accountSid">AccountSid:</label>
        <input type="password" id="accountSid" name="accountSid" value="<?php echo get_option('accountSid') ?>">

        <label for="auth_token">Auth token:</label>
        <input type="password" id="auth_token" name="auth_token" value="<?php echo get_option('auth_token') ?>">

        <?php
            submit_button();
        ?>
    </form>
</div>