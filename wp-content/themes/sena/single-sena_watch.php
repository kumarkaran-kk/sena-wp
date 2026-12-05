<?php
defined('ABSPATH') || exit;
require get_template_directory().'/inc/catalog.php';
$product=sena_product(get_queried_object_id());
if(!$product){get_template_part('404');return;}
if($product['comingSoon']){wp_safe_redirect(sena_url('warisan.php').'#timepieces',302);exit;}
$id=$product['id'];
$activePage='collections';
$isProductPage = true;
$pageTitle = 'Warisan ' . $product['name'] . ' ' . $product['edition'] . ' — ' . $product['color'] . ' | SENA';
$pageDescription = $product['description'] . ' ' . $product['movement'] . ', sapphire crystal and 5 ATM water resistance.';
$watchAlt = 'SENA Warisan ' . $product['name'] . ' ' . $product['edition'] . ', ' . $product['color'];
// Only use lifestyle artwork for the model and colour it actually depicts.
$scene = $product['scene'] ?: null;
$hasSharpRender = $product['allowCrops'];
$hasLargerRender = true;
$productImage = $product['detailImage'];
$nativeWidth = $product['renderWidth'];
$nativeHeight = $product['renderHeight'];
$views = $product['views'];
$specGroups = $product['specGroups'];
get_header();
?>
<main id="main" class="inner-page pdp-page <?= $hasSharpRender ? 'pdp-render-sharp' : 'pdp-render-limited' ?>" style="--render-width:<?= $nativeWidth ?>px;--render-height:<?= $nativeHeight ?>px">
    <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= esc_url(sena_link('pdp_017')) ?>">Home</a><span>/</span><a href="<?= esc_url(sena_link('pdp_018')) ?>">Warisan</a><span>/</span><span><?= senaEscape($product['name']) ?></span></nav>
    <section class="pdp-hero" aria-labelledby="watch-title">
        <div class="product-gallery pdp-gallery <?= count($views) === 1 ? 'pdp-single-view' : '' ?>" aria-label="Product photographs">
            <div class="pdp-stage" tabindex="0" aria-label="Watch gallery; use left and right arrow keys to change view">
                <?php foreach ($views as $i => $view): ?><figure class="pdp-view pdp-crop-<?= senaEscape($view['crop']) ?>" data-gallery-view <?= $i ? 'hidden' : '' ?>><img src="<?= senaEscape($view['image']) ?>" alt="<?= senaEscape($watchAlt . ' — ' . $view['label']) ?>" width="570" height="940" <?= $i ? 'loading="lazy"' : 'fetchpriority="high"' ?>></figure><?php endforeach; ?>
                <div class="pdp-gallery-controls" hidden><button type="button" data-gallery-step="-1" aria-label="Previous photograph">←</button><span data-gallery-status aria-live="polite" aria-atomic="true">1 / <?= count($views) ?> · Full watch</span><button type="button" data-gallery-step="1" aria-label="Next photograph">→</button></div>
            </div>
            <div class="pdp-thumbnails" aria-label="Choose a view" hidden><?php foreach ($views as $i => $view): ?><button type="button" class="pdp-thumb pdp-crop-<?= senaEscape($view['crop']) ?>" data-gallery-index="<?= $i ?>" data-view-label="<?= senaEscape($view['label']) ?>" aria-label="Show <?= senaEscape(strtolower($view['label'])) ?>" aria-pressed="<?= $i ? 'false' : 'true' ?>"><img src="<?= senaEscape($view['image']) ?>" alt="" width="570" height="940"><span><?= senaEscape($view['label']) ?></span></button><?php endforeach; ?></div>
        </div>
        <div class="product-summary pdp-summary"><span class="pdp-badge"><?= sena_label('pdp_label_1') ?></span>
            <h1 id="watch-title">SENA<br><?= senaEscape($product['name']) ?></h1>
            <p class="product-subtitle"><?= senaEscape($product['width'] . ' · ' . $product['color']) ?></p>
            <p class="pdp-description"><?= senaEscape($product['description']) ?></p>
            <p class="pdp-motto"><?= sena_content('pdp_001') ?></p>
            <fieldset class="variant-field">
                <legend>Colour: <?= senaEscape($product['color']) ?></legend>
                <div class="variant-links"><?php foreach ($senaProducts as $variant): if($variant['family']!==$product['family'] || $variant['comingSoon']) continue; ?><a class="variant-swatch" style="background-color:<?= esc_attr(sanitize_hex_color($variant['swatch']) ?: '#333333') ?>" href="<?= esc_url($variant['url']) ?>" aria-label="<?= esc_attr($variant['color']) ?>" <?= $variant['id']===$product['id']?'aria-current="true"':'' ?>><span class="sr-only"><?= esc_html($variant['color']) ?></span></a><?php endforeach; ?></div>
            </fieldset>
            <?php if ($product['purchaseUrl']): ?><div class="purchase-actions"><a class="solid-button" href="<?= esc_url($product['purchaseUrl']) ?>" target="_blank" rel="noopener noreferrer"><?= sena_label('pdp_label_2') ?></a></div><?php endif; ?>
        </div>
    </section>
    <section id="watch-specifications" class="pdp-specifications" aria-label="Watch specifications">
        <div class="pdp-spec-grid"><?php foreach ($specGroups as $group => $specs): ?><section class="pdp-spec-column">
                    <h2><?= senaEscape($group) ?></h2>
                    <dl><?php foreach ($specs as $label => $value): ?><div>
                                <dt><?= senaEscape($label) ?></dt>
                                <dd><?= senaEscape($value) ?></dd>
                            </div><?php endforeach; ?></dl>
                </section><?php endforeach; ?></div><a class="pdp-spec-link" href="<?= esc_url(sena_link('pdp_019')) ?>"><?= sena_label('pdp_label_3') ?> <span aria-hidden="true">↗</span></a>
    </section>
    <section class="pdp-related" aria-labelledby="related-title">
        <div class="section-heading">
            <h2 id="related-title"><?= sena_content('pdp_002') ?></h2><a class="text-link" href="<?= esc_url(sena_link('pdp_020')) ?>"><?= sena_label('pdp_label_4') ?></a>
        </div>
        <div class="pdp-related-track" id="pdp-related-track"><?php foreach ($senaProducts as $related): if ($related['family'] === $product['family']) continue;
                                                                    $relatedImage = $related['detailImage']; ?><article class="pdp-related-card<?= !empty($related['comingSoon']) ? ' is-coming-soon' : '' ?>"><?php $relatedTag = !empty($related['comingSoon']) ? 'div' : 'a'; ?><<?= $relatedTag ?> class="pdp-related-link" <?= empty($related['comingSoon']) ? 'href="' . senaEscape($related['url']) . '"' : '' ?>><?php if (!empty($related['comingSoon'])): ?><span class="coming-soon-badge">Coming Soon</span><?php endif; ?><div class="pdp-related-image"><img src="<?= senaEscape($relatedImage) ?>" alt="<?= senaEscape('SENA ' . $related['name'] . (!empty($related['comingSoon']) ? ' - coming soon' : ' ' . $related['edition'] . ', ' . $related['color'])) ?>" width="570" height="940" loading="lazy"></div>
                        <div class="pdp-related-label">
                            <p><?= sena_content('pdp_003') ?></p>
                            <h3><?= senaEscape($related['name']) ?></h3><?php if (empty($related['comingSoon'])): ?><span><?= senaEscape($related['edition'] . ' · ' . $related['color']) ?></span><?php endif; ?>
                        </div>
                    </<?= $relatedTag ?>>
                </article><?php endforeach; ?></div>
        <div class="pdp-related-controls" hidden><button type="button" data-related-step="-1" aria-controls="pdp-related-track" aria-label="Previous watches">←</button><button type="button" data-related-step="1" aria-controls="pdp-related-track" aria-label="Next watches"><?= sena_label('pdp_025') ?></button></div>
    </section>
    <section class="pdp-feature" aria-labelledby="dial-title">
        <div class="pdp-feature-image pdp-feature-dial"><img src="<?= senaEscape($productImage) ?>" alt="<?= senaEscape($watchAlt . ' dial detail') ?>" width="570" height="940" loading="lazy"></div>
        <div class="pdp-feature-copy">
            <p class="eyebrow"><?= sena_content('pdp_004') ?></p>
            <h2 id="dial-title"><?= sena_content('pdp_005') ?></h2>
            <p><?= sena_content('pdp_006') ?></p><a class="pdp-arrow-link" href="<?= esc_url(sena_link('pdp_021')) ?>"><?= sena_label('pdp_label_5') ?> <span aria-hidden="true">↗</span></a>
        </div>
    </section>
    <section class="pdp-updates" aria-labelledby="updates-title">
        <h2 id="updates-title"><?= sena_content('pdp_007') ?></h2>
        <p><?= sena_content('pdp_008') ?></p><a class="pdp-updates-button" href="<?= esc_url(sena_link('pdp_022')) ?>" aria-label="Explore the next feature"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 12h16m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg></a>
    </section>
    <section class="pdp-feature pdp-feature-reverse" aria-labelledby="adventure-title">
        <div class="pdp-feature-image <?= $scene ? 'pdp-feature-scene' : 'pdp-feature-watch' ?>"><img src="<?= senaEscape($scene ?? $productImage) ?>" alt="<?= senaEscape($watchAlt) ?>" width="570" height="940" loading="lazy"></div>
        <div class="pdp-feature-copy">
            <p class="eyebrow"><?= sena_content('pdp_009') ?></p>
            <h2 id="adventure-title"><?= sena_content('pdp_010') ?></h2>
            <p><?= sena_content('pdp_011') ?></p><a class="pdp-arrow-link" href="<?= esc_url(sena_link('pdp_023')) ?>"><?= sena_label('pdp_label_6') ?> <span aria-hidden="true">↗</span></a>
        </div>
    </section>
    <section class="pdp-social" aria-labelledby="social-title">
        <div class="section-heading">
            <h2 id="social-title"><?= sena_content('pdp_012') ?></h2><a class="text-link" href="<?= esc_url(sena_link('pdp_024')) ?>"><?= sena_label('pdp_label_7') ?></a>
        </div>
        <div class="pdp-social-grid"><img src="<?= esc_url(sena_media('pdp_013')) ?>" alt="<?= esc_attr(sena_media_alt('pdp_013','Burgundy SENA Compass Explorer')) ?>" width="423" height="546" loading="lazy"><img src="<?= esc_url(sena_media('pdp_014')) ?>" alt="<?= esc_attr(sena_media_alt('pdp_014','A SENA watch worn in everyday life')) ?>" width="600" height="900" loading="lazy"><img src="<?= esc_url(sena_media('pdp_015')) ?>" alt="<?= esc_attr(sena_media_alt('pdp_015','Blue SENA Compass Explorer')) ?>" width="423" height="546" loading="lazy"><img src="<?= esc_url(sena_media('pdp_016')) ?>" alt="<?= esc_attr(sena_media_alt('pdp_016','Green SENA Compass Explorer')) ?>" width="423" height="546" loading="lazy"></div>
    </section>
</main>
<?php get_footer(); ?>
