<?php
/**
 * Front page — the Student Hope homepage.
 *
 * Composes the homepage from reusable template-parts. Every section
 * matches a block in the original Main.dc.html design.
 *
 * @package StudentHope
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<?php
// Hero: "Every child deserves a seat in class."
get_template_part( 'template-parts/hero' );

// Purple stats strip: 200+ / 95% / $2.5M+ / 1–10
get_template_part( 'template-parts/stats-bar' );

// "Our mission is simple: education for all."
get_template_part( 'template-parts/section', 'about' );

// "More ways we serve our community."
get_template_part( 'template-parts/section', 'programs' );

// "Real dreams. Real impact." — student story cards.
get_template_part( 'template-parts/section', 'stories' );

// "Pick a class. Change a life." — Class 1–10 picker.
get_template_part( 'template-parts/section', 'sponsor' );

// "Get involved" — Volunteer / Career / Partner / Donate.
get_template_part( 'template-parts/section', 'involved' );

// "Building trust through transparency."
get_template_part( 'template-parts/section', 'transparency' );

// Final CTA: "Let's build a brighter future together."
get_template_part( 'template-parts/cta-banner' );

get_footer();