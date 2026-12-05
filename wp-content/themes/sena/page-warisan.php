<?php
defined('ABSPATH') || exit;
require get_template_directory().'/inc/catalog.php';
$activePage='collections';
$isHomePage=false;
get_header();
?>
<main id="main" class="inner-page">
    <section class="inner-hero collection-hero">
        <div>
            <p class="eyebrow"><?= sena_content('warisan_001') ?></p>
            <h1><?= sena_content('warisan_002') ?></h1>
            <p><?= sena_content('warisan_003') ?></p><a class="solid-button" href="<?= esc_url(sena_link('warisan_011')) ?>"><?= sena_label('warisan_label_1') ?></a>
        </div><img src="<?= esc_url(sena_media('warisan_010')) ?>" alt="<?= esc_attr(sena_media_alt('warisan_010','SENA watches in burgundy, green and blue')) ?>" width="800" height="800">
    </section>
    <div class="quality-strip"><span><?= sena_label('warisan_label_2') ?></span><span><?= sena_label('warisan_label_3') ?></span><span><?= sena_label('warisan_label_4') ?></span><span><?= sena_label('warisan_label_5') ?></span></div>
    <section class="inner-section" id="timepieces">
        <div class="section-heading">
            <div>
                <p class="eyebrow"><?= sena_content('warisan_004') ?></p>
                <h2><?= sena_content('warisan_005') ?></h2>
            </div>
            <p><?= sena_content('warisan_006') ?></p>
        </div>
        <div class="catalog-filters" role="group" aria-label="Filter watches"><button class="filter-button" data-filter="all" aria-pressed="true"><?= sena_label('warisan_013') ?></button><?php foreach(get_terms(['taxonomy'=>'sena_model','hide_empty'=>true]) as $model): ?><button class="filter-button" data-filter="<?= esc_attr($model->slug) ?>" aria-pressed="false"><?= esc_html($model->name) ?></button><?php endforeach; ?></div>
        <p class="catalog-count" role="status"><?= count($senaProducts) ?> timepieces</p>
        <div class="catalog-grid"><?php foreach ($senaProducts as $product) senaProductCard($product); ?></div>
    </section>
    <section class="inner-banner" aria-labelledby="banner-title">
        <svg class="banner-dial" viewBox="0 0 400 400" fill="none" aria-hidden="true" focusable="false">
            <circle cx="200" cy="200" r="192" />
            <circle cx="200" cy="200" r="171" />
            <circle class="banner-dial-ticks" cx="200" cy="200" r="182" />
            <path d="M200 91V200L276 244" />
            <circle cx="200" cy="200" r="7" />
        </svg>
        <div class="banner-heading">
            <p class="eyebrow"><?= sena_content('warisan_007') ?></p>
            <h2 id="banner-title"><?= sena_content('warisan_008') ?></h2>
        </div>
        <div class="banner-action">
            <p><?= sena_content('warisan_009') ?></p><a class="banner-button" href="<?= esc_url(sena_link('warisan_012')) ?>"><span><?= sena_label('warisan_label_6') ?></span><span class="banner-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none">
                        <path d="M5 19 19 5M5 5h14v14" />
                    </svg></span></a>
        </div>
        <div class="banner-signature" aria-hidden="true"><span>SENA <i>1941</i></span><span><?= sena_label('warisan_label_7') ?></span></div>
    </section>
</main>

<?php get_footer(); ?>
