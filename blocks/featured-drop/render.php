<?php
declare(strict_types=1);

use TechwearWp\Catalog\ProductRepository;

$heading  = sanitize_text_field((string) ($attributes['heading'] ?? 'SEASON DROP // 04'));
$category = sanitize_text_field((string) ($attributes['category'] ?? 'SHELL'));

$repo     = new ProductRepository();
$products = array_slice($repo->filter($repo->getAll(), $category), 0, 3);
?>
<section class="tw-drop-block">
    <h2 class="tw-drop-block__title"><?php echo esc_html($heading); ?></h2>
    <div class="tw-grid">
        <?php foreach ($products as $item) : ?>
            <article class="tw-card">
                <?php if (! empty($item['image'])) : ?>
                    <img class="tw-card__img" src="<?php echo esc_url((string) $item['image']); ?>" alt="<?php echo esc_attr((string) $item['name']); ?>" loading="lazy" />
                <?php endif; ?>
                <span class="tw-card__badge"><?php echo esc_html((string) $item['badge']); ?></span>
                <h3 class="tw-card__title"><?php echo esc_html((string) $item['name']); ?></h3>
                <p class="tw-card__price">$<?php echo esc_html((string) $item['price']); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
