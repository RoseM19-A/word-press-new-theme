<?php

function register_styles(){
    $themePath = get_template_directory_uri();

    // Load Tailwind's compiled CSS
    wp_enqueue_style('tailwindcss', "$themePath/dist/output.css");

    register_a_stylesheet('my_new_theme_style', "$themePath/style.css");
}
function register_a_stylesheet($id, $path){
    wp_enqueue_style($id, $path);
}
add_action('wp_enqueue_scripts', 'register_styles');

function get_my_name(){
    return "Rosette";
}
?>