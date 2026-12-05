<?php
defined('ABSPATH') || exit;
require get_template_directory().'/inc/catalog.php';
$activePage='contact';
$isHomePage=false;
get_header();
?>
<main id="main" class="inner-page">
    <section class="inner-title">
        <p class="eyebrow"><?= sena_content('contact_001') ?></p>
        <h1><?= sena_content('contact_002') ?></h1>
        <p><?= sena_content('contact_003') ?></p>
    </section>
    <section class="inner-section contact-grid">
        <article class="contact-card">
            <p class="eyebrow"><?= sena_content('contact_004') ?></p>
            <h2><?= sena_content('contact_005') ?></h2>
            <p><?= sena_content('contact_006') ?></p><a class="solid-button" href="<?= esc_url(sena_link('contact_013')) ?>"><?= sena_label('contact_label_1') ?></a>
        </article>
        <article class="contact-card">
            <p class="eyebrow"><?= sena_content('contact_007') ?></p>
            <h2><?= sena_content('contact_008') ?></h2>
            <address><?= nl2br(esc_html(sena_option('office_address'))) ?></address>
            <p><?= sena_content('contact_010') ?></p><a class="text-link" href="<?= esc_url(sena_link('contact_014')) ?>"><?= sena_label('contact_label_2') ?></a>
        </article>
    </section>
    <section class="inner-section faq-section" id="faq">
        <div>
            <p class="eyebrow"><?= sena_content('contact_011') ?></p>
            <h2><?= sena_content('contact_012') ?></h2>
        </div>
        <div class="faq-list"><?php foreach(sena_faqs() as $faq): ?><details><summary><?= esc_html($faq['question']) ?></summary><div class="prose"><?= wp_kses_post($faq['answer']) ?></div></details><?php endforeach; ?></div>
    </section>
</main>

<?php get_footer(); ?>
