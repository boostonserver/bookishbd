Module is not only for admin. Module is for business domain.
Inside each module, you can separate Admin / Frontend / API controllers.

Best one-way path:

Modules/
├── Catalog
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── ProductController.php
│   │   │   ├── CategoryController.php
│   │   │   └── BrandController.php
│   │   ├── Frontend/
│   │   │   ├── ProductController.php
│   │   │   └── CategoryController.php
│   │   └── API/
│   │       └── ProductController.php
│   ├── Services/
│   ├── Repositories/
│   ├── Models/
│   └── routes/
│       ├── admin.php
│       ├── frontend.php
│       └── api.php

So:

Catalog module
= admin product management
+ frontend product listing/details
+ API product data

Not:

Admin module = product management
Frontend module = product listing
API module = product API

That is where confusion happens.

Use this rule:

Catalog owns products everywhere.
Cart owns cart everywhere.
Order owns orders everywhere.
Payment owns payments everywhere.

Example:

Modules/
├── Catalog
│   (Admin product CRUD + frontend product page + API product endpoint)
│
├── Cart
│   (Frontend cart page + API cart endpoint)
│
├── Order
│   (Admin order management + customer order history + API orders)
│
├── Customer
│   (Admin customer management + customer account panel)
│
├── Supplier
│   (Admin supplier management + supplier dashboard)
│
├── Delivery
│   (Admin delivery management + delivery man dashboard)

Then Admin module is only admin shell:

Admin
= dashboard layout
+ sidebar menu
+ admin profile
+ admin widgets
+ admin notifications

Frontend module is only public shell:

Frontend
= homepage
+ global search
+ theme loader
+ SEO
+ header/footer data

Auth module is only login/register/logout:

Auth
= admin login
+ customer login
+ supplier login
+ delivery login
+ password reset

Final best structure:

Modules/
├── Admin
├── Auth
├── Frontend
├── Catalog
├── Cart
├── Checkout
├── Order
├── Payment
├── Customer
├── Supplier
├── Delivery
├── Inventory
├── Shipping
├── CMS
├── Marketing
├── Notification
├── Report
└── Setting

Inside each module:

Controllers/
├── Admin/
├── Frontend/
├── Supplier/
├── Delivery/
└── API/

Only create the folders that module needs.

This is the professional approach:

Module by domain, controller by interface/user type.