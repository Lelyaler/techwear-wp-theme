<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$composerAutoload = __DIR__ . '/vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'TechwearWp\\';
        if (strpos($class, $prefix) !== 0) {
            return;
        }
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file     = __DIR__ . '/src/' . $relative . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    });
}

use TechwearWp\Blocks\FeaturedDropBlock;
use TechwearWp\Catalog\DemoSeeder;
use TechwearWp\Catalog\ProductRepository;
use TechwearWp\PostTypes\CatalogRegistrar;
use TechwearWp\Rest\StoreRestController;

add_action('after_setup_theme', static function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('woocommerce');
});

add_action('wp_enqueue_scripts', static function (): void {
    wp_enqueue_style(
        'techwear-wp-theme',
        get_template_directory_uri() . '/assets/css/theme.css',
        [],
        '1.0.0'
    );

    wp_enqueue_script(
        'techwear-wp-store',
        get_template_directory_uri() . '/assets/js/store.js',
        [],
        '1.0.0',
        true
    );

    wp_localize_script('techwear-wp-store', 'TechwearStoreConfig', [
        'restUrl' => esc_url_raw(rest_url('techwear/v1')),
        'nonce'   => wp_create_nonce('wp_rest'),
    ]);
});

$repository = new ProductRepository();
(new CatalogRegistrar())->register();
(new DemoSeeder())->register();
(new StoreRestController($repository))->register();
(new FeaturedDropBlock())->register();
