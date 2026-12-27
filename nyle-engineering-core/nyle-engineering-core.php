<?php
/**
 * Plugin Name: Nyle Engineering Core
 * Description: Courses, Internships, Employees, Careers, Engineering Services, Enquiry Mobile Alerts (Email + SMS/WhatsApp Webhook), and User Login Mobile Notifications for Nyle Engineering Solutions.
 * Version: 1.1.0
 * Author: Nyle Engineering Solutions
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Text Domain: nyle-engineering
 */

if (!defined('ABSPATH')) {
    exit;
}

define('NYLE_CORE_VERSION', '1.1.0');
define('NYLE_CORE_PATH', plugin_dir_path(__FILE__));
define('NYLE_CORE_URL', plugin_dir_url(__FILE__));

require_once NYLE_CORE_PATH . 'includes/class-nyle-activator.php';
require_once NYLE_CORE_PATH . 'includes/class-nyle-post-types.php';
require_once NYLE_CORE_PATH . 'includes/class-nyle-enquiries.php';
require_once NYLE_CORE_PATH . 'includes/class-nyle-user-mobile.php';
require_once NYLE_CORE_PATH . 'includes/class-nyle-admin.php';

register_activation_hook(__FILE__, ['Nyle_Activator', 'activate']);

add_action('init', ['Nyle_Post_Types', 'register']);
add_action('init', ['Nyle_Post_Types', 'maybe_flush_rewrites'], 99);
add_action('template_redirect', ['Nyle_Post_Types', 'redirect_old_urls'], 5);
add_action('init', ['Nyle_Enquiries', 'init']);
add_action('init', ['Nyle_User_Mobile', 'init']);
add_action('admin_menu', ['Nyle_Admin', 'register_menus']);
add_action('admin_init', ['Nyle_Admin', 'register_settings']);
