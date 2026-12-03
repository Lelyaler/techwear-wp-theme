<?php
declare(strict_types=1);

namespace TechwearWp\Rest;

use TechwearWp\Catalog\ProductRepository;
use TechwearWp\PostTypes\CatalogRegistrar;

/**
 * Exposes REST endpoints for catalog filtering and secure order submission.
 */
final class StoreRestController
{
    private ProductRepository $repository;

    public function __construct(ProductRepository $repository)
    {
        $this->repository = $repository;
    }

    public function register(): void
    {
        add_action('rest_api_init', [$this, 'registerRoutes']);
    }

    public function registerRoutes(): void
    {
        register_rest_route('techwear/v1', '/products', [
            'methods'             => \WP_REST_Server::READABLE,
            'callback'            => [$this, 'getProducts'],
            'permission_callback' => '__return_true',
            'args'                => [
                'category' => [
                    'default'           => 'ALL',
                    'sanitize_callback' => 'sanitize_text_field',
                ],
                'q' => [
                    'default'           => '',
                    'sanitize_callback' => 'sanitize_text_field',
                ],
                'sort' => [
                    'default'           => 'default',
                    'sanitize_callback' => 'sanitize_text_field',
                ],
            ],
        ]);

        register_rest_route('techwear/v1', '/orders', [
            'methods'             => \WP_REST_Server::CREATABLE,
            'callback'            => [$this, 'createOrder'],
            'permission_callback' => [$this, 'verifyOrderNonce'],
        ]);
    }

    public function getProducts(\WP_REST_Request $request): \WP_REST_Response
    {
        $all      = $this->repository->getAll();
        $filtered = $this->repository->filter(
            $all,
            (string) $request->get_param('category'),
            (string) $request->get_param('q'),
            (string) $request->get_param('sort')
        );

        return new \WP_REST_Response([
            'total'    => count($filtered),
            'products' => $filtered,
        ], 200);
    }

    public function verifyOrderNonce(\WP_REST_Request $request): bool
    {
        $nonce = (string) $request->get_header('x-wp-nonce');
        return $nonce !== '' && (bool) wp_verify_nonce($nonce, 'wp_rest');
    }

    public function createOrder(\WP_REST_Request $request): \WP_REST_Response
    {
        $payload = (array) $request->get_json_params();
        $name    = sanitize_text_field((string) ($payload['customer_name'] ?? ''));
        $email   = sanitize_email((string) ($payload['customer_email'] ?? ''));
        $items   = is_array($payload['items'] ?? null) ? $payload['items'] : [];

        if ($name === '' || ! is_email($email) || empty($items)) {
            return new \WP_REST_Response([
                'message' => __('Invalid order payload. Name, valid email, and cart items are required.', 'techwear-wp'),
            ], 422);
        }

        $cleanItems = [];
        $totalUsd   = 0;
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $qty   = max(1, (int) ($item['qty'] ?? 1));
            $price = max(0, (int) ($item['price'] ?? 0));
            $title = sanitize_text_field((string) ($item['name'] ?? ''));
            $size  = sanitize_text_field((string) ($item['size'] ?? 'ONE-SIZE'));
            if ($title === '') {
                continue;
            }
            $totalUsd     += $price * $qty;
            $cleanItems[]  = [
                'id'    => (int) ($item['id'] ?? 0),
                'name'  => $title,
                'size'  => $size,
                'qty'   => $qty,
                'price' => $price,
            ];
        }

        if (empty($cleanItems)) {
            return new \WP_REST_Response([
                'message' => __('Order must contain at least one valid item.', 'techwear-wp'),
            ], 422);
        }

        $orderId = wp_insert_post([
            'post_type'   => CatalogRegistrar::POST_TYPE_ORDER,
            'post_status' => 'publish',
            'post_title'  => sprintf('Order by %s ($%d)', $name, $totalUsd),
        ]);

        if (is_wp_error($orderId) || ! $orderId) {
            return new \WP_REST_Response(['message' => __('Failed to save order.', 'techwear-wp')], 500);
        }

        update_post_meta($orderId, '_tw_customer_name', $name);
        update_post_meta($orderId, '_tw_customer_email', $email);
        update_post_meta($orderId, '_tw_order_items', wp_json_encode($cleanItems));
        update_post_meta($orderId, '_tw_order_total', $totalUsd);

        return new \WP_REST_Response([
            'order_id' => $orderId,
            'total'    => $totalUsd,
            'status'   => 'confirmed',
        ], 201);
    }
}
