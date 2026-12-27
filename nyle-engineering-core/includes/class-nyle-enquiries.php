<?php
if (!defined('ABSPATH')) {
    exit;
}

class Nyle_Enquiries {
    public static function init(): void {
        add_action('wp_ajax_nyle_submit_enquiry', [self::class, 'handle_ajax_submit']);
        add_action('wp_ajax_nopriv_nyle_submit_enquiry', [self::class, 'handle_ajax_submit']);

        add_action('rest_api_init', [self::class, 'register_rest_routes']);
    }

    public static function register_rest_routes(): void {
        register_rest_route('nyle/v1', '/catalog', [
            'methods' => 'GET',
            'callback' => [self::class, 'rest_catalog'],
            'permission_callback' => '__return_true',
        ]);
    }

    public static function rest_catalog(WP_REST_Request $request): WP_REST_Response {
        $q = strtolower(sanitize_text_field((string) $request->get_param('q')));
        $courses = self::query_items('nyle_course', ['_nyle_category', '_nyle_duration', '_nyle_mode', '_nyle_level'], $q);
        $internships = self::query_items('nyle_internship', ['_nyle_department', '_nyle_duration', '_nyle_mode', '_nyle_eligibility'], $q);
        $employees = self::query_items('nyle_employee', ['_nyle_role', '_nyle_department', '_nyle_exp'], '');
        $jobs = self::query_items('nyle_job', ['_nyle_department', '_nyle_type', '_nyle_exp', '_nyle_location'], $q);

        return new WP_REST_Response([
            'courses' => $courses,
            'internships' => $internships,
            'employees' => $employees,
            'jobs' => $jobs,
        ], 200);
    }

    private static function query_items(string $post_type, array $meta_keys, string $q): array {
        $posts = get_posts([
            'post_type' => $post_type,
            'post_status' => 'publish',
            'numberposts' => 50,
            'orderby' => 'ID',
            'order' => 'ASC',
        ]);

        $out = [];
        foreach ($posts as $p) {
            $item = [
                'id' => $p->ID,
                'title' => html_entity_decode($p->post_title, ENT_QUOTES, 'UTF-8'),
                'url' => get_permalink($p),
                'summary' => html_entity_decode(Nyle_Post_Types::summary($p), ENT_QUOTES, 'UTF-8'),
            ];
            $haystack = strtolower($item['title'] . ' ' . $item['summary'] . ' ' . wp_strip_all_tags($p->post_content));
            foreach ($meta_keys as $key) {
                $clean = str_replace('_nyle_', '', $key);
                $val = (string) get_post_meta($p->ID, $key, true);
                $item[$clean] = $val;
                $haystack .= ' ' . strtolower($val);
            }
            if ($q === '' || str_contains($haystack, $q)) {
                $out[] = $item;
            }
        }
        return $out;
    }

    public static function handle_ajax_submit(): void {
        check_ajax_referer('nyle_enquiry_nonce', 'nonce');

        $allowed_types = ['course', 'internship', 'career', 'service', 'general'];
        $type = sanitize_key($_POST['type'] ?? 'course');
        if (!in_array($type, $allowed_types, true)) {
            $type = 'course';
        }

        $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
        $mobile = sanitize_text_field(wp_unslash($_POST['mobile'] ?? ''));
        $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
        $program = sanitize_text_field(wp_unslash($_POST['program_or_role'] ?? ''));
        $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            wp_send_json_error(['message' => 'Please enter your full name (2–100 characters).'], 400);
        }

        $digits = preg_replace('/\D+/', '', $mobile);
        if (strlen($digits) < 7 || strlen($digits) > 15) {
            wp_send_json_error(['message' => 'Please enter a valid mobile number (7–15 digits).'], 400);
        }

        if (!empty($_POST['email']) && !is_email($email)) {
            wp_send_json_error(['message' => 'Please enter a valid email address.'], 400);
        }

        global $wpdb;
        $table = $wpdb->prefix . 'nyle_enquiries';
        $ref = 'NYLE-' . gmdate('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $inserted = $wpdb->insert(
            $table,
            [
                'reference_code' => $ref,
                'enquiry_type' => $type,
                'full_name' => $name,
                'mobile_number' => $mobile,
                'email' => $email,
                'program_or_role' => $program,
                'message' => $message,
                'status' => 'new',
            ],
            ['%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s']
        );

        if ($inserted === false) {
            wp_send_json_error(['message' => 'Could not save your enquiry. Please try again.'], 500);
        }

        self::notify_admin([
            'event' => 'new_enquiry',
            'reference_code' => $ref,
            'type' => $type,
            'name' => $name,
            'mobile' => $mobile,
            'email' => $email,
            'program_or_role' => $program,
            'message' => $message,
        ]);

        wp_send_json_success([
            'reference_code' => $ref,
            'message' => "Submitted! Reference ID: {$ref}. Our team has received your mobile number and will contact you shortly.",
        ]);
    }

    public static function notify_admin(array $payload): void {
        $admin_email = get_option('nyle_company_email') ?: get_option('admin_email');
        $subject = sprintf(
            '[Nyle Engineering] %s: %s (%s)',
            ucfirst($payload['type'] ?? 'Enquiry'),
            $payload['name'] ?? 'Visitor',
            $payload['mobile'] ?? ''
        );

        $body = implode("\n", [
            'New notification from Nyle Engineering Solutions website:',
            '--------------------------------------------------',
            'Reference ID: ' . ($payload['reference_code'] ?? 'N/A'),
            'Type:         ' . ($payload['type'] ?? ''),
            'Name:         ' . ($payload['name'] ?? ''),
            'Mobile:       ' . ($payload['mobile'] ?? ''),
            'Email:        ' . ($payload['email'] ?: 'Not provided'),
            'Program/Role: ' . ($payload['program_or_role'] ?: 'N/A'),
            'Message:      ' . ($payload['message'] ?: 'None'),
            '--------------------------------------------------',
            'View all leads in WP Admin -> Nyle Engineering -> Enquiries.',
        ]);

        if ($admin_email && is_email($admin_email)) {
            wp_mail($admin_email, $subject, $body);
        }

        // Optional SMS / WhatsApp Webhook (e.g. Twilio, Fast2SMS, MSG91, WhatsApp Cloud API, Make/n8n)
        $webhook_url = trim((string) get_option('nyle_sms_webhook_url', ''));
        if ($webhook_url !== '' && filter_var($webhook_url, FILTER_VALIDATE_URL)) {
            $payload['admin_mobile'] = (string) get_option('nyle_admin_whatsapp', '');
            wp_remote_post($webhook_url, [
                'timeout' => 5,
                'blocking' => false,
                'headers' => ['Content-Type' => 'application/json'],
                'body' => wp_json_encode($payload),
            ]);
        }
    }
}
