<?php wp_nonce_field(plugin_basename(goat_raffles_url_main), 'goat_meta_nonce'); ?>

<div>
    <div class="form-row description text-editor">
        <label for="goat_meta_wysiwyg"><?php _e('Raffle description: ')?></label>
        <div class="wysiwyg-wrap" style="border: 1px solid #dcdcde; position: relative; overflow: hidden">
        <?php 
            $content = get_post_meta($post->ID, '_goat_raffle_description', true);

            $editor_id = 'goat_meta_wysiwyg';
            $settings = array(
                'textarea_name' => 'goat_raffle_description',
                'textarea_rows' => 6,
                'media_buttons' => false,
                'editor_css' => '<style>#goat_meta_wysiwyg_ifr{transform: translateX(-20px); width: calc(100% + 20px) !important;}#wp-goat_meta_wysiwyg-editor-container{border: none !important;}</style>',
                'teeny' => false,
                'tinymce' => array(
                    'plugins' => 'wordpress'
                )
            );
            wp_editor($content, $editor_id, $settings);
        ?>
        </div>
    </div>
    <div class="form-row">
    <?php 
        $bagdes = [
            'none',
            'hot',
            'epic',
            'rare',
            'coveted',
            'public',
            'vip'
        ];
        $bagdeValue = get_post_meta($post->ID, '_goat_badge', true);
    ?>
        <label for="goat_badge"><?php _e('Badge:') ?></label>
        <select name="goat_badge" id="goat_badge">
            <?php foreach ($bagdes as $bagde) : ?>
                <option value="<?php echo $bagde ?>" <?php echo ($bagde === $bagdeValue ? 'selected' : '') ?>><?php echo $bagde ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="form-row">
        <?php $publicValue = get_post_meta($post->ID, '_goat_is_public_raffle', true) ?>
        <label for="goat_is_public_raffle"><?php _e('Type:') ?></label>
        <select name="goat_is_public_raffle" id="goat_is_public_raffle">
            <option value="no" <?php echo ($publicValue === 'no' ? 'selected' : '') ?>><?php _e('VIP') ?></option>
            <option value="yes" <?php echo ($publicValue === 'yes' ? 'selected' : '') ?>><?php _e('Public') ?></option>
        </select>
    </div>
    <div class="form-row">
        <?php $type = get_post_meta($post->ID, '_goat_type', true) ?>
        <label for="goat_type"><?php _e('Type:') ?></label>
        <select name="goat_type" id="goat_type">
            <option value="major" <?php echo ($type === 'major' ? 'selected' : '') ?>><?php _e('Major') ?></option>
            <option value="minor" <?php echo ($type === 'minor' ? 'selected' : '') ?>><?php _e('Minor') ?></option>
        </select>
    </div>
    <?php 
        $startDate = get_post_meta($post->ID, '_goat_raffle_start_date', true);
        $endDate = get_post_meta($post->ID, '_goat_raffle_end_date', true);
        $valuedAt = get_post_meta($post->ID, '_goat_valued_at', true);
        $isAttached = get_post_meta($post->ID, '_goat_is_attached', true);
        $displayGlow = get_post_meta($post->ID, '_goat_display_glow', true);
        $colorPicker = get_post_meta($post->ID, '_goat_color_picker', true);
    ?>
    <div class="form-row">
        <label for="goat_is_attached"><?php _e('Is attached:')?></label>
        <input type="checkbox" <?php echo ($isAttached === 'on' ? 'checked' : '') ?> value="on" name="goat_is_attached" id="goat_is_attached">
    </div>

    <div class="form-row">
        <label for="goat_display_glow"><?php _e('Display glow?')?></label>
        <input type="checkbox" <?php echo ($displayGlow === 'on' ? 'checked' : '') ?> value="on" name="goat_display_glow" id="goat_display_glow">
    </div> 

    <div class="form-row">
        <label for="goat_color_picker"><?php _e('Glow picker:') ?></label>
        <input style="width: 30px" type="color" id="goat_color_picker" name="goat_color_picker" value="<?php echo $colorPicker ?>">
    </div>


    <div class="form-row">
        <label for="goat_raffle_start_date"><?php _e('Start date:') ?></label>
        <input type="datetime-local" <?php echo (!empty(get_post_meta($post->ID, '_goat_is_winner_selected', true)) ? 'disabled' : '') ?> name="goat_raffle_start_date" id="goat_raffle_start_date" value="<?php echo $startDate ?>">
    </div>
    <div class="form-row">
        <label for="goat_raffle_end_date"><?php _e('End date:') ?></label>
        <input type="datetime-local" <?php echo (!empty(get_post_meta($post->ID, '_goat_is_winner_selected', true)) ? 'disabled' : '') ?> name="goat_raffle_end_date" id="goat_raffle_end_date" value="<?php echo $endDate ?>">
    </div>
    <div class="form-row">
        <label for="goat_valued_at"><?php _e('Valued at:')?></label>
        <input type="text" name="goat_valued_at" id="goat_valued_at" value="<?php echo $valuedAt ?>">
    </div>
    <div class="form-row">
        <label for="goat_licences"><?php _e('Licences: ')?></label>
        <input type="text" name="goat_licences" id="goat_licences" value="<?php echo get_post_meta($post->ID, '_goat_licences', true); ?>">
    </div>
    <?php if(get_post_meta($post->ID, '_server_seed', true)) : ?>
        <div class="form-row">
            <?php
                $label = (!empty(get_post_meta($post->ID, '_goat_is_winner_selected', true)) ? 'Revealed server seed:' : 'Server seed:');
            ?>
            <label for="server_seed"><?php _e($label) ?></label>
            <?php 
                $seed = get_post_meta($post->ID, '_server_seed', true);
                // echo $seed;
                if(empty(get_post_meta($post->ID, '_goat_is_winner_selected', true))){
                    $seed = hash('sha256', $seed);
                }
            ?>
            <input type="text" id="server_seed" disabled value="<?php echo $seed ?>">
        </div>
    <?php endif ?>

    <?php if(get_post_meta($post->ID, '_client_seed_prefix', true)) : ?>
        <div class="form-row">
            <label for="client_seed_prefix"><?php _e('Client seed prefix:') ?></label>
            <input type="text" id="client_seed_prefix" disabled value="<?php echo get_post_meta($post->ID, '_client_seed_prefix', true) ?>">
        </div>
    <?php endif ?>

    <?php if(get_post_meta($post->ID, '_nonce', true)) : ?>
        <div class="form-row">
            <label for="nonce"><?php _e('Nonce:') ?></label>
            <input type="text" id="nonce" disabled value="<?php echo get_post_meta($post->ID, '_nonce', true) ?>">
        </div>
    <?php endif ?>


    

    <?php if($publicValue === 'yes') : ?>
        <div class="form-row">
            <?php
                $selected_products = get_post_meta($post->ID, '_goat_raffle_products', true);
                $selected_products = is_array($selected_products) ? $selected_products : array();
        
                // Query WooCommerce products
                $args = array(
                    'post_type' => 'product',
                    'posts_per_page' => -1,
                    'post_status' => 'publish'
                );
                $products = get_posts($args);
        
                echo '<select multiple="multiple" name="goat_raffle_products[]" style="width: 100%;">';
                foreach ($products as $product) {
                        $productObj = wc_get_product($product->ID);
                        if($productObj->get_type() === 'simple') {
                            echo '<option value="' . esc_attr($product->ID) . '" ' . (in_array($product->ID, $selected_products) ? 'selected="selected"' : '') . '>' . esc_html($product->post_title) . '</option>';
                        }
                }
                echo '</select>';
        
            ?>
        </div>
    <?php endif ?>
    <div class="form-row repeater">
<?php
$spec_data = get_post_meta($post->ID, '_custom_spec_fields', true);

echo '<div id="spec-fields-container">';
echo '<h2>Speciments</h2>';
if (!empty($spec_data)) {
    foreach ($spec_data as $index => $field) {
        echo '<div class="spec-field">';
        echo '<label>Name:</label>';
        echo '<input type="text" name="custom_spec_fields['.$index.'][field1]" value="'.esc_attr($field['field1']).'"/>';
        echo '<label>Value:</label>';
        echo '<input type="text" name="custom_spec_fields['.$index.'][field2]" value="'.esc_attr($field['field2']).'"/>';
        echo '<a href="#" class="remove-spec-field">Remove</a>';
        echo '</div>';
    }
} else {
    echo '<div class="spec-field">';
    echo '<label>Name:</label>';
    echo '<input type="text" name="custom_spec_fields[0][field1]" />';
    echo '<label>Value:</label>';
    echo '<input type="text" name="custom_spec_fields[0][field2]" />';
    echo '<a href="#" class="remove-spec-field">Remove</a>';
    echo '</div>';
}

echo '</div>';
echo '<a href="#" id="add-spec-field">Add New Field</a>';

?>
<script>
    jQuery(document).ready(function($){
        var fieldIndex = <?php echo !empty($spec_data) ? count($spec_data) : 1; ?>;

        $('#add-spec-field').click(function(e) {
            e.preventDefault();

            var newField = '<div class="spec-field">' +
                           '<label>Name:</label>' +
                           '<input type="text" name="custom_spec_fields['+fieldIndex+'][field1]" />' +
                           '<label>Value:</label>' +
                           '<input type="text" name="custom_spec_fields['+fieldIndex+'][field2]" />' +
                           '<a href="#" class="remove-spec-field">Remove</a>' +
                           '</div>';
                           
            $('#spec-fields-container').append(newField);
            fieldIndex++;
        });

        $(document).on('click', '.remove-spec-field', function(e) {
            e.preventDefault();
            $(this).parent('.spec-field').remove();
        });
    });
</script>
</div>
<div class="form-row repeater">
<?php
$devices_data = get_post_meta($post->ID, '_custom_devices_fields', true);

echo '<div id="devices-fields-container">';
echo '<h2>Devices</h2>';
if (!empty($devices_data)) {
    foreach ($devices_data as $index => $field) {
        echo '<div class="devices-field">';
        echo '<label>Name:</label>';
        echo '<input type="text" name="custom_devices_fields['.$index.'][field1]" value="'.esc_attr($field['field1']).'"/>';
        echo '<label>Value:</label>';
        echo '<input type="text" name="custom_devices_fields['.$index.'][field2]" value="'.esc_attr($field['field2']).'"/>';
        echo '<a href="#" class="remove-devices-field">Remove</a>';
        echo '</div>';
    }
} else {
    echo '<div class="devices-field">';
    echo '<label>Name:</label>';
    echo '<input type="text" name="custom_devices_fields[0][field1]" />';
    echo '<label>Value:</label>';
    echo '<input type="text" name="custom_devices_fields[0][field2]" />';
    echo '<a href="#" class="remove-devices-field">Remove</a>';
    echo '</div>';
}

echo '</div>';
echo '<a href="#" id="add-devices-field">Add New Field</a>';

?>
<script>
    jQuery(document).ready(function($){
        var fieldIndex = <?php echo !empty($devices_data) ? count($devices_data) : 1; ?>;

        $('#add-devices-field').click(function(e) {
            e.preventDefault();

            var newField = '<div class="devices-field">' +
                           '<label>Name:</label>' +
                           '<input type="text" name="custom_devices_fields['+fieldIndex+'][field1]" />'  +
                           '<label>Value:</label>' +
                           '<input type="text" name="custom_devices_fields['+fieldIndex+'][field2]" />' +
                           '<a href="#" class="remove-devices-field">Remove</a>' +
                           '</div>';
                           
            $('#devices-fields-container').append(newField);
            fieldIndex++;
        });

        $(document).on('click', '.remove-devices-field', function(e) {
            e.preventDefault();
            $(this).parent('.devices-field').remove();
        });
    });
</script>
    </div>
</div>