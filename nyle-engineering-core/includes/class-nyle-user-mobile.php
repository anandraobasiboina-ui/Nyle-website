<?php
if (!defined('ABSPATH')) {
    exit;
}

class Nyle_User_Mobile {
    public static function init(): void {
        // Add Mobile Number field on WordPress registration form
        add_action('register_form', [self::class, 'render_register_field']);
        add_filter('registration_errors', [self::class, 'validate_register_field'], 10, 3);
        add_action('user_register', [self::class, 'save_register_field']);

        // Show & save Mobile Number on WP User Profile
        add_action('show_user_profile', [self::class, 'render_profile_field']);
        add_action('edit_user_profile', [self::class, 'render_profile_field']);
        add_action('personal_options_update', [self::class, 'save_profile_field']);
        add_action('edit_user_profile_update', [self::class, 'save_profile_field']);

        // Send user's mobile number to Admin when a user logs in (if enabled in settings)
        add_action('wp_login', [self::class, 'notify_admin_on_login'], 10, 2);
    }

    public static function render_register_field(): void {
        $mobile = isset($_POST['nyle_mobile']) ? sanitize_text_field(wp_unslash($_POST['nyle_mobile'])) : '';
        ?>
        <p>
            <label for="nyle_mobile">Mobile Number<br>
                <input type="tel" name="nyle_mobile" id="nyle_mobile" class="input" value="<?php echo esc_attr($mobile); ?>" size="25" required placeholder="+91 98XXXXXXXX">
            </label>
        </p>
        <?php
    }

    public static function validate_register_field(WP_Error $errors, string $sanitized_user_login, string $user_email): WP_Error {
        $mobile = sanitize_text_field(wp_unslash($_POST['nyle_mobile'] ?? ''));
        $digits = preg_replace('/\D+/', '', $mobile);
        if (strlen($digits) < 7 || strlen($digits) > 15) {
            $errors->add('nyle_mobile_error', '<strong>Error</strong>: Please enter a valid mobile number (7–15 digits).');
        }
        return $errors;
    }

    public static function save_register_field(int $user_id): void {
        if (!isset($_POST['nyle_mobile'])) {
            return;
        }
        $mobile = sanitize_text_field(wp_unslash($_POST['nyle_mobile']));
        update_user_meta($user_id, 'nyle_mobile', $mobile);

        $user = get_userdata($user_id);
        if ($user) {
            Nyle_Enquiries::notify_admin([
                'event' => 'user_registered',
                'reference_code' => 'REG-' . $user_id,
                'type' => 'registration',
                'name' => $user->display_name ?: $user->user_login,
                'mobile' => $mobile,
                'email' => $user->user_email,
                'program_or_role' => 'New User Registration',
                'message' => 'User registered on WordPress with mobile number.',
            ]);
        }
    }

    public static function render_profile_field(WP_User $user): void {
        $mobile = get_user_meta($user->ID, 'nyle_mobile', true);
        ?>
        <h3>Contact Information</h3>
        <table class="form-table">
            <tr>
                <th><label for="nyle_mobile">Mobile Number</label></th>
                <td>
                    <input type="tel" name="nyle_mobile" id="nyle_mobile" value="<?php echo esc_attr((string) $mobile); ?>" class="regular-text">
                    <p class="description">Stored with your Nyle Engineering Solutions account and sent to admin alerts.</p>
                </td>
            </tr>
        </table>
        <?php
    }

    public static function save_profile_field(int $user_id): void {
        if (!current_user_can('edit_user', $user_id) || !isset($_POST['nyle_mobile'])) {
            return;
        }
        update_user_meta($user_id, 'nyle_mobile', sanitize_text_field(wp_unslash($_POST['nyle_mobile'])));
    }

    public static function notify_admin_on_login(string $user_login, WP_User $user): void {
        if (get_option('nyle_notify_on_login', '1') !== '1') {
            return;
        }
        if (user_can($user, 'manage_options')) {
            return;
        }

        $mobile = (string) get_user_meta($user->ID, 'nyle_mobile', true);
        Nyle_Enquiries::notify_admin([
            'event' => 'user_login',
            'reference_code' => 'LOGIN-' . $user->ID . '-' . time(),
            'type' => 'user_login',
            'name' => $user->display_name ?: $user_login,
            'mobile' => $mobile ?: 'Not set on profile',
            'email' => $user->user_email,
            'program_or_role' => 'Website Member Login',
            'message' => 'User logged into Nyle Engineering Solutions WordPress portal.',
        ]);
    }
}
