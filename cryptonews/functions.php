<?php
function cryptonews_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list'));
    register_nav_menus(array('primary' => 'Primary Menu'));
    add_image_size('news-thumbnail', 800, 450, true);
    add_image_size('news-small', 400, 300, true);
    add_image_size('news-preview', 1200, 600, true);
    load_theme_textdomain('cryptonews', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'cryptonews_setup');

function cryptonews_scripts() {
    wp_enqueue_style('cryptonews-style', get_stylesheet_uri(), array(), '3.3');
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
    wp_enqueue_script('jquery');
    wp_enqueue_script('cryptonews-ticker', get_template_directory_uri() . '/js/crypto-ticker.js', array(), '3.3', true);
    wp_enqueue_script('cryptonews-theme', get_template_directory_uri() . '/js/theme-switcher.js', array('jquery'), '3.3', true);
    wp_enqueue_script('cryptonews-search', get_template_directory_uri() . '/js/search.js', array('jquery'), '3.3', true);
    wp_enqueue_script('cryptonews-likes', get_template_directory_uri() . '/js/likes.js', array('jquery'), '3.3', true);
    wp_enqueue_script('cryptonews-main', get_template_directory_uri() . '/js/main.js', array('jquery'), '3.3', true);
    wp_localize_script(
        'cryptonews-theme',
        'cryptonews_ajax',
        array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('cryptonews_nonce'),
        )
    );
    wp_localize_script(
        'cryptonews-search',
        'cryptonews_search',
        array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('cryptonews_search_nonce'),
            'searching' => cryptonews_t('searching'),
            'no_results' => cryptonews_t('no_results_found'),
        )
    );
    wp_localize_script(
        'cryptonews-likes',
        'cryptonews_likes',
        array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('cryptonews_likes_nonce'),
        )
    );
}
add_action('wp_enqueue_scripts', 'cryptonews_scripts');

function cryptonews_get_languages() {
    return array(
        'en' => array('name' => 'English', 'flag' => '🇬🇧', 'code' => 'en'),
        'ru' => array('name' => 'Русский', 'flag' => '🇷🇺', 'code' => 'ru'),
        'es' => array('name' => 'Español', 'flag' => '🇪🇸', 'code' => 'es'),
        'zh' => array('name' => '中文', 'flag' => '🇨🇳', 'code' => 'zh-CN'),
        'ar' => array('name' => 'العربية', 'flag' => '🇸🇦', 'code' => 'ar'),
    );
}

function cryptonews_get_current_language() {
    if (function_exists('icl_get_current_language')) {
        return icl_get_current_language();
    }
    if (function_exists('pll_current_language')) {
        return pll_current_language();
    }
    if (isset($_COOKIE['cryptonews_lang'])) {
        return $_COOKIE['cryptonews_lang'];
    }
    return 'en';
}

function cryptonews_get_translations() {
    return array(
        'home' => array('en' => 'Home', 'ru' => 'Главная', 'es' => 'Inicio', 'zh' => '首页', 'ar' => 'الرئيسية'),
        'news' => array('en' => 'News', 'ru' => 'Новости', 'es' => 'Noticias', 'zh' => '新闻', 'ar' => 'أخبار'),
        'popular' => array('en' => 'Popular', 'ru' => 'Популярное', 'es' => 'Popular', 'zh' => '热门', 'ar' => 'شائع'),
        'trending' => array('en' => 'Trending', 'ru' => 'Тренды', 'es' => 'Tendencias', 'zh' => '趋势', 'ar' => 'الأكثر بحثاً'),
        'categories' => array('en' => 'Categories', 'ru' => 'Категории', 'es' => 'Categorías', 'zh' => '分类', 'ar' => 'التصنيفات'),
        'search' => array('en' => 'Search', 'ru' => 'Поиск', 'es' => 'Buscar', 'zh' => '搜索', 'ar' => 'بحث'),
        'search_placeholder' => array('en' => 'Search news...', 'ru' => 'Поиск новостей...', 'es' => 'Buscar noticias...', 'zh' => '搜索新闻...', 'ar' => 'البحث عن الأخبار...'),
        'views' => array('en' => 'views', 'ru' => 'просмотров', 'es' => 'vistas', 'zh' => '浏览', 'ar' => 'مشاهدات'),
        'comments' => array('en' => 'comments', 'ru' => 'комментариев', 'es' => 'comentarios', 'zh' => '评论', 'ar' => 'تعليقات'),
        'like' => array('en' => 'Like', 'ru' => 'Нравится', 'es' => 'Me gusta', 'zh' => '点赞', 'ar' => 'إعجاب'),
        'liked' => array('en' => 'Liked', 'ru' => 'Понравилось', 'es' => 'Te gusta', 'zh' => '已点赞', 'ar' => 'أعجبك'),
        'share' => array('en' => 'Share', 'ru' => 'Поделиться', 'es' => 'Compartir', 'zh' => '分享', 'ar' => 'مشاركة'),
        'loading' => array('en' => 'Loading...', 'ru' => 'Загрузка...', 'es' => 'Cargando...', 'zh' => '加载中...', 'ar' => 'جاري التحميل...'),
        'latest_news' => array('en' => 'Latest News', 'ru' => 'Последние новости', 'es' => 'Últimas noticias', 'zh' => '最新消息', 'ar' => 'آخر الأخبار'),
        'popular_posts' => array('en' => 'Popular Posts', 'ru' => 'Популярные посты', 'es' => 'Posts populares', 'zh' => '热门文章', 'ar' => 'المقالات الشائعة'),
        'by' => array('en' => 'by', 'ru' => 'от', 'es' => 'por', 'zh' => '作者', 'ar' => 'بواسطة'),
        'your_name' => array('en' => 'Your name', 'ru' => 'Ваше имя', 'es' => 'Tu nombre', 'zh' => '你的名字', 'ar' => 'اسمك'),
        'your_comment' => array('en' => 'Your comment', 'ru' => 'Ваш комментарий', 'es' => 'Tu comentario', 'zh' => '你的评论', 'ar' => 'تعليقك'),
        'submit' => array('en' => 'Submit', 'ru' => 'Отправить', 'es' => 'Enviar', 'zh' => '提交', 'ar' => 'إرسال'),
        'all_rights_reserved' => array('en' => 'All rights reserved', 'ru' => 'Все права защищены', 'es' => 'Todos los derechos reservados', 'zh' => '版权所有', 'ar' => 'جميع الحقوق محفوظة'),
        'read_more' => array('en' => 'Read more', 'ru' => 'Читать дальше', 'es' => 'Leer más', 'zh' => '阅读更多', 'ar' => 'اقرأ المزيد'),
        'min_read' => array('en' => 'min read', 'ru' => 'мин чтения', 'es' => 'min lectura', 'zh' => '分钟阅读', 'ar' => 'دقيقة قراءة'),
        'no_popular_posts' => array('en' => 'No popular posts yet.', 'ru' => 'Пока нет популярных постов.', 'es' => 'Aún no hay publicaciones populares.', 'zh' => '暂无热门文章。', 'ar' => 'لا توجد منشورات شائعة بعد.'),
        'be_first' => array('en' => 'Be the first to comment.', 'ru' => 'Станьте первым комментатором.', 'es' => 'Sé el primero en comentar.', 'zh' => '成为第一个评论的人。', 'ar' => 'كن أول من يعلّق.'),
        'previous' => array('en' => 'Previous', 'ru' => 'Назад', 'es' => 'Anterior', 'zh' => '上一页', 'ar' => 'السابق'),
        'next' => array('en' => 'Next', 'ru' => 'Вперёд', 'es' => 'Siguiente', 'zh' => '下一页', 'ar' => 'التالي'),
        'searching' => array('en' => 'Searching...', 'ru' => 'Поиск...', 'es' => 'Buscando...', 'zh' => '搜索中...', 'ar' => 'جاري البحث...'),
        'no_results_found' => array('en' => 'No results found', 'ru' => 'Ничего не найдено', 'es' => 'No se encontraron resultados', 'zh' => '未找到结果', 'ar' => 'لم يتم العثور على نتائج'),
        'january' => array('en' => 'January', 'ru' => 'января', 'es' => 'enero', 'zh' => '一月', 'ar' => 'يناير'),
        'february' => array('en' => 'February', 'ru' => 'февраля', 'es' => 'febrero', 'zh' => '二月', 'ar' => 'فبراير'),
        'march' => array('en' => 'March', 'ru' => 'марта', 'es' => 'marzo', 'zh' => '三月', 'ar' => 'مارس'),
        'april' => array('en' => 'April', 'ru' => 'апреля', 'es' => 'abril', 'zh' => '四月', 'ar' => 'أبريل'),
        'may' => array('en' => 'May', 'ru' => 'мая', 'es' => 'mayo', 'zh' => '五月', 'ar' => 'مايو'),
        'june' => array('en' => 'June', 'ru' => 'июня', 'es' => 'junio', 'zh' => '六月', 'ar' => 'يونيو'),
        'july' => array('en' => 'July', 'ru' => 'июля', 'es' => 'julio', 'zh' => '七月', 'ar' => 'يوليو'),
        'august' => array('en' => 'August', 'ru' => 'августа', 'es' => 'agosto', 'zh' => '八月', 'ar' => 'أغسطس'),
        'september' => array('en' => 'September', 'ru' => 'сентября', 'es' => 'septiembre', 'zh' => '九月', 'ar' => 'سبتمبر'),
        'october' => array('en' => 'October', 'ru' => 'октября', 'es' => 'octubre', 'zh' => '十月', 'ar' => 'أكتوبر'),
        'november' => array('en' => 'November', 'ru' => 'ноября', 'es' => 'noviembre', 'zh' => '十一月', 'ar' => 'نوفمبر'),
        'december' => array('en' => 'December', 'ru' => 'декабря', 'es' => 'diciembre', 'zh' => '十二月', 'ar' => 'ديسمبر'),
    );
}

function cryptonews_t($key) {
    $t = cryptonews_get_translations();
    $l = cryptonews_get_current_language();
    if (isset($t[$key][$l])) {
        return $t[$key][$l];
    }
    if (isset($t[$key]['en'])) {
        return $t[$key]['en'];
    }
    return $key;
}

function cryptonews_get_translated_date($date) {
    $lang = cryptonews_get_current_language();
    $timestamp = strtotime($date);
    $day = date('d', $timestamp);
    $month_num = date('n', $timestamp);
    $year = date('Y', $timestamp);
    $months = array('january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december');
    $month_key = $months[$month_num - 1];
    $month_name = cryptonews_t($month_key);
    return $day . ' ' . $month_name . ' ' . $year;
}

function cryptonews_ajax_switch_language() {
    check_ajax_referer('cryptonews_nonce', 'nonce');
    $lang = sanitize_text_field($_POST['lang']);
    if (!isset(cryptonews_get_languages()[$lang])) {
        wp_send_json_error('Invalid');
    }
    setcookie('cryptonews_lang', $lang, time() + 31536000, '/');
    wp_send_json_success(array('lang' => $lang));
}
add_action('wp_ajax_cryptonews_switch_language', 'cryptonews_ajax_switch_language');
add_action('wp_ajax_nopriv_cryptonews_switch_language', 'cryptonews_ajax_switch_language');

function cryptonews_translate_text($text, $from, $to) {
    if ($from === $to) {
        return $text;
    }
    $key = 'trans_' . md5($text . $from . $to);
    $cached = get_transient($key);
    if ($cached) {
        return $cached;
    }
    $url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=' . urlencode($from) . '&tl=' . urlencode($to) . '&dt=t&q=' . urlencode($text);
    $response = wp_remote_get($url, array('timeout' => 15));
    if (is_wp_error($response)) {
        return $text;
    }
    $json = json_decode(wp_remote_retrieve_body($response), true);
    if (isset($json[0]) && is_array($json[0])) {
        $translated = '';
        foreach ($json[0] as $s) {
            if (isset($s[0])) {
                $translated .= $s[0];
            }
        }
        set_transient($key, $translated, 604800);
        return $translated;
    }
    return $text;
}

function cryptonews_get_translated_content($post_id, $lang = null) {
    if (!$lang) {
        $lang = cryptonews_get_current_language();
    }
    $post = get_post($post_id);
    if (!$post) {
        return array('title' => '', 'content' => '', 'excerpt' => '');
    }
    $original_lang = get_post_meta($post_id, '_original_language', true) ?: 'en';
    if ($original_lang === $lang) {
        return array(
            'title' => $post->post_title,
            'content' => $post->post_content,
            'excerpt' => $post->post_excerpt,
            'is_translated' => false,
            'original_lang' => $original_lang,
        );
    }
    $key = 'post_trans_' . $post_id . '_' . $lang;
    $cached = get_transient($key);
    if ($cached && is_array($cached)) {
        $cached['is_translated'] = true;
        $cached['original_lang'] = $original_lang;
        return $cached;
    }
    $langs = cryptonews_get_languages();
    $from = isset($langs[$original_lang]['code']) ? $langs[$original_lang]['code'] : 'en';
    $to = isset($langs[$lang]['code']) ? $langs[$lang]['code'] : $lang;
    $result = array(
        'title' => cryptonews_translate_text($post->post_title, $from, $to),
        'content' => cryptonews_translate_text($post->post_content, $from, $to),
        'excerpt' => $post->post_excerpt ? cryptonews_translate_text($post->post_excerpt, $from, $to) : wp_trim_words(strip_tags(cryptonews_translate_text($post->post_content, $from, $to)), 30),
        'is_translated' => true,
        'original_lang' => $original_lang,
    );
    set_transient($key, $result, 604800);
    return $result;
}

function cryptonews_ajax_search() {
    check_ajax_referer('cryptonews_search_nonce', 'nonce');
    $query = sanitize_text_field($_POST['query']);
    $lang = cryptonews_get_current_language();
    if (strlen($query) < 2) {
        wp_send_json_success(array('results' => array()));
    }
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 10,
        's' => $query,
        'post_status' => 'publish',
    );
    $search_query = new WP_Query($args);
    $results = array();
    $found_ids = array();
    if ($search_query->have_posts()) {
        while ($search_query->have_posts()) {
            $search_query->the_post();
            $pid = get_the_ID();
            $tr = cryptonews_get_translated_content($pid, $lang);
            $results[] = array(
                'id' => $pid,
                'title' => $tr['title'],
                'excerpt' => wp_trim_words(strip_tags($tr['excerpt']), 15),
                'url' => get_permalink($pid),
                'thumbnail' => has_post_thumbnail($pid) ? get_the_post_thumbnail_url($pid, 'thumbnail') : '',
            );
            $found_ids[] = $pid;
        }
        wp_reset_postdata();
    }
    if (count($results) < 5 && $lang !== 'en') {
        $all_posts = get_posts(array(
            'post_type' => 'post',
            'posts_per_page' => 50,
            'post_status' => 'publish',
            'exclude' => $found_ids,
        ));
        foreach ($all_posts as $p) {
            $tr = cryptonews_get_translated_content($p->ID, $lang);
            if (stripos($tr['title'], $query) !== false || stripos($tr['content'], $query) !== false) {
                $results[] = array(
                    'id' => $p->ID,
                    'title' => $tr['title'],
                    'excerpt' => wp_trim_words(strip_tags($tr['excerpt']), 15),
                    'url' => get_permalink($p->ID),
                    'thumbnail' => has_post_thumbnail($p->ID) ? get_the_post_thumbnail_url($p->ID, 'thumbnail') : '',
                );
                if (count($results) >= 10) {
                    break;
                }
            }
        }
    }
    wp_send_json_success(array('results' => array_slice($results, 0, 10)));
}
add_action('wp_ajax_cryptonews_search', 'cryptonews_ajax_search');
add_action('wp_ajax_nopriv_cryptonews_search', 'cryptonews_ajax_search');

function cryptonews_get_post_likes($post_id) {
    $count = get_post_meta($post_id, '_post_likes_count', true);
    return $count ? intval($count) : 0;
}

function cryptonews_user_liked_post($post_id) {
    return isset($_COOKIE['cryptonews_liked_' . $post_id]);
}

function cryptonews_ajax_like_post() {
    check_ajax_referer('cryptonews_likes_nonce', 'nonce');
    $post_id = intval($_POST['post_id']);
    if (!$post_id) {
        wp_send_json_error('Invalid');
    }
    if (isset($_COOKIE['cryptonews_liked_' . $post_id])) {
        wp_send_json_error('Already liked');
    }
    $count = get_post_meta($post_id, '_post_likes_count', true);
    $count = $count ? intval($count) + 1 : 1;
    update_post_meta($post_id, '_post_likes_count', $count);
    setcookie('cryptonews_liked_' . $post_id, '1', time() + 31536000, '/');
    wp_send_json_success(array('count' => $count));
}
add_action('wp_ajax_cryptonews_like_post', 'cryptonews_ajax_like_post');
add_action('wp_ajax_nopriv_cryptonews_like_post', 'cryptonews_ajax_like_post');

function cryptonews_get_post_views($post_id) {
    $count = get_post_meta($post_id, '_post_views_count', true);
    return $count ? number_format_i18n($count) : '0';
}

function cryptonews_set_post_views($post_id) {
    $count = get_post_meta($post_id, '_post_views_count', true);
    $count = $count ? intval($count) + 1 : 1;
    update_post_meta($post_id, '_post_views_count', $count);
}

function cryptonews_track_post_views() {
    if (is_single()) {
        global $post;
        cryptonews_set_post_views($post->ID);
    }
}
add_action('wp_head', 'cryptonews_track_post_views');

function cryptonews_get_reading_time($post_id) {
    $post = get_post($post_id);
    if (!$post) {
        return 0;
    }
    $words = str_word_count(strip_tags($post->post_content));
    return max(1, intval(ceil($words / 200)));
}

function cryptonews_breadcrumbs() {
    if (is_front_page()) {
        return;
    }
    echo '<div class="breadcrumbs"><div class="container"><div class="breadcrumbs-container">';
    echo '<a href="' . home_url() . '" class="breadcrumb-item">' . cryptonews_t('home') . '</a><span class="breadcrumb-separator">→</span>';
    if (is_single()) {
        $cat = get_the_category();
        if ($cat) {
            echo '<a href="' . get_category_link($cat[0]->term_id) . '" class="breadcrumb-item">' . $cat[0]->name . '</a><span class="breadcrumb-separator">→</span>';
        }
        $tr = cryptonews_get_translated_content(get_the_ID());
        echo '<span class="breadcrumb-current">' . esc_html($tr['title']) . '</span>';
    } elseif (is_category()) {
        echo '<span class="breadcrumb-current">' . single_cat_title('', false) . '</span>';
    }
    echo '</div></div></div>';
}

function cryptonews_comment_form_fields($fields) {
    unset($fields['email'], $fields['url'], $fields['cookies']);
    $fields['author'] = '<p class="comment-form-author"><label for="author">' . cryptonews_t('your_name') . '</label><input id="author" name="author" type="text" required /></p>';
    return $fields;
}
add_filter('comment_form_default_fields', 'cryptonews_comment_form_fields');
add_filter('get_avatar', '__return_false');

function cryptonews_widgets_init() {
    register_sidebar(array(
        'name' => 'Sidebar',
        'id' => 'sidebar-right',
        'before_widget' => '<div class="widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'cryptonews_widgets_init');
?>
