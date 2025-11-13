<?php /* Template Name: contact-us */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>





        <!-----contact-us-section--->

        <div class="Creative-Edge contact-page-section" style="background-image:url(' <?php the_field('contact-bgimg'); ?>); ">

            <div class="container">
                <div class="row contact-us-page-section">
                    <div class="col-md-6 contact-page-left">
                        <div class="wwr-title">
                            <?php the_field("contact_us_title") ?>
                        </div>
                        <div class="wcr-title">
                            <?php the_field("contact_us_heading") ?>
                        </div>

                        <div class="contact-left-section-desc">
                            <p class="contact-left-description"> <?php the_field("contact_us_description") ?></p>

                            <div class="cont-email-icon uniqe-contact-class">
                                <div class="contact-section-left-add">
                                    <?php the_field("contact_email") ?>
                                </div>
                            </div>
                            <div class="cont-phone-icon uniqe-contact-class">
                                <a href="tel:<?php the_field("contact_phone") ?>">
                                    <p><?php the_field("contact_phone") ?></p>
                                </a>
                            </div>

                            <div class="cont-loc-icon uniqe-contact-class">

                                <p><?php the_field("contact_location") ?></p>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-6 contact-page-right">
                        <?php the_field("contact_form") ?>
                    </div>
                </div>
            </div>

        </div>



        <div class="container-fluid">
            <div class="row map-section px-0">
                <div class="col-12 px-0">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>



<?php endwhile;
endif; ?>
<?php get_footer() ?>