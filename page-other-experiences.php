<?php get_header()?>

    <div data-index='5' class='wrapper generic-page'>

        <main>

            <!-------------------------------------------------->
            <!----------------- Top Section ------------------>
            <!-------------------------------------------------->
            <div class="top-section">
                <a href="/PPG/queenstown"><i class="fas fa-arrow-left"></i></a>
                <div class="main-img translate" data-speed="0.15">
                    <img class="cover" src="<?php echo get_field('photo')?>" alt="">
                </div>
                <div class="main-text">
                    <h1><?php the_title()?></h1>
                </div>
            </div>

            <!-------------------------------------------------->
            <!----------------- Divider Section ------------------>
            <!-------------------------------------------------->

            <div class="divider-section">
                <div class="divider-text">
                    <h2><?php echo get_field('header2')?></h2>
                    <h6><?php echo get_field('header6')?></h6>
                    <p><?php the_content()?></p>
                </div>
            </div>

            <div class="queenstown-contact">
                <a href="/PPG/contact">Contact us</a>
            </div>    

            <!-------------------------------------------------->
            <!----------------- Image Section ------------------->
            <!-------------------------------------------------->
            <div class="images-section">
                <div class="top-images">

                    <div class="first-image image aos-init " data-aos="fade-right">
                        <img class="cover-center" src="<?php echo get_field('first_image')?>">
                        <p class="image-hover image1-hover"><?php echo get_field('hover_text_image1')?></p>
                    </div>
                    <div class="second-image image aos-init " data-aos="fade-left">
                        <img class="cover-center" src="<?php echo get_field('second_image')?>">
                        <p class="image-hover image2-hover"><?php echo get_field('hover_text_image2')?></p>
                    </div>
                    <div class="third-image image aos-init " data-aos="fade-right">
                        <img class="cover-center" src="<?php echo get_field('third_image')?>">
                        <p class="image-hover image3-hover"><?php echo get_field('hover_text_image3')?></p>
                    </div>
                    <div class="fourth-image image aos-init " data-aos="fade-left">
                        <img class="cover-center" src="<?php echo get_field('fourth_image')?>">
                        <p class="image-hover image4-hover"><?php echo get_field('hover_text_image4')?></p>
                    </div>

                </div>

                <div class="top-full-width-image aos-init " data-aos='zoom-in'>
                    <img class="cover-center" src="<?php echo get_field('full_width_center_image')?>">
                </div>

                <div class="bottom-images">
                    <div class="first-image image aos-init " data-aos="fade-right">
                        <img class="cover-center" src="<?php echo get_field('fifth_image')?>">
                        <p class="image-hover image4-hover"><?php echo get_field('hover_text_image5')?></p>
                    </div>
                    <div class="second-image image aos-init " data-aos="fade-left">
                        <img class="cover-center" src="<?php echo get_field('sixth_image')?>">
                        <p class="image-hover image4-hover"><?php echo get_field('hover_text_image6')?></p>
                    </div>
                </div>

                <div class="bottom-full-width-image aos-init" data-aos='zoom-in'>
                    <img class="cover-center" src="<?php echo get_field('bottom_image')?>">
                </div>

            </div>
        </main>
        
    </div>

<?php get_footer()?>