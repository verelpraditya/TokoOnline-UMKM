# Component Inventory

## Layouts

- `layouts/store.blade.php`
- `layouts/admin.blade.php`

## Store Components

- `search-bar`
- `category-chip`
- `banner-slider`
- `product-card`
- `stock-badge`
- `quantity-stepper`
- `sticky-cart-bar`
- `cart-drawer`
- `variant-sheet`
- `payment-method-card`
- `order-status-card`
- `status-badge`
- `empty-state`
- `toast`

## Admin Components

- `admin-header`
- `admin-sidebar` jika diperlukan
- `data-table`
- `status-pill`
- `form-field`
- `image-upload-preview`

## Alpine Components dan State

### catalogPage

- `activeCategory`
- `search`
- `isLoadingProducts`

### stickyCartBar

- `itemCount`
- `totalAmount`
- `isVisible`

### cartDrawer

- `isOpen`
- `items`
- `subtotal`
- `isUpdating`

### variantSheet

- `isOpen`
- `productId`
- `selectedVariantId`
- `selectedVariantPrice`
- `qty`
- `isSubmitting`
- `error`

### checkoutForm

- `fulfillmentMethod`
- `paymentMethod`
- `isSubmitting`

### orderStatusPage

- `countdown`
- `copied`

### toastManager

- `messages`

## Aturan Reuse

- Komponen Blade harus reusable lintas page jika pola tampilannya sama.
- Logika bisnis tidak boleh dipindah ke Blade component.
- Alpine component hanya menangani state UI, bukan validasi bisnis inti.
