<div class="links">

    <?php
        // The Query
        $args = array('post_type'=>'queenstown-menu');
        $the_query = new WP_Query( $args );
            
        // The Loop
        while ( $the_query->have_posts() ) {
            $the_query->the_post();

            get_template_part('partials/content','queenstown-menu');
        }
        
        /* Restore original Post Data */
        wp_reset_postdata();
    ?>
            <!-- <a href="queenstown-generic.html" class="link button2 aos-animate aos-init" data-aos="fade-right"
                data-aos-duration="500">
                Golf Tours</a>

            <a href="queenstown-generic.html" class="link button3 aos-animate aos-init" data-aos="fade-left"
                data-aos-duration="500">Wine <span>&</span>
                Culinary</a>

            <a href="queenstown-generic.html" class="link button4 aos-animate aos-init" data-aos="fade-right"
                data-aos-duration="500">Team Building</a>

            <a href="queenstown-generic.html" class="link button5 aos-animate aos-init" data-aos="fade-left"
                data-aos-duration="500">Other Experiences</a> -->
</div>