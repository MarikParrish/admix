<?php
/*
Template Name: FAQ plugin shortcode
*/

get_header(); ?>

    <div class="faq__shortcode">
        <?php
            echo do_shortcode('[faq_list ids="7,    6,8,9"]');
        ?>
    </div>

<?php get_footer(); ?>