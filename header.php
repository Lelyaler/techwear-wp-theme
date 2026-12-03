<?php
declare(strict_types=1);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php wp_head(); ?>
</head>
<body <?php body_class('tw-body'); ?>>
<?php wp_body_open(); ?>

<header class="tw-header">
    <div class="tw-container tw-header__inner">
        <a class="tw-logo" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="tw-logo__mark">TW//WP</span>
            <span class="tw-logo__text"><?php bloginfo('name'); ?></span>
        </a>
        <nav class="tw-nav" aria-label="<?php esc_attr_e('Primary', 'techwear-wp'); ?>">
            <a href="#catalog"><?php esc_html_e('Catalog', 'techwear-wp'); ?></a>
            <a href="#specs"><?php esc_html_e('Specs', 'techwear-wp'); ?></a>
        </nav>
        <button type="button" class="tw-cart-btn" id="tw-cart-open">
            <?php esc_html_e('Cart', 'techwear-wp'); ?> (<span id="tw-cart-count">0</span>)
        </button>
    </div>
</header>
