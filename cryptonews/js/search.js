(function ($) {
    'use strict';
    $(document).ready(function () {
        var $input = $('#search-input');
        var $results = $('#search-results');
        var searchTimer;

        function closeResults() {
            $results.removeClass('active').html('');
        }

        $input.on('input', function () {
            var query = $(this).val().trim();
            clearTimeout(searchTimer);
            if (query.length < 2) {
                closeResults();
                return;
            }
            searchTimer = setTimeout(function () {
                doSearch(query);
            }, 300);
        });

        $input.on('keydown', function (event) {
            if (event.key === 'Escape') {
                closeResults();
                $input.blur();
            }
        });

        function doSearch(query) {
            $results.addClass('active').html('<div class="search-no-results">' + cryptonews_search.searching + '</div>');
            $.ajax({
                url: cryptonews_search.ajax_url,
                type: 'POST',
                data: { action: 'cryptonews_search', nonce: cryptonews_search.nonce, query: query },
                success: function (response) {
                    if (response.success && response.data.results.length > 0) {
                        showResults(response.data.results);
                    } else {
                        $results.html('<div class="search-no-results">' + cryptonews_search.no_results + '</div>');
                    }
                },
                error: function () {
                    $results.html('<div class="search-no-results">Error</div>');
                }
            });
        }

        function showResults(results) {
            var html = '';
            results.forEach(function (item) {
                html += '<a href="' + item.url + '" class="search-result-item" role="option">';
                if (item.thumbnail) {
                    html += '<img src="' + item.thumbnail + '" class="search-result-thumb" alt="">';
                }
                html += '<div class="search-result-content">';
                html += '<div class="search-result-title">' + item.title + '</div>';
                html += '<div class="search-result-excerpt">' + item.excerpt + '</div>';
                html += '</div></a>';
            });
            $results.html(html);
        }

        $(document).on('click', function (event) {
            if (!$(event.target).closest('.search-container').length) {
                $results.removeClass('active');
            }
        });

        $input.on('focus', function () {
            if ($results.html().trim() !== '') {
                $results.addClass('active');
            }
        });
    });
})(jQuery);
