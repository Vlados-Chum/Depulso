jQuery(document).ready(function($) {
    $('#add_goat_entry_field').on('click', function(e) {
        e.preventDefault()
        let interval = 0 
        if(document.querySelector('#goat_entries_table_container tbody > tr.goat_entry_field:last-child > td:first-child')) {
            interval = document.querySelector('#goat_entries_table_container tbody > tr.goat_entry_field:last-child > td:first-child').textContent
        }
        var field = '<tr class="goat_entry_field"><td>' + (parseInt(interval) + 1) + '</td><td><p class="form-field"><label for="goat_entries_table[]">Entries Quantity</label><input type="number" class="short" name="goat_entries_table[]" value="1"/></p></td><td></td><td><button type="button" class="button remove_goat_entry_field">Remove</button></td></tr>'
        $('#goat_entries_table_container').append(field)
    })

    $(document).on('click', '.remove_goat_entry_field', function(e) {
        e.preventDefault()
        $(this).closest('.goat_entry_field').remove()
    })
})