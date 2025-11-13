<?php /* Template Name: blog-page */

get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


        <div class="bg-gray">

            <div class="bg-blog">


                <div class="container">

                    <div class="col-md-12 additional-service-section">


                        <div class="wwr-title">
                            Our portfolio </div>

                    </div>

                    <div class="row blog-row">

                        <!-------copy query here---->
                        <?php
                        // The Query
                        $args = array(
                            'post_type' => 'post',
                            'orderby' => "ID",
                            'order' => 'desc',
                        );
                        $the_query = new WP_Query($args);


                        // The Loop
                        if ($the_query->have_posts()) {
                            while ($the_query->have_posts()) {
                                $the_query->the_post(); ?>

                                <div class="col-md-3">
                                    <div class="carda  rounded wow fadeInDown" data-wow-duration="1.2s" data-wow-delay=".6s">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php 
                                            $image_id = get_post_thumbnail_id();
                                            $image_url = wp_get_attachment_image_url($image_id, 'full');
                                            $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);

                                            echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($image_alt) . '">';
                                            ?>
                                        </a>

                                        <div class="card-content-box">
                                            <div class="card-body">
                                                <div class="card-titles"><?php the_title(); ?></div>
                                            </div>

                                            <div class="card-category">
                                                <?php
                                                $categories = get_the_category();
                                                if (!empty($categories)) {
                                                    foreach ($categories as $category) {
                                                        echo '<span class="category">' . esc_html($category->name) . '</span> ';
                                                    }
                                                }
                                                ?>
                                                <div class="card-date"><?php echo get_the_date(); ?></div>

                                            </div>
                                        </div>




                                    </div>
                                </div>
                        <?php
                                //  echo paginate_links();

                            }
                        } else {
                            // no posts found
                        }

                        /* Restore original Post Data */
                        wp_reset_postdata();

                        ?>
                        <!-------end  query here---->
                    </div>
                </div>

            </div>



        </div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>