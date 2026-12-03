# Techwear Store WP

![CI](https://github.com/Lelyaler/techwear-wp-theme/actions/workflows/ci.yml/badge.svg)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4)
![WordPress](https://img.shields.io/badge/WordPress-6.2%2B-21759B)

Кастомная WordPress-тема для магазина модульной techwear-одежды, переписанная на инженерный PHP-стек (без Elementor и конструкторов).

## Архитектура и стек

- **PHP 8.1+ (ООП, PSR-4, `declare(strict_types=1)`)** - модульная структура в `src/` с поддержкой Composer (`autoload`) и встроенным fallback-автолоадером.
- **Custom Post Types & Taxonomies** (`CatalogRegistrar`) - `tw_product`, `tw_order`, `tw_category` (`SHELL`, `CORE`, `CARGO`) + метабокс характеристик с Nonce-проверкой.
- **Кэширование Transients API** (`ProductRepository`) - кэширование каталога с автоматической инвалидацией при сохранении товара.
- **REST API (`techwear/v1`)** (`StoreRestController`):
  - `GET /wp-json/techwear/v1/products` - фильтрация по категории, поиску и сортировке;
  - `POST /wp-json/techwear/v1/orders` - оформление заказа с проверкой `X-WP-Nonce` и санитизацией.
- **Gutenberg Block API v3** (`blocks/featured-drop`) - нативный серверный блок `techwear/featured-drop`.
- **Автосидер демо-товаров** (`DemoSeeder`) - автоматически наполняет каталог при активации темы.
- **Vanilla JS (ES6+)** (`assets/js/store.js`) - реактивная фильтрация через REST API и корзина/чекаут без тяжелых фреймворков.

## Установка и тестирование

1. Скопируйте папку `techwear-wp-theme` в `/wp-content/themes/` и активируйте тему в админке WordPress (демо-товары создадутся автоматически).
2. Для запуска тестов и проверки синтаксиса:

```bash
composer install
composer lint
composer test
```
