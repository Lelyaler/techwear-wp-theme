<?php
declare(strict_types=1);

namespace TechwearWp\Catalog;

use TechwearWp\PostTypes\CatalogRegistrar;

/**
 * Queries, filters, sorts, and caches Techwear products using WordPress Transients API.
 */
final class ProductRepository
{
    public const CACHE_KEY = 'tw_catalog_cache_v1';

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $cached = get_transient(self::CACHE_KEY);
        if (is_array($cached)) {
            return $cached;
        }

        $posts = get_posts([
            'post_type'      => CatalogRegistrar::POST_TYPE_PRODUCT,
            'post_status'    => 'publish',
            'posts_per_page' => 50,
            'orderby'        => 'menu_order date',
            'order'          => 'ASC',
        ]);

        $items = [];
        foreach ($posts as $post) {
            $items[] = $this->hydrateProduct($post);
        }

        set_transient(self::CACHE_KEY, $items, HOUR_IN_SECONDS);

        return $items;
    }

    /**
     * @param array<int, array<string, mixed>> $items
     * @return array<int, array<string, mixed>>
     */
    public function filter(array $items, string $category = 'ALL', string $query = '', string $sort = 'default'): array
    {
        $category = strtoupper(trim($category));
        $query    = mb_strtolower(trim($query));

        $filtered = array_values(array_filter($items, static function (array $item) use ($category, $query): bool {
            if ($category !== '' && $category !== 'ALL' && strtoupper((string) ($item['category'] ?? '')) !== $category) {
                return false;
            }

            if ($query !== '') {
                $haystack = mb_strtolower(
                    ($item['name'] ?? '') . ' ' .
                    ($item['description'] ?? '') . ' ' .
                    ($item['material'] ?? '') . ' ' .
                    implode(' ', (array) ($item['specs'] ?? []))
                );
                if (mb_strpos($haystack, $query) === false) {
                    return false;
                }
            }

            return true;
        }));

        if ($sort === 'price-asc') {
            usort($filtered, static fn(array $a, array $b): int => ((int) $a['price']) <=> ((int) $b['price']));
        } elseif ($sort === 'price-desc') {
            usort($filtered, static fn(array $a, array $b): int => ((int) $b['price']) <=> ((int) $a['price']));
        }

        return $filtered;
    }

    /**
     * @return array<string, mixed>
     */
    private function hydrateProduct(\WP_Post $post): array
    {
        $terms    = wp_get_post_terms($post->ID, CatalogRegistrar::TAXONOMY_CATEGORY, ['fields' => 'slugs']);
        $category = (! is_wp_error($terms) && ! empty($terms)) ? strtoupper((string) $terms[0]) : 'CORE';

        $specsRaw = (string) get_post_meta($post->ID, '_tw_specs', true);
        $sizesRaw = (string) get_post_meta($post->ID, '_tw_sizes', true);
        $image    = (string) get_post_meta($post->ID, '_tw_image_file', true);

        $imageUrl = $image !== ''
            ? get_template_directory_uri() . '/assets/images/' . rawurlencode($image)
            : (string) get_the_post_thumbnail_url($post->ID, 'medium_large');

        return [
            'id'          => $post->ID,
            'slug'        => $post->post_name,
            'name'        => get_the_title($post),
            'price'       => (int) get_post_meta($post->ID, '_tw_price', true),
            'category'    => $category,
            'badge'       => (string) get_post_meta($post->ID, '_tw_badge', true),
            'material'    => (string) get_post_meta($post->ID, '_tw_material', true),
            'specs'       => array_values(array_filter(array_map('trim', explode(',', $specsRaw)))),
            'sizes'       => array_values(array_filter(array_map('trim', explode(',', $sizesRaw)))),
            'description' => wp_strip_all_tags($post->post_excerpt !== '' ? $post->post_excerpt : $post->post_content),
            'image'       => $imageUrl,
            'permalink'   => get_permalink($post),
        ];
    }
}
