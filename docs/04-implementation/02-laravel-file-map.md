# Laravel File Map

## Migrations

- `create_users_table`
- `create_categories_table`
- `create_products_table`
- `create_product_variants_table`
- `create_orders_table`
- `create_order_items_table`
- `create_payments_table`
- `create_payment_logs_table`
- `create_promo_banners_table`

## Models

- `User`
- `Category`
- `Product`
- `ProductVariant`
- `GuestCart`
- `GuestCartItem`
- `Order`
- `OrderItem`
- `Payment`
- `PaymentLog`
- `PromoBanner`

## Controllers

### Store

- `Store\HomeController`
- `Store\CatalogController`
- `Store\CartController`
- `Store\CheckoutController`
- `Store\PaymentController`
- `Store\OrderTrackingController`

### Admin

- `Admin\Auth\LoginController`
- `Admin\DashboardController`
- `Admin\CategoryController`
- `Admin\ProductController`
- `Admin\PromoBannerController`
- `Admin\OrderController`

### Webhooks

- `Webhooks\PakasirWebhookController`

## Form Requests

- `Admin\LoginRequest`
- `Admin\CategoryRequest`
- `Admin\ProductRequest`
- `Admin\PromoBannerRequest`
- `Admin\UpdateOrderStatusRequest`
- `Store\AddToCartRequest`
- `Store\UpdateCartItemRequest`
- `Store\CheckoutRequest`

## Services

- `CatalogService`
- `ProductImageService`
- `GuestCartTokenService`
- `CartService`
- `CartCalculatorService`
- `CheckoutService`
- `CheckoutPricingService`
- `OrderService`
- `OrderCodeService`
- `PaymentService`
- `PakasirGateway`
- `OrderStatusPresenter`

## Implementasi Aktif Saat Ini

- cart guest aktif saat ini session-based, sehingga model/tabel `GuestCart` dan `GuestCartItem` tidak dipakai dalam codebase aktif.
- adapter `PakasirGateway` masih berupa stub sampai credential/API gateway tersedia.

## Actions

- `Cart\GetOrCreateGuestCart`
- `Cart\AddItemToCart`
- `Cart\UpdateCartItem`
- `Cart\RemoveCartItem`
- `Checkout\CreateOrderFromCart`
- `Payments\CreateCashPayment`
- `Payments\CreatePakasirPayment`
- `Payments\HandlePakasirCallback`

## Blade Pages

### Layouts

- `layouts/store.blade.php`
- `layouts/admin.blade.php`

### Store

- `store/home.blade.php`
- `store/catalog/index.blade.php`
- `store/checkout/show.blade.php`
- `store/payments/qris.blade.php`
- `store/orders/show.blade.php`
- `store/orders/track.blade.php`

### Admin

- `admin/auth/login.blade.php`
- `admin/dashboard.blade.php`
- `admin/categories/index.blade.php`
- `admin/categories/create.blade.php`
- `admin/categories/edit.blade.php`
- `admin/products/index.blade.php`
- `admin/products/create.blade.php`
- `admin/products/edit.blade.php`
- `admin/banners/index.blade.php`
- `admin/banners/create.blade.php`
- `admin/banners/edit.blade.php`
- `admin/orders/index.blade.php`
- `admin/orders/show.blade.php`

## Artisan Commands

- `php artisan key:generate`
- `php artisan migrate`
- `php artisan migrate:fresh --seed`
- `php artisan db:seed`
- `php artisan optimize`
- `php artisan config:cache`
- `php artisan route:cache`
- `php artisan view:cache`
- `php artisan schedule:run`

## Command Tambahan yang Direkomendasikan

- `php artisan make:model`
- `php artisan make:controller`
- `php artisan make:request`
- `php artisan make:middleware`
- `php artisan make:command`
