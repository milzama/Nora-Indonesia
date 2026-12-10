# Nora Indonesia

An e-commerce web platform for the fashion brand **Nora Indonesia**, featuring an online storefront, lookbook, OOTD inspirations, blog, shipping-integrated checkout, digital payments, guest order tracking, and a full operations admin panel.

## Project Purpose

To deliver a complete online shopping experience for **Nora Indonesia**—combining editorial brand storytelling (*Lookbook* & *OOTD Inspirations*), dynamic shipping rate calculation, automated digital payment verification, and centralized management of products, color variants, promos, and fulfillment.

## Key Features

- **Storefront & Editorial Pages**: Home page with hero slider, nested categories, featured products, featured reviews, `/shop` (search, category filter, sorting), `/new-in`, `/sale`, `/lookbook`, and `/blog`.
- **Product Details & Variants**: Color variant selection with per-color stock tracking (`ProductColor`), size guide, image gallery, related products, wishlist, and customer reviews.
- **Cart & Promo Codes**: Session-based shopping cart with item selection for checkout and fixed or percentage promo code discounts.
- **Automated Shipping Calculation (Biteship API)**: Destination area search and courier rate calculation (JNE, SiCepat, J&T) with province-based fallback rates.
- **Multi-Method Checkout (Cashi.id & COD)**: Supports **QRIS**, **E-Wallet** (GoPay, ShopeePay, DANA, OVO) with automatic admin fee calculation, and **Cash on Delivery (COD)**.
- **Auto-Cancellation & Webhooks**: Unpaid QRIS/E-Wallet orders expire and auto-cancel after 10 minutes with stock restoration; `POST /webhook/cashi` verifies payments and triggers invoice emails (`OrderPaid`).
- **Public Order Tracking**: Customers can track order progress at `/track` using their Order ID and email/phone number without logging in.
- **Comprehensive Admin Panel**: Manage categories, products & color stock, orders (status updates, tracking number generation, shipping label printing), sales reports, promos, reviews, lookbooks, OOTD inspirations, blog posts, hero slides, and page headers, with `en`/`id` language switching.

## System Workflow

1. **Browsing & Product Selection**: Visitors explore collections across `/shop`, `/new-in`, `/sale`, and `/lookbook`, view product details, pick color variants and quantities, and add items to their cart (`/cart`) or wishlist (`/wishlist`).
2. **Cart & Promo Application**: In the cart, users adjust quantities, apply promo codes, and select which items to check out (`/checkout/init` → `/checkout`).
3. **Shipping & Payment Selection**: Customers fill in delivery details, search their destination via the Biteship API to select a courier service, and choose a payment method (`QRIS`, `E-Wallet`, or `Cash on Delivery`).
4. **Order Creation & Stock Deduction**: Upon checkout submission (`checkout.store`), the system creates `Order` and `OrderItem` records and deducts product/color stock inside a database transaction. For QRIS/E-Wallet payments, it calls the Cashi.id API and redirects to `/checkout/success/{id}`.
5. **Webhook Confirmation & Email Invoice**: When Cashi.id sends a `PAYMENT_SETTLED` event to `/webhook/cashi` with a valid HMAC SHA-256 signature, the order is marked `paid` and an `OrderPaid` confirmation email is sent.
6. **Fulfillment & Tracking**: Admins manage orders in `/admin/orders`, update shipping statuses, generate tracking numbers, and print shipping labels, while customers track their orders anytime at `/track`.

## Tech Stack

- **Backend**: PHP 8.3+, Laravel 13
- **Database**: MySQL / SQLite
- **Frontend**: Blade, Tailwind CSS v4, Vite
- **External Integrations**: Cashi.id (QRIS / E-Wallet & Webhook), Biteship API (Area Search & Shipping Rates), Midtrans PHP SDK (included in dependencies), Laravel Mail

## Local Setup
