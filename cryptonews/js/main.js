(function ($) {
    'use strict';
    $(document).ready(function () {
        var $header = $('#site-header');
        var $backToTop = $('#back-to-top');

        function onScroll() {
            if (window.scrollY > 40) {
                $header.addClass('is-scrolled');
                $backToTop.addClass('is-visible');
            } else {
                $header.removeClass('is-scrolled');
                $backToTop.removeClass('is-visible');
            }
        }

        $(window).on('scroll', onScroll);
        onScroll();

        $backToTop.on('click', function (event) {
            event.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        console.log('[CryptoNews v3.3] Loaded');
    });
})(jQuery);
