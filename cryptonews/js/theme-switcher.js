(function ($) {
    'use strict';
    $(document).ready(function () {
        var $switcher = $('#theme-switcher');
        var $icon = $('.theme-icon');
        var $body = $('body');
        var stored = localStorage.getItem('theme');
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        var theme = stored || (prefersDark ? 'dark' : 'light');

        if (theme === 'dark') {
            $body.addClass('dark-mode');
            $icon.text('☀️');
        }

        function toggleTheme() {
            $body.toggleClass('dark-mode');
            if ($body.hasClass('dark-mode')) {
                $icon.text('☀️');
                localStorage.setItem('theme', 'dark');
            } else {
                $icon.text('🌙');
                localStorage.setItem('theme', 'light');
            }
        }

        $switcher.on('click', function (event) {
            event.preventDefault();
            toggleTheme();
        });

        $switcher.on('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                toggleTheme();
            }
        });

        $('.language-option').on('click', function (event) {
            event.preventDefault();
            var lang = $(this).data('lang');
            document.cookie = 'cryptonews_lang=' + lang + '; path=/; max-age=31536000';
            $(this).html('<span>⏳</span>');
            $.ajax({
                url: cryptonews_ajax.ajax_url,
                type: 'POST',
                data: { action: 'cryptonews_switch_language', lang: lang, nonce: cryptonews_ajax.nonce },
                success: function () {
                    location.reload();
                },
                error: function () {
                    location.reload();
                }
            });
        });

        var dropdownTimer;
        $('.language-switcher')
            .on('mouseenter', function () {
                clearTimeout(dropdownTimer);
                $('.language-dropdown').css('display', 'block');
            })
            .on('mouseleave', function () {
                dropdownTimer = setTimeout(function () {
                    $('.language-dropdown').css('display', 'none');
                }, 300);
            });
    });
})(jQuery);
