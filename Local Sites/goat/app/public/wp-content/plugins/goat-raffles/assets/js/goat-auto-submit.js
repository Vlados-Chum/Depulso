document.addEventListener('DOMContentLoaded', function() {
    // Function to get URL parameters
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]')
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)')
        var results = regex.exec(location.search)
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '))
    }

    // Check if 'auto-submit' parameter is present and true
    if (getUrlParameter('auto-submit') === 'true') {
        document.querySelector('body').classList.add('goat-loading')
        document.querySelector('html').classList.add('goat-loading')

        // Wait for the WooCommerce form to be fully loaded
        var checkoutForm = document.querySelector('form.checkout')
        if (checkoutForm) {
            // Auto-submit the WooCommerce checkout form
            checkoutForm.querySelector('button#place_order').click(); 
        }
    }
})
