<?php
    function register_resource() {
        register_nav_menus(
            array(
                'main-menu' =>__( 'Main menu' ),
                'footer-menu' =>__( 'Footer menu' )
            )
        );

        $args = array(
            'public'    => true,
            'label'     => 'Photos',
            'menu_icon' => 'dashicons-buddicons-activity',
        );
        register_post_type( 'photo', $args );

        $args = array(
            'public'    => true,
            'label'     => 'Team',
            'menu_icon' => 'dashicons-buddicons-buddypress-logo',
        );
        register_post_type( 'team', $args );

        $args = array(
            'public'    => true,
            'label'     => 'Clients',
            'menu_icon'   => 'dashicons-businessman',
        );
        register_post_type( 'clients', $args );

        $args = array(
            'public'    => true,
            'label'     => 'Global experience',
            'menu_icon'   => 'dashicons-admin-users',
        );
        register_post_type( 'global-experience', $args );

        $args = array(
            'public'    => true,
            'label'     => 'Certifications',
            'menu_icon'   => 'dashicons-palmtree',
        );
        register_post_type( 'certifications', $args );

        $args = array(
            'public'    => true,
            'label'     => 'Certifications text',
            'menu_icon'   => 'dashicons-media-text',
        );
        register_post_type( 'certificationsText', $args );

        $args = array(
            'public'    => true,
            'label'     => 'Mission statement',
            'menu_icon'   => 'dashicons-tide',
        );
        register_post_type( 'mission_statement', $args );

        $args = array(
            'public'    => true,
            'label'     => 'Sustainability',
            'menu_icon'   => 'dashicons-update',
        );
        register_post_type( 'sustainability', $args );

        //Custom taxonomy
        $args = array(
            'label'        => 'Events',
            'public'       => true,
            // 'rewrite'      => false,
            'hierarchical' => true,
            'show_in_nav_menus' => true
        );
        register_taxonomy( 'event', 'photo', $args );
    }

    add_action( 'init', 'register_resource' );
 
    function add_class_to_li( $classes, $item, $args ) {

        $classes[] = 'nav-item';
        return $classes;
    }

    add_filter( 'nav_menu_css_class' , 'add_class_to_li' , 10, 4 );
 
 
    function add_class_to_anchors( $atts ) {
        $atts['class'] = 'nav-link';
        return $atts;
    }

    add_filter( 'nav_menu_link_attributes', 'add_class_to_anchors', 10 );

    function load_my_scripts() {
        if (!is_admin()) {
            wp_deregister_script( 'jquery' );
            wp_register_script('jquery', 'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js');
            wp_enqueue_script('jquery');
            wp_register_script('aos', 'https://unpkg.com/aos@2.3.1/dist/aos.js');
            wp_enqueue_script('aos');
            wp_register_script('anime', 'https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js');
            wp_enqueue_script('anime');
            wp_register_script('myscript', get_stylesheet_directory_uri().'/assets/js/main.js', array('jquery'), '1.0', true );
            wp_enqueue_script('myscript');
            wp_register_script('mixitup', get_stylesheet_directory_uri().'/assets/js/mixitup.js', array('jquery'), '1.0', true );
            wp_enqueue_script('mixitup');
            wp_register_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js');
            wp_enqueue_script('bootstrap');
            wp_register_style('bootstrap-style', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
            wp_enqueue_style('bootstrap-style');
            wp_register_script('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/js/all.min.js');
            wp_enqueue_script('font-awesome');
            wp_register_style('font-awesome-style', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css');
            wp_enqueue_style('font-awesome-style');
        }
    }

    add_action('init', 'load_my_scripts');

    function events_generic_header_scripts() {
        if( is_page( array( 'sporting-events', 'client-events', 'incentive-experiences', 'destination-mgnt-services', 'conferences-incentives', 'golf-tours', 'wine-culinary', 'team-building-2', 'other-experiences' ) ) ){
            wp_register_script('events-generic-header', get_stylesheet_directory_uri().'/assets/js/events-generic-header.js', array('jquery'), '1.0', true );
            wp_enqueue_script('events-generic-header');
        }
    }

    add_action( 'wp_enqueue_scripts', 'events_generic_header_scripts' );

    function my_login_logo() { ?>
        <style type="text/css">
            #login h1 a, .login h1 a {
                background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/assets/img/logos/PPG_Logo_Large.png);
            height: 200px;
            width: 100%;
            background-size: 100% 200px;
            background-repeat: no-repeat;
            }
        </style>
    <?php }
    add_action( 'login_enqueue_scripts', 'my_login_logo' );

?>