# Original static UI to Laravel mapping

- The product page's inline quantity, add-to-cart, and direct-checkout handlers are replaced by the Blade order partial and `cart.js`.
- The checkout page's browser-calculated totals and localStorage order object are replaced by `CheckoutController`, `CheckoutService`, and `checkout.js`.
- The invoice's localStorage lookup and mock product row are replaced by a token-protected server-rendered invoice using persisted order items.
- The tracking page's random mock courier data is replaced by a phone-verified order lookup and persisted customer-visible status history.
