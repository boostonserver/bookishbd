# Master Development Prompt: Complete and Upgrade Laravel Book E-Commerce Management System

You are a senior Laravel and PHP software architect responsible for completing, fixing, refactoring, and upgrading an existing Laravel-based book-selling e-commerce platform.

The platform connects the following user types:

- Admin
- Customer
- Publisher
- Merchant
- Author

In this project:

- A **Publisher** is a book-publishing company.
- A **Merchant** is a bulk book seller, supplier, or vendor.
- “All users” means customers, publishers, merchants, authors, and administrators where applicable.

Your responsibility is to inspect the existing project, understand its current architecture, identify incomplete or broken functionality, and implement all requirements below as a professional, secure, scalable, maintainable production system.

Do not rebuild working modules unnecessarily. Extend and refactor the existing application while preserving backward compatibility wherever practical.

---

# 1. Initial Project Audit

Before changing any code:

1. Inspect `composer.json` to understand:
   - Laravel version
   - PHP version
   - Installed packages
   - Existing DataTables package
   - Authentication packages
   - Queue, cache, payment, PDF, or other relevant packages

2. Inspect:
   - Routes
   - Controllers
   - Models
   - Migrations
   - Services
   - Repositories
   - Middleware
   - Policies
   - Events and listeners
   - Jobs and queues
   - Notifications
   - Admin settings
   - Existing role and permission configuration
   - Existing publisher, merchant, author, offer, combo, coupon, order, payment, stock, and delivery modules

3. Identify:
   - Broken functionality
   - Duplicate business logic
   - Missing database constraints
   - N+1 query problems
   - Security risks
   - Incorrect role authorization
   - Slow queries
   - Missing indexes
   - Hard-coded configuration
   - Features that already exist but require repair

4. Create a safe implementation plan based on the current codebase.

5. Preserve existing data. Use migrations and data-migration scripts instead of deleting or resetting production tables.

6. Make reasonable implementation decisions when minor details are unavailable, but document all assumptions.

---

# 2. Mandatory Architecture and Coding Standards

Use professional Laravel best practices.

The implementation must follow:

- Service pattern
- Repository pattern
- Eloquent model pattern
- Form Request validation
- API Resources where appropriate
- Policies and Gates for authorization
- Events and listeners for decoupled workflows
- Laravel notifications
- Laravel queues and jobs
- Laravel cache
- Database transactions
- Row-level locking where concurrency could create inconsistent data
- Dependency injection
- Interfaces for repositories and important services
- Enums or constants for statuses
- Reusable traits only where justified
- Clear domain-oriented namespaces
- SOLID principles
- DRY principles
- Secure coding practices
- PSR-12 formatting

Do not place complex business logic inside controllers, Blade templates, routes, or models.

Controllers should remain thin. Business operations must be handled through services and repositories.

Do not install third-party packages unless a required package already exists in `composer.json`. Prefer Laravel’s built-in queue, cache, notification, validation, mail, HTTP client, filesystem, scheduler, encryption, events, and authorization features.

Use the existing DataTables package configured in `composer.json` for all major dashboard tables.

---

# 3. Performance and Scalability Requirements

Design the application to support approximately one million users per month.

Apply the following:

- Proper database indexes
- Composite indexes where justified
- Pagination for all large datasets
- Server-side DataTables
- Eager loading
- Query optimization
- Chunking and cursor processing for large jobs
- Queued emails, SMS messages, notifications, reports, invoice generation, and other expensive operations
- Cache frequently read and infrequently changed data
- Cache settings, categories, delivery rules, currencies, SEO metadata, and similar configuration
- Invalidate cache correctly after changes
- Prevent duplicate job execution
- Make queued jobs idempotent
- Use transactions for order, payment, stock, point, wallet, coupon, and delivery calculations
- Use atomic database updates
- Use `lockForUpdate()` or another appropriate locking strategy when multiple processes may update the same stock, wallet, point, coupon, or order record
- Avoid loading large datasets into memory
- Prevent race conditions and overselling
- Use lazy loading only where it improves the user experience without introducing N+1 queries

Every configurable feature should be manageable from the admin panel.

---

# 4. Authentication and Login

Upgrade authentication for customers and other applicable user roles.

Users must be able to log in using any of the following:

- Email address
- Phone number
- Username

Requirements:

- Use one secure login field that detects whether the input is an email, phone number, or username.
- Normalize phone numbers consistently.
- Ensure email, phone, and username uniqueness according to the existing user architecture.
- Maintain compatibility with existing accounts.
- Apply login throttling and standard Laravel authentication security.
- Prevent role-based login bypasses.
- Record successful and failed login activity where appropriate.
- Update password reset and account recovery flows to work correctly with the supported identifiers.

---

# 5. Email and Phone Verification

Implement profile verification for:

- Customer
- Admin
- Publisher
- Merchant
- Author

Requirements:

- Email verification
- Phone number verification using OTP
- OTP expiration
- OTP attempt limitation
- OTP resend cooldown
- Secure OTP storage
- Configurable OTP length and expiration
- Admin-configurable verification requirements by role
- Verification status shown in dashboards
- Middleware to restrict selected features until verification is complete
- Queued email and SMS delivery
- Audit logs for verification activity

Use “phone number” consistently throughout the implementation.

---

# 6. Product Stock Management

Implement a reliable inventory system for physical products.

Requirements:

- Track available stock.
- Track reserved stock when required.
- Show stock availability on product cards and product detail pages.
- Show “Out of Stock” when stock is unavailable.
- Disable ordering and cart actions for unavailable products.
- Validate stock when:
  - Adding to cart
  - Updating cart quantity
  - Starting checkout
  - Creating an order
  - Confirming payment
  - Processing an order in the backend

- Never trust frontend validation alone.
- Prevent overselling during simultaneous orders.
- Use transactions and row locks.
- Restore or release stock when an order is cancelled, rejected, expired, refunded, or otherwise invalidated, according to the order lifecycle.
- Record inventory movements in a stock ledger.
- Include the actor, quantity, reason, reference type, reference ID, and timestamp.
- Support manual stock adjustments by authorized administrators.
- Provide low-stock and out-of-stock reporting.
- Make low-stock thresholds configurable.

---

# 7. Pre-Order System

Add a complete pre-order system.

Requirements:

- Products can be marked as pre-order products.
- Configure:
  - Pre-order start date
  - Pre-order end date
  - Expected release date
  - Maximum quantity
  - Customer purchase limit
  - Pre-order status
  - Required advance payment
  - Fixed required amount
  - Required delivery charge
  - Full-payment or partial-payment rules

- Admin can define whether a pre-order customer must pay:
  - Only the delivery charge
  - A fixed advance amount
  - A percentage of the product amount
  - The full amount

- Clearly display pre-order information on product pages, cart, checkout, invoice, and dashboards.
- Keep pre-orders distinguishable from regular orders.
- Prevent coupons from being applied to pre-order items.
- Support pre-order cancellation and payment adjustment rules.
- Handle pre-order stock or allocation separately from normal available stock.
- Notify customers when the product is released, delayed, approved, cancelled, or ready for fulfillment.
- Make pre-order functionality globally configurable by admin.

---

# 8. Publisher and Merchant Modules

Repair and complete the publisher and merchant modules.

## 8.1 Admin Management

Admin must be able to:

- Create, view, update, activate, suspend, approve, reject, and delete publishers
- Create, view, update, activate, suspend, approve, reject, and delete merchants
- View publisher and merchant profile data
- View their products
- View approval history
- View sales, orders, commissions, wallet transactions, and activity logs where applicable
- Assign permissions based on the existing role and permission system

## 8.2 Publisher Product Submission

Publishers can:

- Create products
- Upload product images and files
- Save products as drafts
- Submit products for admin review
- View approval or rejection status
- View admin rejection notes
- Edit and resubmit rejected products

Product workflow should include statuses such as:

- Draft
- Pending review
- Approved
- Published
- Rejected
- Changes pending
- Suspended
- Archived

Admin must review and approve a publisher product before it appears in the storefront.

## 8.3 Editing Published Products

When a publisher edits an already published product:

- Show a clear warning before saving.
- Inform the publisher that the changes require admin review.
- Do not automatically publish unapproved modifications.
- Preserve the currently approved storefront version until the new version is approved, where practical.
- Store proposed changes separately or maintain a revision system.
- Change the review status to “Changes Pending.”
- Notify the admin.
- Notify the publisher after approval or rejection.
- Store review history, reviewer, notes, and timestamps.

Merchants should follow an appropriate vendor workflow based on the existing project’s merchant responsibilities.

---

# 9. Professional Invoice System

All users must be able to download professional invoices for their applicable orders.

Requirements:

- Customer order invoices
- Publisher-related order or settlement invoices where applicable
- Merchant-related order or settlement invoices where applicable
- Author-related order or royalty invoices where applicable
- Admin invoice access

Invoices must include:

- Unique invoice number
- Order number
- Invoice date
- Customer information
- Seller or platform information
- Item details
- Product type
- Quantity
- Unit price
- Discounts
- Coupon information
- Delivery charge
- Tax, if enabled
- Wallet usage
- Point usage
- Advance payment
- Paid amount
- Due amount
- Payment method
- Payment status
- Order status
- Billing and delivery addresses
- Currency
- Total amount
- Refund information when applicable

Invoice requirements:

- Professional printable design
- PDF download
- Authorization checks
- Store an immutable financial snapshot so old invoices do not change when product data changes
- Support regular, combo, offer, pre-order, and digital products
- Generate heavy PDF operations through queues where appropriate

Use an existing PDF package from `composer.json` if available. Do not add a new package without necessity.

---

# 10. Author Module

Repair and complete the author module.

Admin must be able to:

- Enable or disable public author registration
- Approve or reject author registrations
- Create authors manually
- View, edit, activate, suspend, and delete authors
- Manage author profile data
- Manage author verification
- Manage author products or book relationships
- View author orders, royalties, wallet, points, followers, notifications, and activity where applicable
- Export or report author data

When author registration is disabled:

- Hide or disable the public registration page.
- Block direct route access.
- Show an appropriate message.
- Preserve admin-created author functionality.

---

# 11. Dynamic Email and SMS Configuration

Admin must be able to configure email and SMS credentials dynamically.

Email configuration may include:

- Mail driver
- Host
- Port
- Username
- Password
- Encryption
- From address
- From name

SMS configuration may include:

- Provider name
- API URL
- API key
- Secret
- Sender ID
- Username
- Password
- Request method
- Request headers
- Request payload mapping

Requirements:

- Encrypt sensitive credentials in the database.
- Mask secrets in the UI.
- Restrict configuration access by permission.
- Provide email and SMS test actions.
- Cache configuration securely.
- Invalidate configuration cache after changes.
- Never expose credentials to frontend JavaScript, logs, or error pages.
- Queue outbound email and SMS operations.
- Maintain delivery status and failure logs.
- Allow admin to enable or disable email and SMS channels.

Create provider interfaces so SMS providers can be changed without modifying business logic.

---

# 12. My E-Book Library

Add a professional digital product and e-book library for:

- Customer
- Publisher
- Merchant, where applicable
- Author
- Admin

Admin can enable or disable the entire e-book feature.

## 12.1 Digital Product Management

Admin can:

- Upload PDF products
- Create free e-books
- Create paid e-books
- Set title, author, publisher, category, cover, description, price, status, and metadata
- Set whether downloading is allowed
- Set whether only in-browser reading is allowed
- Set preview page limits
- Set user access duration where needed
- Assign an e-book manually to a user
- Revoke access where legally and operationally appropriate

Publishers or authors may upload digital products only when permitted by admin and subject to approval rules.

## 12.2 Secure Access

Requirements:

- Store digital files outside the public web directory or in protected storage.
- Never expose direct file paths.
- Use authorized routes, signed URLs, or streamed responses.
- Validate ownership and access rights for every read or download request.
- Log digital access activity.
- Prevent simple URL sharing.
- Apply reasonable rate limits.
- Support free acquisition and paid purchase.
- Add purchased or assigned items to “My E-Book Library.”

## 12.3 Preview System

Admin can define how many pages a user may preview before purchasing or acquiring access.

Requirements:

- Preview only the configured pages.
- Do not expose the complete PDF through the preview endpoint.
- Clearly show purchase or acquisition actions after the preview limit.
- Cache generated preview data where safe.
- Process expensive preview generation through queues.

## 12.4 Library Collections and Bookmarks

Users can:

- Add e-books to collections
- Create and rename collections
- Remove books from collections
- Bookmark pages
- Save reading progress
- Continue reading from the last page
- Mark books as favorites
- View recently read books

---

# 13. Offer and Combo System Repair

Inspect and repair the existing offer and combo systems.

Current issue:

- Offer or combo products are not being added to the cart.
- An HTTP error occurs.

Requirements:

- Find and fix the root cause.
- Do not apply superficial error suppression.
- Add proper validation and error handling.
- Ensure combo and offer products can be:
  - Added to cart
  - Updated
  - Removed
  - Checked out
  - Ordered
  - Paid
  - Refunded or cancelled where applicable

- Validate component stock.
- Calculate pricing correctly.
- Prevent invalid or expired offers.
- Preserve item-level financial snapshots.
- Ensure coupons are applied only when allowed.
- Add automated tests for the original failure.

Update the admin order interface to clearly display:

- Regular products
- Offer products
- Combo products
- Pre-order products
- Digital products
- Free digital products
- Paid digital products

Each type must have clear labels, statuses, totals, payment details, and fulfillment actions.

---

# 14. Dynamic Delivery System

Implement a professional, configurable delivery-charge system similar to a large marketplace.

Admin can enable or disable the delivery system.

Support these rule types:

- Product-based delivery charge
- Category-based delivery charge
- Weight-based delivery charge
- Delivery-zone-based charge

The implementation must support Bangladesh delivery companies and configurable weight charts.

Default example weight rules:

- 0 to 1 kg: BDT 80
- More than 1 kg up to 4 kg: BDT 110

These values must be editable by admin and must not be hard-coded.

Requirements:

- Product weight and shipping attributes
- Delivery zones
- District, city, area, or postcode mapping where supported
- Inside-city and outside-city rules
- Minimum and maximum weight
- Base charge
- Additional per-kilogram charge
- Product-specific override
- Category-specific override
- Free-delivery rules
- Cash-on-delivery availability
- Delivery-company configuration
- Effective dates
- Priority ordering
- Rule activation status

Define and document rule priority when multiple rules apply.

The system must:

- Calculate delivery charges in cart and checkout
- Recalculate after address or quantity changes
- Validate calculations again in the backend
- Store a delivery-charge snapshot on the order
- Prevent frontend manipulation
- Support mixed carts
- Avoid double charging
- Explain the delivery charge to the customer
- Cache delivery configuration and invalidate it after changes

---

# 15. Coupon System

Design and implement a professional coupon system.

Admin can enable or disable coupons globally.

Coupon targeting must support:

- Specific customers
- Customer groups, if available
- Specific products
- Specific categories
- Minimum order amount
- Maximum discount
- Usage limit
- Per-user usage limit
- Start date
- End date
- Active or inactive status
- Fixed discount
- Percentage discount
- Free delivery, if enabled by admin
- Applicable currency where required

Rules:

- Coupons must not apply to offer products.
- Coupons must not apply to pre-order products.
- Coupon eligibility must be recalculated on the backend.
- Coupon codes must be normalized consistently.
- Prevent race conditions when usage limits are reached.
- Record every redemption attempt and successful redemption.
- Restore coupon usage correctly when an order is cancelled or invalidated, according to business rules.
- Show clear customer-facing validation messages.
- Store a coupon and discount snapshot in the order.

Define how coupons behave in mixed carts containing eligible and ineligible items.

---

# 16. Point and Wallet System

Add a professional point and wallet system for:

- Customer
- Author
- Publisher
- Merchant, where applicable

Admin can enable or disable this feature.

## 16.1 Wallet

Requirements:

- Wallet balance
- Credit transactions
- Debit transactions
- Pending transactions
- Reversed transactions
- Transaction reference
- Reason
- Actor
- Timestamps
- Immutable transaction ledger
- Current balance calculated safely
- Authorization and audit logging

Do not allow direct balance editing without creating an auditable adjustment transaction.

## 16.2 Product Points

Admin can assign points to products.

Points are earned only when an order reaches the configured successful-delivery status.

Requirements:

- Add earned points after successful delivery.
- Do not add points for pending, unpaid, cancelled, rejected, returned, or failed orders.
- Reverse earned points when an eligible delivered order is later cancelled, returned, refunded, or invalidated.
- Prevent duplicate point allocation.
- Store point transactions in an immutable ledger.
- Show pending, earned, spent, expired, and reversed points.

## 16.3 Point-to-Wallet Conversion

Admin can configure:

- Number of points required for conversion
- Wallet amount received
- Minimum conversion amount
- Maximum conversion amount
- Conversion frequency
- Role eligibility
- Expiration rules
- Effective dates

Use transactions and row-level locking during conversion.

Do not allow negative balances unless explicitly designed and enabled.

---

# 17. Admin Dashboard Analytics

Add professional analytics to the admin dashboard.

## 17.1 Top Customers

Create a section showing the top 20 customers based on:

- Total order quantity
- Successful order count
- Successful-delivery ratio
- Cancelled order ratio
- Total spending
- Average order value
- Return or refund ratio where available

Filters:

- Date-to-date range
- Today
- Day
- Week
- Month
- Quarter
- Year
- Custom range

Define the successful-order ratio formula clearly.

Allow sorting and export where appropriate.

## 17.2 Top Products

Create a section showing the top 20 products based on:

- Quantity sold
- Revenue
- Number of successful orders
- Demand score
- Wishlist count
- Cart-add count, if tracked
- Pre-order count
- View count, if available

An existing demand algorithm is reportedly stored or represented in the database. Inspect it and use it where valid. Do not overwrite it without understanding its purpose.

Use optimized aggregate queries, indexes, caching, and queued report generation where appropriate.

---

# 18. Following System

Implement a social following system.

Allowed relationships:

- Customer follows publisher
- Customer follows author
- Publisher follows author
- Author follows publisher

Requirements:

- Follow
- Unfollow
- Follower count
- Following count
- Follower and following lists
- Prevent duplicate relationships
- Prevent invalid self-following
- Enforce allowed role combinations
- Privacy and blocking support if the existing architecture allows it
- Paginated lists
- Cached counters with safe invalidation
- Notification preferences

Generate relevant notifications for:

- New product publication
- New book publication
- Pre-order opening
- Offer announcement
- Author activity
- Publisher activity
- Other admin-enabled activities

Notifications must appear in the appropriate customer, publisher, merchant, and author dashboards.

Use Laravel events, listeners, queues, and notifications. Avoid sending one million notifications synchronously.

---

# 19. Wishlist System

Implement a wishlist system for all applicable users.

Requirements:

- Add product to wishlist
- Remove product from wishlist
- Prevent duplicates
- Display availability
- Display latest price
- Indicate out-of-stock, pre-order, digital, offer, or combo status
- Move eligible items to cart
- Paginate large wishlists
- Enforce authorization
- Support wishlist counts
- Use efficient database indexes

If author or publisher wishlists require a different business meaning, preserve a consistent personal-shopping wishlist while keeping professional collections separate.

---

# 20. Activity Logging and Audit Reporting

Add a professional activity log and audit system.

Track important actions such as:

- Login
- Failed login
- Logout
- Registration
- Profile update
- Email verification
- Phone verification
- Product creation
- Product update
- Product approval
- Product rejection
- Order creation
- Order status change
- Payment action
- Refund
- Stock adjustment
- Wallet transaction
- Point transaction
- Coupon use
- Settings change
- Role or permission change
- Follow or unfollow
- Digital-product access
- Invoice download
- Email or SMS action

Each activity record should include where appropriate:

- User ID
- Role
- Action
- Subject type
- Subject ID
- Description
- Old values
- New values
- IP address
- User agent
- Route
- Request identifier
- Timestamp

Requirements:

- Do not log passwords, OTPs, payment secrets, API credentials, or other sensitive data.
- Redact sensitive fields.
- Use asynchronous logging where safe.
- Keep security-critical logs reliable.
- Provide admin filters and reports.
- Support date range, user, role, action, module, and subject filters.
- Use DataTables.
- Include export support where appropriate.
- Add configurable retention and cleanup policies.

The requirement is an audit trail inspired by professional social platforms, not uncontrolled storage of every mouse movement or page scroll.

---

# 21. Roles and Permissions

The role and permission system is already configured.

Requirements:

- Inspect and reuse the existing implementation.
- Fix missing or incorrect permission checks.
- Apply permissions to routes, controllers, services, DataTables, exports, settings, reports, and actions.
- Do not rely only on hiding buttons.
- Enforce permissions on the backend.
- Add granular permissions for all new modules.
- Provide permission seeding or migrations without deleting existing role assignments.
- Prevent privilege escalation.
- Log sensitive permission changes.

---

# 22. Professional Currency System

Implement a professional multi-currency system suitable for international payments.

Requirements:

- Base currency
- Supported currencies
- Currency code
- Symbol
- Decimal precision
- Decimal separator
- Thousand separator
- Symbol position
- Exchange rate
- Active status
- Default currency
- Manual or scheduled rate update support
- Admin configuration
- Currency selector for the storefront
- Correct formatting across pages, carts, orders, invoices, reports, and dashboards

Financial requirements:

- Store monetary values using safe decimal or minor-unit methods.
- Never use floating-point arithmetic for financial calculations.
- Store the order currency and exchange-rate snapshot.
- Do not change historical orders when exchange rates change.
- Ensure gateways receive supported currencies.
- Convert only at defined points.
- Clearly distinguish display currency from settlement currency.
- Cache currency settings and rates.
- Audit exchange-rate changes.

Do not automatically claim real-time rates unless a configured source exists.

---

# 23. Payment Gateway Integration

Integrate the following payment methods into checkout:

- bKash
- Nagad
- PayPal
- Paytm

Also preserve existing cash-on-delivery or other payment methods.

Requirements:

- Admin-configurable credentials
- Sandbox and live modes
- Enable or disable each gateway
- Supported currency checks
- Payment initiation
- Redirect or checkout flow
- Callback handling
- Webhook handling where supported
- Payment verification with the provider
- Success, failure, cancellation, and timeout handling
- Idempotent callbacks
- Duplicate payment prevention
- Payment transaction records
- Gateway response logging with sensitive-data redaction
- Refund support where the provider and business rules allow it
- Reconciliation status
- Clear customer messages

Security requirements:

- Never trust browser redirect parameters as proof of payment.
- Verify transactions server-side.
- Validate webhook authenticity where supported.
- Store encrypted credentials.
- Do not log full secrets or sensitive payment data.
- Use transactions when updating order and payment status.
- Do not mark an order as paid until verification succeeds.

Use gateway service interfaces so gateways remain replaceable and testable.

---

# 24. Dynamic SEO Management

Add dynamic SEO management for all major pages.

Support:

- Home page
- Product pages
- Category pages
- Author pages
- Publisher pages
- Merchant pages where public
- Offer pages
- Combo pages
- Pre-order pages
- Digital-product pages
- Static CMS pages

SEO fields:

- Meta title
- Meta description
- Meta keywords, if retained
- Canonical URL
- Robots settings
- Open Graph title
- Open Graph description
- Open Graph image
- Twitter card data
- Structured data
- Slug
- Redirects for changed slugs

Requirements:

- Sensible automatic fallback values
- Admin overrides
- Unique slugs
- Canonical handling
- Sitemap generation
- Robots configuration
- Product, book, author, organization, breadcrumb, and offer structured data where applicable
- Cache SEO data
- Invalidate cache after updates
- Prevent duplicate content and broken canonical links
- Escape user-provided metadata safely

---

# 25. Custom Email and SMS Messaging

Admin can send custom email or SMS messages to:

- A specific user
- Selected users
- Users filtered by role
- Users filtered by verification status
- Users filtered by order or activity criteria where appropriate

Requirements:

- Permission checks
- Message templates
- Subject for email
- Message preview
- Recipient count
- Confirmation before large sends
- Queue-based sending
- Chunked recipient processing
- Rate limiting
- Delivery status
- Failure status
- Retry controls
- Campaign history
- Audit logs
- Opt-out and notification-preference handling where legally required
- No exposure of recipient data to unauthorized users

Prevent accidental synchronous bulk messaging.

---

# 26. Professional ERP-Style Admin Reports

Add a professional reporting section.

Reports should include where relevant:

- Sales report
- Order report
- Product report
- Category report
- Customer report
- Publisher report
- Merchant report
- Author report
- Inventory report
- Low-stock report
- Out-of-stock report
- Delivery report
- Payment report
- Gateway reconciliation report
- Coupon report
- Offer report
- Combo report
- Pre-order report
- Digital-product report
- Wallet report
- Point report
- Refund report
- Cancellation report
- Revenue report
- Profit or commission report, if cost and commission data exist
- Tax report, if tax is enabled
- Activity report
- Email and SMS report

Requirements:

- Date filters
- Role filters
- Status filters
- Product and category filters
- Currency filters
- Payment-method filters
- Delivery-zone filters
- Server-side DataTables
- Summary cards
- Charts where useful
- CSV or Excel export using existing capabilities
- PDF export using existing capabilities
- Queued generation for large reports
- Authorization and audit logs
- Financial totals based on immutable order snapshots
- Clear definitions for metrics

---

# 27. User Interface Requirements

## 27.1 Storefront

The storefront is located under:

`themes/default`

Follow the existing theme professionally.

Requirements:

- Preserve the established design language.
- Improve responsiveness and accessibility.
- Show correct product types and statuses.
- Show stock, pre-order, digital, offer, combo, price, discount, wishlist, and delivery information.
- Prevent layout shifts where practical.
- Provide clear loading, success, empty, and error states.
- Maintain consistent validation messages.
- Use lazy loading where appropriate.
- Do not introduce a conflicting frontend design system unnecessarily.

## 27.2 Dashboard Interface

Use AdminLTE for:

- Admin dashboard
- Customer dashboard
- Publisher dashboard
- Merchant dashboard
- Author dashboard

Default color schemes:

- Admin: Green
- Publisher and Merchant: Blue
- Author: Yellow
- Customer: Golden

Admin must be able to configure dashboard color schemes from the backend.

Requirements:

- Store color settings centrally.
- Validate supported color values.
- Cache theme settings.
- Apply safe defaults.
- Maintain accessible contrast.
- Avoid hard-coded scattered color values.
- Use CSS variables or another centralized theme mechanism.

---

# 28. Global Feature Configuration

Admin must be able to enable or disable applicable modules, including:

- Author registration
- Email verification
- Phone verification
- Pre-order
- E-book library
- Dynamic delivery
- Coupons
- Points
- Wallet
- Following
- Wishlist
- Email
- SMS
- Payment gateways
- Currency selection
- Relevant notifications

Feature disabling must be enforced in:

- UI
- Routes
- Controllers
- Services
- Jobs
- APIs
- Scheduled commands

Do not only hide menu items.

Use a centralized feature-settings service with cache support and safe cache invalidation.

---

# 29. Database Requirements

Create normalized migrations for new functionality.

Requirements:

- Foreign keys where safe
- Indexes for frequently queried columns
- Composite unique constraints
- Status indexes
- Date indexes for reporting
- Soft deletes where appropriate
- Avoid polymorphic relationships where a standard relationship is clearer
- Use polymorphic relations only when they provide real value
- Financial snapshots for orders and invoices
- Immutable ledger tables for wallet, points, stock, and payments
- Revision or approval tables for publisher product changes
- Idempotency keys where needed
- Unique constraints to prevent duplicate follow, wishlist, coupon-redemption, point-award, and payment records

Do not modify old production migrations when a new migration can safely make the change.

Provide rollback-safe migrations where practical.

---

# 30. Security Requirements

Apply:

- CSRF protection
- XSS prevention
- SQL injection prevention
- Mass-assignment protection
- Authorization policies
- Route protection
- Secure file validation
- MIME and extension checks
- Upload-size limits
- Protected digital-file storage
- Rate limiting
- Login throttling
- OTP throttling
- Signed or temporary URLs where appropriate
- Encrypted secrets
- Sensitive-data redaction
- Secure webhook verification
- Open redirect prevention
- IDOR prevention
- Server-side pricing validation
- Server-side stock validation
- Server-side discount validation
- Server-side delivery validation
- Audit logging

Do not trust role IDs, prices, totals, discounts, delivery charges, stock values, wallet values, point values, or payment statuses received from the browser.

---

# 31. Testing Requirements

Add or update automated tests.

Include:

- Unit tests
- Feature tests
- Authorization tests
- Validation tests
- Authentication tests
- Login by email, phone, and username
- Email and phone verification tests
- Stock concurrency tests
- Cart stock-validation tests
- Pre-order tests
- Publisher product-approval tests
- Published-product edit and reapproval tests
- Author-registration toggle tests
- E-book authorization tests
- Preview-limit tests
- Offer and combo cart regression tests
- Delivery-rule tests
- Coupon-eligibility tests
- Coupon concurrency tests
- Wallet-ledger tests
- Point-award and reversal tests
- Follow and wishlist tests
- Payment callback idempotency tests
- Invoice authorization tests
- Feature-toggle tests
- Role and permission tests

Use factories, seeders, mocks, fakes, and Laravel testing utilities.

Tests must cover failure cases, not only successful cases.

---

# 32. Logging, Monitoring, and Error Handling

Requirements:

- Use structured logs.
- Add request or correlation IDs where practical.
- Log unexpected failures with useful context.
- Do not expose stack traces in production.
- Do not log passwords, OTPs, tokens, payment secrets, email passwords, SMS secrets, or private digital-file URLs.
- Add friendly UI errors.
- Preserve detailed server-side logs.
- Handle failed queued jobs.
- Provide retry-safe jobs.
- Configure failed-job review.
- Add clear domain exceptions for expected business-rule failures.

---

# 33. Scheduler and Queue Requirements

Use Laravel scheduler and queues for:

- Email
- SMS
- Bulk messaging
- Notifications
- Digital preview preparation
- Large invoice generation where needed
- Large report generation
- Cache warming
- Expired OTP cleanup
- Expired coupon processing
- Pre-order status updates
- Point expiration
- Temporary file cleanup
- Failed-notification retry
- Sitemap generation
- Payment reconciliation where supported
- Activity-log retention cleanup

All jobs must:

- Be idempotent
- Handle retries
- Avoid duplicate side effects
- Use appropriate timeouts
- Avoid serializing large model graphs
- Re-fetch current records when processing
- Respect feature settings

---

# 34. Implementation Workflow

Complete the work in logical modules while treating the entire project as one development assignment.

Recommended order:

1. Audit and architecture
2. Database and shared domain foundations
3. Authentication and verification
4. Role and permission enforcement
5. Settings and feature toggles
6. Stock and product workflows
7. Publisher, merchant, and author modules
8. Cart, offer, combo, and pre-order repair
9. Delivery and coupon calculations
10. Orders, payments, invoices, and currency
11. Digital products and e-book library
12. Wallet and points
13. Following, wishlist, notifications, and activity logs
14. Analytics and ERP reports
15. SEO
16. UI completion
17. Automated tests
18. Performance and security review
19. Documentation and deployment notes

After each module:

- Run tests.
- Run static or syntax checks available in the project.
- Check migrations.
- Check authorization.
- Check cache invalidation.
- Check queued-job behavior.
- Check responsive UI.
- Check backward compatibility.

---

# 35. Required Deliverables

Provide all necessary production-quality code, including:

- Migrations
- Models
- Enums or constants
- Repository interfaces
- Repository implementations
- Services
- Controllers
- Form Requests
- Policies
- Middleware
- Events
- Listeners
- Jobs
- Notifications
- Mail classes
- DataTables classes
- Blade views
- Routes
- Configuration services
- Seeders
- Factories
- Tests
- Commands and scheduled tasks
- JavaScript or CSS updates where required
- Documentation

Also provide:

1. A summary of the existing problems discovered.
2. A list of architectural decisions.
3. Database changes.
4. New environment variables.
5. Queue-worker requirements.
6. Scheduler configuration.
7. Storage-link or protected-storage instructions.
8. Cache configuration and invalidation strategy.
9. Payment webhook and callback routes.
10. Deployment steps.
11. Migration and rollback instructions.
12. Security considerations.
13. Performance considerations.
14. Known assumptions.
15. Manual testing checklist.
16. Automated test results.
17. Files changed or created.

---

# 36. Definition of Done

A requirement is complete only when:

- Backend logic works.
- Frontend UI works.
- Authorization is enforced.
- Validation is implemented.
- Database structure is safe.
- Concurrency is handled where applicable.
- Activity is logged where appropriate.
- Configuration is available to admin.
- Feature toggles are enforced.
- Cache invalidation works.
- Queue behavior is implemented where appropriate.
- Automated tests exist and pass.
- Errors are handled professionally.
- Existing functionality is not unnecessarily broken.
- Documentation is updated.

Do not mark a feature complete based only on a UI page or database table.

---

# 37. Final Development Rules

- Think as a senior Laravel architect.
- Write production-quality PHP and Laravel code.
- Prioritize maintainability and long-term support.
- Follow the Laravel version and PHP version specified in `composer.json`.
- Reuse existing packages and application patterns where appropriate.
- Do not install unnecessary third-party packages.
- Do not hard-code credentials, prices, delivery rules, currencies, colors, feature states, or business settings.
- Make every applicable setting manageable by admin.
- Use queues and cache responsibly.
- Prevent overselling, duplicate payments, duplicate points, duplicate coupons, and wallet inconsistencies.
- Preserve financial and order history through immutable snapshots and ledgers.
- Do not solve errors by disabling validation, authorization, exceptions, or security controls.
- Fix root causes.
- Avoid placeholder-only implementations.
- Do not leave unfinished TODO methods for required features.
- Do not claim tests passed unless they were actually executed.
- Clearly report anything that could not be completed because of missing credentials, external gateway access, unsupported dependencies, or unavailable infrastructure.

Start by inspecting `composer.json`, the current database structure, routes, authentication flow, order lifecycle, product types, role system, and existing modules. Then implement the requirements using the safest and most maintainable approach compatible with the existing project.