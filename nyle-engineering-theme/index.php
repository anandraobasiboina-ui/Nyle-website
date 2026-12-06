<?php
get_header();
?>
<main class="wrap" style="padding:48px 20px">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article style="margin-bottom:36px">
      <h1><?php the_title(); ?></h1>
      <div><?php the_content(); ?></div>
    </article>
  <?php endwhile; else : ?>
    <p>No content found.</p>
  <?php endif; ?>
</main>
<?php
get_footer();
