<?php get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


        <div class="bg-gray">
            <div class="container">

                <div class="row">

                    <div class="col-12 main-content">


                        <!-- <?php if (has_post_thumbnail()) { ?>
                            <div class="post-thumbnail">
                                <?php the_post_thumbnail(); ?> 
                            </div>
                        <?php } ?> -->

                        <div class="wcr-title">
                        <?php the_title(); ?></div> <!-- Display the title -->


                        <?php the_content(); ?>
                    </div>
                </div>

            </div>

        </div>



<?php endwhile;
endif; ?>
<?php get_footer() ?>