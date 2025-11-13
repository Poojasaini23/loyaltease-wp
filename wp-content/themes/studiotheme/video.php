<?php /* Template Name: Video */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="video-header-banner">
            <?php $option = get_field("header_choose_option");
            if ($option == "Image") { ?>

                <div class="video-header-banner" style="background-image:url('<?php the_field("header_banner"); ?>');">
                    <img src="<?php the_field("header_banner"); ?>" style="visibility:hidden;" alt="" />
                    <div class="video-header-banner-description">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="video-heder-banner-title"><?php the_field("header_title"); ?></div>
                                    <h1 class="video-heder-banner-heading"><?php the_field("header_heading"); ?></h1>
                                    <?php the_field("header_content"); ?>
                                    <?php
                                    $link = get_field('header_button');
                                    if ($link) :
                                        $link_url = $link['url'];
                                        $link_title = $link['title'];
                                        $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                        <div class="home-section-6-button header-button-section">
                                            <a class="base-btn" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php }
            if ($option == "Video") { ?>
                <div class="video-header-video" style="background-image:url('<?php the_field("header_video"); ?>');">
                    <video autoplay muted loop playsinline preload="auto" id="myVideo">
                        <source src="<?php the_field("header_video"); ?>" type="video/mp4">
                    </video>
                    <div class="video-header-banner-description">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="video-heder-banner-title"><?php the_field("header_title"); ?></div>
                                    <h1 class="video-heder-banner-heading"><?php the_field("header_heading"); ?></h1>
                                    <?php the_field("header_content"); ?>
                                    <?php
                                    $link = get_field('header_button');
                                    if ($link) :
                                        $link_url = $link['url'];
                                        $link_title = $link['title'];
                                        $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                        <div class="home-section-6-button header-button-section">
                                            <a class="base-btn" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="video-section-2">
            <div class="container">
                <div class="row video-section-2-repeater">
                    <?php if (have_rows('section_2_repeater')) : ?>
                        <?php while (have_rows('section_2_repeater')) : the_row(); ?>
                            <div class="col-md-2 col-sm-4 video-section-2-content">
                                <img src="<?php the_sub_field("section_2_repeater_image"); ?>" alt="">
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="video-section-3-bg">
            <div class="container">
                <div class="row video-section-3">
                    <div class="col-md-6 video-section-2-left">
                        <div class="wwr-title"><?php the_field("section_3_title"); ?> </div>
                        <div class="who-we-are-title">
                            <?php the_field("section_3_heading"); ?>
                        </div>
                        <?php the_field("section_3_content"); ?>
                        <div class="social-site-icons video-section-3-social-media">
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

                    <div class="col-md-6 video-section-2-right">
                        <div class="about-section-1-right-slider who-we-are-founder-section">
                            <?php if (have_rows('section_3_image_repeater')) : ?>
                                <?php while (have_rows('section_3_image_repeater')) : the_row(); ?>
                                    <div class="founder-image-sec ">
                                        <img src="<?php the_sub_field("section_3_repeater_image"); ?>" alt="founder image">
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="video-section-4 who-we-are-bg">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 video-section-4-title">
                        <div class="wwr-title"><?php the_field("section_4_title"); ?> </div>
                        <div class="who-we-are-title">
                            <?php the_field("section_4_heading"); ?>
                        </div>
                    </div>

                    <?php if (have_rows('section_4_repeater')) : ?>
                        <?php while (have_rows('section_4_repeater')) : the_row(); ?>
                            <div class="col-md-6 video-section-4-center">
                                <?php $ver = get_sub_field("choose_option");
                                if ($ver == "URL") { ?>
                                    <div class="email-cards video-section-4-image">
                                        <img src="<?php the_sub_field("section_4_repeater_image"); ?>" alt="">
                                        <div class="email-card-paly">
                                            <a data-fancybox="" href="<?php the_sub_field("section_4_repeater_url"); ?>" class="glightbox play-btn"></a>
                                        </div>
                                        <div class="homepage-video-bg-lg"></div>
                                    </div>
                                <?php }
                                if ($ver == "MP4") { ?>
                                    <div class="email-cards video-section-4-image">
                                        <img src="<?php the_sub_field("section_4_repeater_image"); ?>" alt="">
                                        <div class="email-card-paly">
                                            <a data-fancybox="" href="<?php the_sub_field("section_4_repeater_mp4"); ?>" class="glightbox play-btn"></a>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>

                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <div class="row video-section-4-bottom-repeater">
                    <?php if (have_rows('section_4_repeater_bottom')) : ?>
                        <?php while (have_rows('section_4_repeater_bottom')) : the_row(); ?>
                            <div class="col-md-4 video-section-4-center video-section-4-bottom">
                                <?php $ver = get_sub_field("section_4_repeater_bottom_choose_option");
                                if ($ver == "URL") { ?>
                                    <div class="email-cards video-section-4-image">
                                        <img src="<?php the_sub_field("section_4_repeater_bottom_image"); ?>" alt="">
                                        <div class="email-card-paly">
                                            <a data-fancybox="" href="<?php the_sub_field("section_4_repeater_bottom_url"); ?>" class="glightbox play-btn"></a>
                                        </div>
                                        <div class="homepage-video-bg-lg"></div>
                                    </div>
                                <?php }
                                if ($ver == "MP4") { ?>
                                    <div class="email-cards video-section-4-image">
                                        <img src="<?php the_sub_field("section_4_repeater_bottom_image"); ?>" alt="">
                                        <div class="email-card-paly">
                                            <a data-fancybox="" href="<?php the_sub_field("section_4_repeater_bottom_mp4"); ?>" class="glightbox play-btn"></a>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>

                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>

                <div class="col-md-12">
                    <?php
                    $link = get_field('section_4_button');
                    if ($link) :
                        $link_url = $link['url'];
                        $link_title = $link['title'];
                        $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                        <div class="edge-btn" style="text-align: center;">
                            <a class="base-btn" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                <?php echo esc_html($link_title); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>


        <div class="video-section-5">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 video-section-5-left">
                        <?php $option = get_field("section_5_option_button");
                        if ($option == "Image") { ?>
                            <img src="<?php the_field("section_5_image"); ?>" alt="" />
                        <?php }
                        if ($option == "Video") { ?>
                            <video autoplay muted loop playsinline preload="auto" id="myVideo">
                                <source src="<?php the_field("section_5_video"); ?>" type="video/mp4">
                            </video>
                        <?php } ?>
                        <div class="video-section-5-left-bg"></div>
                    </div>
                    <div class="col-md-6 video-section-5-right">
                        <div class="video-section-5-right-desc">
                            <div class="wwr-title"><?php the_field("section_5_title"); ?> </div>
                            <div class="who-we-are-title">
                                <?php the_field("section_5_heading"); ?>
                            </div>
                            <?php the_field("section_5_content"); ?>
                            <?php
                            $link = get_field('section_5_button');
                            if ($link) :
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                                $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                                <div class="edge-btn">
                                    <a class="base-btn" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>


    <?php endwhile;
endif; ?>
    <?php get_footer() ?>