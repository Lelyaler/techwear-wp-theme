<?php
declare(strict_types=1);

use TechwearWp\Catalog\ProductRepository;

get_header();

$repository = new ProductRepository();
$products   = $repository->getAll();
$bannerUrl  = get_template_directory_uri() . '/assets/images/techwear-banner.webp';
?>
<main class="tw-main tw-container">
    <section class="tw-hero">
        <div class="tw-hero__bg">
            <img src="<?php echo esc_url($bannerUrl); ?>" alt="Techwear Modular System" width="1200" height="669" fetchpriority="high" />
            <div class="tw-hero__overlay" aria-hidden="true"></div>
        </div>
        <div class="tw-hero__content">
            <span class="tw-hero__eyebrow">MODULAR SYSTEM // WORDPRESS + PHP 8.2</span>
            <h1 class="tw-hero__title">TECHWEAR GEAR &amp; TACTICAL LOADOUT</h1>
            <p class="tw-hero__desc">
                Кастомная WordPress-тема на PSR-4 без конструкторов: CPT-каталог с кэшированием Transients API,
                фильтрация через REST API, безопасный чекаут с Nonce-валидацией и нативный блок Gutenberg Block API v3.
            </p>
            <a class="tw-btn tw-btn--primary" href="#catalog">Explore Catalog</a>
        </div>
    </section>

    <section class="tw-catalog" id="catalog">
        <div class="tw-toolbar">
            <div class="tw-filters" role="group" aria-label="Category filter">
                <button type="button" class="tw-filter-btn is-active" data-category="ALL">ALL</button>
                <button type="button" class="tw-filter-btn" data-category="SHELL">SHELL</button>
                <button type="button" class="tw-filter-btn" data-category="CORE">CORE</button>
                <button type="button" class="tw-filter-btn" data-category="CARGO">CARGO</button>
            </div>
            <div class="tw-controls">
                <input type="search" id="tw-search" class="tw-input" placeholder="Search gear, Cordura, Fidlock..." />
                <select id="tw-sort" class="tw-select" aria-label="Sort products">
                    <option value="default">Default order</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                </select>
            </div>
        </div>

        <div class="tw-grid" id="tw-product-grid">
            <?php foreach ($products as $item) : ?>
                <article class="tw-card" data-product-id="<?php echo esc_attr((string) $item['id']); ?>">
                    <?php if (! empty($item['image'])) : ?>
                        <div class="tw-card__media">
                            <img class="tw-card__img" src="<?php echo esc_url((string) $item['image']); ?>" alt="<?php echo esc_attr((string) $item['name']); ?>" loading="lazy" />
                        </div>
                    <?php endif; ?>
                    <div class="tw-card__meta">
                        <span class="tw-card__badge"><?php echo esc_html((string) $item['badge']); ?></span>
                        <span class="tw-card__material"><?php echo esc_html((string) $item['material']); ?></span>
                    </div>
                    <h2 class="tw-card__title"><?php echo esc_html((string) $item['name']); ?></h2>
                    <p class="tw-card__desc"><?php echo esc_html((string) $item['description']); ?></p>
                    <?php if (! empty($item['specs'])) : ?>
                        <ul class="tw-card__specs">
                            <?php foreach ($item['specs'] as $spec) : ?>
                                <li><?php echo esc_html((string) $spec); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <div class="tw-card__footer">
                        <strong class="tw-card__price">$<?php echo esc_html((string) $item['price']); ?></strong>
                        <button
                            type="button"
                            class="tw-btn tw-btn--add"
                            data-add-id="<?php echo esc_attr((string) $item['id']); ?>"
                            data-add-name="<?php echo esc_attr((string) $item['name']); ?>"
                            data-add-price="<?php echo esc_attr((string) $item['price']); ?>"
                            data-add-size="<?php echo esc_attr((string) ($item['sizes'][0] ?? 'ONE-SIZE')); ?>"
                        >
                            + Add to Loadout
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="tw-specs-banner" id="specs">
        <div class="tw-specs-banner__item"><strong>PSR-4 + OOP</strong><span>Clean modular PHP 8.2 architecture</span></div>
        <div class="tw-specs-banner__item"><strong>REST API + Nonce</strong><span>Cached catalog &amp; order endpoint</span></div>
        <div class="tw-specs-banner__item"><strong>Block API v3</strong><span>Native Gutenberg Featured Drop block</span></div>
    </section>
</main>
<?php
get_footer();
