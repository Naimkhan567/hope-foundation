<?php
/**
 * Custom taxonomies for stories and jobs.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'shf_register_taxonomies', 5 );
function shf_register_taxonomies() {

    register_taxonomy( 'story_category', array( 'story' ), array(
        'labels' => array(
            'name'          => __( 'Story Categories', 'student-hope' ),
            'singular_name' => __( 'Story Category', 'student-hope' ),
        ),
        'hierarchical' => true,
        'public'       => true,
        'show_ui'      => true,
        'show_in_rest' => true,
        'rewrite'      => array( 'slug' => 'story-category' ),
    ) );

    register_taxonomy( 'job_department', array( 'job' ), array(
        'labels' => array(
            'name'          => __( 'Job Departments', 'student-hope' ),
            'singular_name' => __( 'Job Department', 'student-hope' ),
        ),
        'hierarchical' => false,
        'public'       => true,
        'show_ui'      => true,
        'show_in_rest' => true,
        'rewrite'      => array( 'slug' => 'job-department' ),
    ) );
}

// Seed default story categories on activation.
add_action( 'after_switch_theme', function () {
    $defaults = array( 'Student stories', 'Alumni', 'Sponsor stories', 'Updates' );
    foreach ( $defaults as $name ) {
        if ( ! term_exists( $name, 'story_category' ) ) {
            wp_insert_term( $name, 'story_category' );
        }
    }
} );