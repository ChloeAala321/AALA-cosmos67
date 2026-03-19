<?php
function cosmos_custom_post_types() {
    $mission_labels = array(
        'name'               => 'Missions',
        'singular_name'      => 'Mission',
        'add_new'            => 'Add New Mission',
        'add_new_item'       => 'Add New Mission',
        'edit_item'          => 'Edit Mission',
        'new_item'           => 'New Mission',
        'all_items'          => 'All Missions',
        'view_item'          => 'View Mission',
        'search_items'       => 'Search Missions',
        'not_found'          => 'No missions found',
        'not_found_in_trash' => 'No missions found in Trash',
        'menu_name'          => 'Missions'
    );

    $mission_args = array(
        'labels'             => $mission_labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'mission' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-rocket',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest'       => true 
    );

    register_post_type( 'mission', $mission_args );
}
add_action( 'init', 'cosmos_custom_post_types' );