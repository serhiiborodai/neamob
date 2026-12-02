<?php
/**
 * Short ACQ footer. No site menu.
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<footer id="colophon" class="acq-footer">
    <div class="container acq-footer__inner">
        <p class="acq-footer__copy">&copy; 2026 NeaMob Tech. All rights reserved.</p>
        <p class="acq-footer__links">
            <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>
            <span aria-hidden="true">·</span>
            <a href="<?php echo esc_url(home_url('/cookie-policy/')); ?>">Cookie Policy</a>
        </p>
    </div>
</footer>
