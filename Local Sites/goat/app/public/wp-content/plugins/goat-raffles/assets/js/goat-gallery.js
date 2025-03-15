jQuery(document).ready(function ($) {
    var frame;
    var $galleryContainer = $('#goat_gallery_gallery_container ul.goat_gallery_gallery');

    $(document).on('click', '#goat_gallery_gallery_container .add_media', function (e) {
        e.preventDefault();

        if (frame) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Add Media',
            button: {
                text: 'Add to gallery'
            },
            multiple: true
        });

        frame.on('select', function () {
            var attachments = frame.state().get('selection').toJSON();
            $.each(attachments, function (index, attachment) {
                $galleryContainer.append('<li class="attachment"><div class="attachment-preview"><div class="thumbnail"><img src="' + attachment.url + '" /></div></div><input type="hidden" name="goat_gallery_gallery_data[]" value="' + attachment.url + '" /><a href="#" class="delete">×</a></li>');
            });
        });

        frame.open();
    });

    $(document).on('click', '#goat_gallery_gallery_container .add_video', function (e) {
        e.preventDefault();

        if (frame) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Add Video',
            library: { type: 'video' },
            button: {
                text: 'Add to gallery'
            },
            multiple: true
        });

        frame.on('select', function () {
            var attachments = frame.state().get('selection').toJSON();
            $.each(attachments, function (index, attachment) {
                $galleryContainer.append('<li class="attachment"><div class="attachment-preview"><div class="thumbnail"><video width="100%" height="auto" no-controls autoplay muted playsinline loop><source src="' + attachment.url + '" type="video/mp4"></video></div></div><input type="hidden" name="goat_gallery_gallery_data[]" value="' + attachment.url + '" /><a href="#" class="delete">×</a></li>');
            });
        });

        frame.open();
    });

    $(document).on('click', '#goat_gallery_gallery_container .delete', function (e) {
        e.preventDefault();
        $(this).closest('li.attachment').remove();
    });

    $galleryContainer.sortable();
    $(document).on('click', '#choose-winner-img-btn', function (e) {
        e.preventDefault();
    
        if (frame) {
            frame.open();
            return;
        }
    
        frame = wp.media({
            title: 'Winner image',
            button: {
                text: 'Attach to winner'
            },
            multiple: false
        });
    
        frame.on('select', function () {
            const attachments = frame.state().get('selection').toJSON()
           
            $('#choose-winner-img-elem').attr('src', attachments[0].url)
            $('#winner_img').val(attachments[0].id) 
        })
    
        frame.open();
    })
});
