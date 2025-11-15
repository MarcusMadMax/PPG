<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <link rel="stylesheet" href="<?php echo get_template_directory_uri()?>/style.css">
  <title>PPG</title>

  <?php wp_head()?>

</head>

<body>

  <header>
      <nav id="nav">
        <div class="logo">
          <a href="<?php echo 'https://ppgevents.co.nz'; ?>"><img src="<?php echo get_template_directory_uri()?>/assets/img/logos/PPG Events_Logo.svg" alt="PPG logo" /></a>
        </div>
        <input type="checkbox" class="menu-btn" id="menu-btn" />
        <label for="menu-btn" class="menu-icon">
          <span class="menu-icon__line"></span>
        </label>

          <?php 
            wp_nav_menu(
              array( 
                'theme_location' => 'main-menu',
                'container' => 'ul',
                )
              );
          ?>

      </nav>
    </header>
