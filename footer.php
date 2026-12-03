<?php
declare(strict_types=1);
?>
<aside class="tw-drawer" id="tw-cart-drawer" aria-hidden="true">
    <div class="tw-drawer__panel">
        <div class="tw-drawer__header">
            <h3><?php esc_html_e('Loadout Cart', 'techwear-wp'); ?></h3>
            <button type="button" class="tw-drawer__close" id="tw-cart-close" aria-label="Close">✕</button>
        </div>
        <div class="tw-drawer__items" id="tw-cart-items"></div>
        <div class="tw-drawer__footer">
            <div class="tw-drawer__total">
                <span><?php esc_html_e('Total:', 'techwear-wp'); ?></span>
                <strong id="tw-cart-total">$0</strong>
            </div>
            <form id="tw-checkout-form" class="tw-checkout-form">
                <input type="text" name="customer_name" placeholder="<?php esc_attr_e('Your Name / Callsign', 'techwear-wp'); ?>" required />
                <input type="email" name="customer_email" placeholder="<?php esc_attr_e('Email for Dispatch', 'techwear-wp'); ?>" required />
                <button type="submit" class="tw-btn tw-btn--primary"><?php esc_html_e('Transmit Order (REST API)', 'techwear-wp'); ?></button>
                <p class="tw-checkout-status" id="tw-checkout-status" aria-live="polite"></p>
            </form>
        </div>
    </div>
</aside>

<footer class="tw-footer">
    <div class="tw-container tw-footer__inner">
        <span><?php echo esc_html(get_bloginfo('name')); ?> — <?php esc_html_e('Custom WordPress & PHP 8.2 Architecture', 'techwear-wp'); ?></span>
        <span><?php esc_html_e('No Page Builders • PSR-4 • REST API • Gutenberg Block API v3', 'techwear-wp'); ?></span>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
