<?php
/**
 * Case study download form overlay (Illumin / NeaMob partner downloads).
 *
 * Open via [data-open-case-study-form][data-redirect-url="…"].
 *
 * @package Neamob_Theme
 */
?>
<div class="case-study-form-overlay" id="case-study-form-overlay">
    <div class="case-study-form-overlay__backdrop"></div>
    <div class="case-study-form-overlay__form">
        <button type="button" class="case-study-form-overlay__close" aria-label="Close">&times;</button>
        <h3 class="case-study-form-overlay__title">Download Case Study</h3>
        <p class="case-study-form-overlay__text">Enter your details to access the presentation.</p>
        <?php
        if (class_exists('WPCF7')) {
            echo do_shortcode('[contact-form-7 id="6261" title="Case Study Download"]');
        }
        ?>
    </div>
</div>
