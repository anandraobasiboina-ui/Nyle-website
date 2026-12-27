<?php
if (!defined('ABSPATH')) {
    exit;
}

require_once get_template_directory() . '/inc/seo.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'nyle-fonts',
        'https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,500;6..72,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        [],
        null
    );
    wp_enqueue_style('nyle-theme-style', get_stylesheet_uri(), ['nyle-fonts'], '1.2.0');

    wp_enqueue_script(
        'nyle-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.2.0',
        true
    );

    wp_localize_script('nyle-main-js', 'NyleWP', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'restCatalogUrl' => esc_url_raw(rest_url('nyle/v1/catalog')),
        'nonce' => wp_create_nonce('nyle_enquiry_nonce'),
    ]);
});

add_action('wp_head', function () {
    $theme_uri = get_template_directory_uri();
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/png" sizes="96x96" href="<?php echo esc_url($theme_uri . '/assets/images/nyle-icon-96.png'); ?>">
    <link rel="apple-touch-icon" href="<?php echo esc_url($theme_uri . '/assets/images/nyle-icon.png'); ?>">
    <script>if(!window.matchMedia('(prefers-reduced-motion:reduce)').matches){document.documentElement.classList.add('nyle-anim');}</script>
    <?php
}, 5);
