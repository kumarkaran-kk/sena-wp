<?php defined('ABSPATH') || exit; ?>
        <footer class="site-footer" id="contact">
            <div class="footer-top">
                <h2><?= sena_content('footer_001') ?></h2>
                <p><?= sena_content('footer_002') ?></p>
            </div>
            <div class="footer-main">
                <a class="footer-brand" href="<?= esc_url(sena_link('footer_005')) ?>" aria-label="SENA Watches home">
                    <img src="<?= esc_url(sena_image_option('site_logo','assets/optimized/logo.webp')) ?>" alt="SENA 1941" width="290" height="156" loading="lazy">
                </a>
                <nav class="footer-links" aria-label="Footer navigation">
                    <div><h3><?= esc_html(sena_option('footer_explore_heading','Explore')) ?></h3><?php sena_nav('footer_explore'); ?></div>
                    <div><h3><?= esc_html(sena_option('footer_support_heading','Support')) ?></h3><?php sena_nav('footer_support'); ?></div>
                    <div><button class="footer-heading" data-open="privacy"><?= sena_label('footer_007') ?></button><button
                            data-open="shipping"><?= sena_label('footer_008') ?></button><button data-open="terms"><?= sena_label('footer_009') ?></button><a href="<?= esc_url(sena_link('footer_006')) ?>"><?= sena_label('footer_label_1') ?></a></div>
                </nav>
            </div>
            
            <div class="footer-socials"><button data-social="twitter" aria-label="SENA on X"><img
                        src="<?= esc_url(sena_url('assets/images/vector1.svg')) ?>" alt="" width="23" height="19"></button><button
                    data-social="facebook" aria-label="SENA on Facebook"><img src="<?= esc_url(sena_url('assets/images/group1.svg')) ?>" alt=""
                        width="20" height="20"></button><button data-social="instagram"
                    aria-label="SENA on Instagram"><img src="<?= esc_url(sena_url('assets/images/vector.svg')) ?>" alt="" width="18"
                        height="18"></button></div>
            <div class="footer-bottom">
                <p><?= sena_content('footer_003') ?></p>
                <p><?= sena_content('footer_004') ?></p><img
                    src="<?= esc_url(sena_url('assets/images/image13.png')) ?>" alt="Payment methods shown in the SENA design" width="377"
                    height="18" loading="lazy">
            </div>
        </footer>
        </div>
        <dialog id="site-dialog" aria-labelledby="dialog-title"><button class="dialog-close"
                aria-label="Close dialog"><?= sena_label('footer_010') ?></button>
            <div id="dialog-content"></div>
        </dialog>
        <p id="toast" class="toast" role="status" hidden></p>
        <?php wp_footer(); ?>
</body>

        </html>
