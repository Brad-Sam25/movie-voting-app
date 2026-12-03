$(function() {
    $('.vote-btn').on('click', function() {
        console.log("The button was clicked!!")
        let $button = $(this);
        let $movie = $button.closest('.movie-card');
        let $error = $movie.find('.vote-error');
        let $buttons = $movie.find('.vote-btn');

        $buttons.prop('disabled', true);
        $error.prop('hidden', true).text('');

        $.ajax({
            url: '/votes',
            method: 'POST',
            data: {
                movie_id: $movie.data('movie-id'),
                vote_type: $button.data('vote')
            },
            dataType: 'json'
        })
        .done(function (response) {
            $movie.find('.thumbs-up').text(response.thumbs_up);
            $movie.find('.thumbs-down').text(response.thumbs_down);
        })
        .fail(function (xhr) {
            let message = (xhr.responseJSON && xhr.responseJSON.error) || 'Something went wrong.';
            $error.text(message).prop('hidden', false);
        })
        .always(function () {
            $buttons.prop('disabled', false);
        });
    });
});
