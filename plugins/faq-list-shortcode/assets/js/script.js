jQuery(document).ready(function($) {
    $(document).on('click', '.faq__item-header', function() {
        let item = $(this).closest('.faq__item');

        item.find('.faq__item-body').slideToggle();
        item.toggleClass('active');
    });

    $('.faq__ajax-btn button').on('click', function(e) {
        e.preventDefault();

        let button = $(this);
        let btnContainer = $('.faq__ajax-btn');
        let contentContainer = $('.faq__ajax-content');

        let originalText = button.text();
        button.text('Loading...');
        button.prop('disabled', true);

        $.ajax({
            url: faq_ajax.url,
            type: 'POST',
            data: {
                action: 'fls_load_faq_item'
            },
            success: function(response) {
                if(response.success) {

                    contentContainer.html(response.data);

                    btnContainer.slideUp();

                } else {
                    button.text('Error');
                    console.log('AJAX Error:', response);
                }
            },
            error: function(error) {
                button.text('Server Error');
                console.log('Server Error:', error);
            },
            complete: function() {
                if (btnContainer.is(':visible')) {
                    button.prop('disabled', false);
                    if (button.text() === 'Loading...') {
                        button.text(originalText);
                    }
                }
            }
        });
    });


});