<?php /* Template Name: about */
get_header("black"); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


        <div class="bg-gray">


            <div class="our-story-relative" style="position: relative;">


                <div class="container">
                    <div class="row our-story-section about-section-1">
                        <div class="col-md-6 about-section-1-left">

                            <div class="wwr-title">

                                <?php the_field("our_story_title") ?> </div>



                            <div class="wcr-title">
                                <?php the_field("about_heading") ?>
                            </div>

                            <div class="about-description">

                                <p> <?php the_field("about_description") ?>
                                </p>
                            </div>

                        </div>

                        <div class="col-md-6 about-section-1-right">
                            <div class="about-section-1-right-slider about-first-section-right-box">
                                <?php if (have_rows('right_image_slider')) : ?>
                                    <?php while (have_rows('right_image_slider')) : the_row(); ?>
                                        <div class="about-first-section-right-box-img">
                                            <img src="<?php the_sub_field("right_image_slider_image") ?>" alt="about_box_image" />
                                        </div>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>
                <img class="about_box_bg_image" src="<?php the_field("about_box_bg_image") ?>" alt="voicerover_right_section_bg_icon" />

            </div>


            <div class="our-story-meet-founder-sec">

                <div class="container-fluid">
                    <div class="row our-story-founder-row">
                        <div class="col-md-6 osfr-left">
                            <img src="<?php the_field("second_second_image") ?>" alt="second_second_image" />
                        </div>

                        <div class="col-md-6 osfr-right">
                            <div class="osfr-right-desc">
                                <div class="meet-title">
                                    <?php the_field("founder_title") ?> </div>
                                <div class="meet-description">
                                    <?php the_field("founder_description") ?>
                                </div>
                                <div class="comp-logo-founder-section">
                                    <img src="<?php the_field("company_logo") ?>" alt="about_box_image" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <img class="vactor-img-founder" src="<?php the_field("animated_icon") ?>" alt="about_box_image" />
            </div>





            <div class="our-story-sec-btn"> <a target="_blank" href="<?php the_field("book_call_button_url") ?>" class="base-btn"><?php the_field("book_call_button") ?></a></div>

        </div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>