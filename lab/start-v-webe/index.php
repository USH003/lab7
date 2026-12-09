<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content">Перейти к содержанию</a>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><span aria-hidden="true">&lt;/&gt;</span> <?php bloginfo('name'); ?></a>
        <nav aria-label="Главное меню">
            <?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'fallback_cb' => false]); ?>
        </nav>
    </div>
</header>

<div class="wrap layout">
    <main id="content">
        <?php if (is_archive()): ?>
            <header><p class="eyebrow">Журнал / Рубрика</p><h1><?php single_term_title(); ?></h1></header>
        <?php endif; ?>
        <?php if (have_posts()): ?>
            <?php while (have_posts()): the_post(); ?>
                <article <?php post_class(); ?>>
                    <?php if (is_singular()): ?>
                        <header>
                            <p class="eyebrow"><?php echo is_page() ? 'Учебный проект / WordPress' : esc_html(get_the_date()); ?></p>
                            <h1><?php the_title(); ?></h1>
                        </header>
                        <?php the_content(); ?>
                    <?php else: ?>
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <?php the_excerpt(); ?>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>
            <?php the_posts_pagination(); ?>
        <?php else: ?>
            <h1>Страница не найдена</h1>
            <p><a href="<?php echo esc_url(home_url('/')); ?>">Вернуться на главную</a></p>
        <?php endif; ?>
    </main>
    <?php if (is_active_sidebar('student-sidebar')): ?>
        <aside aria-label="Боковая колонка"><?php dynamic_sidebar('student-sidebar'); ?></aside>
    <?php endif; ?>
</div>
<footer class="site-footer">
    <div class="wrap"><?php bloginfo('name'); ?> <span>· <?php bloginfo('description'); ?></span></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
