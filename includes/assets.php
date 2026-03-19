<?php
function cvd_assets(){
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap', array(), null);
    
    wp_enqueue_script('tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false);
    
    wp_enqueue_style('cvd-styles', get_template_directory_uri() . "/style.css", array(), microtime());

}
add_action('wp_enqueue_scripts', 'cvd_assets');