<?php
if (!defined('ABSPATH')) {
    exit;
}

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
    wp_enqueue_style('nyle-theme-style', get_stylesheet_uri(), ['nyle-fonts'], '1.1.0');

    wp_enqueue_script(
        'nyle-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.1.0',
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
    $site_url = home_url('/');
    $logo_url = $theme_uri . '/assets/images/nyle-logo.jpg';
    $icon_url = $theme_uri . '/assets/images/nyle-icon.png';
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/png" href="<?php echo esc_url($icon_url); ?>">
    <link rel="apple-touch-icon" href="<?php echo esc_url($icon_url); ?>">
    <script>if(!window.matchMedia('(prefers-reduced-motion:reduce)').matches){document.documentElement.classList.add('nyle-anim');}</script>
    <meta name="description" content="Nyle Engineering Solutions provides industrial training, courses, internships, and engineering services in Piping (SP3D &amp; AVEVA E3D), Civil &amp; Structural, Electrical, and Instrumentation.">
    <meta name="keywords" content="Nyle Engineering Solutions, piping industrial training, civil and structural training, electrical and instrumentation training, SP3D training, AVEVA E3D training, engineering internships, engineering services">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Nyle Engineering Solutions">
    <meta property="og:title" content="Nyle Engineering Solutions | Piping, Civil &amp; Structural, Electrical &amp; Instrumentation Industrial Training">
    <meta property="og:description" content="Industrial training, courses, internships, and engineering services across Piping (SP3D &amp; AVEVA E3D), Civil &amp; Structural, Electrical, and Instrumentation.">
    <meta property="og:url" content="<?php echo esc_url($site_url); ?>">
    <meta property="og:image" content="<?php echo esc_url($logo_url); ?>">
    <script type="application/ld+json">
    <?php
    echo wp_json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'EducationalOrganization',
                '@id' => $site_url . '#organization',
                'name' => 'Nyle Engineering Solutions',
                'url' => $site_url,
                'logo' => $logo_url,
                'image' => $logo_url,
                'knowsAbout' => [
                    'Piping Engineering',
                    'SP3D (SmartPlant 3D)',
                    'AVEVA E3D (Everything3D)',
                    'Civil and Structural Engineering',
                    'Electrical and Instrumentation Engineering',
                    'Industrial Engineering Internships',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $site_url . '#website',
                'url' => $site_url,
                'name' => 'Nyle Engineering Solutions',
                'publisher' => ['@id' => $site_url . '#organization'],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES);
    ?>
    </script>
    <?php
}, 5);
