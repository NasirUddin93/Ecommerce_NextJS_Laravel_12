# 🛒 E-Commerce API: Laravel 12 Backend

A REST API for a full e-commerce platform, built with **Laravel 12**, **Sanctum** and **MySQL**.
It is the backend for the Next.js storefront and admin panel in
[Ecommerce_NextJS_Laravel_12_frontend](https://github.com/NasirUddin93/Ecommerce_NextJS_Laravel_12_frontend).

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

## ✨ Features

- **Catalog:** products with variants, sizes, brands, categories and multiple images
- **Orders:** orders and order items, with soft delete, restore and force delete
- **Pricing:** discounts, coupons and coupon-usage tracking
- **Shipping:** shipping zones, shipping methods and per-order shipping
- **Payments:** payments and a transaction log
- **Engagement:** reviews, wishlists and notifications
- **Inventory:** stock movement logs per product
- **Admin auth:** token login with Laravel Sanctum, restricted to users with the `admin` role
- **Data:** 25 migrations and a seeder for every module

## 🧱 Tech stack

| Layer | Tools |
|---|---|
| Framework | Laravel 12 (PHP 8.2+) |
| Auth | Laravel Sanctum (API tokens) |
| Database | MySQL / MariaDB, Eloquent ORM |
| Tooling | Composer, Vite, Pint, PHPUnit |

## 🗂️ Data model

```
Category ─┐                       ┌─ ProductImage
Brand ────┼── Product ────────────┼─ ProductVariant ── Size
          │      │                └─ Review, Wishlist, InventoryLog
          │      ▼
User ─────┴── Order ── OrderItem
                │
                ├─ OrderShipping ── ShippingMethod
                ├─ Payment ── Transaction
                └─ CouponUsage ── Coupon / Discount
```

## 🚀 Getting started

**Requirements:** PHP 8.2+, Composer, MySQL 8 (or MariaDB).

```bash
git clone https://github.com/NasirUddin93/Ecommerce_NextJS_Laravel_12.git
cd Ecommerce_NextJS_Laravel_12

composer install
cp .env.example .env
php artisan key:generate
```

Create an empty database, then set `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env`. Then run:

```bash
php artisan migrate
php artisan db:seed --class=UserSeeder      # sample users
php artisan db:seed --class=CategorySeeder  # run the other seeders in database/seeders the same way
php artisan storage:link
php artisan serve                           # http://127.0.0.1:8000
```

### Create an admin user

The admin panel only accepts users whose `role` is `admin`:

```bash
php artisan tinker
>>> App\Models\User::where('email', 'you@example.com')->update(['role' => 'admin']);
```

## 📡 API overview

All endpoints are under `/api`. Catalog reads (`GET` products, categories, brands, sizes and product variants) are public. Everything else needs a Sanctum token from `/admin/login` and a user with the `admin` role.

| Resource | Endpoints |
|---|---|
| Auth | `POST /admin/login` |
| Products | `GET/POST /products`, `GET/PUT/DELETE /products/{id}`, `POST /products/restore/{id}`, `DELETE /products/force-delete/{id}` |
| Variants | `GET/POST /product-variants`, `GET/PUT/DELETE /product-variants/{id}` |
| Catalog | `/brands`, `/categories`, `/sizes` (list, create, show, update) |
| Orders | `GET/POST /orders`, `GET/PUT/DELETE /orders/{id}`, restore and force delete, `/order-items` |
| Commerce | `/discounts`, `/coupons`, `/coupon-usages`, `/payments`, `/transactions` |
| Shipping | `/shippings`, `/shipping-methods`, `/order-shippings` |
| Engagement | `/reviews`, `/wishlists`, `/notifications`, `/inventory-log` |

See [`routes/api.php`](routes/api.php) for the full list.

## 🗺️ Roadmap

- [x] Protect admin endpoints with `auth:sanctum` and an admin role middleware
- [ ] Customer registration, login and checkout API
- [ ] API Resources and FormRequest validation for all controllers
- [ ] Feature tests for the main flows
- [ ] OpenAPI / Postman collection
- [ ] Docker (Laravel Sail) setup

## 🤝 Contributing

Issues and pull requests are welcome. If you find this project useful, please consider giving it a ⭐.

## 📄 License

Released under the [MIT License](LICENSE).

## 👤 Author

**Nasir Uddin**, Full Stack Software Engineer (Laravel and React)
GitHub: [@NasirUddin93](https://github.com/NasirUddin93)
