$(document).ready(function () {
    $('.btn-test').on('click', function () {
        let url = $(this).data('url');

        $.ajax({
            type: 'GET',
            url: url,
            success: function(result) {
                $('#result').text(result);
            }
        });
    });
});