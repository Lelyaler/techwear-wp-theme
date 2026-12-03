<?php
declare(strict_types=1);

namespace TechwearWp\PostTypes;

/**
 * Registers custom post types (tw_product, tw_order), taxonomy (tw_category),
 * and product meta box with nonce verification.
 */
final class CatalogRegistrar
{
    public const POST_TYPE_PRODUCT = 'tw_product';
    public const POST_TYPE_ORDER   = 'tw_order';
    public const TAXONOMY_CATEGORY = 'tw_category';
    private const NONCE_ACTION     = 'tw_save_product_meta';
    private const NONCE_NAME       = 'tw_product_meta_nonce';

    public function register(): void
    {
        add_action('init', [$this, 'registerPostTypes']);
        add_action('init', [$this, 'registerTaxonomies']);
        add_action('add_meta_boxes', [$this, 'addProductMetaBox']);
        add_action('save_post_' . self::POST_TYPE_PRODUCT, [$this, 'saveProductMeta']);
    }

    public function registerPostTypes(): void
    {
        register_post_type(self::POST_TYPE_PRODUCT, [
            'labels' => [
                'name'          => __('Techwear Products', 'techwear-wp'),
                'singular_name' => __('Product', 'techwear-wp'),
                'add_new_item'  => __('Add New Product', 'techwear-wp'),
                'edit_item'     => __('Edit Product', 'techwear-wp'),
            ],
            'public'       => true,
            'has_archive'  => true,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-products',
            'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
            'rewrite'      => ['slug' => 'gear'],
        ]);

        register_post_type(self::POST_TYPE_ORDER, [
            'labels' => [
                'name'          => __('Orders', 'techwear-wp'),
                'singular_name' => __('Order', 'techwear-wp'),
            ],
            'public'       => false,
            'show_ui'      => true,
            'show_in_rest' => false,
            'menu_icon'    => 'dashicons-cart',
            'supports'     => ['title'],
        ]);
    }

    public function registerTaxonomies(): void
    {
        register_taxonomy(self::TAXONOMY_CATEGORY, [self::POST_TYPE_PRODUCT], [
            'labels' => [
                'name'          => __('Gear Categories', 'techwear-wp'),
                'singular_name' => __('Category', 'techwear-wp'),
            ],
            'public'            => true,
            'hierarchical'      => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => ['slug' => 'gear-category'],
        ]);
    }

    public function addProductMetaBox(): void
    {
        add_meta_box(
            'tw_product_specs',
            __('Techwear Specifications', 'techwear-wp'),
            [$this, 'renderMetaBox'],
            self::POST_TYPE_PRODUCT,
            'normal',
            'high'
        );
    }

    public function renderMetaBox(\WP_Post $post): void
    {
        wp_nonce_field(self::NONCE_ACTION, self::NONCE_NAME);

        $price    = (string) get_post_meta($post->ID, '_tw_price', true);
        $material = (string) get_post_meta($post->ID, '_tw_material', true);
        $specs    = (string) get_post_meta($post->ID, '_tw_specs', true);
        $sizes    = (string) get_post_meta($post->ID, '_tw_sizes', true);
        $badge    = (string) get_post_meta($post->ID, '_tw_badge', true);
        ?>
        <table class="form-table">
            <tr>
                <th><label for="tw_price"><?php esc_html_e('Price (USD)', 'techwear-wp'); ?></label></th>
                <td><input type="number" id="tw_price" name="tw_price" value="<?php echo esc_attr($price); ?>" min="1" step="1" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="tw_material"><?php esc_html_e('Material', 'techwear-wp'); ?></label></th>
                <td><input type="text" id="tw_material" name="tw_material" value="<?php echo esc_attr($material); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="tw_specs"><?php esc_html_e('Specs (comma-separated)', 'techwear-wp'); ?></label></th>
                <td><input type="text" id="tw_specs" name="tw_specs" value="<?php echo esc_attr($specs); ?>" class="large-text" /></td>
            </tr>
            <tr>
                <th><label for="tw_sizes"><?php esc_html_e('Sizes (comma-separated)', 'techwear-wp'); ?></label></th>
                <td><input type="text" id="tw_sizes" name="tw_sizes" value="<?php echo esc_attr($sizes); ?>" class="regular-text" /></td>
            </tr>
            <tr>
                <th><label for="tw_badge"><?php esc_html_e('Module Badge', 'techwear-wp'); ?></label></th>
                <td><input type="text" id="tw_badge" name="tw_badge" value="<?php echo esc_attr($badge); ?>" class="regular-text" /></td>
            </tr>
        </table>
        <?php
    }

    public function saveProductMeta(int $postId): void
    {
        if (! isset($_POST[self::NONCE_NAME])) {
            return;
        }

        if (! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST[self::NONCE_NAME])), self::NONCE_ACTION)) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (! current_user_can('edit_post', $postId)) {
            return;
        }

        $fields = [
            'tw_price'    => ['meta' => '_tw_price', 'type' => 'int'],
            'tw_material' => ['meta' => '_tw_material', 'type' => 'text'],
            'tw_specs'    => ['meta' => '_tw_specs', 'type' => 'text'],
            'tw_sizes'    => ['meta' => '_tw_sizes', 'type' => 'text'],
            'tw_badge'    => ['meta' => '_tw_badge', 'type' => 'text'],
        ];

        foreach ($fields as $input => $cfg) {
            if (! isset($_POST[$input])) {
                continue;
            }
            $raw = wp_unslash($_POST[$input]);
            $val = $cfg['type'] === 'int' ? max(0, (int) $raw) : sanitize_text_field((string) $raw);
            update_post_meta($postId, $cfg['meta'], $val);
        }

        delete_transient('tw_catalog_cache_v1');
    }
}
