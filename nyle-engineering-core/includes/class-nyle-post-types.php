<?php
if (!defined('ABSPATH')) {
    exit;
}

class Nyle_Post_Types {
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
                'supports' => ['title', 'editor', 'custom-fields', 'thumbnail'],
                'has_archive' => false,
            ]);
        }
    }
}
