<?php
defined('ABSPATH') || exit;
function sena_watch_capabilities(): array {
    return ['edit_sena_watches','edit_others_sena_watches','edit_private_sena_watches','edit_published_sena_watches','publish_sena_watches','read_private_sena_watches','delete_sena_watches','delete_others_sena_watches','delete_private_sena_watches','delete_published_sena_watches','manage_sena_watch_terms','edit_sena_site_content'];
}
add_action('init','sena_install_content_role',5);
function sena_install_content_role(): void {
    if(get_option('sena_content_role_version')==='1')return;
    $caps=array_fill_keys(array_merge(['read','upload_files','edit_posts','edit_others_posts','edit_published_posts','publish_posts','read_private_posts','edit_private_posts','edit_pages','edit_others_pages','edit_published_pages','edit_private_pages','publish_pages','read_private_pages'],sena_watch_capabilities()),true);
    $role=get_role('sena_content_editor');
    if(!$role)$role=add_role('sena_content_editor','SENA Content Editor',$caps);
    else{foreach(array_keys($role->capabilities) as $cap)if(!isset($caps[$cap]))$role->remove_cap($cap);foreach($caps as $cap=>$allowed)$role->add_cap($cap,$allowed);}
    $admin=get_role('administrator');if($admin)foreach(sena_watch_capabilities() as $cap)$admin->add_cap($cap);
    update_option('sena_content_role_version','1');
}
