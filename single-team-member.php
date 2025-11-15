<div class="team-members">

    <?php
        // The Query
        $args = array('post_type'=>'team');
        $the_query = new WP_Query( $args );
            
        // The Loop
        while ( $the_query->have_posts() ) {
            $the_query->the_post();

            get_template_part('partials/content','team-member');
        }
        
        /* Restore original Post Data */
        wp_reset_postdata();
    ?>

</div>