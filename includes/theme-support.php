<?php
function cvd_theme_support (){
    add_theme_support('custom-logo');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    
    register_nav_menus(array(
        'primary_menu' => __('Primary Menu', 'textdomain'),
        'footer_menu'  => __('Footer Menu', 'textdomain')
    ));
}
add_action('init','cvd_theme_support');