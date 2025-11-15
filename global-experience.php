    <?php
        // The Query
        $args = array('post_type'=>'global-experience');
        $the_query = new WP_Query( $args );
            
        // The Loop
        while ( $the_query->have_posts() ) {
            $the_query->the_post();

            get_template_part('partials/content','global-experience');

        }
        
        /* Restore original Post Data */
        // wp_reset_postdata();
    ?>