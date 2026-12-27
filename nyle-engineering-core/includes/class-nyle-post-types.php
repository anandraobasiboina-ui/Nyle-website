<?php
if (!defined('ABSPATH')) {
    exit;
}

class Nyle_Post_Types {
    /** Bump when URL slugs change, so the permalink rules are rebuilt once. */
    private const REWRITE_VERSION = '1';

    /** Public URL folder of each post type. */
    private const SLUGS = [
        'nyle_course' => 'courses',
        'nyle_internship' => 'internships',
        'nyle_employee' => 'team',
        'nyle_job' => 'careers',
    ];

    public static function register(): void {
        $types = [
            'nyle_course' => ['Courses', 'Course', 'dashicons-welcome-learn-more'],
            'nyle_internship' => ['Internships', 'Internship', 'dashicons-awards'],
            'nyle_employee' => ['Team & Employees', 'Team Member', 'dashicons-groups'],
            'nyle_job' => ['Job Openings', 'Job Opening', 'dashicons-businessman'],
        ];

        foreach ($types as $slug => [$plural, $singular, $icon]) {
            register_post_type($slug, [
                'labels' => [
                    'name' => $plural,
                    'singular_name' => $singular,
                    'add_new_item' => "Add New {$singular}",
                    'edit_item' => "Edit {$singular}",
                ],
                'public' => true,
                'show_in_rest' => true,
                'menu_icon' => $icon,
                'supports' => ['title', 'editor', 'excerpt', 'custom-fields', 'thumbnail'],
                'has_archive' => false,
                'rewrite' => ['slug' => self::SLUGS[$slug], 'with_front' => false],
            ]);
        }
    }

    public static function maybe_flush_rewrites(): void {
        if (get_option('nyle_rewrite_version') !== self::REWRITE_VERSION) {
            flush_rewrite_rules(false);
            update_option('nyle_rewrite_version', self::REWRITE_VERSION);
        }
    }

    /** Send the old /nyle_course/... style addresses to the new ones. */
    public static function redirect_old_urls(): void {
        if (!is_404()) {
            return;
        }
        $path = (string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
        if (!preg_match('#/(nyle_(?:course|internship|employee|job))/([^/]+)/?$#', $path, $m)) {
            return;
        }
        $post = get_page_by_path(sanitize_title($m[2]), OBJECT, $m[1]);
        if ($post && $post->post_status === 'publish') {
            wp_safe_redirect(get_permalink($post), 301);
            exit;
        }
    }

    /** Short text for cards: the excerpt if there is one, otherwise the start of the content. */
    public static function summary(WP_Post $post): string {
        return wp_trim_words($post->post_excerpt ?: strip_shortcodes($post->post_content), 35, '…');
    }
}
