<?php
/*
Template Name: FAQ ACF field
*/

get_header(); ?>

    <h1>FAQ ACF Page</h1>
    <div class="faq-acf-wrapper">
        <?php
        $faq_posts = get_field('faq_items');

        if (!empty($faq_posts)):
            $counter = 1;

            global $post;

            foreach ($faq_posts as $post):
                setup_postdata($post);
                if (get_post_status($post->ID) !== 'publish'):
                    continue;
                endif;

                $schema_questions[] = array(
                    '@type' => 'Question',
                    'name' => get_the_title(),
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text' => get_the_content()
                    )
                );

                set_query_var('faq_counter', $counter);
                get_template_part('template-parts/content', 'faq_plugin');

                $counter++;
            endforeach;

            wp_reset_postdata();

            if (!empty($schema_questions)):
                $final_schema = array(
                    '@context' => 'http://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $schema_questions,
                );

                echo '<script type="application/ld+json">' . json_encode($final_schema, JSON_UNESCAPED_UNICODE) . '</script>';
            endif;

        else:
            ?>
            FAQ Items Not Found
        <?php
        endif;
        ?>
    </div>

<?php get_footer(); ?>