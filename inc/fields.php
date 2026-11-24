<?php
/**
 * Custom fields.
 *
 * Uses ACF / OpenFields when available (preferred).
 * Falls back to native meta boxes otherwise so admin editing still works.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* -------------------------------------------------------------------------
 * 1. Preferred path: ACF / OpenFields local field groups
 * ---------------------------------------------------------------------- */

add_action( 'acf/init', 'shf_register_field_groups' );
function shf_register_field_groups() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

    // ----- Student -----
    acf_add_local_field_group( array(
        'key'    => 'group_shf_student',
        'title'  => __( 'Student Details', 'student-hope' ),
        'fields' => array(
            array( 'key' => 'shf_s_class',    'label' => __( 'Class', 'student-hope' ), 'name' => 'class',  'type' => 'select', 'choices' => array_combine( range( 1, 10 ), range( 1, 10 ) ), 'required' => 1 ),
            array( 'key' => 'shf_s_dob',      'label' => __( 'Date of birth', 'student-hope' ), 'name' => 'dob', 'type' => 'date_picker' ),
            array( 'key' => 'shf_s_gender',   'label' => __( 'Gender', 'student-hope' ), 'name' => 'gender',   'type' => 'select', 'choices' => array( 'female' => 'Female', 'male' => 'Male', 'na' => 'Prefer not to say' ) ),
            array( 'key' => 'shf_s_school',   'label' => __( 'School', 'student-hope' ), 'name' => 'school',   'type' => 'text' ),
            array( 'key' => 'shf_s_why',      'label' => __( 'Why they need support', 'student-hope' ), 'name' => 'why', 'type' => 'textarea', 'rows' => 4 ),
            array( 'key' => 'shf_s_guardian', 'label' => __( 'Guardian name', 'student-hope' ), 'name' => 'guardian_name', 'type' => 'text' ),
            array( 'key' => 'shf_s_relation', 'label' => __( 'Relationship', 'student-hope' ), 'name' => 'guardian_relation', 'type' => 'text' ),
            array( 'key' => 'shf_s_phone',    'label' => __( 'Guardian phone', 'student-hope' ), 'name' => 'guardian_phone', 'type' => 'text' ),
            array( 'key' => 'shf_s_email',    'label' => __( 'Guardian email', 'student-hope' ), 'name' => 'guardian_email', 'type' => 'email' ),
            array( 'key' => 'shf_s_address',  'label' => __( 'Address', 'student-hope' ), 'name' => 'guardian_address', 'type' => 'text' ),
            array( 'key' => 'shf_s_photo',    'label' => __( 'Photo', 'student-hope' ), 'name' => 'photo', 'type' => 'image', 'return_format' => 'id' ),
            array( 'key' => 'shf_s_docs',     'label' => __( 'Report card / ID', 'student-hope' ), 'name' => 'documents', 'type' => 'file', 'return_format' => 'id' ),
            array( 'key' => 'shf_s_status',   'label' => __( 'Status', 'student-hope' ), 'name' => 'status', 'type' => 'select', 'choices' => array(
                'pending'   => 'Pending',
                'approved'  => 'Approved',
                'matched'   => 'Matched',
                'active'    => 'Active',
                'graduated' => 'Graduated',
            ), 'default_value' => 'pending' ),
            array( 'key' => 'shf_s_sponsor',  'label' => __( 'Sponsor', 'student-hope' ), 'name' => 'sponsor', 'type' => 'user', 'roles' => array( 'sponsor' ) ),
        ),
        'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'student' ) ) ),
    ) );

    // ----- Story -----
    acf_add_local_field_group( array(
        'key'    => 'group_shf_story',
        'title'  => __( 'Story Details', 'student-hope' ),
        'fields' => array(
            array( 'key' => 'shf_st_quote',   'label' => __( 'Quote', 'student-hope' ), 'name' => 'quote', 'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'shf_st_name',    'label' => __( 'Display name', 'student-hope' ), 'name' => 'display_name', 'type' => 'text' ),
            array( 'key' => 'shf_st_class',   'label' => __( 'Display class', 'student-hope' ), 'name' => 'display_class', 'type' => 'number' ),
            array( 'key' => 'shf_st_student', 'label' => __( 'Linked student', 'student-hope' ), 'name' => 'student', 'type' => 'post_object', 'post_type' => array( 'student' ), 'return_format' => 'id' ),
        ),
        'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'story' ) ) ),
    ) );

    // ----- Job -----
    acf_add_local_field_group( array(
        'key'    => 'group_shf_job',
        'title'  => __( 'Job Details', 'student-hope' ),
        'fields' => array(
            array( 'key' => 'shf_j_type',     'label' => __( 'Type', 'student-hope' ), 'name' => 'type', 'type' => 'select', 'choices' => array(
                'full-time' => 'Full-time',
                'part-time' => 'Part-time',
                'volunteer' => 'Volunteer',
            ) ),
            array( 'key' => 'shf_j_location', 'label' => __( 'Location', 'student-hope' ), 'name' => 'location', 'type' => 'text', 'default_value' => 'Dhaka' ),
            array( 'key' => 'shf_j_open',     'label' => __( 'Open?', 'student-hope' ), 'name' => 'is_open', 'type' => 'true_false', 'default_value' => 1 ),
        ),
        'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'job' ) ) ),
    ) );

    // ----- Report -----
    acf_add_local_field_group( array(
        'key'    => 'group_shf_report',
        'title'  => __( 'Report File', 'student-hope' ),
        'fields' => array(
            array( 'key' => 'shf_r_year', 'label' => __( 'Year', 'student-hope' ), 'name' => 'year', 'type' => 'number', 'required' => 1 ),
            array( 'key' => 'shf_r_file', 'label' => __( 'PDF file', 'student-hope' ), 'name' => 'file', 'type' => 'file', 'return_format' => 'url', 'mime_types' => 'pdf', 'required' => 1 ),
        ),
        'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'report' ) ) ),
    ) );
}

/* -------------------------------------------------------------------------
 * 2. Fallback path: native meta boxes
 * ---------------------------------------------------------------------- */

add_action( 'add_meta_boxes', function () {
    if ( function_exists( 'acf_add_local_field_group' ) ) return;

    add_meta_box( 'shf_student_meta', __( 'Student Details', 'student-hope' ), 'shf_render_student_metabox', 'student', 'normal', 'high' );
    add_meta_box( 'shf_story_meta',   __( 'Story Details', 'student-hope' ),   'shf_render_story_metabox',   'story',   'normal', 'high' );
    add_meta_box( 'shf_job_meta',     __( 'Job Details', 'student-hope' ),     'shf_render_job_metabox',     'job',     'normal', 'high' );
    add_meta_box( 'shf_report_meta',  __( 'Report File', 'student-hope' ),     'shf_render_report_metabox',  'report',  'normal', 'high' );
} );

function shf_render_student_metabox( $post ) {
    wp_nonce_field( 'shf_student_meta', 'shf_student_meta_nonce' );
    $fields = array(
        'class'          => __( 'Class (1-10)', 'student-hope' ),
        'guardian_name'  => __( 'Guardian name', 'student-hope' ),
        'guardian_phone' => __( 'Guardian phone', 'student-hope' ),
        'guardian_email' => __( 'Guardian email', 'student-hope' ),
        'school'         => __( 'School', 'student-hope' ),
        'status'         => __( 'Status (pending/approved/active)', 'student-hope' ),
    );
    foreach ( $fields as $k => $label ) {
        $v = get_post_meta( $post->ID, $k, true );
        printf(
            '<p><label><b>%1$s</b><br><input type="text" name="shf[%2$s]" value="%3$s" style="width:100%%;"></label></p>',
            esc_html( $label ),
            esc_attr( $k ),
            esc_attr( $v )
        );
    }
}

function shf_render_story_metabox( $post ) {
    wp_nonce_field( 'shf_story_meta', 'shf_story_meta_nonce' );
    $quote = get_post_meta( $post->ID, 'quote', true );
    $name  = get_post_meta( $post->ID, 'display_name', true );
    $class = get_post_meta( $post->ID, 'display_class', true );
    printf( '<p><label><b>%s</b><br><textarea name="shf[quote]" rows="3" style="width:100%%;">%s</textarea></label></p>',
        esc_html__( 'Quote', 'student-hope' ), esc_textarea( $quote ) );
    printf( '<p><label><b>%s</b><br><input type="text" name="shf[display_name]" value="%s" style="width:100%%;"></label></p>',
        esc_html__( 'Display name', 'student-hope' ), esc_attr( $name ) );
    printf( '<p><label><b>%s</b><br><input type="number" name="shf[display_class]" value="%s" style="width:100%%;"></label></p>',
        esc_html__( 'Display class', 'student-hope' ), esc_attr( $class ) );
}

function shf_render_job_metabox( $post ) {
    wp_nonce_field( 'shf_job_meta', 'shf_job_meta_nonce' );
    $type = get_post_meta( $post->ID, 'type', true );
    $loc  = get_post_meta( $post->ID, 'location', true );
    $open = get_post_meta( $post->ID, 'is_open', true );
    printf( '<p><label><b>%s</b><br><input type="text" name="shf[type]" value="%s" style="width:100%%;"></label></p>',
        esc_html__( 'Type (full-time/part-time/volunteer)', 'student-hope' ), esc_attr( $type ) );
    printf( '<p><label><b>%s</b><br><input type="text" name="shf[location]" value="%s" style="width:100%%;"></label></p>',
        esc_html__( 'Location', 'student-hope' ), esc_attr( $loc ) );
    printf( '<p><label><input type="checkbox" name="shf[is_open]" value="1" %s> %s</label></p>',
        checked( $open, '1', false ), esc_html__( 'Role is open', 'student-hope' ) );
}

function shf_render_report_metabox( $post ) {
    wp_nonce_field( 'shf_report_meta', 'shf_report_meta_nonce' );
    $year = get_post_meta( $post->ID, 'year', true );
    $file = get_post_meta( $post->ID, 'file', true );
    printf( '<p><label><b>%s</b><br><input type="number" name="shf[year]" value="%s" style="width:100%%;"></label></p>',
        esc_html__( 'Year', 'student-hope' ), esc_attr( $year ) );
    printf( '<p><label><b>%s</b><br><input type="url" name="shf[file]" value="%s" style="width:100%%;"></label></p>',
        esc_html__( 'PDF URL', 'student-hope' ), esc_attr( $file ) );
}

add_action( 'save_post', function ( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    if ( empty( $_POST['shf'] ) || ! is_array( $_POST['shf'] ) ) return;

    $nonce_map = array(
        'student' => 'shf_student_meta_nonce',
        'story'   => 'shf_story_meta_nonce',
        'job'     => 'shf_job_meta_nonce',
        'report'  => 'shf_report_meta_nonce',
    );
    $pt = get_post_type( $post_id );
    if ( ! isset( $nonce_map[ $pt ] ) ) return;
    $nonce_field = $nonce_map[ $pt ];
    if ( empty( $_POST[ $nonce_field ] ) || ! wp_verify_nonce( $_POST[ $nonce_field ], 'shf_' . $pt . '_meta' ) ) return;

    foreach ( $_POST['shf'] as $key => $val ) {
        $k = sanitize_key( $key );
        if ( is_array( $val ) ) continue;
        update_post_meta( $post_id, $k, sanitize_text_field( wp_unslash( $val ) ) );
    }
} );