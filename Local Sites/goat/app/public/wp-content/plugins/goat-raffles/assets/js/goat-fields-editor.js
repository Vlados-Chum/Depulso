const checkoutFields = document.querySelectorAll('.checkout-fields-editor-item')
checkoutFields.forEach(field => {
    if(!field.querySelector('.checkout-fields-editor-enabled').checked) {
        field.classList.remove('active')
    }

    field.querySelectorAll('.checkout-fields-editor-enabled').forEach(enabledCheckbox => [
        enabledCheckbox.addEventListener('click', (e) => {
            if(enabledCheckbox.checked) {
                field.classList.add('active')
            } else {
                field.classList.remove('active')
            }
        })
    ])
})