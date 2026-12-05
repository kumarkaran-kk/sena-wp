<?php
defined('ABSPATH') || exit;
function senaEscape($value): string { return esc_html((string)$value); }
function sena_defaults(): array {
    static $defaults;
    return $defaults ??= (json_decode(file_get_contents(__DIR__.'/content-defaults.json'),true) ?: []);
}
function sena_value(string $name) {
    $global = str_starts_with($name,'pdp_') || str_starts_with($name,'footer_');
    $id=get_queried_object_id();
    if($global){$value=get_option('options_'.$name,null);if($value!==null)return $value;}
    elseif(metadata_exists('post',$id,$name))return get_post_meta($id,$name,true);
    return sena_defaults()[$name] ?? '';
}
function sena_content(string $name): string {
    $value=(string)sena_value($name);
    if(!str_contains($value,'<')){
        $value=str_replace('{year}',wp_date('Y'),$value);
        $lines=explode("\n",str_replace("\r",'',trim($value)));
        $original=sena_defaults()[$name] ?? '';
        if(preg_match('/^<span>.*<\/span>\s*<span>/s',$original))return implode('',array_map(static fn($line)=>'<span>'.esc_html($line).'</span>',$lines));
        if(str_contains($original,'<em>')&&count($lines)>1){$last=array_pop($lines);return implode('<br>',array_map('esc_html',$lines)).'<em>'.esc_html($last).'</em>';}
        return nl2br(esc_html(html_entity_decode($value,ENT_QUOTES,'UTF-8')));
    }
    return wp_kses($value,['br'=>[], 'span'=>['class'=>true,'id'=>true], 'strong'=>[], 'em'=>[], 'b'=>[], 'i'=>[]]);
}
function sena_label(string $name): string { return esc_html(html_entity_decode((string)sena_value($name),ENT_QUOTES,'UTF-8')); }
function sena_media(string $name): string {
    $value=sena_value($name);
    return is_numeric($value) ? (wp_get_attachment_url((int)$value) ?: '') : sena_url((string)$value);
}
function sena_media_alt(string $name,string $fallback=''): string {
    $id=sena_value($name);return is_numeric($id)?(get_post_meta((int)$id,'_wp_attachment_image_alt',true) ?: $fallback):$fallback;
}
function sena_link(string $name): string { return sena_url((string)sena_value($name)); }
function sena_url(string $url): string {
    if(str_starts_with($url,'assets/') || $url==='favicon.ico')return get_theme_file_uri($url);
    if($url==='index.php')return home_url('/');
    if(preg_match('/^([a-z-]+)\.php(.*)$/',$url,$m)){
        if($m[1]==='product' && preg_match('/product=([a-z0-9-]+)/',$m[2],$id)){
            $post=get_page_by_path($id[1],OBJECT,'sena_watch');return $post?get_permalink($post):home_url('/warisan/');
        }
        $page=get_page_by_path($m[1]);return ($page?get_permalink($page):home_url('/'.$m[1].'/')).$m[2];
    }
    return $url;
}
function sena_option(string $name,$fallback='') { return get_option('options_'.$name,$fallback); }
function sena_image_option(string $name,string $fallback): string {
    $value=sena_option($name);return $value?(wp_get_attachment_url((int)$value) ?: sena_url($fallback)):sena_url($fallback);
}
function sena_faqs(): array { return function_exists('get_field') ? (get_field('faqs',get_queried_object_id()) ?: []) : []; }
function sena_home_card(array $p): void { ?>
<article class="product-card<?= $p['comingSoon']?' is-coming-soon':'' ?>" data-product="<?= esc_attr($p['id']) ?>">
<?php if($p['comingSoon']): ?><span class="coming-soon-badge">Coming Soon</span><?php endif; ?>
<?php $tag=$p['comingSoon']?'div':'a'; ?><<?= $tag ?> class="product-link" <?= $p['comingSoon']?'':'href="'.esc_url($p['url']).'"' ?>><img class="product-photo" src="<?= esc_url($p['cardImage']) ?>" alt="<?= esc_attr($p['name'].' '.$p['color']) ?>" width="423" height="546" loading="lazy"><span class="product-label"><span>SENA</span><?= esc_html($p['collection'].' '.$p['name']) ?></span></<?= $tag ?>></article>
<?php }
function sena_selected_products(string $field): array {
    $ids=function_exists('get_field')?(get_field($field,(int)get_option('page_on_front')) ?: []):[];
    $products=[];foreach($ids as $id){$p=sena_product((int)(is_object($id)?$id->ID:$id));if($p)$products[]=$p;}return $products;
}
function sena_featured_products(): array { return sena_selected_products('featured_watches') ?: array_values(sena_catalog()); }
function sena_rotation_products(): array {
    $selected=sena_selected_products('rotation_watches');
    return array_values(array_filter($selected ?: sena_catalog(),static fn($p)=>!$p['comingSoon']));
}
function sena_nav(string $location,bool $mobile=false): void {
    $locations=get_nav_menu_locations();$items=isset($locations[$location])?wp_get_nav_menu_items($locations[$location]):[];
    if(!$items)return;
    $children=[];foreach($items as $item)$children[(int)$item->menu_item_parent][]=$item;
    foreach($children[0]??[] as $item){
        $sub=$children[$item->ID]??[];$current=(int)$item->object_id===get_queried_object_id();
        if($sub && $location==='primary'){
            if($mobile){echo '<details class="mobile-collection"><summary>'.esc_html($item->title).'<span class="menu-chevron" aria-hidden="true"></span></summary>';}
            else{echo '<div class="collection-menu"><button class="nav-pill collection-toggle" aria-expanded="false" aria-controls="collection-links">'.esc_html($item->title).'<span class="menu-chevron" aria-hidden="true"></span></button><div class="collection-links" id="collection-links" hidden>';}
            foreach($sub as $child)echo '<a class="mobile-sub-link" href="'.esc_url($child->url).'">'.esc_html($child->title).'</a>';
            echo $mobile?'</details>':'</div></div>';
        }else echo '<a '.($location==='primary'&&!$mobile?'class="nav-pill" ':'').'href="'.esc_url($item->url).'"'.($current?' aria-current="page"':'').'>'.esc_html($item->title).'</a>';
    }
}
