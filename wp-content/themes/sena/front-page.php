<?php
defined('ABSPATH') || exit;
require get_template_directory().'/inc/catalog.php';
$activePage='home';
$isHomePage=true;
$legacySlides=function_exists('get_field')?(get_field('legacy_slides','option') ?: []):[];
$firstLegacy=$legacySlides[0] ?? [];
get_header();
?>
<main id="main">
    <section class="hero image-stage" aria-label="SENA — Made for Every Day" data-prototype="hero">
        <img class="stage-photo" src="<?= esc_url(sena_media('home_031')) ?>"
            alt="<?= esc_attr(sena_media_alt('home_031','Burgundy SENA Warisan 3-Hands Date watch on red leather')) ?>" width="1900" height="1089"
            fetchpriority="high">
        <div class="hero-copy prototype-copy">
            <h1><?= sena_content('home_001') ?></h1>
            <p><?= sena_content('home_002') ?></p><a class="white-arrow" href="<?= esc_url(sena_link('home_038')) ?>"
                aria-label="Explore our watches"><img src="<?= esc_url(sena_url('assets/images/group36.svg')) ?>" alt="" width="64"
                    height="64"></a>
        </div>
        <a class="corner-arrow" href="<?= esc_url(sena_link('home_039')) ?>" aria-label="Explore the collection"><img
                src="<?= esc_url(sena_url('assets/images/group35.svg')) ?>" alt="" width="113" height="113"></a>
    </section>
    <section class="about" id="about" aria-labelledby="about-title">
        <h2 id="about-title"><?= sena_content('home_003') ?></h2>
        <p><?= sena_content('home_004') ?></p><button class="text-link"
            data-open="about"><?= sena_label('home_043') ?></button>
    </section>
    <section class="chief-story" id="chief" aria-labelledby="chief-title">
        <div class="chief-video">
            <iframe src="<?= esc_url(sena_value('home_video_url')) ?>"
                title="Introducing SENA 1941" width="960" height="540" loading="lazy"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <div class="chief-copy">
            <p class="eyebrow"><?= sena_content('home_005') ?></p>
            <h2 id="chief-title"><?= sena_content('home_006') ?></h2>
            <p><?= sena_content('home_007') ?></p>
            <a class="text-link" href="<?= esc_url(sena_link('home_040')) ?>"
                target="_blank" rel="noopener noreferrer"><?= sena_label('home_label_1') ?> <span aria-hidden="true">↗</span></a>
        </div>
    </section>
    <section class="products" id="products" aria-label="Featured Warisan watches">
        <h2 class="sr-only">Explore the Warisan collection</h2>
        <div class="product-track" id="product-track" tabindex="0"
            aria-label="Watch collection, scroll for more"><?php foreach (sena_featured_products() as $featured) sena_home_card($featured); ?></div>
        <div class="product-controls">
            <div class="slider-arrows"><button data-products-prev aria-label="Previous watches"><img
                        src="<?= esc_url(sena_url('assets/images/property1-default.svg')) ?>" alt="" width="44" height="44"></button><button
                    data-products-next aria-label="Next watches"><img src="<?= esc_url(sena_url('assets/images/property1-default1.svg')) ?>"
                        alt="" width="77" height="44"></button></div>
            <div class="product-dots" aria-label="Choose collection page"></div>
        </div>
    </section>
    <section class="materials image-stage materials-film" id="materials" aria-label="SENA craftsmanship film">
        <video controls playsinline preload="metadata" poster="<?= esc_url(sena_media('home_032')) ?>"
            width="1920" height="1080" aria-label="SENA craftsmanship film">
            <source src="<?= esc_url(sena_media('home_033')) ?>" type="<?= esc_attr(get_post_mime_type((int)sena_value('home_033')) ?: 'video/mp4') ?>">
            <a href="<?= esc_url(sena_link('home_041')) ?>"><?= sena_label('home_label_2') ?></a>
        </video>
        <button class="film-play" type="button" aria-label="Play SENA craftsmanship film" hidden>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z" /></svg>
        </button>
    </section>
    <section class="editorial" aria-labelledby="editorial-title">
        <h2 id="editorial-title"><?= sena_content('home_008') ?></h2>
        <div class="editorial-content">
            <p class="editorial-story"><?= sena_content('home_009') ?></p>
            <div class="editorial-cta">
                <a class="expanding-link"
                    href="<?= esc_url(sena_link('home_042')) ?>"><span class="circle"><img src="<?= esc_url(sena_url('assets/images/arrow8.svg')) ?>" alt="" width="22"
                            height="22"></span><span class="expanding-label"><?= sena_label('home_label_3') ?></span></a>
            </div>
        </div>
    </section>
    <section class="collection" id="collection" data-active-color="green" aria-label="Warisan 3-Hands Date color collection"
        aria-roledescription="carousel">
        <div class="collection-main"></div>
        <div class="collection-intro">
            <h2><?= sena_content('home_010') ?></h2>
            <p><?= sena_content('home_011') ?></p>
        </div><span class="availability"><?= sena_label('home_label_4') ?></span>
        <div class="watch-window">
            <div class="watch-slides"><?php foreach(sena_rotation_products() as $i=>$watch): ?><img class="watch-slide <?= $i===0?'is-active':'' ?>" data-watch="<?= esc_attr($watch['id']) ?>" src="<?= esc_url($watch['rotationImage']) ?>" alt="<?= esc_attr($watch['name'].' '.$watch['color']) ?>" width="640" height="819" loading="lazy" aria-hidden="<?= $i===0?'false':'true' ?>"><?php endforeach; ?></div></div><div class="watch-indicators"><?php foreach(sena_rotation_products() as $i=>$watch): ?><button data-color="<?= esc_attr($watch['id']) ?>" aria-label="<?= esc_attr('Show '.$watch['color'].' watch') ?>" aria-pressed="<?= $i===0?'true':'false' ?>"><?= esc_html(sprintf('%02d',$i+1)) ?></button><?php endforeach; ?></div>
        <p class="collection-caption"><?= sena_content('home_012') ?></p>
        <div class="collection-bottom"><button class="expanding-link light" id="collection-detail"><span
                    class="circle"><img src="<?= esc_url(sena_url('assets/images/arrow8.svg')) ?>" alt="" width="22"
                        height="22"></span><span class="expanding-label"><?= sena_label('home_label_5') ?></span></button><button
                class="rotation-toggle" aria-label="Pause watch rotation">Pause</button>
            <div class="watch-thumbnails"><?php foreach(sena_rotation_products() as $watch): ?><button data-color="<?= esc_attr($watch['id']) ?>" aria-label="<?= esc_attr('Select '.$watch['color']) ?>" aria-pressed="false"><img src="<?= esc_url($watch['rotationImage']) ?>" alt="" width="100" height="140" loading="lazy"></button><?php endforeach; ?></div>
        </div>
    </section>
    <section class="coming-soon" id="coming-soon" aria-labelledby="coming-title"><img
            src="<?= esc_url(sena_media('home_034')) ?>" alt="<?= esc_attr(sena_media_alt('home_034','Preview of a gold and steel SENA watch')) ?>" width="1706"
            height="922" loading="lazy">
        <div>
            <h2 id="coming-title"><?= sena_content('home_013') ?></h2>
            <p><?= sena_content('home_014') ?></p>
        </div>
    </section>
    <section class="legacy" id="legacy" aria-label="The SENA legacy">
        <blockquote aria-live="polite" aria-atomic="true"><span aria-hidden="true"><?= sena_label('home_label_6') ?></span>
            <p id="legacy-quote"><?= esc_html($firstLegacy['quote'] ?? '') ?></p>
        </blockquote><img class="legacy-lifestyle"
            src="<?= esc_url(sena_media('home_035')) ?>" alt="<?= esc_attr(sena_media_alt('home_035','SENA watch worn every day')) ?>" width="650" height="650"
            loading="lazy">
        <div class="legacy-side"><img id="legacy-photo" src="<?= esc_url(!empty($firstLegacy['image'])?wp_get_attachment_url((int)$firstLegacy['image']):sena_media('home_036')) ?>"
                alt="<?= esc_attr($firstLegacy['alt'] ?? 'Three SENA watches with colorful straps') ?>" width="379" height="379" loading="lazy">
            <h2><?= sena_content('home_015') ?></h2>
            <div class="legacy-controls"><button data-legacy="-1" aria-label="Previous SENA image"><img
                        src="<?= esc_url(sena_url('assets/images/group35.svg')) ?>" alt="" width="48" height="48"></button><button
                    data-legacy="1" aria-label="Next SENA image"><img src="<?= esc_url(sena_url('assets/images/group35.svg')) ?>" alt=""
                        width="48" height="48"></button></div>
        </div>
    </section>
    <section class="features" id="features" aria-labelledby="features-title" tabindex="0">
        <h2 id="features-title" class="sr-only">Designed for a lifetime of moments</h2>
        <svg class="feature-markings" viewBox="0 0 1900 1047" fill="none" aria-hidden="true" focusable="false">
            <path class="feature-frame" pathLength="100" d="M350 27H1774C1829 27 1874 72 1874 127V1018" />
            <path class="feature-frame" pathLength="100" d="M1575 1020H151C96 1020 51 975 51 920V29" />
            <g class="feature-connectors">
                <path pathLength="100" d="M449 261V347Q449 378 480 378H691" />
                <path pathLength="100" d="M449 496H691" />
                <path pathLength="100" d="M449 731V645Q449 614 480 614H691" />
                <path pathLength="100" d="M1482 261V347Q1482 378 1451 378H1240" />
                <path pathLength="100" d="M1482 496H1240" />
                <path pathLength="100" d="M1482 731V645Q1482 614 1451 614H1240" />
            </g>
            <g fill="currentColor">
                <circle cx="449" cy="261" r="5.5" />
                <circle cx="449" cy="496" r="5.5" />
                <circle cx="449" cy="731" r="5.5" />
                <circle cx="1482" cy="261" r="5.5" />
                <circle cx="1482" cy="496" r="5.5" />
                <circle cx="1482" cy="731" r="5.5" />
            </g>
        </svg>
        <div class="feature-wordmarks" aria-hidden="true"><span>SENA</span><span>SENA</span><span>SENA</span>
        </div><img class="feature-watch" src="<?= esc_url(sena_media('home_037')) ?>"
            alt="<?= esc_attr(sena_media_alt('home_037','SENA Warisan 3-Hands Date, burgundy dial and strap')) ?>" width="574" height="861" loading="lazy">
        <div class="feature-item feature-quality">
            <h3><?= sena_content('home_016') ?></h3>
            <p><?= sena_content('home_017') ?></p>
        </div>
        <div class="feature-item feature-design">
            <h3><?= sena_content('home_018') ?></h3>
            <p><?= sena_content('home_019') ?></p>
        </div>
        <div class="feature-item feature-movement">
            <h3><?= sena_content('home_020') ?></h3>
            <p><?= sena_content('home_021') ?></p>
        </div>
        <div class="feature-item feature-comfort">
            <h3><?= sena_content('home_022') ?></h3>
            <p><?= sena_content('home_023') ?></p>
        </div>
        <div class="feature-item feature-skin">
            <h3><?= sena_content('home_024') ?></h3>
            <p><?= sena_content('home_025') ?></p>
        </div>
        <div class="feature-item feature-heritage">
            <h3><?= sena_content('home_026') ?></h3>
            <p><?= sena_content('home_027') ?></p>
        </div>
    </section>
    <section class="journal" id="journal" aria-labelledby="journal-title">
        <div>
            <p class="eyebrow"><?= sena_content('home_028') ?></p>
            <h2 id="journal-title"><?= sena_content('home_029') ?></h2>
        </div>
        <div class="journal-description">
            <p><?= sena_content('home_030') ?></p><button class="expanding-link dark"
                data-open="blog"><span class="circle"><img src="<?= esc_url(sena_url('assets/images/arrow11.svg')) ?>" alt="" width="30"
                        height="30"></span><span class="expanding-label"><?= sena_label('home_label_8') ?></span></button>
        </div>
    </section>
</main>

<?php get_footer(); ?>
