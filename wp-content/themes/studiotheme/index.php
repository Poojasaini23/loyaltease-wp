<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>



        <!-------------------------patner-logos-seciton----------->
        <div class="brand-bg">
            <div class="container">
                <div class="row partnership-logos-row ">
                    <?php if (have_rows('partnership_logo__repeater')) : ?>
                        <?php while (have_rows('partnership_logo__repeater')) : the_row(); ?>
                            <div class="col-md-2  col-sm-4 col-6 parter-logo">
                                <img src="<?php the_sub_field('image'); ?>">
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-------------------------who-we-are section----------->


        <div class="who-we-are-bg">

            <div class="container">
                <div class="row home-who-we-are-row">
                    <div class="col-md-6">
                        <div class="wwr-title">
                            <?php the_field("who_we_are") ?>
                        </div>

                        <div class="who-we-are-title">
                            <?php the_field("about_title") ?>

                        </div>

                        <div class="who-we-are-description">
                            <?php the_field("about_description") ?>
                        </div>



                        <div class="row ">
                            <div class="who-we-are-fea col-lg-6">
                                <div class="vision-icon">
                                    <img src="<?php the_field("vision_icon") ?>" alt="vision_icon" />
                                    <div class="vision-title"> <?php the_field("vision_title") ?>
                                    </div>
                                    <div class="vision-description">
                                        <?php the_field("vision_description") ?>
                                    </div>
                                </div>


                            </div>

                            <div class="mission-fea col-lg-6">
                                <div class="mission-icon">
                                    <img src="<?php the_field("misson_icon") ?>" />
                                </div>

                                <div class="mission-title"><?php the_field("misson_title") ?></div>
                                <div class="mission-description">
                                    <?php // the_field("mission_description") 
                                    ?> </div>

                                <div class="mission-description">
                                    <?php
                                    $mission_description = get_field("mission_description");
                                    $word_count = str_word_count(strip_tags($mission_description));
                                    ?>
                                    <div class="mission-content">
                                        <p><?php echo wp_trim_words($mission_description, 32, ''); ?></p>
                                    </div>
                                    <?php if ($word_count > 32) : ?>
                                        <div class="full-mission-content hidden">
                                            <?php echo $mission_description; ?>
                                        </div>
                                        <!-- <div id="toggleContent" class="show-content-btn">Read More</div> -->
                                        <span id="toggleContent" class="show-content-btn" style="cursor: pointer;">Read More</span>
                                    <?php endif; ?>
                                </div>


                            </div>


                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="who-we-are-founder-section">
                            <div class="founder-image-sec ">
                                <img src="<?php the_field("founder_image") ?>" class="wwr-fonuder-img" alt="founder image" />
                                <div class="founder-quote-box">
                                    <div class="quote-icon"> <img src="<?php the_field("quote-icon") ?>" alt="quote-icon" /></div>
                                    <div class="founder-quote">
                                        <?php the_field("founder_quote") ?>
                                    </div>

                                    <div class="founder-name">
                                        <b> <?php the_field("founder_name") ?>
                                        </b>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>





                <div class=" whats-btn-section">

                    <div class="col-12 text-center ">
                        <div class="wwr-title">
                            WHAT WE DO
                        </div>

                        <div class="wcr-title">
                            World Class Recording & Production
                        </div>
                    </div>
                </div>
            </div>




        </div>







        <div class="Permier-podcost" style="background-image:url(' <?php the_field('production_backgound_image'); ?>); ">


            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-6">
                        <div class="permier-podcost-title">
                            <h1><?php the_field("production_title") ?></h1>
                        </div>

                        <div class="permier-podcost-description">
                            <p><?php the_field("production_subtitle") ?></p>

                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 Permier-podcost-right-section">
                        <div class="podcost-right-brand-section row">

                            <?php if (have_rows('production_partner_logo')) : ?>
                                <?php while (have_rows('production_partner_logo')) : the_row(); ?>

                                    <img src="<?php the_sub_field('image'); ?>">

                                <?php endwhile; ?>

                            <?php endif; ?>

                        </div>

                        <div class="podcost-btn"> <a target="_blank" href="<?php the_field("podcost_button_url") ?>" class="base-btn"><?php the_field("podcost_button_title") ?></a></div>

                    </div>
                </div>
            </div>
        </div>




        <div class="Creative-Edge" style="background-image:url('<?php the_field('setup_background_image'); ?>'); ">


            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 px-0">

                        <div class="edge-box">
                            <div class="wwr-title">
                                <?php the_field("setup_title") ?>
                            </div>

                            <div class="edge-feature-title">
                                <?php the_field("setup_main_title") ?>
                            </div>

                            <div class="edge-feature-description">
                                <?php the_field("setup_description") ?>

                            </div>

                            <div class="edge-feature-subdescription">
                                <?php the_field("setup_points") ?>

                            </div>



                            <div class="edge-btn"> <a target="_blank" href="<?php the_field("setup__button_url") ?>" class="base-btn"><?php the_field("setup_button_text") ?></a></div>

                        </div>

                    </div>
                </div>
            </div>
        </div>



        <div class="bg-gray">

            <div class="container">
                <div class="row  additional-service-row">
                    <div class="col-md-12 additional-service-section">


                        <div class="wwr-title">
                            <?php the_field("addtional_service_title") ?>
                        </div>
                        <div class="wcr-title">
                            <?php the_field("addional_service_heading") ?>
                        </div>
                    </div>

                    <div class="col-sm-6 add-service-col">
                        <a href="<?php the_field("first_service_link") ?>">
                            <img src="<?php the_field("first_service_image") ?>" />
                            <div class="voicerover-title">
                                <?php the_field("first_service_title") ?>
                            </div>
                        </a>
                    </div>

                    <div class="col-sm-6 add-service-col">
                        <a href="<?php the_field("second_service_link") ?>">
                            <img src="<?php the_field("second_service_image") ?>" />
                            <div class="voicerover-title">
                                <?php the_field("second_service_title") ?>
                            </div>
                        </a>
                    </div>
                </div>

            </div>




            <div class="bg-blog">


                <div class="container">

                    <div class="col-md-12 additional-service-section">
                        <div class="wwr-title"><?php the_field("our_portfolio_title"); ?></div>
                        <div class="wcr-title"><?php the_field("our_portfolio_heading"); ?></div>
                    </div>

                    <div class="row blog-row">
                        <?php if (have_rows('our_portfolio_repeater')) : ?>
                            <?php $counter = 0; ?>
                            <?php while (have_rows('our_portfolio_repeater')) : the_row(); ?>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-6 home-section-card portfolio-item <?php echo $counter >= 4 ? 'hidden' : ''; ?>">
                                    <div class="carda rounded">
                                        <a href="<?php the_sub_field("our_portfolio_repeater_url"); ?>">
                                            <img src="<?php the_sub_field("our_portfolio_repeater_image"); ?>" alt="">
                                            <div class="card-content-box">
                                                <div class="card-body">
                                                    <div class="card-titles"><?php the_sub_field("our_portfolio_repeater_title"); ?></div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <?php $counter++; ?>
                            <?php endwhile; ?>
                            <?php if ($counter > 4) : ?>
                                <div class="col-12 text-center card-show-btn blog-view-more">
                                    <span id="toggleButton" class="base-btn " style="cursor: pointer;">Show More</span>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php
            $link = get_field('our_portfolio_button');
            if ($link) :
                $link_url = $link['url'];
                $link_title = $link['title'];
                $link_target = $link['target'] ? $link['target'] : '_self';
            ?>
                <div class="blog-view-more">
                    <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>" class="base-btn">
                        <?php echo esc_html($link_title); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>




        <!---------Reviews slider--------->


        <div class="reviwe-section">


            <div class="container">
                <div class="row">
                    <div class="col-md-12 additional-service-section">
                        <div class="wwr-title">
                            <?php the_field("testimonials_name") ?> </div>
                        <div class="wcr-title">
                            <?php the_field("testimonials_title") ?>
                        </div>
                    </div>
                </div>





                <div class="row review-slide">
                    <div class="col-md-4 col-lg-6 ">
                        <div class="slider tm-slider-for">
                            <?php if (have_rows('testimonials_repeater')) : ?>
                                <?php while (have_rows('testimonials_repeater')) : the_row(); ?>
                                    <div>
                                        <img class="placeholder-img" src="<?php the_sub_field('image'); ?>" alt="" />
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>



                        </div>
                    </div>
                    <div class="col-md-8 col-lg-6  testm-center">
                        <div class="testm-left-nav">

                            <div class="slider tm-slider-nav">



                                <?php if (have_rows('testimonials_repeater')) : ?>
                                    <?php while (have_rows('testimonials_repeater')) : the_row(); ?>
                                        <div class="testm-left-for">
                                            <div class="quote-icon">
                                                <img src="<?php the_field("quote_image", "options") ?>" />
                                            </div>
                                            <div class="testm-descripation">
                                                <?php
                                                $testimonial_description = get_sub_field("content");
                                                $word_count = str_word_count(strip_tags($testimonial_description));
                                                ?>
                                                <div class="testimonial-half-content">
                                                    <p><?php echo wp_trim_words($testimonial_description, 60, ''); ?></p>
                                                </div>
                                                <?php if ($word_count > 60) : ?>
                                                    <div class="full-testimonial-content hidden">
                                                        <?php echo $testimonial_description; ?>
                                                    </div>
                                                    <span class="show-content-btn toggle-content-btn" style="cursor: pointer;">Read More</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="slide-btm-title">
                                                <?php the_sub_field('name'); ?>
                                            </div>
                                            <div class="slide-btm-role">
                                                <?php the_sub_field('role'); ?>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                <?php endif; ?>



                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>






        <!----footer-up-gallery-section --->



        <div class="container-fluid">
            <div class="row gallery-image-slider">

                <?php if (have_rows('gallery_image_repeater')) : ?>
                    <?php while (have_rows('gallery_image_repeater')) : the_row(); ?>

                        <div class="col-lg-2 col-sm-4 col-6 gal-img">
                            <img src="<?php the_sub_field('image'); ?>">
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>

            </div>
        </div>


        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let toggleContentButton = document.getElementById('toggleContent');
                let fullContent = document.querySelector('.full-mission-content');
                let missionContent = document.querySelector('.mission-content');

                if (toggleContentButton) {
                    toggleContentButton.addEventListener('click', function() {
                        if (fullContent.classList.contains('hidden')) {
                            missionContent.classList.add('hidden');
                            fullContent.classList.remove('hidden');
                            toggleContentButton.textContent = 'Read Less';
                        } else {
                            fullContent.classList.add('hidden');
                            missionContent.classList.remove('hidden');
                            toggleContentButton.textContent = 'Read More';
                        }
                    });
                }
            });


            document.addEventListener("DOMContentLoaded", function() {
                let toggleButtons = document.querySelectorAll('.toggle-content-btn');

                toggleButtons.forEach(function(button) {
                    button.addEventListener('click', function() {
                        let parent = button.closest('.testm-descripation');
                        let halfContent = parent.querySelector('.testimonial-half-content');
                        let fullContent = parent.querySelector('.full-testimonial-content');

                        if (fullContent.classList.contains('hidden')) {
                            halfContent.classList.add('hidden');
                            fullContent.classList.remove('hidden');
                            button.textContent = 'Read Less';
                        } else {
                            fullContent.classList.add('hidden');
                            halfContent.classList.remove('hidden');
                            button.textContent = 'Read More';
                        }
                    });
                });
            });


            document.addEventListener("DOMContentLoaded", function() {
                let toggleButton = document.getElementById('toggleButton');
                let portfolioItems = document.querySelectorAll('.portfolio-item');
                let itemsToShow = 4;
                let showingAll = false;

                if (portfolioItems.length <= itemsToShow) {
                    toggleButton.style.display = 'none'; // Hide button if there are 4 or fewer items
                }

                toggleButton.addEventListener('click', function() {
                    if (showingAll) {
                        // Hide items
                        portfolioItems.forEach(function(item, index) {
                            if (index >= itemsToShow) {
                                item.classList.add('hidden');
                            }
                        });
                        toggleButton.textContent = 'Show More';
                    } else {
                        // Show all items
                        portfolioItems.forEach(function(item) {
                            item.classList.remove('hidden');
                        });
                        toggleButton.textContent = 'Show Less';
                    }
                    showingAll = !showingAll;
                });
            });
        </script>



<?php endwhile;
endif; ?>
<?php get_footer() ?>