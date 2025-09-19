<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="bg-gray-800 text-white p-8">
  <div class="container mx-auto flex justify-between items-center">
    <h1 class="text-2xl font-bold">
      <a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a>
    </h1>

    <!-- Menu -->
    <nav>
      <?php
      wp_nav_menu([
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'flex space-x-4',
        'fallback_cb'    => false
      ]);
      ?>
    </nav>
  </div>
</header>