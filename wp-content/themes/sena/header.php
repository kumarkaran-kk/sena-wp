<?php defined('ABSPATH') || exit; require_once __DIR__.'/inc/catalog.php'; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#280510">
<?php if(!has_site_icon()): ?><link rel="icon" href="<?= esc_url(get_theme_file_uri('favicon.ico')) ?>"><?php endif; ?>
<?php if(is_front_page()): ?><link rel="preload" href="<?= esc_url(sena_media('home_031')) ?>" as="image" fetchpriority="high"><?php endif; ?>
<?php
$public=[];foreach(sena_catalog() as $key=>$watch){$public[$key]=$watch['comingSoon']?array_intersect_key($watch,array_flip(['id','name','image','comingSoon'])):$watch;}
$panels=[];foreach(['about','blog','contact','services','account','privacy','shipping','terms','warranty'] as $type){$panels[$type]=[sena_option('panel_'.$type.'_title',ucfirst($type)),sena_option('panel_'.$type.'_body')];}
$slides=[];if(function_exists('get_field'))foreach(get_field('legacy_slides','option') ?: [] as $slide){$slides[]=[wp_get_attachment_url((int)$slide['image']),$slide['alt'],$slide['quote']];}
$config=['storeUrl'=>sena_option('store_url','https://joinignite.com/'),'collectionUrl'=>sena_url('warisan.php'),'urls'=>[], 'social'=>[], 'panels'=>$panels,'legacySlides'=>$slides,'rotationProducts'=>array_column(sena_rotation_products(),'id')];
foreach(['about','blog','contact','services','account','privacy','shipping','terms','warranty'] as $key)$config['urls'][$key]=sena_url(sena_option('url_'.$key));
foreach(['twitter','facebook','instagram'] as $key)$config['social'][$key]=sena_option('social_'.$key);
?>
<script id="sena-catalog" type="application/json"><?= wp_json_encode($public,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?></script>
<script id="sena-config" type="application/json"><?= wp_json_encode($config,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?></script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="site-shell" id="home">
<header class="site-header">
<a class="brand" href="<?= esc_url(home_url('/')) ?>" aria-label="SENA Watches home"><img src="<?= esc_url(sena_image_option('site_logo','assets/optimized/logo.webp')) ?>" alt="<?= esc_attr(get_bloginfo('name')) ?>" width="145" height="78"></a>
<nav class="header-left" aria-label="Main navigation"><?php sena_nav('primary'); ?></nav>
<div class="header-right">
<button class="icon-button search-button" data-open="search" aria-label="Search watches"><img src="<?= esc_url(get_theme_file_uri('assets/images/vector4.svg')) ?>" alt="" width="21" height="21"></button>
<button class="account-button" data-open="account" aria-label="Your account"><img src="<?= esc_url(get_theme_file_uri('assets/images/property1-default2.svg')) ?>" alt="" width="40" height="40"></button>
<button class="mobile-menu-button" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-navigation"><span></span><span></span></button>
</div>
<nav id="mobile-navigation" class="mobile-navigation" aria-label="Mobile navigation" hidden><?php sena_nav('primary',true); ?></nav>
</header>
