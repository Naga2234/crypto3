(function ($) {
    'use strict';
    $(document).ready(function () {
        $('#like-btn').on('click', function () {
            var $btn = $(this);
            var postId = $btn.data('post-id');
            if ($btn.prop('disabled')) return;
            $btn.prop('disabled', true).addClass('is-loading');
            $.ajax({
                url: cryptonews_likes.ajax_url,
                type: 'POST',
                data: { action: 'cryptonews_like_post', post_id: postId, nonce: cryptonews_likes.nonce },
                success: function (res) {
                    if (res.success) {
                        $('#like-count').text(res.data.count);
                        $btn.addClass('liked');
                    } else {
                        $btn.prop('disabled', false);
                    }
                },
                error: function () {
                    $btn.prop('disabled', false);
                },
                complete: function () {
                    $btn.removeClass('is-loading');
                }
            });
        });
    });
})(jQuery);
