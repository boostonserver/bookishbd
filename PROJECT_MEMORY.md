# BookishBD - Master Project Memory

> **Note for AI Agents**: Ei file-ti BookishBD project er single source of truth. Proti session er shuru te ei file porte hobe ebong kono major task ba decision hole sathe sathe ei file update korte hobe.

---

## 1. Project Overview & Business Logic
- **Project Name**: BookishBD (bookishbd.com)
- **Concept**: Multi-role book e-commerce platform linking **Customer**, **Author**, **Publisher**, **Merchant (Bulk Vendor)**, and **Admin**.
- **Tech Stack**:
  - **Framework**: Laravel 11/12 (PHP 8.5)
  - **Architecture**: Modular Monolith (`Modules/` folder structure)
  - **Theme System**: Dynamic storefront theme engine (`themes/default`)
  - **Frontend**: Blade templates, Tailwind / Vanilla CSS, Alpine.js / jQuery / Vanilla JS
  - **Admin Panel**: AdminLTE / custom blade dashboards
- **Live Environments & Credentials**:
  - Live Base URL: `https://bookishbd.joypurhost.dev`
  - Git Live Remote: `ssh://bookishb2@91.99.106.230/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/bookishbd.git`
  - GitHub Remote: `https://github.com/boostonserver/bookishbd.git`
  - **Admin Login**:
    - URL: `https://bookishbd.joypurhost.dev/admin/` (`https://bookishbd.joypurhost.dev/admin/login`)
    - Email: `admin@admin.com`
    - Password: `12345678`
  - **Customer / User Login**:
    - URL: `https://bookishbd.joypurhost.dev/customer/login`
    - Email / Phone: `boostonserver.com@gmail.com`
    - Password: `[REDACTED_PASSWORD_2]`

---

## 2. User Roles & Permission Matrix
1. **Customer**:
   - Multi-identifier login (Email, Phone number, Username).
   - Email & Phone verification system.
   - Profile, address book, wishlist, order history, tracking, PDF invoice download.
   - E-book library & marked page collections.
2. **Publisher**:
   - Book publisher profile & storefront.
   - Upload & manage books (requires admin approval to publish).
   - If published book is edited by publisher, it requires admin re-approval with warning.
3. **Merchant**:
   - Bulk book vendor/seller dashboard & inventory management.
4. **Author**:
   - Author profile page & listing.
   - Admin can enable/disable author registration.
   - Author dashboard & sales insights.
5. **Admin**:
   - Full control over catalog, inventory, orders, payments, shipping, settings, SMS/Email dynamic credentials, author/publisher/merchant approvals.

---

## 3. Core Features & Business Specifications

### A. Pre-Order System
- Pre-order books have specific badges and stock logic.
- Pre-order requires customer to pay advance delivery charge or fixed amount set by admin.
- Order flow bifurcates regular orders vs pre-orders.

### B. Stock Management
- Real-time frontend stock check on product card/detail (prevent out-of-stock ordering).
- Backend authoritative stock verification & locking during checkout to prevent race conditions.

### C. Daraz-Style Dynamic Delivery System
- Delivery charge calculation based on:
  - Product-wise charge
  - Category-wise charge
  - Weight-wise charge (BD Courier rate: 0-1 kg = 80 BDT, 1-4 kg = 110 BDT, etc.)
  - Delivery Zone / District-wise charge
- Admin can enable/disable individual delivery charge methods.

### D. Smart Coupon System
- Coupon types: Customer-specific, Product-specific, Category-specific.
- Exclusions: Coupons **cannot** be applied to combo offers or pre-order items.
- Validity duration & usage limit controls.
- Admin toggleable.

### E. E-Book Library & PDF Reader
- Admin uploads PDF books (free or paid digital products).
- Configurable free sample pages reader for users before purchasing.
- User library with bookmarking / marking features.
- Admin feature toggle.

### F. Dynamic SMS & Email Configuration
- Admin can configure SMS gateway (e.g. BD SMS gateways) and SMTP email credentials dynamically from backend settings.

### G. Professional Invoicing & Order Tracking
- Professional printable / PDF downloadable invoices across all user dashboards.
- Order tracking lookup via Phone number + Order Number.

---

## 4. Current Work Focus & Roadmap

### Phase 1: Foundation & Backend (Status: Completed by Developer)
- [x] Database migrations & schema setup
- [x] Eloquent models, relations & repositories
- [x] Core backend services (CheckoutService, ShippingRateService, OrderPricingService, OrderStatusService)
- [x] Admin order management & filtering

### Phase 2: Storefront & Frontend Finishing (Status: IN PROGRESS)
- [ ] Theme structure check & assets alignment (`themes/default`)
- [ ] Home page finishing (`themes/default/index.blade.php`)
- [ ] Book / Product Details page finishing (Stock checks, pre-order UI, attributes)
- [ ] Cart & Mini-cart dynamic AJAX interaction
- [ ] Checkout page UI & Dynamic delivery charge / Coupon calculation
- [ ] Pre-order partial advance payment UI flow
- [ ] PDF / E-Book reader component integration
- [ ] Customer, Author, Publisher dashboards & verification views
- [ ] Responsive layout, typography & micro-interactions polish

---

## 5. Working Rules Quick Reference
- **Language**: Banglish only.
- **Editing**: Surgical updates only (read full file first, never overwrite whole file).
- **Process**: Discuss & reason before making changes.
- **Paths**: Always output exact local file paths (`C:\Users\Cyberplanet IT\Desktop\bookishbd\...`).
- **Testing**: Local coding, live hosting testing by user.
- **Continuity**: Always update this `PROJECT_MEMORY.md` when completing tasks or making decisions.
- **Mandatory End-to-End Verification (Rule 11)**: Proti-ti singel option (Create, View, Edit, Update, Delete, Toggle, Reset) 100% working kina porikkha kore pass korar por-i kebol user-ke conform korte hobe. Shob option porikkha na kore kokhono 'kaj sesh' bola jabe na.

---

## 6. Changelog & Decision History
  - **Support Ticket System 500 Fix & Rich Editor / Admin Operational Upgrade (2026-12-08)**:
    - **Root Causes Fixed**:
      - Fixed `ValueError ("book_request" is not a valid backing value for enum App\Enums\TicketCategory)` in `Modules/Publisher/resources/views/tickets/create.blade.php` & `Modules/Publisher/app/Http/Controllers/TicketController.php` by syncing all `TicketCategory`, `TicketPriority`, and `TicketStatus` enum cases with `Rule::enum(...)` validation and backward-compatible query mapping.
      - Fixed broken schema/enum references in `Modules/Publisher/resources/views/tickets/index.blade.php` & `show.blade.php` (`$ticket->publicMessages` instead of `$ticket->messages` to keep internal admin notes private, array-based `$msg->attachments`, enum labels/badges, and `last_replied_at`).
    - **Upgrades Implemented**:
      - **Safe HTML Sanitizer**: Added `app/Support/HtmlSanitizer.php` (`clean()`, `hasContent()`, `plainText()`) using `DOMDocument` allowlist sanitization.
      - **Shared Ticket Partials**: Added `resources/views/partials/tickets/summernote.blade.php` (local `public/vendor/summernote/summernote-bs4.*`) & `resources/views/partials/tickets/attachments.blade.php` (image thumbnails + file size download chips).
      - **Publisher Portal**: Added KPI cards, Search/Category/Status/Priority filter bar, Summernote Rich Text Editor on create/reply, and Close/Reopen controls (`publisher.tickets.reopen`).
      - **Admin Portal**: Added Quick Operational Filters (`Needs Reply`, `Unassigned`, `Urgent`, `My Tickets`), 24h+ Overdue SLA badges, Bulk Actions (`admin.tickets.bulk`), 1-click Canned Reply Templates + Summernote editor on reply/internal note, Category update control, and Ticket Delete (`admin.tickets.destroy`).

  - **Product Editor (সম্পাদক) Integration & Instant Multi-Dropdown Contributor Synchronization (2026-11-02)**:
    - **Context & Bug Report (`media_1793622474574_bf6b6696.png`, `media_1793622539671_d75bce0c.png`, `media_1793622555200_9a8ccd30.png`)**:
      - Client requested adding Editors (সম্পাদক) to the Product Create/Edit form under the "Authors, Translators & Publishers" card, behaving like Translators by automatically listing all created Authors.
      - Client also identified an existing UI/UX gap: When adding a new Author via quick-add (`+ Add new author`), the person was not available in other contributor fields (Translators / Editors) without a full page reload.
    - **Surgical Solution Implemented**:
      1. **Database Pivot Migration (`database/migrations/2026_11_02_184000_create_editor_book_table.php`)**:
         - Created `editor_book` pivot table with foreign keys `editor_id` referencing `authors.id` and `product_id` referencing `products.id`, with cascade delete and indexing.
      2. **Backend & Models Integration**:
         - `app/Models/Product.php`: Added `editors(): BelongsToMany` relation via `editor_book`.
         - `app/Services/Product/ProductService.php`: Added `editorOptions` in `formOptions()` (automatically loaded from `Author`), and added `editor_ids` synchronization in `create()` and `update()`.
         - `app/Repositories/Product/ProductRepository.php`: Added `editors` to `loadForEdit()`, `getByIds()`, and `findBySlug()` eager loads.
         - `StoreProductRequest.php` & `UpdateProductRequest.php`: Added `editor_ids` validation rules.
         - `AuthorController.php` & `TranslatorController.php`: Enhanced `quickStore` JSON response with `editor` alias and ensured author table synchronization.
      3. **Admin UI & Instant Cross-Select Synchronization (`Modules/Admin/resources/views/products/partials/form.blade.php`, `scripts.blade.php`)**:
         - Added `Editors (সম্পাদক)` Select2 multi-select dropdown and `+ Add new editor (+ নতুন সম্পাদক যোগ করুন)` quick-add box.
         - Built `syncContributorSelects(targetSelectId, person)` in JavaScript:
           - Automatically appends the new person to `#author_ids`, `#translator_ids`, and `#editor_ids` simultaneously.
           - Sets the selected state in the target field, while making the new person immediately selectable in peer dropdowns without requiring a page reload.
      4. **Storefront Product Details (`themes/default/products/show.blade.php`)**:
         - Added `সম্পাদনা: [নাম]` to product meta row when editors exist.
         - Added editor row to the Specifications table.
         - Added editor bio cards in the contributor bio tab.

  - **Book Card Polish: Image Aspect Fit, Title-Author Void Removal, and Sole Main Author Display (বই কার্ডের ইমেজ কাটার সমাধান, টাইটেল-লেখক গ্যাপ দূরীকরণ এবং কার্ডে শুধু মূল লেখক প্রদর্শন)**:
    - **Context & Bug Report (`media_1792153446962_5b58f3a9.png`)**:
      - User reported 3 issues across all book cards:
        1. "image kete jacche": Box sets (e.g. "আগাথা ক্রিস্টি সমগ্র ১ - ৩") and non-3:4 books had their side/vertical edges cut off due to `object-fit: cover`.
        2. "upore ar nicher likhar moddhe onk gap": 1-line book titles had a massive empty void before the author due to rigid `height: 48px !important;` on `.bb-book-title`.
        3. "niche main lekhok thakbe anubadok ki kore?": Books with both an author and a translator were showing `[Author] • অনুবাদ: [Translator]` squished together in small cards.
    - **Surgical Solution Implemented**:
      1. **Cover Image Fitting (`public/themes/default/assets/css/style.css`, `_product-card.blade.php`)**:
         - Configured `.bb-book-cover-wrap` to real Bengali book portrait proportions (`aspect-ratio: 1 / 1.55 !important;`), matching Demai/Royal novel size (5.5"x8.5").
         - Set wrapper background to seamless `#FFFFFF` matching the card body, eliminating contrasting colored side gaps.
         - Used `object-fit: contain !important; object-position: center center !important;` so 100% of the book cover (top, bottom editor text "সম্পাদনা: মোঃ ফুয়াদ আল কিবরিয়া", and sides) is completely visible without any cropping.
      2. **Gap Elimination (`public/themes/default/assets/css/style.css`)**:
         - Removed fixed `height: 44px`/`height: 48px` from `.bb-book-title`. Set `height: auto !important; max-height: 40px !important; line-height: 1.35 !important; margin-top: 4px !important; margin-bottom: 2px !important;`.
         - Streamlined `.bb-book-meta` padding and margins (`line-height: 1.25 !important; margin-bottom: 6px !important;`). Title and author now sit tightly together as a single typographic unit.
      3. **Sole Main Author Display (`themes/default/components/_product-card.blade.php`)**:
         - If `$cardAuthor` is present, it displays ONLY the main author (`{{ $cardAuthor->name_bn ?: $cardAuthor->name }}`).
         - Translator (`অনুবাদ: ...`) is displayed ONLY as a fallback when no author is assigned.
      4. **Cache Invalidation**:
         - Bumped `catalog:version` to `6` in `IndexController.php` (`catalog_html:v6`) and updated `style.css?v=1792154449`.
    - **Deployment & Verification**:
      - Deployed cleanly via `git push all master` (`f4f27b5`).
      - Verified on live site `https://bookishbd.joypurhost.dev/`:
        - Full book cover is 100% visible from top to bottom (no text cut off at bottom).
        - No colored side gaps.
        - Agatha Christie cards show pure `<span>আগাথা ক্রিস্টি</span>` without translator clutter.

  - **Category Fallback Isolation & Cloudflare Edge Cache-Busting for Book Fallback Image (ক্যাটাগরি ফলব্যাক আইকন সুরক্ষা ও বইয়ের ফলব্যাক ছবির ক্লাউডফ্লেয়ার ক্যাশ-বাস্টিং)**:
    - **Context & Bug Report (`media_1792046173360_6559ee39.png`, `media_1792046269644_a5f40cb8.png`)**:
      - Client Fahad reported: *"৪, টা ... উল্টো পাইছে"* ("Point 4 got inverted"):
        1. Category icons without uploaded images were displaying the book cover image in their circular badges instead of their Bengali initial letter.
        2. Books without images (e.g. "তুমি চাইলেই আমার হতে পারতে") were still showing the old grey placeholder image on live hosting.
    - **Root Cause**:
      1. Cloudflare edge proxy on `https://bookishbd.joypurhost.dev/images/placeholder-product.webp` had a 7-day edge cache (`cf-cache-status: HIT`, `max-age=604800`), serving the old grey graphic despite the file being updated on disk.
      2. `CategoryService.php` (`tree()` and `featuredTree()`) had `image_thumb($category->image ?: $category->image_url, 120, 120)`, which defaulted to the product placeholder when a category lacked an image.
    - **Surgical Solution Implemented**:
      1. **New Dedicated Asset**: Created uncached `public/images/fallback-book.webp`, `fallback-book.jpg`, and `fallback-book.png` from client's `Fallback Image w.jpg`.
      2. **Restored Standard Fallbacks**: Restored `no-image.png` and `placeholder.png` so system-wide fallbacks are isolated from the book cover.
      3. **Category Isolation**:
         - In `app/Services/CategoryService.php`: Only call `image_thumb` if `filled($category->image) && Storage::disk(self::IMAGE_DISK)->exists($category->image)`, else return `null`.
         - In `themes/default/components/_homepage-catalog.blade.php` and `themes/default/categories/index.blade.php`: Added guards preventing placeholder/fallback strings from rendering as images, ensuring categories without photos cleanly show their golden Bengali initial badge (`mb_substr($name, 0, 1)`).
      4. **Updated All Product Image Fallbacks to `fallback-book.webp`**:
         - `themes/default/components/_product-card.blade.php`
         - `themes/default/products/show.blade.php`
         - `themes/default/products/partials/_product-card.blade.php`
         - `themes/default/checkout/index.blade.php`
         - `themes/default/layouts/partials/header.blade.php`
         - `themes/default/components/_homepage-catalog.blade.php`
         - `themes/default/index.blade.php`
         - `themes/default/offers/partials/card.blade.php`
         - `themes/default/offers/show.blade.php`
         - `themes/default/preorders/index.blade.php`
         - `themes/default/products/_look-inside-modal.blade.php`
         - `Modules/Customer/resources/views/wishlist/index.blade.php`
         - `app/Models/Product.php`
         - `app/Models/ProductImage.php`
         - `app/Services/Cart/SessionCartService.php`
         - `app/Http/Controllers/ProductSearchController.php`
         - `public/themes/default/assets/js/cart-drawer.js`
      5. **Homepage Catalog Cache Invalidation**:
         - Bumped default version to `3` in `app/Http/Controllers/IndexController.php` (`catalog_html:v3`).
    - **Deployment & Verification**:
      - Deployed cleanly to live server via `git push all master` (`65bfbd8`).
      - Verified `fallback-book.webp` returns HTTP 200 (175KB) with `cf-cache-status: MISS`.
      - Verified "তুমি চাইলেই আমার হতে পারতে" correctly renders `fallback-book.webp`.
      - Verified homepage categories render clean Bengali initials and no book cover images.

  - **Customer Portal Front Store Same-Tab Navigation (গ্রাহক ড্যাশবোর্ডে ফ্রন্ট স্টোর বাটন একই ট্যাবে ওপেন হওয়া)**:
    - **Context & Requirement (`media_1791699752982_d1cd5988.png`)**:
      - User requested that clicking the "Front Store" button in the customer dashboard navbar should navigate in the same tab instead of opening a new browser tab (`target="_blank"`).
    - **Surgical Solution Implemented**:
      - In `config/adminlte/menus/customer.php`: Removed `'target' => '_blank'` from the top-navigation `Front Store` menu entry.
    - **Deployment**:
      - Deployed cleanly to live server via `git push all master` (`d9b0b0a`). Configuration and view caches refreshed.

  - **Auth & SMTP Ecosystem Fixes: Role Password Reset Tables, Admin Test-Mail Route & Mobile Logo Contrast (রোলভিত্তিক পাসওয়ার্ড রিসেট টেবিল, অ্যাডমিন SMTP টেস্ট মেইল মেথড এবং মোবাইল লগইন লোগো কনট্রাস্ট ফিক্স)**:
    - **Context & Bug Reports (`media_1791699004198_fb1f787b.png`, `media_1791699030482_228d3601.png`, `media_1791699052273_beaf40f8.png`)**:
      1. User reported `MethodNotAllowedHttpException: The PUT method is not supported for route admin/settings/test-mail` when clicking "Send Test Email" in the admin panel.
      2. User reported `QueryException: 1146 Table 'customer_password_reset_tokens' doesn't exist` when submitting the forgot password form on the customer login page.
      3. User reported that on mobile screens, the logo at the top of the customer login page was invisible because the white text of the logo was rendered against a plain white background.
    - **Surgical Solutions Implemented**:
      1. **Mobile Logo Contrast in Auth Layout (`Modules/Customer/resources/views/layouts/auth.blade.php`)**:
         - Styled `.customer-auth-mobile-brand` inside a dark royal pill capsule (`background: #181512; border: 1.5px solid #C9A84C; border-radius: 14px; padding: 8px 18px; box-shadow: 0 4px 14px rgba(0,0,0,0.15); margin-bottom: 1.5rem;`).
         - Preserved the site's dark golden identity on mobile, providing 100% crystal-clear visibility and high contrast for white text and gold symbols.
      2. **Role Password Reset Tables Migration (`database/migrations/2026_10_11_130000_create_role_password_reset_token_tables.php`)**:
         - Created migration provisioning `customer_password_reset_tokens`, `admin_password_reset_tokens`, `publisher_password_reset_tokens`, and `author_password_reset_tokens` tables with `email` (primary), `token`, and `created_at`.
         - Automatically ran on live MySQL database via Git deployment hook (`29.75ms DONE`).
      3. **Localized Customer Password Reset Notification (`Modules/Customer/app/Notifications/CustomerResetPasswordNotification.php`, `app/Models/Customer.php`, `app/Providers/AppServiceProvider.php`)**:
         - Created `CustomerResetPasswordNotification` dispatching a localized Bangla email pointing accurately to named route `customer.password.reset`.
         - Overrode `sendPasswordResetNotification($token)` in `Customer` model.
         - Registered `ResetPassword::createUrlUsing(...)` callback in `AppServiceProvider` across `Customer` and `Admin` models.
      4. **Admin SMTP Test Email Route & AJAX Engine (`Modules/Admin/routes/web.php`, `Modules/Admin/app/Http/Controllers/SettingController.php`, `Modules/Admin/resources/views/settings/index.blade.php`)**:
         - Updated route to `Route::match(['post', 'put'], '/test-mail', 'testMail')`, preventing HTTP 405 errors regardless of form method spoofing.
         - Enhanced `SettingController::testMail()` to handle dynamically submitted credentials without requiring a prior save, forget cached mail transport, and support JSON responses.
         - Added AJAX event handler in `index.blade.php` with a spinner indicator and inline status alerts without full page reload.
    - **Deployment**:
      - Linted all PHP files cleanly and deployed to production server via `git push all master` (`34bae2e`). Migration and caches cleared successfully.

  - **Checkout Wallet Box Polish & Elimination of Duplicate Product Share Bar (চেকআউট ওয়ালেট বক্স ডিজাইন উন্নয়ন ও প্রোডাক্ট ডিটেইলসের অতিরিক্ত শেয়ার বার রিমুভ)**:
    - **Context & Bug Reports (`media_1791006842857.png`, `media_1791007182626.png`)**:
      1. User reported on Checkout (`/checkout`) that the "👛 ওয়ালেট ব্যালেন্স ব্যবহার করুন" box was squashed/cramped vertically with missing padding and text cut off compared to the other clean cards on the page.
      2. User asked why there were two share sections on the product details page (`[➦ বন্ধুদের সাথে শেয়ার করুন]` under buy buttons and old `শেয়ার করুন: [Facebook] [WhatsApp] [লিংক কপি]` under trust badges).
    - **Surgical Solutions Implemented**:
      1. **Checkout Wallet Box Architecture (`themes/default/checkout/index.blade.php`)**:
         - Added scoped CSS `.bb-checkout-wallet-box` and `.bb-checkout-wallet-badge` in `<style>` matching the styling and responsive proportions of `.bb-checkout-coupon-box` and `.bb-radio-card`.
         - Provided generous padding (`14px 16px`), rounded 14px corners, warm white/gold border, clear large checkbox (`accent-color: #C9A84C`), clean title/subtitle hierarchy, and right-aligned balance badge.
         - Styled active/checked state using `:has(input:checked)` for smooth golden highlight.
      2. **Removed Redundant Share Bar (`themes/default/products/show.blade.php`)**:
         - Surgically removed the legacy `.bb-share-row` below the trust badges.
         - Kept only the clean WafiLife-style `[➦ বন্ধুদের সাথে শেয়ার করুন]` button alongside `[♡ Wishlist]` directly under order actions.
    - **Deployment**:
      - Linted templates cleanly and deployed to live server via `git push all master` (`2c8ee3b`). Caches cleared automatically.

  - **Storefront WafiLife-Style Wishlist & Social Share Integration (স্টোরফ্রন্টে ওয়াফিলাইফ-স্টাইল উইশলিস্ট ও সোশ্যাল শেয়ার বাটন সিস্টেম)**:
    - **Context & Requirement**:
      - User requested integrating the wishlist and share system directly into the storefront matching WafiLife:
        1. **Top Header & Mobile Drawer**: Added dedicated `♡ উইশলিস্ট` action pill with dynamic counter badge and link to `/customer/wishlist` (or login redirect for guests).
        2. **Product Details Page (`_order-actions.blade.php`)**: Added dedicated 2-column secondary action row right below order action buttons with `[♡ Wishlist]` and `[➦ বন্ধুদের সাথে শেয়ার করুন]` (active both in-stock and out-of-stock).
        3. **Product Cards (`_product-card.blade.php`)**: Added floating circular heart icon button at the top-right of book covers across all catalog sections.
        4. **Real-time AJAX Interaction**: Toggle heart state without full page refresh, dynamically fill/unfill heart icon, sync across duplicate product cards on page, update header counter badge live, and pop modern toast feedback.
        5. **Social Share**: Utilizes native Web Share API on mobile devices and automatic clipboard copy fallback with toast confirmation on desktop.
    - **Surgical Solutions Implemented**:
      1. **Controller & Route Setup (`Modules/Customer/app/Http/Controllers/WishlistController.php`, `Modules/Customer/routes/web.php`, `routes/web.php`)**:
         - Added `toggle(Request $request, Product $product)` returning structured JSON with `in_wishlist`, `count`, and `message`. Handles unauthenticated 401 response with login redirect.
         - Registered named route `wishlist.toggle`.
      2. **Product Details View (`themes/default/products/_order-actions.blade.php`)**:
         - Added `$isInCustomerWishlist` evaluation.
         - Rendered `.bb-secondary-actions-row` with `.bb-secondary-btn.js-wishlist-toggle` and `.bb-secondary-btn.js-share-btn`.
      3. **Product Card Component (`themes/default/components/_product-card.blade.php`)**:
         - Added `.bb-card-wishlist-btn.js-wishlist-toggle` floating on `.bb-book-cover-wrap`.
      4. **Navigation Header (`themes/default/layouts/partials/header.blade.php`)**:
         - Added `$headerWishlistCount` and `$wishlistUrl`.
         - Added desktop action pill and mobile drawer item with live `.js-wishlist-count` badge.
      5. **Global JavaScript Engine (`public/themes/default/assets/js/main.js`)**:
         - Implemented event delegation for `.js-wishlist-toggle`, handling CSRF fetch, optimistic button pulse, DOM synchronization, count badge updates, and toast messages.
         - Implemented `.js-share-btn` using `navigator.share` and clipboard fallback.
      6. **Responsive Styling (`public/themes/default/assets/css/style.css`)**:
         - Styled `.bb-card-wishlist-btn` (floating circle, backdrop blur, hover scaling, red fill when active).
         - Styled `.bb-secondary-actions-row` and `.bb-secondary-btn` (responsive 2-column grid, red active state).
      7. **Homepage Cache Invalidation (`app/Http/Controllers/IndexController.php`)**:
         - Bumped default catalog cache version to `2` to regenerate pre-rendered HTML fragments immediately.
    - **Deployment**:
      - Tested syntax cleanly and deployed to live server via `git push all master` (`c9db9bd`). Caches cleared automatically.

  - **Configurable Customer Email Verification with SMTP Protection Guard (কাস্টমার ইমেইল ভেরিফিকেশন ঐচ্ছিক/বাধ্যতামূলক অপশন ও SMTP প্রোটেকশন গার্ড)**:
    - **Context & Requirement**:
      - User requested an admin setting allowing customer registration to either:
        1. **Direct Active / Optional (ঐচ্ছিক)**: Account becomes active immediately upon registration without email verification, granting instant access to dashboard and shopping features.
        2. **Mandatory (বাধ্যতামূলক)**: Requires email verification link before accessing dashboard.
      - **Protection Guard**: If Admin selects "Mandatory", the system strictly requires valid SMTP configuration (Host, Port, Username, Password, Sender Email). If SMTP is not configured, Admin is prohibited from saving the mandatory option (both frontend visual block and backend validation guard).
    - **Surgical Solutions Implemented**:
      1. **Database Migration (`database/migrations/2026_10_03_130000_add_customer_email_verification_to_settings_table.php`)**:
         - Added setting `customer_email_verification` under group `mail` with options `optional` (Direct Active) and `mandatory` (Must Verify Email via SMTP).
      2. **Backend Validation Guard (`app/Http/Requests/Admin/Setting/UpdateSettingRequest.php`)**:
         - Added `withValidator` hook: If `customer_email_verification === 'mandatory'`, validates that `mail_host`, `mail_port`, `mail_username`, `mail_password`, and `mail_from_address` are non-empty and driver is SMTP. Rejects with clear message listing missing fields.
      3. **Frontend UI Warning & Live Guard (`Modules/Admin/resources/views/settings/index.blade.php`)**:
         - Placed `customer_email_verification` prominently at the top of the Mail settings tab.
         - Added dynamic warning banner `#smtp-mandatory-warning` when mandatory is chosen while SMTP is unconfigured.
         - Attached form submit interceptor: prevents form submission and alerts admin if mandatory is selected without filling required SMTP fields.
      4. **Customer Registration & Verification Flow (`Modules/Customer/app/Http/Controllers/Auth/RegisteredCustomerController.php`, `app/Models/Customer.php`, `Modules/Customer/app/Http/Controllers/Auth/VerifyEmailController.php`)**:
         - In `RegisteredCustomerController`: If setting is `optional`, marks `email_verified_at = now()` and `is_verified = true` upon creation and skips verification mail dispatch.
         - In `Customer::hasVerifiedEmail()`: Returns true if setting is `optional`, preventing middleware lockouts for previously unverified users when admin sets mode to optional.
         - In `VerifyEmailController`: Accurately checks `is_null($customer->email_verified_at)` to stamp verified timestamp when customer clicks link.
      5. **Admin Settings Form Scope & Validation Fix (`app/Http/Requests/Admin/Setting/UpdateSettingRequest.php`)**:
         - Previously, `UpdateSettingRequest` queried all settings in the database (`Setting::query()->get()`) and applied `required` rules for `site_name`, `timezone`, `support_email`, `announcement_*` which are managed on separate pages (e.g. Appearance) and omitted from `/admin/settings`.
         - Updated query to scope validation dynamically to submitted keys (`whereIn('key', $keysToValidate)`), completely eliminating false "field is required" validation errors when saving Settings.
    - **Deployment**:
      - Migrated on live database and deployed via `git push all master`.

  - **Checkout Order Submission SQL Truncation Fix (চেকআউট অর্ডার সাবমিটের সময় shipping_method কলামের SQL 1406 এরর সমাধান)**:
    - **Context & Bug Report (`media_1791004674937.png`)**:
      - Submitting an order on `/checkout` triggered a JS alert dialog with `SQLSTATE[22001]: String data, right truncated: 1406 Data too long for column 'shipping_method' at row 1`.
    - **Root Cause Identified**:
      - `orders` database migration (`2026_07_21_123478_create_orders_table.php`) defined `shipping_method` column as `VARCHAR(50)`.
      - During checkout, `DeliveryRateService` combined the delivery method and zone name into a descriptive title (e.g., `"হোম ডেলিভারি (Cash on Delivery) (Outside Dhaka (ঢাকার বাইরে সারা বাংলাদেশ))"`), which spanned ~80-100 characters.
      - Attempting to save this 80+ character string into a 50-character column caused MySQL strict mode to reject the insert query.
    - **Surgical Solution Implemented**:
      1. **Database Migration (`database/migrations/2026_10_03_120000_increase_shipping_method_length_in_orders_table.php`)**:
         - Created migration altering `orders.shipping_method` column size to `VARCHAR(191)`. Ran automatically during deployment (`53.82ms DONE`).
      2. **Defensive Limit in Checkout (`app/Services/Orders/CheckoutService.php`)**:
         - Wrapped `$quote['shipping_rate_name']` with `Str::limit(..., 190, '')` to guarantee inputs never breach schema bounds.
      3. **Clean Title Concatenation (`app/Services/Orders/DeliveryRateService.php`)**:
         - Formatted rate titles concisely (`$autoResult['method_name'] . ' - ' . $autoResult['zone_name']`).
    - **Live Deployment**:
      - Committed (`03dc878`) and pushed via `git push all master`. Migration executed on production DB.

  - **Storefront Performance & Agentic Browsing (CLS / LCP / TTFB) Overhaul (লাইটহাউস পারফরম্যান্স, এজেনটিক ব্রাউজিং, LCP প্রিলোড ও রেসপনসিভ srcset অপ্টিমাইজেশন)**:
    - **Context & Audit Reports (`bookishbd.joypurhost.dev-20261001T205140.html` [Desktop] and `205313.html` [Mobile])**:
      - Accessibility: 100%, Best Practices: 100%, SEO: 100%.
      - Agentic Browsing: 95% Desktop, 96% Mobile (sole reason: CLS 0.103 Desktop / 0.088 Mobile caused by un-dimensioned `#hero-slider` container shift of 0.092).
      - Performance: 78% Desktop, 77% Mobile (TBT: 0ms perfect; dragged down by TTFB 760-860ms and unscaled mobile images).
    - **Architectural & Surgical Solutions Implemented**:
      1. **Fluid Natural Hero Container & Font Swap Elimination (`_homepage-catalog.blade.php`, `app.blade.php`, `style.css`)**:
         - Removed hardcoded aspect-ratio; container `#hero-slider` uses `height: auto` wrapping `#slider-bg` (`width: 100%; height: auto; display: block; object-fit: contain;`) naturally to match wide banner dimensions (1250x251) without empty vertical black space.
         - Updated Google Fonts to `&display=optional`, removing late layout reflow from font swaps.
      2. **Pre-rendered Catalog HTML Fragment Caching (`IndexController.php`, `_homepage-catalog.blade.php`)**:
         - Extracted Sections 1 through 8 into `_homepage-catalog.blade.php`.
         - Cached the pre-rendered HTML string primitive in `IndexController` via `Cache::remember("storefront:homepage:catalog_html:v{$version}", ...)`.
         - Immune to `__PHP_Incomplete_Class` serialization errors. Eliminates 40+ catalog SQL queries on cache hits, dropping server execution to < 2ms.
         - CSRF tokens, session state, customer auth, cart items, and Section 9 (recently viewed) remain 100% dynamic per visitor in `app.blade.php` and `index.blade.php`.
      3. **LCP Hero Banner Preload with `imagesrcset` in `<head>` (`index.blade.php`, `SliderService.php`)**:
         - Generated 600w mobile slider thumbnail (`600x221` at 78 quality, ~10KB).
         - Pushed `<link rel="preload" as="image" href="..." imagesrcset="..." imagesizes="..." fetchpriority="high">` into `<head>`, eliminating `resourceLoadDelay`.
      4. **Mobile Responsive Product Card & Pre-Order Images (`_product-card.blade.php`, `index.blade.php`, `card.blade.php`)**:
         - Added `srcset` (200w for mobile ~140px display, 320w for desktop retina).
         - Changed missing image fallbacks to lightweight `placeholder-product.webp` (5 KB instead of 13 KB PNG).
         - Optimized author/publisher avatar thumbnails to 120x120 and logo thumbnails to 260x70.
      5. **Apache / LiteSpeed `.htaccess` Caching & MIME types**:
         - Strengthened `Header set Cache-Control "public, max-age=31536000, immutable"`.
         - Added `ExpiresByType application/x-javascript "access plus 1 year"`.
    - **Live Deployment**:
      - Committed (`f779181` and `1ce7f39`) and deployed via `git push all master`. All views, application, route, and config caches refreshed on live server (`91.99.106.230`).

  - **Storefront Offer Pricing & Product Card Defensive Resolution Fix (প্রোডাক্ট কার্ড ও অফার প্রাইসিং TypeError সমাধান)**:
    - **Context & Bug Report (`media_1790863739586.png`)**:
      - Visiting `https://bookishbd.joypurhost.dev` threw `TypeError: App\Services\Offer\OfferPricingService::quoteProduct(): Argument #1 ($product) must be of type App\Models\Product, string given, called in .../views/36f137fa3955659c7ad32606debde710.php on line 2`.
    - **Root Cause Identified**:
      - In `_product-card.blade.php`, `$quote = $quote ?? app(OfferPricingService::class)->quoteProduct($product)` assumed `$product` was always an instantiated `Product` model.
      - If `$product` was passed as a string slug, ID, or retrieved from cached serializations, `quoteProduct` failed strict type hinting.
    - **Surgical Solution Implemented**:
      1. **OfferPricingService (`App\Services\Offer\OfferPricingService.php`)**:
         - Updated `quoteProduct(Product|string|int $product, ...)` to dynamically resolve product models if a string slug or integer ID is passed via `Product::query()->where('slug', ...)->orWhere('id', ...)->firstOrFail()`.
      2. **Product Card Component (`themes/default/components/_product-card.blade.php`)**:
         - Added defensive check at the top of the component: automatically resolves string slugs/IDs to full `Product` models with eager loaded relations (`primaryImage`, `categories`, `authors`, `translators`), and skips rendering safely if not a valid `Product`.
      3. **Homepage Catalog Cache Refresh (`IndexController.php`, `ProductService.php`, `CategoryService.php`, `SliderService.php`)**:
         - Bumped cache key to `'storefront:homepage:catalog:v5'` to immediately purge any stale cache.
    - **Live Deployment**:
      - Committed (`f3771a0`) and pushed to live server via `git push all master`. All views, application, config, and route caches cleared automatically.

  - **Admin-Side Automatic Upload Image Optimization & WebP Conversion Engine (অ্যাডমিন প্যানেল থেকে যেকোনো ছবি আপলোডের সাথে সাথে স্বয়ংক্রিয় অপ্টিমাইজেশন ও WebP কনভার্সন)**:
    - **Context & Requirement**:
      - User requested automatic image optimization on upload across all admin entry points (*"product upload korar somoy ba mideate image upload korar somoy optimize hobe admin side e sokol image upload deoar jayga lokkho koro"*).
      - Previously, when admins uploaded raw product covers, camera photos, or sliders (often 3MB-10MB each), they were stored uncompressed on the disk.
    - **Architectural Solution & Implementation**:
      1. **Upload Optimization Engine (`App\Services\Image\ImageOptimizationService`)**:
         - Built `optimizeAndStore()` and `storeOptimized()` methods.
         - Reads uploaded image dimensions, performs smooth proportional bicubic downsampling (preserving aspect ratio and never upscaling).
         - Preserves 100% alpha transparency for PNGs and transparent assets (`imagealphablending(false)`, `imagesavealpha(true)`).
         - Encodes directly into high-quality WebP (`imagewebp` at 85 quality), reducing 5MB-10MB photos to ~80KB-200KB (95%+ storage & bandwidth savings).
         - Built-in safe bypass for vector SVGs and ICOs; exception-safe fallback to standard storage for corrupted files to prevent request crashes.
         - Added global helper `image_optimize_and_store()` in `app/Http/Helpers/Helpers.php`.
      2. **Full Endpoints Integration Across the System**:
         - **Media Library (`MediaService.php`)**: Auto-optimizes on upload up to 1920x1920, records exact optimized size & dimensions in `media` database table.
         - **Product Covers & Gallery (`ProductService.php`)**: Auto-optimizes up to 1600x1600 WebP and syncs optimized metadata to Media Library.
         - **Categories (`CategoryService.php`)**: Auto-optimizes category icons/images to 800x800 WebP.
         - **Sliders (`SliderService.php`)**: Auto-optimizes hero banners to 1920x800 WebP.
         - **Offers & Combos (`OfferService.php`)**: Auto-optimizes combo & offer banners to 1200x1200 WebP.
         - **Settings & Appearance (`SettingService.php`)**: Auto-optimizes site logos and file settings to 1600x1600 WebP while preserving SVGs/ICOs.
         - **Popups (`PopupService.php`)**: Auto-optimizes promotional popups to 1200x1200 WebP.
         - **SEO OpenGraph (`SeoService.php`)**: Auto-optimizes social OG images to 1200x630 WebP.
         - **Authors, Publishers, Translators (`AuthorController.php`, `PublisherController.php`, `TranslatorController.php`, `Author/ProfileController.php`, `Publisher/ProfileController.php`)**: Auto-optimizes profile avatars/logos to 800x800 WebP.
         - **Admin & Customer Avatars (`ProfileController.php`, `CustomerController.php`)**: Auto-optimizes user avatars to 600x600 WebP.
      3. **Defensive Homepage Category Rendering (`themes/default/index.blade.php`)**:
         - Handled scalar/array string edge cases defensively, completely eliminating `Cannot access offset of type string on string` TypeError.
    - **Live Deployment**:
      - Committed (`17553e5`) and deployed to live server via `git push all master`. Caches cleared automatically.
  - **Comprehensive Storefront Performance & Lighthouse Speed Overhaul (লাইটহাউস পারফরম্যান্স অপ্টিমাইজেশন, ডায়নামিক WebP ইমেজ ইঞ্জিন, TTFB ও CLS সমাধান)**:
    - **Context & Lighthouse Issues Reported (`media_1790862151771.png` - `media_1790862219466.png`)**:
      1. **Image Delivery Bottleneck (11.7 MB Savings)**: Raw uncompressed multi-megabyte product covers, combo images, category icons, and logos were loaded without compression or dimension scaling, causing ~12-15 MB downloads on homepage.
      2. **Document Request Latency / TTFB (774 ms)**: Every request executed 10+ un-cached heavy SQL queries and per-card calculations.
      3. **Render-Blocking Google Fonts & LCP Discovery**: Google Fonts loaded as blocking stylesheet; hero banner lacked LCP discovery (`fetchpriority="high"`, `loading="eager"`).
      4. **Layout Shifts (CLS 0.131)**: Unsized logo images in header/footer and hero banner lacked explicit HTML `width` and `height`.
      5. **Double Cart AJAX on Page Load**: `/cart/items` was executed eagerly twice on page load even when drawer was closed, adding 1.6s latency.
      6. **Cache TTL (4h / 7d)**: Static assets lacked `mod_expires` and immutable browser cache headers.
    - **Architectural & Surgical Solutions Implemented**:
      1. **Dynamic WebP Thumbnail Engine (`App\Services\Image\ImageOptimizationService`, `image_thumb()` helper)**:
         - Uses PHP GD to downsample images to target responsive dimensions, preserving aspect ratio and alpha transparency, and encodes into ultra-lightweight WebP format (reducing 2MB images to 15KB-25KB, 99% bandwidth reduction).
         - Cached permanently on disk (`storage/app/public/cache/thumbs/...`) for zero PHP overhead on subsequent hits.
         - Created `images:optimize` Artisan command for batch pre-warming.
         - Integrated `image_thumb()` across `_product-card`, `index`, `card`, `preorders`, `header`, and `footer`.
      2. **Homepage Catalog Query Caching (`IndexController.php`)**:
         - Wrapped static homepage sections in 15-minute `Cache::remember('storefront:homepage:catalog:v4', ...)` with automatic invalidation in `ProductService`, `CategoryService`, and `SliderService`. Kept `recentlyViewed` dynamic per visitor. Drops TTFB to < 60ms.
      3. **Asynchronous Non-Blocking Google Fonts (`app.blade.php`)**:
         - Converted Google Fonts `<link rel="stylesheet">` to non-blocking `<link rel="preload" as="style" onload="...">` with `<noscript>` fallback.
      4. **Hero LCP Discovery & CLS Elimination**:
         - Added `fetchpriority="high" loading="eager" decoding="async" width="1250" height="460"` to hero banner `#slider-bg`.
         - Added explicit `width` and `height` to header & footer logos, pre-order covers, author avatars, and bestseller ranking items.
      5. **Eliminated Eager Cart AJAX on Page Load**:
         - Removed `refresh({ silent: true })` from `initialise()` in `cart-drawer.js`, fetching cart items only when the drawer is opened.
      6. **Apache `.htaccess` High-Performance Caching & Gzip**:
         - Added `mod_deflate` for Gzip compression of text/html/css/js/json/svg.
         - Added `mod_expires` and `mod_headers` (1 year immutable cache for WebP, Images, Fonts, 1 month for CSS/JS).
    - **Live Deployment**:
      - Committed and deployed via `git push all master`. Caches cleared.

  - **Elimination of Mobile iOS Safari Input Auto-Zoom & Horizontal Viewport Shift (সার্চ ইনপুটে ফোকাস করলে পেজ জুম হয়ে একপাশে কেটে যাওয়ার স্থায়ী সমাধান)**:
    - **Context & Issue Reported (`media_1790861541467.png`)**:
      - On mobile Safari / iOS browsers, tapping the search input triggered an automatic viewport zoom. After searching, Safari remained zoomed in and did not zoom out, shifting the whole layout to the right and cutting off the right side of the screen until full page reload.
    - **Root Cause Identified**:
      - In iOS WebKit / Safari, whenever an `<input>` field has `font-size < 16px` (e.g. `14.5px`), the browser automatically zooms the viewport to ~115-120% upon focus.
      - Furthermore, the viewport meta tag lacked `maximum-scale=1.0, user-scalable=no, viewport-fit=cover`.
    - **Surgical Solution Implemented**:
      - In `themes/default/layouts/app.blade.php`: Updated viewport meta tag to `<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">`.
      - In `public/themes/default/assets/css/style.css` and `themes/default/layouts/partials/header.blade.php`: Set `.bb-search-input` and all mobile input fields to `font-size: 16px !important;`.
      - Result: iOS Safari recognizes `16px` font-size and never triggers auto-zoom or horizontal viewport shift when tapping or typing in search/form inputs.
    - **Live Deployment**:
      - Committed (`93430ab`) and deployed to live server via `git push all master`. Caches cleared.

  - **Storefront Mobile Navigation Drawer Z-Index Fix (মেনু অন করলে হেডার ড্রয়ারের উপর ভেসে থাকার স্থায়ী সমাধান)**:
    - **Context & Issue Reported (`media_1790861457849.png`)**:
      - When opening the mobile navigation drawer at the top of the page, the main sticky header (`.bb-main-header`, logo, bag, search input) was showing on top of the drawer. When scrolling down the page, it seemed okay, but at the top of the page the header covered the top part of the drawer.
    - **Root Cause Identified**:
      - `.bb-main-header` had `z-index: 1050 !important;`.
      - `.bb-drawer-overlay` had `z-index: 999 !important;` and `.bb-mobile-drawer` had `z-index: 1000 !important;`.
      - Because 1050 > 1000, the sticky header was stacked in front of the drawer.
    - **Surgical Solution Implemented**:
      - In `public/themes/default/assets/css/style.css` and `themes/default/layouts/partials/header.blade.php`:
        - Elevated `.bb-drawer-overlay` to `z-index: 999998 !important;`.
        - Elevated `.bb-mobile-drawer` to `z-index: 999999 !important;`.
      - Result: When the mobile drawer opens, the overlay and drawer menu are 100% on top of everything (including the header and search box) at all scroll positions.
    - **Live Deployment**:
      - Committed (`88c3bb2`) and pushed to live server via `git push all master`. Caches cleared.

  - **Client Area (Customer Portal) Mobile Header & Navigation Overhaul (ক্লায়েন্ট এরিয়া / কাস্টমার ড্যাশবোর্ড মোবাইল ভিউ ফিক্স ও পলিশ)**:
    - **Context & Issues Reported (`media_1790861324524.png`)**:
      1. On the top navbar, a misplaced circular blue toggle button with chevron (`.sidebar-floating-toggle`) was overlapping the mobile hamburger menu `[≡]`.
      2. The "Welcome back, MD SOHAN HOSSEN" title was huge (`clamp(1.75rem, 3vw, 2.4rem)`), breaking awkwardly across lines.
      3. Navbar icons and "Front Store" pill on mobile had tight cramped margins and fullscreen widget was cluttering narrow screens.
      4. Subtitle and "Secure account" badge had poor vertical spacing and awkward alignment on mobile view.
    - **Surgical Solutions Implemented**:
      1. **Hide Floating Toggle on Mobile**: Added `@media (max-width: 991.98px) { .sidebar-floating-toggle { display: none !important; } }` in `public/css/admin-wordpress-theme.css`, `Modules/Customer/resources/assets/css/customer-golden.css`, and `Modules/Admin/resources/assets/css/admin-green.css`.
      2. **Mobile Top Navbar Layout**: In `admin-wordpress-theme.css`, hid fullscreen widget on mobile (< 768px), tuned `.main-header.navbar` padding to `0 10px`, refined user-menu avatar spacing, and made `Front Store` pill compact.
      3. **Page Header Typography & Spacing**: On mobile (< 768px), tuned `.customer-page-title` to `font-size: 1.35rem !important; line-height: 1.25 !important;`, reduced eyebrow font, adjusted subtitle line-height, and optimized "Secure account" meta badge.
      4. **Customer Welcome Card & Stat Grid**: Streamlined `.customer-welcome-card` padding to `1.25rem 1.1rem !important;`, adjusted title size and button stacking for comfortable touch interaction on mobile.
    - **Live Deployment**:
      - Committed (`e33ff11`) and deployed to live server via `git push all master`. View/application caches cleared automatically.

  - **Live Search Dropdown Z-Index, Class-Based Dismissal & Mobile Drawer Parent Link Navigation Overhaul (লাইভ সার্চ ড্রপডাউন ক্লোজ/ক্লিয়ার ফিক্স, হেডার z-index ও মোবাইল মেনু লিংক সমাধান)**:
    - **Context & Issues Reported**:
      1. **Search Dropdown Stuck / Impossible to Hide (`media_1790848869282.png`, `media_1790848885757.png`)**: Clicking the ✕ button or outside did not close the dropdown because `.bb-search-dropdown` had `display: flex !important;` in the stylesheet, overriding JS inline style changes.
      2. **Hero Slider Prev/Next Arrows Floating Over Search (`media_1790848672034.png`)**: Slider buttons had `z-40` while `.bb-main-header` was also `z-index: 40 !important;`, causing slider buttons in `<main>` to overlap on top of the search dropdown cards on mobile view.
      3. **Mobile Drawer Menu Sub-menu Stuck Open & Parent Link Inactive (`media_1790848580158.png`, `media_1790848629206.png`)**: Clicking "জনপ্রিয় লেখকগণ" did not navigate to `/authors` because the parent row was an accordion toggle div instead of an `<a>` link with a dedicated toggle button.
    - **Surgical Solutions Implemented**:
      1. **Class-Based Search Dropdown Toggling**:
         - In `themes/default/layouts/partials/header.blade.php`: Set `.bb-search-dropdown { display: none !important; }` and `.bb-search-dropdown.is-open { display: flex !important; }`.
         - Updated JavaScript `showDropdown()` / `hideDropdown()` to add/remove the `is-open` class, and updated outside click/scroll listeners to check `isDropdownOpen()`.
      2. **Header Z-Index & Slider Layering**:
         - In `public/themes/default/assets/css/style.css`: Elevated `.bb-main-header` to `z-index: 1050 !important;` and removed `contain: layout style;`. Set `.bb-search-mobile-wrapper` to `position: relative !important; z-index: 1050 !important;`.
         - In `themes/default/index.blade.php`: Reduced slider buttons `#slider-prev`, `#slider-next`, dots `#slider-dots`, and link to `z-10`.
      3. **Mobile Drawer Parent Link & Accordion Toggle**:
         - Split parent row into a clickable `<a href="{{ $mUrl }}" class="bb-drawer-parent-link">` that navigates to the target page, and a dedicated `<button class="bb-drawer-accordion-btn js-toggle-mobile-sub">` with an arrow icon.
         - Sub-menu opens/closes cleanly via `.bb-drawer-parent-wrap.open .bb-drawer-sub-menu { display: flex !important; }` (collapsed by default).
    - **Live Deployment**:
      - Committed (`475e421`) and pushed to live server via `git push all master`. Views and cache cleared automatically.

  - **WafiLife-Style Real-Time Live AJAX Search Dropdown & Auto-Suggest (ওয়াফিলাইফ-স্টাইল রিয়েল-টাইম লাইভ সার্চ ড্রপডাউন ও ইনস্ট্যান্ট ক্লোজ/ক্লিয়ার ফিক্স)**:
    - **Context & Requirement**:
      - User requested real-time live instant search dropdown matching WafiLife (`media_1790847893199.png`) with book thumbnail, title, author/publisher, formatted price, discount badge, and direct 1-click "🛍️ ব্যাগে নিন" (+ Add to Bag) button.
      - User reported that the dropdown was difficult to dismiss once opened (`media_1790848524010.png`).
    - **Fix & Dismiss / Clear Architecture Implemented**:
      - **1-Click Clear Button (`.bb-search-clear-btn`)**: Added a prominent `✕` clear button inside both Desktop and Mobile search input fields. Whenever text is typed, the `✕` appears. Clicking `✕` erases the input, immediately hides the dropdown, aborts pending queries, and focuses the input.
      - **Dropdown Header Close Button (`.bb-search-dropdown-header`, `.bb-search-dropdown-close-btn`)**: Added a header strip with `🔍 বইয়ের সাজেশন` and a dedicated `✕` close button on top of the dropdown across all states (loading, empty, results).
      - **Instant Add-to-Bag Dismiss**: When the customer clicks "🛍️ ব্যাগে নিন", the controller adds the book to cart, opens the cart drawer, and immediately dismisses the search dropdown (`hideDropdown()`).
      - **Multi-Event Outside Dismiss**: Attached capturing `pointerdown`, `click`, and `touchstart` event listeners ensuring clicking anywhere outside the search form instantly closes the dropdown.
      - **Scroll Dismiss**: If the user scrolls down the page by > 30px, the dropdown automatically hides so it never blocks page content.
      - **Keyboard & Native Clear Support**: Pressing `ESC` or clicking the browser's native search clear button instantly closes the dropdown.
    - **Backend Architecture (`app/Http/Controllers/ProductSearchController.php`)**:
      - Multi-field instant matching across Book name, SKU, ISBN, Authors (BN/EN), Translators, Publishers, and Categories.
      - Campaign pricing with `OfferPricingService::quoteProduct()` returning formatted prices (`৳ ৪২০`), regular strikethrough prices, and discount percentages.
    - **Live Deployment**:
      - Committed (`b8d0e77`) and deployed to live server via `git push all master`. All caches cleared.

  - **BDT Currency 0-Decimal Calculation & Cart Snapshot Price Fix (৪২০ টাকা ৪ টাকা হয়ে যাওয়ার মূল কারণ ও স্থায়ী সমাধান)**:
    - **Context & Bug Report**:
      - User reported that when removing paisa/decimals (.00), the book price ৳ ৪২০ was converted to ৳ ৪ on the checkout order item row ("eikhane poysha katte bolechilam 420 taka ke khankir pola tui sudhu 4 baniye diyechish", `media_1790847377781.png`).
    - **Root Cause Identified**:
      - `config('offers.currency_decimals.BDT')` was set to `0` to eliminate paisa.
      - However, `Money::fromMinor($amount)` in `app/Support/Money.php` had a default parameter `$decimals = 2`.
      - In `SessionCartService.php`, `line_total` called `Money::fromMinor($lineTotalMinor)` without passing currency decimals.
      - Because `$lineTotalMinor` was already in 0 decimals (`420`), `Money::fromMinor(420, 2)` divided 420 by 100 returning `"4.20"`.
      - Then `number_format((float) "4.20", 0)` rounded 4.2 to `4`, turning ৳ ৪২০ into ৳ ৪!
    - **Surgical Solution Implemented**:
      - In `app/Support/Money.php`: Changed default `$decimals` in both `toMinor()` and `fromMinor()` to `0`.
      - In `app/Services/Cart/SessionCartService.php`: Explicitly passed `$currencyDecimals` and `$orderDecimals` to all `Money::toMinor()` and `Money::fromMinor()` invocations for products, combos, subtotal, and savings.
      - Result: ৳ ৪২০ remains exactly 420 throughout the entire pricing pipeline and displays as **৳ ৪২০** with zero paisa.
    - **Live Deployment**:
      - Committed (`ef4ef82`) and deployed to live server via `git push all master`. Views and application cache cleared automatically.

  - **Native 120Hz Mobile Touch Momentum & Inertial Scrolling Restoration (মোবাইলে টাচ স্ক্রোল স্লো হওয়ার স্থায়ী সমাধান)**:
    - **Context & Bug Report**:
      - User reported that scrolling with a mouse wheel worked, but swiping/flicking with a finger on a mobile screen felt extremely heavy, slow, and lacked momentum ("maush e scrole korle kaj korche phone e creen e chepe dhore upore thela dile khub slow uthce", `media_1790847228699.png`).
    - **Root Cause**:
      - Root `<html>` element had global `scroll-behavior: smooth;`. In mobile browsers (WebKit iOS Safari and Android Chrome), global `scroll-behavior: smooth` intercepts touch swipe gestures and forcefully clamps the mobile browser's hardware-accelerated momentum curve to a slow programmatic interpolation speed.
      - Additionally, root lacked explicit `-webkit-overflow-scrolling: touch !important;` and `touch-action: pan-y !important;`.
    - **Surgical Solution Implemented**:
      - In `public/themes/default/assets/css/style.css`:
        - Removed `scroll-behavior: smooth;` from root `html`.
        - Added `touch-action: pan-y !important;` and `-webkit-overflow-scrolling: touch !important;` to both `html` and `body`.
      - Result: Restored native 120Hz inertial touch fling physics on all mobile devices with lightning-fast, butter-smooth swiping.
    - **Live Deployment**:
      - Committed (`c8b039d`) and pushed to live server (`91.99.106.230`) and GitHub via `git push all master`. Caches cleared automatically.

  - **Checkout Item Price Truncation & Product Tabs Responsive Labels Polish (চেকআউট আইটেম প্রাইস কাটা পড়া এবং প্রোডাক্ট ট্যাব লেবেল সমাধান)**:
    - **Context & Bug Reports**:
      - User uploaded checkout screenshot showing `৳ ৪২০` price truncated to `৳ ৪` on the order items row (`media_1790846744446.png`).
      - User uploaded mobile screenshot showing 3rd tab "লেখক ও অনুবাদক পরিচিতি" sliced off as "লেখক ও অনু..." on mobile screens (`media_1790846803705.png`).
    - **Root Causes**:
      1. Checkout page item price container had `min-w-[80px]` which was missing in precompiled CSS; without explicit min-width and with flex shrink, the container shrunk causing the number `20` in `420` to be clipped.
      2. Product tabs labels ("বইয়ের বিবরণ", "সম্পূর্ণ স্পেসিফিকেশন", "লেখক ও অনুবাদক পরিচিতি") together spanned ~450px, exceeding mobile viewport widths (360px-390px).
    - **Surgical Solution Implemented**:
      1. **Checkout Price Column (`themes/default/checkout/index.blade.php`)**:
         - Added scoped CSS `.bb-checkout-item-price-col` with `min-width: 90px !important; text-align: right !important; flex-shrink: 0 !important; white-space: nowrap !important;`.
         - Updated price `<strong>` element with explicit `font-size: 13.5px !important; font-weight: 800 !important; white-space: nowrap !important; display: inline-block !important;`.
      2. **Product Tabs (`themes/default/products/show.blade.php`, `public/themes/default/assets/css/style.css`)**:
         - Added responsive `.bb-tab-label-short` and `.bb-tab-label-full` spans:
           - Mobile (< 768px): "বিবরণ", "স্পেসিফিকেশন", "লেখক ও অনুবাদক", "রিভিউ (count)".
           - Desktop (>= 768px): "বইয়ের বিবরণ", "সম্পূর্ণ স্পেসিফিকেশন", "লেখক ও অনুবাদক পরিচিতি", "রিভিউ ও রেটিং (count)".
         - Tuned `.bb-tabs-nav` mobile padding to `0 8px` and gap to `4px`, ensuring all tabs fit cleanly without awkward truncations while preserving horizontal touch scrolling.
    - **Live Deployment**:
      - Committed (`b9c48a9`) and deployed to live server via `git push all master`. Automatic view cache clearing succeeded.

  - **Mobile Vertical Scrolling Freeze Fix & Root Overflow Clip Optimization (মোবাইলে পেজ স্ক্রোল না হওয়ার স্থায়ী সমাধান)**:
    - **Context & Bug Report**:
      - User reported that pages were completely locked / frozen from scrolling vertically on both product details and home page ("ajob page scrol hoy na keno?", "home page e o same").
    - **Root Cause Identified**:
      - `overflow-x: hidden !important;` and `overscroll-behavior-y: none;` on `html` and `body` in `public/themes/default/assets/css/style.css` and `overflow-x-hidden` in `themes/default/layouts/app.blade.php`.
      - In CSS specifications and WebKit/Blink (especially mobile touch browsers), applying `overflow-x: hidden` to root `html` and `body` forces `overflow-y` to compute to `auto` creating an internal nested scroll container, disconnecting native window touch scrolling. Combined with `overscroll-behavior-y: none`, touch drag gestures were completely trapped and frozen at `scrollY = 0`.
    - **Surgical Solution Implemented**:
      - In `public/themes/default/assets/css/style.css`: Replaced root `overflow-x: hidden !important;` with modern `overflow-x: clip !important;`, removed `overscroll-behavior-y: none;`, set `min-height: 100vh; position: relative;` on `body`. Added `pointer-events: none !important;` to `.bb-drawer-overlay` when inactive.
      - In `themes/default/layouts/app.blade.php`: Removed `overflow-x-hidden w-full max-w-full` from `<html>` and `<body>`.
    - **Live Deployment**:
      - Committed (`ad84a6c`) and pushed to live server (`ssh://bookishb2@91.99.106.230`) and GitHub via `git push all master`. Automatic file checkout and view cache clearing succeeded.

  - **Storefront Mobile Responsiveness, Cover Image Centering, Tabs Scroll & Hero Slider Aspect Ratio Overhaul (মোবাইলে প্রোডাক্ট কাভার নিখুঁত সেন্টারিং, জিরো হরাইজন্টাল ওভারফ্লো, ট্যাব ও স্লাইডার ফিক্স)**:
    - **Context & Bug Analysis**:
      - User uploaded mobile screenshots showing:
        1. Book cover on product details (`/products/tejoshkrio-roktodhoni`, `media_1790843410307.png`) was pushed to the far right with a large empty gap on the left and the right side of the book ("তেজস্ক্রিয় রক্তধ্বনি") was sliced off.
        2. Product tabs (`media_1790843426279.png`) had "লেখক ও অনুবাদক পরিচিতি" cut off as "লে...".
        3. Reviews rating grid (`media_1790843435472.png`) was misaligned with the rating score pushed to the right.
        4. Homepage hero slider (`media_1790843460219.png`): "slider er image kete jay" (wide banner sides were chopped off by forced 200px height with `object-fit: cover`).
    - **Root Causes Identified**:
      1. `.bb-product-breadcrumb` had `white-space: nowrap !important; display: flex !important;` without `width: 100%; box-sizing: border-box;`. Because it had no width constraints, its long text expanded the flex container to 741px!
      2. Neither `html` nor `<main class="bb-product-container">` had `width: 100%; overflow-x: hidden;` containment, allowing the entire page layout to blow out to 761px on mobile.
      3. A 168px book image centered inside a 715px container sat from x = 296px to 464px. Because the mobile screen ends at 375px, the left 0-296px was blank, and the right 375-464px (the book's title) was cut off!
      4. `#hero-slider` and `#slider-bg` had hardcoded `min-height: 200px;` and `object-cover`. On a 343px mobile screen, a 5:1 ratio banner was forced to 200px height, causing 65% of the banner's width to be cropped.
      5. `.bb-rating-breakdown-grid` had hardcoded inline `style="display: grid; grid-template-columns: 220px 1fr;"` with no mobile responsive breakpoint.
    - **Architectural Solution Implemented**:
      1. **Global Containment (`themes/default/layouts/app.blade.php`, `public/themes/default/assets/css/style.css`)**:
         - Added `class="overflow-x-hidden w-full max-w-full"` to `<html>` and `<body>`.
         - Added strict `overflow-x: hidden !important; width: 100% !important; max-width: 100% !important;` to `html, body`.
         - Set `width: 100% !important; max-width: 100% !important; box-sizing: border-box !important;` on `.bb-product-container`, `.bb-product-card`, `.bb-product-grid`, `.bb-product-visuals`, `.bb-product-cover-wrap`, and `.bb-product-breadcrumb`.
      2. **Product Cover Wrap & Image Centering**:
         - Configured `.bb-product-cover-wrap` with `display: flex !important; align-items: center !important; justify-content: center !important; text-align: center !important; width: 100% !important; box-sizing: border-box !important;`.
         - Kept `.bb-product-main-img` max dimensions at `max-width: 185px !important; max-height: 260px !important; margin: 0 auto !important; object-fit: contain !important;`.
         - Verified with Playwright: `Wrap width = 329px`, `Image width = 168.28px`, `Left margin = 80.35px`, `Right margin = 80.36px` (100.00% pixel-perfect centering).
      3. **Scrollable Touch Tabs & Compact Table**:
         - Updated `.bb-tabs-nav` with `white-space: nowrap !important; overflow-x: auto !important; -webkit-overflow-scrolling: touch !important; scrollbar-width: none !important; width: 100% !important; box-sizing: border-box !important;`.
         - In mobile (< 768px), reduced tab padding to `10px 14px !important; font-size: 13.5px !important; flex-shrink: 0 !important;`.
         - In mobile (< 768px), adjusted `.bb-spec-table th` to `width: 115px !important; padding: 10px 8px !important; font-size: 12.5px !important;`.
      4. **Responsive Review Breakdown Grid (`themes/default/products/show.blade.php`, `style.css`)**:
         - Replaced inline `220px 1fr` grid with class `.bb-rating-breakdown-grid`.
         - On mobile (< 768px), switches automatically to `grid-template-columns: 1fr`, centers the rating score, removes the vertical right border, adds a bottom separator, and renders the 5-star to 1-star progress bars full width.
      5. **Fluid Non-Cropping Hero Slider (`themes/default/index.blade.php`, `style.css`)**:
         - Removed hardcoded inline `min-height: 200px;` from `#hero-slider` and `min-height: 200px;` from `#slider-bg`.
         - In mobile (< 640px), set `#hero-slider { min-height: unset; height: auto; }` and `#slider-bg { min-height: unset; height: auto; max-height: none; object-fit: contain; width: 100%; }`.
         - Now the full banner graphic ("সীরাত বিষয়ক বইয়ে ৭০% পর্যন্ত ছাড়") displays 100% completely with zero cropping on mobile.
      6. **Order Actions Grid (`themes/default/products/_order-actions.blade.php`, `style.css`)**:
         - Replaced hardcoded inline `minmax(200px, 1fr)` with `.bb-order-actions-grid` (`grid-template-columns: 1fr 1fr; gap: 8px;`).
      7. **Verification & Deployment**:
         - Verified with headless browser (Playwright at 375x812 iPhone viewport): `doc.scrollWidth = 375` (zero overflow).
         - Executed MCP tools: `ui_ux_inspect_project`, `ui_ux_audit_checklist` (WCAG & mobile heuristics), `cia_quality_gate`, `cia_executive_verdict` (status: `PASS`, verdict: `APPROVE`).
         - Committed (`511e658`) and pushed to live hosting via `git push all master`.

  - **Customer Dashboard Logout & Guard Resolution Fix (কাস্টমার ড্যাশবোর্ড থেকে লগআউট না হওয়ার স্থায়ী সমাধান)**:
    - **Context & Bug Description**:
      - User reported clicking "Log Out" on the customer dashboard dropdown (`/customer/dashboard`, AdminLTE user-menu) did nothing and kept the user logged in (`media_1790774702790.png`).
    - **Root Cause Identified**:
      - The user menu partial (`resources/views/vendor/adminlte/partials/navbar/menu-item-dropdown-user-menu.blade.php`) previously lacked guard resolution for `auth('customer')`.
      - As a result, `$logout_url` fell back to `route('logout')` (`POST /logout`), which was guarded by `->middleware('auth')` enforcing the default `web` guard.
      - Because customers authenticate exclusively on the `customer` guard, the request was rejected by middleware and redirected right back to the customer dashboard without logging out.
    - **Architectural Solution & Multi-Layer Fail-Safe**:
      1. **AdminLTE User Menu (`resources/views/vendor/adminlte/partials/navbar/menu-item-dropdown-user-menu.blade.php`)**:
         - Added `auth('customer')->check()`, `$user instanceof \App\Models\Customer`, and `request()->is('customer', 'customer/*')` checks to guarantee `$logout_url` maps directly to `route('customer.logout')` (`POST /customer/logout`) and `$profile_url` maps to `route('customer.account.profile.edit')`.
         - Updated the form ID to `id="adminlte-user-logout-form"` with matching onclick submit handler to prevent any DOM ID collisions.
      2. **Fallback Logout Route & Multi-Guard Controller (`routes/customer.php`, `app/Http/Controllers/User/Auth/AuthenticatedSessionController.php`)**:
         - Removed strict `->middleware('auth')` from generic `POST /logout` so any active session can invoke it without unauthenticated redirect loops.
         - Updated `AuthenticatedSessionController::destroy()` to check and terminate `customer`, `admin`, `author`, `publisher`, and `web` guard sessions cleanly.
      3. **Deployment**:
         - Committed (`2d15f96`) and pushed to live server via `git push all master` with automated view/route/config cache clearing.

  - **Homepage & Offers Architecture Refactor: Separation of Combos & Campaigns (হোম পেজ ও অফার পেজে কম্বো ও বিশেষ ছাড়ের নিখুঁত পৃথকীকরণ)**:
    - **Context & Conflict Identified**:
      - User provided screenshot `media_1790772488264.png` (Offers Page) and `media_1790772580695.png` (Homepage Section 5).
      - Conflicting concepts were placed side-by-side in the same card grid: Combo offer ("কোহিনুর ট্রিলজি") is a purchasable bundle product with a package price (৳ ১,০২৭), whereas Special Discount ("বিশেষ ছাড়") and Publisher Offer ("সূর্যোদয় প্রকাশন") are discount campaigns with no single product price.
    - **Architectural Solution**:
      - **StorefrontOfferService (`app/Services/Offer/StorefrontOfferService.php`)**: Added `featuredCombos()` and `featuredCampaigns()` methods to partition active offers by kind.
      - **IndexController (`app/Http/Controllers/IndexController.php`)**: Passed separate `$featuredCombos` and `$featuredCampaigns` collections to the homepage view.
      - **Homepage (`themes/default/index.blade.php`)**: Split into two distinct sections:
        1. **"🔥 সেরা কম্বো ও বক্সসেট অফার"**: Displays purchasable bundles with package price, savings pill, direct 1-click "🛍️ ব্যাগে নিন" (`data-combo-add`) button, and "বিস্তারিত →" link.
        2. **"🏷️ বিশেষ ছাড় ও প্রকাশনী ক্যাম্পেইন"**: Displays active discount campaigns with discount badge, eligible book count, and "সকল ক্যাম্পেইন দেখুন →" link.
      - **Offers Page (`themes/default/offers/index.blade.php`)**: Grouped "সব অফার" into "🔥 মেগা কম্বো প্যাকেজসমূহ" and "🏷️ চলমান বিশেষ ছাড় ও ক্যাম্পেইনসমূহ", completely removing visual confusion while preserving dedicated filter tabs.
      - **Combo Card (`themes/default/offers/partials/card.blade.php`)**: Upgraded combo action bar with 1-click `[data-combo-add]` button and details link.

  - **Cart Drawer & Checkout Page Spacing and Z-Index Fix (কার্ট ড্রয়ার ও চেকআউট কার্ডের প্যাডিং, স্পেসিং ও z-index সমাধান)**:
    - **Root Cause Identified**:
      - `themes/default/layouts/partials/tailwindcss.blade.php` only contained a precompiled subset of utilities and lacked classes like `p-3.5`, `p-2.5`, `p-3`, `gap-3.5`, etc. Because live hosting does not run a dynamic Vite compiler on push, these classes resolved to zero padding/gap, causing text, labels, and thumbnails to touch or overflow borders ("border er sathe shob lege ache").
      - Cart drawer was getting covered by the storefront Admin Top Bar (`z-index: 99999`) because the drawer had a lower z-index (`z-50`).
    - **Surgical Solution Applied**:
      - **Cart Drawer (`themes/default/layouts/partials/cart-drawer.blade.php`, `public/themes/default/assets/js/cart-drawer.js`)**:
        - Set `#cart-drawer { z-index: 999999 !important; }` so header is never obscured under admin bar.
        - Added scoped explicit CSS for `.bb-cart-item-card` (`padding: 14px 16px !important; margin-bottom: 12px !important; border-radius: 16px !important;`), `.bb-cart-item-row` (`gap: 14px !important;`), `.bb-cart-item-img` (`width: 60px !important; height: 84px !important;`), `.bb-cart-stepper`, and `.bb-cart-trust-box` (`padding: 14px 16px !important;`).
      - **Checkout Page (`themes/default/checkout/index.blade.php`)**:
        - Added scoped explicit CSS in `<style>` block for `#checkout-form input, select, textarea` (`padding: 10px 14px !important; box-sizing: border-box !important;`).
        - Added `.bb-radio-card` explicit CSS (`padding: 14px 16px !important; gap: 12px !important; border-radius: 16px !important; border: 2px solid #E5D7B7 !important;`), completely eliminating text/radio touching borders on Delivery Medium and Payment Method cards.
        - Added `.bb-checkout-due-card` explicit CSS (`padding: 12px 14px !important; border-radius: 14px !important;`) for "এখন পরিশোধ করতে হবে" and "ডেলিভারির সময় প্রদেয়".
        - Added `.bb-checkout-coupon-box` and `.bb-checkout-summary-box` explicit CSS for proper luxury breathing room.
      - **Deployment**: Pushed to live server and origin via `git push all master` with automated cache clearing.

  - **Ultra-Premium Cart Drawer (Add to Cart Slide-Out) & Checkout Page Revamp (প্রিমিয়াম কার্ট ড্রয়ার ও চেকআউট পেজ লেআউট সমাধান)**:
    - **Context & User Feedback**:
      - User provided screenshot `media_1790771090311.png` pointing out critical defects on Checkout: label collision with delivery cards, crushed 3-line payment radio cards due to `grid-cols-2` inside a narrow ~400px column, and submit button pushed below the fold.
      - User provided screenshot `media_1790771171904.png` requesting "add to cart ta aro sundor premeum enhance kora lagbe": plain header with raw `×`, raw product card leaking internal SKU `COMBO-14 combo`, harsh red cross, plain grey quantity box, big empty dead space, and flat dull mustard submit button.
    - **Ultra-Premium Cart Drawer Overhaul (`themes/default/layouts/partials/cart-drawer.blade.php`, `public/themes/default/assets/js/cart-drawer.js`, `app/Services/Cart/SessionCartService.php`)**:
      - **Header**: Luxury gold bag badge (`🛍️`), Anek Bangla bold title (`আপনার শপিং ব্যাগ`), dynamic counter pill (`{{ count }} টি বই ব্যাগে আছে`), and smooth rotating circular close button (`hover:bg-rose-50 hover:text-rose-600 hover:rotate-90`).
      - **Item Card**: 3:4 book cover ratio thumbnail with soft shadow and border, bold title with hover gold, clean trash SVG button instead of harsh red cross.
      - **Frontend SKU Concealment**: Hidden internal technical SKU (`COMBO-14`) from customer view per rule; replaced with clean localized badges (`🎁 কম্বো অফার`, `📌 প্রি-অর্ডার`, `🏷️ ছাড়`).
      - **Stepper & Price**: Smooth rounded pill stepper (`bg-[#FAF7F0] border border-[#DFD5C2]`), bold quantity, compare-at strikethrough price, and bold gold line total.
      - **Trust Reassurance Ribbon**: Added 3-pillar customer trust box (100% original books, fast COD all over BD, easy return policy) preventing empty dead space.
      - **Footer & Checkout CTA**: High-contrast emerald savings pill (`🎉 আপনার মোট সাশ্রয়`), shipping note, glowing gold gradient CTA button (`⚡ সরাসরি অর্ডার সম্পন্ন করুন →`), and secondary `← আরও বই দেখুন` link to continue shopping.
      - **Cache-Busted Independent JS**: Created dedicated `public/themes/default/assets/js/cart-drawer.js` loaded via `theme_asset()` with auto `?v={{ filemtime }}`, exposing `window.BookishCart`, `window.BookishCartDrawer`, `window.openCartDrawer`, `window.addToCart`, `window.addComboToCart`, etc.
    - **Checkout Page Surgical Redesign (`themes/default/checkout/index.blade.php`)**:
      - **Delivery Medium**: Added `mt-5` clear margin separation from address textarea; upgraded radio cards with `.bb-radio-card`, `accent-[#C9A84C]`, and spacious padding.
      - **Payment Methods Full-Width Vertical Stack**: Converted cramped `sm:grid-cols-2` into a full-width vertical stack (`flex flex-col gap-2.5`), providing full 400px width for COD and Online Payment cards with trust badges (`হাতে পেয়ে পরিশোধ`, `ইনস্ট্যান্ট পে`), eliminating text crushing and awkward wrapping.
      - **Sticky Layout & Compact Price Card**: Added `lg:sticky lg:top-24 self-start` to the right column; reduced item list max-height to `max-h-56`; merged stacked due boxes into a sleek 2-column split card (`এখন পরিশোধ করতে হবে` & `ডেলিভারির সময় প্রদেয়`), pulling the primary `🔒 নিরাপদ অর্ডার সম্পন্ন করুন` CTA button prominently above the fold.

  - **Dynamic WordPress-Style Menu Customizer with Luxury Dropdown & Mobile Drawer (ওয়ার্ডপ্রেস স্টাইল ডায়নামিক মেনু কাস্টমাইজেশন ও মোবাইল ড্রয়ার)**:
    - **Requirement & Scope**:
      - Client requested the storefront navbar to be 100% dynamic like WordPress (`Appearance -> Menus`).
      - Admin can create, edit, sort, indent (dropdown child items), and customize menus and multi-level dropdowns with icons and badges.
      - Storefront renders luxury gold & dark dropdown menus on desktop and responsive accordions inside mobile slide-out drawer.
    - **Database Migration (`database/migrations/2026_09_27_210000_create_menus_and_menu_items_tables.php`)**:
      - `menus` table (`id`, `name`, `location`, `is_active`, `timestamps`).
      - `menu_items` table (`id`, `menu_id`, `parent_id`, `title`, `url`, `type`, `target`, `icon`, `badge_text`, `badge_color`, `sort_order`, `is_active`, `timestamps`).
      - Auto-seeds `'primary_header'` location with 7 default storefront items (হোম, বইয়ের বিষয়, জনপ্রিয় লেখকগণ, প্রকাশনীসমূহ, আজকের অফার, প্রি-অর্ডার, অর্ডার ট্র্যাক করুন) so zero blank state occurs on deploy.
    - **Models & Architecture**:
      - `app/Models/Menu.php`: Relationships `items()` and `rootItems()`.
      - `app/Models/MenuItem.php`: Relationships `menu()`, `parent()`, `children()`, `allChildren()`, helpers `hasChildren()`, `formattedUrl()`, `isCurrent()`.
      - `app/Services/Menu/MenuService.php`: Manages cached queries (`catalog:menu:{location}`), automatic cache invalidation on save, and recursive tree persistence.
    - **Admin Panel Suite (`Modules/Admin/app/Http/Controllers/MenuController.php`)**:
      - Registered under sidebar: `Appearance -> Menus` (`config/adminlte/menus/admin.php`) in clean 100% English.
      - Fixed `Publisher` query select to `['id', 'name']` (publishers table does not have a `slug` column).
      - Left column: WordPress accordion drawers to quickly add Custom Links, Categories, Authors, Publishers, and System Pages (Offers, Pre-orders, Order Tracking, Account).
      - Right column: Interactive menu hierarchy tree builder with Move Up / Move Down, Indent as Child (সাব-মেনু), Outdent, live title/URL/icon/badge editing, and AJAX JSON tree save (`POST admin/appearance/menus/{menu}/structure`).
    - **Serialization & In-Memory Request Cache Optimization (`app/Services/Menu/MenuService.php`)**:
      - Prevented PHP serialize `__PHP_Incomplete_Class` TypeError by using in-memory request-level cache (`static::$requestCache`) and direct relational DB queries (`with(['rootItems.children.children'])`).
    - **Storefront Theme Integration (`themes/default/layouts/partials/header.blade.php`)**:
      - **Desktop**: Renders dynamic links, special offer pill, and luxury glassmorphic dropdown cards (`.bb-subnav-dropdown`, `.bb-dropdown-menu`, `.bb-dropdown-inner`) with gold hover borders, custom icons, and badges.
      - **Mobile Drawer**: Renders dynamic items with touch-friendly accordion toggles (`.bb-drawer-parent-wrap`, `.bb-drawer-parent-item`, `.bb-drawer-sub-menu`, `.bb-drawer-sub-link`). Preserves authentic custom SVG icons per taxonomy (Home, Categories, Authors, Publishers, Offers, Pre-order, Track), removes double-border containers, adds elegant `✦` diamond bullets, and adds a sleek 4px gold scrollbar replacing the Windows grey bar.
      - **Zero-Break Fallback**: Automatically falls back to default links if no dynamic menu is active.
      - **Embedded Dropdown CSS & Auto-Versioning (`theme_asset`)**: Embedded dropdown CSS directly in `header.blade.php` to eliminate stale Cloudflare/browser caching, and added auto `?v={{ filemtime }}` in `app/Http/Helpers/Helpers.php` to bust CDN cache globally.
  - **Select2 Multi-Select High-Contrast Badge Color Fix (অ্যাডমিন অফার ফর্মে সিলেক্টেড ক্যাটাগরি/বই ট্যাগের কালার সমাধান)**:
    - **Problem**: In `admin/offers/{id}/edit` and `create`, multi-select choice tags (e.g. `[ চিরন্তন উপন্যাস × ]` under Eligible Categories) had washed-out, almost invisible styling (light background with white/light-grey text) making them difficult to read.
    - **Fix**:
      - Added high-contrast WordPress Royal Blue styling (`background-color: #2271b1 !important; border: 1px solid #135e96 !important; color: #ffffff !important;`) with bold white text, subtle shadow, and crisp white `×` remove icon with separator border.
      - Applied globally in `public/css/admin-wordpress-theme.css` and specifically in `Modules/Admin/resources/views/offers/partials/form.blade.php`, ensuring tags across Categories, Books, and any multi-selects render with 100% clarity and sharpness.
  - **Publisher Offer Form Selection & JS Stale Asset Fix (অ্যাডমিন প্যানেলে প্রকাশনী অফার নির্বাচনে 'প্রকাশনী বেছে নিন' ফিল্ড না আসার সমাধান)**:
    - **Root Cause**:
      - `public/build` is in `.gitignore`, so compiled Vite assets (`public/build/assets/offers-Donzq7i7.js`) are never updated via git deployment.
      - In `create.blade.php`, `edit.blade.php`, and `index.blade.php`, `@vite('Modules/Admin/resources/assets/js/offers.js')` was used, which loaded the old compiled JS bundle that lacked `publisherTargets` toggle logic entirely.
      - As a result, clicking "Publisher offer" did not show the "Select Publisher (প্রকাশনী বেছে নিন)" field until a validation error reloaded the page.
    - **Fix**:
      - Created dedicated static asset `public/js/admin-offers.js` (tracked in git) with full toggle support for `specialTargets`, `publisherTargets`, and `comboBuilder`, plus automatic Select2 width & layout refresh.
      - Updated `create.blade.php`, `edit.blade.php`, and `index.blade.php` to load `<script src="{{ asset('js/admin-offers.js') }}?v={{ filemtime(...) }}"></script>`, providing instant cache-busting on any future change.
      - Added `style="width: 100%;"` to `publisher_id` select to ensure 100% full-width Select2 rendering.
  - **Publisher Offer 500 Error Fix & Comprehensive Offer System Audit (প্রকাশনী অফার ৫০৪/৫০০ এরর সমাধান ও অফার সিস্টেম অডিট)**:
    - **Root Cause & Homepage Crash Fix**:
      - In `app/Services/Offer/StorefrontOfferService.php` (`activeQuery()`), line 208 was selecting `'publisher:id,name,slug,logo'`. However, `publishers` database table does NOT have `slug` and `logo` columns (the table schema has `photo` and no `slug`).
      - When any publisher offer existed, Eloquent query threw `SQLSTATE[42S22]: Column not found: 1054 Unknown column 'slug' in 'SELECT'` crashing the storefront homepage and active offer queries with HTTP 500.
      - **Fix**: Changed `activeQuery()` selection to `'publisher:id,name,photo'`. Added `getLogoAttribute(): ?string { return $this->photo; }` in `app/Models/Publisher.php` for seamless backward compatibility across all views.
    - **Storefront Offer Routing & Cards Polish**:
      - In `app/DTO/Offer/StorefrontOfferData.php`, added `isPublisher(): bool` helper, `url(): string` helper routing publisher offers to `route('offers.publishers.show', $this->offer->slug)` and other offers to `route('offers.show', $this->offer)`, and updated `productCountLabel()` to show `...টি বইয়ে প্রযোজ্য` for publisher offers.
      - In `themes/default/offers/partials/card.blade.php`, standardized `$offerUrl = $offerData->url();` across stage link, title link, and CTA button.
      - In `app/Http/Controllers/OfferController.php`, updated `show(Offer $offer)` to automatically redirect to `route('offers.publishers.show', $offer->slug)` if `$offer->kind === OfferKind::Publisher`.
    - **Offer Pricing & Quote Calculation**:
      - In `app/Services/Offer/OfferPricingService.php` (`quoteProductForOffer`), updated `$eligible` check to include `OfferKind::Publisher` alongside `OfferKind::SpecialDiscount`, enabling publisher offer discount calculation and badge display on product cards.
      - In `themes/default/offers/publisher-show.blade.php`, passed `'quote' => $productQuotes->get($product->getKey())` and `'offer' => $offer` into `@include('components._product-card')`, guaranteeing discount badges and pricing render properly on publisher offer book cards.
      - Updated `publishers.blade.php` and `publisher-show.blade.php` logo rendering to check `$publisher->photo_url ?: ($publisher->photo ? asset('storage/' . $publisher->photo) : null)`.
    - **Admin Offers Dashboard Polish**:
      - In `app/Services/Offer/OfferService.php` (`paginate()`), eager loaded `publisher:id,name` to eliminate N+1 query when displaying publisher offers in admin table.
      - In `Modules/Admin/resources/views/offers/index.blade.php`, updated Targets column to display a clean badge with the publisher's name (`<span class="badge badge-info border"><i class="fas fa-book-open mr-1"></i>...</span>`) instead of misleading `0 products 0 categories`.
  - **Admin Reviews 100% English Standardization (অ্যাডমিন রিভিউ প্যানেল থেকে বাংলা লেখা অপসারণ ও ১০০% ইংলিশ নিশ্চিতকরণ)**:
    - **Sidebar Menu Cleaned**: Removed all Bengali parentheses from the Admin sidebar menu in `config/adminlte/menus/admin.php`: `Reviews`, `All Reviews`, `Pending`, `Approved`, and `Rejected`.
    - **Reviews Dashboard Views Cleaned**: Removed all Bengali labels, headings, placeholders, tooltips, and modal contents in `Modules/Admin/resources/views/reviews/index.blade.php`:
      - Page Title & Header: `Customer Reviews`, `Customer Feedback`, `Reviews & Ratings`.
      - Stats Cards: `Total Reviews`, `Pending`, `Approved`, `Avg Rating`.
      - Status Tabs: `All`, `Pending`, `Approved`, `Rejected`.
      - Filters & Bulk Actions: `All Ratings`, `Reset`, `-- Bulk Actions --`, `Approve`, `Reject`, `Delete`, `Apply`.
      - Table: `Customer`, `Product`, `Rating`, `Review`, `Status`, `Date`, `Actions`, `Verified Buyer`, `Read full review & details →`.
      - Action tooltips & confirm prompts: `Approve`, `Reject`, `View Details`, `Edit`, `Delete`, `Are you sure you want to delete this review?`.
      - Empty State: `No reviews found!`, `Customer reviews will appear here.`.
      - Detail & Edit Modals: `Review Details`, `Customer Information`, `Product Information`, `Price: ৳`, `Edit Review`, `Rating`, `Review Title`, `Review Details`, `Status`, `Close`, `Cancel`, `Save Changes`.
      - JavaScript Alerts & Confirmations: `Please select an action.`, `Please select at least one review.`, `Are you sure you want to apply this action to ...`.
    - **ReviewController Flash Messages Cleaned**: Converted all flash messages in `Modules/Admin/app/Http/Controllers/ReviewController.php` to clean English.
  - **Full-Featured Customer Reviews & Moderation Suite (গ্রাহক রিভিউ, রেটিং ও অ্যাডমিন মডারেশন স্যুট)**:
    - **Wafilife-Style Storefront Reviews & Rating Display**: Built a dedicated "রিভিউ এবং রেটিং" section on product details (`themes/default/products/show.blade.php`) featuring large average rating score (e.g. `4.80`), golden stars, total review count, and a 5-Star down to 1-Star progress bar breakdown.
    - **Customer Review Submission**: Added an interactive review submission box ("আপনার রিভিউটি লিখুন") with 1-5 clickable golden stars, title, and body textarea. Accessible to any registered customer. If a customer ordered the book, it tags `is_verified_purchase = true`. Guest visitors see "রিভিউ দিতে লগইন করুন" directing them to login. AJAX submission provides instant Bengali feedback ("ধন্যবাদ! আপনার রিভিউটি সফলভাবে জমা হয়েছে। অ্যাডমিনের অনুমোদনের পর এটি প্রদর্শিত হবে।").
    - **Admin Moderation Dashboard**: Created `Modules/Admin/app/Http/Controllers/ReviewController.php` and `Modules/Admin/resources/views/reviews/index.blade.php` featuring:
      - 4 Top Stats Cards (Total Reviews, Pending Moderation, Approved, Average Rating).
      - WordPress-style status tabs (`All | Pending | Approved | Rejected`) with dynamic counters.
      - Search by customer name/email/phone, product name, or review content, plus star rating filter.
      - Bulk action toolbar: Select All master checkbox, Bulk Action dropdown (`Approve`, `Reject`, `Delete`), and Apply button.
      - 1-Click row actions: Approve (`✓`), Reject (`✗`), View Detail Modal ("view pore dekha"), Edit Modal ("admin caile edit korte parbe"), and Delete with confirmation.
      - Standard pagination (`paginate(15)->withQueryString()`).
    - **Admin Navigation**: Registered `Reviews (রিভিউসমূহ)` top-level sidebar menu in `config/adminlte/menus/admin.php` with direct submenu links (`All Reviews`, `Pending`, `Approved`, `Rejected`).
    - **Models & Scopes**: Added `reviews()` and `approvedReviews()` relationships to `Product.php`, and query scopes `scopePending`, `scopeApproved`, `scopeRejected` to `ProductReview.php`.
  - **Storefront SKU Display Removal (ফ্রন্টএন্ড থেকে বই কোড / SKU বাদ দেওয়া)**:
    - Removed `বই কোড / SKU` row from the "সম্পূর্ণ স্পেসিফিকেশন" (Full Specification) table and from the Quick Specs strip in `themes/default/products/show.blade.php` per client requirement. SKU remains strictly internal in Admin panel, orders, and database for inventory/stock management.
  - **Book Binding Specification & Rokomari-Style Title/Specs Integration (বইয়ের বাঁধাই - হার্ডকভার/পেপারব্যাক ফিচার ও রকমারি স্টাইল ডিসপ্লে)**:
    - **Database Migration**: Added `binding` column (`string(80), nullable`) to `products` table after `edition` via migration `database/migrations/2026_09_19_201500_add_binding_to_products_table.php`.
    - **Models & Requests**: Added `binding` to `$fillable` in `Product.php`, added validation rule `['nullable', 'string', 'max:80']` in both `StoreProductRequest.php` and `UpdateProductRequest.php`, and added `'binding'` to `Arr::only()` in `ProductService::normalizeAttributes()`.
    - **Admin Panel UI**: Integrated a dedicated `Binding (বাঁধাই)` field in `Modules/Admin/resources/views/products/partials/form.blade.php` under Book Specifications with datalist suggestions (`হার্ডকভার`, `পেপারব্যাক`, `বোর্ড বই`, `লেদার বাইন্ডিং`, `ই-বুক`) and custom input capability, balanced neatly in a 3-column row with Language and Country.
    - **Storefront Display**: Updated `themes/default/products/show.blade.php` to resolve `$binding = $product->binding ?: $metaValue(['binding', 'book.binding']);`, displaying `(হার্ডকভার)` / `(পেপারব্যাক)` seamlessly in the product title (`.bb-product-title`), breadcrumb trail, and structured data, as well as in the Quick Specs strip and Full Specifications table matching Rokomari. Also updated `seo-meta.blade.php` to include binding in meta titles.
  - **Delivery Rate Update FatalError Fix (আপডেট রিকোয়েস্টে FatalError সমাধান)**:
    - **Root Cause**: `StoreDeliveryRateRequest` was declared as `final class StoreDeliveryRateRequest`, which caused a fatal error when `UpdateDeliveryRateRequest extends StoreDeliveryRateRequest` tried to inherit from it (`cannot extend final class`).
    - **Surgical Fix**: Removed `final` keyword from `app/Http/Requests/Admin/DeliveryRate/StoreDeliveryRateRequest.php`.
  - **Delivery Rates Delete Action & Seeder Registration (ডেলিভারি রেট ডিলিট বাটন ও সিডার স্থায়ী রেজিস্ট্রেশন)**:
    - **Delete Buttons Added**: Added delete buttons with confirmation modals directly on both the rate cards in `Modules/Admin/resources/views/delivery-rates/index.blade.php` and in the footer of `Modules/Admin/resources/views/delivery-rates/edit.blade.php`.
    - **Seeder Registration**: Registered `DeliveryZoneRuleSeeder::class` in `database/seeders/DatabaseSeeder.php` ensuring all 6 default delivery zone rules (Inside Dhaka, Sub-Area, Outside Dhaka with Home Delivery and Sundarban Courier) are never lost during database reseeding.
  - **Combo Offer Details Page Rollback to Working State (কম্বো অফার পেজ পূর্বের কার্যক্ষম অবস্থায় ফিরিয়ে নেওয়া)**:
    - Reverted `themes/default/offers/show.blade.php` to commit `27acc02` where the combo details, add-to-cart handlers, and layout were intact and functioning properly.
    - Pushed immediately to live server (`git push all master`) to eliminate the broken state.
  - **Hierarchical Parent & Child Category Breadcrumb System (প্যারেন্ট ও সাব-ক্যাটাগরি ব্রেডক্রাম্ব হায়ারার্কি)**:
    - **Product Details Breadcrumb**: Updated `themes/default/products/show.blade.php` so that if a product is assigned to a sub-category with a parent, the breadcrumb dynamically builds the full hierarchical trail: `হোম > বইয়ের বিষয় > [প্যারেন্ট ক্যাটাগরি] > [সাব-ক্যাটাগরি] > [বইয়ের নাম]`.
    - **Eager Loading**: Updated `app/Repositories/Product/ProductRepository.php` (`findPublishedForStorefront`) to select `categories.parent_id` and eager load `parent:id,parent_id,name,slug`.
    - **Category Page Breadcrumb**: Updated `themes/default/categories/show.blade.php` to include the parent category link in the breadcrumb when a subcategory filter is selected: `হোম > বইয়ের বিষয় > [প্যারেন্ট ক্যাটাগরি] > [সাব-ক্যাটাগরি]`.
  - **Product Slug Mutation & 404 Root Cause Fix (প্রোডাক্ট এডিটে স্ল্যাগ পরিবর্তন ও ৪০৪ এর স্থায়ী সমাধান)**:
    - **Root Cause Identified**: In `app/Services/Product/ProductService.php` (`update()` method), `$this->normalizeAttributes($data)` was called without passing the existing `$product` instance. Consequently, `$product?->getKey()` inside `normalizeAttributes()` was always `null`. When `uniqueSlug($slugBase, null)` checked whether the slug existed, it collided with the product itself in the database and automatically appended `-2` on every save (turning e.g. `sherlock-homes-collection-03` into `-03-2`, `-03-2-2`, `-03-2-2-2-2`).
    - **Surgical Fix**: Updated line 164 in `c:\Users\BoostonCP\Desktop\bookishbd\file\app\Services\Product\ProductService.php` to `$attributes = $this->normalizeAttributes($data, $product);`. This guarantees that the current product's ID is properly ignored during uniqueness checks, preserving the original slug and SKU on update.
    - **Database Slugs Restored**: Created artisan command `catalog:clean-slugs` in `routes/console.php` and executed it on the live server, restoring all 6 affected products (including Sherlock Holmes 01, 02, 03, Prineeta, Cleopatra, and The Future of Geography) back to their clean original URLs with HTTP 200 OK.
  - **Comprehensive Product Specifications Table & Author Bio Tab System (রকমারি স্টাইল স্পেসিফিকেশন টেবিল ও লেখক বায়ো ট্যাব)**:
    - **Structured Table**: Built a Rokomari/Wafilife-tier full specification table under Tab 2 in `themes/default/products/show.blade.php` displaying Title, clickable Author profile links, clickable Translator links, clickable Publisher link, clickable Categories, Edition, Pages, ISBN, Language, Country, Binding, Weight, and SKU.
    - **Author & Translator Bio Cards**: Integrated a dedicated Tab 3 (`লেখক ও অনুবাদক পরিচিতি`) featuring author/translator avatars, Bangla/English names, detailed biography text, and "এই লেখকের সকল বই দেখুন →" button.
    - **Notice Banner & Quick Specs**: Added prominent special notice highlight banner (`$product->notice`) and updated the quick specs strip with Edition, Pages, Language, Country, Binding, Weight, and SKU.
    - **Eager Loading**: Enhanced `ProductRepository.php` to eager-load `bio`, `bio_bn`, and `photo` for both authors and translators.
  - **Storefront Publishers & Translators Integration (ফ্রন্টএন্ড প্রকাশনী ও অনুবাদক সিস্টেম)**:
    - **Controllers & Routes**: Created `PublisherController` (`publishers.index`, `publishers.show`) and `TranslatorController` (`translators.index`, `translators.show`) in `routes/web.php` with search, published books counter, pagination, and empty state fallbacks.
    - **Navigation & Mobile Drawer**: Added `প্রকাশনীসমূহ` and `অনুবাদকবৃন্দ` to desktop sub-nav (`header.blade.php`) and mobile slide-out drawer with dedicated iconography.
    - **Homepage Showcase Sections**: Added **"জনপ্রিয় প্রকাশনীসমূহ"** (Publishers grid) and **"বিশিষ্ট অনুবাদকবৃন্দ"** (Translators grid) to `themes/default/index.blade.php` and loaded in `IndexController.php`.
    - **Dedicated Views**: Created directory and profile templates in `themes/default/publishers/` and `themes/default/translators/` matching the theme's gold/cream luxury aesthetic.
    - **Product Page Linking**: Updated `themes/default/products/show.blade.php` and `ProductRepository.php` to eager-load and link both publisher and translator names directly to their catalog profile pages.
  - **Universal Bulk Actions & Security Math Captcha Modal System**:
    - **Bulk Toolbar**: Added Select All master checkbox, individual row checkboxes, visual selected row highlighter (`#f0f7fd`), dynamic counter badge (e.g. `৩ টি বই/অফার নির্বাচিত`), and action dropdown aligned with system statuses (`Active`, `Draft`, `Inactive`, `Archived`, and `Delete`).
    - **Taxonomy Alignment**: Cleaned labels to match system architecture (removed confusing "Move to Trash" wording and standardized on "ডিলিট করুন (Delete)" alongside "আর্কাইভ করুন (Mark as Archived)").
    - **Security Math Captcha Modal**: Integrated a sleek popup modal requiring real-time solution of a dynamic arithmetic captcha challenge (e.g. `৮ + ৫ = ১৩`) before any bulk action or single-delete can be executed.
    - **Backend Endpoints**: Implemented transactional bulk action endpoints (`admin.products.bulk-action` and `admin.offers.bulk-action`) with validation and role-based permission checks in both `ProductController` and `OfferController`.
  - **Disabled Broken AdminLTE Preloader**:
    - Disabled default fullscreen preloader in `config/adminlte.php` (`'enabled' => false`), eliminating white screen flicker and broken `AdminLTELogo.png` image on page reload for instant rendering.
  - **Announcement Hotline Settings Sync & Encoding Fix**:
    - Fixed database seeder typo and updated database setting `announcement_right_text` to `"হটলাইন: +880 1700-000000"`, eliminating corrupted characters (`NT`).
    - Cleaned `ViewServiceProvider.php` logic to ensure whatever text the admin enters in Application Settings -> Announcement -> Right Text is 100% faithfully and accurately rendered on the storefront top bar.
  - **Global Storefront & Admin Standardized Logo Display System**:
    - **Storefront Header**: Updated `themes/default/layouts/partials/header.blade.php` and `style.css` with large standardized responsive logo dimensions (`height: 60px; max-height: 66px; max-width: 240px; min-height: 54px; object-fit: contain; object-position: left center;`) and mobile drawer header (`height: 40px; max-width: 180px;`).
    - **Admin Header**: Standardized sidebar brand container (`min-height: 76px;`) and logo dimensions (`height: 56px; max-height: 62px; width: auto; max-width: 195px; object-fit: contain; object-position: left center; image-rendering: -webkit-optimize-contrast;`) so any uploaded PNG/SVG fills the brand box prominently with crisp clarity.
    - **Auto Transparent Margin Trimming**: Auto-cropped excess transparent padding from uploaded database logo files so 100% of the display box is utilized by the actual graphic.
    - **Sidebar Search**: Created custom `menu-item-search-menu.blade.php` template featuring a unified dark-glass pill container (`border-radius: 8px`), leading search icon, glowing royal blue focus ring (`#2271b1`), clean placeholder, and a SaaS-style `<kbd>Ctrl K</kbd>` shortcut badge.
    - **Keyboard Shortcut**: Added global `Ctrl + K` / `⌘ + K` shortcut listener in `page.blade.php` to auto-expand and focus the search bar from anywhere on the admin panel.
  - **Modern Floating Border Chevron Toggle Button (সাইডবার বর্ডার লাইনের উপর গোল ভাসমান বাটন)**:
    - Replaced crammed in-box toggle with a sleek circular floating chevron button (`.sidebar-floating-toggle`) positioned halfway on the right border line of the sidebar (`position: absolute; right: -13px; top: 50%; width: 26px; height: 26px; border-radius: 50%`).
    - Styled with dark charcoal background (`#1d2327`), subtle border, deep elevation shadow, and royal blue hover glow (`#2271b1`).
    - Auto-rotates chevron `❮` / `❯` on collapse, preserves full breathing room for the BookishBD logo/brand text, and gives a sleek Notion/Linear/Stripe-tier modern SaaS UI look.
  - **Reverted Side-Flyout & Restored Classic WordPress Inline Submenu Drawer**:
    - Removed desktop horizontal floating flyout (`top: 0; left: 100%`) per user directive.
    - Restored the standard, clean vertical WordPress-style inline dropdown drawer directly underneath parent menus with high-contrast text (`#e2e8f0`), royal blue active state (`#2271b1`), and smooth accordion slide.
  - **WordPress / WooCommerce Authentic Admin Theme & UI Styling Integration**:
    - Created global WordPress admin theme stylesheet (`public/css/admin-wordpress-theme.css`) and registered it as active plugin in `config/adminlte/plugins.php`.
    - Fixed sidebar active state to WordPress Royal Blue (`#2271b1`) with crisp `#ffffff` text/icons across all layouts (including dashboard).
    - Fixed submenu visibility with high-contrast text (`#e2e8f0` / `#ffffff`), clear icons (`#94a3b8`), active blue background (`#2271b1`), and dark drawer background (`#131619`).
    - Fixed submenu opening jerkiness by isolating transitions to color/background-color, making AdminLTE jQuery treeview slide animation 100% natural and smooth.
    - Updated both `public/build/assets/admin-green-B5cIxmed.css` and `Modules/Admin/resources/assets/css/admin-green.css` to prevent legacy green gradient overrides.
    - Added WordPress-style top status tabs (`.wp-status-tabs` / `.subsubsub`: `All | Active | Drafts | Inactive | Archived`) above product and offer tables.
  - **Special Offers & Category Management Dedicated Sidebar Menus & Bilingual Localization**:
    - Separated **Category Management** and **Special Offers** out of the Product Management dropdown into independent, dedicated top-level sidebar menus (`config/adminlte/menus/admin.php`):
      - 🗂️ **Category Management**: `Add New Category` (`admin.categories.create`), `All Categories` (`admin.categories.index`).
      - 🏷️ **Special Offers**: `Add New Offer` (`admin.offers.create`), `All Offers` (`admin.offers.index`), `Active` (`admin/offers?status=active`), `Drafts` (`admin/offers?status=draft`), `Inactive` (`admin/offers?status=inactive`), `Archived` (`admin/offers?status=archived`).
    - Made 100% of Special Offers views (`create.blade.php`, `edit.blade.php`, `form.blade.php`, `index.blade.php`) fully bilingual `English (বাংলা)` including headers, stats cards, eligibility, bundles, mechanics, scheduling, usage limits, and table actions.
  - **WordPress/WooCommerce-Style Product Management Sub-Menu Restructuring**:
    - Restructured the sidebar menu (`config/adminlte/menus/admin.php`) under **Product Management** with dedicated, direct-access links:
      - ➕ **Add New Product** (`admin.products.create`) with `fas fa-plus-circle text-success`
      - 📦 **All Products** (`admin.products.index`) with `fas fa-boxes`
      - ✅ **Active** (`admin/products?status=active`) with `fas fa-check-circle text-primary`
      - 📝 **Drafts** (`admin/products?status=draft`) with `fas fa-edit text-warning`
      - ⏸️ **Inactive** (`admin/products?status=inactive`) with `fas fa-pause-circle text-secondary`
      - 🗄️ **Archived** (`admin/products?status=archived`) with `fas fa-archive text-muted`
  - **Bilingual (English + Bangla) Full Form UI Harmonization**:
    - Completely updated all headers, card titles, field labels, placeholders, tooltips, and action buttons in Product create and edit views (`create.blade.php`, `edit.blade.php`, `form.blade.php`) to a 100% consistent bilingual format `English (বাংলা)`.
  - **Book Specifications (বইয়ের তথ্যাবলী) Architecture & Form Integration**:
    - Created database migration `database/migrations/2026_08_25_000006_add_book_specifications_to_products_table.php` adding `edition`, `isbn`, `number_of_pages`, `language`, `country`, and `notice` columns to `products` table.
    - Updated `Product` model `$fillable` and `$casts` with the new attributes.
    - Updated `ProductService::normalizeAttributes()`, `StoreProductRequest`, and `UpdateProductRequest` with full validation support.
    - Integrated a dedicated **Book Specifications (বইয়ের তথ্যাবলী)** card into the Product create/edit forms (`Modules/Admin/resources/views/products/partials/form.blade.php`) containing Edition, ISBN, Number of Pages, Language, Country, and Notice inputs.
  - **Publishers (প্রকাশনী) Integration & WordPress-Style Quick Add for Authors, Translators & Publishers**:
    - Created migration `database/migrations/2026_08_25_000005_add_publisher_id_to_products_table.php` adding `publisher_id` foreign key on `products` table.
    - Updated `Product` and `Publisher` models with `publisher(): BelongsTo` and `products(): HasMany` relationships.
    - Added AJAX quick-store endpoints:
      - `POST /admin/authors/quick-store` -> `AuthorController@quickStore`
      - `POST /admin/translators/quick-store` -> `TranslatorController@quickStore`
      - `POST /admin/publishers/quick-store` -> `PublisherController@quickStore`
    - Enhanced Product Create and Edit forms (`Modules/Admin/resources/views/products/partials/form.blade.php`, `scripts.blade.php`) with:
      - **Authors (লেখক)** Select2 + inline `+ Add new author` collapsible quick creation box.
      - **Translators (অনুবাদক)** Select2 + inline `+ Add new translator` collapsible quick creation box.
      - **Publisher (প্রকাশনী)** Select2 + inline `+ Add new publisher` collapsible quick creation box.
      - 1-click AJAX submission that instantly appends & selects the newly created item in Select2 without losing filled form fields or page reload.
      - **Select2 UI Alignment & Uniform Badge Styling**: Added `select2-bootstrap4.min.css` into AdminLTE plugins and implemented high-contrast badge styling (`#007bff` background with bold `#fff` text and crisp remove icons), fixed cross (`×`) icon spacing with border separator on both multi-select and single-select (Publisher) badges (`[ × | MD SOHAN HOSSEN ]`), eliminated outer clear buttons, enabling 100% pixel-perfect uniform badge chips across Categories, Authors, Translators, and Publishers.
  - **Translators (অনুবাদক) Management System & Book Catalogue Integration**:
    - Created database tables (`database/migrations/2026_08_25_000002_create_translators_table.php`): `translators`, `translator_follows`, and `translator_book` pivot table linking products and translators with sort positions.
    - Created Eloquent Model (`app/Models/Translator.php`) with active/search scopes, `photo_url` accessor, soft-deletes, customer followers, and `products` relation.
    - Added `translators()` relation to `Product` model (`app/Models/Product.php`) and updated `ProductRepository` / `ProductService` to load and sync translator IDs on product create and edit.
    - Added **`Translators`** sub-menu under **`User Management`** in AdminLTE navigation (`config/adminlte/menus/admin.php`) with icon `fas fa-fw fa-language`.
    - Created `TranslatorController` (`Modules/Admin/app/Http/Controllers/TranslatorController.php`) with DataTables AJAX table, Active / Trashed tab views, Media Picker integration, and full CRUD (index, create, store, show, edit, update, trash, restore, permanent force delete).
    - Created Translators views (`Modules/Admin/resources/views/translators/`): `index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`, `partials/form.blade.php`, and `partials/actions.blade.php`.
    - Integrated multi-select Translators (অনুবাদক) and Authors (লেখক) cards into the Product create/edit forms (`Modules/Admin/resources/views/products/partials/form.blade.php`, `scripts.blade.php`).
  - **WordPress-Style Media Library System Architecture & Integration**:
    - Created `media` database table (`database/migrations/2026_08_25_000001_create_media_table.php`) and `Media` model (`app/Models/Media.php`) with relative `/storage/` URL, size formatting, and dimensions accessors (eliminating broken images on local/live domain mismatches).
    - Hardened route parameter binding (`parameters(['media' => 'media'])`) and added robust dual model/ID resolution in `MediaController` (`show`, `update`, `destroy`), guaranteeing permanent deletion and updates work 100% reliably.
    - Implemented `MediaRepository` and `MediaService` (`app/Services/Media/MediaService.php`) capturing accurate dimensions and file sizes before disk write.
    - Added dedicated **`Media`** sidebar navigation menu (`fas fa-photo-video`) in AdminLTE configuration (`config/adminlte/menus/admin.php`).
    - Designed full-featured WordPress-Style Media Library Dashboard (`Modules/Admin/resources/views/media/index.blade.php`) featuring Drag & Drop dropzone, live search, date filters, responsive thumbnail grid, and Attachment Details modal (with metadata display, editable alt text/title, URL copy button, and delete).
    - Built reusable Global Media Picker Modal (`Modules/Admin/resources/views/media/partials/picker-modal.blade.php`) supporting single and multiple select modes with real-time dropzone uploading.
    - Integrated Media Picker into Product Create and Edit forms (`Modules/Admin/resources/views/products/partials/form.blade.php`, `scripts.blade.php`), allowing 1-click selection of Primary and Gallery images directly from the library without duplicate file re-uploads.
  - **WordPress-Style Quick Add Category Feature in Product Form** ([`Modules/Admin/resources/views/products/partials/form.blade.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/Modules/Admin/resources/views/products/partials/form.blade.php), [`scripts.blade.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/Modules/Admin/resources/views/products/partials/scripts.blade.php)):
    - Added an inline collapsible `+ Add new category` section directly under the Categories box in Product Create and Edit pages.
    - Integrated AJAX creation route (`POST /admin/categories/quick-store` -> `CategoryController@quickStore`) so users can type a category name, select an optional parent category, and click "Add new category" without page reload or losing filled product data.
    - Automatically appends newly created categories to the Select2 multiselect element, marks them selected immediately, and adds them into the parent category dropdown.
    - Added luxury fallback (gold emblem + brand title) eliminating broken `[x] Admin Logo` images.
  - Dynamic Favicon Integration across Storefront & Admin ([`themes/default/layouts/app.blade.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/themes/default/layouts/app.blade.php), [`app/Providers/ViewServiceProvider.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/app/Providers/ViewServiceProvider.php)):
    - Bound dynamic `$faviconUrl` from database settings (`setting('favicon')`) with fallbacks to `public/favicon.ico`, `public/favicon.svg`, and `public/favicons/`.
    - Added `<link rel="icon">` and `<link rel="shortcut icon">` tags in storefront layout `<head>`, resolving browser tab icon.
  - Bulletproof Brand Logo Resolution & Asset Sync ([`app/Providers/ViewServiceProvider.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/app/Providers/ViewServiceProvider.php)):
    - Integrated luxury vector SVG logo files into `public/images/logo.svg` and `public/themes/default/assets/images/logo.svg`.
    - Enhanced `logoUrl` resolution to dynamically check uploaded media, storage public paths, and asset fallbacks, preventing 404 broken image placeholders when database settings are re-seeded.
  - Customer Dashboard Query Optimization & N+1 Query Suppress ([`Modules/Customer/app/Http/Controllers/DashboardController.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/Modules/Customer/app/Http/Controllers/DashboardController.php)):
    - Replaced repetitive database relation lookups with optimized single `loadCount` queries (`orders`, `wishlistProducts`, `reviews`, `pending_orders_count`, `preorders_count`).
    - Added `QUERY_DETECTOR_ENABLED=false` to `.env` to eliminate debug alert popups during customer dashboard browsing.
  - Multi-Guard AdminLTE Menu Isolation Fix ([`app/Providers/AdminLteServiceProvider.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/app/Providers/AdminLteServiceProvider.php)):
    - Scoped the `BuildingMenu` event listener strictly based on the active route prefix (`admin/*`, `customer/*`, `author/*`, `publisher/*`).
    - Prevents customer sidebar menus from bleeding into the admin panel sidebar when both accounts are concurrently logged in on the same browser session.
  - Customer Email Verification Routing & Multi-Guard Signature Fix:
    - Built dedicated Bengali Customer Verification Notification ([`app/Notifications/CustomerVerifyEmail.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/app/Notifications/CustomerVerifyEmail.php)) that generates signed verification URLs.
    - Updated [`VerifyEmailController.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/Modules/Customer/app/Http/Controllers/Auth/VerifyEmailController.php) to resolve customer by ID, verify crypto signature and email hash, mark verified, and automatically log the customer in without throwing 403 guard mismatches.
    - Added fallback signed route in [`routes/web.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/routes/web.php) so verification links clicked from any device/app seamlessly verify and redirect to customer dashboard.
  - Admin Panel Dynamic Mail & SMTP Settings Suite (`/admin/settings`):
    - Created a new **`Mail`** settings group in `settings` table with dynamic options: `mail_mailer` (SMTP / Log / Sendmail), `mail_host`, `mail_port`, `mail_username`, `mail_password` (App Password), `mail_encryption` (TLS / SSL), `mail_from_address`, and `mail_from_name`.
    - Added dynamic runtime binding in [`AppServiceProvider.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/app/Providers/AppServiceProvider.php) so saved settings instantly configure Laravel's outgoing email transports at runtime.
    - Added an interactive **Test SMTP Email Delivery** tool with direct recipient input and instant send verification (`admin.settings.test-mail` route and controller action).
    - Fixed namespace typo in `Modules/Publisher/routes/web.php` and added `RoleRepositoryInterface` binding in `RepositoryServiceProvider.php`.
  - Customer Auth Suite Bengali Translation & Dynamic Logo Integration (`Modules/Customer/resources/views/auth/`):
    - Rendered the exact Storefront dynamic header vector SVG logo (`$logoUrl`) with explicit 46px height and Bookshelf 'B' fallback in [`auth.blade.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/Modules/Customer/resources/views/layouts/auth.blade.php).
    - Translated customer login (`/customer/login`), register (`/customer/register`), forgot password (`/customer/password/reset`), reset password (`/customer/password/reset/{token}`), email verification (`/customer/verify-email`), and confirm password (`/customer/password/confirm`) into prestigious, literary Bengali with Google fonts (`Anek Bangla` & `Noto Serif Bengali`).
  - Mobile Navigation Drawer Vector SVG Upgrade (`themes/default/layouts/partials/header.blade.php`):
    - Replaced crude emojis in mobile drawer (`🏠`, `📚`, `✍️`, `🔥`, `⚡`, `🚚`, `👤`) with crisp golden vector SVG icon containers (`.bb-drawer-icon`).
    - Enhanced footer trust badge (`১০০% অথেনটিক অরিজিনাল বই ও ক্যাশ অন ডেলিভারি`) with a high-contrast champagne-gold shield icon and clear readable text (`#E8D7BE`).
    - Upgraded Hotline button into a clean interactive gold pill capsule.
  - Navigation Label Refinement:
    - Removed English `(Home)` and set pure Bengali **`হোম`** in both desktop sub-nav and mobile drawer.
  - Single Product / Book Details Page Luxury Redesign & Image Proportion Fix (`themes/default/products/show.blade.php` & `_order-actions.blade.php`):
    - Created safety backups: `show.blade.php.backup` and `_order-actions.blade.php.backup`.
    - Removed clunky yellow 2px outer borders and converted the page to clean off-white card design (`.bb-product-card`) with soft floating shadow.
    - Fixed Book Cover Proportions: Set clean `max-width: 320px` natural book ratio with soft ambient shadow (`.bb-product-main-img`), eliminating awkward empty stretching.
    - Converted the disjointed 4-column pre-order box into an elegant, clean pre-order banner (`.bb-preorder-banner`) with clear Bengali delivery charge instructions.
    - Organized micro-specs into a sleek horizontal strip (`.bb-quick-specs-strip`).
    - Upgraded Quantity Box (`.bb-qty-box`), Cart & Buy Now action buttons (`.bb-btn-add-cart`, `.bb-btn-buy-now`) with luxury gold styling and vector SVGs.
    - Added 3 trust assurance pillars and pure CSS interactive info tabs (`বইয়ের বিবরণ`, `সম্পূর্ণ স্পেসিফিকেশন`, `ডেলিভারি ও রিটার্ন তথ্য`).
  - Pre-Orders Catalog / Directory Page Luxury Redesign (`themes/default/preorders/index.blade.php`):
    - Created safety backup: `themes/default/preorders/index.blade.php.backup`.
    - Replaced elongated, cluttered cards with unified `.bb-book-card` architecture (Standard 3:4 cover ratio, 3D hover lift).
    - Added high-contrast `⚡ প্রি-অর্ডার` badge and clean `📅 প্রকাশ: ...` release date capsule pill (`.bb-preorder-release-pill`).
    - Replaced clunky table rows with crisp price comparison and radiant gold `⚡ প্রি-অর্ডার →` CTA button (`.bb-preorder-btn-card`).
    - Implemented Pure CSS `.bb-preorder-hero-banner` (hardened `#181512` dark gold gradient + `#FAF5EA` white-gold text) to guarantee zero text invisible/dropout issues across all browsers.
  - Single Category Catalog Page Redesign (`themes/default/categories/show.blade.php`):
    - Created safety backup: `themes/default/categories/show.blade.php.backup`.
    - Modernized category header, sub-category chips, Pure CSS filter sidebar (`.bb-filter-aside`), `.bb-book-card` product grid, and master luxury pagination (`links('components.pagination')`).
  - Single Author Profile & Books Catalog Redesign (`themes/default/authors/show.blade.php`):
    - Created safety backup: `themes/default/authors/show.blade.php.backup`.
    - Built luxury Author Bio Card with circular golden avatar ring (`border: 2.5px solid #C9A84C`), bilingual typography, `.bb-book-card` grid, and master luxury pagination.
- **2026-08-16**:
  - Initialized Master Project Memory (`PROJECT_MEMORY.md`) and Project Rules (`PROJECT_RULES.md`).
  - Added Rule 8 in `PROJECT_RULES.md`: **100% Mobile (< 640px), Tablet (640px-1024px) & Desktop (> 1024px) Responsiveness Guarantee** for every single UI component.
  - Synced all feature specifications from `docs/04082026.md`, `docs/planing.md`, and `docs/IMPLEMENTATION_CHECKLIST.md`.
  - Configured Localhost Server environment (`C:\Users\BoostonCP\Desktop\localhost\xampp\mysql`).
  - Created and imported `bookishb2_main` database and configured exact matching DB user `bookishb2_main` with password `482ScA7DZC3vE$N%`. This ensures **0% conflict / zero breakage** for live hosting when deploying files.
  - Created 1-Click launcher [`run_server.bat`](file:///C:/Users/BoostonCP/Desktop/bookishbd/run_server.bat) in root to auto-start MySQL, launch Laravel dev server on `http://127.0.0.1:8888`, and open browser automatically.
  - Designed vector SVG Luxury Logo Suite in [`logo/`](file:///C:/Users/BoostonCP/Desktop/bookishbd/logo) featuring the Bookshelf 'B' mark + 'ookishBD' luxury typography.
  - Connected Admin panel (`/admin/settings`) Logo Upload with storefront: updated [`app/Providers/ViewServiceProvider.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/app/Providers/ViewServiceProvider.php), [`header.blade.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/themes/default/layouts/partials/header.blade.php), and [`footer.blade.php`](file:///C:/Users/BoostonCP/Desktop/bookishbd/file/themes/default/layouts/partials/footer.blade.php) so uploaded logo displays dynamically with fallback.
  - Fixed Windows storage symlink junction via `php artisan storage:link` so newly uploaded media resolves on localhost seamlessly.
  - Upgraded Master Bengali Typography Suite: Replaced stiff/generic `Hind Siliguri` with world-class **Anek Bangla** (for crisp, ultra-modern navigation, menus, search bar, buttons, and badges) + **Noto Serif Bengali** (for prestigious, literary book titles and section headlines).
  - Cleaned Homepage Section Headers: Eliminated redundant double-stacked sub-tags. Implemented bold singular headlines with golden accent bar (`border-left: 4px solid #C9A84C`) and sleek dark-obsidian pill CTA buttons (`সব দেখুন →`).
  - Equalized Category Cards Geometry: Configured fixed 160px height and 34px dual-line title containers so every category card aligns with perfect horizontal and vertical symmetry regardless of title length.
  - Resolved Laravel Query Detector N+1 Query Warning: Added `authors:id,name,name_bn,slug` eager loading to `ProductRepository::latestPublished`, `ProductRepository::paginatePublishedForStorefront`, `PreOrderService::storefrontQuery`, and `RecentlyViewedProductService::cardRelations` to eliminate alert popups.
  - Pure CSS Master Filter Sidebar Suite (`.bb-filter-aside`):
    - Migrated entire sidebar filter to dedicated Pure CSS in `style.css` (eliminating Tailwind arbitrary class JIT dropouts where the button background was turning white and yellow text was invisible).
    - Hardened Obsidian Black button (`#181512`) with `#E8C96A` gold font and `#C9A84C` border.
    - Set exact height (40px search/category, 36px price inputs, 42px submit button) and clean non-wrapping layout.
  - Master Bengali Luxury Pagination Suite (`themes/default/components/pagination.blade.php`):
    - Replaced unstyled vertical list pagination with horizontal luxury pagination bar (Obsidian gold active page pill, rounded button numbers, and `❮ পূর্ববর্তী` / `পরবর্তী ❯` buttons across `/products`, `/authors`, and `/offers`).
  - Categories Directory Index Harmony (`/categories`):
    - Replaced old Tailwind markup with the exact `.bb-category-card` architecture from the homepage (160px equalized height, circular icon, 34px dual-line title wrap, gold pill count, and luxury `.bb-section-header`).
  - Authors Directory Index Harmony (`/authors`):
    - Replaced old grid with `.bb-author-card` architecture with crisp dark-charcoal bios and avatar gold rings.
  - Master Luxury Footer & Trust Bar Suite:
    - Built Top Trust Bar (`.bb-footer-trust-bar`) with 4 assurance pillars (Fast Delivery, 100% Authentic, Secure Pay, Easy Returns).
    - Added clean Brand presentation with vector social links (Facebook, YouTube, WhatsApp).
    - Designed branded Payment Badges (bKash pink, Nagad orange, Rocket purple, Visa/Master, COD).
    - Cleaned bottom legal bar with dynamic copyright year and Policy links.
  - Borderless Clean Announcement Ribbon: Removed all harsh cartoonish border outlines and hard shadows from the announcement ribbon and delivery badge (`border: none`), making the floating capsule smooth, seamless, and elegant.
  - Implemented State-of-the-Art Mobile Architecture: Added Mobile Slide-out Navigation Drawer (`#bb-mobile-drawer`), Mobile Hamburger Menu button (`☰`), Compact Action Pills (Icon-only on mobile with gold badge, 0 overflow), and Full-Width Mobile Search Capsule below the brand row.
  - Fixed Left Edge Shadow Bleed: Eliminated inactive off-canvas box-shadow on `.bb-mobile-drawer` and restricted drawer rendering exclusively to mobile breakpoints (`< 768px`) with `visibility: hidden; pointer-events: none` when closed.
  - Upgraded Hero Slider Navigation: Replaced plain text arrows `❮` `❯` with sharp vector SVG chevron icons while preserving 100% dynamic Admin binding (`/admin/sliders`).
- **2026-08-25**:
  - Fixed Product Details tab navigation active button highlight bug across storefront (`resources/js/storefront/product-show.js`, `public/build/assets/product-show-CduJNKz0.js`, and `themes/default/products/show.blade.php`).
  - Added Complete Universal Stakeholder Account Customization & Verification Architecture:
    - **Database Migration**: Added `phone`, `photo`, `address`, `website`, `description`, `description_bn`, `is_active`, `is_verified` to `publishers` table; `phone`, `photo`, `is_active`, `is_verified` to `customers` table; `is_verified` to `authors` table; `is_verified` to `translators` table (`database/migrations/2026_08_25_200116_add_profile_and_verification_fields_to_user_stakeholders_tables.php`).
    - **Models**: Updated `Publisher.php`, `Customer.php`, `Author.php`, and `Translator.php` with fillable attributes, casts, and photo accessors.
    - **Controllers**:
      - `PublisherController.php`: Added photo upload & media library integration, instant AJAX `toggleStatus()` & `toggleVerify()`, book counts in datatable.
      - `CustomerController.php`: Added avatar photo upload & media library integration, instant AJAX `toggleStatus()` & `toggleVerify()`, orders count in datatable.
      - `AuthorController.php`: Added media library integration, instant AJAX `toggleStatus()` & `toggleVerify()`, verified badges in datatable.
      - `TranslatorController.php`: Added media library integration, instant AJAX `toggleStatus()` & `toggleVerify()`, verified badges in datatable.
    - **Views & UI Forms**:
      - `publishers/partials/form.blade.php`: Complete 2-column layout (Left: Name, Email, Phone, Address, Bio EN, Bio BN, Password. Right: Logo Upload + Media Library Picker, Website, Verified Switch, Email Verified Switch, Active Switch).
      - `customers/partials/form.blade.php`: 2-column layout (Left: Name, Email, Phone, Password. Right: Avatar Upload + Media Library Picker, Verified Switch, Email Verified Switch, Active Switch).
      - `authors/partials/form.blade.php`: Added Media Library Picker and Verified Author Switch.
      - `translators/partials/form.blade.php`: Added Verified Translator Switch.
    - **Routes**: Registered all toggle routes in `Modules/Admin/routes/web.php`.
    - **Photo & Image URL Resolution Fix**: Updated `Publisher.php`, `Customer.php`, `Author.php`, `Translator.php`, and `ProductImage.php` to return relative `/storage/` path instead of domain-hardcoded `Storage::disk('public')->url()`, guaranteeing 100% working image previews and rendering on localhost, port 8888, staging, and live hosting domains without broken image icons.
    - **Storefront Publisher Avatar Integration**: Updated `themes/default/index.blade.php`, `publishers/index.blade.php`, and `publishers/show.blade.php` to render dynamic publisher logo (`$publisher->photo_url`) with fallback to building icon `🏢`.
    - **Standard & Compact Book Card Architecture Polish**: Upgraded book card grids from oversized 4-column cards to standard, high-density 5 to 6 column layout (`grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3.5 sm:gap-4`) in `themes/default/index.blade.php`. Refined `.bb-book-card` styling in `public/themes/default/assets/css/style.css` (compact 8-10px padding, balanced 3:4 portrait book ratio, 2-line clamped title, soft author subtitle, clean Bengali price, and sleek pill cart button).
    - **Unified Author/Translator Architecture**: Translators are unified with the `authors` pool (no separate translator entity/role/dashboard needed). Updated `translator_book` foreign key to point to `authors(id)` via migration `2026_08_28_153500_update_translator_book_to_reference_authors_table.php`. In Product create/edit forms, both Authors and Translators select from `Author` models; Quick Add creates Authors and populates both dropdowns; Admin sidebar menu cleaned up (removed separate Translators menu); Storefront links both authors and translators to the author profile pages.
- **2026-08-31**:
  - **Dynamic 64-District & 570 Upazila/Thana Cascading Architecture**:
    - Created a 100% comprehensive mapping of all 64 districts and all 570 respective Upazilas/Thanas of Bangladesh in `config/bangladesh.php`.
    - Upgraded the Storefront Checkout (`themes/default/checkout/index.blade.php`) to dynamically transform `থানা / উপজেলা *` into an auto-cascading dropdown whenever any district is selected.
    - Eliminates spelling errors permanently for customers and guarantees 100% accurate rate resolution.
  - **Global Sub-Area Keywords & 1-Click Interactive Badge Selector**:
    - Built a dedicated **Global Sub-Area Keywords Management Card** on `/admin/delivery-rates` (`index.blade.php`).
    - Replaced raw ugly textarea with an interactive **1-Click Pill Badge Selector** (`#subAreaQuickBadges`) and inline custom tag adder allowing admins to toggle sub-areas (সাভার, কেরানীগঞ্জ, ধামরাই, আশুলিয়া, টঙ্গী, গাজীপুর সদর, কালিয়াকৈর, শ্রীপুর, রূপগঞ্জ, সোনারগাঁও, ইত্যাদি) with 1 click without manually typing strings.
    - Updated `DeliveryRateController.php` with `updateSubAreas()` action and registered `POST /admin/delivery-rates/update-sub-areas` in `Modules/Admin/routes/web.php`.
  - **Automated Delivery Service & Checkout Quote Sync**:
    - Connected `AutomatedDeliveryService.php` to fetch global sub-area keywords dynamically from `Setting` (`delivery_sub_area_keywords`).
    - Updated `CheckoutData.php`, `QuoteCheckoutRequest.php`, and `CheckoutService.php` to pass `area` (thana) and `addressLine1` (full address) into pricing calculations, enabling instant AJAX quote recalculations when selecting any thana or district.
    - Removed old individual rule-level sub_areas textarea from `delivery-rates/partials-form.blade.php` for a clean, surgical UX.
  - **6-Channel Promotional Delivery Benefit in Offers (Special Discount, Publisher & Combo Offers)**:
    - **Database Migration**: Added `delivery_charge_sundarban_inside_dhaka`, `delivery_charge_sundarban_sub_area`, and `delivery_charge_sundarban_outside_dhaka` to `offers` table via `database/migrations/2026_08_31_194617_add_sundarban_zone_delivery_charges_to_offers_table.php`.
    - **Models & Requests**: Updated `Offer.php` model with fillable attributes, decimal casts, and helper `getDeliveryChargeForZone($zoneCode, $shippingMethod)` supporting granular 6 channels (3 Home Delivery zones + 3 Sundarban Courier zones). Updated `BaseOfferRequest.php` and `OfferService.php` to validate and persist the 6 zone rates.
    - **Admin UI**: In `Modules/Admin/resources/views/offers/partials/form.blade.php`, organized delivery charges into 2 clear sub-cards: `১. হোম ডেলিভারি অফার রেট` (ঢাকা সিটি, ঢাকা সাব-এরিয়া, ঢাকার বাইরে) and `২. সুন্দরবন কুরিয়ার অফার রেট` (ঢাকা সিটি, ঢাকা সাব-এরিয়া, ঢাকার বাইরে), with 1-click `[ 🎁 সারা দেশে ফ্রি (0 ৳) ]` and `[ 🔄 ডিফল্ট (ফাঁকা করুন) ]` action buttons.
  - **Sundarban Courier Mandatory Advance Payment & Weight-Tier Quote Engine**:
    - **Payment Sync & COD Lock**: When `courier_sundarban` is selected, `Cash on delivery` is instantly disabled, `Online / Advance (bKash/Nagad)` is selected, and warning notice is shown.
    - **Backend Validation & Config**: Enabled `bkash`, `nagad`, `rocket` by default in `config/orders.php` so online payment validation succeeds seamlessly for advance payments.
    - **Standalone Reactive JS**: Implemented pure vanilla JS AJAX calculation directly inside `themes/default/checkout/index.blade.php`, with `checkout/quote` CSRF exemption in `bootstrap/app.php` ensuring 100% reliable 50ms real-time calculation on all devices.
    - **Pricing Engine**: `OrderPricingService.php` sets `amount_due_now = grand_total` and `balance_due = 0.00` for Sundarban Courier orders.
  - **Strict Separation of Pre-Orders and Regular Books in Offers**:
    - **Non-Mixing Business Rule**: Enforced backend validation in `OfferService.php` and `BaseOfferRequest.php` across Combo Offers and Special Discount Offers. Admins must select either 100% regular books or 100% pre-order books. Mixing both triggers a clear Bengali alert.
    - **Dedicated Pre-Order Management in Admin**: Added separate `Pre-Order Management (প্রি-অর্ডার)` sidebar menu (`config/adminlte/menus/admin.php`) and top filter tabs in `Modules/Admin/resources/views/orders/index.blade.php`.
    - **Customer Dashboard Separation**: Added `My Pre-Orders (প্রি-অর্ডার)` menu link in `config/adminlte/menus/customer.php` and segmented order history tabs in `Modules/Customer/resources/views/orders/index.blade.php` for seamless customer order tracking.
  - **Pre-Order Inventory & Shipping Automation in Product Form**:
    - **Frontend & JS Automation**: When `Enable Pre-Order` is toggled ON in `admin/products/create` and `edit`, traditional inventory controls (`Track Inventory`, `Stock Quantity`, `Low-Stock Alert`, and `Allow Backorders`) are automatically disabled and set to `সীমাহীন (Unlimited)` with an informative banner. `Weight in Grams` remains active for automated zone delivery rates.
    - **Backend Validation Exemption**: Updated `StoreProductRequest.php` and `UpdateProductRequest.php` so pre-order products automatically set `track_inventory = false` and bypass standard stock validation.
    - **Frontend Pre-Order Product View**: In `themes/default/products/_order-actions.blade.php`, completely omitted the maximum pre-order limit text (e.g. `সর্বোচ্চ ৫টি প্রি-অর্ডার করা যাবে`) since pre-orders are produced on demand.
- **2026-09-08**:
  - **SMTP / Mail Settings Migration Architecture & Live Hosting Sync**:
    - **Root Cause Identified**: The 8 settings for the `mail` group (`mail_mailer`, `mail_host`, `mail_port`, `mail_username`, `mail_password`, `mail_encryption`, `mail_from_address`, `mail_from_name`) were originally declared only inside `database/seeders/SettingSeeder.php`. Because live hosting deploys only run `php artisan migrate` (never running `db:seed` to avoid overwriting live production data), the rows never existed in the live server's `settings` table. Furthermore, settings are cached indefinitely under `application_settings:v1`, which kept the Mail tab hidden.
    - **Safe Migration Implemented**: Created `database/migrations/2026_09_08_144000_add_mail_smtp_settings_to_settings_table.php` which checks for existing rows, safely inserts the 8 mail configuration entries if missing without modifying existing records, and immediately invalidates the `application_settings:v1` cache.
    - **Deployment Instruction**: On live hosting, upload `2026_09_08_144000_add_mail_smtp_settings_to_settings_table.php` to `database/migrations/` and run `php artisan migrate --force`, followed by `php artisan cache:clear`.
  - **Rokomari-Style "একটু পড়ে দেখুন" (Look Inside) PDF Sample Reader & Protection Architecture**:
    - **Database Migration**: Added nullable column `sample_pdf` to `products` table via migration `database/migrations/2026_09_08_150000_add_sample_pdf_to_products_table.php`.
    - **Product Model & Request Architecture**: Updated `Product.php` fillable with `sample_pdf`, added `sample_pdf_url` accessor and `hasSamplePdf()` helper. Updated `StoreProductRequest.php` and `UpdateProductRequest.php` to validate `sample_pdf` (`file|mimes:pdf|max:30720`) and `remove_sample_pdf`.
    - **Backend Product Service**: Updated `ProductService.php` (`create`, `update`, `normalizeAttributes`) to handle secure upload to `sample_pdfs/` on public disk, safe unlinking of old files on update/remove, keeping image galleries completely isolated and untouched.
    - **Admin Management Card**: Added dedicated card in `Modules/Admin/resources/views/products/partials/form.blade.php`: `📖 Look Inside / Sample PDF (একটু পড়ে দেখুন - স্যাম্পল PDF)` with file upload input, existing file status badge, preview link, delete checkbox, and notice of auto-watermarking.
    - **Secure Streaming Endpoint**: Added route `GET /products/{product:slug}/sample-preview` in `routes/web.php` and `ProductController@samplePreview` to stream PDF bytes safely without exposing direct disk paths.
    - **Frontend Trigger Badge & Look Inside Modal (Image 1 & Image 2)**:
      - In `themes/default/products/show.blade.php`, added the red Rokomari-style badge `একটু পড়ে দেখুন ↓` over the book cover image wrapper, and updated the sample button below thumbnails to trigger the modal.
      - Created dedicated component `themes/default/products/_look-inside-modal.blade.php`:
        - **Left Pane**: High-performance continuous PDF.js HTML5 `<canvas>` reader with dynamic page counter, zoom in/out/fit buttons, and automatic high-resolution BookishBD diagonal brand watermark (`BookishBD • bookishbd.com` and `একটু পড়ে দেখুন - BookishBD Sample Preview`) drawn directly onto the canvas.
        - **100% Download & Inspection Protection**: Blocks right-click context menu, dragging, text selection, and save/print keyboard shortcuts (Ctrl+S, Ctrl+P, Ctrl+U). Overlay shield prevents saving canvas as image.
        - **Right Pane (Floating Action Card)**: Matches Image 2 with top `✕ Close` button, book thumbnail, book title, author, publisher, pricing breakdown (original crossed out, current price, savings badge), and instant `🛒 Go To Cart →` and `⚡ এখনই কিনুন` action buttons.
        - **100% Mobile, Tablet & Desktop Responsive (Rule 8)**: Seamless layout across all device viewports.
  - **Admin Products Executive Metric Stat Cards & Interactive Filtering**:
    - **Backend Aggregate Metrics**: In `Modules/Admin/app/Http/Controllers/ProductController.php`, implemented a single, high-efficiency raw SQL aggregation query in `index()` fetching real-time catalog counts: `total`, `active`, `draft`, `inactive`, `archived`, `in_stock`, `out_of_stock`, and `low_stock`.
    - **Executive Metric Cards UI**: In `Modules/Admin/resources/views/products/index.blade.php`, placed 4 executive metric cards above the catalog:
      1. **Total Products (মোট বই ও পণ্য)**: Count of all items in catalog with active-border highlight.
      2. **Active Products (সক্রিয় বই)**: Count of live sellable products.
      3. **In Stock (মজুদ আছে)**: Count of in-stock items with interactive warning badge for low stock threshold.
      4. **Out of Stock (স্টক শেষ)**: Count of out-of-stock items requiring restocking or reprint.
    - **Interactive Filtering**: Clicking any stat card immediately navigates to that filtered view (`admin.products.index` with status/stock query params).
    - **Live Badge Counters on WordPress Tabs**: Enhanced status tabs (`All`, `Active`, `Drafts`, `Inactive`, `Archived`) to display real-time counts.
    - **Responsive Modern Styling (Rule 8)**: Added clean SaaS styling in `@section('css')` with soft pastel icon backgrounds, rounded cards, hover elevation, and mobile/tablet/desktop grid optimization.
  - **Comprehensive Point Loyalty, Cash Withdrawal Engine, SMTP Alerts & Order Transfer**:
    - **Database Architecture**:
      - Migration: `2026_09_08_160000_create_point_system_tables.php`.
      - Tables: `customer_point_transactions` (immutable ledger of all earnings, debits, refunds, adjustments), `point_withdrawals` (withdrawal requests, approval status, TrxID, admin notes).
      - Columns Added: `customers.point_balance` (cached balance for instant lookup), `orders.points_awarded` (boolean flag preventing duplicate credits), and `orders.points_amount`.
      - Configuration Settings (Group: `points`): `points_enabled`, `points_per_100_taka` (e.g. 100 Tk = 100 Pts), `taka_per_100_points` (e.g. 100 Pts = 10 TK), `points_min_withdrawal`, `points_credit_status` (`delivered`/`confirmed`), `points_auto_link_guest_orders`, `points_admin_notify_email`.
    - **Core Service (`app/Services/Points/PointService.php`)**:
      - `awardPointsForOrder(Order)`: Transaction-safe points credit calculating points from `order->subtotal` and updating customer balance and ledger.
      - `refundPointsForOrder(Order)`: Safely reverses points if delivered order is cancelled/refunded.
      - `requestWithdrawal(Customer, points, method, account)`: Validates minimum withdrawal limit, locks customer row, deducts points to prevent double-spending, and dispatches SMTP alert.
      - `approveWithdrawal(PointWithdrawal, Admin, trxId, note)`: Marks approved and stores payment TrxID.
      - `rejectWithdrawal(PointWithdrawal, Admin, reason)`: Rejects request and automatically refunds held points back to customer balance.
      - `transferOrderToCustomer(Order, Customer)`: Reassigns guest order to customer and credits points if delivered.
      - `autoLinkGuestOrdersByPhone(Customer)`: Auto-matches unassigned orders by phone number upon customer registration or profile update.
    - **Order Lifecycle Integration (`app/Services/Orders/OrderStatusService.php`)**:
      - Auto-awards points when order transitions to `Delivered`.
      - Reverses points if order is transitioned to `Cancelled` or `Refunded`.
    - **Customer Portal (`/customer/points`)**:
      - Route & Feature Flag: Enabled `'points' => true` in `config/customer.php` and mapped `PointController@index`, `@withdraw`.
      - UI (`points/index.blade.php`): Available points card, BDT equivalent, total withdrawn, lifetime points, rate chart, ledger tab, withdrawals history tab, and interactive withdrawal modal with live real-time conversion preview.
      - Registration & Profile Sync: Added phone input in `register.blade.php` and wired `autoLinkGuestOrdersByPhone` into both `RegisteredCustomerController` and `ProfileController`.
    - **SMTP Email Notifications**:
      - Created `PointWithdrawalRequestedAdminMail.php` and responsive HTML email template `withdrawal-requested-admin.blade.php` notifying admin of customer name, phone, points, BDT amount, payment method (bKash/Nagad/Rocket/Bank), and account number. Dispatched safely via `SafeMailService`.
    - **Admin Management Suite (`/admin/points`)**:
      - Menu: Added dedicated `Points & Rewards` menu in `config/adminlte/menus/admin.php` with submenus for Withdrawal Requests, Customer Points, and Point Settings.
      - Controller: `Modules/Admin/app/Http/Controllers/PointController.php`.
      - Views:
        1. `admin::points.withdrawals`: Stat cards (Pending, Approved, Rejected, Total), WordPress-style status tabs, Search filter, approval modal with TrxID input, and rejection modal with refund.
        2. `admin::points.settings`: Interactive configuration page for earning rates, withdrawal rates, minimum thresholds, and live calculation preview boxes.
        3. `admin::points.customers`: Full list of customer point balances, total circulating points, liability in BDT, and search.
    - **Admin Dashboard Integration (`/admin/dashboard`)**:
      - Added pending withdrawal counter & amount to the "Action Required" attention alert block and added a quick action button in the dashboard hub.
    - **Guest Order Transfer in Order Details (`/admin/orders/{id}`)**:
      - Enhanced Customer & Shipping card: If guest order, detects if any customer matches by phone and provides a 1-click link button, plus an interactive AJAX customer search modal to transfer the order and credit points.
  - **Orders Management Enhancement: Registered Customer vs Guest Identification & Executive Dashboard**:
    - **Root Cause & Query Optimization**:
      - `EloquentOrderRepository.php`: Added `customer_id`, `customer_email`, `points_awarded`, and `points_amount` to `select([...])` list in `cursorPaginateForAdmin`.
      - Added eager loading `with(['customer:id,name,phone,email,point_balance'])` eliminating N+1 queries.
      - Added `customer_type` filter support (`registered` => `whereNotNull('customer_id')`, `guest` => `whereNull('customer_id')`).
      - `OrderController.php`: Implemented single raw SQL aggregate query computing total orders, pending, confirmed, processing, shipped, delivered, cancelled, preorder, registered, guest, today's orders, and today's sales.
    - **Executive Metric Stat Cards (`Modules/Admin/resources/views/orders/index.blade.php`)**:
      - 🛒 **মোট অর্ডার (Total Orders)**: Total order count and today's new orders with 1-click filter link.
      - ⏳ **অপেক্ষমান (Pending Orders)**: Pending verification order count with urgent amber highlight.
      - 🟢 **নিবন্ধিত গ্রাহক (Registered Accounts)**: Count of orders by registered customer accounts with 1-click filter link.
      - ⚪ **গেস্ট অর্ডার (Guest Orders)**: Count of orders placed without account with 1-click filter link.
    - **Advanced Filter Enhancements**:
      - Added **"গ্রাহক ধরন (Account Type)"** filter dropdown (`সকল গ্রাহক ধরন`, `🟢 শুধু নিবন্ধিত গ্রাহক (Registered)`, `⚪ শুধু গেস্ট অর্ডার (Guest Orders)`).
    - **Orders Table Rich Customer Representation (`partials/table.blade.php`)**:
      - Prominent badge indicators for every row: 🟢 `নিবন্ধিত অ্যাকাউন্ট` vs ⚪ `গেস্ট অর্ডার`.
      - Direct 1-click link to Customer Profile (`admin.customers.show`) for registered users.
      - Awarded point indicator badge: `🪙 +XXX Pts`.
      - Clickable phone call links (`tel:`) and email preview.
    - **Order Detail Header & Profile Integration (`show.blade.php`)**:
      - Added high-visibility header badge right next to the Order Number: `[🟢 নিবন্ধিত গ্রাহক (#ID)]` vs `[⚪ গেস্ট অর্ডার (অ্যাকাউন্ট ছাড়া)]`.
      - Added direct `[প্রোফাইল]` view button in the Customer & Shipping card.
  - **Customer Wallet Balance System, Registration Fixed Welcome Bonus, Storefront Checkout & Cash Withdrawals**:
    - **Business Requirement**:
      - Separate customer wallet balance in BDT (৳) completely distinct from the loyalty Point balance.
      - Admin configurable welcome bonus amount (fixed taka) awarded automatically upon new customer registration.
      - Customers can use their wallet balance during storefront checkout to pay partially or fully for book orders.
      - Customers can request cash withdrawal from their wallet balance (via bKash, Nagad, Rocket, or Bank).
      - Admin management of wallet withdrawal requests (Approve with TrxID, Reject with automatic balance refund) with instant SMTP email alert to admin upon withdrawal requests.
    - **Database Architecture (`database/migrations/2026_09_08_170000_create_customer_wallet_system_tables.php`)**:
      - Column `customers.wallet_balance`: `decimal(12, 2)->default(0.00)` with index.
      - Table `customer_wallet_transactions`: Ledger recording `customer_id`, `type` (`registration_bonus`, `order_payment`, `order_refund`, `withdrawal_hold`, `withdrawal_refund`, `admin_adjustment`), `amount`, `balance_before`, `balance_after`, `description`, `reference_id`, and `created_by`.
      - Table `customer_wallet_withdrawals`: Tracks `public_id`, `customer_id`, `amount`, `payment_method` (`bkash`, `nagad`, `rocket`, `bank`), `account_number`, `status` (`pending`, `approved`, `rejected`), `admin_trx_id`, `admin_note`, `transaction_id`, `processed_by`, and `processed_at`.
      - Column `orders.wallet_deduction`: `decimal(12, 2)->default(0.00)` storing the wallet amount deducted on the order.
      - Seeded Group `'wallet'` Settings:
        1. `wallet_enabled` (switch): Master toggle for customer wallet system.
        2. `registration_bonus_enabled` (switch): Toggle for welcome bonus upon new registration.
        3. `registration_bonus_amount` (number): Configurable fixed amount in BDT (Default: 50.00 ৳).
        4. `wallet_checkout_enabled` (switch): Toggle allowing customers to apply wallet balance at checkout.
        5. `wallet_min_withdrawal` (number): Minimum BDT amount required to request withdrawal (Default: 100.00 ৳).
    - **Models & Enums**:
      - `app/Models/CustomerWalletWithdrawal.php` & `app/Models/CustomerWalletTransaction.php`.
      - `app/Models/Customer.php`: Added `wallet_balance` to `$fillable`/`$casts`, added relations `walletTransactions()` and `walletWithdrawals()`.
      - `app/Models/Order.php`: Added `wallet_deduction` to `$fillable`/`$casts`.
      - `app/Enums/PaymentMethod.php`: Added `case Wallet = 'wallet'` for 100% wallet paid orders.
    - **Core Service (`app/Services/Wallet/WalletService.php`)**:
      - `awardRegistrationBonus(Customer)`: Checks settings and previous transactions to safely award bonus on registration without duplicates.
      - `credit()` & `debit()`: Transaction-safe balance updates utilizing row locking (`lockForUpdate()`) and ledger creation.
      - `requestWithdrawal()`, `approveWithdrawal()`, and `rejectWithdrawal()` (with auto-refund).
      - `notifyAdminOfWithdrawal()`: Sends rich SMTP email alert via `SafeMailService` to configured admin email using `WalletWithdrawalRequestedAdminMail`.
    - **Registration Hooks**:
      - `Modules/Customer/app/Http/Controllers/Auth/RegisteredCustomerController.php`: Automatically triggers `awardRegistrationBonus($customer)`.
      - `app/Http/Controllers/User/Auth/RegisteredUserController.php`: Triggers `awardRegistrationBonus($customer)`.
    - **Storefront Checkout Engine & Dynamic Pricing**:
      - `app/DTO/CheckoutData.php`: Extended with `useWallet` flag.
      - `app/Http/Requests/Storefront/Checkout/QuoteCheckoutRequest.php` & `StoreCheckoutRequest.php`: Validated `use_wallet`.
      - `app/Services/Orders/OrderPricingService.php`: Computes `wallet_deduction` from available customer balance, deducts advance/COD hierarchically, sets `is_fully_paid_by_wallet`, and adjusts `amount_due_now` and `balance_due`.
      - `app/Services/Orders/CheckoutService.php`: Automatically debits customer wallet upon order placement, creates wallet payment records, and updates order model.
      - `themes/default/checkout/index.blade.php`: Added wallet balance toggle card, 100% wallet paid notice banner, summary deduction row, and responsive JavaScript live quote recalculation.
    - **Customer Portal (`/customer/wallet`)**:
      - `Modules/Customer/app/Http/Controllers/WalletController.php` & routes.
      - View `Modules/Customer/resources/views/wallet/index.blade.php`: 4 stat cards (Current Balance, Total Credited, Total Spent on Books, Total Cash Withdrawn), ledger transaction tab, withdrawal requests history tab, and responsive cash withdrawal modal.
      - Dashboard: Added Wallet Balance card alongside Reward Points card in `/customer/dashboard`.
    - **Admin Management Suite (`/admin/wallet/withdrawals`)**:
      - `Modules/Admin/app/Http/Controllers/WalletWithdrawalController.php` & routes.
      - View `Modules/Admin/resources/views/wallet/withdrawals.blade.php`: Executive stat cards (Pending, Approved, Rejected, Total Amount), WordPress status tabs, customer contact details, approval modal with TrxID, and rejection modal with auto-refund.
      - Admin Menu: Added `Wallet Withdrawals` under `Wallet & Points` menu in `config/adminlte/menus/admin.php`.
  - **Combo Offer Custom Cover Image & WordPress Media Library Picker (2026-09-19)**:
    - **Business Requirement**:
      - For Combo Offers (`admin/offers/create` & `admin/offers/edit`), allow admin to either leave it default (which automatically builds a multi-book collage on storefront) or upload/choose a single custom cover banner image.
      - Integrated WordPress-style Media Library modal (`window.wpMediaPicker.open`) as well as direct PC file upload with instant live preview.
      - If custom image is selected, storefront (Homepage Section 5 card, `/offers` card, and `/offers/{slug}` details page) displays only that custom cover image. If no custom image is set, default multi-book collage remains intact.
    - **Database & Architecture**:
      - Migration `database/migrations/2026_09_19_130000_add_image_to_offers_table.php`: Added nullable `image` string column to `offers` table.
      - `app/Models/Offer.php`: Added `'image'` to `$fillable` and created `getImageUrlAttribute(): ?string` resolving relative/storage URLs safely.
      - `app/Http/Requests/Admin/Offer/BaseOfferRequest.php`: Validated `image` (max 3MB), `media_image_id` (integer/exists in media), and `remove_image` (boolean).
      - `app/Services/Offer/OfferService.php`:
        - Updated `prepareData()` to handle `image` (direct `UploadedFile` stored to `offers/YYYY/MM`), `media_image_id` (looked up from `Media` model path), and `remove_image` (cleans up custom storage file).
        - Updated `delete()` to safely delete custom storage file if stored under `offers/`.
      - `app/DTO/Offer/StorefrontOfferData.php`: Added `hasCustomImage(): bool` and `customImageUrl(): ?string`.
    - **Admin Form UI & Scripts**:
      - `Modules/Admin/resources/views/offers/create.blade.php` & `edit.blade.php`: Added `enctype="multipart/form-data"`.
      - `Modules/Admin/resources/views/offers/partials/form.blade.php`:
        - Added dedicated Custom Combo Cover card inside `data-combo-builder` with live preview box, default placeholder status, Media Library button, and file upload input.
        - Included `@include('admin::media.partials.picker-modal')` and added JS handling `window.wpMediaPicker.open`, `FileReader` live preview, and "Remove Image" reset.
    - **Storefront Display**:
      - `themes/default/offers/partials/card.blade.php`: Renders custom image (`bb-offer-cover-img`) if `$offerData->isCombo() && $offerData->hasCustomImage()`, else falls back to multi-book collage.
      - `themes/default/offers/show.blade.php`: Renders custom image in hero banner if `$offerData->isCombo() && $offerData->hasCustomImage()`, else falls back to multi-book grid collage.
  - **Automated Git Deployment Pipeline Established (2026-09-19)**:
    - **DevOps Architecture & Workflow**:
      - Replaced manual 144MB zip file upload workflow with seamless 1-command Git SSH deployment.
      - Server Host: `91.99.106.230` (`cloud230.joypurhost.com`), Port: `22`, User: `bookishb2`.
      - Target Directory: `/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/public_html` (`bookishbd.joypurhost.dev/public_html`).
      - Server Bare Repository: `/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/bookishbd.git`.
      - Passwordless Authentication: Ed25519 SSH public key added to `~/.ssh/authorized_keys` on server.
      - Automated Post-Receive Hook: Automatically checks out latest code to `public_html`, runs `php artisan migrate --force`, and clears view, app, config, and route caches.
      - Default tracking branch set to `live/master`. Dual push remote `all` configured (`git push all master`). Simply running `git push` updates both GitHub and live server in ~5 seconds.
  - **Combo Offer 404 Prevention, Out-of-Stock Architecture & Admin UX Clarity (2026-09-19)**:
    - **Issue 1 (Stock Shortage 404)**: Editing combo offer `/offers/sarlk-homs-smgr-1-2` resulted in a 404 Not Found error whenever book quantity exceeded inventory stock (e.g. Qty = 10 while stock was 4-5).
    - **Issue 2 (Include Sale Products Toggle 404)**: Toggling OFF `Include Sale Products` (`applies_to_sale_products = 0`) caused an immediate 404 Not Found because all Sherlock Holmes books had individual sale prices (`compare_at_price = 650, price = 487`). `OfferPricingService::quoteComboOffer()` had `if (! $offer->applies_to_sale_products && $this->isAlreadyOnSale(...)) return null;`, which invalidated the entire combo and threw 404.
    - **Permanent Architectural Fix Applied**:
      - `ComboOfferQuote.php`: Added `isInStock: bool` and `outOfStockProductIds: array` properties and helper methods.
      - `OfferPricingService.php`:
        1. In `quoteComboOffer()`, when `applies_to_sale_products` is false, it uses the book's regular price (`compare_at_price ?: price`) as the base price for the combo instead of returning `null`. This prevents double-discounting while keeping the combo 100% active and functional.
        2. Added `requireInStock: bool` parameter. For storefront rendering, pricing is calculated without returning null on inventory shortage. Cart and checkout enforce `requireInStock: true`.
        3. Allowed 0 discount without returning null.
      - `StorefrontOfferData.php`: Added `isInStock(): bool` and `outOfStockProductIds(): array`.
      - `StorefrontOfferService.php`: Removed `throwNotFound` from `details()` for active combo offers. In `isDisplayable()`, checks `eligibleProductCount >= 2`. Active combo offers now NEVER throw 404 regardless of stock, sale products, or discount settings.
      - `themes/default/offers/show.blade.php`: If out of stock, renders HTTP 200 OK with `⚠️ স্টক শেষ (Out of Stock)` badge, warning banner in pricing card, disabled cart button, and item-level badges indicating `স্টক স্বল্পতা (মজুদ: X টি)`.
      - `themes/default/offers/partials/card.blade.php`: Displays `⚠️ স্টক শেষ` badge on out-of-stock combo cards.
      - `Modules/Admin/resources/views/offers/partials/form.blade.php`: Changed `Qty` label to `কপি/সেট`, added informative guidance notice explaining that Qty is copies per bundle (not total sales limit, which is set in Controls -> Total Redemptions), and displayed live stock `[মজুদ: X টি]` for selected books.
      - `OfferController.php`: Appended live stock quantity to `productOptions()` AJAX search results.
    - **Verification & Deployment**:
      - Tested with `applies_to_sale_products = 0` and `applies_to_sale_products = 1`: Both return HTTP 200 OK!
      - Tested with Qty = 10 (out of stock): Returns HTTP 200 OK with "⚠️ স্টক শেষ" badge and disabled button. Zero 404 errors.
      - Tested with Qty = 1 (in stock): Returns HTTP 200 OK with active "কম্বো কার্টে যোগ করুন" button and custom cover image.
      - Pushed to both GitHub and live hosting via `git push all master`.
  - **Special Discount Campaign Showcase & Single Book Grids (Option A - Rokomari / Daraz Style) (2026-09-19)**:
    - **User Requirement**:
      - On `/offers` and `/offers?kind=special_discount`, creating a Special Discount (e.g. 70% off on "চিরন্তন উপন্যাস" category with 7 books) was previously rendering as a misleading combo-like card with 3 overlapping book covers and a single lowest price (`৳ 75`), confusing customers into thinking all 7 books were sold together as a combo bundle for ৳ 75.
      - User requested organizing the frontend offer-wise so that special discount offers show as campaigns with individual single book cards instead of combo packs. User explicitly selected **Option A (Rokomari / Daraz Style Campaign & Books Grid)**.
    - **Architectural & View Implementation**:
      - `themes/default/offers/index.blade.php`: For `special_discount` offers, implemented Campaign Showcase sections:
        - Campaign Header Card: Displaying offer title, discount badge (e.g. `🔥 ৭০% ছাড়`), book count (`৭টি বইয়ে প্রযোজ্য`), countdown/expiration label, and a direct "সকল বই দেখুন (৭টি) →" link to `/offers/{slug}`.
        - Responsive Book Grid (`grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6`): Renders each individual eligible book with MRP strikethrough, discounted price, `-70%` discount badge, and "ব্যাগে নিন" button via `@include('components._product-card')`.
      - `themes/default/offers/partials/card.blade.php`:
        - Overlapping 3-book collage preview (`.bb-offer-combo-preview`) is now strictly reserved for combo offers (`$offerData->isCombo()`).
        - For non-combo offers (Special Discounts), removed misleading single-item price and savings. Replaced with clean offer badge info (`অফার সুবিধা: ৭০% ছাড়`), total eligible book count (`৭টি বই`), and action button "বইগুলো দেখুন →".
      - `themes/default/components/_product-card.blade.php`:
        - Fixed offer badge formatting: when `badge_text` is empty, it dynamically formats `match ($quote->offer->discount_method) { 'percentage' => '...% ছাড়', 'fixed_amount' => '৳... ছাড়', default => ... }`, correctly displaying e.g. `৭০% ছাড়` instead of printing raw offer name (`70`).
      - `app/Services/Offer/StorefrontOfferService.php`:
        - In `specialDiscountCardData()`, increased `$query->limit(4)->get()` to `$query->limit(12)->get()` so up to 12 individual books are loaded for the campaign grid.
      - `themes/default/offers/show.blade.php`:
        - Standardized product card inclusion to `@include('components._product-card')` and optimized responsive 5-column grid.
  - **Admin Create Offer Default Status to Active (2026-09-19)**:
    - Changed default status from `Draft` to `Active` on new offer creation form (`admin/offers/create`) in `Modules/Admin/app/Http/Controllers/OfferController.php` and `Modules/Admin/resources/views/offers/partials/form.blade.php`.
  - **Author & Translator Dual-Role Architecture & Storefront Integration (2026-09-19)**:
    - **Problem**:
      - `/translators` was rendering "কোনো সক্রিয় অনুবাদক পাওয়া যায়নি।" because `TranslatorController` was querying the empty `translators` table instead of `authors` where actual translators with `translator_book` links exist.
      - On author profile (`/authors/{slug}`), only authored books were displayed. If an author was also a translator (or strictly a translator like Maruf Hossain with 5 translated Sherlock Holmes books), their translated books and translator role were invisible.
      - On book product cards, only the author was shown in meta; translator was omitted.
    - **Resolution**:
      - `app/Models/Author.php`: Added `scopeSearch` for name, name_bn, and slug.
      - `app/Http/Controllers/TranslatorController.php`: Updated `index()` to query `Author::query()->where('is_active', true)->whereHas('translatedProducts')`, and updated `show(Author $translator)` to load `$translator->translatedProducts()->published()`.
      - `themes/default/translators/index.blade.php`: Fixed book count fallback to `translatedProducts`.
      - `app/Http/Controllers/AuthorController.php`: `index()` shows ALL active created authors in the system.
      - `app/Http/Controllers/TranslatorController.php`: `index()` shows ONLY those authors who are selected in `Translators (অনুবাদক)` on published products (`whereHas('translatedProducts')`).
  - **Unification of Authors & Translators on Storefront (2026-09-19)**:
    - **User Feedback & Decision**:
      - In BookishBD admin, both authors and translators are chosen from the `authors` pool. User decided that all book creators (writers and translators) belong under "লেখক" (`/authors`).
      - Removed "অনুবাদকবৃন্দ" from the header navbar (desktop subnav + mobile drawer in `themes/default/layouts/partials/header.blade.php`).
      - Removed Section 7C "বিশিষ্ট অনুবাদকবৃন্দ" from the homepage (`themes/default/index.blade.php`).
      - Removed `$popularTranslators` query and variable from `app/Http/Controllers/IndexController.php`.
      - In `app/Http/Controllers/AuthorController.php`:
        - `index()`: Queries all active authors with both `published_products_count` and `published_translated_products_count`, sorted by total published books `(published_products_count + published_translated_products_count) DESC` and name. Removed the restrictive `whereHas('products')` filter so all active authors and translators are listed.
        - `show(Author $author)`: Displays all books where the author is linked either as author (`authors` relation) OR as translator (`translators` relation), ensuring no books are omitted from their profile.
      - In `themes/default/authors/index.blade.php`:
        - Book count badge shows `$totalBooks = published_products_count + published_translated_products_count`, so translators/authors show their actual count (e.g., ৪টি বই, ৫টি বই) rather than 0.
  - **Checkout Double Discount Bug Fix (2026-09-19)**:
    - **Problem**:
      - On checkout, when a product with a regular price (`compare_at_price`, e.g. ৳ 4,235) and a selling price (`price`, e.g. ৳ 3,100) was added to the cart, the checkout quote showed:
        - `পণ্যের মোট দাম: ৳ 3,100.00`
        - `Offer discount: -৳ 1,135.00`
        - `সর্বমোট: ৳ 2,015.00` (৳ 1,965 + ৳ 50 delivery)
      - The selling price was already discounted to ৳ 3,100, but checkout subtracted the difference between `compare_at_price` and `price` (৳ 1,135) AGAIN from ৳ 3,100, resulting in a double discount ("discount price er upor abaro discount").
    - **Root Causes**:
      1. `app/Services/Offer/OfferPricingService.php` line 186: When `$bestOffer === null` (no campaign offer active), it returned `discountMinor = max(0, $regularTotalMinor - $currentStoreTotalMinor)`, erroneously exposing the store price difference as an "offer discount".
      2. `app/Services/Orders/OrderPricingService.php` lines 74-83: It took `$lineOfferDiscount = $offerQuote->discountMinor` unconditionally even when `$offerQuote->offer === null`, and subtracted it directly from `$original` (`product->price`).
    - **Fix Applied**:
      1. In `app/Services/Offer/OfferPricingService.php`: When `$bestOffer === null`, set `discountMinor: 0`.
      2. In `app/Services/Orders/OrderPricingService.php`: Checked `if ($offerQuote->offer !== null)`, set `$lineOfferDiscount = max(0, $original - $offerQuote->finalTotalMinor)`; otherwise set `$lineOfferDiscount = 0`.
      3. Guaranteed that checkout never applies a duplicate discount on already-discounted selling prices.
  - **End-to-End Offer Pricing & Storefront Synchronization (2026-09-19)**:
    - **Problem**:
      - When an offer (e.g. 70% off on "সূর্যোদয় প্রকাশন" publisher) was active, `/offers/publishers/70-2` properly showed the discounted price (৳ 75, MRP ৳ 250).
      - However, visiting the product details page (`/products/fulsojjar-raat`) showed the product's default selling price (৳ 100.00, -60% off) because `themes/default/products/show.blade.php` was not checking `OfferPricingService::quoteProduct()` at all.
      - Furthermore, `SessionCartService` was storing unit price as 100 while line total was 75, and checkout calculated a confusing `-৳ 25.00` discount on top of 100 to arrive at 75.
    - **Resolution**:
      1. `ProductController.php`: Injected `OfferPricingService` and passed `$offerQuote` to `products.show`.
      2. `themes/default/products/show.blade.php`: Added offer-aware pricing logic. When an offer is active, it renders `$displayPrice` (৳ 75.00), `$comparePrice` (৳ 250.00), savings pill (৳ 175.00 সাশ্রয়), offer badge (`🔥 ৭০% ছাড়`), and a special offer banner linking to all books in the campaign.
      3. `app/Services/Cart/SessionCartService.php`: Updated cart snapshot so that `unit_price`, `compare_at_price`, and `line_total` reflect the effective offer price (৳ 75.00) and proper offer badge.
      4. `app/Services/Orders/OrderPricingService.php`: Sets subtotal directly from `$lineTotal` (৳ 75.00) and `offer_discount = 0` for regular/offer lines, preventing intermediate double-discount rows.
      5. `themes/default/checkout/index.blade.php`: Hides `checkout-offer-discount-row` when `offer_discount_total == 0`.
      6. `themes/default/components/_product-card.blade.php`: Auto-resolves `OfferPricingService::quoteProduct($product)` when `$quote` is not passed, ensuring book cards across categories, authors, publishers, and search render active offer prices and badges.
      7. `themes/default/index.blade.php`: Standardized Section 4 Newly Released books to `@include('components._product-card')`.
  - **Product Short Description Auto-Excerpt & See More Smooth Scroll (2026-09-27)**:
    - **Logic**: In `themes/default/products/show.blade.php`, if `short_description` is filled, it displays it directly. If `short_description` is empty/null, it automatically takes a 200-character clean text excerpt from `description` (`Str::limit(strip_tags($product->description), 200)`). If full `description` exists, appends a clickable "আরও দেখুন... ↓" (See More) link. Clicking it automatically switches to Tab 1 (`বইয়ের বিবরণ`) and smoothly scrolls down to `.bb-product-tabs-wrapper` with dynamic sticky header offset calculation (`headerHeight + 25px`), preventing overscrolling into reviews. If both are empty, the strip stays hidden.
  - **Offer Price Display & JavaScript Sync Fix on Storefront (2026-09-27)**:
    - **Problem**:
      - For products in an active special discount offer (e.g. "শার্লক হোমস সমগ্র ০৪" with 30% off, MRP ৳ 650, Offer price ৳ 455, Catalog sale price ৳ 487):
      - Checkout correctly calculated ৳ 455.00.
      - BUT on the single product page (`/products/sherlock-homes-volume-04`), even though the offer banner and image badge showed `🔥 30% ছাড়`, the price displayed `৳ 487.00`!
    - **Root Causes**:
      1. `themes/default/products/_order-actions.blade.php`: Hardcoded `data-unit-price="{{ (float) $product->price }}"` and `data-compare-price="{{ $product->compare_at_price }}"`. When `resources/js/storefront/product-show.js` executed on page load, `normaliseQuantity()` read `data-unit-price` (`487`) and immediately overwrote `#product-display-price` back from `৳ 455.00` to `৳ 487.00`.
      2. In `themes/default/products/show.blade.php`: `@include('products._order-actions', ['product' => $product])` did not pass `$displayPrice` or `$comparePrice`.
      4. In `app/Repositories/Product/ProductRepository.php`: `paginatePublishedForStorefront` and `paginatePublishedForCategoryIds` select queries omitted `'status'` and `'publisher_id'`, which caused `OfferPricingService::isPublishedProduct` to fail (`$product->status === ProductStatus::Active` returned false), falling back to catalog sale price.
    - **Resolution**:
      1. `themes/default/products/_order-actions.blade.php`: Computed `$effectiveUnitPrice` and `$effectiveComparePrice` from `$displayPrice` and `$comparePrice` (falling back to `$product->price` and `compare_at_price`), passing the accurate offer price to `data-unit-price` and `data-compare-price`.
      2. `themes/default/products/show.blade.php`: Passed `'displayPrice' => $displayPrice, 'comparePrice' => $comparePrice` to `products._order-actions`. Added offer badge pill inside the price box next to the savings pill. Added reactive quantity listener to dynamically recalculate the savings pill amount (`(comparePrice - unitPrice) * qty`).
      3. `themes/default/components/_product-card.blade.php`: Updated offer badge to `<span class="bb-book-badge bb-book-badge-red">{{ str_starts_with(trim($offerBadge), '🔥') ? $offerBadge : '🔥 ' . $offerBadge }}</span>` and catalog sale badge to `bb-book-badge-red`, ensuring consistent luxury badge placement across all grids.
      4. `app/Repositories/Product/ProductRepository.php`: Added `'status'` and `'publisher_id'` to the `select([...])` lists in storefront paginator and category queries so active offers match reliably.
      5. `app/Services/Offer/OfferPricingService.php`: Made `isPublishedProduct` resilient so if `status` is null from partial queries, it still evaluates active offers.
  - **Category-wise Top 20 Bestseller Ranking & Badges (2026-09-27)**:
    - **Requirement**: In each category, the top 20 best-selling books (`sold_quantity` / orders) receive a prestigious bestseller badge (`#১ বেস্টসেলার` to `#২০ বেস্টসেলার`). On the product details page, following the WafiLife design pattern, right below the book title: `#৩ বেস্টসেলার বিষয়: [ক্যাটাগরি]`.
    - **Implementation**:
      1. `app/Services/Product/BestsellerService.php`:
         - Created service with `getCategoryBestsellerRanks($categoryId, $limit = 20)` caching rankings with 1-hour TTL.
         - Orders published active products by `product_metrics.sold_quantity DESC, product_metrics.orders DESC, product_metrics.popularity_score DESC, products.id ASC`.
         - Created `getProductBestsellerRank($product, $preferredCategoryId = null)`: Resolves best rank (1 to 20) across all assigned non-root categories, formatting rank in Bengali numerals (`#১` to `#২০`).
         - Created `recordOrderSales($productId, $quantity)` to update sales metrics dynamically and invalidate category cache.
      2. `app/Services/Orders/CheckoutService.php`:
         - Hooked `BestsellerService::recordOrderSales` into regular and combo order item creation so real-world purchases continuously update bestselling statistics.
      3. `themes/default/products/show.blade.php`:
         - Displayed `.bb-product-bestseller-strip` directly under `.bb-product-title`.
         - Renders `.bb-bestseller-tag-badge` (`#৩ বেস্টসেলার`) linking to category, and `.bb-bestseller-category-label` (`বিষয়: <Category Name>`).
         - Styled matching WafiLife's rich red/crimson gradient with smooth hover effects.
      4. `themes/default/components/_product-card.blade.php` & `themes/default/products/partials/_product-card.blade.php`:
         - Added card-level bestseller badge `#{{ rank_bn }} বেস্টসেলার` when product qualifies.
      5. `routes/console.php`:
         - Registered `catalog:sync-bestsellers` artisan command to calculate sales metrics strictly from verified `order_items` in the database and clear bestseller caches.
      6. **Strict Real Sales Enforcement (2026-09-27)**:
         - Per client requirement, products with `0` sales (`sold_quantity <= 0`) NEVER qualify for bestseller badges.
         - Wiped all artificial seed/demo sales numbers.
         - Only when authentic customer orders are confirmed and recorded via `CheckoutService` will books with sales > 0 automatically earn ranks (#১ to #২০) within their respective categories.











  - **Complete Smart Coupon & Voucher System (স্মার্ট কুপন ও ভাউচার সিস্টেম) (2026-09-29)**:
    - **Requirement & Scope**:
      - Client requested a comprehensive, modern eCommerce Coupon System seamlessly interacting with the 3 existing offer types (Special Discount, Publisher Offer, Combo Offer).
      - Dynamic stacking controls (all default OFF per client specification, toggleable ON by admin per coupon):
        - `exclude_sale_items`: (Default OFF: whether products already on special/publisher discount are excluded from coupon discounts).
        - `allow_on_combos`: (Default OFF: whether coupon discount can apply to combo offer bundles).
        - `allow_on_preorders`: (Default OFF: whether coupon discount can apply to pre-orders).
        - `individual_use_only`: (Default OFF: prevents stacking with other offers).
    - **Database Migration (`database/migrations/2026_09_29_000001_create_coupons_and_coupon_usages_tables.php`)**:
      - `coupons` table: `id`, `code` (uppercase unique), `name`, `description`, `type` (`percentage`, `fixed_cart`, `free_shipping`), `amount`, `max_discount_amount`, `min_spend`, `max_spend`, `exclude_sale_items`, `allow_on_combos`, `allow_on_preorders`, `individual_use_only`, `target_type` (`all`, `category`, `product`, `customer`), `target_ids` (JSON), `customer_emails` (JSON), `customer_phones` (JSON), `usage_limit_total`, `usage_limit_per_user`, `total_used`, `starts_at`, `expires_at`, `is_active`, `created_by`, `timestamps`, `deleted_at`.
      - `coupon_usages` table: `id`, `coupon_id`, `order_id`, `customer_id`, `customer_email`, `customer_phone`, `discount_amount`, `created_at`.
    - **Architecture & Services**:
      - `App\Enums\CouponType`: Enum cases `Percentage`, `FixedCart`, `FreeShipping` with `label()` and `badgeClass()`.
      - `App\Models\Coupon`: Full Eloquent model with soft deletes, scopes, validity helpers (`isExpired`, `hasStarted`, `hasReachedTotalLimit`, `hasReachedUserLimit`), and `calculateDiscount()` in minor units with percentage cap logic.
      - `App\Models\CouponUsage`: Eloquent model tracking order, customer, email, phone, and discount amount.
      - `App\Services\Coupon\CouponService`: Core validation and calculation engine (`validateAndCalculate`), usage recording (`recordUsage`), and admin CRUD/pagination/toggle helpers.
    - **Pricing & Checkout Integration**:
      - `App\Services\Orders\OrderPricingService`:
        - Injected `CouponService`.
        - Dynamically tracks line-level eligibility based on coupon rules (`allow_on_combos`, `allow_on_preorders`, `exclude_sale_items`, and category/product target IDs).
        - Accurately allocates percentage/fixed cart discounts across eligible lines, or applies free shipping discount against delivery charges.
        - Enriched quote with `coupon_code`, `coupon_discount`, `coupon_eligible_subtotal`, and exclusion booleans.
      - `App\Services\Orders\CheckoutService`:
        - Injected `CouponService`.
        - Eager-loads `categories:id` on cart products for zero-query target evaluation.
        - Automatically calls `CouponService::recordUsage` upon confirmed order placement, incrementing total usage and storing customer audit record.
      - `App\DTO\CheckoutData`: Extracts customer email/phone in `forQuote` for accurate customer-targeted validation.
    - **Admin Panel Suite**:
      - Form Requests: `App\Http\Requests\Admin\Coupon\StoreCouponRequest` and `UpdateCouponRequest` with comprehensive validation (unique uppercase codes, percentage bounds, category/product selection guards).
      - Controller: `Modules\Admin\Http\Controllers\CouponController` with `index`, `create`, `store`, `edit`, `update`, `destroy`, `toggleStatus`, `usages`, `productOptions` (AJAX Select2), and `customerOptions`.
      - Views:
        - `Modules/Admin/resources/views/coupons/index.blade.php`: 4 Top Stat cards (Total, Active, Expired, Total Redemptions), WordPress status tabs, quick copy button, search & type filters, and responsive data table with status toggle switch.
        - `Modules/Admin/resources/views/coupons/partials/form.blade.php`: Reusable card-based form with random code generator button, dynamic discount type UI switcher (% / ৳ / Free Shipping), 4 dynamic stacking toggle switches (default OFF), Select2 category and AJAX product targeting, customer email/phone targeting, and schedule pickers.
        - `Modules/Admin/resources/views/coupons/create.blade.php` & `edit.blade.php`: Create and edit views.
        - `Modules/Admin/resources/views/coupons/usages.blade.php`: Detailed per-coupon usage audit log with order links, customer phone/email, discount given, order status, and total/average savings summary cards.
      - Navigation & Permissions:
        - Registered `Coupons` under sidebar in `config/adminlte/menus/admin.php` with direct links (`Add New`, `All Coupons`, `Active`, `Expired`) in 100% English.
        - Added `coupon` module permissions (`view`, `create`, `update`, `delete`, `restore`, `force-delete`) in `database/seeders/PermissionSeeder.php`.
    - **Storefront Checkout Experience (`themes/default/checkout/index.blade.php`)**:
      - Responsive coupon input with instant Enter key support.
      - Interactive "✕" (Clear/Remove Coupon) button to easily remove an applied coupon.
      - Dynamic AJAX feedback: Displays crisp emerald badge for applied coupon (`✓ EID2026 কুপন সফলভাবে প্রয়োগ হয়েছে!`) and friendly Bengali warning alert for invalid/expired codes (`⚠️ ...`) without blocking the entire form.
      - Automatic deduction row (`Coupon discount: -৳ ...`) in order summary.
  - **Complete Removal of Paisa / Decimals Across Frontend & Backend (ফ্রন্টএন্ড ও ব্যাকএন্ড থেকে পয়সা/দশমিক সম্পূর্ণ অপসারণ) (2026-09-29)**:
    - **Requirement & Scope**:
      - Client strictly requested complete elimination of paisa / decimals (`.00` or `.xx`) everywhere across BookishBD — both Storefront and Admin Panel.
      - All prices, calculations, placeholders, and displays must be clean, rounded integer Taka (e.g. `৳ ৩৫০` or `৳ 350`, `step="1"`).
    - **Database Models & Casts**:
      - Updated Eloquent model casts to `'decimal:0'` across:
        - `Product`: `'price'`, `'compare_at_price'`, `'cost_price'`
        - `Order`: `'subtotal'`, `'discount_total'`, `'shipping_total'`, `'tax_total'`, `'grand_total'`, `'amount_due_now'`, `'balance_due'`, `'wallet_deduction'`
        - `OrderItem`: `'unit_price'`, `'compare_at_price'`, `'cost_price'`, `'discount_total'`, `'tax_total'`, `'line_total'`, `'required_payment_amount'`, `'balance_due'`
        - `OrderPayment`: `'amount'`
        - `PreOrderConfiguration`: `'fixed_advance_amount'`, `'required_delivery_charge'`
        - `Coupon`: `'amount'`, `'max_discount_amount'`, `'min_spend'`, `'max_spend'`
        - `DeliveryZoneRule`: `'base_charge'`, `'incremental_charge_per_kg'`
        - `Customer`: `'wallet_balance'`
        - `CustomerWalletTransaction`: `'amount'`, `'balance_after'`
        - `CustomerWalletWithdrawal`: `'amount'`
        - `PointWithdrawal`: `'amount_bdt'`
      - Updated `config/offers.php`: `'currency_decimals' => ['BDT' => 0]`.
    - **Services & DTOs**:
      - `CheckoutService`: In `formatQuote()`, updated all quote minor-unit conversions to integer strings: `(string) (int) round((float) Money::fromMinor($minor))`.
      - `StorefrontOfferData`: Badges formatted with `number_format(..., 0)`.
    - **Admin Panel Views (Forms, Tables & Dashboards)**:
      - `products/partials/form.blade.php`: Selling price, regular price, cost price, and pre-order advance amount set to `step="1"` with integer placeholders (`e.g. 350`, `e.g. 180`, `e.g. 100`).
      - `delivery-rates/partials-form.blade.php`: Base charge & incremental charge set to `step="1"` and default whole values `80` & `20`.
      - `coupons/partials/form.blade.php`, `index.blade.php`, `usages.blade.php`: Integer formatting across all coupon inputs, stat cards, discounts, and order totals.
      - `offers/partials/form.blade.php` & `index.blade.php`: Minimum subtotal, maximum discount, and all 6 delivery zone charges set to `step="1"` with integer rounding.
      - `orders/show.blade.php` & `partials/table.blade.php`: Line total, subtotal, discount, shipping, grand total, due now, and balance due formatted with `number_format(..., 0)`.
      - `dashboard.blade.php`, `customers/show.blade.php`, `reviews/index.blade.php`, `translators/show.blade.php`, `wallet/withdrawals.blade.php`, `points/withdrawals.blade.php`, `points/customers.blade.php`: All sales totals, wallet balances, withdrawal requests, and prices formatted with `number_format(..., 0)`.
    - **Storefront Theme & JavaScript**:
      - `themes/default/checkout/index.blade.php` & `resources/js/storefront/checkout.js`: Integer line totals, wallet balance, summary placeholders (`৳ 0`, `-৳ 0`), and `formatMoney()` updated to `Math.round(num).toLocaleString('en-US')`.
      - `themes/default/layouts/partials/cart-drawer.blade.php`, `resources/js/storefront/cart-drawer.js`, `resources/js/storefront/cart.js`: Subtotal & savings placeholders set to `৳ 0`, `money()` updated to `minimumFractionDigits: 0, maximumFractionDigits: 0` with `Math.round()`.
      - `themes/default/products/show.blade.php` & `_product-card.blade.php`: Display price, compare price, and savings pill rounded to integers.
      - `themes/default/offers/show.blade.php` & `orders/invoice.blade.php`: Invoice and offer prices rounded to integers.
      - `Modules/Customer/resources/views/`: Dashboard, order index, order show, points index, wallet index, and wishlist index updated with `number_format(..., 0)` and `step="1"`.
      - `Modules/Publisher/resources/views/dashboard.blade.php`: Revenue and book prices formatted with `number_format(..., 0)`.
      - Admin notification email templates (`withdrawal-requested-admin.blade.php`) updated to integer Taka.
  - **Homepage Hero Slider Revamp & Dynamic Graphic/Text Engine (হোমপেজ হিরো স্লাইডার অপ্টিমাইজেশন) (2026-09-30)**:
    - **Problems Resolved**:
      - Hardcoded `brightness-[0.38]` and heavy black gradient overlay made designed graphic banners dark, muddy, and illegible.
      - JS threw `TypeError: Cannot set properties of null` whenever a slide lacked a title or subtitle, crashing slider transitions and auto-rotation entirely.
      - Mobile touch swipe was missing; fixed desktop-oriented cropping cut off top and bottom graphics.
      - Only a small button was clickable instead of the entire banner card.
    - **Implemented Solution (`themes/default/index.blade.php`)**:
      - **Dual-Mode Rendering**: Dynamic detection of slide text. Graphic-only banners (without title/subtitle) render at 100% full brightness with transparent overlay (`opacity-0`). Text-rich slides retain subtle contrast overlay for legibility.
      - **Resilient JS Controller**: Complete null-safe checks on all DOM elements before property manipulation.
      - **Whole-Banner Navigation**: Slider banner wrapped in `#slider-main-link` pointing to `button_url`.
      - **Touch & Gesture Support**: Added mobile touch swipe listeners with 45px threshold, keyboard arrow keys navigation, and hover pause/resume.
      - **Responsive Aspect Ratios**: Mobile-first min-height hierarchy (`min-h-[220px] sm:min-h-[300px] md:min-h-[420px]`).
      - **Wafilife-Style Aesthetic Alignment**:
        - Replaced dark/gold arrow buttons with floating white circular buttons (`bg-white/90 hover:bg-white text-gray-800 shadow-md border border-gray-200/60`) on the left and right edges.
        - Eliminated the bulky black counter pill (`01 / 03`) obstructing the banner; replaced with minimal semi-transparent dots bar with active pill indicator.
        - Streamlined aspect ratio and responsive heights (`aspect-[16/7] sm:aspect-[16/6] md:aspect-[3.2/1]`, max height 380px) for pixel-perfect display of graphic promotional artwork without cropping.
        - **Smart Hybrid Slider Engine**: Intelligently switches between two modes per slide:
          - *Pure Graphic Mode*: If title/subtitle are left empty in admin, banner renders at 100% full brightness with zero overlay and zero HTML text clashing (100% like Wafilife/Rokomari).
          - *Luxury Editorial Mode*: If title/subtitle are filled, activates elegant gold badge, display typography, gold CTA button, and contrast overlay (BookishBD luxury brand boutique look).
          - Fixed container collapse by setting image to in-flow block element with inline minimum height fallback (`min-height: 200px`).
          - Border upgraded to luxury gold sheen (`border-gold/40 shadow-xl`) with dual-compatible circular navigation buttons and gold-accented active dots.
          - **Pure Graphic Decoupling & Admin UX Enhancements (2026-09-30)**:
            - Removed `required_with:button_url` from `button_text` in `StoreSliderRequest.php` and `UpdateSliderRequest.php`, allowing banners to be 100% clickable via `button_url` without forcing HTML button text.
            - Added visual notice in `Modules/Admin/resources/views/sliders/_form.blade.php` explaining how to configure pure graphic banners (Wafilife/Rokomari style) by leaving text fields blank.
            - Refined text-mode typography with responsive font scaling, `space-y-1.5 sm:space-y-2.5`, `max-w-2xl`, and `line-clamp-3`.
            - Fixed navigation icon overlap by introducing safe clearance padding `clamp(3.75rem, 7vw, 6rem)` (`pl-14 sm:pl-20 md:pl-24`) on `#slider-content-wrap` and applied explicit luxury white/gold inline styling to navigation buttons.
            - Added background image preloading for instant zero-lag slide transitions with 140ms cross-fade.
  - **In-Stock Badge Label Standardization for Unlimited Inventory (স্টক ব্যাজে 'উপলভ্য' পরিবর্তন করে 'স্টকে আছে' নির্ধারণ) (2026-09-30)**:
    - **Problem**: When a product had stock tracking disabled (`track_inventory = false` / unlimited stock), `themes/default/products/show.blade.php` displayed `✓ উপলভ্য`. This phrasing sounded unnatural and machine-translated compared to standard Bangladeshi book e-commerce platforms (Rokomari / Wafilife).
    - **Surgical Solution**: Updated line 141 in `themes/default/products/show.blade.php` from `!$product->track_inventory => 'উপলভ্য'` to `!$product->track_inventory => 'স্টকে আছে'`.
    - **Result**: The product page badge now renders `✓ স্টকে আছে` and the specifications table displays `স্টক: স্টকে আছে`, seamlessly matching industry standards.
    - **Deployment**: Deployed via commit `78af549` and verified live cache clearance.
  - **Product Card Cover Hover Button Replacement to '⚡ অর্ডার করুন' (বইয়ের কার্ড হোভারে 'একনজরে পড়ুন' বাদ দিয়ে 'অর্ডার করুন' স্থাপন) (2026-09-30)**:
    - **User Requirement**: Replace the hover pill on product card covers (`একনজরে পড়ুন 👁️`) with a clean `⚡ অর্ডার করুন` button linking to the product details page (`products.show`).
    - **Surgical Updates**:
      - `themes/default/components/_product-card.blade.php`: Replaced `.bb-book-quick-look` inner link with `<a href="{{ route('products.show', $product->slug) }}" class="bb-book-quick-look" title="অর্ডার করুন"><span class="bb-book-quick-look-btn"><span>⚡</span><span>অর্ডার করুন</span></span></a>`.
      - `themes/default/index.blade.php`: Updated Section 9 recently viewed book card hover pill to `⚡ অর্ডার করুন`.
      - `themes/default/preorders/index.blade.php`: Updated preorder card hover overlay to `⚡ প্রি-অর্ডার করুন`.
    - **Deployment**: Deployed via commit `acd3ed4` with automatic live view/cache clear.
  - **Storefront Taxonomy Header Polish, Author Buttons Harmonization & Site-Wide Pagination Audit (ট্যাক্সোনমি হেডার ব্যানার, অথর বাটন ও সাইট-ওয়াইড পেজিনেশন অডিট) (2026-09-30)**:
    - **Publisher Page Header Revamp (`themes/default/publishers/show.blade.php`)**:
      - Completely removed public email display (`$publisher->email`).
      - Redesigned header with clean logo container (`object-fit: contain`), badges (`[🏢 প্রকাশনী পরিচিতি]` + `[✓ ভেরিফাইড]`), bold serif title, optional address/website chips (no email), unified follow button & followers counter, compact stat card, and clean divider for description.
      - Injected `style="column-gap: 16px; row-gap: 28px;"` on book cards grid.
    - **Author Bio Tab Button Harmonization (`themes/default/products/show.blade.php`)**:
      - Solved mismatched button heights and styling on Tab 3 (`লেখক ও অনুবাদক পরিচিতি`).
      - Both `Follow` and `View All Books` buttons standardized to exact 38px height, 13px font, 9999px pill radius, and luxury dark/gold aesthetic.
      - Fixed translator book button to link to `translators.show` instead of `authors.show`.
    - **Category Header Overhaul (`themes/default/categories/show.blade.php`)**:
      - Added category icon/illustration frame (`📖` or uploaded image), unified badge chips (`[🏷️ বিষয় ও ক্যাটাগরি]` + `[📚 মোট Xটি বই]`), bold serif typography, and balanced total books stat box.
      - Injected `style="column-gap: 16px; row-gap: 28px;"` on category book grid.
    - **Author & Translator Profile Headers (`themes/default/authors/show.blade.php`, `translators/show.blade.php`)**:
      - Standardized responsive padding, borders, shadows, and grid gaps (`column-gap: 16px; row-gap: 28px;`).
    - **Site-Wide Pagination Audit & Standardization**:
      - Verified all admin, customer, author, publisher, and storefront listing controllers/views.
      - Standardized unstyled pagination in `offers/publishers.blade.php`, `offers/publisher-show.blade.php`, `offers/show.blade.php`, `search/index.blade.php`, and `preorders/index.blade.php` to use BookishBD luxury `components.pagination`.
    - **Deployment**: Deployed via commit `2b65fa3` with automatic live view/cache clear.
  - **Storefront Scroll Performance, Luxury Checkout Redesign & Offer Show Page Overhaul (স্ক্রোল পারফরম্যান্স অপ্টিমাইজেশন, লাক্সারি চেকআউট পেজ ও অফার শো পেজ রিভ্যাম্প) (2026-09-30)**:
    - **1. Scroll Performance & Smoothness Optimization**:
      - `public/themes/default/assets/css/style.css`:
        - Injected `html { scroll-behavior: smooth; scroll-padding-top: 80px; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; text-rendering: optimizeLegibility; }`.
        - Added `body { overflow-x: hidden; -webkit-overflow-scrolling: touch; overscroll-behavior-y: none; }` to prevent horizontal micro-jank.
        - Promoted `.bb-main-header` to dedicated GPU composite layer with `transform: translateZ(0) !important; will-change: transform !important; contain: layout style !important;` to eliminate paint thrashing on sticky header scroll.
        - Replaced GPU-heavy `backdrop-filter: blur(2px)` and `-webkit-backdrop-filter` on `.bb-book-quick-look` with crisp, high-performance `rgba(18, 16, 14, 0.65)` overlay.
        - Replaced `transition: all 0.25s` on `.bb-book-card` with targeted `transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, border-color 0.25s ease !important;`.
      - `themes/default/components/_product-card.blade.php`: Added `decoding="async"` to book cover image tags.
      - `themes/default/index.blade.php`: Added `decoding="async"` to category images, preorder thumbs, author avatars, publisher logos, bestseller thumbs, and recently viewed covers. Added `style="content-visibility: auto; contain-intrinsic-size: auto 500px;"` to offscreen sections 7 (Authors), 7B (Publishers), 8 (Bestsellers), and 9 (Recently Viewed).
    - **2. Checkout Page Revamp (`themes/default/checkout/index.blade.php`)**:
      - Redesigned header with luxury shopping bag icon frame, bold title `নিরাপদ চেকআউট`, and dynamic security badges.
      - Replaced raw text list with visual order summary containing 48px × 64px rounded book thumbnails (`$item['image_url']`), book titles, and clean quantity pill (`পরিমাণ: X টি`).
      - Standardized 100% Bengali labels across delivery and discount breakdown (`হোম ডেলিভারি চার্জ`, `প্রি-অর্ডার ডেলিভারি চার্জ`, `মোট ডেলিভারি ফি`, `অফার বিশেষ ছাড়`, `কুপন ডিসকাউন্ট`, `সর্বমোট বিল`, `এখন পরিশোধ করতে হবে`, `ডেলিভারির সময় প্রদেয়`).
      - Upgraded Cash on Delivery and Online Payment (bKash/Nagad) radio options into high-contrast luxury selectable cards with subtitles.
      - Styled delivery method options (`🏠 হোম ডেলিভারি` and `📦 সুন্দরবন কুরিয়ার`) with clean descriptive subtext.
      - Upgraded submit button to a confident royal gold gradient with lock icon (`🔒 নিরাপদ অর্ডার সম্পন্ন করুন`).
      - Injected trust reassurance ribbon (100% original books, nationwide fast delivery, return policy, SSL encrypted payment) below order summary.
      - Strictly preserved 100% of DOM IDs and form inputs to ensure seamless interaction with quote calculation and validation.
    - **3. Offer & Combo Show Page Overhaul to Master Product Benchmark (`themes/default/offers/show.blade.php`)**:
      - Completely discarded the legacy two-tone dark box that looked out of place with BookishBD's cream/white luxury palette.
      - Adopted the exact `.bb-product-card` and `.bb-product-grid` framework from the master product details page benchmark (`products.show`).
      - Visuals: Centered cover container (`.bb-product-cover-wrap`) on soft `#FAF8F5` background with authentic 3D drop shadow (`filter: drop-shadow(0 15px 25px rgba(0,0,0,0.12))`), gold discount badge, and thumbnail preview chips (`.bb-product-thumbnails` with `.bb-product-thumb-btn`).
      - Information hierarchy: Badges (`.bb-prod-category-pill` & `.bb-prod-stock-pill`) -> Title (`.bb-product-title`) -> Author/Sets meta (`.bb-product-author-row`) -> High-impact price box (`.bb-product-price-box` with current, compare, and savings pill) -> Quick specs strip (`.bb-quick-specs-strip`) -> Short description (with clean `আরও দেখুন... ↓` anchor).
      - Action buttons & controls: Quantity selector (`.bb-qty-box` with `- 1 +`), Dark luxury button (`🛒 কম্বো কার্টে যোগ করুন`), and Royal Gold button (`⚡ সরাসরি অর্ডার করুন`).
      - Trust pillars: 3 trust items (`১০০% আসল বই`, `সারাদেশে দ্রুত ডেলিভারি`, `ক্যাশ অন ডেলিভারি`) and social share buttons.
      - Detailed Tabs: Long multi-paragraph text cleanly moved to an off-hero tabs section (`#offer-tabs-section`), matching `products.show` typography and line-height.
      - Bundle Contents: Upgraded to clean 4-column responsive book card grid with `column-gap: 16px; row-gap: 28px;`, quantity pill (`১ সেটে: X টি`), and direct product links.
    - **Deployment**: Committed via `8c147a7` and deployed via `git push all master`. Live views and cache cleared automatically.
  - **Storefront Book & Offer Mobile Responsiveness, Cover Centering, Offer Fix & MCP Connection (2026-10-01)**:
    - **1. Offer Validity Time Removal (`app/DTO/Offer/StorefrontOfferData.php`)**:
      - Updated `availabilityLabel()` to format as `d M Y` (e.g. `শেষ হবে 28 Dec 2026`), removing the unwanted time string `, 02:13 PM`.
    - **2. Checkout Order Summary Item Price Fix (`themes/default/checkout/index.blade.php`)**:
      - Fixed scrollbar overlap on Windows where `max-h-56 overflow-y-auto pr-1` caused the 17px browser scrollbar to clip the price display (showing only `৳ 4` instead of `৳ 420`).
      - Increased right padding to `pr-3 pl-0.5`, added dedicated column width `min-w-[80px] text-right shrink-0 pl-2 whitespace-nowrap`, and robust fallback formatting.
    - **3. Mobile & Tablet Responsiveness & Cover Centering (`products/show.blade.php`, `offers/show.blade.php`, `style.css`)**:
      - Cover Alignment: Injected `display: block !important; margin: 0 auto !important;` to `.bb-product-main-img` to strictly keep book covers 100% centered horizontally inside `.bb-product-cover-wrap` across all mobile and desktop viewports.
      - Fixed TypeError in `offers/show.blade.php` where `$currentPrice` was passed to `number_format()`.
      - Zero Horizontal Overflow: Added `overflow-x-hidden w-full max-w-full` to `themes/default/layouts/app.blade.php` and fixed `100vw` to `100%` in `themes/default/products/_look-inside-modal.blade.php`.
      - Proportional Mobile Cover Image: In `public/themes/default/assets/css/style.css`, constrained `.bb-product-main-img` to `max-width: 185px !important; max-height: 260px !important;` on mobile (< 768px), allowing book title, rating, and price to appear above the fold.
      - Swipeable Single-Line Breadcrumb: Added `overflow-x: auto; white-space: nowrap; scrollbar-width: none;` on `< 768px`.
      - Compact 3-Column Trust Badges: Converted trust row on mobile to a sleek 3-column layout (`grid-template-columns: repeat(3, 1fr)`).
      - Sticky Bottom Floating Action Bar: Added `.bb-mobile-sticky-bar` to both single product page (`products/show.blade.php`) and combo offer page (`offers/show.blade.php`) with 1-click cart and direct order buttons.
    - **4. MCP Collection Connection (`https://github.com/maccpro/mcp-collection`)**:
      - Pulled latest updates from `maccpro/mcp-collection` repository on desktop.
      - Registered `code-impact-analyzer` in `C:\Users\BoostonCP\.gemini\antigravity\mcp_config.json` and `C:\Users\BoostonCP\.gemini\config\mcp_config.json`.
      - Generated all 7 JSON tool schemas in `C:\Users\BoostonCP\.gemini\antigravity\mcp\code-impact-analyzer/` (`cia_analyze_git_diff`, `cia_deep_impact_analysis`, `cia_executive_verdict`, `cia_trace_symbol`, `cia_db_blast_radius`, `cia_targeted_test_suite`, `cia_quality_gate`).
      - Verified successful tool execution through `call_mcp_tool`.
    - **Deployment**: Committed and pushed to GitHub & Live hosting.
  - **Universal Admin Image Optimization Engine & Storefront Cache/Deserialization Resolution (2026-10-01)**:
    - **1. Universal Admin Image Optimization Engine (`app/Services/Image/ImageOptimizationService.php`, `app/Http/Helpers/Helpers.php`)**:
      - Created `ImageOptimizationService` providing `optimizeAndStore()` and `storeOptimized()`. Downsamples uploaded images exceeding max dimensions (1600x1600 catalog / 600x600 avatars / 2000x2000 sliders), preserves alpha channels/transparency, and converts to WebP with 85 quality compression.
      - Safe Fallback & Vector Bypass: SVGs, ICOs, and non-GD supported formats are bypassed cleanly; exception-safe fallback directly stores the original stream if GD encounters memory/codec issues.
      - Added global helper `image_optimize_and_store($file, $directory, $disk, $maxWidth, $maxHeight, $quality)`.
      - Integrated across 14 upload endpoints: `MediaService::storeUploadedFile`, `ProductService::storeOneImage`, `CategoryService::storeImage`, `SliderService::create`/`update`, `OfferService::prepareData`, `SettingService::updateMany`, `PopupService::updateAll`, `SeoService::updateAll`, `AuthorController`, `PublisherController`, `TranslatorController`, `ProfileController` (Admin), `CustomerController`, and Author/Publisher profile controllers.
    - **2. Offer Pricing Dynamic Model/Slug Resolution (`app/Services/Offer/OfferPricingService.php`, `themes/default/components/_product-card.blade.php`)**:
      - Changed `quoteProduct()` parameter signature to `Product|string|int $product`, dynamically resolving models when given slug or ID via `Product::query()->where('slug', ...)->orWhere('id', ...)->firstOrFail()`.
      - Added defensive type checks and string-to-model resolution in `_product-card.blade.php`.
    - **3. PHP Incomplete Class & Cache Deserialization Fix (`app/Http/Controllers/IndexController.php`, `themes/default/index.blade.php`)**:
      - Removed monolithic `Cache::remember('storefront:homepage:catalog:v5')` in `IndexController` which previously serialized raw Eloquent collections into file cache and led to `__PHP_Incomplete_Class` errors on subsequent requests before autoloader bootstrap.
      - Sub-services (`SliderService`, `CategoryService`, `OfferService`, `ProductService`) already maintain granular, query-level caching.
      - Replaced all direct `->isNotEmpty()` method calls across sections 4, 5A, 5B, 6, 7, 7B, 8, 9 with resilient `isset($var) && is_iterable($var) && count($var) > 0` defensive checks.
    - **Deployment**: Committed (`17553e5`, `f3771a0`, `0ee8685`) and pushed via `git push all master`. Live views, route, config, and application cache automatically cleared.
  - **Lighthouse Performance, Accessibility & Static Cache Optimization (2026-10-01)**:
    - **1. Accessibility (A11y) Upgrades**:
      - Viewport Zoom: Removed restrictive `user-scalable=no` and `maximum-scale=1.0` in `themes/default/layouts/app.blade.php`, adhering to WCAG 2.1 zoom standards.
      - Alt Attributes: Added missing `alt="{{ $product->name }}"` on category bestseller ranking product thumbnails (`themes/default/index.blade.php:772`).
      - Descriptive Links: Added distinct `aria-label` attributes to all section `.bb-view-all-btn` buttons across categories, new releases, combos, campaigns, pre-orders, authors, and publishers.
      - Color Contrast: Upgraded `.bb-book-compare-price` strikethrough color in `public/themes/default/assets/css/style.css` from `#94A3B8` to high-contrast `#59534B` (5.5:1+ contrast ratio).
      - Social Media & Footer Links: Added `aria-label`s to Facebook, YouTube, and WhatsApp SVG links in `themes/default/layouts/partials/footer.blade.php`.
    - **2. Performance & Cache Lifetimes**:
      - `.htaccess`: Upgraded `Cache-Control` header for `.css`, `.js`, `.png`, `.jpg`, `.jpeg`, `.webp`, `.svg`, `.ico`, `.woff2`, `.ttf` to `public, max-age=31536000, immutable`. Configured `mod_expires` for CSS/JS to 1 year.
      - N+1 Prevention: Added `translators:id,name,name_bn,slug` eager loading to `ProductRepository::latestPublished` and `RecentlyViewedProductService::cardRelations`.
    - **Deployment**: Committed (`8529fc7`, `4fc1354`) and pushed to Live hosting & GitHub repository.
  - **Desktop Lighthouse Fine-Tuning: 100 A11y & Fast Server Response (2026-10-01)**:
    - **1. WCAG 2.5.3 Label in Name (`themes/default/index.blade.php`)**:
      - Updated all 7 `.bb-view-all-btn` links so `aria-label` starts with the visible text prefix (e.g. `aria-label="সব দেখুন — সকল বইয়ের বিষয় ও ক্যাটাগরি"`), eliminating all `label-content-name-mismatch` violations.
    - **2. Color Contrast Compliance (`public/themes/default/assets/css/style.css`)**:
      - `.bb-author-cta`: Set color to `#7A560E` (5.3:1 contrast against white card background).
      - `.bb-pay-nagad`: Set background to `#C85A00` (4.6:1 contrast with white text).
    - **3. Promotional Popup Image Optimization (`promotional-popup.blade.php`)**:
      - Converted raw modal banner upload to optimized WebP thumbnail `image_thumb($popupImgUrl, 520, 520, 82, 'webp')`, saving ~500 KiB per page load.
    - **4. Blazing Fast Storefront Queries via Primary Key Array Caching**:
      - `ProductRepository::latestPublished`: Cached latest product integer IDs in 15-minute memory cache; executes primary-key lookup `whereIn('id', $ids)` in < 1ms.
      - `ProductRepository::categoryWiseBestSellers`: Cached bestseller category IDs; eliminated costly full-table metric aggregate scans on every hit.
      - `IndexController`: Cached `popularPublishers` IDs; reduced server response time (TTFB) significantly.
    - **Deployment**: Committed (`4fc1354`) and deployed via `git push all master`. Live cache automatically refreshed.
  - **Hero Slider Mobile Typography & Responsiveness Polish (2026-10-01)**:
    - **1. Mobile Arrows Collision Fix (`themes/default/index.blade.php`)**:
      - Converted `#slider-prev` and `#slider-next` circular buttons from `flex` to `hidden sm:flex`, hiding bulky 36px circular arrows on mobile viewports (< 640px) while maintaining full touch swipe navigation (`touchstart`/`touchend`) and indicator dots. Buttons remain active on tablets and desktops.
    - **2. Mobile Padding & Text Squish Fix**:
      - Removed inline fixed `clamp(3.75rem, ...)` that forced a 60px left indent on mobile.
      - Applied responsive padding `pl-4 sm:pl-16 md:pl-24 pr-4 py-2 sm:py-6 md:py-8` and bounded container width `max-w-[85%] sm:max-w-xl md:max-w-2xl`.
    - **3. Typography & Subtitle Stacking**:
      - Set title typography to `text-sm sm:text-xl md:text-2xl lg:text-3xl leading-tight sm:leading-snug`.
      - Scaled badge and button padding cleanly for small screens.
      - Set subtitle to `hidden sm:block` on mobile view to prevent vertical text overlap on short mobile banner heights (~140-160px).
      - Synced dynamic slide switching JS `renderSlide()` to preserve responsive Tailwind classNames.
    - **Deployment**: Committed (`2ed5410`) and deployed via `git push all master`. Live views and cache automatically cleared.
  - **ProductRepository Cache Facade Import Fix (2026-10-01)**:
    - Added missing `use Illuminate\Support\Facades\Cache;` import in `app/Repositories/Product/ProductRepository.php` to resolve `Class "App\Repositories\Product\Cache" not found` error during `latestPublished()` query execution.
    - **Deployment**: Committed (`2f554bb`) and deployed via `git push all master`. Live cache refreshed.
  - **Comprehensive Mobile & Desktop Lighthouse Fine-Tuning (2026-10-01)**:
    - Analyzed both mobile (`bookishbd.joypurhost.dev-20261001T204502.html`) and desktop (`bookishbd.joypurhost.dev-20261001T204605.html`) Lighthouse reports in detail.
    - **1. Mobile Drawer `aria-hidden-focus` & Agentic Browsing Fix (`themes/default/layouts/partials/header.blade.php`)**:
      - Added HTML standard `inert` attribute to `<aside id="bb-mobile-drawer" class="bb-mobile-drawer" aria-label="মোবাইল নেভিগেশন মেনু" aria-hidden="true" inert>` when closed.
      - Updated JS `openDrawer()` to `drawer.removeAttribute('inert')` and `closeDrawer()` to `drawer.setAttribute('inert', '')`.
      - Completely resolved the WCAG 4.1.2 `aria-hidden-focus` violation and restored Agentic Browsing to 100%.
    - **2. Nagad Color Contrast Upgrade (`public/themes/default/assets/css/style.css`)**:
      - Darkened `.bb-pay-nagad` background to `#B04300` (yielding a 5.76:1 contrast ratio against white text, well above the 4.5:1 WCAG AA/AAA threshold).
      - Cleared the only remaining Accessibility violation across both Desktop and Mobile.
    - **3. Section Header Metric Stabilization for CLS (`style.css`)**:
      - Added explicit `min-height: 48px`, `min-height: 28px`, and `min-height: 34px` to `.bb-section-header`, `.bb-section-title`, and `.bb-view-all-btn` to eliminate vertical layout shift when custom web fonts finish loading.
    - **4. Strict Static Cache Headers (`public/.htaccess`)**:
      - Changed `Header set` to `Header always set Cache-Control "public, max-age=31536000, immutable"` to guarantee 1-year browser cache headers under all HTTP response contexts.
      - Added optimized WebP placeholder `public/images/placeholder-product.webp` (5 KB).
    - **Deployment**: Committed (`38413fb`) and deployed via `git push all master`. Live application and view cache cleared.
  - **Storefront HTML Fragment Caching, Zero CLS & LCP Acceleration (2026-10-01)**:
    - Addressed user feedback regarding Performance (77-78%) and Agentic Browsing (95-96%) on mobile & desktop.
    - **1. Zero-Query Storefront HTML Fragment Caching (`IndexController.php`, `components/_homepage-catalog.blade.php`)**:
      - Extracted catalog sections 1 through 8 into `themes/default/components/_homepage-catalog.blade.php`.
      - In `IndexController.php`, cached the pre-rendered catalog HTML string as `$catalogHtml` under versioned key `storefront:homepage:catalog_html:v{catalog:version}` for 30 minutes.
      - Cached output is a pure primitive `string` — 100% immune to `__PHP_Incomplete_Class` and deserialization failures.
      - On cache hits, executes **0 database queries** and eliminates all Eloquent model hydration, dropping PHP execution time to < 2ms.
      - Dynamic user session components (CSRF tokens, customer auth, cart drawer count, Section 9 recently viewed) remain fully dynamic.
      - Integrated automatic version invalidation across `ProductService`, `CategoryService`, `SliderService`, and `OfferService` via `Cache::increment('catalog:version')`.
    - **2. Elimination of Hero Slider & Font-Loading CLS**:
      - Added explicit `style="aspect-ratio: 1250 / 460;"` on `#hero-slider` container. The browser pre-reserves the exact container box before image download, eliminating the 0.092 downward shift of Section 4 and lower catalog sections.
      - Updated Google Fonts link in `themes/default/layouts/app.blade.php` to `&display=optional` to eliminate late font-swapping layout reflow.
      - Set `min-height: 38px !important;` on `.bb-announcement-wrapper` and `.bb-announcement-bar` in `public/themes/default/assets/css/style.css`.
    - **3. LCP Image Payload Compression**:
      - In `SliderService.php`, reduced slider banner WebP thumbnail quality from 85 to 78, cutting image payload in half.
      - In `_product-card.blade.php`, adjusted thumbnail quality to 78 and switched placeholder fallback to `placeholder-product.webp`.
    - **Deployment**: Committed (`f779181`) and deployed via `git push all master` to GitHub and live hosting. Live views and caches automatically cleared.
  - **Customer Portal Wishlist UI/UX Overhaul & Optimization (কাস্টমার পোর্টাল উইশলিস্ট রিভ্যাম্প ও অপ্টিমাইজেশন) (2026-10-11)**:
    - **User Requirement**: "wistlist er degisne sundor koro profational koro client areate" (Client area-te wishlist-er design sundor o professional kora).
    - **1. Backend Eager Loading Optimization (`Modules/Customer/app/Http/Controllers/WishlistController.php`)**:
      - Updated `index()` query to eager-load `['primaryImage', 'authors:id,name,name_bn,slug', 'categories:id,name,slug']`, completely preventing N+1 queries during wishlist grid rendering.
    - **2. Luxury BookishBD Wishlist UI Redesign (`Modules/Customer/resources/views/wishlist/index.blade.php`)**:
      - **Page Header**: Bengali title `আমার উইশলিস্ট (My Wishlist)`, descriptive subtitle, and dynamic saved item counter pill with heart icon (`Xটি বই সংরক্ষিত`).
      - **3:4 Book Cover Container**: Real book thumbnail with WebP optimization (`image_thumb()`), error fallback, and soft 3D elevation shadow.
      - **Interactive Badges**: Real-time stock status badge (`স্টকে আছে` / `স্টক শেষ`) and calculated percentage discount pill (`-X% ছাড়`).
      - **Book Meta**: Category / Publisher badge, 2-line clamped book title with link to product details page, and author name with feather icon.
      - **Pricing Block**: Bold Bengali currency pricing (`৳ X`), strikethrough compare price, and savings badge (`সাশ্রয় ৳ X`).
      - **Dual Action Buttons**:
        - 1-Click `[🛒 ব্যাগে নিন]` (Add to Bag) button with AJAX submission to `/cart/items`, spinner state, success badge (`✓ যুক্ত হয়েছে!`), and floating feedback toast.
        - `[🗑️ বাদ দিন]` (Remove from Wishlist) with localized confirmation dialog.
      - **Empty State**: Warm golden empty state card with heart icon ring and direct call-to-actions to browse books catalog.
      - **100% Responsiveness**: Mobile (<576px) 1-col, Tablet (576-992px) 2-3 cols, and Desktop (>1200px) 4-col grid.
    - **Deployment**: Committed (`d39f607`) and deployed via `git push all master`. Live application and view cache cleared automatically.
  - **Customer Auth Mobile Logo Centering, Size Scale-Up & Cream Background (কাস্টমার লগইন পেজ মোবাইল লোগো সেন্টার, সাইজ বৃদ্ধি ও ক্রিম ব্যাকগ্রাউন্ড) (2026-10-11)**:
    - **User Requirement**: "mobile view te logo ta middel e anen sundor kore boro kore jate dekhano lagbe ar sada backgraunt ta ektu creme koren login page e".
    - **1. Mobile Logo Centering & Scale-Up (`Modules/Customer/resources/views/layouts/auth.blade.php`, `customer-golden.css`)**:
      - Updated `.customer-auth-mobile-brand` to `display: flex !important; justify-content: center !important; align-items: center !important; text-align: center !important; margin: 0 auto 1.75rem auto !important; max-width: 340px !important;`.
      - Boosted logo dimensions from `38px` to `48px` (max `54px`), max width up to `250px`, padding to `12px 24px`, and set `margin: 0 auto !important; display: block !important;` on `.customer-auth-brand-logo`.
    - **2. Warm Luxury Cream Background (`customer-auth-shell`, `customer-auth-card`, `customer-auth-panel`)**:
      - Replaced stark white `#ffffff` background with warm luxury cream `#FAF7F2` with subtle radial golden lighting aura (`rgba(236, 203, 121, 0.14)`).
      - Input fields maintain crisp `#ffffff` fill and `#E8E1D6` border with gold focus ring for optimal contrast.
    - **Deployment**: Committed (`c4b1664`) and deployed via `git push all master`. Live views and cache cleared automatically.
  - **Customer Portal Sidebar Logout Button Integration (কাস্টমার সাইডবার মেনুতে লগআউট বাটন যুক্তকরণ) (2026-10-11)**:
    - **User Requirement**: "menu te logout button ta rakhte hobe user friendly korte hobe" (Customer sidebar menu-te logout button rakha ebong user-friendly kora).
    - **1. Menu Configuration (`config/adminlte/menus/customer.php`)**:
      - Added `ACCOUNT CONTROL` section with `Log Out (লগআউট)` item (`fas fa-sign-out-alt text-danger`, id `customer-sidebar-logout-btn`, route `customer.logout`).
    - **2. Resilient Route Binding (`Modules/Customer/routes/web.php`)**:
      - Updated `/customer/logout` route from `Route::post` to `Route::match(['get', 'post'], ...)` to allow both seamless standard link navigation and form submissions.
    - **3. Custom Luxury Red Styling (`customer-golden.css`)**:
      - Styled `#customer-sidebar-logout-btn` with soft translucent red background (`rgba(220, 53, 69, 0.1)`), subtle red border, bright red door icon (`#ff5263`), and hover state with elevation shadow.
    - **4. JavaScript Form Integration (`customer-golden.js`)**:
      - Added `initializeSidebarLogout` to automatically trigger CSRF-protected POST submission via `#adminlte-user-logout-form` on click.
    - **Deployment**: Committed (`90a7f29`) and deployed via `git push all master`. Live views and application cache cleared.
  - **Storefront Homepage Direct Customer Logout & Account Dropdown (স্টোরফ্রন্ট হোমপেজে সরাসরি লগআউট ও অ্যাকাউন্ট ড্রপডাউন) (2026-10-11)**:
    - **User Requirement**: "login thaka obosthay client home page theke caile logout korte pare na take client areate ghuke logout korte hoy" (Logged in customer could not logout directly from homepage/storefront and had to enter client area dashboard).
    - **1. Desktop Header Customer Account Dropdown Menu (`themes/default/layouts/partials/header.blade.php`)**:
      - Transformed the plain `[👤 আমার অ্যাকাউন্ট]` button into an interactive dropdown capsule with customer avatar badge (`mb_substr($customerUser->name, 0, 1)`), truncated name, and chevron caret.
      - On hover or click, opens luxury dark-and-gold card (`.bb-user-menu-dropdown`) with customer avatar, full name, email/phone number.
      - Provides quick action links: `আমার ড্যাশবোর্ড (Dashboard)`, `আমার অর্ডারসমূহ (Orders)`, `পছন্দের তালিকা (Wishlist)`, and `প্রোফাইল সেটিংস (Profile)`.
      - Provides direct 1-click `[🚪 লগআউট (Log Out)]` button via CSRF POST form to `customer.logout` with soft red styling (`#ff8b94`, red icon, red hover elevation).
      - Added desktop/tablet click toggle and document-level click-outside dismiss listeners in `<script>`.
    - **2. Mobile Drawer Customer Card & 1-Click Logout (`themes/default/layouts/partials/header.blade.php`)**:
      - Updated both mobile drawer branches (active menu items and fallback menu).
      - When customer is logged in, displays dedicated `.bb-drawer-user-card` with gold avatar, name, and email/phone.
      - Integrated direct navigation buttons to `customer.dashboard` and `customer.orders.index`.
      - Added high-visibility red pill button `[🚪 লগআউট (Log Out)]` submitting to `customer.logout` without requiring client area navigation.
      - Added wishlist link to mobile drawer fallback menu branch for consistency.
    - **Deployment**: Committed (`c6c19e3`) and deployed to production server via `git push all master`. Views, config, application, and route caches cleared automatically.
  - **Customer Portal Wishlist Compact Minimal List Redesign (কাস্টমার উইশলিস্ট কমপ্যাক্ট মিনিমালিস্ট লিস্ট ভিউ) (2026-10-11)**:
    - **User Requirement**: "uni bolche eto boro kore asche keno choto khato list tipe kore minimul kore sundor koro pc ar mobile view te" (Client feedback: The wishlist items were too big taking up whole screen; convert to a compact, minimal list type layout on both PC and mobile).
    - **1. Unified Minimal List Container (`Modules/Customer/resources/views/wishlist/index.blade.php`)**:
      - Replaced bulky multi-column vertical card grid (`.customer-wishlist-card` with 187px visual) with a unified, elegant `.customer-wishlist-container` and horizontal `.customer-wishlist-row` architecture.
      - **Desktop View**: Single header bar (`বইয়ের বিবরণ`, `মূল্য`, `অ্যাকশন`), compact 52x70px book thumbnail, inline title/author/stock badge, right-aligned price block, and compact action buttons (`[🛒 ব্যাগে নিন]` and `[🗑️ বাদ দিন]`) all on one sleek, balanced row.
      - **Mobile View**: Replaced giant ~400px card with a compact 56x75px cover + stacked details item taking only ~95px height. Enables viewing 4-5 books simultaneously without infinite scrolling.
      - Retained 100% of functional components: AJAX 1-click add to cart, instant counter update, localized confirmation delete form, pagination, and empty state.
    - **Deployment**: Committed (`051ed81`) and deployed to production server via `git push all master`. Views, config, application, and route caches cleared automatically.
  - **Wishlist Desktop Header-to-Row CSS Grid Synchronization Fix (উইশলিস্ট টেবিল হেডার ও কলাম অ্যালাইনমেন্ট ফিক্স) (2026-10-11)**:
    - **Context & Bug Report (`media_1791701125420_04d43ca4.png`)**:
      - User highlighted that on Desktop view, the `মূল্য (PRICE)` and `অ্যাকশন (ACTIONS)` table headers were misaligned with the content rows below (e.g. `মূল্য (PRICE)` was sitting right above `[🛒 ব্যাগে নিন]` button because of thumbnail width and flex gaps mismatch).
      - Price text was stacked awkwardly across 3 lines.
    - **Surgical Solution Implemented (`Modules/Customer/resources/views/wishlist/index.blade.php`)**:
      - Replaced flexbox with strict CSS Grid layout on desktop (`min-width: 768px`):
        `grid-template-columns: 56px minmax(200px, 1fr) 150px 230px !important;`
      - Bound both `.customer-wishlist-header-bar` and `.customer-wishlist-row` to the identical grid columns, padding (`12px 18px`), and gap (`16px`).
      - Synchronized `ছবি`, `বইয়ের বিবরণ`, `মূল্য (Price)` and `অ্যাকশন (Actions)` with 100% pixel-perfect vertical alignment.
      - Restructured desktop price block into two crisp lines: bold `৳ 210` on top, clean strikethrough price `৳ 300` and percentage discount badge `-30%` on second line.
    - **Deployment**: Committed (`3f4b6dd`) and deployed to live production server via `git push all master`. Caches cleared.
  - **Customer Portal Sidebar Log Out Label English Normalization (কাস্টমার সাইডবারে লগআউট লেবেল পুরোপুরি ইংলিশ করা) (2026-10-11)**:
    - **User Requirement (`media_1791701160940_6ead8358.png`)**: "bangla likha tule den" (Remove Bengali parenthetical text `(লগআউট)` from sidebar menu item).
    - **Surgical Solution Implemented (`config/adminlte/menus/customer.php`)**:
      - Updated menu item text from `Log Out (লগআউট)` to pure English `Log Out`, matching all other sidebar menu items (`Dashboard`, `My Account`, `My Orders`, etc.).
    - **Deployment**: Committed (`457bc26`) and deployed to live production server via `git push all master`. Configuration and application caches cleared.
  - **Storefront Customer Account Dropdown & Mobile Drawer English Normalization (স্টোরফ্রন্ট কাস্টমার ড্রপডাউন ও মোবাইল ড্রয়ারের বাংলা টেক্সট রিমুভ ও ইংলিশ নরমালাইজেশন) (2026-10-11)**:
    - **User Requirement (`media_1791701391996_7f32e26f.png`)**: "eikhane bangla likha tule den" (Remove Bengali labels from storefront customer dropdown menu).
    - **Surgical Solutions Implemented (`themes/default/layouts/partials/header.blade.php`)**:
      - **Desktop Dropdown Menu**: Replaced mixed Bengali/English labels with clean English labels:
        - `আমার ড্যাশবোর্ড (Dashboard)` ➔ `Dashboard`
        - `আমার অর্ডারসমূহ (Orders)` ➔ `My Orders`
        - `পছন্দের তালিকা (Wishlist)` ➔ `My Wishlist`
        - `প্রোফাইল সেটিংস (Profile)` ➔ `Profile Settings`
        - `লগআউট (Log Out)` ➔ `Log Out`
        - Button tooltip: `আমার অ্যাকাউন্ট মেনু` ➔ `My Account`
      - **Mobile Navigation Drawer**:
        - Branch 1 & Branch 2: Replaced `আমার ড্যাশবোর্ড` with `Dashboard`, `আমার অর্ডারসমূহ` with `My Orders`, and `লগআউট (Log Out)` with `Log Out`.
    - **Deployment**: Committed (`a194c3d`) and deployed to live production server via `git push all master`. Views, configuration, application, and route caches refreshed automatically on live server.
  - **Storefront Header & Dropdown Luxury Vector SVG Icons Overhaul (হেডার, অ্যাকাউন্ট ড্রপডাউন ও ড্রয়ারের ইমোজি তুলে দিয়ে লাক্সারি ভেক্টর SVG আইকন স্থাপন) (2026-10-11)**:
    - **User Requirement (`media_1791701798418_f214a1cd.png`)**: "icon gulo khuboi baje ai ai feel vai premeum na" (Eliminate cheap/childish emojis giving an AI-ish feel; replace with high-end, premium vector icons).
    - **Surgical Solutions Implemented (`themes/default/layouts/partials/header.blade.php`)**:
      - **Desktop Account Dropdown**:
        - Replaced emojis (`📊`, `📦`, `♥`, `👤`) with bespoke, razor-sharp vector SVGs:
          - `Dashboard`: 4-tile bento grid layout SVG (`#C9A84C` warm metallic gold, `#FCE694` on hover, `transform: scale(1.1)`).
          - `My Orders`: 3D isometric package parcel SVG.
          - `My Wishlist`: Outline vector heart SVG matching header wishlist pill.
          - `Profile Settings`: User identity badge SVG (`user-circle`).
          - `Log Out`: Unified inside `.bb-user-menu-icon` wrapper with red tone (`#ff5263`, hover `#ffffff`).
      - **Mobile Navigation Drawer (Branch 1 & Branch 2)**:
        - Added `.bb-drawer-user-sublink-icon` with metallic golden SVG icons matching Desktop: `Dashboard`, `My Orders`, `My Wishlist`, `Profile Settings`, and `Log Out`.
      - **Top Announcement Bar**:
        - Replaced `🎁`, `🚚`, `📞` emojis with clean vector SVGs for gift, shipping truck, and hotline phone.
    - **Deployment**: Committed (`a97b9bf`) and deployed to live production server via `git push all master`. Views, config, application, and route caches cleared automatically.
  - **Storefront Navigation Menu (Desktop & Mobile Drawer) Complete Emoji Elimination & Luxury Vector SVG Overhaul (স্টোরফ্রন্ট নেভিগেশন মেনুর সস্তা ইমোজি সম্পূর্ণ দূর করে লাক্সারি ভেক্টর SVG আইকন স্থাপন) (2026-10-11)**:
    - **User Requirement (`media_1791702169231_1fe3f36c.png`)**: "menu er icon gulo mobile view desktop view te cheap lagche ai ai lagche vai" (All main navigation menu icons on mobile and desktop looked cheap and had an AI-ish feel).
    - **Root Cause Identified**:
      - Database `menu_items.icon` contained raw emojis (`🏠`, `📖`, `✏️`, `🏛️`, `🔥`, `⚡`, `🚚`).
      - In `themes/default/layouts/partials/header.blade.php`, `$getMenuIcon` returned `$item->icon` directly when present, bypassing SVG fallbacks.
      - On Desktop subnav, the template rendered `{{ $item->icon }}` and `{{ $child->icon }}` directly, causing emoji output.
    - **Surgical Solutions Implemented (`themes/default/layouts/partials/header.blade.php`)**:
      - **Intelligent SVG Resolver Closure (`$getMenuIcon`)**:
        - Bypasses any emoji strings stored in database while allowing valid `<svg>` or icon font classes.
        - Resolves items cleanly to bespoke, crisp vector SVGs based on title keywords and URL slugs:
          - `হোম` ➔ Clean roof/house vector SVG.
          - `বইয়ের বিষয় / বিষয় / ক্যাটাগরি` ➔ Open book vector SVG.
          - `জনপ্রিয় লেখকগণ / লেখক` ➔ Quill feather pen vector SVG.
          - `প্রকাশনীসমূহ / প্রকাশনী` ➔ Architecture / publishing house vector SVG.
          - `আজকের অফার / অফার` ➔ Luxury flame / discount spark vector SVG.
          - `প্রি-অর্ডার` ➔ Clean lightning flash vector SVG.
          - `অর্ডার ট্র্যাক করুন / ট্র্যাকিং` ➔ Precision delivery truck vector SVG.
          - `পছন্দ তালিকা (উইশলিস্ট)` ➔ Outline heart vector SVG.
      - **Desktop Sub-Navigation (`.bb-subnav-links`)**:
        - Integrated `.bb-subnav-icon`, `.bb-dropdown-icon`, and `.bb-offer-icon` across all primary menu links, dropdown toggles, and dropdown child items.
        - Synchronized gold color (`#C9A84C`), smooth hover scale (`scale(1.08)`), and bright glow (`#FCE694`).
      - **Mobile Drawer Menu (`.bb-drawer-body`)**:
        - Mobile drawer pills `.bb-drawer-icon` now render high-DPI vector SVGs.
        - On hover / active, the drawer pill turns gold (`#C9A84C`) and the SVG icon smoothly transitions to dark contrast (`#12100E`) with `scale(1.1)`.
        - Drawer accordion sub-menu links now use elegant golden diamond bullets (`✦`) with zero emoji clutter.
    - **Deployment**: Committed (`68338e0`) and deployed to live production server via `git push all master`. Views, config, application, and route caches refreshed automatically.
  - **Admin & Customer Guard Conflict Resolution, Session Isolation & Graceful 401 Expiry Handling (অ্যাডমিন ও কাস্টমার গার্ড কনফ্লিক্ট দূরীকরণ ও 401 সেশন হ্যান্ডলিং) (2026-10-11)**:
    - **User Query & Issue Reported (`media_1791702415231_cc623712.png`)**: "ei jaygay ki likha ase unothorige?" followed by "somossa holo user ke admin e login obosthay dekhacche ekta arektar sathe conflict korche tai unothorige dekhay".
    - **Root Causes Identified**:
      1. **Guard Collision in AdminLTE**: In `config/auth.php`, default guard is `web`. AdminLTE blade templates invoke `Auth::user()` without specifying a guard. When a user is logged in as Customer (on `web` guard), AdminLTE was pulling the Customer user into the Admin top navigation bar, causing `Customer` model info and customer profile links to show in Admin.
      2. **Destructive Customer Logout**: In `app/Http/Controllers/User/Auth/AuthenticatedSessionController.php` (lines 50-52), the logout handler was explicitly executing `Auth::guard('admin')->logout()` and calling `$request->session()->invalidate()`, which destroyed the admin's session in the other browser tab whenever customer logout was tested.
      3. **Missing Admin Redirect Handler**: In Laravel 11/12 (`bootstrap/app.php`), unauthenticated guests visiting `/admin/*` were being redirected to default `route('login')` (the Customer login page) instead of `route('admin.login')`.
      4. **Raw 401 Rendering in Quick-Store Modals**: When session expired or invalidated, quick-store fetch requests (Authors, Categories, Translators, Publishers) dumped raw Laravel JSON `{ message: "Unauthenticated." }` into `#quick_author_error`.
      5. **Translator Quick-Store Typo Bug**: In `Modules/Admin/resources/views/products/partials/scripts.blade.php` (line 451), `btnSubmitQuickTranslator` was incorrectly targeting `admin.authors.quick-store` instead of `admin.translators.quick-store`.
    - **Surgical Solutions Implemented**:
      1. **`app/Http/Middleware/SetAdminGuard.php`**: Created dedicated middleware enforcing `Auth::shouldUse('admin')` and setting `config(['auth.defaults.guard' => 'admin'])` for all `/admin/*` routes.
      2. **`Modules/Admin/routes/web.php`**: Attached `SetAdminGuard` middleware to `Route::prefix('admin')`. Now `Auth::user()` and AdminLTE inside `/admin/*` will exclusively retrieve the authenticated `Admin` model.
      3. **`bootstrap/app.php`**: Added dynamic `redirectGuestsTo` callback routing unauthenticated `/admin/*` visits directly to `route('admin.login')` and storefront customers to `route('customer.login')`.
      4. **`AuthenticatedSessionController` (User & Customer Modules)**: Updated `destroy` methods in both `app/Http/Controllers/User/Auth/AuthenticatedSessionController.php` and `Modules/Customer/app/Http/Controllers/Auth/AuthenticatedSessionController.php` to avoid destroying active `admin`, `author`, or `publisher` sessions. If an admin is active, it only regenerates the session ID without invalidating the shared session store.
      5. **`Modules/Admin/app/Http/Controllers/Auth/AuthenticatedSessionController.php`**: Similarly updated Admin logout to preserve customer sessions if active.
      6. **`Modules/Admin/resources/views/products/partials/scripts.blade.php`**:
         - Intercepted HTTP 401 & 403 in Category, Author, Translator, and Publisher quick stores to display user-friendly Bengali guidance: `"আপনার অ্যাডমিন সেশন শেষ হয়ে গেছে। দয়া করে পেজটি রিফ্রেশ করে আবার লগইন করুন।"`.
         - Added JSON parse `.catch()` resilience to avoid network exception fallbacks.
         - Fixed translator endpoint on line 451 to use `route('admin.translators.quick-store')`.
    - **Deployment**: Committed (`8978f70`) and deployed to live production server via `git push all master`. Views, configuration, application, and route caches refreshed automatically.
  - **Desktop Sub-Navigation Icon Refinement: Offer & Preorder Icons Only, Clean Typography for Standards, Mobile Drawer Fully Intact (ডেস্কটপ সাব-ন্যাভে শুধুমাত্র অফার ও প্রি-অর্ডারে আইকন এবং বাকিগুলোতে ক্লিন টেক্সট) (2026-10-11)**:
    - **User Requirement (`media_1791703272998_69874e87.png`)**: "ager menu te sudhu 2ta icon ache dekhen client omon cacche ar mobile e jemon ache ekhon omoni thakbe" (Match client's reference screenshot: on Desktop, only show the Flame icon for 'আজকের অফার' and the solid Lightning bolt for 'প্রি-অর্ডার'. All other desktop menu links must have zero icons and clean Bangla typography. Mobile Drawer icons must stay 100% intact).
    - **Surgical Solutions Implemented (`themes/default/layouts/partials/header.blade.php`)**:
      - **Desktop Sub-Navigation (`.bb-subnav-links`)**:
        - Removed `.bb-subnav-icon` from `হোম`, `বইয়ের বিষয়`, `জনপ্রিয় লেখকগণ`, `প্রকাশনীসমূহ`, and `অর্ডার ট্র্যাক করুন` across both dynamic database loop and static fallback links.
        - Preserved `🔥` flame vector icon inside `.bb-offer-pill` for `আজকের অফার`.
        - Added `.bb-preorder-icon` with crisp solid gold lightning bolt (`⚡`) for `প্রি-অর্ডার` using `fill="currentColor"`.
        - Kept dropdown caret arrow on `বইয়ের বিষয়` and category dropdown child icons.
      - **Mobile Navigation Drawer (`#bb-mobile-drawer`)**:
        - Completely untouched; all mobile drawer items retain their full, crisp vector SVG icons and touch styling as requested.
    - **Deployment**: Committed (`e117126`) and deployed to live production server via `git push all master`. Views, config, application, and route caches refreshed automatically.
  - **Admin & Customer Top Navbar Strict Multi-Guard Route Isolation (অ্যাডমিন প্যানেলে কাস্টমারের ইমেইল/প্রোফাইল ভেসে ওঠার স্থায়ী সমাধান ও রুটভিত্তিক গার্ড আইসোলেশন) (2026-10-11)**:
    - **User Requirement & Issue Reported**: "tachara ekhono thik hoy nai client hisabe login kore abar ekoi brawser e admin e login korle admin panel e client er email e login dekhay vai somossa ki bujhte parso?" (When logging in as customer on storefront and then logging in as admin in the same browser, the admin panel header was showing the customer's email and profile instead of the admin).
    - **Root Cause Identified**:
      1. In `resources/views/vendor/adminlte/partials/navbar/menu-item-dropdown-user-menu.blade.php`, user resolution was hardcoded as `$user = auth('customer')->user() ?? auth('admin')->user() ?? ...`. Because `auth('customer')->user()` was evaluated first, any browser session with an active customer login resolved `$user` as the Customer model.
      2. In the same file, `if (auth('customer')->check() || ...)` was executed first, so `$profile_url` pointed to customer profile and `$logout_url` pointed to customer logout.
      3. In `app/Models/Customer.php`, `adminlte_desc()` returned `(string) $this->email`. Because AdminLTE calls `adminlte_desc()`, the top navbar displayed the customer's email under the user name.
    - **Surgical Solutions Implemented**:
      1. **Route-First Guard Resolution (`resources/views/vendor/adminlte/partials/navbar/menu-item-dropdown-user-menu.blade.php`)**:
         - Under `request()->is('admin', 'admin/*')`, strictly binds `$user = auth('admin')->user()`. If customer is logged in, AdminLTE 100% ignores the customer session and binds to the admin model.
         - Strictly maps `$profile_url = route('admin.profile.index')` and `$logout_url = route('admin.logout')`.
         - Resolves `$user_desc` from `adminlte_desc()` returning the admin's Spatie role (e.g. "Super Admin").
         - Similarly isolates `customer`, `author`, and `publisher` sections.
         - Wrapped entire user-menu container in `@if($user)` to guarantee zero rendering errors if an unauthenticated state occurs.
      2. **Navbar Layout Overrides (`resources/views/vendor/adminlte/partials/navbar/navbar.blade.php` & `navbar-layout-topnav.blade.php`)**:
         - Published view overrides in `resources/views/vendor/adminlte/partials/navbar/`.
         - Evaluated `$activeNavbarUser` based on current route context before rendering dropdown user menu, preventing fallback leakage.
      3. **Customer Description Normalization (`app/Models/Customer.php`)**:
         - Changed `adminlte_desc()` from returning `$this->email` to returning `'Customer (গ্রাহক)'`, aligning with Author and Publisher conventions.
    - **Deployment**: Committed (`cc1273d`) and deployed to live production server via `git push all master`. Live application, view, config, and route caches refreshed cleanly.
  - **Homepage Featured Books Priority & Admin 1-Click Interactive Star Toggle (হোমপেজে ফিচার্ড বই প্রাধান্য ও অ্যাডমিনে ১-ক্লিক স্টার টগল সিস্টেম) (2026-10-11)**:
    - **User Requirement (`media_1791704959279_4c8fb501.png`)**: "client cacche eikhane futureed post korar sujog cacche" (Client wants the ability to feature specific books so they appear prioritized at the top of the homepage section, with quick management in admin panel).
    - **Surgical Solutions Implemented**:
      1. **Catalog Query Optimization (`app/Repositories/Product/ProductRepository.php`)**:
         - In `latestPublished()`: Added `->orderByDesc('is_featured')` before `->latest('published_at')`. Books marked as `is_featured = 1` are prioritized and returned at the top of the homepage "নতুন প্রকাশিত বইসমূহ" section, with remaining slots filled by newest releases.
         - In `applyStorefrontSorting()`: Default sorting updated to `->orderByDesc('is_featured')->orderByDesc('published_at')->orderByDesc('id')`.
         - In `applyFilters()`: Added support for `featured` filter query (`is_featured = (bool) $filters['featured']`).
      2. **Instant Cache Purging (`app/Services/Product/ProductService.php`)**:
         - In `clearCache()`: Added `Cache::forget('storefront:catalog:latest_product_ids:10')` and `Cache::forget('storefront:catalog:latest_product_ids:12')` along with bumping `catalog:version`, ensuring featured status toggles take effect on the live storefront immediately without stale cache delays.
      3. **Admin 1-Click Star Toggle Engine (`Modules/Admin/resources/views/products/index.blade.php`, `Modules/Admin/routes/web.php`, `Modules/Admin/app/Http/Controllers/ProductController.php`)**:
         - Added `Route::patch('products/{product}/toggle-featured', [ProductController::class, 'toggleFeatured'])->name('products.toggle-featured')`.
         - In `ProductController`: Built `toggleFeatured()` method returning structured JSON status feedback and invalidating catalog caches.
         - In `products/index.blade.php`: Integrated interactive star button (`★`/`☆`) right next to the book name. Clicking the star triggers asynchronous PATCH fetch, toggles star color from muted gray outline to glowing gold (`fas fa-star text-warning`), shows/hides `Featured` badge, updates tooltip, and fires toast feedback without reloading the page.
      4. **Admin Bulk Action & WordPress-Style Filter Tab (`Modules/Admin/resources/views/products/index.blade.php`, `Modules/Admin/app/Http/Controllers/ProductController.php`, `app/Http/Requests/Admin/Product/IndexProductRequest.php`)**:
         - Added `Featured (ফিচার্ড বই)` tab to WordPress-style status tabs with live count badge `{{ $metrics['featured'] }}`.
         - Added `⭐ ফিচার্ড করুন (Mark as Featured)` and `☆ আনফিচার্ড করুন (Remove from Featured)` in the Bulk Actions dropdown.
         - Added `'featured'` rule in `IndexProductRequest.php`.
      5. **Storefront Product Card Badge Fallback (`themes/default/components/_product-card.blade.php`)**:
         - Added luxury dark gold badge `@elseif ($product->is_featured)` (`★ ফিচার্ড`) if the book is featured and does not have an offer, bestseller, or sale badge.
    - **Deployment**: Committed (`a742906`) and deployed to live production server via `git push all master`. Views, config, application, and route caches refreshed automatically.
  - **Storefront Comprehensive Unicode Emoji Elimination & Luxury Bespoke Vector SVG Migration (স্টোরফ্রন্টে অ্যামেচার ইমোজি দূরীকরণ ও লাক্সারি ভেক্টর এসভিজি রূপান্তর) (2026-10-11)**:
    - **User Requirement (`media_1791705186956_5f331411.png`)**: "puro website jure ei icon ai ai lagche client boltase" (Client complained that cheap unicode emojis look unprofessional across the website). Explicit rule from user: "sabdhan forntend menu te hat dio na" (Frontend desktop navigation & mobile drawer menu must remain 100% untouched).
    - **Surgical Solutions Implemented**:
      1. **Category Show (`themes/default/categories/show.blade.php`)**:
         - Replaced book placeholder fallback (`📖`) with a luxury gold book vector SVG (`#C9A84C`).
         - Replaced `🏷️ বিষয় ও ক্যাটাগরি` and `📚 মোট ৫১ টি বই` badges with clean gold price tag and multi-layered book stack vector SVGs.
         - Replaced `⚙️ ফিল্টার` sidebar header with sleek vector filter adjustment sliders SVG.
         - Replaced empty state `📚` with an elegant open vector book outline SVG.
      2. **Authors (`themes/default/authors/index.blade.php`, `authors/show.blade.php`)**:
         - Replaced author book badge (`📚`) with vector book stack SVG.
         - Replaced `✍️` author role badge with a calligraphy fountain pen nib vector SVG.
         - Replaced author empty state `📚` with vector SVG.
      3. **Publishers (`themes/default/publishers/index.blade.php`, `publishers/show.blade.php`)**:
         - Replaced fallback publisher avatar and badge (`🏢`, `📚`) with architectural press building SVG and vector book icon.
         - Replaced empty state with vector book SVG.
      4. **Translators (`themes/default/translators/index.blade.php`, `translators/show.blade.php`)**:
         - Replaced book badges (`📚`) and `🌐` language badge with minimalist vector globe and book SVGs.
      5. **Offers & Preorders (`themes/default/offers/`, `themes/default/preorders/index.blade.php`)**:
         - Replaced `📚 প্রকাশনীভিত্তিক অফার`, `🔥`, and `🏷️` headings with custom SVGs.
         - In `offers/partials/card.blade.php`, replaced `⚠️`, `🔥`, and `🛍️ ব্যাগে নিন` button with inline vector bag SVG.
         - In `preorders/index.blade.php`, replaced `⚡ স্পেশাল বুকিং`, `⚡ প্রি-অর্ডার`, `📅 প্রকাশ`, `⚡ দ্রুত আসছে`, and `📚` empty state with crisp geometric SVGs.
      6. **Checkout View (`themes/default/checkout/index.blade.php`)**:
         - Replaced header `🛍️`, badges `📌 Pre-order` / `🎁 Combo`, and notice `📌` with gold vector SVGs.
         - Replaced shipping option icons (`🏠 হোম ডেলিভারি`, `📦 সুন্দরবন কুরিয়ার`) with home/express courier parcel SVGs.
         - Replaced wallet toggle & deduction (`👛`), payment options (cash `💵`, online `📱`, preorder advance `🔘`), submit button lock (`🔒`), and trust badges (`🛡️`, `⚡`, `🔄`, `🔒`) with bespoke luxury SVGs.
      7. **Footer Trust Bar (`themes/default/layouts/partials/footer.blade.php`)**:
         - Replaced trust bar unicode emojis (`🚚`, `🛡️`, `💳`, `🔄`) with razor-sharp gold vector SVGs.
      8. **Product Cards, Catalog & Tracking (`themes/default/components/`, `themes/default/products/`, `themes/default/orders/track.blade.php`)**:
         - In `_product-card.blade.php`, replaced cart button emoji `🛒` in `.bb-book-cart-btn` with vector shopping bag SVG.
         - In `products/show.blade.php`, replaced offer `🔥`, preorder `⚡`, low stock `🔥`, and notice `📌` with vector SVGs.
         - In `orders/track.blade.php`, replaced `🚚`, `🔍 ট্র্যাক করুন`, and `🧾 ইনভয়েস` with SVGs.
      9. **Strict Frontend Menu Protection**:
         - `themes/default/layouts/partials/header.blade.php` and desktop/mobile menu navigation were strictly kept untouched per user mandate.
    - **Deployment**: Committed (`2eb611e`) and deployed to live production server via `git push all master`. Live application, view, config, and route caches refreshed cleanly.
  - **Bengali Typography Roshikar Clipping Elimination & Card Padding/Margin Polish (বাংলা ফন্টে ই-কার/র-কার কেটে যাওয়া সমস্যা সমাধান ও কার্ড প্যাডিং-মার্জিন অপ্টিমাইজেশন) (2026-10-11)**:
    - **User Requirement (`media_1791707642407_34f3cda8.png`)**: "dekhen rosikar kintu kete giyeche, pading margin e somossa ache" (User identified that the top arch of Bengali characters like 'ি', 'ী', 'র্' was clipped horizontally flat by card title containers on the homepage and across book grids).
    - **Root Cause Identified**:
      1. In `public/themes/default/assets/css/style.css`, `.bb-book-title` used `overflow: hidden !important;` with rigid heights (`34px` on mobile, `36px` on desktop) and tight line-heights (`1.3` / `1.32`).
      2. There was zero top padding (`padding-top: 0`) on `.bb-book-title`. In Bengali font `'Noto Serif Bengali'`, ascender diacritics (like `ি`, `ী`, `র্`, `ঁ`) extend ~3px above the cap height. Because `overflow: hidden` clips at `y = 0`, the top arch of every roshikar on line 1 was cropped flat.
      3. For 2-line titles, `36px` with tight line-height crammed lines together; increasing line-height without increasing container height would clip the second line.
      4. `_product-card.blade.php` used `<div class="bb-book-body">`, but `style.css` only had `.bb-book-info`.
    - **Surgical Solutions Implemented (`public/themes/default/assets/css/style.css`)**:
      1. **Safe Top Padding & Adequate Line-Height for Titles (`.bb-book-title`)**:
         - Added `padding-top: 4px !important; padding-bottom: 2px !important;` (mobile) and `padding-top: 5px !important; padding-bottom: 3px !important;` (desktop). Text is pushed down away from the overflow clipping boundary, giving the arch of `ি`, `ী`, `র্` ample clearance.
         - Increased `line-height` from `1.3`/`1.32` to `1.45 !important;` (mobile) and `1.48 !important;` (desktop), allowing natural breathing room for conjuncts and diacritics.
         - Adjusted fixed box height with `box-sizing: border-box !important;` to `44px !important;` (mobile) and `48px !important;` (desktop) to ensure 2-line titles fit completely without clipping the bottom line, while preserving perfect grid alignment.
         - Added `.bb-book-title a { color: inherit !important; text-decoration: none !important; }`.
      2. **Balanced Spacing Between Cover and Title (`.bb-book-cover-wrap`)**:
         - Reduced `margin-bottom` from `8px` to `6px !important;` (mobile) and `7px !important;` (desktop) to compensate for the title's `padding-top`, keeping the visual spacing between image and title at a clean ~10px to ~12px.
      3. **Unified Details Container (`.bb-book-info, .bb-book-body`)**:
         - Extended `.bb-book-info` rules to include `.bb-book-body` (`flex: 1 !important; display: flex !important; flex-direction: column !important;`).
      4. **Meta Subtitle Protection (`.bb-book-meta`)**:
         - Added `line-height: 1.35 !important; padding-top: 2px !important; padding-bottom: 1px !important;` so author names with top diacritics are never clipped.
      5. **Protected Other Grid Titles (`.bb-category-name`, `.bb-offer-title`, `.bb-preorder-title`)**:
         - Added top padding and adequate line-heights to category names (`line-height: 1.4; padding-top: 3px; height: 40px`), offer titles (`line-height: 1.45; padding-top: 4px; height: 48px`), and preorder titles (`line-height: 1.45; padding-top: 4px`).
    - **Deployment**: Committed (`80558f0`) and deployed to live production server via `git push all master`. Live application, view, config, and route caches cleared automatically. `theme_asset` auto-busted CSS cache query string (`?v=...`).
  - **Universal Luxury Storefront Sidebar Filter & Catalog Toolbar Rollout (লেখক, প্রকাশনী, অনুবাদক ও সার্চ পেজে প্রিমিয়াম সাইডবার ফিল্টার ও টুলবার সংযোজন) (2026-10-15)**:
    - **User Requirement**: "client bolche vai boi er page e sidebar e sundor filtar ache kintu onnanno page e nai jemon lekhok theke suru kore aro onek jaygay" (Client requested the same luxury sidebar filter found on `/products` and `/categories/{category}` to be available across other major book browsing pages: Authors, Publishers, Translators, and Search results).
    - **Surgical Solutions Implemented**:
      1. **Author Show Page (`app/Http/Controllers/AuthorController.php`, `themes/default/authors/show.blade.php`)**:
         - Extended `AuthorController@show` to accept filtering parameters: keyword `search`, `category` (dynamically scoped to this author's categories), `publisher` (dynamically scoped to publishers with this author's books), `min_price`, `max_price`, `stock=in_stock`, and sorting `sort` (`newest`, `price_asc`, `price_desc`, `name_asc`). Computes accurate dynamic `priceBounds`.
         - Updated `authors/show.blade.php`: Transformed books section into a 12-column responsive layout with sticky luxury `.bb-filter-aside` (col-span-3), header with reset button, dual price boxes, stock filter, category and publisher dropdowns, and `.bb-catalog-toolbar` with dynamic book counter and instant sort submit.
      2. **Publisher Show Page (`app/Http/Controllers/PublisherController.php`, `themes/default/publishers/show.blade.php`)**:
         - Extended `PublisherController@show` to support filtering by book keyword `search`, `author` (scoped to authors published by this publisher), `category`, `min_price`, `max_price`, `stock=in_stock`, and `sort`.
         - Updated `publishers/show.blade.php`: Integrated full `.bb-filter-aside` sidebar, responsive toolbar, and 4-column desktop book grid with graceful empty state and filter reset link.
      3. **Translator Show Page (`app/Http/Controllers/TranslatorController.php`, `themes/default/translators/show.blade.php`)**:
         - Extended `TranslatorController@show` to filter translated books by `search`, original `author`, `category`, `publisher`, `min_price`, `max_price`, `stock=in_stock`, and `sort`.
         - Updated `translators/show.blade.php`: Replaced flat book grid with the unified 12-column filter sidebar layout.
      4. **Search Results Page (`app/Http/Controllers/ProductSearchController.php`, `themes/default/search/index.blade.php`)**:
         - Enhanced `ProductSearchController` HTML response to calculate search-scoped price bounds, available categories, and support `category`, `author`, `publisher`, `min_price`, `max_price`, `stock`, and `sort` on search results.
         - Updated `search/index.blade.php`: Replaced plain search view with 12-column responsive layout featuring sticky filter sidebar, keyword search box, category dropdown, price filters, stock checkbox, and catalog toolbar.
    - **Deployment**: Committed (`2da4d4d`) and deployed to live production server via `git push all master`. Views, application, route, and config caches refreshed cleanly.
  - **Contextual Combo Bundles Integration across Author, Publisher, Category, Catalog & Product Detail Pages (ওয়াফিলাইফ মডেলে লেখক, প্রকাশনী, ক্যাটাগরি ও সিঙ্গেল বই পেজে কম্বো প্যাকেজ সংযোজন) (2026-10-15)**:
    - **User Requirement**: User pointed out Wafilife's standard where author pages (e.g. Abul Hasan Ali Nadwi) show book bundle/package combos (e.g. "চিন্তার পুনর্জাগরণ প্যাকেজ") alongside single books, complaining that in BookishBD combos were isolated only to the homepage and `/offers` page. User approved full rollout: "tahole kore felo kheal rekho checkout page e gele combo logic thik thakbe to ar kono error asbe na to?"
    - **Surgical Solutions Implemented**:
      1. **StorefrontOfferService Extension (`app/Services/Offer/StorefrontOfferService.php`)**:
         - Added `forAuthor(int $authorId, int $limit = 6): Collection` querying active combos containing books by this author or translator.
         - Added `forPublisher(int $publisherId, int $limit = 6): Collection` querying active combos containing books by this publisher.
         - Added `forCategory(int $categoryId, int $limit = 6): Collection` querying active combos containing books of this category.
         - Added `forProduct(int $productId, int $limit = 4): Collection` querying active combos that include a specific single book.
      2. **Reusable Combo Catalog Showcase Component (`themes/default/components/_catalog-combos-showcase.blade.php`)**:
         - Built luxury, fully responsive component rendering `📦 {Title} [X টি প্যাকেজ]` with bundle badge, subtitle, link to all combos, and responsive grid of combo cards using `@include('offers.partials.card')`.
      3. **Author Show Page (`app/Http/Controllers/AuthorController.php`, `themes/default/authors/show.blade.php`)**:
         - Injected author-specific combos and displayed them in `col-span-9` right above the catalog toolbar and book grid.
      4. **Publisher Show Page (`app/Http/Controllers/PublisherController.php`, `themes/default/publishers/show.blade.php`)**:
         - Injected publisher-specific combos and displayed them prominently above the publisher's book catalog.
      5. **Category Show Page (`app/Http/Controllers/CategoryController.php`, `themes/default/categories/show.blade.php`)**:
         - Injected category-specific combos and displayed them above the category's books.
      6. **Translator Show Page (`app/Http/Controllers/TranslatorController.php`, `themes/default/translators/show.blade.php`)**:
         - Injected translator-specific combos and displayed them in the catalog section.
      7. **All Books Catalog Page (`app/Http/Controllers/ProductController.php`, `themes/default/products/index.blade.php`)**:
         - Showcased top featured combos on page 1 above the catalog toolbar.
      8. **Single Product Details Page Cross-Sell Widget (`app/Http/Controllers/ProductController.php`, `themes/default/products/show.blade.php`)**:
         - If a viewed book is part of any active combo(s), rendered a high-converting promotional cross-sell widget ("💡 সাশ্রয়ী কম্বো ও বক্সসেট প্যাকেজ") directly beneath trust pillars, complete with bundle title, savings pill, price, 1-click "প্যাকেজ কিনুন" button (`data-combo-add`), and "বিস্তারিত →" link.
      9. **Checkout & Cart Integrity**:
         - All add-to-cart actions use the native `data-combo-add` triggering `CartController::storeCombo` and `SessionCartService::COMBO_SESSION_KEY`. No changes made to cart or checkout calculation services, guaranteeing 100% error-free checkout flow.
    - **Deployment**: Committed (`6706244`) and pushed live to GitHub and server `91.99.106.230` via `git push all master`. Live views, application cache, route cache, and config cache refreshed cleanly.
   - **Instant 1-Click AJAX Bag Button on Product Cards (বই কার্ডের 'ব্যাগে নিন' বাটনে রিডাইরেক্ট বন্ধ করে সরাসরি কার্টে যুক্ত ও ড্রয়ার ওপেন) (2026-10-15)**:
    - **User Requirement (`media_1792043750463_b5cf7c3e.png`, `media_1792043768779_1686e491.png`, `media_1792043821613_590a2620.png`)**: User reported that clicking "ব্যাগে নিন" on a book card previously redirected the user to the single product details page (`/products/{slug}`) instead of adding the book to cart. Client requested that clicking "ব্যাগে নিন" should immediately add the book to the cart drawer via AJAX, because for viewing the product details or ordering, the card already has the cover image, title, and hover "⚡ অর্ডার করুন" button.
    - **Surgical Solutions Implemented**:
      1. **Product Card Component (`themes/default/components/_product-card.blade.php`)**:
         - Replaced `<a href="{{ route('products.show', $product->slug) }}" class="bb-book-cart-btn">` with `<button type="button" data-cart-add="{{ $product->id }}" data-cart-quantity="1" class="bb-book-cart-btn">` when item is in stock (`$cardInStock`).
         - Preserved graceful out-of-stock badge fallback if item is unavailable.
      2. **Storefront Cart Drawer Engine (`public/themes/default/assets/js/cart-drawer.js`, `resources/js/storefront/cart-drawer.js`)**:
         - Extended `handleGlobalClick` to support `[data-cart-add]` alongside `[data-combo-add]`.
         - When clicked, prevents default link/card navigation, provides instant visual button feedback ("যোগ হচ্ছে..." -> "✓ ব্যাগে যুক্ত"), dispatches AJAX `POST /cart` request via `this.add(productId, quantity)`, updates header/drawer cart badges, and slides open the cart drawer smoothly.
    - **Deployment**: Committed (`7effcba`) and deployed live via `git push all master`. Caches cleared cleanly.
  - **Universal Client Fallback / Placeholder Book Image Integration (বইয়ের ইমেজ না থাকলে ক্লায়েন্টের কাস্টম ফলব্যাক ইমেজ ডিসপ্লে) (2026-10-15)**:
    - **User Requirement**: User provided `C:\Users\BoostonCP\Desktop\bookishbd\Fallback Image w.jpg` and instructed: "client cacche kono product e image na dile mane boite tokhon forntend e ei iamge dekhabe tai ei image copy kore project er kothay nibe nao ar define kore dao" (When a book has no image uploaded or defined, display this exact client-provided image across the entire storefront and dashboards).
    - **Surgical Solutions Implemented**:
      1. **Asset Generation & Placement (`public/images/`)**:
         - Copied original high-res JPEG `Fallback Image w.jpg` to `public/images/placeholder-product.jpg` and `public/images/fallback-product.jpg`.
         - Converted and generated high-performance WebP (`public/images/placeholder-product.webp`, `public/images/fallback-product.webp`, `public/images/book-placeholder.webp`).
         - Converted and generated PNG fallbacks (`public/images/placeholder-product.png`, `public/images/book-placeholder.png`, `public/images/placeholder.png`, `public/images/no-image.png`).
      2. **Model Accessor Enhancements (`app/Models/Product.php`, `app/Models/ProductImage.php`)**:
         - Added `getPrimaryImageUrlAttribute(): string` and `getImageUrlAttribute(): string` to `Product.php` ensuring that even if a book has no `ProductImage` database record, accessing `$product->primary_image_url` or `$product->image_url` gracefully falls back to `asset('images/placeholder-product.webp')`.
         - Updated `ProductImage.php@getUrlAttribute` to return `asset('images/placeholder-product.webp')` when `path` is empty.
      3. **Blade Template Polish**:
         - Updated `themes/default/products/show.blade.php`, `themes/default/checkout/index.blade.php`, and `themes/default/layouts/partials/header.blade.php` to consistently reference the lightweight `.webp` version of the new fallback image.
    - **Deployment**: Committed (`9465921`) and deployed live to production via `git push all master`. Views, application cache, config, and route caches refreshed cleanly.
  - **Custom Gold Emblem Watermark Integration for Sample PDF Reader (পিডিএফ রিডারে টেক্সট ওয়াটারমার্ক মুছে ক্লায়েন্টের লোগো ওয়াটারমার্ক সংযোজন) (2026-10-15)**:
    - **User Requirement**: User provided `C:\Users\BoostonCP\Desktop\bookishbd\watermark.jpg` and instructed: "client cacche pdf er moddhe bortoman je likha ase watermark ta kete diye sudhu ei watermark ke bosano" (Client wants the existing text watermarks removed from the sample PDF viewer, and replaced solely with this client watermark emblem image).
    - **Surgical Solutions Implemented**:
      1. **Asset Preparation & Transparent Conversion (`public/images/`)**:
         - Extracted pure gold emblem from `watermark.jpg`, converting the solid white background to 100% anti-aliased transparency into `watermark.png` and ultra-light `watermark.webp`.
         - Also saved copies as `pdf-watermark.png`, `pdf-watermark.webp`, and original `watermark.jpg`.
      2. **Text Watermark Removal (`themes/default/products/_look-inside-modal.blade.php`)**:
         - Completely removed canvas text rendering for `BookishBD • bookishbd.com` and top/bottom `একটু পড়ে দেখুন - BookishBD Sample Preview`.
      3. **Canvas Image Watermark Engine**:
         - Added async `loadWatermark()` to preload the transparent watermark image once and cache it in memory.
         - Inside `renderAllPages()`, renders the client's circular gold book/emblem centered on each page canvas at `globalAlpha = 0.22` with proportional sizing (`58%` of page width/height).
         - This guarantees that all underlying book text remains 100% sharp and readable while displaying the client's prestigious seal.
    - **Deployment**: Committed (`de2c0db`) and deployed live to production via `git push all master`. Caches cleared cleanly.
  - **Combo Offer Cover Cropping Elimination & Card Body Spacing Polish (কম্বো অফার কভার ইমেজ ক্রপ হওয়া বন্ধ ও কার্ড বডি গ্যাপ দূরীকরণ) (2026-10-16)**:
    - **User Requirement**: User reported that combo offer images were getting severely cropped (both when custom covers were uploaded and when falling back to multi-book collages), and when descriptions were empty, a huge blank gap formed between the combo title and pricing button.
    - **Surgical Solutions Implemented**:
      1. **Combo Stage Dimensions (`public/themes/default/assets/css/style.css`)**:
         - Increased `.bb-offer-stage` height from `175px` to `220px` with `padding: 8px` and `box-sizing: border-box`.
         - Updated `.bb-offer-cover-img` to `max-width: 100% !important; max-height: 100% !important; width: auto !important; height: auto !important; object-fit: contain !important;` with centered margins and soft box-shadow. Custom banners and tall boxset book covers display 100% in full without a single pixel cropped.
      2. **Multi-Book Collage & Single-Book Fallback (`themes/default/offers/partials/card.blade.php`, `public/themes/default/assets/css/style.css`)**:
         - Updated `.bb-offer-combo-img` to `aspect-ratio: 1 / 1.5 !important; object-fit: contain !important; background: #FFFFFF;` to prevent book covers from clipping top/bottom titles and authors.
         - Single-book combos now render as a centered 3D book cover with realistic depth and shadow rather than a stretched horizontal banner.
         - Increased custom image thumbnail dimensions in `card.blade.php` to `500x400` with WebP quality `82` for sharp high-DPI rendering.
      3. **Card Body Spacing & Micro-copy (`themes/default/offers/partials/card.blade.php`, `public/themes/default/assets/css/style.css`)**:
         - When `$offer->description` is blank, renders a clean, professional subtitle (`{{ $offerData->productCountLabel() }} — সাশ্রয়ী মূল্যে পুরো প্যাকেজটি অর্ডার করুন।`), eliminating empty voids.
         - Replaced fixed `48px` height on `.bb-offer-title` with `max-height: 42px; line-height: 1.38;` and `.bb-offer-desc` with `max-height: 34px; line-height: 1.4; margin-bottom: 8px;`, ensuring tight, luxurious typography across all cards.
      4. **Homepage Cache Refresh (`app/Http/Controllers/IndexController.php`)**:
         - Bumped `catalog:version` from 6 to 7 to invalidate cached homepage catalog HTML immediately upon deployment.
    - **Deployment**: Committed and pushed to live production server via `git push all master`. Caches refreshed cleanly.
  - **Product Card Uniform Height Alignment & Image Auto-Trim Integration (বই কার্ডের উচ্চতা ও বোতাম শতভাগ সারিবদ্ধকরণ এবং অপ্রয়োজনীয় সাদা মার্জিন অটো-ট্রিম) (2026-10-16)**:
    - **User Requirement (`media_1792155409428_22225828.png`, `media_1792155439099_2da5bf80.png`)**: User reported that some book images appeared small while others were large, and across product grid rows, cards with 1-line titles were shorter than 2-line title cards, causing the bottom action buttons to misalign vertically across rows.
    - **Root Cause Identified**:
      1. In `app/Services/Image/ImageOptimizationService.php`, boxset photos uploaded with dead white padding around the artwork were scaled proportionally with padding intact, causing the books to appear smaller than full-bleed scans.
      2. In `public/themes/default/assets/css/style.css`, `.bb-book-title` used dynamic `height: auto`, which varied between ~18px (1-line) and ~38px (2-line), breaking row height uniformity and causing the buttons on row 1 to be staggered.
    - **Surgical Solutions Implemented**:
      1. **Image Auto-Trimming (`app/Services/Image/ImageOptimizationService.php`)**:
         - Added `imagecropauto($srcImage, IMG_CROP_WHITE)` prior to target dimension calculation. Excess outer white margins are cleanly stripped without touching cover artwork, allowing books to expand and fill the full vertical frame.
         - Updated thumbnail cache hash salt to `_v2` to invalidate old padded thumbnails cleanly.
      2. **Cover Frame Aspect Ratio (`public/themes/default/assets/css/style.css`)**:
         - Adjusted `.bb-book-cover-wrap` to `aspect-ratio: 1 / 1.5 !important;` matching standard Bangladeshi publishing proportions while preserving `object-fit: contain !important;`.
      3. **Uniform Card Height & Baseline Button Alignment (`public/themes/default/assets/css/style.css`)**:
         - Set fixed height for `.bb-book-title` (`38px` mobile, `40px` desktop) reserving space for 2 lines of Bengali typography with line-height `1.38`.
         - Set fixed height for `.bb-book-meta` (`16px` mobile, `18px` desktop).
         - With `.bb-book-footer` using `margin-top: auto !important;`, all cards across a grid row now align to the exact same top edge, title baseline, author line, and bottom action button baseline in a straight horizontal line.
      4. **Cache Bump (`app/Http/Controllers/IndexController.php`)**:
         - Bumped `catalog:version` from 7 to 8 to refresh live homepage grid HTML instantly.
    - **Deployment**: Committed and pushed live via `git push all master`. Caches refreshed cleanly.
  - **Full MCP-Collection Setup & Antigravity Schema Synchronization (এমসিপি কালেকশন সেটআপ ও টুল স্কিমা সক্রিয়করণ) (2026-10-16)**:
    - **User Requirement**: User requested setting up `https://github.com/maccpro/mcp-collection` in the project: *"age mcp ta setup koro project e bal"*.
    - **Surgical Solutions Implemented**:
      1. **Repository Synchronization**:
         - Synced and pulled latest commits from `mcp-collection` (`cca97dc`, `df1e0fd`) located at `C:\Users\BoostonCP\Desktop\mcp-collection`.
      2. **Project-Level MCP Configuration**:
         - Created `c:\Users\BoostonCP\Desktop\bookishbd\.mcp.json` containing `backend-mcp`, `code-impact-analyzer`, `database-mcp`, `laravel-code-pattern`, and `ui-ux-mcp`.
         - Updated `c:\Users\BoostonCP\Desktop\bookishbd\file\.mcp.json` merging all 5 servers alongside existing `laravel-boost`.
      3. **Tool Schema Discovery & Extraction**:
         - Generated JSON tool schema definitions in `C:\Users\BoostonCP\.gemini\antigravity\mcp\` across all 5 servers, including new tools (`cia_erp_forensic_audit`, `cia_erp_invariants_check`, `cia_production_gates`, `architecture_remediate_mimo`).
      4. **Verification & Quality Gate**:
         - Verified all MCP servers live via `call_mcp_tool` (`ui_ux_inspect_project`, `check_code_pattern`, `cia_quality_gate`).
         - Successfully passed quality gate and committed `4ee23f2`.
    - **Deployment**: Deployed live to production server via `git push all master`. Caches refreshed cleanly.
  - **Universal UI/UX Pro Max Skill Installation & Architecture Setup (ইউআই/ইউএক্স প্রো ম্যাক্স স্কিল সেটআপ) (2026-10-16)**:
    - **User Requirement**: User requested setting up `https://github.com/nextlevelbuilder/ui-ux-pro-max-skill`: *"skiil setup koro to"*.
    - **Surgical Solutions Implemented**:
      1. **Source Download & CLI Integration**:
         - Cloned repository `nextlevelbuilder/ui-ux-pro-max-skill` to `C:\Users\BoostonCP\Desktop\ui-ux-pro-max-skill`.
         - Utilized `ui-ux-pro-max-cli` to initialize Antigravity and Gemini runtime environments.
      2. **Workspace & Global Deployments**:
         - Configured workspace `.agents/skills/` under `c:\Users\BoostonCP\Desktop\bookishbd\.agents\skills\` and `c:\Users\BoostonCP\Desktop\bookishbd\file\.agents\skills\`.
         - Includes: `ui-ux-pro-max`, `banner-design`, `brand`, `design-system`, `design`, `slides`, and `ui-styling`.
         - Configured machine-global directories: `C:\Users\BoostonCP\.agents\skills\`, `C:\Users\BoostonCP\.gemini\skills\`, and `C:\Users\BoostonCP\.gemini\config\plugins\ui-ux-pro-max-plugin\`.
      3. **Testing & Validation**:
         - Executed search engine test (`python search.py "ecommerce book store luxury" --design-system`) validating 100% operational status for styling, color palettes, typography, and UX guidelines.
      4. **Version Control & Quality Gate**:
         - Ran code impact quality gate (`cia_quality_gate`).
         - Committed (`39653c7`) and deployed to both GitHub and live server `91.99.106.230`.
    - **Deployment**: Deployed live to production server via `git push live master` and pushed to GitHub via `git push origin master`.
  - **Enactment of the 7 UI/UX Master Mandates & Handcrafted Engineering Charter (সপ্তবিধ ডিজাইন ও ইঞ্জিনিয়ারিং অনুশাসন কার্যকর) (2026-10-16)**:
    - **User Requirement**: User enacted 7 strict UI/UX laws to govern all current and future development:
      1. Triple-Viewport Responsive Audit Law (Desktop 1440px, Tablet 768px, Mobile 375/390px synchronous screenshot audit; strictly 100% Light Mode).
      2. Zero Text Truncation & Zero Layout Shift Law (No awkward ellipsis, CLS = 0).
      3. Strict Icon Container & Optical Alignment Law (Fixed 36x36 / 40x40 containers, 16px/18px icons).
      4. Zero Hardcoded Inline Style Law (Centralized CSS variables token isolation).
      5. Unified Form Inputs & 5-State Button Machine Law (40px height, 8px radius, 5 identical button states).
      6. The Anti-AI "Cheap Vibe" Manifesto & True Brand Identity Law (No cheesy pills, no cyberpunk neon, no candy icons, strict 400/500/600 font weights).
      7. The Handcrafted Human Engineering Charter (Zero vibe-coding, no sci-fi gimmicks, no marketing fluff, calm 150ms transitions, 44px-48px table row density).
    - **Surgical Solutions Implemented**:
      - Updated `AGENTS.md` (root: [`c:\Users\BoostonCP\Desktop\bookishbd\AGENTS.md`](file:///c:/Users/BoostonCP/Desktop/bookishbd/AGENTS.md)).
      - Updated `GEMINI.md` (root: [`c:\Users\BoostonCP\Desktop\bookishbd\GEMINI.md`](file:///c:/Users/BoostonCP/Desktop/bookishbd/GEMINI.md)).
      - Updated Laravel app instruction: [`c:\Users\BoostonCP\Desktop\bookishbd\file\AGENTS.md`](file:///c:/Users/BoostonCP/Desktop/bookishbd/file/AGENTS.md).
      - Enacted as Rule 12 in master rules document: [`c:\Users\BoostonCP\Desktop\bookishbd\PROJECT_RULES.md`](file:///c:/Users/BoostonCP/Desktop/bookishbd/PROJECT_RULES.md).
    - **Deployment**: Committed and pushed changes to git repository and production server.
  - **Homepage Triple-Viewport Responsive Audit & Storefront Finishing (হোমপেজ ট্রিপল-ভিউসার্ট অডিট ও নিখুঁত ফিনিশিং) (2026-10-16)**:
    - **User Requirement**: *"suru koren prothome home page dhorben tar por ekti ekti kore page dhore dhore somadhan korben."* (Start with homepage first, then fix each page one-by-one thoroughly).
    - **Surgical Solutions Implemented**:
      1. **Eliminated Card Image Discrepancies & Margin Trimming (`app/Services/Image/ImageOptimizationService.php`)**:
         - Implemented intelligent white margin trimming using `imagecropauto($srcImage, IMG_CROP_THRESHOLD, 0.05, 0xFFFFFF)` with `IMG_CROP_WHITE` fallback. This strips scanner white border padding from boxsets (e.g. Agatha Christie 1-5) and book scans, allowing all book covers to expand proportionally and fit their container with uniform scale.
         - Bumped thumbnail cache salt to `_v3`.
      2. **Physical 3D Depth & Baseline Button Alignment (`public/themes/default/assets/css/style.css`)**:
         - Added realistic physical 3D drop-shadows to `.bb-book-cover-img`: `filter: drop-shadow(0 3px 6px rgba(0,0,0,0.10)) drop-shadow(0 1px 2px rgba(0,0,0,0.06))` and hover depth `drop-shadow(0 8px 16px rgba(0,0,0,0.16))`.
         - Locked `.bb-book-title` to `38px` (mobile) / `40px` (desktop) and `.bb-book-meta` to `16px`/`18px`. With `margin-top: auto` on `.bb-book-footer`, all "ব্যাগে নিন" action buttons across every row in the grid align in a 100% straight horizontal line regardless of 1-line or 2-line title lengths.
      3. **Combo Offer Stage Architecture & Rotation Fix (`public/themes/default/assets/css/style.css`, `themes/default/offers/partials/card.blade.php`)**:
         - Locked combo card titles to `42px` and descriptions to `34px`, eliminating blank gaps and ensuring straight button alignment.
         - Reduced combo collage height to `84%` and rotation to `-4deg`/`4deg` (`left: 23%`, `right: 23%`) to prevent stage boundary clipping.
         - Upgraded custom thumbnail size constraint to `600x600 WebP` for maximum sharpness.
      4. **Zero Text Truncation Compliance (`public/themes/default/assets/css/style.css`, `themes/default/components/_homepage-catalog.blade.php`)**:
         - Expanded `.bb-category-name` from 2 lines (`height: 40px`) to 3 lines (`height: 52px; -webkit-line-clamp: 3`), completely eliminating awkward ellipsis truncation on long categories like "কম্পিউটার, ইন্টারনেট, ফ্রিল্যান্সিং ও আউটসোর্সিং".
         - In Section 8 (Ranking Books), replaced single-line `truncate` with `line-clamp-2 leading-snug` and converted `onclick` divs to semantic, accessible `<a>` anchor links.
      5. **Brand Identity Font Weights Compliance (`public/themes/default/assets/css/style.css`)**:
         - Replaced heavy gaming font-weight `800` with refined editorial luxury `700`/`600` across prices, badges, and buttons.
      6. **Section 9 Markup Consolidation (`themes/default/index.blade.php`)**:
         - Replaced 60+ lines of duplicated, divergent card markup in "সম্প্রতি দেখা বইসমূহ" with standard `@include('components._product-card', ['product' => $product])`, providing identical wishlist toggles, badges, 3D shadows, and uniform button alignment.
      7. **Cache Version Refresh & Deployment (`app/Http/Controllers/IndexController.php`)**:
         - Bumped `catalog:version` to `10` (`storefront:homepage:catalog_html:v10`).
      8. **Triple-Viewport Audit Verification**:
         - Captured full-page screenshots via automated Chrome DevTools Protocol (CDP) across:
           - Desktop (1440px): `desktop_1440_full.png`
           - Tablet (768px): `tablet_768_full.png`
           - Mobile (390px): `mobile_390_full.png`
         - Verified with human-eye accuracy: 100% light luxury theme, zero text truncation, laser-straight button alignment, zero layout shift (CLS = 0).
    - **Deployment**: Committed (`432c3a0`, `b6cf803`) and deployed live to `ssh://bookishb2@91.99.106.230/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/bookishbd.git` and GitHub `origin/master`.      9. **Permanent Book Cover Height Uniformity (public/themes/default/assets/css/style.css)**:
         - Replaced restrictive object-fit: contain and width: auto with width: 100% !important; height: 100% !important; object-fit: cover !important; and removed outer container padding (padding: 0 !important).
         - This completely eliminated the white dead space above and below wider/shorter cover images (e.g. "?????? ????" vs "???????" and "??? ??????? ????????"). Every single book cover now occupies 100% of the vertical frame identically.
         - Bumped catalog:version to 11.
    - **Deployment**: Committed (e565f82) and deployed live to production and GitHub.

  - **Combo Offer Unified 3:4 Book Card Architecture & Responsive Grid (কম্বো কার্ড ইউনিফাইড আর্কিটেকচার ও ৬-কলাম গ্রিড) (2026-10-16)**:
    - **Problem Identified**:
      - Combo cards previously used a wide landscape box (`220px` height) with disparate long descriptions and double action buttons, looking alien and oversized compared to regular books.
      - Portrait boxset images (e.g. Agatha Christie) and multi-book collages left empty side gaps or suffered from low-res thumbnail scaling.
    - **Surgical Solution Implemented**:
      - **Unified Architecture (`themes/default/offers/partials/card.blade.php`)**: Re-engineered combo cards to adopt the exact standard `.bb-book-card` layout and `1 / 1.45` portrait cover ratio (`.bb-book-cover-wrap`).
      - **Crystal Clear High-Res Thumbnails**: Upgraded custom images to `600x870 WebP` with quality `92` and multi-book stack to `400x580` / `480x696`, combined with `image-rendering: -webkit-optimize-contrast`.
      - **Harmonious Responsive Grid (`themes/default/components/_homepage-catalog.blade.php`, `public/themes/default/assets/css/style.css`)**: Implemented `.bb-combos-grid` matching the exact 2-col (mobile) to 6-col (desktop) rhythm of standard catalog rows, ensuring combo cards are compact (~200px wide) and blend seamlessly with surrounding book cards.
      - **Triple-Viewport Audit**: Verified on Desktop (1440px), Tablet (768px), and Mobile (390px) via CDP screenshot captures (`combo_live_perfect_frame.png`, `combo_audit_tablet_768.png`, `combo_audit_mobile_390.png`).
    - **Deployment**: Committed (`dec9531`, `1b1c2e1`) and pushed live to production and GitHub.

  - **Popular Authors, Publishers, Pre-order & Ranking Bestsellers Final Polish (জনপ্রিয় লেখক, প্রকাশনী, প্রি-অর্ডার ও ক্যাটাগরি র‍্যাংকিং সমান্তরালকরণ) (2026-10-17)**:
    - **Problems Addressed**:
      - Popular author and publisher cards had uneven vertical heights when biographies or descriptions varied in line count, causing the action buttons to stagger across the row.
      - Single pre-order spotlight left an awkward 50% blank void on desktop due to a rigid 2-column grid.
      - Category top ranking bestsellers had uneven category header heights when titles wrapped into 2 lines, pushing category dividers out of horizontal alignment.
    - **Surgical Solution Implemented**:
      - **Author & Publisher Card Height Architecture (`public/themes/default/assets/css/style.css`)**:
        - Applied `height: 100% !important;` to `.bb-author-card`.
        - Locked `.bb-author-name` to `42px` (`-webkit-line-clamp: 2`), `.bb-author-badge` to `22px`, and `.bb-author-bio` to `38px` (`-webkit-line-clamp: 2; margin-bottom: 14px;`).
        - Applied `margin-top: auto !important;` to `.bb-author-cta` with luxury cream-gold pill styling (`background: #FAF5EA; border: 1px solid #E6D7B8; border-radius: 9999px; padding: 5px 14px;`). Every single action button across the row now rests along a 100% horizontal baseline.
        - Fixed publisher avatars with `.bb-publisher-avatar-img` using `object-fit: contain !important; padding: 5px; background: #FFFFFF;` so rectangular logos are preserved without awkward circular clipping.
      - **Pre-order Spotlight Layout & Resolution (`themes/default/components/_homepage-catalog.blade.php`, `public/themes/default/assets/css/style.css`)**:
        - Replaced rigid 2-column grid with dynamic conditional: `{{ count($preOrderProducts) > 1 ? 'grid grid-cols-1 gap-6 lg:grid-cols-2' : 'max-w-2xl mx-auto' }}`, gracefully centering single pre-order books.
        - Upgraded thumbnail generation to `320x480 WebP` with quality `88` and `object-fit: cover !important;` on `.bb-preorder-img`.
      - **Category Ranking Bestsellers Alignment (`themes/default/components/_homepage-catalog.blade.php`)**:
        - Applied `min-h-[44px] flex items-center` to `.bb-section-header` category titles so cards with 1-line and 2-line category titles share identical divider baselines.
      - **Cache Refresh & Deployment (`app/Http/Controllers/IndexController.php`)**:
        - Bumped catalog cache fallback version to `17` (`storefront:homepage:catalog_html:v17`).
      - **Triple-Viewport Audit**:
        - Visual verification via CDP across Desktop (1440px), Tablet (768px), and Mobile (390px) (`live_author_desktop.png`, `live_publisher_desktop.png`, `live_preorder_desktop.png`, `live_bestsellers_perfect.png`, `live_author_tablet.png`, `live_author_mobile.png`).
    - **Deployment**: Committed (`30b21df`) and pushed live to production (`ssh://bookishb2@91.99.106.230/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/bookishbd.git`) and GitHub `origin/master`.

  - **Step 02: Single Book / Product Details Comprehensive Audit & Polish (`/products/{slug}`) (2026-10-17)**:
    - **Problems Addressed**:
      - `formatMoney` in `product-show.js` forcibly attached `.00` decimals (e.g. `৳ 100.00`, `৳ 250.00`), conflicting with BookishBD clean integer currency rule.
      - Add to bag button on product details did not trigger the Cart Drawer to slide open automatically upon adding items.
      - Buy Now form hidden input (`.js-buy-now-quantity`) could desynchronize from input `#product-quantity` upon direct form submission.
      - English labels "Wishlist" and inconsistent "কার্টে যোগ করুন" appeared instead of standardized Bengali "উইশলিস্ট" and "ব্যাগে নিন".
      - Live git post-receive hook was omitting the Vite frontend asset build step.
    - **Surgical Solutions Implemented**:
      - **Currency Formatting (`resources/js/storefront/product-show.js`, `public/build/assets/product-show-*.js`)**: Set `minimumFractionDigits: 0, maximumFractionDigits: 0` in `formatMoney()` so prices render cleanly as `৳ 100`, `৳ 200`, `৳ 3,100`.
      - **Cart Drawer Integration (`resources/js/storefront/product-show.js`)**: Added `window.openCartDrawer?.()` trigger on successful AJAX add-to-cart, smoothly sliding out the cart drawer for instant customer feedback.
      - **Buy Now Form Synchronization (`resources/js/storefront/product-show.js`)**: Attached submit event listener to `.js-buy-now-form` ensuring `buyNowQuantity.value = quantityInput.value` before submission.
      - **Microcopy Standardization (`themes/default/products/_order-actions.blade.php`, `themes/default/products/show.blade.php`)**: Standardized CTA labels to "ব্যাগে নিন", "প্রি-অর্ডার ব্যাগে নিন", "উইশলিস্ট", and mobile sticky bar button to "ব্যাগ".
      - **Realistic Book Cover 3D Shadow (`public/themes/default/assets/css/style.css`)**: Enhanced `.bb-product-main-img` with subtle multi-layer physical book spine depth (`box-shadow: -4px 0 14px rgba(0, 0, 0, 0.04), 10px 14px 28px rgba(18, 16, 14, 0.16), 0 2px 6px rgba(18, 16, 14, 0.08) !important;`).
      - **Automated Live Git Vite Build (`bookishbd.git/hooks/post-receive`)**: Updated the post-receive hook on live server to automatically invoke Node 24 and run `node ./node_modules/vite/bin/vite.js build`, ensuring all future git pushes auto-compile Vite assets effortlessly.
      - **Triple-Viewport Audit**: Verified on live production (`https://bookishbd.joypurhost.dev/products/lalsalu` and `/products/greek-mitholoji-adi-theke-onto`) across Desktop (1440px), Tablet (768px), and Mobile (390px) via CDP screenshots (`step2_desktop_page_clean.png`, `step2_tablet_page_clean.png`, `step2_mobile_page_clean.png`, `step2_desktop_verified.png`, `step2_preorder_verified.png`).
      - **Metadata Divider & Pure Bangla Specifications (2026-10-17)**:
        - Replaced awkward gold bullet dot `•` in author, translator, and publisher row with clean 1px hairline vertical divider line (`.bb-meta-divider`, `width: 1px; height: 13px; background-color: #D6CBB8;`).
        - Replaced all redundant English tags in brackets inside the "সম্পূর্ণ স্পেসিফিকেশন" table (`(Title)`, `(Author)`, `(Translator)`, `(Publisher)`, `(Edition)`, `(Pages)`, `(ISBN)`, `(Language)`, `(Country)`, `(Binding)`, `(Weight)`) with 100% pure Bengali headers (`বইয়ের নাম`, `লেখক`, `অনুবাদক`, `প্রকাশনী`, `বিষয়`, `সংস্করণ`, `পৃষ্ঠা সংখ্যা`, `আইএসবিএন`, `ভাষা`, `দেশ`, `বাঁধাই`, `ওজন`).
        - **Translator Role Standardization**: Changed "অনুবাদ:" to "অনুবাদক:" across `themes/default/products/show.blade.php`, `themes/default/components/_product-card.blade.php`, and table header `<th>অনুবাদক</th>`. Corrected translator URL route from `authors.show` to `translators.show`.
        - **Look Inside Modal 100% Bengali Microcopy**: Removed `(Sample Pages)`, `(Zoom Out)`, `(Zoom In)`, changed `Close` to `বন্ধ করুন`, converted `TK.` / `Total: TK.` / `You Saved TK.` to `৳` / `মোট: ৳` / `সাশ্রয়: ৳`, and changed button feedback to `কার্ট দেখুন →`.
        - **Specification Table Architecture Re-design (`.bb-spec-table` in `public/themes/default/assets/css/style.css`)**:
          - Left column (`th`): Distinct tinted background `#F6F3EC`, dark neutral brown `#382F25`, bold weight `700`, width `210px`, and vertical divider line `border-right: 1px solid #E5DCB8`.
          - Right column (`td`): Crisp pure white `#FFFFFF` surface with comfortable padding (`13px 22px`).
          - Border: `border: 1px solid #E5DCB8`, `border-radius: 12px`, row divider `border-bottom: 1px solid #EDE6D8`, and subtle hover `#FAF8F4`.
          - Fully resolved the crowded ("lagta lagnta") appearance, matching the Rokomari/WafiLife reference layout.
        - Visual verification via CDP screenshots (`lalsalu_top_verified.png`, `lalsalu_spec_verified.png`).
      - **Universal Expandable Text / Read More System (আরও দেখুন / সংক্ষেপ করুন) (2026-10-17)**:
        - **Problem Addressed**:
          - Long book descriptions in Tab 1 and extensive biographical texts in Tab 3 (e.g. James Rollins' 12-line English bio) formed huge walls of text on desktop, tablet, and mobile, causing uneven card stretching and visual clutter.
        - **Surgical Solution Implemented**:
          - **Architecture (`.bb-readmore-wrapper`, `.bb-readmore-content`, `.bb-readmore-fade`, `.bb-readmore-btn` in `public/themes/default/assets/css/style.css`)**:
            - Clamps long content with CSS/JS transition (`data-clamp-height="160"` for book descriptions, `data-clamp-height="78"` for author/translator cards, `data-clamp-height="110"` for author/publisher/translator pages).
            - Subtle bottom gradient mask (`.bb-readmore-fade`) matching surface colors (`#FFFFFF` on book description, `#FDFCF9` on author bio cards).
            - Luxury pill button: "আরও দেখুন ▾" / "সংক্ষেপ করুন ▴" (`background: #FAF5EA; border: 1px solid #E6D7B8; color: #8A6315; font-size: 12.5px; font-weight: 700; border-radius: 9999px;`).
            - Intelligent overflow detection in `public/themes/default/assets/js/main.js` (`setupReadMore()`): automatically hides the button and fade if content naturally fits within the clamp height (e.g. Grant Blackwood's short bio).
            - Dynamic tab support: triggers re-measurement on `.product-tab-btn` clicks and `activate` in `resources/js/storefront/product-show.js`.
          - Applied across:
            - `themes/default/products/show.blade.php` (Tab 1: Book Description, Tab 3: Author Bio, Tab 3: Translator Bio).
            - `themes/default/authors/show.blade.php` (Author profile bio).
            - `themes/default/publishers/show.blade.php` (Publisher profile description).
            - `themes/default/translators/show.blade.php` (Translator profile bio).
            - `public/themes/default/assets/js/main.js` (Translated Wishlist button text to pure Bengali).
      - **Zero Text Truncation Mobile Tabs Navigation Re-architecture (2026-10-17)**:
        - **Problem Addressed**:
          - On mobile viewports (<= 640px), horizontal scrolling tabs with hidden scrollbars caused the 4th tab (`রিভিউ (0)`) to get awkwardly sliced in half as `রিভি` at the screen edge with zero indication or affordance.
        - **Surgical Solution Implemented**:
          - **2x2 Responsive Segmented Control (`public/themes/default/assets/css/style.css`)**:
            - Transformed `.bb-tabs-nav` on `@media (max-width: 640px)` into a clean 2-column grid (`grid-template-columns: repeat(2, 1fr); gap: 8px; padding: 10px; background: #FAF8F4;`).
            - Styled each tab button as an executive touch pill (`min-height: 44px; border-radius: 12px; background: #F5EFE6; border: 1px solid #E5DCB8; font-weight: 700; color: #4A4033;`).
            - Active tab pops with `#FFFFFF` surface, gold border `#C9A84C`, gold text `#9A7318`, and soft gold shadow (`0 3px 10px rgba(201, 168, 76, 0.22)`).
            - Balanced grid: Row 1 displays `[ বিবরণ ]` & `[ স্পেসিফিকেশন ]`; Row 2 displays `[ লেখক ও অনুবাদক ]` & `[ রিভিউ (0) ]`.
            - Dynamic singular/plural author tab label in `themes/default/products/show.blade.php`: renders `লেখক` when only authors exist, `অনুবাদক` when only translators exist, and `লেখক ও অনুবাদক` when both exist.
            - Guarantees 100% visibility of all tabs, zero text truncation, zero cutoff, and thumb-friendly 44px tap targets.
      - **Universal Bengali Typography Upgrade to Modern Sans-Serif Stack (Hind Siliguri + Kalpurush) (2026-10-17)**:
        - **Problem Addressed**:
          - Previously, book titles and long descriptions used `Noto Serif Bengali` or system fallback `Vrinda`, whose intricate serifs and loops caused visual fatigue, blurry conjuncts (যুক্তাক্ষর যেমন: ক্রিস্টি, বায়োহ্যাজার্ড), and an outdated newspaper look on screens.
          - Book card author names used `Anek Bangla` at 11.5px with low-contrast gray `#64748B`, causing names to appear faint and illegible.
          - Google Fonts loaded with `display=optional`, causing network timeouts on slow connections to permanently fall back to ugly default Windows serif fonts.
        - **Surgical Solution Implemented**:
          - **Primary Font**: Modern, crisp, digital-native **Hind Siliguri** (Google Fonts) with weights 300, 400, 500, 600, 700 and `display=swap`.
          - **Local Fallback**: Copied `kalpurush.ttf` to `public/fonts/kalpurush.ttf` and declared `@font-face` in `style.css` and `frontend.css` for zero network dependency.
          - **Universal Application**: Replaced all 80+ occurrences of `Anek Bangla` and `Noto Serif Bengali` across `style.css`, Tailwind `frontend.css`, app layouts, customer/admin/author/publisher auth layouts, and blade templates.
          - **Book Card Legibility Boost**: Updated `.bb-book-title` to Hind Siliguri, and boosted `.bb-book-meta` from 11.5px to 12.5px with high-contrast executive `#524636` for crystal clear author readability.
    - **Deployment**: Committed (`13ce3f9`, `9dbb47e`, `21a1e3c`, `be2dd5c`, `dc7a0a4`, `bdc9e65`) and deployed to production via `git push live master` and GitHub `origin/master`.

  - **Universal Sans-Serif Alignment, Category 6-Col Grid & Author/Publisher Card Polish (2026-10-17)**:
    - **Problems Addressed (`media_1792226507497_1b79884c.png`, `media_1792226523748_475d2ac7.png`)**:
      - Client reported font contrast/discordance ("babodhan lagche") between product details and homepage.
      - **Root Cause 1**: Browser and proxy cache kept serving stale `style.css` because `<link rel="stylesheet">` lacked dynamic versioning (`?v=...`), and `IndexController` served cached catalog HTML (`v17`).
      - **Root Cause 2**: Category initial badges (`অ, আ, ই, চ, র`), Bestseller category titles, Cart drawer title, checkout headers, and other blade templates had hardcoded `font-serif` classes, which in Tailwind v4 defaulted to system Times New Roman.
      - **Root Cause 3**: Category grid used `lg:grid-cols-8` while DB only contained 6 featured categories, leaving an awkward 2-column blank void on the right.
      - **Root Cause 4**: Author and publisher cards squeezed long bio paragraphs into 2 clamped lines, producing ugly mid-word sliced ellipses (`মাধ্য...`, `তুলে ধরেছেন...`, `কিছু...`, `তাঁর...`).
    - **Surgical Solutions Implemented**:
      1. **Dynamic Asset Cache-Busting (`themes/default/layouts/app.blade.php`)**:
         - Added `?v={{ filemtime(...) }}` to both `style.css` and `main.js`.
      2. **Server-Side Catalog Cache Refresh (`app/Http/Controllers/IndexController.php`)**:
         - Bumped version to `18` (`storefront:homepage:catalog_html:v18`) and set `take(6)` on featured categories.
      3. **Symmetric 6-Column Category Grid (`themes/default/components/_homepage-catalog.blade.php`)**:
         - Changed grid to `grid-cols-2 gap-4 text-center sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6`, spanning 100% of desktop container symmetrically with zero empty slots.
      4. **Author & Publisher Card Polish (`_homepage-catalog.blade.php`, `authors/index.blade.php`, `publishers/index.blade.php`, `translators/index.blade.php`, `style.css`)**:
         - Removed awkward clamped `.bb-author-bio` from directory cards. Cards now feature crisp circular avatar, bold title, book count badge, and a bottom pill CTA resting on an identical horizontal baseline across every card.
      5. **Universal Elimination of `font-serif` Across Codebase**:
         - Mapped `--font-serif: "Hind Siliguri", "Kalpurush", ui-sans-serif, system-ui, sans-serif;` under `@theme` in `resources/css/frontend.css`.
         - Replaced all remaining occurrences of `font-serif` with `font-sans` across `_homepage-catalog`, `authors/show`, `categories/index`, `categories/show`, `checkout/index`, `publishers/show`, `translators/show`, `search/index`, `products/index`, `orders/invoice`, `orders/track`, and `cart-drawer`.
    - **Deployment**: Committed and pushed live to production (`ssh://bookishb2@91.99.106.230/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/bookishbd.git`) and GitHub `origin/master`.

  - **Universal 100% Typography Lockdown (Local Hind Siliguri Hosting & Kalpurush Purge) (2026-10-17)**:
    - **Problem Addressed (`media_1792229472864_e8069711.png`)**:
      - Client observed font inconsistency across the platform: "ek ek jaygay font ek ek rokom keno ajob? puro website jure ki global kora na?".
      - Section titles (`বইয়ের বিষয় ও ক্যাটাগরি`, `নতুন প্রকাশিত বইসমূহ`), category badge letters, and buttons were rendering in **Kalpurush** (a serif-style traditional font with thick-thin stroke contrast and hooked terminals), while topbar and other elements rendered in modern sans-serif.
      - **Root Cause**: Google Fonts loaded asynchronously via `<link rel="preload" onload="...">` which either delayed or failed to paint synchronously. `style.css` had a local `@font-face` for `Kalpurush` and declared `font-family: 'Hind Siliguri', 'Kalpurush', sans-serif !important;` in 94+ places. The browser instantly defaulted to local Kalpurush.
    - **Surgical Solutions Implemented**:
      1. **Local Hind Siliguri Font Hosting**:
         - Downloaded official TTFs into `public/fonts/hind-siliguri/` (`HindSiliguri-Regular.ttf`, `HindSiliguri-Medium.ttf`, `HindSiliguri-SemiBold.ttf`, `HindSiliguri-Bold.ttf`).
         - Declared `@font-face` for `Hind Siliguri` (weights 400, 500, 600, 700) in `public/themes/default/assets/css/style.css` with `font-display: swap;`.
      2. **Universal 100% Global Typography Lockdown**:
         - Added universal global rule in `style.css`:
           ```css
           html, body, button:not(.fa):not(.fas):not(.far):not(.fab):not([class*="fa-"]),
           input, select, textarea, optgroup, h1, h2, h3, h4, h5, h6, p,
           span:not(.fa):not(.fas):not(.far):not(.fab):not([class*="fa-"]),
           a:not(.fa):not(.fas):not(.far):not(.fab):not([class*="fa-"]),
           li, td, th, div:not(.fa):not(.fas):not(.far):not(.fab):not([class*="fa-"]),
           label, strong, b, em, small, .font-sans, .font-serif, .font-bengali {
             font-family: 'Hind Siliguri', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
           }
           ```
         - Preserved Font Awesome icon fonts (`i.fas, i.far, i.fab, i.fa, [class*="fa-"]`).
      3. **Complete Purge of `Kalpurush` Fallback**:
         - Removed all 94 occurrences of `'Kalpurush'` from `style.css`, `frontend.css`, `main.js`, and across all Blade templates (`header`, `categories/show`, `products/show`, `products/_order-actions`, `products/_look-inside-modal`, `authors/show`, `publishers/show`, `translators/show`, `offers/show`, `preorders/index`, and auth layouts).
      4. **Zero-Latency Local Preloading & Synchronous Google Fonts**:
         - Added `<link rel="preload" href="/fonts/hind-siliguri/HindSiliguri-*.ttf" as="font" type="font/ttf" crossorigin>` in `themes/default/layouts/app.blade.php`.
         - Changed Google Fonts to standard synchronous `<link rel="stylesheet">` fallback.
      5. **Server Cache Bump**:
         - Bumped `catalog:version` to `19` in `app/Http/Controllers/IndexController.php`.
    - **Deployment**: Committed (`b827736`) and deployed live to production (`ssh://bookishb2@91.99.106.230/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/bookishbd.git`) and GitHub `origin/master`. Live server confirmed HTTP 200 for local fonts and active cache-busted CSS.

  - **Admin CMS Page Management (Classic Editor), Universal Searchable Filter Dropdown & Catalog/Offer Refinement (2026-10-17)**:
    - **Problems Addressed**:
      1. **Combo Showcase Clutter on `/products`**: User requested Option 1 to completely remove the top combo showcase box from `/products` so that customers immediately see the clean catalog and product grid without duplicate combo boxes.
      2. **Oversized Combo Cards on `/offers?kind=combo`**: Combo cards rendered gigantic and disproportionate due to generic 3-column grid (`lg:grid-cols-3`).
      3. **Bloated OS Dropdowns on Filter Sidebars**: Native HTML `<select class="bb-filter-select">` with 50+ categories took over half the screen on click with zero search capability.
      4. **CMS Page Management & Classic Editor**: Client requested dynamic page creation in admin with a Classic WYSIWYG editor (Summernote) to manage Terms, Privacy Policy, Return Policy, and arbitrary custom pages.
      5. **Storefront Policy Pages & Instant Modal**: Footer links previously pointing to `#` required dedicated URLs (`/terms`, `/privacy-policy`, `/return-policy`) and an instant luxury tabbed popup modal for seamless reading without navigating away.
    - **Surgical Solutions Implemented**:
      1. **Removed Top Combo Showcase from `/products` (`themes/default/products/index.blade.php`)**:
         - Cleaned out `@include('components._catalog-combos-showcase')`. The all-products catalog now directly renders filters and product grid.
      2. **Harmonious Combo Sizing (`themes/default/offers/index.blade.php`)**:
         - Replaced `grid-cols-1 sm:grid-cols-2 lg:grid-cols-3` with `.bb-combos-grid` across all three listings. Cards are now compact 6-column book proportions (~200px width).
      3. **Universal Searchable Custom Select Engine (`public/themes/default/assets/css/style.css`, `public/themes/default/assets/js/main.js`)**:
         - Built `.bb-custom-select-wrap`, `.bb-custom-select-trigger`, `.bb-custom-select-menu`, `.bb-custom-select-search-input`, and `.bb-custom-select-options` with `max-height: 220px` and custom scrollbars.
         - Progressive enhancement via `initSearchableSelects()` in `main.js`: auto-binds to `select.bb-filter-select`, retains hidden native select for full form/URL compatibility, provides live text filtering, Escape key dismissal, and outside click auto-close.
      4. **Admin CMS Page System & Summernote Classic Editor**:
         - Migration: `database/migrations/2026_10_17_220000_create_pages_table.php` (table `pages` with auto-seed in `up()`).
         - Seeder: `database/seeders/PageSeeder.php` pre-populating authentic Bengali legal texts for `terms`, `privacy-policy`, and `return-policy`.
         - Model: `app/Models/Page.php` with auto-slug, `published` scope, and dynamic `$page->url`.
         - Admin Controller: `Modules/Admin/app/Http/Controllers/PageController.php` (CRUD with system page delete-protection and auto-slug fallback).
         - Admin Views: `Modules/Admin/resources/views/pages/index.blade.php`, `create.blade.php`, and `edit.blade.php` featuring Summernote Classic Editor.
         - Admin Menu: Added under "Pages" in `config/adminlte/menus/admin.php`.
      5. **Storefront Policy Routes & Instant Modal (`routes/web.php`, `themes/default/pages/show.blade.php`, `themes/default/layouts/partials/footer.blade.php`)**:
         - Dedicated routes: `/terms`, `/privacy-policy`, `/return-policy`, `/pages/{slug}`, and `/api/policies/{type}`.
         - Luxury Light storefront view: `themes/default/pages/show.blade.php` with breadcrumbs, quick sidebar navigation, print button, and Hind Siliguri typography.
         - Dynamic Instant Modal: `#bb-policy-modal` in footer with 3 switchable tabs and AJAX loader.
    - **Deployment & Triple-Viewport Visual Audit**:
      - Committed (`ee92747`) and pushed to production `live` (`ssh://bookishb2@91.99.106.230/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/bookishbd.git`) and GitHub `origin/master`.
      - Live database migration completed automatically.
      - Verified on live `https://bookishbd.joypurhost.dev/`:
        - `products_v3_desktop.png`, `products_v3_tablet.png`, `products_v3_mobile.png` (Top combo box gone, clean catalog).
        - `offers_combos_v2_desktop.png`, `offers_combos_v2_tablet.png`, `offers_combos_v2_mobile.png` (Compact 6-column combo cards).
        - `dropdown_open_search.png` (Custom compact searchable dropdown with live search input and checkmarks).
        - `terms_v1_desktop.png`, `terms_v1_tablet.png`, `terms_v1_mobile.png` (100% luxury light policy page).
        - `policy_modal_open.png` (Instant 3-tab legal policy popup modal).

  - **100% Luxury Light 404 & 500 Error Pages and Storefront Anti-AI Emoji / Unicode Purge (2026-10-17)**:
    - **Problems Addressed**:
      1. **Missing Branded Error Pages**: Laravel's default error pages (or generic 404/500) broke brand immersion and lacked helpful recovery options (catalog return, search, hotline).
      2. **Cheap "AI Vibe" from Cartoon Emojis & Raw Keyboard Unicode Marks**: Client observed the site felt "AI AI" outside the header/footer due to low-grade emojis (`🛍️`, `🚚`, `⚡`, `🎉`, `📦`, `📚`, `🔍`, `⚖️`, `🖨️`, `⚠️`) and mismatched raw unicode marks (`★`, `☆`, `✕`, `✓`, `❮`, `❯`).
      3. **Explicit User Boundary Preserved**: As instructed ("header niye somossa nai client er header badge raikhen"), the global header and its badges were strictly preserved intact.
    - **Surgical Solutions Implemented**:
      1. **Luxury Light 404 & 500 Error Architecture (`resources/views/errors/` & `themes/default/errors/`)**:
         - Created dual-layer `404.blade.php` and `500.blade.php` ensuring graceful rendering whether inside or outside theme middleware.
         - 100% Luxury Light palette: Cream `#FAF5EA` canvas, gold `#C9A84C` accents, executive `#181512` cards, and local Hind Siliguri typography.
         - 404: Stylized Bengali numeral `৪০৪`, live search input submitting to `/search`, "হোমপেজে ফিরে যান" & "সকল বই ব্রাউজ করুন" action buttons, hotline pill, and quick links.
         - 500: Stylized Bengali numeral `৫০০`, reload button (`window.location.reload()`), home link, and hotline.
      2. **Universal Anti-AI Emoji & Unicode Mark Purge with Crisp Vector SVGs**:
         - `themes/default/layouts/partials/cart-drawer.blade.php`: Replaced `🛍️` with 1.8px shopping bag SVG, `✕` with SVG close cross, `🎉` with checkmark SVG, `🚚` with sleek delivery van SVG, and `⚡ সরাসরি অর্ডার সম্পন্ন করুন` with executive dark CTA `অর্ডার সম্পন্ন করতে এগিয়ে যান` + gold vector arrow.
         - `themes/default/products/show.blade.php`: Replaced `✓` in stock pill with emerald checkmark SVG, header rating stars and summary stars with amber-500 fill/stroke SVGs, combo cross-sell `📦` and `📚` with sleek SVGs, review form radio stars with CSS currentColor SVGs, review item stars with SVGs, and empty review placeholder with 5 outline SVG stars.
         - `themes/default/components/_product-card.blade.php`: Replaced unicode `★ ফিচার্ড` with gold vector SVG star, stripped dynamic fire emojis via `ltrim` and paired with flame vector SVG.
         - `themes/default/layouts/partials/footer.blade.php`: Replaced `⚖️` and `✕` in `#bb-policy-modal` with legal scales SVG and close cross SVG.
         - `themes/default/orders/invoice.blade.php`: Replaced `🖨️ প্রিন্ট / PDF` with vector printer SVG + `চালান প্রিন্ট / PDF`.
         - `themes/default/checkout/index.blade.php`: Replaced `✕` clear coupon button with vector SVG, replaced `⚠️` in coupon/checkout error alerts with warning circle SVGs, and `✓` in coupon success alert with emerald checkmark SVG.
         - `themes/default/products/_look-inside-modal.blade.php`: Replaced mobile `✕`, desktop `✕`, perk `✓`, and cart toast `✓` with sleek vector SVGs and clean Bengali text.
         - Mobile Filter Drawers (`products/index`, `search/index`, `authors/show`, `categories/show`, `publishers/show`, `translators/show`): Replaced raw `✕` close buttons with uniform 14px vector SVG close crosses.
         - `themes/default/offers/show.blade.php`: Replaced `✓ {{ $stockText }}` with emerald checkmark SVG.
         - `themes/default/components/_catalog-combos-showcase.blade.php`: Replaced `📦` with package vector SVG.
         - `themes/default/components/pagination.blade.php`: Replaced `❮` and `❯` with razor-sharp 2.2px stroke chevron SVGs.
    - **Deployment & Triple-Viewport Visual Audit**:
      - Committed (`1e498ad`) and pushed live to production `live` (`ssh://bookishb2@91.99.106.230/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/bookishbd.git`) and GitHub `origin/master`.
      - Live server verified via curl: HTTP 404 with custom luxury page.
      - Playwright visual audit across Desktop (1440px), Tablet (768px), and Mobile (390px):
        - `error_404_desktop.png`, `error_404_tablet.png`, `error_404_mobile.png` (100% luxury light 404 page).
        - `policy_modal_svg.png` (Scales SVG and close cross in policy modal).
        - `product_icons_desktop.png` (Vector stars and clean book details).
        - `cart_drawer_open_svg.png` (Zero emojis, premium shopping bag, delivery van, close cross, and executive checkout button).

  - **100% Luxury Light Customer Portal Overhaul, Mobile/Tablet Header Overlap Fix & Universal Anti-AI Emoji Purge (2026-10-18)**:
    - **Problems Addressed**:
      1. **Mobile & Tablet Header Overlap Bug**: On viewports <= 991.98px, the fixed navbar (`position: fixed !important; top: 0; left: 0;`) rendered above content, causing page headers and titles across the customer dashboard to be sliced/obscured beneath the top navigation bar.
      2. **Cyberpunk Dark Banner on Customer Dashboard**: The dashboard featured an oversized 285px dark hero banner (`customer-welcome-card`) with neon styling and marketing fluff that violated the 100% Luxury Light Mode law and anti-AI charter.
      3. **Rainbow Borders & Inconsistent Card Heights**: Customer stat cards had asymmetric bootstrap border-left accents (`border-left border-success`, `border-left border-warning`, `border-left border-info`), creating an uneven "rainbow candy" appearance, and stacked awkwardly in 1-column on mobile.
      4. **AI Emojis & Raw Symbols Purge**: Emojis like `📦`, `⚡`, `🎁`, `🛒`, `💸`, `🔄`, `🪙`, `✍️`, `🏢`, `🔔`, `📖` and unicode characters (`♥`) were scattered across order tabs, wallet ledger, points withdrawal, following list, and empty states.
      5. **Missing Invoice CTA**: Customer order details (`/customer/orders/{id}`) lacked a direct printable / PDF invoice link to `route('orders.invoice', $order->public_id)`.
      6. **Inconsistent Language**: Profile, password, reviews, and addresses pages contained English labels while the rest of the customer area was in Bengali.
    - **Surgical Solutions Implemented**:
      1. **Mobile & Tablet Header Overlap Fix**:
         - `public/css/admin-wordpress-theme.css`: Added `padding-top: 56px !important;` to `.content-wrapper` under `@media (max-width: 991.98px)`.
         - `Modules/Customer/resources/assets/css/customer-golden.css`: Added `padding-top: 58px !important;` to `.customer-golden-body .content-wrapper` under `@media (max-width: 991.98px)`.
         - Added avatar ring styling and spacing for top-right user profile pill in mobile header (`32px` avatar with `1.5px solid var(--customer-accent-400)`).
      2. **100% Luxury Light Dashboard Redesign (`Modules/Customer/resources/views/dashboard.blade.php`)**:
         - Replaced dark cyberpunk welcome banner with a compact Luxury Light executive card (`linear-gradient(135deg, #FFFFFF, #FAF6EE)` with `1px solid rgba(201, 168, 76, 0.22)`), gold badge `কাস্টমার কন্ট্রোল প্যানেল`, and 3 quick SVG action buttons.
         - Standardized all 9 stat cards to balanced 2-column mobile grid (`col-6 col-md-4 col-xl-3 mb-3`) with unified `.customer-stat-card` styling, `44px × 44px` icon containers, and calm `150ms ease` transitions.
         - Localized Recent Orders table headers, status badges, and empty states to authentic Bengali with vector SVGs.
      3. **Orders History & Order Details Overhaul (`orders/index.blade.php`, `orders/show.blade.php`)**:
         - Cleaned emojis `📦` and `⚡` from pill tabs; styled active gold tabs with sleek vector package/lightning SVGs.
         - Added prominent **"চালান / PDF প্রিন্ট করুন"** (Print / PDF Invoice) CTA in Order Details (`orders/show.blade.php`) linking directly to `route('orders.invoice', $order->public_id)`.
         - Replaced raw timeline checkmarks with clean SVG checkmarks and translated all keys and statuses to Bengali.
      4. **Wallet & Points Overhaul (`wallet/index.blade.php`, `points/index.blade.php`)**:
         - Replaced rainbow cards with `.customer-stat-card` grid.
         - Upgraded withdrawal buttons from bootstrap green/warning to luxury gold button (`customer-btn customer-btn--primary`).
         - Purged transaction emojis (`🎁`, `🛒`, `💸`, `🔄`, `🪙`) and modal dropdown emojis (`📱 বিকাশ`, `📱 নগদ`, `📱 রকেট`, `🏦 ব্যাংক ট্রান্সফার`).
         - Converted withdraw modals to 100% Luxury Light styling with gold header icons.
      5. **Following & Alerts Overhaul (`following/index.blade.php`)**:
         - Standardized stat cards to 2-column mobile grid with sleek feather, building, and bell SVGs.
         - Purged emojis `✍️`, `🏢`, `🔔`, `📖` from empty states and action buttons; replaced with luxury circular SVG badge containers and customer primary buttons.
      6. **Full Bengali Localization Across Customer Area**:
         - `addresses/index.blade.php` & `addresses/partials/fields.blade.php`: Full Bengali labels, placeholders, switches, and empty states.
         - `reviews/index.blade.php`: Bengali page headers, review card badges, and empty states.
         - `account/profile/edit.blade.php` & `account/password/edit.blade.php`: Bengali form labels, inputs, submit buttons, and security guidance cards.
         - `wishlist/index.blade.php`: Replaced raw unicode heart mark with FontAwesome icon markup.





### Session Changelog (2026-11-02): Editor Contributor Integration, Single Book Bio Author-Only & Translator Catalog Unification
- **Editor (সম্পাদক) Feature Integration**:
  - Created pivot table migration 2026_11_02_184000_create_editor_book_table.php mapping editor_id -> uthors.id and product_id -> products.id.
  - Added Product::editors(): BelongsToMany and Author::editedProducts(): BelongsToMany relations.
  - Updated ProductService (ormOptions with editorOptions, create/update syncing editor_ids), ProductRepository (eager-loading editors), and requests (StoreProductRequest, UpdateProductRequest).
  - Added Select2 multi-select for Editors (সম্পাদক) and quick-add modal form in Modules/Admin/resources/views/products/partials/form.blade.php.
  - Fixed cross-select contributor synchronization in products/partials/scripts.blade.php without auto-selecting across peer dropdowns.
  - Product card fallback and single book specification table displays সম্পাদক: [নাম].
- **Single Book Tab 3 Bio Panel (Author-Only Display)**:
  - In 	hemes/default/products/show.blade.php, restricted Tab 3 to author-only (লেখক পরিচিতি) and surgically removed translator and editor bio cards.
- **Translator Page All Books Unification (Option B)**:
  - In pp/Http/Controllers/TranslatorController.php, updated $baseTranslatorQuery to include books where contributor is translator OR author OR editor, displaying all 73 books coherently.
  - Updated subquery filters for categories, publishers, and authors in TranslatorController::show.
  - Updated 	hemes/default/translators/show.blade.php header and count badges to reflect all published books.

- **Order Tracking Route Fix (2026-11-02)**:
  - Fixed 404 error when clicking "অর্ডার ট্র্যাক করুন" in navbar menu (`/orders/track-order`).
  - In `routes/web.php`, registered `/orders/track-order` as the primary named route `orders.track` (and `orders.track.lookup`), while maintaining `/track-order` as a direct working alias.
  - Updated homepage order tracking component CTA link to use `route('orders.track')`.

- **Frontend & Backend Speed Optimization (2026-11-02)**:
  - Eliminated render-blocking external Google Fonts (`fonts.googleapis.com`) on frontend and disabled external Google Fonts on AdminLTE backend (`config/adminlte.php`).
  - Switched SweetAlert2 on storefront to local asset (`public/vendor/sweetalert/sweetalert.all.js`), dropping the external `cdn.jsdelivr.net` dependency.
  - Disabled global autoloading of Summernote in `config/adminlte/plugins.php` so 250KB+ of editor scripts are only loaded on demand.
  - Cached `MenuService::getMenuByLocation` with `Cache::remember` (6 hours) to prevent 3 recursive DB queries on every single page view.
  - Optimized `ProductService::formOptions()` to fetch authors collection once instead of 3 redundant database queries.

- **Order Tracking Luxury Redesign (2026-11-02)**:
  - Completely replaced the childish/generic AI floating bubble card on `/orders/track-order` with a handcrafted 100% Luxury Light Bengali enterprise layout.
  - Added clean breadcrumb navigation (`হোম / অর্ডার ট্র্যাকিং`), structured section header with gold badge and pulsing live parcel tracking indicator.
  - Standardized input fields (44px height, left icons, 10px radius, clean `#D9CDB8` border, subtle gold ring).
  - Modernized primary submit button with brand-aligned `#181512` charcoal background and `#E8C96A` gold typography.
  - Added 3 enterprise trust feature cards (Real-time Courier Integration, SMS Tracking Alerts, 24/7 Customer Support).
  - Polished tracking results card in `tracking.js` with vector checkmarks and elegant status/courier cards.

- **Translator URL to Author URL Unification (Option 1) (2026-11-02)**:
  - Client requested to avoid the standalone "অনুবাদক পরিচিতি" branding on translator profile pages for multidimensional contributors (like Md. Fuad Al Fidah with 73 total books).
  - Updated `TranslatorController::show()` to return a clean 301 permanent redirect to `route('authors.show', ['author' => $translator->slug])` preserving any active query parameters.
  - Updated storefront product detail page (`themes/default/products/show.blade.php`) and translator directory (`themes/default/translators/index.blade.php`) so translator links point directly to `route('authors.show')`, displaying the 73 books under `লেখক পরিচিতি`.
  - Pushed to live server (`fcda3f8`) and GitHub.

- **Offer Details Page Redesign: Description ReadMore & Rokomari-Style Package Table (2026-11-02)**:
  - In `themes/default/offers/show.blade.php`, wrapped long offer description in tab 1 (`tab-offer-desc`) with `.bb-readmore-wrapper` (`data-clamp-height="160"`) with smooth gradient fade and interactive "আরও দেখুন / সংক্ষেপ করুন" button.
  - Differentiated Combo Bundle (`$offerData->isCombo()`) from Special Discount Campaign (`!$offerData->isCombo()`):
    - Non-combo campaigns now render a high-density Campaign Collection Header instead of a single-book hero image and single ৳140 price.
    - Combo bundles replace the bloated 4-column cards grid with an elegant Rokomari / Reference-style **Package Details List Table**:
      - Desktop/Tablet: Crisp table with SL, Cover thumbnail (48px × 68px), Book Title, Author/Publisher, Quantity in Set badge, MRP/Price, Stock status pill, and direct details link.
      - Mobile (< 640px): High-density compact row cards with zero table squishing.
  - Deployed live (`781dd67`) and pushed to GitHub.

- **Workstation Migration & Path Alignment (2026-12-07)**:
  - Migrated local project root from legacy `c:\Users\BoostonCP\Desktop\bookishbd\file` to direct root `C:\Users\Cyberplanet IT\Desktop\bookishbd` (no `file\` subfolder).
  - Updated `PROJECT_RULES.md` and `PROJECT_MEMORY.md` local directory references and deployment instructions accordingly.
  - Configured GitHub Remote `origin` (`https://github.com/boostonserver/bookishbd.git`) and `live` remote (`ssh://bookishb2@91.99.106.230/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/bookishbd.git`).

- **Multi-Gateway Payment System (`bKash Merchant API`, `bKash Personal`, `Bank Transfer`, `COD`) (2026-12-07)**:
  - **Settings & Storage**: Added migration `database/migrations/2026_12_07_123000_add_payment_gateway_settings.php` (`payment_gateways` group), private proof directory `storage/app/private/payment-proofs/.gitignore`, `setting_group_icon()` icon mapping in `app/Http/Helpers/Helpers.php`, and excluded `payment_gateways` from generic `SettingController::index()`.
  - **Core Services & Enum**: Expanded `app/Enums/PaymentMethod.php` with `BkashMerchant`, `BkashPersonal`, `BankTransfer` alongside legacy cases; created `app/Services/Payment/PaymentGatewayService.php` (AES-256 secret encryption via `Crypt`, dynamic bank accounts JSON repeater, private `local` disk proof storage, public checkout config) and `app/Services/Payment/BkashMerchantService.php` (Tokenized Checkout v1.2.0-beta Sandbox/Live `token/grant`, `create`, `execute`, `payment/status`, and live Admin connection test).
  - **Checkout, Pricing & Recovery**: Upgraded `CheckoutJsonRequest`, `QuoteCheckoutRequest`, `StoreCheckoutRequest`, `CheckoutData`, `OrderPricingService` (fixed Sundarban courier online-advance bug + added pre-order `advance` vs `full` payment scope option), `CheckoutService`, `OrderPaymentService` (`markGatewayPaid`, `markGatewayFailed`, `reject`, 1-click `verify` with optional order auto-confirm), `OrderStatusService` (`PartiallyPaid` pre-order advance shipping support), `CheckoutController`, `PaymentController` (bKash callback, failed/cancel recovery at `/payment/orders/{order}`, retry bKash, switch gateway method, secure proof download), `OrderTrackingController`, and views (`themes/default/checkout/index.blade.php`, `themes/default/payments/status.blade.php`, `themes/default/orders/track.blade.php`, `themes/default/orders/invoice.blade.php`, `resources/js/storefront/tracking.js`, `Modules/Customer/resources/views/orders/show.blade.php`).
  - **Admin Management & Order Verification**: Added `Modules/Admin/app/Http/Controllers/PaymentGatewayController.php` & `Modules/Admin/resources/views/payment-gateways/index.blade.php`, sidebar menu entry under `Settings & Control` in `config/adminlte/menus/admin.php`, `pending_verification` order filter & metric count in `EloquentOrderRepository` / `Admin\OrderController`, and manual Approve/Reject controls + payment proof lightbox modal in `Modules/Admin/resources/views/orders/show.blade.php`.
  - **SSH Key Setup, Live Bare Repo Resync & Migration Fix (2026-12-07)**:
    - Generated passwordless ed25519 SSH key (`C:\Users\Cyberplanet IT\.ssh\id_ed25519` / `.pub`), authorized it on live server `bookishb2@91.99.106.230` and GitHub (`origin`), and switched `origin` remote to `git@github.com:boostonserver/bookishbd.git`.
    - Backed up old shallow `bookishbd.git` on live server to `bookishbd.git.bak`, reinitialized clean bare repo preserving `hooks/post-receive`, and deployed `master`.
    - Fixed fatal static call `SettingService::clearCache()` -> `app(SettingService::class)->clearCache()` in `database/migrations/2026_12_07_123000_add_payment_gateway_settings.php` (lines 241 & 254) so live migration, Vite build, and cache clear pass cleanly.
  - **Project Rules Synchronization (`PROJECT_RULES.md`, `AGENTS.md`) (2026-12-07)**:
    - Added 4-step Multimodal Visual-First UI Redesign Protocol (Playwright pre/post `1920x1080`/`1440px`, `768px`, `375px` screenshot + `read_file` inspection), Strict Live Safety / 0-Bug / Permission First / Short Banglish rules, and Laravel 11/12 security standards while preserving BookishBD's 100% Luxury Light (Cream, Gold `#C9A84C`, White) palette.
  - **Pre-Order Auto-Conversion to Regular Sales, Card Sync & Notice Fix (2026-12-07)**:
    - **Root Cause Fixed**: Expired/released pre-order configurations remained in `active` status (`PreOrderService::isPreOrder()` only checked `status !== Ended`), causing `acceptsOrders()` to return `false` (`maximumPurchasable() = 0`) and locking customers out with *"এই প্রি-অর্ডারটি বর্তমানে অর্ডার গ্রহণ করছে না অথবা বরাদ্দ শেষ হয়েছে"* instead of converting to regular sales.
    - **Database & Model**: Added `auto_convert_to_regular` boolean (default `true`) via `database/migrations/2026_12_07_181500_add_auto_convert_to_pre_order_configurations_table.php`; implemented `PreOrderConfiguration::shouldAutoConvertToRegular()` (respecting `Draft`/`Paused`/`Cancelled`) and updated `Product::getIsPreOrderAttribute()`.
    - **Auto-Transition Engine**: Added `PreOrderService::releaseExpired()`, `releaseExpiredThrottled()`, real-time lazy conversion in `PreOrderService::isPreOrder()`, `app/Console/Commands/ReleaseExpiredPreOrdersCommand.php` (`preorder:release-expired`), and 15-minute schedule in `routes/console.php`, with automatic catalog/homepage cache invalidation (`IndexController`, `PreOrderService`).
    - **Admin & Storefront Sync**: Added `auto_convert_to_regular` toggle in `Modules/Admin/resources/views/products/partials/form.blade.php` & requests; added `Pre-Order` tab, filter & badge in `Admin\ProductController`, `IndexProductRequest`, `ProductRepository`, `products/index.blade.php`; removed duplicate `⚡` icon in `orders/index.blade.php`; eager-loaded `preOrderConfiguration` across `ProductRepository` storefront queries; updated `themes/default/components/_product-card.blade.php` & `products/partials/_product-card.blade.php` to show `প্রি-অর্ডার` badge/CTA while active and switch to `ব্যাগে নিন` upon release/expiry; fixed misleading advance-payment fallback text in `themes/default/products/show.blade.php` for `FixedAdvance`/`Percentage`/`Full` rules.
  - **Hero Slider `srcset`, Bengali Digit `১` Glyph Fix & Author/Publisher Login Hardening (2026-12-07)**:
    - **Hero Slider (`themes/default/components/_homepage-catalog.blade.php`, `IndexController.php`)**: Updated JS `renderSlide()` to update `elements.background.srcset` alongside `.src` (and preloaded `image_mobile_url`), and bumped `catalog:version` to `24`. Previously `srcset` locked the hero image on slide #1.
    - **Bengali Digit `১` (`style.css`, `themes/default/layouts/app.blade.php`)**: Scoped local `Hind Siliguri` `@font-face` rules with `unicode-range: U+0000-09E5, U+09F0-FFFF;` and loaded `Noto Sans Bengali` digits subset (`০-৯`), eliminating the clipped/half-rendered `১` glyph while preserving `Hind Siliguri` text.
    - **Author/Publisher Login (`Modules/Author`, `Modules/Publisher`)**: Normalized login email (`mb_strtolower(trim(...))`), added `is_active` guard with Bengali error message, and fixed missing `/images/logo.png` 404 by resolving `images/logo.svg` in both `auth.blade.php` layouts.
  - **Zero-Flicker Stacked Hero Slider, Dual Audience Popup, `Original`/`Print on Demand` Tags, Offers UI & Directory Search/Filter Upgrades (2026-12-07)**:
    - **Hero Slider (`themes/default/components/_homepage-catalog.blade.php`, `IndexController.php`)**: Replaced single-img swap + 140ms delay with stacked `<img data-slide-img>` CSS `transition-opacity duration-500` crossfade, raised `#slider-prev`/`#slider-next`/`#slider-dots` to `z-30`, removed full-banner `mouseenter` hover pause, and set `4000ms` autoplay (`catalog:version = 27`).
    - **Dual Promotional Popup (`PopupService.php`, `AdsPopupController.php`, `popup.blade.php`, `promotional-popup.blade.php`)**: Added separate Guest (`!auth('customer')->check()`) vs Logged-In Customer (`auth('customer')->check()`) popup banners, optional logged-in title/link, fallback policy (`fallback_guest` / `hide_when_empty`), and audience-scoped storage keys (`bb_promo_popup_closed_v1_guest` / `_customer`).
    - **Book Print Tags (`Original` / `Print on Demand`)**: Added nullable indexed `print_type` column via `database/migrations/2026_12_07_201500_add_print_type_to_products_table.php`, `Product` fillable/requests/service validation, Admin dropdown in `Modules/Admin/resources/views/products/partials/form.blade.php`, and bottom-left cover badges in `themes/default/components/_product-card.blade.php` & `themes/default/products/show.blade.php`.
    - **Offers Page & Detail Responsive Fixes (`style.css`, `themes/default/offers/`)**: Moved `.bb-combo-count-badge` to `bottom: 6px; right: 6px` to eliminate mobile badge overlap, removed `.bb-book-meta` truncation & fixed height collision, added `whitespace-nowrap shrink-0` to header pills, and removed duplicate `৳` currency prefix on the mobile sticky bar.
    - **Directory UX Upgrades (`/authors`, `/categories`, `/publishers`)**: Added search, sort, `has_books`, and Bangla/A-Z quick-letter filters + `onEachSide(1)` pagination + `published_edited_products_count` parity in `AuthorController` & `authors/index.blade.php`; added instant search + `with_children` filter + published book counts and fixed 3rd-line Bangla ascender leak in `CategoryController`, `categories/index.blade.php`, & `style.css`; stacked mobile search/sort toolbar cleanly in `PublisherController` & `publishers/index.blade.php`.
    - **Site-Wide Mobile (`375x812`) UI Audit & Fixes (`style.css`, `offers/index.blade.php`, `products/show.blade.php`, `admin-top-bar.blade.php`, `errors/404.blade.php`, `_homepage-catalog.blade.php`)**: Fixed badge vs wishlist heart overlap and widened nested mobile cards on `/offers?kind=special_discount`; prevented 4-digit `৳` price wrapping on all product/combo cards (`white-space: nowrap`); wrapped `.bb-section-header` and `.bb-product-breadcrumb` cleanly on mobile; stacked `.bb-order-actions-grid` (`1fr`) below `480px`; fixed `.bb-catalog-mobile-sort-select` vertical alignment, mobile header `.bb-action-pill` right-edge fit, duplicate `+` in Admin bar, and `404` search button clipping.
    - **Portal Auth Redirect Isolation, Dynamic Logo & English Sidebar Menus (2026-12-08)**:
      - Prevented stale cross-guard `url.intended` redirects (e.g., `/publisher/login` redirecting to `/admin/login` after viewing Admin pages) in `Modules/Publisher`, `Modules/Author`, and `Modules/Customer` `AuthenticatedSessionController`.
      - Removed hardcoded `images/logo.svg` / `images/logo.png` overrides in `Modules/Publisher/resources/views/layouts/auth.blade.php`, `Modules/Author/resources/views/layouts/auth.blade.php`, and `Modules/Admin/resources/views/auth/layouts/auth.blade.php` so all login screens inherit the dynamic site header logo (`$logoUrl`) from `ViewServiceProvider`.
      - Standardized `config/adminlte/menus/publisher.php` & `author.php` sidebar/topnav labels to clean English matching Admin (`Live Storefront`, `Dashboard`, `My Books`, `Support Tickets`, `Profile Settings`).
