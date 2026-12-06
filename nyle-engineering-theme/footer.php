<?php
if (!defined('ABSPATH')) {
    exit;
}
$phone = get_option('nyle_company_phone', '+91 XXXXX XXXXX');
$email = get_option('nyle_company_email', get_option('admin_email'));
$city  = get_option('nyle_company_city', 'Your City, India');
$icon  = get_template_directory_uri() . '/assets/images/nyle-icon.png';
?>
<footer><div class="wrap">
  <div class="cols">
    <div>
      <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">
        <img class="logo-img" src="<?php echo esc_url($icon); ?>" alt="Nyle Engineering Solutions logo" width="40" height="40">
        <span>Nyle Engineering Solutions</span>
      </a>
      <p>Industrial engineering training, internships, and multi-discipline engineering services.</p>
    </div>
    <div><h4>Training Disciplines</h4><ul>
      <li><a href="#courses">Piping (SP3D, E3D &amp; Plant 3D)</a></li>
      <li><a href="#courses">Civil &amp; Structural</a></li>
      <li><a href="#courses">Electrical Engineering</a></li>
      <li><a href="#courses">Instrumentation &amp; P&amp;ID</a></li>
    </ul></div>
    <div><h4>Company</h4><ul>
      <li><a href="#internships">Internships</a></li>
      <li><a href="#services">Engineering Services</a></li>
      <li><a href="#team">Team &amp; Employees</a></li>
      <li><a href="#careers">Careers</a></li>
      <li><a href="<?php echo esc_url(wp_login_url()); ?>">Member / Admin Login</a></li>
    </ul></div>
    <div><h4>Contact &amp; SEO</h4><ul>
      <li><?php echo esc_html($city); ?></li>
      <li><?php echo esc_html($phone); ?></li>
      <li><?php echo esc_html($email); ?></li>
      <li><a href="<?php echo esc_url(home_url('/wp-sitemap.xml')); ?>">WordPress Sitemap</a></li>
    </ul></div>
  </div>
  <div class="copy"><span>&copy; <?php echo esc_html(gmdate('Y')); ?> Nyle Engineering Solutions. All rights reserved.</span><span>Powered by WordPress</span></div>
</div></footer>
<a class="back-to-top" id="backToTop" href="#top" aria-label="Back to top" hidden>&uarr;</a>
<?php wp_footer(); ?>
</body>
</html>
