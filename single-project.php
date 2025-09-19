<?php get_header(); ?>

<main class="container mx-auto py-12">
  <?php if (have_posts()): while (have_posts()): the_post(); ?>
    <article class="bg-white shadow rounded p-6">
      <h1 class="text-4xl font-bold mb-4"><?php the_title(); ?></h1>
      
      <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('large', ['class' => 'rounded mb-6']); ?>
      <?php endif; ?>
      
      <div class="prose max-w-none">
        <?php the_content(); ?>
      </div>
    </article>
  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
