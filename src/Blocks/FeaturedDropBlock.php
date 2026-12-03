<?php
declare(strict_types=1);

namespace TechwearWp\Blocks;

/**
 * Registers the native Gutenberg Featured Drop block (Block API v3).
 */
final class FeaturedDropBlock
{
    public function register(): void
    {
        add_action('init', [$this, 'registerBlock']);
    }

    public function registerBlock(): void
    {
        $blockDir = get_template_directory() . '/blocks/featured-drop';
        if (file_exists($blockDir . '/block.json')) {
            register_block_type($blockDir);
        }
    }
}
