<?php
/**
 * The front page — composes all homepage template parts.
 *
 * Section order (v1.3.0):
 * 1. Hero (with search bar + framed workshop video)
 * 2. Trust Bar (condensed 4-icon trust strip — moved higher)
 * 3. Engine Types (category grid)
 * 4. Featured Engines (expanded to 6 cards)
 * 5. Brands Marquee
 * 6. How It Works (4-step process)
 * 7. Shipping Info
 * 8. Warranty Section
 * 9. Testimonials (with verified buyer badges)
 * 10. Contact Form
 *
 * @package MotorDZ
 */

get_header();
?>

<?php get_template_part( 'template-parts/hero' ); ?>

<?php /* Feature #10: Trust bar moved directly under hero */ ?>
<?php get_template_part( 'template-parts/trust-bar' ); ?>

<?php get_template_part( 'template-parts/engine-types' ); ?>

<?php /* Feature #6: Featured engines expanded from 3 to 6 */ ?>
<?php get_template_part( 'template-parts/featured-engines' ); ?>

<?php get_template_part( 'template-parts/brands-marquee' ); ?>

<?php get_template_part( 'template-parts/why-choose-us' ); ?>

<?php get_template_part( 'template-parts/how-it-works' ); ?>

<?php get_template_part( 'template-parts/shipping-info' ); ?>

<?php get_template_part( 'template-parts/warranty-section' ); ?>

<?php /* Feature #12: Testimonials with verified buyer badges */ ?>
<?php get_template_part( 'template-parts/testimonials' ); ?>

<?php get_template_part( 'template-parts/contact-form' ); ?>

<?php
get_footer();
