<?php
require_once get_template_directory() . '/includes/cpt.php';

require_once get_template_directory() . '/includes/assets.php';

require_once get_template_directory() . '/includes/theme-support.php';

function register_space_mission_cpt() {
    register_post_type( 'space_mission', array(
        'labels'      => array(
            'name'          => 'Space Missions',
            'singular_name' => 'Space Mission',
            'add_new_item'  => 'Add New Space Mission',
        ),
        'public'      => true,
        'has_archive' => true,
        'rewrite'     => array( 'slug' => 'space-mission' ), 
        'supports'    => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
        'menu_icon'   => 'dashicons-rocket', 
    ));
}
add_action( 'init', 'register_space_mission_cpt' );