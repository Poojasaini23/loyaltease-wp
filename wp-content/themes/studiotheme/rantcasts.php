<?php /* Template Name: Rant Casts */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


        <p>Hello, world !! </p>

<?php endwhile;
endif; ?>
<?php get_footer() ?>