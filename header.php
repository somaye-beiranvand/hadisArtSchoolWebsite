<!doctype html>
<html <?php language_attributes();?>>
<head>
    <meta <?php bloginfo('charset')?>>
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">

    <?php wp_head();?>
    <script>
        var $=jQuery;
    </script>
</head>
<body <?php body_class();?>>
<?php wp_body_open(); ?>
<header class="hero-header">
    <div class="header-top">
        <div class="container">
            <div class="right">
                <span>هنرستان حدیث | فنی و حرفه ای - دولتی - با نظارت آموزش و پرورش ناحیه 2 خرم آباد</span>
            </div>
            <div class="left">
                <span>شماره تماس هنرستان : </span>
                <span class="contact-header">0663333333
                    <i class="fa-solid fa-headset"></i>
                </span>
            </div>
        </div>
    </div>
    <div class="header-bottom desktop">
        <div class="container">
            <nav class="nav-menu">
                <?php
                    if (has_nav_menu('main-menu')){
                        wp_nav_menu( array( 'theme_location' => 'main-menu' , 'container' => '')) ;
                    }
                    else{
                        echo '<p>جایگاه منوی اصلی (در بخش فهرست ها یک فهرست ایجاد کنید و به منوی اصلی متصل کنید)</p>';
                    }
                ?>
            </nav>
        </div>
    </div>
    <div class="header-bottom mobile">
        <section class="header-mobile">
            <div id="hamberger">
                <i class="fas fa-bars"></i>
            </div>
        </section>
        <nav class="navigation">
            <div class="container">
                <?php
                if (has_nav_menu('main-menu')){
                    wp_nav_menu( array( 'theme_location' => 'main-menu' , 'container' => '')) ;
                }
                ?>
            </div>
        </nav>
        <div class="close-menu-responsive-full-page"></div>
    </div>
</header>
