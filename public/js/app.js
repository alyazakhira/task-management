// Global JS for app - include CSRF in all AJAX requests and small helpers.
// Requires jQuery to be available.

$(function(){
    // CSRF token setup
    var token = $('meta[name="csrf-token"]').attr('content');
    if (token) {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': token }
        });
    }

    // Simple client-side validation: mark required fields
    $('form').each(function(){
        $(this).find('[required]').each(function(){
            var $el = $(this);
            $el.on('input change', function(){
                if (!$el.val()) {
                    $el.addClass('is-invalid');
                } else {
                    $el.removeClass('is-invalid');
                }
            });
        });
    });
});
