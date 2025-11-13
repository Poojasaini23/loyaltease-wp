<?php /* Template Name: podcast-production */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


        <div class="bg-gray">

            <div class="container">
                <div class="row">
                    <div class="col-md-6">

                        <div class="wwr-title">

                            <?php the_field("first_section_title") ?> </div>



                        <div class="wcr-title">
                            <?php the_field("first_section_heading") ?>
                        </div>

                        <div class="about-description">

                            <p> <?php the_field("first_section_description") ?>
                            </p>
                        </div>

                        <div class="about-sec-btn"> <a href="<?php the_field("first_section_button_url") ?>" class="base-btn"><?php the_field("first_section_button") ?></a></div>


                    </div>

                    <div class="col-md-6">

                        <div class="podcost-first-section-right-box">

                            <img src="<?php the_field("first_section_image") ?>" alt="first_section_image" />

                        </div>

                    </div>
                </div>
            </div>










            <div class="container-fluid">
                <div class="row about-podcost-row">
                    <div class="col-md-5 about-col-left">
                        <img src="<?php the_field("second_section_image") ?>" alt="first_section_image" />
                    </div>
                    <div class="col-xl-5 col-md-6 about-col-right">
                        <div class="wwr-title">
                            <?php the_field("second_section_title") ?> </div>
                        <div class="wcr-title">
                            <?php the_field("second_section_heading") ?>
                        </div>

                        <div class="about-description">

                            <p> <?php the_field("second_section_description") ?>
                            </p>
                        </div>


                    </div>
                </div>
            </div>


        </div>






        <!-- 

        <div class="Creative-Edge" style="background-image:url(' <?php the_field('third_section_background_image'); ?>); ">


            <div class="container">
                <div class="row">
                    <div class="col-12">

                        <div class="remote-box">
                            <div class="wwr-title">
                                <?php the_field("third_section_title") ?>
                            </div>

                            <div class="edge-feature-title">
                                <?php the_field("third_section__heading") ?>
                            </div>

                            <div class="edge-feature-description">
                                <?php the_field("third_section_description") ?>

                            </div>





                            <div class="edge-btn"> <a href="<?php the_field("third_section_button_url") ?>" class="base-btn"><?php the_field("third_section_button") ?></a></div>

                        </div>

                    </div>
                </div>
            </div>
        </div>

 -->



        <div class="Creative-Edge " style="background-image:url('<?php the_field('third_section_background_image'); ?>'); ">


            <div class="container">
                <div class="row">
                    <div class="col-md-6 podcast-section-3-bg">

                        <div class="remote-box">
                            <div class="wwr-title">
                                <?php the_field("third_section_title") ?>
                            </div>

                            <div class="edge-feature-title">
                                <?php the_field("third_section__heading") ?>
                            </div>

                            <div class="edge-feature-description">
                                <?php the_field("third_section_description") ?>

                            </div>





                            <div class="edge-btn"> <a target="_blank" href="<?php the_field("third_section_button_url") ?>" class="base-btn"><?php the_field("third_section_button") ?></a></div>

                        </div>

                    </div>
                </div>
            </div>
        </div>














<?php endwhile;
endif; ?>
<?php get_footer() ?>