<?php
defined('ABSPATH') || exit;
require get_template_directory().'/inc/catalog.php';
$activePage='owners-guide';
$isHomePage=false;
get_header();
?>
<main id="main" class="inner-page">
    <section class="inner-title">
        <p class="eyebrow"><?= sena_content('owners_guide_001') ?></p>
        <h1><?= sena_content('owners_guide_002') ?></h1>
        <p><?= sena_content('owners_guide_003') ?></p>
    </section>
    <nav class="guide-nav" aria-label="Owner’s guide sections"><a href="<?= esc_url(sena_link('owners_guide_034')) ?>"><?= sena_label('owners_guide_label_1') ?></a><a href="<?= esc_url(sena_link('owners_guide_035')) ?>"><?= sena_label('owners_guide_label_2') ?></a><a href="<?= esc_url(sena_link('owners_guide_036')) ?>"><?= sena_label('owners_guide_label_3') ?></a><a href="<?= esc_url(sena_link('owners_guide_037')) ?>"><?= sena_label('owners_guide_label_4') ?></a><a href="<?= esc_url(sena_link('owners_guide_038')) ?>"><?= sena_label('owners_guide_label_5') ?></a></nav>
    <section class="inner-section story-grid" id="straps">
        <div>
            <p class="eyebrow"><?= sena_content('owners_guide_004') ?></p>
            <h2><?= sena_content('owners_guide_005') ?></h2>
            <p><?= sena_content('owners_guide_006') ?></p>
        </div>
        <ol class="care-steps">
            <li>
                <h3><?= sena_content('owners_guide_007') ?></h3>
                <p><?= sena_content('owners_guide_008') ?></p>
            </li>
            <li>
                <h3><?= sena_content('owners_guide_009') ?></h3>
                <p><?= sena_content('owners_guide_010') ?></p>
            </li>
            <li>
                <h3><?= sena_content('owners_guide_011') ?></h3>
                <p><?= sena_content('owners_guide_012') ?></p>
            </li>
        </ol>
    </section>
    <section class="inner-section story-grid guide-divider" id="compass">
        <div>
            <p class="eyebrow"><?= sena_content('owners_guide_013') ?></p>
            <h2><?= sena_content('owners_guide_014') ?></h2>
        </div>
        <div class="prose">
            <p><?= sena_content('owners_guide_015') ?></p>
            <ol>
                <li>Hold the watch level and point the hour hand toward the sun.</li>
                <li>The midpoint between the hour hand and 12 o’clock indicates south.</li>
                <li>Rotate the bezel to align the S marker with this midpoint.</li>
            </ol>
            <p class="muted-copy"><?= sena_content('owners_guide_016') ?></p>
        </div>
    </section>
    <section class="inner-section story-grid guide-divider" id="care">
        <div>
            <p class="eyebrow"><?= sena_content('owners_guide_017') ?></p>
            <h2><?= sena_content('owners_guide_018') ?></h2>
        </div>
        <div class="prose">
            <h3><?= sena_content('owners_guide_019') ?></h3>
            <p><?= sena_content('owners_guide_020') ?></p>
            <h3><?= sena_content('owners_guide_021') ?></h3>
            <p><?= sena_content('owners_guide_022') ?></p>
        </div>
    </section>
    <section class="inner-section story-grid warranty-section" id="warranty">
        <div>
            <p class="eyebrow"><?= sena_content('owners_guide_023') ?></p>
            <h2><?= sena_content('owners_guide_024') ?></h2>
        </div>
        <div class="prose">
            <h3><?= sena_content('owners_guide_025') ?></h3>
            <p><?= sena_content('owners_guide_026') ?></p>
            <p><?= sena_content('owners_guide_027') ?></p>
            <p><?= sena_content('owners_guide_028') ?></p>
        </div>
    </section>
    <section class="inner-section story-grid" id="service">
        <div>
            <p class="eyebrow"><?= sena_content('owners_guide_029') ?></p>
            <h2><?= sena_content('owners_guide_030') ?></h2>
        </div>
        <div class="prose">
            <p><?= sena_content('owners_guide_031') ?></p>
            <address><?= nl2br(esc_html(sena_option('office_address'))) ?></address>
            <p><?= sena_content('owners_guide_033') ?></p><a class="text-link" href="<?= esc_url(sena_link('owners_guide_039')) ?>"><?= sena_label('owners_guide_label_6') ?></a>
        </div>
    </section>
</main>

<?php get_footer(); ?>
