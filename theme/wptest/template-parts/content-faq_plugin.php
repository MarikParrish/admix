<?php
/**
 * Template part: content-faq_shortcode.php
 */

$counter = get_query_var('faq_counter');
?>

<div class="faq__item">

    <div class="faq__item-header">
        <span class="faq__item-number"><?php echo esc_html($counter); ?>. </span>
        <h3><?php the_title(); ?></h3>
    </div>

    <div class="faq__item-body">
        <div>
            <?php the_content(); ?>
        </div>
    </div>
</div>