<!-- footer -->
<?php wp_footer(); ?>
<footer>

    <div class="footer-primary-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 footer-top-section footer-top-1-section">
                    <div class="footer-logo">
              <a class="footer-logo-image" href="<?php echo get_home_url(); ?>">
                        <img src="<?php the_field("footer_logo", "options") ?>" />
              </a>
                        <div class="footer-title">
                            <?php the_field("footer_logo_bottom_text", "options") ?>
                        </div>


                        <div class="footer-logo-bottom-icons ">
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
                </div>
                <div class="col-md-3 footer-top-section footer-top-2-section">
                    <div class="footer-second-col-title footer-col-title">
                        <?php the_field("footer_second_section_title", "options") ?>
                    </div>

                    <div class="footer-second-col-menu">
                        <div class="navbar_content">
                            <?php
                            $defaults = array(
                                'menu' => 'footer menu',
                                'menu_class' => 'nav navbar-nav'
                            );
                            wp_nav_menu($defaults);
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 footer-top-section footer-top-3-section">
                    <div class="footer-third-col-title footer-col-title">
                        <?php the_field("footer_third_section", "options") ?>
                    </div>

                    <div class="footer-third-col-address">
                        <div class="loc-icon">
                            <div class="loc-icon-img">
                                <?php the_field("contact_address", "option"); ?>
                            </div>
                        </div>

                        <div class="cont-sec">
                            <div class="call-icon-img">
                                <?php the_field("contact_info", "option"); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 footer-top-section footer-top-4-section">
                    <div class="footer-fourth-col-title footer-col-title">
                        <?php the_field("footer_subscibe_title", "options"); ?>
                    </div>

                    <div class="footer-fourth-col-address">
                        <?php the_field("footer_subscirbe_contact_form", "options") ?>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <!-----------footer-content------------>


    <div class="ftr-bottom">
        <div class="container">
            <div class="row footer-bottom">
                <div class="col-md-6     footer-bottom-left  wow  fadeInDown" data-wow-duration="1.5s" data-wow-delay=".7s">
                    <?php the_field("footer_bottom_left_text", "options"); ?>
                </div>

                <div class="col-md-6    order-md-1 footer-bottom-right wow  fadeInDown" data-wow-duration="1.5s" data-wow-delay=".7s">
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
            </div>
        </div>
    </div>


</footer>