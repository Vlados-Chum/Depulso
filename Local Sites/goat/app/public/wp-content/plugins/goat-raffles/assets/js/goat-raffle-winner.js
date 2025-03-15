jQuery(document).ready(function($) {
    let status = false;
    $('#select_random_winner').on('click', function(e) {
        e.preventDefault();

        var post_id = $('#post_ID').val();  // Get the current post ID

        if(status) {
            $('#select_random_winner').attr('disabled', '')
            $('#winner_output').html('<p>Winner is already selected</p>')
            return
        }

        // Confirm before selecting a random winner
        if (confirm('Are you sure you want to select a random winner?')) {
            $.ajax({
                url: raffle_winner_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'select_random_winner',
                    post_id: post_id,
                    security: raffle_winner_ajax.nonce
                },
                success: function(response) {
                    if (response.success) { status = true }
                    $('#winner_output').html('<p>' + response.data.message + '</p>')
                },
                error: function() {
                    $('#winner_output').html('<p>An error occurred. Please try again.</p>')
                }
            })
        }
    })
})
