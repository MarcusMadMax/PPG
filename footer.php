    <footer>
      <img class="cover-top" src="<?php echo get_template_directory_uri()?>/assets/img/backgrounds/footer-background-dark1.svg" alt="">
      <div class="footer-content">
        <div class="footer-content-top">
          <div class="footer-address">
            <div class="footer-mail footer-contact">
              <i class="far fa-envelope"></i>
              <a href="mailto:info@ppgevents.co.nz">info@ppgevents.co.nz</a>
            </div>
            <div class="footer-phone footer-contact">
              <i class="fas fa-mobile-alt"></i>
              <a href="tel:09 30 4 0036">+64 9 30 4 0036</a>
            </div>
          </div>
          <div class="footer-social">
            <a href="https://www.facebook.com/parnellpartnersgroup/" target="_blank"><i
                class="fab fa-facebook"></i></a>
            <a href="https://nz.linkedin.com/company/parnell-partners-group" target="_blank"><i
                class="fab fa-linkedin-in"></i></a>
          </div>
          <div class="privacy-policy">
            <a href="<?php echo get_template_directory_uri()?>/assets/privacy-policy/privacy-policy-mobile-app.pdf" target="_blank">Events App Privacy Policy</a>
          </div>
        </div>
        <div class="footer-links">
            <?php 
                wp_nav_menu( array( 
                'theme_location' => 'footer-menu',
                'container' => 'ul',
                'menu_class' => 'list-item'
                ));
            ?>
        </div>
      </div>
      <!-- <div class="color"></div> -->
    </footer>
  </div>

  <?php wp_footer()?>
</body>

</html>