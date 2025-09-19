<footer class="bg-gray-900 text-white p-8 mt-8">
  <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
    <?php if (is_active_sidebar('footer-1')) dynamic_sidebar('footer-1'); ?>
    <?php if (is_active_sidebar('footer-2')) dynamic_sidebar('footer-2'); ?>

    <div>
      <h3 class="text-lg font-semibold mb-2">Follow Us</h3>
      <ul class="flex space-x-3">
        <li><a href="https://x.com/" class="hover:text-blue-400">Twitter</a></li>
        <li><a href="https://facebook.com/" class="hover:text-blue-600">Facebook</a></li>
        <li><a href="https://instagram.com/" class="hover:text-pink-500">Instagram</a></li>
      </ul>
    </div>
  </div>
  <div class="text-center text-gray-400 mt-6">
    &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>
  </div>
  <?php wp_footer(); ?>
</footer>
</body>
</html>
