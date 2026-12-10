<?php
/**
 * Plugin Name: SENA Content
 * Description: Watch catalogue, ACF fields, global settings and original content importer for SENA.
 * Version: 1.0.0
 * Requires PHP: 8.0
 */
defined('ABSPATH') || exit;
require __DIR__.'/permissions.php';
require __DIR__.'/media.php';
add_action('init','sena_register_content');
function sena_register_content(): void {
    register_post_type('sena_watch',['labels'=>['name'=>'Watches','singular_name'=>'Watch','add_new_item'=>'Add Watch','edit_item'=>'Edit Watch'], 'public'=>true,'has_archive'=>false,'rewrite'=>['slug'=>'watches'],'menu_icon'=>'dashicons-clock','supports'=>['title','thumbnail','page-attributes'],'show_in_rest'=>true,'capability_type'=>['sena_watch','sena_watches'],'map_meta_cap'=>true]);
    $termCaps=['manage_terms'=>'manage_sena_watch_terms','edit_terms'=>'manage_sena_watch_terms','delete_terms'=>'manage_sena_watch_terms','assign_terms'=>'edit_sena_watches'];
    register_taxonomy('sena_model','sena_watch',['label'=>'Watch Models','public'=>true,'hierarchical'=>true,'show_admin_column'=>true,'rewrite'=>false,'publicly_queryable'=>false,'meta_box_cb'=>false,'capabilities'=>$termCaps]);
    register_taxonomy('sena_collection','sena_watch',['label'=>'Collections','public'=>true,'hierarchical'=>true,'show_admin_column'=>true,'rewrite'=>false,'publicly_queryable'=>false,'meta_box_cb'=>false,'capabilities'=>$termCaps]);
}
register_activation_hook(__FILE__,function(){sena_register_content();flush_rewrite_rules();});
add_action('acf/init',function(){
    if(!function_exists('acf_add_local_field_group'))return;
    acf_add_options_page(['page_title'=>'SENA Site Settings','menu_title'=>'Site Settings','menu_slug'=>'sena-settings','capability'=>'edit_sena_site_content','redirect'=>false,'position'=>25,'icon_url'=>'dashicons-admin-settings']);
    acf_add_options_sub_page(['page_title'=>'Product Page Content','menu_title'=>'Product Page Content','parent_slug'=>'sena-settings','menu_slug'=>'sena-product-content','capability'=>'edit_sena_site_content']);
    require __DIR__.'/fields.php';
});
require __DIR__.'/import.php';
add_filter('acf/prepare_field',function($field){
    if(!str_starts_with($field['key']??'','field_sena_') || !in_array($field['type']??'',['textarea','text'],true))return $field;
    $schema=get_theme_root().'/sena/inc/content-defaults.json';
    static $defaults;if(!isset($defaults))$defaults=is_file($schema)?json_decode(file_get_contents($schema),true):[];
    $contentName=substr($field['key'],strlen('field_sena_'));
    if(!isset($defaults[$contentName]))return $field;
    $value=(string)($field['value']??'');
    $value=preg_replace('/<span id="copyright-year">.*?<\/span>/','{year}',$value);
    $value=preg_replace('/<br\s*\/?>|<\/span>\s*<span>|<em>/',"\n",$value);
    $field['value']=html_entity_decode(wp_strip_all_tags($value),ENT_QUOTES,'UTF-8');
    return $field;
});
// These templates use structured ACF content, so avoid an unrelated empty block canvas.
add_filter('use_block_editor_for_post',function($use,$post){
    if($post->post_type==='page'&&in_array($post->post_name,['home','warisan','heritage','specifications','owners-guide','contact'],true))return false;
    return $use;
},10,2);
