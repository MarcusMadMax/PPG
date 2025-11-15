<?php get_header()?>

<div data-index="3" class='wrapper team-page'>

    <main>

        <!-------------------------------------------------->
        <!----------------- Team Section ------------------>
        <!-------------------------------------------------->
        <div class="our-team">
            <div class="meat-our-team-top-section">
                <h1>Meet our team</h1>
                <div class="meat-our-team-top-section-flex">
                    <div class="meat-our-team-top-section-image">
                        <img src="<?php echo get_template_directory_uri()?>/assets/img/the-team/ppg-team-new.webp" alt="PPG Team">
                    </div>
                    <div class="meat-our-team-top-section-flex-article">
                        <p>Our team members have significant experience across the globe and the world of events no matter how big or small. Their creative skills & strategic industry relationships add further dimensions to Events and make each one an experience in its own right !</p>
                        <!-- <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet saepe quisquam esse impedit
                            nisi tenetur soluta mollitia corporis molestias quibusdam numquam a sint nesciunt est
                            sequi necessitatibus pariatur cum, dicta quas.</p> -->
                    </div>
                </div>
            </div>

            <div class="get-in-touch">
                <h2>We would love to hear from you!</h2>
                <a href="<?php echo site_url('./contact'); ?>">Get in touch</a>
            </div>

            <?php get_template_part('single-team-member')?>

        </div>
    </main>

</div>

<?php get_footer()?>