<?php
add_action( 'wp_enqueue_scripts', 'add_theme_scripts' );
function add_theme_scripts() {
    wp_enqueue_style( 'owl.carousel', get_template_directory_uri() . '/css/owl.carousel.min.css', array(), 'false', 'all' );
    wp_enqueue_style( 'owl.theme', get_template_directory_uri() . '/css/owl.theme.default.min.css', array(), 'false', 'all' );
    wp_enqueue_style( 'all', get_template_directory_uri() . '/css/all.min.css', array(), 'false', 'all' );
    wp_enqueue_style( 'hadis-style', get_stylesheet_uri() );
    wp_enqueue_style( 'responsive', get_template_directory_uri() . '/css/respnsive.css', array(), 'false', 'all' );
    wp_enqueue_script( 'owl.carousel', get_template_directory_uri() . '/js/owl.carousel.min.js', array('jquery'), 'false', true );
    wp_enqueue_script( 'main', get_template_directory_uri() . '/js/main.js', array('jquery'), 'false', true );

}
add_action( 'after_setup_theme', 'hadis_setup_theme' );
function hadis_setup_theme() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_image_size( 'big-post', 588, 300, true );
    add_image_size( 'small-post', 125, 125, true );
    add_image_size( 'medium-post', 200, 200, true );

    register_nav_menus(
        array(
            'main-menu' => __( 'جایگاه نمایش منوی اصلی' ),
        )
    );
}

/**
 * Add a sidebar.
 */
function hadis_sidebar() {
    register_sidebar( array(
        'name'          => __( 'ناحیه کناری بلاگ' ),
        'id'            => 'hadis_blog',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<div class="widget-header"><h3>',
        'after_title'   => '</h3></div>',
    ) );

    register_sidebar( array(
        'name'          => __( 'فوتر 1' ),
        'id'            => 'hadis_footer_one',
        'before_widget' => '<div class="f-w-contet">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ) );
    register_sidebar( array(
        'name'          => __( 'فوتر 2' ),
        'id'            => 'hadis_footer_two',
        'before_widget' => '<div class="f-w-contet">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ) );
    register_sidebar( array(
        'name'          => __( 'فوتر 3' ),
        'id'            => 'hadis_footer_three',
        'before_widget' => '<div class="f-w-contet">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ) );
    register_sidebar( array(
        'name'          => __( 'فوتر 4' ),
        'id'            => 'hadis_footer_four',
        'before_widget' => '<div class="f-w-contet">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'hadis_sidebar' );


 include_once 'include/breadcrumb.php';
 include_once 'elementor/hadis-elementor.php';