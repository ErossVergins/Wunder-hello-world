<?php get_header(); ?>

<main class="container mx-auto py-12">
  <h1 class="text-4xl font-bold mb-6">All Projects</h1>
  
  <div class="grid md:grid-cols-3 gap-6">
    <?php if (have_posts()): while (have_posts()): the_post(); ?>
      <div class="bg-white p-4 shadow rounded">
        <?php if (has_post_thumbnail()) : ?>
          <a href="<?php the_permalink(); ?>">
            <?php the_post_thumbnail('medium', ['class' => 'rounded mb-3 w-full h-48 object-cover']); ?>
          </a>
        <?php endif; ?>
        
        <h2 class="text-2xl mb-2">
          <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>
      </div>
    <?php endwhile; else: ?>
      <p>No projects found.</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
