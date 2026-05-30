<?php
add_action( 'elementor/widgets/register', 'register_new_widgets' );
function register_new_widgets( $widgets_manager ) {

    require_once( __DIR__ . '/widgets/main-slider.php' );
    $widgets_manager->register( new \hadis_main_slider() );

    require_once( __DIR__ . '/widgets/article.php' );
    $widgets_manager->register( new \hadis_article() );

}

add_action( 'elementor/elements/categories_registered', 'add_elementor_widget_categories' );
function add_elementor_widget_categories( $elements_manager ) {

    $elements_manager->add_category(
        'hadis_widgets',
        [
            'title' => esc_html__( 'اختصاصی حدیث', 'textdomain' ),
            'icon' => 'fa fa-plug',
        ]
    );
}

