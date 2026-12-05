<?php
defined('ABSPATH') || exit;
function sena_product(int $id): ?array {
    if(get_post_type($id)!=='sena_watch' || get_post_status($id)!=='publish')return null;
    $get=static fn($key,$default='')=>metadata_exists('post',$id,$key)?get_post_meta($id,$key,true):$default;
    $image=static function($key,$fallback='') use($get){$v=$get($key);return $v?(wp_get_attachment_url((int)$v) ?: $fallback):$fallback;};
    $families=wp_get_post_terms($id,'sena_model');$collections=wp_get_post_terms($id,'sena_collection');
    $main=$image('catalogue_image',get_the_post_thumbnail_url($id,'full') ?: '');
    $detail=$image('detail_image',$main);$scene=$image('scene_image');
    $views=[['image'=>$detail,'label'=>'Full watch','crop'=>'full']];
    if($get('allow_crops')){ $views[]=['image'=>$detail,'label'=>'Dial detail','crop'=>'dial'];$views[]=['image'=>$detail,'label'=>'Strap detail','crop'=>'strap']; }
    if($scene)$views[]=['image'=>$scene,'label'=>'In focus','crop'=>'scene'];
    if(function_exists('get_field'))foreach(get_field('gallery',$id) ?: [] as $attachment){$url=wp_get_attachment_url((int)(is_array($attachment)?$attachment['ID']:$attachment));if($url)$views[]=['image'=>$url,'label'=>'Gallery photograph','crop'=>'scene'];}
    $groups=[];
    if(function_exists('get_field'))foreach(get_field('specification_groups',$id) ?: [] as $group){$rows=[];foreach($group['rows'] ?: [] as $row)$rows[$row['label']]=$row['value'];$groups[$group['heading']]=$rows;}
    return ['postId'=>$id,'id'=>get_post_field('post_name',$id),'family'=>!is_wp_error($families)&&$families?$families[0]->slug:'',
        'collection'=>!is_wp_error($collections)&&$collections?$collections[0]->name:'Warisan','name'=>$get('display_name',get_the_title($id)),
        'edition'=>$get('edition'),'color'=>$get('colour'),'colorId'=>sanitize_title($get('colour')),'swatch'=>$get('swatch','#333333'),
        'movement'=>$get('movement'),'size'=>$get('dimensions'),'width'=>$get('width'),'strap'=>$get('strap_width'),'function'=>$get('functions'),
        'reference'=>$get('reference'),'description'=>$get('description'),'comingSoon'=>(bool)$get('coming_soon'),
        'image'=>$main,'detailImage'=>$detail,'cardImage'=>$image('card_image',$main),'rotationImage'=>$image('rotation_image',$detail),
        'scene'=>$scene,'views'=>$views,'specGroups'=>$groups,'allowCrops'=>(bool)$get('allow_crops'),
        'renderWidth'=>max(1,(int)$get('render_width',525)),'renderHeight'=>max(1,(int)$get('render_height',880)),
        'url'=>get_permalink($id),'purchaseUrl'=>esc_url_raw($get('purchase_url'))];
}
function sena_catalog(): array {
    static $catalog;if(isset($catalog))return $catalog;
    $catalog=[];foreach(get_posts(['post_type'=>'sena_watch','numberposts'=>-1,'orderby'=>'menu_order title','order'=>'ASC']) as $post){$p=sena_product($post->ID);if($p)$catalog[$p['id']]=$p;}return $catalog;
}
$senaProducts=sena_catalog();
