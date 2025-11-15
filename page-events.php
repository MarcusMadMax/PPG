<?php get_header()?>

  <div data-index="0" class='wrapper queenstown-generic'>
      <div class="bg-img">
        <img src="<?php echo get_template_directory_uri()?>/assets/img/what-we-do/events.jpg" alt="">
      </div>
      <main class="queenstown">
        <div class="temabuilding">
          <div id="teambuilding-article">
            <div id="teambuilding-article-header">
              <h1 class="header-text"><?php the_title()?></h1>
            </div>
          <div class="teambuilding-article-paragraph">
            <?php the_content()?>
          </div>
          <div class="teambuilding-article-img">
            <img src="<?php echo get_field('bottom_image')?>">
          </div>
        </div>
        <div id="dynamics">
          <h3><?php echo get_field('slide_in_text1')?></h3>
        </div>
        <div id="support">
          <h3><?php echo get_field('slide_in_text2')?></h3>
        </div>
      </div>
    </main>
  </div>

<?php get_footer()?>