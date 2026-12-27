<?php
get_header();

$sections = [
    'nyle_course' => [
        'label' => 'Courses', 'anchor' => 'courses', 'more' => 'Other courses', 'type' => 'course', 'cta' => 'Enquire about this course',
        'facts' => ['_nyle_category' => 'Discipline', '_nyle_duration' => 'Duration', '_nyle_mode' => 'Mode', '_nyle_level' => 'Level'],
    ],
    'nyle_internship' => [
        'label' => 'Internships', 'anchor' => 'internships', 'more' => 'Other internships', 'type' => 'internship', 'cta' => 'Apply for this internship',
        'facts' => ['_nyle_department' => 'Department', '_nyle_duration' => 'Duration', '_nyle_mode' => 'Mode', '_nyle_eligibility' => 'Eligibility'],
    ],
    'nyle_job' => [
        'label' => 'Careers', 'anchor' => 'careers', 'more' => 'Other openings', 'type' => 'career', 'cta' => 'Apply for this role',
        'facts' => ['_nyle_department' => 'Department', '_nyle_type' => 'Job type', '_nyle_exp' => 'Experience', '_nyle_location' => 'Location'],
    ],
    'nyle_employee' => [
        'label' => 'Team', 'anchor' => 'team',
        'facts' => ['_nyle_role' => 'Role', '_nyle_department' => 'Department', '_nyle_exp' => 'Experience'],
    ],
];
?>
<main id="top" class="wrap entry">
<?php while (have_posts()) : the_post();
    $section = $sections[get_post_type()] ?? null;
?>
  <nav class="breadcrumbs" aria-label="Breadcrumb">
    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> <span aria-hidden="true">/</span>
    <?php if ($section) : ?>
      <a href="<?php echo esc_url(home_url('/#' . $section['anchor'])); ?>"><?php echo esc_html($section['label']); ?></a> <span aria-hidden="true">/</span>
    <?php endif; ?>
    <span aria-current="page"><?php the_title(); ?></span>
  </nav>
  <article>
    <h1><?php the_title(); ?></h1>
    <?php if ($section) : ?>
      <dl class="entry-facts">
        <?php foreach ($section['facts'] as $key => $label) :
          $value = (string) get_post_meta(get_the_ID(), $key, true);
          if ($value === '') {
              continue;
          }
        ?>
          <div><dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html($value); ?></dd></div>
        <?php endforeach; ?>
      </dl>
    <?php endif; ?>
    <div class="entry-content"><?php the_content(); ?></div>
    <?php if (isset($section['cta'])) : ?>
      <a class="btn" href="<?php echo esc_url(home_url('/#enquire')); ?>" data-prefill-type="<?php echo esc_attr($section['type']); ?>" data-prefill-program="<?php echo esc_attr(get_post()->post_title); ?>"><?php echo esc_html($section['cta']); ?></a>
    <?php endif; ?>
  </article>
  <?php
  $others = isset($section['more'])
      ? get_posts(['post_type' => get_post_type(), 'post_status' => 'publish', 'numberposts' => 6, 'exclude' => [get_the_ID()], 'orderby' => 'ID', 'order' => 'ASC'])
      : [];
  if ($others) : ?>
    <aside class="entry-more">
      <h2><?php echo esc_html($section['more']); ?></h2>
      <ul>
        <?php foreach ($others as $other) : ?>
          <li><a href="<?php echo esc_url(get_permalink($other)); ?>"><?php echo esc_html($other->post_title); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </aside>
  <?php endif; ?>
<?php endwhile; ?>
</main>
<?php
get_footer();
