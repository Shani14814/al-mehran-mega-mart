# AL-MEHRAN MEGA MART

Official WordPress & WooCommerce Custom Theme and Project Repository for **Al Mehran Mega Mart** ([almehrangroup.com](https://almehrangroup.com)).

## Project Overview
- **Domain:** `almehrangroup.com`
- **Platform:** WordPress + WooCommerce
- **Active Theme:** `al-mehran-mega-mart` (Version 1.0.0)
- **Architecture:** Custom WooCommerce templates, dynamic shipping rules, custom business taxonomy, restaurant product types, customizer controls, and tailored checkout experience.

## Theme Structure
```
al-mehran-mega-mart/
├── style.css
├── functions.php
├── header.php
├── footer.php
├── index.php
├── front-page.php
├── page.php
├── customizer.php
├── home-slider.php
├── section-star-deal.php
├── single-product.php
├── archive-product.php
├── taxonomy-amm_business.php
├── page-contact.php
├── page-my-account.php
├── page-track-order.php
├── form-checkout.php
├── woocommerce/
│   └── myaccount/
│       ├── dashboard.php
│       ├── my-account.php
│       └── navigation.php
├── shipping/
│   └── shipping-rules.php
└── inc/
    ├── restaurant-product-type.php
    ├── category-cards.php
    └── woocommerce-compatibility.php
```

## Recent Features & Changelog
- **Dynamic Variable Product Image Switcher:** Real-time main image, SKU, and price switching when selecting product color/variation attributes (`single-product.php`).
- **Global WooCommerce Attributes:** Auto-seeded `Fragrance` (23 terms) and `Color` (23 terms) global taxonomies (`functions.php`).
- **Clean Category Extraction:** Formatted clean text category badges on product detail and catalog cards (`single-product.php`, `index.php`).
- **Daraz/Amazon-Style Pagination:** Fully responsive horizontal card-style pagination with arrow controls for both mobile and desktop (`style.css`, `archive-product.php`).

## Security & Maintenance
- All development follows the strict rules defined in `PROJECT_RULES.md`.
- No sensitive credentials or API keys are stored in this repository.
