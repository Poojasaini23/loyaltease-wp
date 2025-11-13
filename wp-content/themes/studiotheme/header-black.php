<!doctype html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <title><?php wp_title(''); ?><?php if (wp_title('', false)) {
                                        echo ' :';
                                    } ?> <?php bloginfo('name'); ?></title>

<!-- Hotjar Tracking Code for Site 5030963 (name missing) -->
<script>
    (function(h,o,t,j,a,r){
        h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};
        h._hjSettings={hjid:5030963,hjsv:6};
        a=o.getElementsByTagName('head')[0];
        r=o.createElement('script');r.async=1;
        r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;
        a.appendChild(r);
    })(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');
</script>

    <link href="//www.google-analytics.com" rel="dns-prefetch">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_ico', 'option'); ?>">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_png', 'option'); ?>">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="theme-color" content="#000">
    <meta name="format-detection" content="telephone=no">

    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/wow.min.js"></script>
    <script>
        new WOW().init({
            mobile: false
        });
    </script>





    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/animate.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/jquery.fancybox.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick-theme.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/style.css?v=1.55.2" />






    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">



    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@100;300;400;700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet preload" as="style" href="https://pro.fontawesome.com/releases/v5.8.2/css/all.css">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">




    <?php wp_head(); ?>

    <style>
        <?php echo get_field('css_text_area', 'option');
        ?>
    </style>




</head>

<body <?php body_class(); ?>>
    <a id="back-to-top" class="" href="#"><i class="fa fa-angle-up"></i></a>

    <div class="header-bg">

        <header class="header-black">





            <div class="container">
                <div class="row">









                    <div class="col-md-12 feature-header">

                        <div class="display-none-desktop">
                            <div class="social-site-icons ">
                                <?php $Case = get_field('social_media_repeater', "options");
                                if (is_array($Case)) {
                                    foreach ($Case as $Case_list) {
                                ?>
                                        <div class="social-icon-app">
                                            <!-- <a target="_blank" href="<?php echo $Case_list['icon_link']; ?>"> -->
                                            <?php echo $Case_list['icon']; ?>
                                            <!-- </a> -->
                                        </div>
                                <?php
                                    }
                                }
                                ?>
                            </div>


                            <div class="Header-contact-button display-none-desktop"> <a href="<?php echo get_home_url(); ?>/contact-us-loyally" class="base-btn">Get quote</a></div>

                        </div>



                        <nav class="navbar navbar-expand-lg navbar-light   bg-faded  navbar-mobile stroke">

                            <a class="navbar-brand mr-auto rotate " href="<?php echo get_home_url(); ?>">
                                <img src="<?php the_field("header_image_black_logo", "options"); ?>" alt="" />
                            </a>

                            <input type="checkbox" id="toggle" style="display:none;">
                            <label class="toggle-btn toggle-btn__cross" for="toggle">

                                <div class="cross-btn-image">

                                    <div class="bar"></div>
                                    <div class="bar"></div>
                                    <div class="bar"></div>
                                </div>
                            </label>
                            <div class="navbar-collapse collapse " id="navbarMobile">
                                <div class="navbar_content">
                                    <?php
                                    $defaults = array(
                                        'menu' => 'header menu',
                                        'menu_class' => 'nav navbar-nav'
                                    );
                                    wp_nav_menu($defaults);
                                    ?>
                                </div>
                            </div>

                            <div class="display-none-mobile">
                                <div class="social-site-icons ">
                                    <?php $Case = get_field('social_media_repeater', "options");
                                    if (is_array($Case)) {
                                        foreach ($Case as $Case_list) {
                                    ?>
                                            <div class="social-icon-app">
                                                <!-- <a target="_blank" href="<?php echo $Case_list['icon_link']; ?>"> -->
                                                <?php echo $Case_list['icon']; ?>
                                                <!-- </a> -->
                                            </div>
                                    <?php
                                        }
                                    }
                                    ?>
                                </div>
                            </div>


                            <div class="Header-contact-button display-none-mobile"> <a href="<?php echo get_home_url(); ?>/contact-us-loyally" class="base-btn">Get quote</a></div>


                        </nav>
                    </div>
                </div>
            </div>
        </header>
    </div>


    <?php if (is_front_page() && !is_home()) { ?>
        <?php $banner = get_field("header_banner");
        if (empty($banner)) {
            $banner = get_field("default_banner", "options");
        }
        ?>

        <div class="our-tool-slider wow fadeIn">
            <?php if (have_rows('homepage_slider')) : ?>
                <?php while (have_rows('homepage_slider')) : the_row(); ?>
                    <div class="header-banner our-slider-bg" style="background-image:url('<?php the_sub_field('image'); ?>');">

                        <img class="feaup " src="<?php the_sub_field('image'); ?>" alt="" />

                        <div class="container">
                            <div class="row">
                                <div class="col-md-12 banner-fea">

                                    <img class=" feadown " src="<?php the_sub_field('image'); ?>" alt="" />

                                    <div class="content-header-section">
                                        <div class="chlakh-title"><?php the_field("welcome_title") ?></div>
                                        <!-- <div class="LoyalTeaseTitle">
                                            <h1 class="tansparent-Title"><?php the_field("feature_first_title") ?></h1>
                                        </div> -->
                                        <div class="LoyalTeaseTitle">
                                            <img class="tansparent-LoyalTease-img" src="<?php the_field("feature_first_title") ?>" />
                                        </div>
                                        <div class="LoyalTeaseStudioTitle">
                                            <h2><?php the_field("feature_second_title") ?></h2>
                                        </div>
                                        <div class="LoyalTeaseDescription"><?php the_field("feature_description") ?></div>
                                        <div class="for-slide-btn">
                                            <a target="_blank" href="<?php the_field("book_call_url") ?>" class="base-btn"><?php the_field("book_call") ?></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="header-bg-fade"></div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

    <?php } else { ?>
        <?php
        $banner = get_field("header_banner");
        if (empty($banner)) {
            $banner = get_field("default_banner", "options");
        }
        ?>



        <div class="header-banner" style="background-image:url('<?php echo esc_url($banner); ?>');">
            <img src="<?php echo esc_url($banner); ?>" style="visibility:hidden; width: 100%;" alt="" />


            <div class="about-heading-cont">
                <div class="container">
                    <div class="row banner-fea">
                        <div class="col-md-12">
                            <div class="Header-content">
                                <div class="banner-title">
                                    <?php the_field("header_title"); ?>
                                </div>
                                <div class="breadcrumb">
                                    <?php
                                    if (function_exists('custom_breadcrumb')) {
                                        custom_breadcrumb();
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    <?php } ?>