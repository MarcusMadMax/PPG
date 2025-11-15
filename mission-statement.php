<div class="mission-statement">
    <div class="mission-statement-content">

        <?php
            // The Query
            $args = array('post_type'=>'mission_statement');
            $the_query = new WP_Query( $args );
                
            // The Loop
            while ( $the_query->have_posts() ) {
                $the_query->the_post();

                get_template_part('partials/content','mission-statement');
            }
            
            /* Restore original Post Data */
            // wp_reset_postdata();
        ?>

    </div>
</div>