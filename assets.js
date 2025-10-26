jQuery(document).ready(function($) {
    // Filter function
    function filterMatchesByDate(selectedDate) {
        if (!selectedDate) {
            // Show all matches if no date selected
            $('.match-row').show();
            $('.no-matches-message').remove();
            return;
        }

        // Filter matches by date
        $('.match-row').each(function() {
            var matchDate = $(this).data('match-date');

            if (matchDate === selectedDate) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        // Check if any matches are visible
        var visibleMatches = $('.match-row:visible').length;

        // Remove existing "no matches" message
        $('.no-matches-message').remove();

        if (visibleMatches === 0) {
            // Add "no matches found" message
            $('.betsson-table tbody').append(
                '<tr class="no-matches-message"><td colspan="6" style="text-align:center; padding:30px;">No matches found for ' + selectedDate + '</td></tr>'
            );
        }
    }

    // Apply today's date filter on page load
    var todayDate = $('#betsson-date').val();
    if (todayDate) {
        filterMatchesByDate(todayDate);
    }

    // Date filter functionality
    $('#betsson-date').on('change', function() {
        var selectedDate = $(this).val();
        filterMatchesByDate(selectedDate);
    });

    // Clear filter button
    if ($('#betsson-clear-filter').length) {
        $('#betsson-clear-filter').on('click', function() {
            $('#betsson-date').val('');
            $('.match-row').show();
            $('.no-matches-message').remove();
        });
    }
});

