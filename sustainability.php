<div class="sustainability-policy">
    <div class="sustainability-policy-content">

        <?php
            // The Query
            $args = array('post_type'=>'sustainability');
            $the_query = new WP_Query( $args );
                
            // The Loop
            while ( $the_query->have_posts() ) {
                $the_query->the_post();

                get_template_part('partials/content','sustainability');
            }
            
            /* Restore original Post Data */
            // wp_reset_postdata();
        ?>
        
    </div>
</div>