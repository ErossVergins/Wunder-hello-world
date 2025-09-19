<div class="container mx-auto flex flex-col md:flex-row gap-6">
  <div class="w-full md:w-3/4 bg-gray-50 py-8 rounded">
    <h2 class="text-3xl font-bold mb-6 text-center">Recent Projects</h2>

    <?php
    $projects = new WP_Query([
      'post_type'      => 'project',
      'posts_per_page' => 4
    ]);

    if ($projects->have_posts()) :
      echo '<div class="grid md:grid-cols-2 gap-6">';
      while ($projects->have_posts()) :
        $projects->the_post(); ?>

        <article <?php post_class('bg-white rounded shadow p-4'); ?>>
          <?php if (has_post_thumbnail()) : ?>
            <a href="<?php the_permalink(); ?>">
              <?php the_post_thumbnail('medium', [
                'class' => 'rounded mb-3 w-full h-48 object-cover'
              ]); ?>
            </a>
          <?php endif; ?>

          <h3 class="text-xl font-semibold mb-2">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          </h3>

          <p><?php echo wp_trim_words(get_the_content(), 15); ?></p>
        </article>

      <?php
      endwhile;
      echo '</div>';
      wp_reset_postdata();
    else :
      echo '<p>No projects found.</p>';
    endif;
    ?>
</div>