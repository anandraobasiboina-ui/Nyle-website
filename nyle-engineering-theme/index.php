<?php
get_header();
?>
<main id="top" class="wrap entry">
  <?php if (is_404()) : ?>
    <h1>Page not found</h1>
    <p>That page does not exist. <a href="<?php echo esc_url(home_url('/')); ?>">Go to the home page</a> to see our courses, internships and services.</p>
  <?php elseif (have_posts()) : ?>
    <?php if (!is_singular()) : ?>
      <h1><?php echo is_search() ? 'Search results' : wp_kses_post(get_the_archive_title()); ?></h1>
    <?php endif; ?>
    <?php while (have_posts()) : the_post(); ?>
      <article>
        <?php if (is_singular()) : ?>
          <h1><?php the_title(); ?></h1>
          <div class="entry-content"><?php the_content(); ?></div>
        <?php else : ?>
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <div class="entry-content"><?php the_excerpt(); ?></div>
        <?php endif; ?>
      </article>
    <?php endwhile; ?>
    <?php the_posts_pagination(); ?>
  <?php else : ?>
    <h1>No content found</h1>
  <?php endif; ?>
</main>
<?php
get_footer();
