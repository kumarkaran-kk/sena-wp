<?php
defined('ABSPATH') || exit;
require get_template_directory().'/inc/catalog.php';
$activePage='heritage';
$isHomePage=false;
get_header();
?>
<main id="main" class="inner-page">
    <section class="inner-hero heritage-hero"><div><p class="eyebrow"><?= sena_content('heritage_001') ?></p><h1><?= sena_content('heritage_002') ?></h1><p><?= sena_content('heritage_003') ?></p></div><img src="<?= esc_url(sena_media('heritage_021')) ?>" alt="<?= esc_attr(sena_media_alt('heritage_021','A SENA watch worn in everyday life')) ?>" width="800" height="800"></section>
    <section class="inner-section story-grid"><div><p class="eyebrow"><?= sena_content('heritage_004') ?></p><h2><?= sena_content('heritage_005') ?></h2></div><div class="prose"><p><?= sena_content('heritage_006') ?></p><p><?= sena_content('heritage_007') ?></p><p><?= sena_content('heritage_008') ?></p></div></section>
    <section class="heritage-quote"><blockquote><?= sena_content('heritage_009') ?></blockquote></section>
    <section class="inner-section story-grid"><img class="story-image" src="<?= esc_url(sena_media('heritage_022')) ?>" alt="<?= esc_attr(sena_media_alt('heritage_022','SENA watch and presentation box')) ?>" width="800" height="700" loading="lazy"><div class="prose"><p class="eyebrow"><?= sena_content('heritage_010') ?></p><h2><?= sena_content('heritage_011') ?></h2><p><?= sena_content('heritage_012') ?></p><p><?= sena_content('heritage_013') ?></p><p><?= sena_content('heritage_014') ?></p><a class="text-link" href="<?= esc_url(sena_link('heritage_023')) ?>"><?= sena_label('heritage_label_1') ?></a></div></section>
    <section class="chief-story" aria-labelledby="heritage-chief-title"><div class="chief-video"><iframe src="<?= esc_url(sena_value('heritage_video_url')) ?>" title="Introducing SENA 1941" width="960" height="540" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div><div class="chief-copy"><p class="eyebrow"><?= sena_content('heritage_015') ?></p><h2 id="heritage-chief-title"><?= sena_content('heritage_016') ?></h2><p><?= sena_content('heritage_017') ?></p><a class="text-link" href="<?= esc_url(sena_link('heritage_024')) ?>" target="_blank" rel="noopener noreferrer"><?= sena_label('heritage_label_2') ?></a></div></section>
        <section class="inner-banner" aria-labelledby="banner-title">
<svg class="banner-dial" viewBox="0 0 400 400" fill="none" aria-hidden="true" focusable="false"><circle cx="200" cy="200" r="192"/><circle cx="200" cy="200" r="171"/><circle class="banner-dial-ticks" cx="200" cy="200" r="182"/><path d="M200 91V200L276 244"/><circle cx="200" cy="200" r="7"/></svg>
<div class="banner-heading"><p class="eyebrow"><?= sena_content('heritage_018') ?></p><h2 id="banner-title"><?= sena_content('heritage_019') ?></h2></div>
<div class="banner-action"><p><?= sena_content('heritage_020') ?></p><a class="banner-button" href="<?= esc_url(sena_link('heritage_025')) ?>"><span><?= sena_label('heritage_label_3') ?></span><span class="banner-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 19 19 5M5 5h14v14"/></svg></span></a></div>
<div class="banner-signature" aria-hidden="true"><span>SENA <i>1941</i></span><span><?= sena_label('heritage_label_4') ?></span></div>
</section>
</main>

<?php get_footer(); ?>
