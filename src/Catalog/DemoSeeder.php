<?php
declare(strict_types=1);

namespace TechwearWp\Catalog;

use TechwearWp\PostTypes\CatalogRegistrar;

/**
 * Seeds initial Techwear catalog items on theme activation when no products exist.
 */
final class DemoSeeder
{
    public function register(): void
    {
        add_action('after_switch_theme', [$this, 'seedIfEmpty']);
        add_action('init', [$this, 'seedIfEmpty'], 20);
    }

    public function seedIfEmpty(): void
    {
        if (get_option('tw_demo_seeded_v1') === '1') {
            return;
        }

        $existing = get_posts([
            'post_type'      => CatalogRegistrar::POST_TYPE_PRODUCT,
            'post_status'    => 'any',
            'posts_per_page' => 1,
            'fields'         => 'ids',
        ]);

        if (! empty($existing)) {
            update_option('tw_demo_seeded_v1', '1', false);
            return;
        }

        $categories = ['SHELL' => 'Shell Module', 'CORE' => 'Core Module', 'CARGO' => 'Cargo Module'];
        foreach ($categories as $slug => $label) {
            if (! term_exists($slug, CatalogRegistrar::TAXONOMY_CATEGORY)) {
                wp_insert_term($label, CatalogRegistrar::TAXONOMY_CATEGORY, ['slug' => strtolower($slug)]);
            }
        }

        foreach ($this->getCatalogData() as $index => $item) {
            $postId = wp_insert_post([
                'post_type'    => CatalogRegistrar::POST_TYPE_PRODUCT,
                'post_status'  => 'publish',
                'post_title'   => $item['name'],
                'post_excerpt' => $item['description'],
                'post_content' => $item['description'],
                'menu_order'   => $index,
            ]);

            if (is_wp_error($postId) || ! $postId) {
                continue;
            }

            wp_set_object_terms($postId, strtolower($item['category']), CatalogRegistrar::TAXONOMY_CATEGORY);
            update_post_meta($postId, '_tw_price', $item['price']);
            update_post_meta($postId, '_tw_material', $item['material']);
            update_post_meta($postId, '_tw_specs', implode(', ', $item['specs']));
            update_post_meta($postId, '_tw_sizes', implode(', ', $item['sizes']));
            update_post_meta($postId, '_tw_badge', $item['badge']);
            update_post_meta($postId, '_tw_image_file', $item['image']);
        }

        delete_transient(ProductRepository::CACHE_KEY);
        update_option('tw_demo_seeded_v1', '1', false);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getCatalogData(): array
    {
        return [
            [
                'name'        => 'X-1 Shadow Shell Jacket',
                'price'       => 289,
                'image'       => 'jacket.webp',
                'category'    => 'SHELL',
                'badge'       => 'Shell Module',
                'specs'       => ['Waterproof 20,000mm', 'Cordura 500D Ripstop', 'Molle Quick-Mount Clips'],
                'description' => 'Мембранная штормовая куртка с водонепроницаемыми молниями YKK Aquaguard и модульными точками крепления.',
                'material'    => '3-Layer eVent + Cordura 500D',
                'sizes'       => ['S', 'M', 'L', 'XL'],
            ],
            [
                'name'        => 'C-3 Chest Harness Rig',
                'price'       => 145,
                'image'       => 'chest-rig.webp',
                'category'    => 'CORE',
                'badge'       => 'Core Module',
                'specs'       => ['Tactical Webbing', 'Laser Cut Molle', 'Fidlock V-Buckle'],
                'description' => 'Анатомический нагрудный риг с быстросбросами Fidlock для оперативного доступа к снаряжению и планшету.',
                'material'    => 'Mil-Spec Nylon 1000D',
                'sizes'       => ['ONE-SIZE'],
            ],
            [
                'name'        => 'B-5 Modular Assault Pack 25L',
                'price'       => 195,
                'image'       => 'backpack.webp',
                'category'    => 'CARGO',
                'badge'       => 'Cargo Module',
                'specs'       => ['Waterproof Zip', '25L Volume', 'Modular Pouch Rails'],
                'description' => 'Городской рюкзак с отделением под защищённый ноутбук до 16" и внешними рельсами под подсумки.',
                'material'    => 'X-Pac VX21 + Hypalon',
                'sizes'       => ['ONE-SIZE'],
            ],
            [
                'name'        => 'G-9 Tactical Anti-Glare Visor',
                'price'       => 95,
                'image'       => 'visor.webp',
                'category'    => 'CORE',
                'badge'       => 'Core Module',
                'specs'       => ['Photochromic Tint', 'Anti-Fog Hydrophobic', 'UV400 Filter'],
                'description' => 'Лёгкий баллистический визор с адаптивным светофильтром и защитой от осадков, УФ и ветра.',
                'material'    => 'Polycarbonate Optical Grade',
                'sizes'       => ['ONE-SIZE'],
            ],
            [
                'name'        => 'GL-2 Reinforced Tactical Gloves',
                'price'       => 75,
                'image'       => 'gloves.webp',
                'category'    => 'SHELL',
                'badge'       => 'Shell Module',
                'specs'       => ['Carbon Knuckle Guard', 'Touchscreen Conductive', 'High-Grip Palm'],
                'description' => 'Перчатки с углепластиковой защитой костяшек и сенсорным напылением на пальцах.',
                'material'    => 'Goatskin + Kevlar Threading',
                'sizes'       => ['S', 'M', 'L'],
            ],
            [
                'name'        => 'S-7 Modular Cyber Sneakers',
                'price'       => 220,
                'image'       => 'sneakers.webp',
                'category'    => 'CARGO',
                'badge'       => 'Cargo Module',
                'specs'       => ['Vibram MegaGrip', 'Reflective Accents', 'Quick-Lace BOA Dial'],
                'description' => 'Внедорожные городские кроссовки с системой быстрой затяжки BOA и глубоким протектором.',
                'material'    => 'Cordura Mesh + TPU Welds',
                'sizes'       => ['40', '41', '42', '43', '44'],
            ],
            [
                'name'        => 'X-2 Modular Commuter Trench',
                'price'       => 310,
                'image'       => 'trench.webp',
                'category'    => 'SHELL',
                'badge'       => 'Shell Module',
                'specs'       => ['Schoeller NanoSphere', 'Detachable Storm Hood', 'Internal Sling'],
                'description' => 'Технологичный тренч удлиненного кроя со скрытыми стропами для ношения через плечо.',
                'material'    => 'Schoeller 3XDRY + Kevlar',
                'sizes'       => ['S', 'M', 'L', 'XL'],
            ],
            [
                'name'        => 'M-1 Rebreather Urban Mask',
                'price'       => 120,
                'image'       => 'mask.webp',
                'category'    => 'CORE',
                'badge'       => 'Core Module',
                'specs'       => ['HEPA H13 Filtration', 'Dual Exhalation Valves', 'Neoprene Seal'],
                'description' => 'Урбанистический респиратор с клапанами выдоха и сменными фильтрами стандарта N99/HEPA.',
                'material'    => 'Medical Silicone + Neoprene',
                'sizes'       => ['M', 'L'],
            ],
        ];
    }
}
