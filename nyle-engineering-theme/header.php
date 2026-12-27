<?php
if (!defined('ABSPATH')) {
    exit;
}
$phone = nyle_company_phone();
$email = get_option('nyle_company_email', get_option('admin_email'));
$city  = nyle_company_city();
$icon  = get_template_directory_uri() . '/assets/images/nyle-icon-96.png';
$home  = is_front_page() ? '' : home_url('/'); // section links must lead back to the home page from other pages
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="announce-bar" aria-label="Highlights">
  <div class="announce-track">
    <div class="announce-group">
      <a href="<?php echo esc_url($home . '#courses'); ?>">Piping Engineering (SP3D &amp; AVEVA E3D) Industrial Batches</a><span>&#10022;</span>
      <a href="<?php echo esc_url($home . '#courses'); ?>">Civil &amp; Structural Steel Pipe Rack Design</a><span>&#10022;</span>
      <a href="<?php echo esc_url($home . '#courses'); ?>">Electrical &amp; Instrumentation P&amp;ID Workflows</a><span>&#10022;</span>
      <a href="<?php echo esc_url($home . '#internships'); ?>">Live EPC Plant Engineering Internships Open</a><span>&#10022;</span>
      <a href="<?php echo esc_url($home . '#careers'); ?>">Direct Company Roles &amp; Trainer Openings</a><span>&#10022;</span>
    </div>
    <div class="announce-group" aria-hidden="true">
      <a href="<?php echo esc_url($home . '#courses'); ?>" tabindex="-1">Piping Engineering (SP3D &amp; AVEVA E3D) Industrial Batches</a><span>&#10022;</span>
      <a href="<?php echo esc_url($home . '#courses'); ?>" tabindex="-1">Civil &amp; Structural Steel Pipe Rack Design</a><span>&#10022;</span>
      <a href="<?php echo esc_url($home . '#courses'); ?>" tabindex="-1">Electrical &amp; Instrumentation P&amp;ID Workflows</a><span>&#10022;</span>
      <a href="<?php echo esc_url($home . '#internships'); ?>" tabindex="-1">Live EPC Plant Engineering Internships Open</a><span>&#10022;</span>
      <a href="<?php echo esc_url($home . '#careers'); ?>" tabindex="-1">Direct Company Roles &amp; Trainer Openings</a><span>&#10022;</span>
    </div>
  </div>
</div>

<div class="topbar"><div class="wrap">
  <div class="topbar-info">
    <?php if ($phone !== '') : ?><span><b>Call:</b> <a href="<?php echo esc_url('tel:' . preg_replace('/[^\d+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a></span><?php endif; ?>
    <span><b>Email:</b> <?php echo esc_html($email); ?></span>
    <?php if ($city !== '') : ?><span><b>Location:</b> <?php echo esc_html($city); ?></span><?php endif; ?>
  </div>
  <div>
    <?php if (is_user_logged_in()) : ?>
      <a href="<?php echo esc_url(admin_url('admin.php?page=nyle-enquiries')); ?>">WP Admin &amp; Leads &rarr;</a>
    <?php else : ?>
      <a href="<?php echo esc_url(wp_login_url()); ?>">Member Login</a>
      <?php if (get_option('users_can_register')) : ?>
        &middot; <a href="<?php echo esc_url(wp_registration_url()); ?>">Register</a>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div></div>

<header class="nav" id="siteHeader"><div class="wrap">
  <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">
    <img class="logo-img" src="<?php echo esc_url($icon); ?>" alt="Nyle Engineering Solutions logo" width="40" height="40">
    <span>Nyle Engineering Solutions<small>Training, Internships &amp; Services</small></span>
  </a>
  <button class="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">Menu</button>
  <nav id="main-nav" aria-label="Main"><ul class="nav-links">
    <li><a href="<?php echo esc_url($home . '#courses'); ?>">Courses</a></li>
    <li><a href="<?php echo esc_url($home . '#about'); ?>">Disciplines</a></li>
    <li><a href="<?php echo esc_url($home . '#curriculum'); ?>">Modules</a></li>
    <li><a href="<?php echo esc_url($home . '#internships'); ?>">Internships</a></li>
    <li><a href="<?php echo esc_url($home . '#team'); ?>">Team</a></li>
    <li><a href="<?php echo esc_url($home . '#careers'); ?>">Careers</a></li>
    <li><a href="<?php echo esc_url($home . '#services'); ?>">Services</a></li>
    <li><a href="<?php echo esc_url($home . '#faq'); ?>">FAQ</a></li>
  </ul></nav>
  <div class="nav-actions">
    <a class="btn sm" href="<?php echo esc_url($home . '#enquire'); ?>">Enquire now</a>
  </div>
</div>
<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>
</header>
