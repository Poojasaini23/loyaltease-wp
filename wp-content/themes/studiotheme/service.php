<?php /* Template Name: service*/
get_header("black"); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <div class="bg-lightgreen">

            <div class="container">
                <div class="row">
                    <div class="col-md-12 additional-service-section">


                        <div class="wwr-title">

                            <?php the_field("first_section_serivce_title") ?> </div>
                        <div class="wcr-title">

                            <?php the_field("first_section_service_subtitle") ?> </div>
                    </div>

                </div>
                <div class="row services-row">

                    <?php if (have_rows('services_repeater')) : ?>
                        <?php while (have_rows('services_repeater')) : the_row(); ?>
                            <div class="col-sm-4 col-md-3 col-6 ser-col">
                                <div class="service-box">
                                    <img src="<?php the_sub_field("image") ?>" alt="service-img" />
                                    <div class="ser-title">
                                        <?php the_sub_field("title") ?> </div>

                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>


        <div class="bg-gray">

            <div class="container">
                <div class="row">
                    <div class="col-md-12 additional-service-section">


                        <div class="wwr-title">

                            <?php the_field("portfolio_title") ?> </div>
                        <div class="wcr-title">

                            <?php the_field("portfolio_subtitle") ?> </div>
                    </div>

                </div>


            </div>




            <div class="Creative-Edge" style="background-image:url(' <?php the_field('portfolio_bottom_section_bg_image'); ?>); ">
                <div class="creative-Edge-description">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="protfolio-btm-sec">
                                    <div class="portfolio-btm-section-row ">
                                        <?php if (have_rows('portfolio_bottom_section_icons')) : ?>
                                            <?php while (have_rows('portfolio_bottom_section_icons')) : the_row(); ?>

                                                <img src="<?php the_sub_field('image'); ?>">

                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="edge-feature-title">
                                        <?php the_field("portfolio_bottom_section_title") ?>
                                    </div>
                                    <div class="edge-feature-description">
                                        <?php the_field("portfolio_bottom_section_description") ?>
                                    </div>
                                    <div class="edge-btn"> <a href="<?php the_field("portfolio_bottom_section_button_url") ?>" class="base-btn"><?php the_field("portfolio_bottom_section_button") ?></a></div>
                                </div>
                            </div>

                            <div class="col-md-6 service-music-section">
                                <div class="service-voiceover-play-image">
                                    <?php if (have_rows('portfolio_bottom_section_repeater')) : ?>
                                        <?php while (have_rows('portfolio_bottom_section_repeater')) : the_row(); ?>
                                            <div class="track">
                                                <span><?php the_sub_field("portfolio_bottom_section_repeater_name"); ?> <br> <small><?php the_sub_field("portfolio_bottom_section_repeater_music_by"); ?></small></span>

                                                <div class="mus-btn">
                                                    <button class="play-button-music" data-id="<?php echo get_row_index(); ?>">
                                                        <i class="fas fa-play play-icon"></i>
                                                    </button>
                                                    <span id="time-track-music<?php echo get_row_index(); ?>">0:00</span> / <span id="duration-track-music<?php echo get_row_index(); ?>">0:00</span>
                                                </div>

                                                <div class="volume-control">
                                                    <img src="https://img.icons8.com/ios-filled/50/ffffff/low-volume.png" alt="Volume" width="20" class="mute-button-music" data-id="<?php echo get_row_index(); ?>">
                                                    <input type="range" class="volume-slider-music bg-danger" data-id="<?php echo get_row_index(); ?>" min="0" max="1" step="0.01" value="1">
                                                </div>
                                                <audio id="track-music<?php echo get_row_index(); ?>" src="<?php the_sub_field("portfolio_bottom_section_repeater_music_file"); ?>"></audio>
                                            </div>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="creative-edge-bg"></div>
            </div>






            <div class="container">
                <div class="row service-mice-section">
                    <div class="col-sm-7 ">
                        <div class="service-workwithus-title">

                            <?php the_field("work_with_us_title") ?>
                        </div>

                        <div class="service-workwithus-heading">
                            <?php the_field("work_with_us_heading") ?>

                        </div>

                        <div class="service-workwithus-subtitle">
                            <?php the_field("work_with_us_description") ?>
                        </div>

                        <div class="service-workwithus-button">
                            <a href="<?php the_field("work_with_us_button_url") ?>" class="base-btn"><?php the_field("work_with_us_button") ?></a>
                        </div>

                    </div>

                    <div class="col-sm-5 col-md-5 mic-sec ">
                        <img src="<?php the_field("work_with_us_mice_pic") ?>" />
                    </div>
                </div>
            </div>







            <div class="container" id="voiceover-section">

                <div class="row">
                    <div class="col-lg-5 col-md-6">
                        <div class="wwr-title">
                            <?php the_field("expertise_title") ?>
                        </div>
                        <div class="wcr-title">
                            <?php the_field("expertise_heading") ?>
                        </div>

                        <div class="service-expertise-description">
                            <p> <?php the_field("expertise_description") ?></p>
                        </div>
                        <div class="service-expertise-button">
                            <a href="<?php the_field("expertise_button_url") ?>" class="base-btn"><?php the_field("expertise_button") ?></a>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-6">
                        <div class="row">
                            <?php if (have_rows('expertise_service_repeater')) : ?>
                                <?php while (have_rows('expertise_service_repeater')) : the_row(); ?>
                                    <div class="col-6 ser-col">

                                        <div class="service-box">
                                            <img src="<?php the_sub_field("icon") ?>" alt="service-img" />
                                            <div class="ser-title">
                                                <?php the_sub_field("title") ?> </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>


                        </div>
                    </div>
                </div>
            </div>




            <div class="voiceover-sec">
                <div class="container">
                    <div class="row ">
                        <div class="col-md-6">
                            <div class="service-voiceover-title wwr-title">
                                <?php the_field("voiceover_portfolio_title") ?>
                            </div>

                            <div class="service-voiceover-heading wcr-title">
                                <?php the_field("voiceover_portfolio_heading") ?>
                            </div>

                            <div class="service-voiceover-description">
                                <p>
                                    <?php the_field("voicerover_portfolio_description") ?>
                                </p>
                            </div>

                            <div class="service-voiceover-play-image">
                                <?php if (have_rows('music_repeater')) : ?>
                                    <?php while (have_rows('music_repeater')) : the_row(); ?>
                                        <div class="track">
                                            <span><?php the_sub_field("music_name"); ?> <br> <small><?php the_sub_field("music_by"); ?></small></span>

                                            <div class="mus-btn">
                                                <button class="play-button" data-id="<?php echo get_row_index(); ?>">
                                                    <i class="fas fa-play play-icon"></i>
                                                </button>
                                                <span id="time-track<?php echo get_row_index(); ?>">0:00</span> / <span id="duration-track<?php echo get_row_index(); ?>">0:00</span>
                                            </div>

                                            <div class="volume-control">
                                                <img src="https://img.icons8.com/ios-filled/50/ffffff/low-volume.png" alt="Volume" width="20" class="mute-button" data-id="<?php echo get_row_index(); ?>">
                                                <input type="range" class="volume-slider bg-danger" data-id="<?php echo get_row_index(); ?>" min="0" max="1" step="0.01" value="1">
                                            </div>
                                            <audio id="track<?php echo get_row_index(); ?>" src="<?php the_sub_field("music_file"); ?>"></audio>
                                        </div>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="voiceover-right-section-image">
                                <img src="<?php the_field("voicerover_right_section_image") ?>" alt="playimage" />
                            </div>
                        </div>
                        <div class="service-voiceover-button">
                            <a target="_blank" href="<?php the_field("book_call_url") ?>" class="base-btn"><?php the_field("book_call_button") ?></a>
                        </div>
                    </div>
                </div>


                <div class="service-voiceover-bg-right">
                    <img src="<?php the_field("voicerover_right_section_bg_icon") ?>" alt="voicerover_right_section_bg_icon" />

                </div>


            </div>

    <?php endwhile;
endif; ?>
    <?php get_footer() ?>