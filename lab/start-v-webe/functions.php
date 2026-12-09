<?php

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('html5', ['style', 'script', 'search-form', 'gallery', 'caption']);
    register_nav_menu('primary', 'Главное меню');
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('start-v-webe', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
});

add_action('pre_get_posts', function ($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_category(['technology', 'ownership'])) {
        $query->set('orderby', ['menu_order' => 'ASC', 'title' => 'ASC']);
    }
});

add_action('template_redirect', function () {
    if (!is_404()) {
        return;
    }
    global $wp;
    $previous_paths = ['model' => 'golf-8/model', 'model/krasnodar' => 'krasnodar'];
    $old_path = trim($wp->request, '/');
    if (isset($previous_paths[$old_path])) {
        $page = get_page_by_path($previous_paths[$old_path]);
        if ($page && $page->post_status === 'publish' && wp_safe_redirect(get_permalink($page), 301)) {
            exit;
        }
    }
}, 9);

add_action('widgets_init', function () {
    register_sidebar([
        'name'          => 'Боковая колонка',
        'id'            => 'student-sidebar',
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2>',
        'after_title'   => '</h2>',
    ]);
});

add_action('phpmailer_init', function ($mailer) {
    $host = getenv('WP_LAB_SMTP_HOST');
    if ($host) {
        $mailer->isSMTP();
        $mailer->Host = $host;
        $mailer->Port = (int) (getenv('WP_LAB_SMTP_PORT') ?: 1025);
        $mailer->SMTPAuth = false;
        $mailer->SMTPAutoTLS = false;
    }
});
