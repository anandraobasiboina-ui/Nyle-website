<?php
/**
 * Titles, descriptions, canonical, social tags, structured data, robots and sitemap rules.
 */
if (!defined('ABSPATH')) {
    exit;
}

const NYLE_BRAND = 'Nyle Engineering Solutions';
const NYLE_HOME_TITLE = 'SP3D, E3D & Piping Design Training | Nyle Engineering Solutions';
const NYLE_HOME_DESCRIPTION = 'Plant engineering training in SP3D, E3D, Plant 3D and P&ID, with piping, electrical and instrumentation design courses, internships and services.';

/** A dedicated SEO plugin prints its own tags; two sets would conflict. */
function nyle_has_seo_plugin(): bool {
    return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION') || defined('SEOPRESS_VERSION');
}

/** Company phone, or '' while it is still the default placeholder. */
function nyle_company_phone(): string {
    $phone = trim((string) get_option('nyle_company_phone', ''));
    return stripos($phone, 'XXX') === false ? $phone : '';
}

/** Company city, or '' while it is still the default placeholder. */
function nyle_company_city(): string {
    $city = trim((string) get_option('nyle_company_city', ''));
    return stripos($city, 'Your City') === false ? $city : '';
}

/** Short plain-text summary used on cards and in descriptions. */
function nyle_summary(WP_Post $post): string {
    return class_exists('Nyle_Post_Types')
        ? Nyle_Post_Types::summary($post)
        : wp_trim_words($post->post_excerpt ?: $post->post_content, 35, '…');
}

function nyle_page_title(): string {
    if (is_front_page()) {
        return NYLE_HOME_TITLE;
    }
    $title = wp_strip_all_tags(single_post_title('', false) ?: '');
    if (is_singular('nyle_course') && !preg_match('/\b(course|training)\b/i', $title)) {
        $title .= ' Training';
    }
    return $title . ' | ' . NYLE_BRAND;
}

function nyle_page_description(): string {
    if (is_front_page()) {
        return NYLE_HOME_DESCRIPTION;
    }
    $post = get_queried_object();
    if (!$post instanceof WP_Post || post_password_required($post)) {
        return '';
    }
    $text = html_entity_decode(nyle_summary($post), ENT_QUOTES, 'UTF-8');
    return mb_strlen($text) > 160 ? preg_replace('/\s+\S*$/u', '', mb_substr($text, 0, 159)) . '…' : $text;
}

add_filter('pre_get_document_title', function ($title) {
    if (nyle_has_seo_plugin() || !(is_front_page() || is_singular())) {
        return $title;
    }
    return esc_html(nyle_page_title());
});

function nyle_schema_graph(): array {
    $home = home_url('/');
    $logo = get_template_directory_uri() . '/assets/images/nyle-logo.jpg';
    $org_ref = ['@id' => $home . '#organization'];

    $graph = [
        array_filter([
            '@type' => 'EducationalOrganization',
            '@id' => $home . '#organization',
            'name' => NYLE_BRAND,
            'url' => $home,
            'logo' => $logo,
            'image' => $logo,
            'telephone' => nyle_company_phone(),
            'address' => nyle_company_city(),
            'knowsAbout' => [
                'Piping Engineering',
                'SP3D (SmartPlant 3D)',
                'AVEVA E3D (Everything3D)',
                'Civil and Structural Engineering',
                'Electrical and Instrumentation Engineering',
                'Industrial Engineering Internships',
            ],
        ]),
        [
            '@type' => 'WebSite',
            '@id' => $home . '#website',
            'url' => $home,
            'name' => NYLE_BRAND,
            'publisher' => $org_ref,
        ],
    ];

    if (is_front_page()) {
        $items = [];
        foreach (get_posts(['post_type' => 'nyle_course', 'post_status' => 'publish', 'numberposts' => 50, 'orderby' => 'ID', 'order' => 'ASC']) as $i => $course) {
            $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink($course)];
        }
        if ($items) {
            $graph[] = ['@type' => 'ItemList', '@id' => $home . '#course-list', 'itemListElement' => $items];
        }
        return $graph;
    }

    $post = get_queried_object();
    $url = get_permalink($post);
    $name = html_entity_decode(get_the_title($post), ENT_QUOTES, 'UTF-8');

    if ($post->post_type === 'nyle_course') {
        $graph[] = [
            '@type' => 'Course',
            '@id' => $url . '#course',
            'name' => $name,
            'description' => nyle_page_description(),
            'url' => $url,
            'provider' => ['@type' => 'Organization', 'name' => NYLE_BRAND, 'sameAs' => $home],
        ];
    }

    $graph[] = [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $name, 'item' => $url],
        ],
    ];
    return $graph;
}

add_action('wp_head', function () {
    if (nyle_has_seo_plugin() || !(is_front_page() || is_singular())) {
        return;
    }

    $title = nyle_page_title();
    $description = nyle_page_description();
    $url = is_front_page() ? home_url('/') : get_permalink(get_queried_object());
    $image = get_template_directory_uri() . '/assets/images/nyle-logo.jpg';
    $width = 1024;
    $height = 691;
    if (is_singular() && has_post_thumbnail(get_queried_object())) {
        $thumb = wp_get_attachment_image_src(get_post_thumbnail_id(get_queried_object()), 'large');
        if ($thumb) {
            [$image, $width, $height] = $thumb;
        }
    }

    // WordPress prints the canonical itself on single pages, but not on a home page that lists posts.
    if (!is_singular()) {
        printf("<link rel=\"canonical\" href=\"%s\">\n", esc_url($url));
    }
    if ($description !== '') {
        printf("<meta name=\"description\" content=\"%s\">\n", esc_attr($description));
    }

    $tags = [
        'og:type' => 'website',
        'og:site_name' => NYLE_BRAND,
        'og:title' => $title,
        'og:description' => $description,
        'og:url' => $url,
        'og:image' => $image,
        'og:image:width' => $width,
        'og:image:height' => $height,
    ];
    foreach ($tags as $property => $content) {
        if ($content !== '') {
            printf("<meta property=\"%s\" content=\"%s\">\n", esc_attr($property), esc_attr((string) $content));
        }
    }
    echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";

    printf(
        "<script type=\"application/ld+json\">%s</script>\n",
        wp_json_encode(['@context' => 'https://schema.org', '@graph' => nyle_schema_graph()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)
    );
}, 5);

/* Team profiles, author and date archives are thin pages: keep them out of search results. */
add_filter('wp_robots', function (array $robots): array {
    if (is_singular('nyle_employee') || is_author() || is_date() || is_attachment()) {
        $robots['noindex'] = true;
        $robots['follow'] = true;
    }
    return $robots;
});

add_filter('wp_sitemaps_post_types', function (array $post_types): array {
    unset($post_types['nyle_employee']);
    return $post_types;
});

/* The user sitemap would publish admin login names. */
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    return $name === 'users' ? false : $provider;
}, 10, 2);
