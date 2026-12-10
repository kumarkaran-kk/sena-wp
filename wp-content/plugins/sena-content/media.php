<?php
defined('ABSPATH') || exit;

/** Restrict new image uploads, including REST uploads and sideloads. */
function sena_limit_image_upload(array $file): array {
    if(!empty($file['error']))return $file;
    $temporary=$file['tmp_name']??'';
    $detected=$temporary && is_file($temporary)?wp_get_image_mime($temporary):false;
    $extension=wp_check_filetype($file['name']??'',wp_get_mime_types());
    $isImage=$detected || str_starts_with((string)($file['type']??''),'image/') || str_starts_with((string)($extension['type']??''),'image/');
    if(!$isImage)return $file;
    $size=$temporary && is_file($temporary)?filesize($temporary):(int)($file['size']??0);
    if($size>3*MB_IN_BYTES)$file['error']='This image exceeds the 3 MB limit. Please compress it and try again.';
    return $file;
}
add_filter('wp_handle_upload_prefilter','sena_limit_image_upload');
add_filter('wp_handle_sideload_prefilter','sena_limit_image_upload');

function sena_image_guidance(string $name): string {
    $specific=[
        'home_031'=>'Recommended: 1900 × 1090 px, wide landscape. Keep the watch and important details clear of the heading area.',
        'home_032'=>'Recommended: 1920 × 1080 px, landscape 16:9, matching the craftsmanship video.',
        'home_034'=>'Recommended: 1706 × 922 px, wide landscape. Keep the subject centred.',
        'home_035'=>'Recommended: 900 × 1200 px or larger. This image is cropped in the layout, so keep the main subject near the centre.',
        'home_037'=>'Recommended: around 1000 × 1500 px, tall portrait. Use a transparent full-watch render with the entire watch visible.',
        'warisan_010'=>'Recommended: a square image, around 1200 × 1200 px, showing the collection clearly.',
        'heritage_021'=>'Recommended: around 1200 px wide or larger. Keep the subject centred; the layout may crop the image.',
        'heritage_022'=>'Recommended: around 1200 px wide or larger, with the watch and packaging centred.',
        'site_logo'=>'Recommended: a transparent PNG or WebP on a square canvas, at least 300 × 300 px. Keep the original logo proportions.',
        'catalogue_image'=>'Recommended: around 1000 × 1500 px, tall portrait. Show the complete watch, centred, with a transparent background.',
        'detail_image'=>'Recommended: at least 1000 × 1500 px, tall portrait. Use a sharp full-watch image; it is also reused in the Precision feature.',
        'card_image'=>'Recommended: around 640 × 960 px or larger, portrait 2:3. Keep the watch centred with space for the product label.',
        'rotation_image'=>'Recommended: around 1000 × 1500 px, portrait 2:3, with a transparent background. Use consistent framing for every colour.',
        'scene_image'=>'Recommended: around 1000 × 1500 px, portrait 2:3. Use a lifestyle photograph of this exact watch and colour.',
        'gallery'=>'Recommended: sharp photographs at least 1000 px on the long side. Use consistent proportions and show this exact watch and colour.',
        'image'=>'Recommended: at least 1000 px on the long side. Keep the subject centred because the slideshow may crop the image.',
    ];
    if(in_array($name,['pdp_013','pdp_014','pdp_015','pdp_016'],true))return 'Recommended: around 1000 × 1500 px, portrait 2:3. Keep the watch or main subject centred.';
    return $specific[$name]??'Use a clear image with proportions matching the current image. Keep the main subject centred and check the page preview.';
}
add_filter('acf/load_field',function($field){
    if(!str_starts_with($field['key']??'','field_sena_') || !in_array($field['type']??'',['image','gallery'],true))return $field;
    $marker='Maximum image size: 3 MB.';
    if(!str_contains($field['instructions']??'',$marker)){
        $field['instructions']=trim(($field['instructions']??'').' '.$marker.' '.sena_image_guidance($field['name']??'').' WebP or JPEG is preferred for photographs; use PNG or WebP when transparency is needed. Aim for under 500 KB where practical. Dimensions are recommendations, not upload restrictions.');
    }
    return $field;
});
add_action('post-upload-ui',function(){
    echo '<p class="description">'.esc_html('Images: maximum 3 MB each. Aim for under 500 KB where practical. Video and other file uploads use the server’s normal limit.').'</p>';
});
add_filter('admin_post_thumbnail_html',function($html,$postId){
    if(get_post_type($postId)==='sena_watch')$html.='<p class="description">'.esc_html('Maximum image size: 3 MB. Use a centred full-watch image, around 1000 × 1500 px. Manage the main watch photographs in the Photography tab.').'</p>';
    return $html;
},10,2);
