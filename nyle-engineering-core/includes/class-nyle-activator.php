<?php
if (!defined('ABSPATH')) {
    exit;
}

class Nyle_Activator {
    public static function activate(): void {
        global $wpdb;
        $table_name = $wpdb->prefix . 'nyle_enquiries';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table_name} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            reference_code VARCHAR(32) NOT NULL,
            enquiry_type VARCHAR(24) NOT NULL DEFAULT 'course',
            full_name VARCHAR(120) NOT NULL,
            mobile_number VARCHAR(30) NOT NULL,
            email VARCHAR(150) NOT NULL DEFAULT '',
            program_or_role VARCHAR(190) NOT NULL DEFAULT '',
            message TEXT NOT NULL,
            status VARCHAR(24) NOT NULL DEFAULT 'new',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY reference_code (reference_code),
            KEY status (status),
            KEY enquiry_type (enquiry_type)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);

        if (get_option('nyle_company_email') === false) {
            update_option('nyle_company_email', get_option('admin_email'));
        }
        if (get_option('nyle_company_phone') === false) {
            update_option('nyle_company_phone', '+91 XXXXX XXXXX');
        }
        if (get_option('nyle_admin_whatsapp') === false) {
            update_option('nyle_admin_whatsapp', '');
        }
        if (get_option('nyle_company_city') === false) {
            update_option('nyle_company_city', 'Your City, India');
        }
        if (get_option('nyle_notify_on_login') === false) {
            update_option('nyle_notify_on_login', '1');
        }

        require_once NYLE_CORE_PATH . 'includes/class-nyle-post-types.php';
        Nyle_Post_Types::register();
        self::seed_default_posts();
        flush_rewrite_rules();
    }

    private static function seed_default_posts(): void {
        $courses = [
            [
                'post_title' => 'Piping Engineering & Pipeline Layout',
                'post_content' => 'Industrial piping layout, P&ID reading, ASME B31.3/B31.4/B31.8 codes, equipment arrangement, supports, and isometric drafting.',
                'meta' => [
                    '_nyle_category' => 'Piping',
                    '_nyle_duration' => '6 Weeks',
                    '_nyle_mode' => 'Classroom & Live Online',
                    '_nyle_level' => 'Graduates & Engineers',
                ],
            ],
            [
                'post_title' => 'SP3D (SmartPlant 3D) Plant Design',
                'post_content' => 'Integrated 3D plant modelling covering equipment, piping routing, structural pipe racks, supports, clash checks, and deliverables.',
                'meta' => [
                    '_nyle_category' => 'Piping & 3D Modelling',
                    '_nyle_duration' => '8 Weeks',
                    '_nyle_mode' => 'Classroom & Live Online',
                    '_nyle_level' => 'Beginner to Job-Ready',
                ],
            ],
            [
                'post_title' => 'AVEVA E3D (Everything3D) Plant Design',
                'post_content' => 'Complete AVEVA E3D modelling across equipment, piping, structural steel, cable trays, clash detection, Draw GA drawings, and Isodraft.',
                'meta' => [
                    '_nyle_category' => 'Piping & 3D Modelling',
                    '_nyle_duration' => '8 Weeks',
                    '_nyle_mode' => 'Classroom & Live Online',
                    '_nyle_level' => 'Beginner to Job-Ready',
                ],
            ],
            [
                'post_title' => 'Civil & Structural Industrial Design',
                'post_content' => 'Design and detailing of industrial steel pipe racks, equipment foundations, platforms, structures, and interdisciplinary plant coordination.',
                'meta' => [
                    '_nyle_category' => 'Civil & Structural',
                    '_nyle_duration' => '6 Weeks',
                    '_nyle_mode' => 'Classroom & Live Online',
                    '_nyle_level' => 'Civil & Structural Engineers',
                ],
            ],
            [
                'post_title' => 'Electrical & Instrumentation (E&I) Engineering',
                'post_content' => 'Industrial electrical distribution, cable tray routing, earthing layouts, instrumentation loops, control valves, and P&ID deliverables.',
                'meta' => [
                    '_nyle_category' => 'Electrical & Instrumentation',
                    '_nyle_duration' => '6 Weeks',
                    '_nyle_mode' => 'Classroom & Live Online',
                    '_nyle_level' => 'EEE / ECE / EIE Engineers',
                ],
            ],
            [
                'post_title' => 'AutoCAD Plant 3D & P&ID Drafting',
                'post_content' => 'Spec-driven 3D piping, intelligent P&ID diagrams, ISA symbols, line lists, orthographic views, and piping isometrics.',
                'meta' => [
                    '_nyle_category' => 'Piping & E&I CAD',
                    '_nyle_duration' => '6 Weeks',
                    '_nyle_mode' => 'Classroom & Live Online',
                    '_nyle_level' => 'Beginner to Intermediate',
                ],
            ],
        ];

        self::insert_if_empty('nyle_course', $courses);

        $internships = [
            [
                'post_title' => 'Piping & 3D Plant Design Internship (SP3D / E3D)',
                'post_content' => 'Work alongside senior Nyle engineers on live sample piping layouts, SP3D/AVEVA E3D modelling, P&ID markups, and isometric deliverables.',
                'meta' => [
                    '_nyle_department' => 'Piping Engineering',
                    '_nyle_duration' => '3 Months',
                    '_nyle_mode' => 'On-site / Hybrid',
                    '_nyle_eligibility' => 'Mechanical & Chemical graduates / diploma holders',
                ],
            ],
            [
                'post_title' => 'Civil & Structural Plant Internship',
                'post_content' => 'Hands-on project exposure in steel pipe racks, equipment foundations, structural detailing, and clash coordination.',
                'meta' => [
                    '_nyle_department' => 'Civil & Structural',
                    '_nyle_duration' => '2–3 Months',
                    '_nyle_mode' => 'On-site / Hybrid',
                    '_nyle_eligibility' => 'Civil & Structural engineering students / graduates',
                ],
            ],
            [
                'post_title' => 'Electrical & Instrumentation (E&I) Internship',
                'post_content' => 'Practical exposure in cable tray routing, instrumentation loop diagrams, P&IDs, and industrial plant E&I schedules.',
                'meta' => [
                    '_nyle_department' => 'Electrical & Instrumentation',
                    '_nyle_duration' => '2–3 Months',
                    '_nyle_mode' => 'On-site / Hybrid',
                    '_nyle_eligibility' => 'EEE, ECE & EIE engineering students / graduates',
                ],
            ],
        ];

        self::insert_if_empty('nyle_internship', $internships);

        $employees = [
            [
                'post_title' => 'Lead Piping, SP3D & E3D Specialist',
                'post_content' => 'Specializes in EPC piping layout, ASME codes, SP3D, AVEVA E3D, and AutoCAD Plant 3D project execution.',
                'meta' => [
                    '_nyle_role' => 'Principal Trainer & Piping Lead',
                    '_nyle_department' => 'Piping Engineering',
                    '_nyle_exp' => '12+ yrs exp',
                ],
            ],
            [
                'post_title' => 'Senior Civil & Structural Lead',
                'post_content' => 'Guides trainees and interns on industrial steel pipe racks, equipment foundations, and structural coordination.',
                'meta' => [
                    '_nyle_role' => 'Structural Design Mentor',
                    '_nyle_department' => 'Civil & Structural',
                    '_nyle_exp' => '10+ yrs exp',
                ],
            ],
            [
                'post_title' => 'E&I Engineering Coordinator',
                'post_content' => 'Handles P&ID instrumentation standards, cable tray layouts, control loops, and internship project mentoring.',
                'meta' => [
                    '_nyle_role' => 'Electrical & Instrumentation Mentor',
                    '_nyle_department' => 'Electrical & Instrumentation',
                    '_nyle_exp' => '8+ yrs exp',
                ],
            ],
        ];

        self::insert_if_empty('nyle_employee', $employees);

        $jobs = [
            [
                'post_title' => 'Junior Piping & 3D Plant Engineer',
                'post_content' => 'Support 3D plant modelling (SP3D / E3D), piping layout, GA drawings, and MTO generation under senior engineering leads.',
                'meta' => [
                    '_nyle_department' => 'Piping Engineering',
                    '_nyle_type' => 'Full-time',
                    '_nyle_exp' => '0–2 Years',
                    '_nyle_location' => 'On-site / Hybrid',
                ],
            ],
            [
                'post_title' => 'Civil & Structural Design Trainer',
                'post_content' => 'Deliver practical industrial structural design batches, mentor interns, and review steel/foundation deliverables.',
                'meta' => [
                    '_nyle_department' => 'Civil & Structural',
                    '_nyle_type' => 'Full-time / Part-time',
                    '_nyle_exp' => '3+ Years',
                    '_nyle_location' => 'On-site / Hybrid',
                ],
            ],
            [
                'post_title' => 'Electrical & Instrumentation Trainer',
                'post_content' => 'Lead E&I industrial training modules covering cable trays, P&IDs, control loops, and engineering schedules.',
                'meta' => [
                    '_nyle_department' => 'Electrical & Instrumentation',
                    '_nyle_type' => 'Full-time / Part-time',
                    '_nyle_exp' => '3+ Years',
                    '_nyle_location' => 'On-site / Hybrid',
                ],
            ],
        ];

        self::insert_if_empty('nyle_job', $jobs);
    }

    private static function insert_if_empty(string $post_type, array $items): void {
        $existing = get_posts([
            'post_type' => $post_type,
            'post_status' => 'any',
            'numberposts' => 1,
        ]);
        if (!empty($existing)) {
            return;
        }
        foreach ($items as $item) {
            $post_id = wp_insert_post([
                'post_type' => $post_type,
                'post_status' => 'publish',
                'post_title' => $item['post_title'],
                'post_content' => $item['post_content'],
            ]);
            if ($post_id && !is_wp_error($post_id) && !empty($item['meta'])) {
                foreach ($item['meta'] as $k => $v) {
                    update_post_meta($post_id, $k, $v);
                }
            }
        }
    }
}
