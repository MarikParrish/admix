<?php

/*
Plugin Name: FAQ list shortcode
Description: FAQ list shortcode
Version: 1.0.0
Author: Test
 */

function faq_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'ids' => ''
    ), $atts);

    if (empty ($atts['ids'])) {
        return '';
    }

    $post_ids = array_map('trim', explode(',', $atts['ids']));

    $args = array(
        'post_type' => 'faq',
        'post_status' => 'publish',
        'post__in' => $post_ids,
        'orderby' => 'post__in',
        'posts_per_page' => -1,
    );

    $query = new WP_Query($args);

    ob_start();

    if ($query->have_posts()):
        $counter = 1;
        ?>
        <div class="faq__shortcode-wrapper" itemscope itemtype="https://schema.org/FAQPage">
            <?php
            while ($query->have_posts()):
                $query->the_post();
                set_query_var('faq_counter', $counter);
                get_template_part('template-parts/content', 'faq_shortcode');
                $counter++;
            endwhile;
            ?>
        </div>
        <?php
        wp_reset_postdata();
    endif;
    return ob_get_clean();
}

add_shortcode('faq_list', 'faq_shortcode');

function fls_enqueue_scripts()
{
    wp_enqueue_style('fls-styles', plugins_url('assets/css/style.css', __FILE__), time());

    wp_enqueue_script('fls-scripts', plugins_url('assets/js/script.js', __FILE__), array('jquery'), time(), true);

    wp_localize_script('fls-scripts', 'faq_ajax', array(
        'url' => admin_url('admin-ajax.php')
    ));
}

add_action('wp_enqueue_scripts', 'fls_enqueue_scripts');

function fls_load_faq_item()
{
    $args = array(
        'post_type' => 'faq',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    );
    $query = new WP_Query($args);

    if ($query->have_posts()):
        ob_start();
        while ($query->have_posts()):
            $query->the_post();
            get_template_part('template-parts/content', 'faq_ajax');
        endwhile;

        $html = ob_get_clean();

        wp_send_json_success($html);
    else:
        wp_send_json_error('Posts not found');
    endif;

    wp_die();
}

add_action('wp_ajax_fls_load_faq_item', 'fls_load_faq_item');
add_action('wp_ajax_nopriv_fls_load_faq_item', 'fls_load_faq_item');