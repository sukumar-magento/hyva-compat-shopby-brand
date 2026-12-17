# Mage2Expert Shop By Brand – Hyvä Compatibility

Makes [Mage2Expert Shop By Brand](https://magentoexpert.co.in/extensions/shopby-brand.html) look and work
the same on stores that use the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features, brand data, URLs and admin settings. Its storefront uses
RequireJS/jQuery scripts and Luma LESS styles that Hyvä does not load, and it adds its menu item and links
through Luma-only parts of the page. This module adds Hyvä (Alpine.js + Tailwind CSS) versions of those
parts and reuses the base module's blocks, controllers and observer.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Shop By Brand](https://magentoexpert.co.in/extensions/shopby-brand.html)
  (`mage2expert/module-shopby-brand`) 1.x
- Hyvä Theme with `hyva-themes/magento2-compat-module-fallback`

## Installation

```bash
composer require mage2expert/hyva-compat-shopby-brand
bin/magento setup:upgrade
bin/magento setup:di:compile          # production mode
bin/magento hyva:config:generate
```

Then rebuild your Hyvä theme's CSS so the module's Tailwind classes are included:

```bash
cd app/design/frontend/<Vendor>/<theme>/web/tailwind
npm run build
```

In production mode, finish with `bin/magento setup:static-content:deploy` and `bin/magento cache:flush`.

## What it supports on Hyvä

Everything configured under **Stores → Configuration → Magento Expert → Shop By Brand**:

- **All Brands page**: brand category tabs, A–Z letter filter, brands grouped by letter, logos (or initials),
  product counts and the live brand search
- **Brand pages**: brand header (logo, name, short description, description, website link), the brand's
  products with Hyvä's product list, toolbar and layered navigation (including swatch filters)
- **Product page** brand name and logo, and the brand badge in product listings
- **Brands menu item** in Hyvä's top menu (desktop and mobile), with "All Brands" and your brand categories
- **"Brands" link** in the Hyvä header customer menu (top links setting) and in the footer (footer setting)
- **Widgets**: Featured Brands (slider with items per breakpoint, autoplay and speed, loop, arrows, dots and
  swipe; or grid) and Brand List
- No RequireJS, jQuery or `data-mage-init` output from the module on Hyvä pages, and works with Hyvä's
  Content Security Policy (strict CSP) mode

## How it works

- Templates: the module registers with Hyvä's compatibility module fallback, so on Hyvä themes its templates
  replace the base module's templates with the same path.
- Layout: files use Hyvä's `hyva_` prefixed layout handles, so they only apply to Hyvä themes.
- Menu: Hyvä builds its top menu without Luma's `page_block_html_topmenu_gethtml_before` event. A small plugin
  on `Hyva\Theme\Service\Navigation::getMenuTree()` runs the base module's menu observer on Hyvä's menu tree.

Luma themes keep using the base module unchanged.

The footer link is added as its own column because Hyvä's default footer has no links list. Move or restyle
it in your theme if you prefer a different place.

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
