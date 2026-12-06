<?php
if (!defined('ABSPATH')) {
    exit;
}

class Nyle_Admin {
    public static function register_menus(): void {
        add_menu_page(
            'Nyle Engineering Leads',
            'Nyle Engineering',
            'manage_options',
            'nyle-enquiries',
            [self::class, 'render_enquiries_page'],
            'dashicons-building',
            26
        );

        add_submenu_page(
            'nyle-enquiries',
            'Enquiries & Mobile Leads',
            'Enquiries & Leads',
            'manage_options',
            'nyle-enquiries',
            [self::class, 'render_enquiries_page']
        );

        add_submenu_page(
            'nyle-enquiries',
            'Nyle Settings & Mobile Alerts',
            'Settings & Alerts',
            'manage_options',
            'nyle-settings',
            [self::class, 'render_settings_page']
        );
    }

    public static function register_settings(): void {
        register_setting('nyle_settings_group', 'nyle_company_phone', ['sanitize_callback' => 'sanitize_text_field']);
        register_setting('nyle_settings_group', 'nyle_company_email', ['sanitize_callback' => 'sanitize_email']);
        register_setting('nyle_settings_group', 'nyle_company_city', ['sanitize_callback' => 'sanitize_text_field']);
        register_setting('nyle_settings_group', 'nyle_admin_whatsapp', ['sanitize_callback' => 'sanitize_text_field']);
        register_setting('nyle_settings_group', 'nyle_sms_webhook_url', ['sanitize_callback' => 'esc_url_raw']);
        register_setting('nyle_settings_group', 'nyle_notify_on_login', ['sanitize_callback' => 'sanitize_text_field']);
    }

    public static function render_enquiries_page(): void {
        if (!current_user_can('manage_options')) {
            return;
        }

        global $wpdb;
        $table = $wpdb->prefix . 'nyle_enquiries';

        // Handle status update or delete
        if (isset($_POST['nyle_action'], $_POST['enquiry_id']) && check_admin_referer('nyle_manage_enquiry')) {
            $id = absint($_POST['enquiry_id']);
            if ($_POST['nyle_action'] === 'update_status') {
                $status = sanitize_key($_POST['status'] ?? 'new');
                if (in_array($status, ['new', 'contacted', 'enrolled', 'closed'], true)) {
                    $wpdb->update($table, ['status' => $status], ['id' => $id], ['%s'], ['%d']);
                }
            } elseif ($_POST['nyle_action'] === 'delete') {
                $wpdb->delete($table, ['id' => $id], ['%d']);
            }
        }

        $rows = $wpdb->get_results("SELECT * FROM {$table} ORDER BY id DESC LIMIT 250");
        ?>
        <div class="wrap">
            <h1>Nyle Engineering — Enquiries, Internships &amp; Mobile Leads</h1>
            <p>All student enquiries, internship applications, job applications, and service requests with visitor mobile numbers.</p>
            <table class="widefat fixed striped">
                <thead>
                    <tr>
                        <th>Ref</th>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Mobile Number</th>
                        <th>Email</th>
                        <th>Program / Role</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($rows)) : ?>
                    <tr><td colspan="9">No enquiries submitted yet.</td></tr>
                <?php else : ?>
                    <?php foreach ($rows as $r) :
                        $tel_digits = preg_replace('/\D+/', '', $r->mobile_number);
                    ?>
                        <tr>
                            <td><strong><?php echo esc_html($r->reference_code); ?></strong><br><small><?php echo esc_html($r->created_at); ?></small></td>
                            <td><?php echo esc_html(ucfirst($r->enquiry_type)); ?></td>
                            <td><strong><?php echo esc_html($r->full_name); ?></strong></td>
                            <td>
                                <a href="tel:<?php echo esc_attr($r->mobile_number); ?>"><strong><?php echo esc_html($r->mobile_number); ?></strong></a>
                                <?php if ($tel_digits) : ?>
                                    <br><a href="https://wa.me/<?php echo esc_attr($tel_digits); ?>" target="_blank" rel="noopener">WhatsApp</a>
                                <?php endif; ?>
                            </td>
                            <td><?php echo esc_html($r->email ?: '—'); ?></td>
                            <td><?php echo esc_html($r->program_or_role ?: '—'); ?></td>
                            <td><?php echo esc_html($r->message ?: '—'); ?></td>
                            <td>
                                <form method="post" style="display:flex;gap:4px;align-items:center">
                                    <?php wp_nonce_field('nyle_manage_enquiry'); ?>
                                    <input type="hidden" name="nyle_action" value="update_status">
                                    <input type="hidden" name="enquiry_id" value="<?php echo esc_attr((string) $r->id); ?>">
                                    <select name="status">
                                        <?php foreach (['new', 'contacted', 'enrolled', 'closed'] as $st) : ?>
                                            <option value="<?php echo esc_attr($st); ?>" <?php selected($r->status, $st); ?>><?php echo esc_html(ucfirst($st)); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="button button-small" type="submit">Save</button>
                                </form>
                            </td>
                            <td>
                                <form method="post" onsubmit="return confirm('Delete this enquiry?');">
                                    <?php wp_nonce_field('nyle_manage_enquiry'); ?>
                                    <input type="hidden" name="nyle_action" value="delete">
                                    <input type="hidden" name="enquiry_id" value="<?php echo esc_attr((string) $r->id); ?>">
                                    <button class="button button-small button-link-delete" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    public static function render_settings_page(): void {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1>Nyle Engineering Settings &amp; Admin Mobile Notifications</h1>
            <form method="post" action="options.php">
                <?php settings_fields('nyle_settings_group'); ?>
                <table class="form-table">
                    <tr>
                        <th><label for="nyle_company_phone">Company Phone (Shown in Header &amp; Footer)</label></th>
                        <td><input type="text" id="nyle_company_phone" name="nyle_company_phone" value="<?php echo esc_attr((string) get_option('nyle_company_phone')); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th><label for="nyle_company_email">Admin Notification Email</label></th>
                        <td><input type="email" id="nyle_company_email" name="nyle_company_email" value="<?php echo esc_attr((string) get_option('nyle_company_email')); ?>" class="regular-text">
                        <p class="description">Every enquiry and login/registration mobile number alert is emailed here via <code>wp_mail()</code>.</p></td>
                    </tr>
                    <tr>
                        <th><label for="nyle_company_city">Office Location / City</label></th>
                        <td><input type="text" id="nyle_company_city" name="nyle_company_city" value="<?php echo esc_attr((string) get_option('nyle_company_city')); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th><label for="nyle_admin_whatsapp">Admin Mobile / WhatsApp Number</label></th>
                        <td><input type="text" id="nyle_admin_whatsapp" name="nyle_admin_whatsapp" value="<?php echo esc_attr((string) get_option('nyle_admin_whatsapp')); ?>" class="regular-text" placeholder="9198XXXXXXXX">
                        <p class="description">Include country code without + (e.g. 919876543210). Used by SMS/WhatsApp webhook alerts.</p></td>
                    </tr>
                    <tr>
                        <th><label for="nyle_sms_webhook_url">SMS / WhatsApp Webhook URL (Optional)</label></th>
                        <td><input type="url" id="nyle_sms_webhook_url" name="nyle_sms_webhook_url" value="<?php echo esc_attr((string) get_option('nyle_sms_webhook_url')); ?>" class="large-text" placeholder="https://hook.example.com/whatsapp-alert">
                        <p class="description">Connect Fast2SMS, MSG91, Twilio, WhatsApp Cloud API, Make, or n8n to push visitor mobile numbers directly to your phone.</p></td>
                    </tr>
                    <tr>
                        <th><label for="nyle_notify_on_login">Notify Admin on Member Login</label></th>
                        <td>
                            <label>
                                <input type="checkbox" id="nyle_notify_on_login" name="nyle_notify_on_login" value="1" <?php checked(get_option('nyle_notify_on_login', '1'), '1'); ?>>
                                Send user's mobile number &amp; email to Admin whenever a registered member logs in
                            </label>
                        </td>
                    </tr>
                </table>
                <?php submit_button('Save Settings'); ?>
            </form>
        </div>
        <?php
    }
}
