<?php
defined('ABSPATH') || exit;
require get_template_directory().'/inc/catalog.php';
$activePage='specifications';
$isHomePage=false;
get_header();
?>
<main id="main" class="inner-page">
    <section class="inner-title">
        <p class="eyebrow"><?= sena_content('specifications_001') ?></p>
        <h1><?= sena_content('specifications_002') ?></h1>
        <p><?= sena_content('specifications_003') ?></p>
    </section>
    <section class="inner-section material-grid">
        <article><span class="detail-number">01</span>
            <h2><?= sena_content('specifications_004') ?></h2>
            <p><?= sena_content('specifications_005') ?></p>
        </article>
        <article><span class="detail-number">02</span>
            <h2><?= sena_content('specifications_006') ?></h2>
            <p><?= sena_content('specifications_007') ?></p>
        </article>
        <article><span class="detail-number">03</span>
            <h2><?= sena_content('specifications_008') ?></h2>
            <p><?= sena_content('specifications_009') ?></p>
        </article>
        <article><span class="detail-number">04</span>
            <h2><?= sena_content('specifications_010') ?></h2>
            <p><?= sena_content('specifications_011') ?></p>
        </article>
        <article><span class="detail-number">05</span>
            <h2><?= sena_content('specifications_012') ?></h2>
            <p><?= sena_content('specifications_013') ?></p>
        </article>
        <article><span class="detail-number">06</span>
            <h2><?= sena_content('specifications_014') ?></h2>
            <p><?= sena_content('specifications_015') ?></p>
        </article>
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
            <p class="eyebrow"><?= sena_content('specifications_016') ?></p>
            <h2 id="banner-title"><?= sena_content('specifications_017') ?></h2>
        </div>
        <div class="banner-action">
            <p><?= sena_content('specifications_018') ?></p><a class="banner-button" href="<?= esc_url(sena_link('specifications_019')) ?>"><span><?= sena_label('specifications_label_1') ?></span><span class="banner-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none">
                        <path d="M5 19 19 5M5 5h14v14" />
                    </svg></span></a>
        </div>
        <div class="banner-signature" aria-hidden="true"><span>SENA <i>1941</i></span><span><?= sena_label('specifications_label_2') ?></span></div>
    </section>
</main>

<?php get_footer(); ?>
