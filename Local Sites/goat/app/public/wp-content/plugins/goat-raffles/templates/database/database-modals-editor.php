<div class="goat-modals-editor">
    <form method="post" action="options.php">
        <?php settings_fields('modal_fields_editor_section'); ?>
        <?php do_settings_sections('modal_fields_editor_section'); ?>
        <?php for ($i = 1; $i < 10; $i++) : ?>
            <?php
            // Extract user information
            extract(['user' => wp_get_current_user()]);

            // Define file path
            $file_path = realpath(dirname(__FILE__) . '/../myaccount/steps/step-' . $i . '.php');

            // Retrieve stored values
            $titles = get_option('modal_' . $i . '_titles', []);
            $paragraphs = get_option('modal_' . $i . '_paragraphs', []);

            // Initialize variables to hold input fields
            $input_fields = '';

            if (file_exists($file_path)) {
                // Start output buffering
                ob_start();
                include $file_path;
                $rendered_html = ob_get_clean();

                // Parse the rendered HTML
                $dom = new DOMDocument();
                // Suppress errors due to malformed HTML
                libxml_use_internal_errors(true);
                $dom->loadHTML($rendered_html);
                libxml_clear_errors();

                // Find all title elements
                $title_index = 0;
                for ($j = 1; $j <= 6; $j++) {
                    $tags = $dom->getElementsByTagName('h' . $j);
                    foreach ($tags as $tag) {
                        if (!$tag->hasAttribute('class') || strpos($tag->getAttribute('class'), 'no-input') === false) {
                            $input_fields .= '<label>Title (h' . $j . '): <input type="text" name="modal_' . $i . '_titles[]" value="' . htmlspecialchars(isset($titles[$title_index]) ? $titles[$title_index] : $tag->textContent) . '"></label><br>';
                            $title_index++;
                        }
                    }
                }

                // Find all paragraph elements
                $paragraph_index = 0;
                $paragraphs_tags = $dom->getElementsByTagName('p');
                foreach ($paragraphs_tags as $paragraph) {
                    if (!$paragraph->hasAttribute('class') || strpos($paragraph->getAttribute('class'), 'no-input') === false) {
                        $input_fields .= '<label>Paragraph: <textarea name="modal_' . $i . '_paragraphs[]">' . htmlspecialchars(isset($paragraphs[$paragraph_index]) ? $paragraphs[$paragraph_index] : $paragraph->textContent) . '</textarea></label><br>';
                        $paragraph_index++;
                    }
                }
            }
            ?>

            <!-- Render input fields before modal wrapper -->
            <div class="goat-modals-editor__input-fields">
                <?php echo $input_fields; ?>
            </div>

            <!-- Modal wrapper -->
            <div class="goat-modals-editor__modal" data-modal="<?php echo $i ?>">
                <div class="goat-modals-editor__modal-body">
                    <?php if (file_exists($file_path)) : ?>
                        <?php echo $rendered_html; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endfor; ?>
        <?php submit_button(); ?>
    </form>
</div>
