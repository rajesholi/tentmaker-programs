<?php
/** Program helpers and ACF fields. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tentmaker_program_status_label( $status ) {
    $labels = array(
        'open' => __( 'Applications Open', 'tentmaker' ),
        'coming_soon' => __( 'Coming Soon', 'tentmaker' ),
        'closed' => __( 'Applications Closed', 'tentmaker' ),
        'ongoing' => __( 'Currently Running', 'tentmaker' ),
    );
    return $labels[ $status ] ?? '';
}

function tentmaker_related_programs( $program_id, $limit = 3 ) {
    $ids = array();
    $terms = wp_get_post_terms( $program_id, 'program_category', array( 'fields' => 'ids' ) );
    if ( ! is_wp_error( $terms ) && $terms ) {
        $same = get_posts( array(
            'post_type' => 'tm_program', 'post_status' => 'publish', 'posts_per_page' => $limit,
            'post__not_in' => array( $program_id ), 'fields' => 'ids',
            'tax_query' => array( array( 'taxonomy' => 'program_category', 'field' => 'term_id', 'terms' => $terms ) ),
        ) );
        $ids = $same;
    }
    $remaining = $limit - count( $ids );
    if ( $remaining > 0 ) {
        $fallback = get_posts( array(
            'post_type' => 'tm_program', 'post_status' => 'publish', 'posts_per_page' => $remaining,
            'post__not_in' => array_merge( array( $program_id ), $ids ), 'fields' => 'ids', 'orderby' => 'date', 'order' => 'DESC',
        ) );
        $ids = array_merge( $ids, $fallback );
    }
    return new WP_Query( array(
        'post_type' => 'tm_program', 'post_status' => 'publish', 'posts_per_page' => $limit,
        'post__in' => $ids ?: array( 0 ), 'orderby' => 'post__in',
    ) );
}

function tentmaker_program_archive_query( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'tm_program' ) ) {
        $query->set( 'posts_per_page', 6 );
        $query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
    }
}
add_action( 'pre_get_posts', 'tentmaker_program_archive_query' );

function tentmaker_register_program_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) { return; }

    acf_add_local_field_group( array(
        'key' => 'group_tentmaker_program_details',
        'title' => 'Program Details',
        'fields' => array(
            array( 'key'=>'field_program_eyebrow','label'=>'Program Eyebrow','name'=>'program_eyebrow','type'=>'text' ),
            array( 'key'=>'field_program_short_summary','label'=>'Short Summary','name'=>'program_short_summary','type'=>'textarea','rows'=>3,'required'=>1 ),
            array( 'key'=>'field_program_duration','label'=>'Program Duration','name'=>'program_duration','type'=>'text' ),
            array( 'key'=>'field_program_schedule','label'=>'Program Schedule','name'=>'program_schedule','type'=>'text' ),
            array( 'key'=>'field_program_mode','label'=>'Program Mode','name'=>'program_mode','type'=>'select','choices'=>array('On-site'=>'On-site','Online'=>'Online','Hybrid'=>'Hybrid'),'return_format'=>'value' ),
            array( 'key'=>'field_program_status','label'=>'Program Status','name'=>'program_status','type'=>'select','choices'=>array('open'=>'Applications Open','coming_soon'=>'Coming Soon','closed'=>'Applications Closed','ongoing'=>'Currently Running'),'return_format'=>'value' ),
            array( 'key'=>'field_program_overview','label'=>'Program Overview','name'=>'program_overview','type'=>'wysiwyg','tabs'=>'all','toolbar'=>'full','media_upload'=>1 ),
            array( 'key'=>'field_learning_title','label'=>"Learning Section Title",'name'=>'learning_section_title','type'=>'text','default_value'=>"What You'll Learn" ),
            array( 'key'=>'field_learning_intro','label'=>'Learning Introduction','name'=>'learning_introduction','type'=>'textarea','rows'=>3 ),
            array( 'key'=>'field_learning_items','label'=>'Learning Items','name'=>'learning_items','type'=>'repeater','layout'=>'block','button_label'=>'Add Learning Item','sub_fields'=>array(
                array('key'=>'field_learning_item_title','label'=>'Title','name'=>'title','type'=>'text'),
                array('key'=>'field_learning_item_description','label'=>'Description','name'=>'description','type'=>'textarea','rows'=>3),
            ) ),
            array( 'key'=>'field_outcomes_title','label'=>'Outcomes Title','name'=>'outcomes_title','type'=>'text','default_value'=>'Program Outcomes' ),
            array( 'key'=>'field_outcomes_intro','label'=>'Outcomes Introduction','name'=>'outcomes_introduction','type'=>'textarea','rows'=>3 ),
            array( 'key'=>'field_outcome_items','label'=>'Outcome Items','name'=>'outcome_items','type'=>'repeater','layout'=>'table','button_label'=>'Add Outcome','sub_fields'=>array(
                array('key'=>'field_outcome','label'=>'Outcome','name'=>'outcome','type'=>'text'),
            ) ),
            array( 'key'=>'field_admission_title','label'=>'Admission Title','name'=>'admission_title','type'=>'text','default_value'=>'Admission Requirements' ),
            array( 'key'=>'field_admission_description','label'=>'Admission Description','name'=>'admission_description','type'=>'wysiwyg' ),
            array( 'key'=>'field_admission_requirements','label'=>'Admission Requirements','name'=>'admission_requirements','type'=>'repeater','layout'=>'table','button_label'=>'Add Requirement','sub_fields'=>array(
                array('key'=>'field_requirement','label'=>'Requirement','name'=>'requirement','type'=>'text'),
            ) ),
            array( 'key'=>'field_who_for_title','label'=>"Who It's For Title",'name'=>'who_for_title','type'=>'text','default_value'=>'Who This Program Is For' ),
            array( 'key'=>'field_target_audience','label'=>'Target Audience','name'=>'target_audience','type'=>'repeater','layout'=>'table','button_label'=>'Add Audience','sub_fields'=>array(
                array('key'=>'field_audience','label'=>'Audience','name'=>'audience','type'=>'text'),
            ) ),
            array( 'key'=>'field_format_title','label'=>'Program Format Title','name'=>'program_format_title','type'=>'text','default_value'=>'Program Format' ),
            array( 'key'=>'field_format_description','label'=>'Program Format Description','name'=>'program_format_description','type'=>'wysiwyg' ),
            array( 'key'=>'field_format_items','label'=>'Program Format Items','name'=>'program_format_items','type'=>'repeater','layout'=>'block','button_label'=>'Add Format Detail','sub_fields'=>array(
                array('key'=>'field_format_label','label'=>'Label','name'=>'label','type'=>'text'),
                array('key'=>'field_format_value','label'=>'Value','name'=>'value','type'=>'text'),
            ) ),
            array( 'key'=>'field_show_note','label'=>'Show Important Note','name'=>'show_important_note','type'=>'true_false','ui'=>1 ),
            array( 'key'=>'field_note_title','label'=>'Important Note Title','name'=>'important_note_title','type'=>'text','default_value'=>'Important Note','conditional_logic'=>array(array(array('field'=>'field_show_note','operator'=>'==','value'=>'1'))) ),
            array( 'key'=>'field_note_text','label'=>'Important Note Text','name'=>'important_note_text','type'=>'wysiwyg','conditional_logic'=>array(array(array('field'=>'field_show_note','operator'=>'==','value'=>'1'))) ),
            array( 'key'=>'field_cta_title','label'=>'CTA Title','name'=>'program_cta_title','type'=>'text','default_value'=>'Ready to Apply?' ),
            array( 'key'=>'field_cta_description','label'=>'CTA Description','name'=>'program_cta_description','type'=>'textarea','rows'=>3 ),
            array( 'key'=>'field_cta_link','label'=>'Primary CTA Link','name'=>'program_cta_link','type'=>'link','return_format'=>'array' ),
            array( 'key'=>'field_secondary_cta','label'=>'Secondary CTA Link','name'=>'program_secondary_cta','type'=>'link','return_format'=>'array' ),
        ),
        'location' => array( array( array( 'param'=>'post_type','operator'=>'==','value'=>'tm_program' ) ) ),
        'position' => 'normal', 'style' => 'default', 'active' => true,
    ) );

    acf_add_local_field_group( array(
        'key' => 'group_tentmaker_home_programs',
        'title' => 'Home Page Programs',
        'fields' => array(
            array('key'=>'field_home_programs_eyebrow','label'=>'Programs Eyebrow','name'=>'home_programs_eyebrow','type'=>'text','default_value'=>'Explore Our Programs'),
            array('key'=>'field_home_programs_heading','label'=>'Programs Heading','name'=>'home_programs_heading','type'=>'text','default_value'=>'Practical programs built for real outcomes'),
            array('key'=>'field_home_programs_intro','label'=>'Programs Introduction','name'=>'home_programs_introduction','type'=>'textarea','rows'=>3),
            array('key'=>'field_home_featured_programs','label'=>'Featured Programs','name'=>'home_featured_programs','type'=>'relationship','post_type'=>array('tm_program'),'taxonomy'=>array('program_category'),'filters'=>array('search','post_type','taxonomy'),'min'=>1,'max'=>4,'return_format'=>'object'),
            array('key'=>'field_programs_archive_button','label'=>'View All Button Text','name'=>'programs_archive_button_text','type'=>'text','default_value'=>'View All Programs'),
        ),
        'location' => array( array( array( 'param'=>'page_type','operator'=>'==','value'=>'front_page' ) ) ),
        'position' => 'normal', 'style' => 'default', 'active' => true,
    ) );
}
add_action( 'acf/init', 'tentmaker_register_program_acf_fields' );
