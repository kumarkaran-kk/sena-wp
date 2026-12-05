<?php
defined('ABSPATH') || exit;
add_action('admin_menu',function(){add_management_page('SENA Setup','SENA Setup','manage_options','sena-setup','sena_setup_screen');});
function sena_setup_screen(): void {
    if(!current_user_can('manage_options'))return;
    echo '<div class="wrap"><h1>SENA Content Setup</h1><p>Import the original SENA pages, watches, media, settings and menus. Existing imported values are preserved. Run this after activating the SENA theme and ACF PRO.</p>';
    if(isset($_POST['sena_import'])){check_admin_referer('sena_import');$result=sena_import_original();echo '<div class="notice notice-'.(is_wp_error($result)?'error':'success').'"><p>'.esc_html(is_wp_error($result)?$result->get_error_message():$result).'</p></div>';}
    echo '<form method="post">';wp_nonce_field('sena_import');submit_button('Import original content','primary','sena_import');echo '</form></div>';
}
function sena_import_field(string $name,$value,$target): void {
    if($target==='option'){
        if(get_option('options_'.$name,null)!==null)return;
    }elseif(metadata_exists('post',(int)$target,$name))return;
    update_field('field_sena_'.$name,$value,$target);
}
function sena_import_media(string $relative) {
    static $cache=[];if(isset($cache[$relative]))return $cache[$relative];
    $existing=get_posts(['post_type'=>'attachment','post_status'=>'inherit','numberposts'=>1,'meta_key'=>'_sena_source_asset','meta_value'=>$relative,'fields'=>'ids']);
    if($existing)return $cache[$relative]=(int)$existing[0];
    $source=get_theme_root().'/sena/'.$relative;
    if(!is_file($source))return new WP_Error('missing_asset','Missing SENA asset: '.$relative);
    $upload=wp_upload_bits(basename($relative),null,file_get_contents($source));
    if(!empty($upload['error']))return new WP_Error('upload',$upload['error']);
    $type=wp_check_filetype($upload['file']);
    $id=wp_insert_attachment(['post_mime_type'=>$type['type'],'post_title'=>ucwords(str_replace(['-','_'], ' ',pathinfo($relative,PATHINFO_FILENAME))),'post_status'=>'inherit'],$upload['file'],0,true);
    if(is_wp_error($id))return $id;
    update_post_meta($id,'_sena_source_asset',$relative);
    require_once ABSPATH.'wp-admin/includes/media.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$upload['file']));
    update_post_meta($id,'_wp_attachment_image_alt',get_the_title($id));
    return $cache[$relative]=(int)$id;
}
function sena_import_original() {
    if(!function_exists('update_field'))return new WP_Error('acf','Activate Advanced Custom Fields PRO first.');
    if(get_stylesheet()!=='sena')return new WP_Error('theme','Activate the SENA theme first.');
    $titles=['home'=>'Home','warisan'=>'Warisan','heritage'=>'Our Heritage','specifications'=>'Specifications','owners-guide'=>'Owner’s Guide','contact'=>'Contact'];$pages=[];
    foreach($titles as $slug=>$title){$page=get_page_by_path($slug);$id=$page?$page->ID:wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title],true);if(is_wp_error($id))return $id;$pages[$slug]=(int)$id;}
    $theme=get_theme_root().'/sena';$schemas=json_decode(file_get_contents($theme.'/inc/content-fields.json'),true);$defaults=json_decode(file_get_contents($theme.'/inc/content-defaults.json'),true);
    // Register page-specific groups now that page IDs exist, including on first import.
    require __DIR__.'/fields.php';
    foreach($schemas as $scope=>$fields){
        $target=in_array($scope,['pdp','footer'],true)?'option':$pages[$scope==='home'?'home':str_replace('_','-',$scope)];
        foreach($fields as $field){$name=$field['name'];$value=$defaults[$name]??'';
            if(in_array($field['type'],['image','file'],true)){$value=sena_import_media($value);if(is_wp_error($value))return $value;}
            sena_import_field($name,$value,$target);
        }
    }
    require $theme.'/inc/seed-catalog.php';$watchIds=[];
    foreach($senaProducts as $slug=>$product){
        $existing=get_page_by_path($slug,OBJECT,'sena_watch');
        $id=$existing?$existing->ID:wp_insert_post(['post_type'=>'sena_watch','post_status'=>'publish','post_name'=>$slug,'post_title'=>$product['name'].' — '.$product['color'],'menu_order'=>count($watchIds)],true);
        if(is_wp_error($id))return $id;$watchIds[$slug]=(int)$id;
        $data=['display_name'=>$product['name'],'edition'=>$product['edition'],'colour'=>$product['color'],'reference'=>$product['reference'],'movement'=>$product['movement'],'dimensions'=>$product['size'],'width'=>$product['width'],'strap_width'=>$product['strap'],'functions'=>$product['function'],'description'=>$product['description'],'swatch'=>['burgundy'=>'#6d1728','blue'=>'#223f68','green'=>'#355644'][$product['colorId']],'coming_soon'=>!empty($product['comingSoon']),'purchase_url'=>'https://joinignite.com/','allow_crops'=>$product['family']==='date-gents','render_width'=>$product['colorId']==='green'?525:285,'render_height'=>$product['colorId']==='green'?880:470];
        foreach($data as $key=>$value)sena_import_field($key,$value,$id);
        $detail='assets/products/pdp/'.$slug.'.webp';if(!is_file($theme.'/'.$detail))$detail=$product['image'];
        $color=$product['colorId']==='burgundy'?'red':$product['colorId'];
        $scene='assets/products/pdp/scene-'.($product['family']==='chronograph'?'chronograph-green':$product['colorId']).'.webp';
        $images=['catalogue_image'=>$product['image'],'detail_image'=>$detail,'card_image'=>'assets/optimized/product-'.($product['family']==='chronograph'?'forest':$color).'.webp','rotation_image'=>'assets/optimized/watch-'.$color.'.webp','scene_image'=>$scene];
        foreach($images as $key=>$relative){$attachment=sena_import_media($relative);if(is_wp_error($attachment))return $attachment;sena_import_field($key,$attachment,$id);if($key==='catalogue_image'&&!has_post_thumbnail($id))set_post_thumbnail($id,$attachment);}
        foreach(['sena_model'=>$product['family'],'sena_collection'=>'warisan'] as $taxonomy=>$term){
            if(!term_exists($term,$taxonomy))wp_insert_term($taxonomy==='sena_collection'?'Warisan':$product['name'],$taxonomy,['slug'=>$term]);
            if(!wp_get_object_terms($id,$taxonomy))wp_set_object_terms($id,$term,$taxonomy);
        }
        $specs=[
            'Brand'=>['Brand name'=>'SENA','Collection'=>'Warisan','Assembly'=>'Malaysia','Warranty'=>'2-year international'],
            'Movement'=>['Movement type'=>$product['movement'],'Functions'=>$product['function'],'Dial colour'=>$product['color'],'Dial & hands'=>'Brass base dial and cut hands with Swiss New-Lite C1 luminous'],
            'Case'=>['Case dimensions'=>$product['size'],'Case & crown'=>'316L stainless steel','Crystal'=>'Sapphire with inner anti-reflective coating','Water resistance'=>'5 ATM / 50 metres','Bezel'=>'Uni-directional stainless steel with aluminium ring'],
            'Strap'=>['Material'=>'Matching leather and canvas','Colour'=>$product['color'],'Width'=>$product['strap'],'Attachment'=>'Quick-release spring bars','Buckle'=>'316L stainless steel'],
            'Calibre'=>['Calibre'=>$product['movement'],'Model reference'=>$product['reference'],'Case back'=>'316L stainless steel with super-hardened mineral glass and logo']
        ];
        $groups=[];foreach($specs as $heading=>$values){$rows=[];foreach($values as $label=>$value)$rows[]=['field_sena_spec_label'=>$label,'field_sena_spec_value'=>$value];$groups[]=['field_sena_spec_heading'=>$heading,'field_sena_spec_rows'=>$rows];}
        sena_import_field('specification_groups',$groups,$id);
    }
    sena_import_field('featured_watches',array_values(array_intersect_key($watchIds,array_flip(['date-gents-burgundy','date-gents-green','date-gents-blue','chronograph-green']))),$pages['home']);
    sena_import_field('rotation_watches',[$watchIds['date-gents-green'],$watchIds['date-gents-burgundy'],$watchIds['date-gents-blue']],$pages['home']);
    $settings=['store_url'=>'https://joinignite.com/','site_logo'=>sena_import_media('assets/optimized/logo.webp'),'office_address'=>"Unit CT02-06-05, Pavilion Damansara Heights,\n3 Jalan Damanlela, Pusat Bandar Damansara,\n50490 Kuala Lumpur, Malaysia.",'footer_explore_heading'=>'Explore','footer_support_heading'=>'Support','url_about'=>get_permalink($pages['heritage']),'url_contact'=>get_permalink($pages['contact']),'url_services'=>get_permalink($pages['owners-guide']).'#service','url_warranty'=>get_permalink($pages['owners-guide']).'#warranty'];
    foreach($settings as $key=>$value){if(is_wp_error($value))return $value;sena_import_field($key,$value,'option');}
    $panels=[
        'about'=>['About SENA','A true legacy isn’t meant to be locked away—it is built to be worn, lived in, and passed down through generations.'],
        'blog'=>['The SENA Journal','New stories, product launches, and style insights are coming soon.'],
        'contact'=>['Contact SENA','Discover our watches and contact our Malaysia office for support.'],
        'services'=>['SENA Services','Explore the Owner’s Guide for service and support.'],
        'account'=>['SENA Watches','Explore the collection. Purchases are handled by our retail partners.'],
        'privacy'=>['Privacy Policy','Our privacy policy will be published here soon.'],
        'shipping'=>['Shipping Policy','Shipping options and delivery information are provided by the retail partner when you purchase.'],
        'terms'=>['Terms & Conditions','Purchase terms are provided by the retail partner. SENA’s website terms will be published here soon.'],
        'warranty'=>['Warranty Policy','Explore the Owner’s Guide for warranty details.']
    ];
    foreach($panels as $key=>$panel){sena_import_field('panel_'.$key.'_title',$panel[0],'option');sena_import_field('panel_'.$key.'_body',$panel[1],'option');}
    $slides=[];foreach([
        ['watch-trio','Three SENA watches with colorful straps','We built SENA for the new generation—from young hustlers to seasoned collectors—to prove that world-class horology belongs right here.'],
        ['lifestyle','A SENA watch worn every day','A true legacy isn’t meant to be locked away—it is built to be worn, lived in, and passed down through generations.'],
        ['packaging','SENA presentation box','In an age of endless screens, SENA brings back the pure, intentional ritual of wearing a real watch.']
    ] as $slide){$image=sena_import_media('assets/optimized/'.$slide[0].'.webp');if(is_wp_error($image))return $image;$slides[]=['field_sena_legacy_image'=>$image,'field_sena_legacy_alt'=>$slide[1],'field_sena_legacy_quote'=>$slide[2]];}
    sena_import_field('legacy_slides',$slides,'option');
    $original=$theme.'/inc/seed-faqs.json';
    if(is_file($original)){
        $matches=json_decode(file_get_contents($original),true) ?: [];$faqs=[];
        foreach($matches as $match){$answer=preg_replace_callback('/href="([^"]+)"/',static fn($m)=>'href="'.esc_url(sena_url($m[1])).'"',$match['answer']);$faqs[]=['field_sena_faq_question'=>wp_strip_all_tags($match['question']),'field_sena_faq_answer'=>trim($answer)];}
        sena_import_field('faqs',$faqs,$pages['contact']);
    }
    $descriptions=json_decode(file_get_contents($theme.'/inc/seed-descriptions.json'),true) ?: [];
    foreach($descriptions as $slug=>$description)sena_import_field('seo_description',$description,$pages[$slug]);
    if(!get_option('sena_initial_setup_complete')){
        update_option('show_on_front','page');update_option('page_on_front',$pages['home']);update_option('permalink_structure','/%postname%/');
        sena_import_menus($pages);update_option('sena_initial_setup_complete',1);flush_rewrite_rules();
    }
    return 'SENA content imported. Existing content values were preserved.';
}
function sena_import_menus(array $pages): void {
    $locations=get_theme_mod('nav_menu_locations',[]);
    foreach(['primary'=>'SENA Main Navigation','footer_explore'=>'SENA Footer Explore','footer_support'=>'SENA Footer Support'] as $location=>$name){
        $existing=wp_get_nav_menu_object($name);$menu=$existing?$existing->term_id:wp_create_nav_menu($name);if(is_wp_error($menu))continue;
        if(!wp_get_nav_menu_items($menu)){
            $add=static function($title,$slug,$parent=0,$hash='')use($menu,$pages){return wp_update_nav_menu_item($menu,0,['menu-item-title'=>$title,'menu-item-object'=>'page','menu-item-object-id'=>$pages[$slug],'menu-item-type'=>$hash?'custom':'post_type','menu-item-url'=>get_permalink($pages[$slug]).$hash,'menu-item-status'=>'publish','menu-item-parent-id'=>$parent]);};
            if($location==='primary'){$add('Home','home');$parent=wp_update_nav_menu_item($menu,0,['menu-item-title'=>'Collections','menu-item-url'=>'#','menu-item-type'=>'custom','menu-item-status'=>'publish']);$add('Warisan','warisan',$parent);$add('Our Heritage','heritage');$add('Specifications','specifications');$add('Contact Us','contact');}
            elseif($location==='footer_explore'){$add('Home','home');$add('Warisan Collection','warisan');$add('Our Heritage','heritage');$add('Specifications','specifications');}
            else{$add('Owner’s Guide','owners-guide');$add('Service & Repairs','owners-guide',0,'#service');$add('Contact Us','contact');$add('FAQs','contact',0,'#faq');}
        }
        if(empty($locations[$location]))$locations[$location]=$menu;
    }
    set_theme_mod('nav_menu_locations',$locations);
}
