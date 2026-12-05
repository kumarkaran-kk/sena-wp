<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/inc/helpers.php';
require_once __DIR__.'/inc/product-card.php';
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','gallery','caption','style','script']);
    register_nav_menus(['primary'=>'Main navigation','footer_explore'=>'Footer: Explore','footer_support'=>'Footer: Support']);
});
add_action('wp_enqueue_scripts', function () {
    foreach (['fonts/fonts','css/global','css/style','css/inner'] as $asset) {
        wp_enqueue_style('sena-'.basename($asset), get_theme_file_uri('assets/'.$asset.'.css'), [], filemtime(__DIR__.'/assets/'.$asset.'.css'));
    }
    if (is_singular('sena_watch')) {
        wp_enqueue_style('sena-product',get_theme_file_uri('assets/css/product.css'),['sena-inner'],filemtime(__DIR__.'/assets/css/product.css'));
        wp_enqueue_script('sena-product',get_theme_file_uri('assets/js/product.js'),[],filemtime(__DIR__.'/assets/js/product.js'),true);
    }
    wp_enqueue_style('sena-wordpress',get_theme_file_uri('assets/css/wordpress.css'),['sena-style'],filemtime(__DIR__.'/assets/css/wordpress.css'));
    wp_enqueue_script('sena-main',get_theme_file_uri('assets/js/main.js'),[],filemtime(__DIR__.'/assets/js/main.js'),true);
});
add_action('wp_head',function(){
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION')) return;
    $description=is_singular('sena_watch')?get_post_meta(get_queried_object_id(),'description',true):get_post_meta(get_queried_object_id(),'seo_description',true);
    if($description)echo '<meta name="description" content="'.esc_attr(wp_strip_all_tags($description)).'">'."\n";
});
add_action('admin_notices',function(){
    if(!function_exists('acf_add_local_field_group'))echo '<div class="notice notice-error"><p>SENA needs Advanced Custom Fields PRO for content editing. Existing content continues to display.</p></div>';
    if(!post_type_exists('sena_watch'))echo '<div class="notice notice-error"><p>Activate the SENA Content plugin to manage watches and site settings.</p></div>';
});
add_filter('acf/settings/save_json',function($path){return __DIR__.'/acf-json';});
add_filter('acf/settings/load_json',function($paths){$paths[]=__DIR__.'/acf-json';return $paths;});
