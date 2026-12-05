<?php
defined('ABSPATH') || exit;
if(!function_exists('sena_field')){
function sena_field(string $name,string $label,string $type='text',array $extra=[]): array {
    return array_merge(['key'=>'field_sena_'.$name,'name'=>$name,'label'=>$label,'type'=>$type],$extra);
}
function sena_group(string $key,string $title,array $fields,array $location): void {
    // Database-managed groups belong to the ACF editor; do not override team edits.
    $saved=get_posts(['post_type'=>'acf-field-group','name'=>'group_sena_'.$key,'post_status'=>['publish','acf-disabled','draft'],'numberposts'=>1,'fields'=>'ids']);
    if($saved)return;
    acf_add_local_field_group(['key'=>'group_sena_'.$key,'title'=>$title,'fields'=>$fields,'location'=>[$location],'style'=>'default','position'=>'normal','active'=>true,'hide_on_screen'=>in_array($key,['home','warisan','heritage','specifications','owners_guide','contact'],true)?['the_content','excerpt','discussion','comments']:[]]);
}
}
if(!function_exists('sena_content_group_fields')){
function sena_content_group_fields(string $scope,array $schema): array {
    $fields=[];$section='';
    foreach($schema as $item){
        if($section!==$item['section']){$section=$item['section'];$fields[]=sena_field($scope.'_section_'.sanitize_title($section),$section,'tab',['placement'=>'left']);}
        $extra=$item['type']==='textarea'?['rows'=>3,'new_lines'=>'','instructions'=>'Edit the text directly. Press Enter for a line break. The theme preserves the section layout.']:[];
        if(in_array($item['type'],['image','file'],true))$extra=['return_format'=>'id','library'=>'all','preview_size'=>'medium','mime_types'=>$item['type']==='image'?'jpg,jpeg,png,webp,avif':'mp4,webm'];
        if(!empty($item['instructions']))$extra['instructions']=trim(($extra['instructions']??'').' '.$item['instructions']);
        $fields[]=sena_field($item['name'],$item['label'],$item['type'],$extra);
    }
    return $fields;
}
}
$theme=get_theme_root().'/sena';
$schemas=json_decode(file_get_contents($theme.'/inc/content-fields.json'),true) ?: [];
foreach($schemas as $scope=>$schema){
    $fields=sena_content_group_fields($scope,$schema);
    if(in_array($scope,['pdp','footer'],true))$location=[['param'=>'options_page','operator'=>'==','value'=>$scope==='pdp'?'sena-product-content':'sena-settings']];
    else{$page=get_page_by_path($scope==='home'?'home':str_replace('_','-',$scope));$location=[['param'=>'page','operator'=>'==','value'=>$page?(string)$page->ID:'-1']];}
    sena_group($scope,ucwords(str_replace('_',' ',$scope)).' Content',$fields,$location);
}
$watch=[sena_field('watch_details','Watch details','tab')];
foreach(['sena_model'=>'Watch model','sena_collection'=>'Collection'] as $taxonomy=>$label)$watch[]=sena_field($taxonomy.'_selection',$label,'taxonomy',['taxonomy'=>$taxonomy,'field_type'=>'select','allow_null'=>0,'add_term'=>1,'save_terms'=>1,'load_terms'=>1,'return_format'=>'id','required'=>1]);
foreach(['display_name'=>'Display name','edition'=>'Edition','colour'=>'Colour','reference'=>'Model reference','movement'=>'Movement','dimensions'=>'Case dimensions','width'=>'Case width','strap_width'=>'Strap width','functions'=>'Functions'] as $name=>$label)$watch[]=sena_field($name,$label,'text',['required'=>in_array($name,['display_name','colour'],true)]);
$watch[]=sena_field('description','Description','textarea',['rows'=>4]);
$watch[]=sena_field('swatch','Colour swatch','color_picker');
$watch[]=sena_field('coming_soon','Coming Soon','true_false',['ui'=>1,'instructions'=>'Show a preview card and hide the product detail page.']);
$watch[]=sena_field('purchase_url','Buy Now URL','url',['instructions'=>'The single Buy Now button opens this URL. Leave blank to hide the button.']);
$watch[]=sena_field('watch_photos','Photography','tab');
foreach(['catalogue_image'=>'Catalogue image','detail_image'=>'Product detail image','card_image'=>'Homepage card image','rotation_image'=>'Homepage rotating watch image','scene_image'=>'Lifestyle / scene image'] as $name=>$label)$watch[]=sena_field($name,$label,'image',['return_format'=>'id','preview_size'=>'medium','instructions'=>'Use photography of this exact model and colour. Transparent watch renders work best for catalogue and rotating images.']);
$watch[]=sena_field('gallery','Additional gallery photographs','gallery',['return_format'=>'id','preview_size'=>'medium']);
$watch[]=sena_field('allow_crops','Enable dial and strap detail crops','true_false',['ui'=>1,'instructions'=>'Enable only for a sufficiently sharp full-watch render.']);
$watch[]=sena_field('render_width','Render width','number',['default_value'=>525,'min'=>1]);
$watch[]=sena_field('render_height','Render height','number',['default_value'=>880,'min'=>1]);
$watch[]=sena_field('watch_specs','Specifications','tab');
$watch[]=sena_field('specification_groups','Specification groups','repeater',['layout'=>'block','button_label'=>'Add specification group','sub_fields'=>[
    sena_field('spec_heading','Heading','text',['name'=>'heading','required'=>1]),
    sena_field('spec_rows','Specifications','repeater',['name'=>'rows','layout'=>'table','button_label'=>'Add specification','sub_fields'=>[
        sena_field('spec_label','Label','text',['name'=>'label','required'=>1]),sena_field('spec_value','Value','text',['name'=>'value'])
    ]])
]]);
sena_group('watch','Watch Information',$watch,[['param'=>'post_type','operator'=>'==','value'=>'sena_watch']]);
$settings=[sena_field('brand_tab','Brand & contact','tab'),sena_field('site_logo','Site logo','image',['return_format'=>'id']),sena_field('store_url','Retail partner URL','url'),sena_field('office_address','Office address','textarea',['rows'=>4]),sena_field('footer_explore_heading','Footer Explore heading'),sena_field('footer_support_heading','Footer Support heading')];
$settings[]=sena_field('links_tab','Links & social','tab');
foreach(['about','blog','contact','services','account','privacy','shipping','terms','warranty'] as $key)$settings[]=sena_field('url_'.$key,ucfirst($key).' destination','text',['instructions'=>'A full URL or a site-relative path. Leave blank to use its popup.']);
foreach(['twitter'=>'X / Twitter','facebook'=>'Facebook','instagram'=>'Instagram'] as $key=>$label)$settings[]=sena_field('social_'.$key,$label.' URL','url');
$settings[]=sena_field('panels_tab','Popup content','tab');
foreach(['about','blog','contact','services','account','privacy','shipping','terms','warranty'] as $key){$settings[]=sena_field('panel_'.$key.'_title',ucfirst($key).' popup title');$settings[]=sena_field('panel_'.$key.'_body',ucfirst($key).' popup body','textarea',['rows'=>3]);}
$settings[]=sena_field('legacy_tab','Legacy slideshow','tab');
$settings[]=sena_field('legacy_slides','Legacy slides','repeater',['layout'=>'block','button_label'=>'Add slide','sub_fields'=>[sena_field('legacy_image','Image','image',['name'=>'image','return_format'=>'id']),sena_field('legacy_alt','Image description','text',['name'=>'alt']),sena_field('legacy_quote','Quote','textarea',['name'=>'quote'])]]);
sena_group('settings','Brand, Links & Shared Content',$settings,[['param'=>'options_page','operator'=>'==','value'=>'sena-settings']]);
$home=get_page_by_path('home');
if($home)sena_group('featured','Featured Watches',[
 sena_field('featured_watches','Homepage featured watches','relationship',['post_type'=>['sena_watch'],'return_format'=>'id','filters'=>['search'],'instructions'=>'Select watches and drag them into the display order.']),
 sena_field('rotation_watches','Homepage rotating watches','relationship',['post_type'=>['sena_watch'],'return_format'=>'id','filters'=>['search'],'instructions'=>'Select available watches with matching transparent renders. Coming Soon watches are excluded.'])
],[['param'=>'page','operator'=>'==','value'=>(string)$home->ID]]);
$contact=get_page_by_path('contact');
if($contact)sena_group('faq','Frequently Asked Questions',[
 sena_field('faqs','FAQs','repeater',['layout'=>'block','button_label'=>'Add FAQ','sub_fields'=>[sena_field('faq_question','Question','text',['name'=>'question','required'=>1]),sena_field('faq_answer','Answer','wysiwyg',['name'=>'answer','tabs'=>'visual','media_upload'=>0,'toolbar'=>'basic'])]])
],[['param'=>'page','operator'=>'==','value'=>(string)$contact->ID]]);
// Shared contact address prevents page copies drifting apart.
sena_group('seo','Search Description',[sena_field('seo_description','Search description','textarea',['rows'=>2])],[['param'=>'post_type','operator'=>'==','value'=>'page']]);
