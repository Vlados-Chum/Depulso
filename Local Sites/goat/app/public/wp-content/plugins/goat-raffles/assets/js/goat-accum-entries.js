jQuery(document).ready(function ($) {
    // Hook into the publish button click
    $('#publish').on('click', function (e) {
        const postType = customModalData.postType;

        // Check if it's the desired custom post type
        if (postType === 'goat_raffles') {

            // Show the custom modal
            if ($('#custom-modal').length === 0) {
                $('body').append(`
                    <div id="custom-modal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
                        <div style="border: 1px solid #ad00f; background: #fff; padding: 20px; border-radius: 8px; text-align: center;">
                            <p style="">Loading entries...</p>` + customModalData.gif +
                        `</div>
                    </div>
                `)
            }
        }
    })
})
