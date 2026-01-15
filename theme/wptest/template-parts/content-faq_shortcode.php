<?php
/**
 * Template part: content-faq_shortcode.php
 */

$counter = get_query_var( 'faq_counter' );
?>

<div class="faq__item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
    <div class="faq__item-header faq__item-spoiler-title">
        <span class="faq__item-number"><?php echo esc_html( $counter ); ?>. </span>
        <h3 itemprop="name"><?php the_title(); ?></h3>
    </div>

    <div class="faq__item-body faq__item-spoiler-content" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
        <div itemprop="text">
            <?php the_content(); ?>
        </div>
    </div>
</div>