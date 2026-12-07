# Requested task checklist

## 1. Migrations

- `orders`
- `order_items`
- `order_status_histories`
- `order_payments`
- `inventory_movements`

The schema includes ULID public identifiers, customer/address snapshots, money totals, payment/fulfillment states, idempotency fingerprinting, courier fields, audit history, inventory audit records, and query-oriented indexes.

## 2. Models

- `Order`
- `OrderItem`
- `OrderStatusHistory`
- `OrderPayment`
- `InventoryMovement`
- Product/User relation snippets

## 3. Controllers

- Storefront `CartController`
- Storefront `CheckoutController`
- Storefront `OrderTrackingController`
- Admin `OrderController`

## 4. Seeder

- `OrderSeeder` creates 200 demo orders with products, items, totals, payment records, and varied statuses.

## 5. Factories

- `OrderFactory`
- `OrderItemFactory`

## 6. Service classes

- `CheckoutService`
- `OrderPricingService`
- `ShippingRateService`
- `OrderStatusService`
- `OrderNumberGenerator`
- `Money` minor-unit helper

## 7. Repository pattern

- `OrderRepositoryInterface`
- `EloquentOrderRepository`
- Binding in `OrderServiceProvider`

## 8. AdminLTE and storefront views

- Admin order index with AJAX filters and cursor pagination
- Admin order detail/status workflow
- Complete converted product detail page
- Checkout page
- Tracking page
- Printable invoice page

## 9. jQuery

- Product quantity/cart/direct checkout
- Server quote and checkout submission
- Order tracking lookup/timeline rendering
- Admin AJAX filtering/pagination/status updates

## Additional production controls

- Server-authoritative prices and discounts
- Ordered row locks for inventory
- Deadlock retries
- Session-backed idempotency key and payload fingerprint
- Customer-visible versus internal history notes
- Payment method feature flags
- Rate limiting
- Queue job after commit and unique notification job
- Invoice access token
- Full-phone tracking verification
