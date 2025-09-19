<aside class="md:w-1/4 bg-gray-100 p-4 rounded mx-auto align-middle">
    <?php if (is_active_sidebar('sidebar-1')) : ?>
      <?php dynamic_sidebar('sidebar-1'); ?>
    <?php else: ?>
      <p>Add widgets in WP Admin → Appearance → Widgets</p>
    <?php endif; ?>
  </aside>
</div>