<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Seed the application's default settings.
     */
    public function run(): void
    {
        $settings = [
            /*
            |--------------------------------------------------------------------------
            | General
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'site_name',
                'value' => config('app.name'),
                'type' => 'string',
                'group' => 'general',
                'properties' => [
                    'label' => 'Site Name',
                    'input' => 'text',
                    'validation' => 'required|string|max:120',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'site_tagline',
                'value' => 'Everything you need, delivered.',
                'type' => 'string',
                'group' => 'general',
                'properties' => [
                    'label' => 'Site Tagline',
                    'input' => 'text',
                    'validation' => 'nullable|string|max:180',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'site_logo',
                'value' => 'uploads/branding/logo.png',
                'type' => 'image',
                'group' => 'general',
                'properties' => [
                    'label' => 'Site Logo',
                    'input' => 'file',
                    'accept' => 'image/png,image/jpeg,image/webp,image/svg+xml',
                    'max_size' => 2048,
                ],
                'is_public' => true,
            ],
            [
                'key' => 'favicon',
                'value' => 'uploads/branding/favicon.ico',
                'type' => 'image',
                'group' => 'general',
                'properties' => [
                    'label' => 'Favicon',
                    'input' => 'file',
                    'accept' => 'image/x-icon,image/png,image/svg+xml',
                    'max_size' => 512,
                ],
                'is_public' => true,
            ],
            [
                'key' => 'timezone',
                'value' => 'Asia/Dhaka',
                'type' => 'string',
                'group' => 'general',
                'properties' => [
                    'label' => 'Timezone',
                    'input' => 'select',
                    'validation' => 'required|timezone',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'default_locale',
                'value' => 'en',
                'type' => 'string',
                'group' => 'general',
                'properties' => [
                    'label' => 'Default Language',
                    'input' => 'select',
                    'options' => [
                        'en' => 'English',
                        'bn' => 'Bangla',
                    ],
                ],
                'is_public' => true,
            ],
            [
                'key' => 'date_format',
                'value' => 'd M Y',
                'type' => 'string',
                'group' => 'general',
                'properties' => [
                    'label' => 'Date Format',
                    'input' => 'select',
                    'options' => [
                        'd M Y' => '16 Jul 2026',
                        'd/m/Y' => '16/07/2026',
                        'Y-m-d' => '2026-07-16',
                    ],
                ],
                'is_public' => true,
            ],
            [
                'key' => 'time_format',
                'value' => 'h:i A',
                'type' => 'string',
                'group' => 'general',
                'properties' => [
                    'label' => 'Time Format',
                    'input' => 'select',
                    'options' => [
                        'h:i A' => '12-hour',
                        'H:i' => '24-hour',
                    ],
                ],
                'is_public' => true,
            ],

            /*
            |--------------------------------------------------------------------------
            | Ecommerce
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'currency',
                'value' => 'BDT',
                'type' => 'string',
                'group' => 'ecommerce',
                'properties' => [
                    'label' => 'Currency',
                    'input' => 'select',
                    'options' => [
                        'BDT' => 'Bangladeshi Taka',
                        'USD' => 'US Dollar',
                        'EUR' => 'Euro',
                        'GBP' => 'British Pound',
                    ],
                ],
                'is_public' => true,
            ],
            [
                'key' => 'currency_symbol',
                'value' => '৳',
                'type' => 'string',
                'group' => 'ecommerce',
                'properties' => [
                    'label' => 'Currency Symbol',
                    'input' => 'text',
                    'validation' => 'required|string|max:10',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'currency_position',
                'value' => 'left',
                'type' => 'string',
                'group' => 'ecommerce',
                'properties' => [
                    'label' => 'Currency Position',
                    'input' => 'select',
                    'options' => [
                        'left' => 'Before amount',
                        'right' => 'After amount',
                    ],
                ],
                'is_public' => true,
            ],
            [
                'key' => 'price_decimal_places',
                'value' => '2',
                'type' => 'integer',
                'group' => 'ecommerce',
                'properties' => [
                    'label' => 'Price Decimal Places',
                    'input' => 'number',
                    'min' => 0,
                    'max' => 4,
                ],
                'is_public' => true,
            ],
            [
                'key' => 'minimum_order_amount',
                'value' => '0',
                'type' => 'float',
                'group' => 'ecommerce',
                'properties' => [
                    'label' => 'Minimum Order Amount',
                    'input' => 'number',
                    'min' => 0,
                    'step' => 0.01,
                ],
                'is_public' => true,
            ],
            [
                'key' => 'order_prefix',
                'value' => 'ORD-',
                'type' => 'string',
                'group' => 'ecommerce',
                'properties' => [
                    'label' => 'Order Number Prefix',
                    'input' => 'text',
                    'validation' => 'nullable|string|max:20',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'invoice_prefix',
                'value' => 'INV-',
                'type' => 'string',
                'group' => 'ecommerce',
                'properties' => [
                    'label' => 'Invoice Number Prefix',
                    'input' => 'text',
                    'validation' => 'nullable|string|max:20',
                ],
                'is_public' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | Checkout
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'guest_checkout_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'checkout',
                'properties' => [
                    'label' => 'Allow Guest Checkout',
                    'input' => 'switch',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'terms_acceptance_required',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'checkout',
                'properties' => [
                    'label' => 'Require Terms Acceptance',
                    'input' => 'switch',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'cart_expiration_days',
                'value' => '30',
                'type' => 'integer',
                'group' => 'checkout',
                'properties' => [
                    'label' => 'Cart Expiration',
                    'input' => 'number',
                    'suffix' => 'days',
                    'min' => 1,
                    'max' => 365,
                ],
                'is_public' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | Inventory
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'inventory_tracking_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'inventory',
                'properties' => [
                    'label' => 'Track Inventory',
                    'input' => 'switch',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'allow_backorders',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'inventory',
                'properties' => [
                    'label' => 'Allow Backorders',
                    'input' => 'switch',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'low_stock_threshold',
                'value' => '5',
                'type' => 'integer',
                'group' => 'inventory',
                'properties' => [
                    'label' => 'Low Stock Threshold',
                    'input' => 'number',
                    'min' => 0,
                ],
                'is_public' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | Shipping
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'free_shipping_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'shipping',
                'properties' => [
                    'label' => 'Enable Free Shipping',
                    'input' => 'switch',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'free_shipping_minimum',
                'value' => '1000',
                'type' => 'float',
                'group' => 'shipping',
                'properties' => [
                    'label' => 'Free Shipping Minimum',
                    'input' => 'number',
                    'min' => 0,
                    'step' => 0.01,
                ],
                'is_public' => true,
            ],

            /*
            |--------------------------------------------------------------------------
            | Tax
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'tax_enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'tax',
                'properties' => [
                    'label' => 'Enable Tax',
                    'input' => 'switch',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'prices_include_tax',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'tax',
                'properties' => [
                    'label' => 'Prices Include Tax',
                    'input' => 'switch',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'default_tax_rate',
                'value' => '0',
                'type' => 'float',
                'group' => 'tax',
                'properties' => [
                    'label' => 'Default Tax Rate',
                    'input' => 'number',
                    'suffix' => '%',
                    'min' => 0,
                    'max' => 100,
                    'step' => 0.01,
                ],
                'is_public' => true,
            ],

            /*
            |--------------------------------------------------------------------------
            | Contact
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'support_email',
                'value' => 'support@example.com',
                'type' => 'string',
                'group' => 'contact',
                'properties' => [
                    'label' => 'Support Email',
                    'input' => 'email',
                    'validation' => 'required|email|max:255',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'support_phone',
                'value' => '+880 1700-000000',
                'type' => 'string',
                'group' => 'contact',
                'properties' => [
                    'label' => 'Support Phone',
                    'input' => 'tel',
                    'validation' => 'nullable|string|max:30',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'business_address',
                'value' => 'Dhaka, Bangladesh',
                'type' => 'text',
                'group' => 'contact',
                'properties' => [
                    'label' => 'Business Address',
                    'input' => 'textarea',
                    'validation' => 'nullable|string|max:500',
                ],
                'is_public' => true,
            ],

            /*
            |--------------------------------------------------------------------------
            | Notifications
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'order_confirmation_email_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'notification',
                'properties' => [
                    'label' => 'Order Confirmation Email',
                    'input' => 'switch',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'low_stock_notification_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'notification',
                'properties' => [
                    'label' => 'Low Stock Notification',
                    'input' => 'switch',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'admin_notification_email',
                'value' => 'admin@example.com',
                'type' => 'string',
                'group' => 'notification',
                'properties' => [
                    'label' => 'Admin Notification Email',
                    'input' => 'email',
                    'validation' => 'required|email|max:255',
                ],
                'is_public' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | Email & SMTP Configuration
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'mail_mailer',
                'value' => 'smtp',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'Mail Driver',
                    'input' => 'select',
                    'options' => [
                        'smtp' => 'SMTP (Gmail / Webmail / Brevo / Sendgrid)',
                        'log' => 'Log (Local debugging file)',
                        'sendmail' => 'Sendmail (Server default)',
                    ],
                    'description' => 'Select SMTP to deliver real emails to customer inboxes.',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_host',
                'value' => 'smtp.gmail.com',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'SMTP Host',
                    'input' => 'text',
                    'placeholder' => 'e.g. smtp.gmail.com or mail.granthobazar.com',
                    'description' => 'For Gmail use smtp.gmail.com. For cPanel Webmail use your server hostname.',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_port',
                'value' => '587',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'SMTP Port',
                    'input' => 'text',
                    'placeholder' => '587 or 465',
                    'description' => 'Typically 587 (for TLS) or 465 (for SSL).',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_username',
                'value' => '',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'SMTP Username / Email',
                    'input' => 'text',
                    'placeholder' => 'your-email@gmail.com',
                    'description' => 'Your full Gmail address or domain email account.',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_password',
                'value' => '',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'SMTP Password / App Password',
                    'input' => 'password',
                    'placeholder' => 'Enter SMTP or Google App Password',
                    'description' => 'For Gmail, use a 16-character Google App Password (not your normal password).',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_encryption',
                'value' => 'tls',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'Encryption Type',
                    'input' => 'select',
                    'options' => [
                        'tls' => 'TLS (Recommended for Port 587)',
                        'ssl' => 'SSL (Port 465)',
                        'null' => 'None (Insecure)',
                    ],
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_from_address',
                'value' => 'support@granthobazar.com',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'Sender Email Address (From)',
                    'input' => 'email',
                    'placeholder' => 'support@granthobazar.com',
                    'description' => 'The sender address that recipients see in their inbox.',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_from_name',
                'value' => 'Granthobazar',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'Sender Name (From Name)',
                    'input' => 'text',
                    'placeholder' => 'Granthobazar',
                    'description' => 'The friendly name that appears on outgoing emails.',
                ],
                'is_public' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | SEO
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'default_meta_title',
                'value' => 'My Ecommerce',
                'type' => 'string',
                'group' => 'seo',
                'properties' => [
                    'label' => 'Default Meta Title',
                    'input' => 'text',
                    'validation' => 'nullable|string|max:60',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'default_meta_description',
                'value' => 'Shop quality products online with secure payment and reliable delivery.',
                'type' => 'text',
                'group' => 'seo',
                'properties' => [
                    'label' => 'Default Meta Description',
                    'input' => 'textarea',
                    'validation' => 'nullable|string|max:160',
                ],
                'is_public' => true,
            ],

            /*
            |--------------------------------------------------------------------------
            | System
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'maintenance_mode',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'system',
                'properties' => [
                    'label' => 'Maintenance Mode',
                    'input' => 'switch',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'maintenance_notice',
                'value' => 'We are currently updating our store. Please check back shortly.',
                'type' => 'text',
                'group' => 'system',
                'properties' => [
                    'label' => 'Maintenance Notice',
                    'input' => 'textarea',
                    'validation' => 'nullable|string|max:1000',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'announcement_enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'system',
                'properties' => [
                    'label' => 'Enable Announcement',
                    'input' => 'switch',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'announcement_text',
                'value' => 'Free delivery is available on qualifying orders.',
                'type' => 'text',
                'group' => 'system',
                'properties' => [
                    'label' => 'Announcement Text',
                    'input' => 'textarea',
                    'validation' => 'nullable|string|max:500',
                ],
                'is_public' => true,
            ],

            /*
            |--------------------------------------------------------------------------
            | Announcement Bar
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'announcement_bar_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'announcement',
                'properties' => [
                    'label' => 'Enable Announcement Bar',
                    'input' => 'switch',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'announcement_left_text',
                'value' => '🎉 গ্রন্থবাজার প্রিমিয়াম শপ',
                'type' => 'string',
                'group' => 'announcement',
                'properties' => [
                    'label' => 'Left Text',
                    'input' => 'text',
                    'validation' => 'required|string|max:255',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'announcement_center_text',
                'value' => '🚚 ৫০০০ টাকার অর্ডারে ফ্রি হোম ডেলিভারি!',
                'type' => 'string',
                'group' => 'announcement',
                'properties' => [
                    'label' => 'Center Text',
                    'input' => 'text',
                    'validation' => 'nullable|string|max:255',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'announcement_right_text',
                'value' => 'হটলাইন: +880 1700-000000',
                'type' => 'string',
                'group' => 'announcement',
                'properties' => [
                    'label' => 'Right Text',
                    'input' => 'text',
                    'validation' => 'required|string|max:255',
                ],
                'is_public' => true,
            ],
            /*
            |--------------------------------------------------------------------------
            | Pre-Order
            |--------------------------------------------------------------------------
            */
            [
                'key' => 'preorder_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'preorder',
                'properties' => [
                    'label' => 'Enable Pre-Order System',
                    'input' => 'switch',
                    'validation' => 'required|boolean',
                    'description' => 'Globally allow products with active pre-order configurations to accept reservations.',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'preorder_default_customer_limit',
                'value' => '5',
                'type' => 'integer',
                'group' => 'preorder',
                'properties' => [
                    'label' => 'Default Customer Purchase Limit',
                    'input' => 'number',
                    'validation' => 'nullable|integer|min:0|max:100',
                    'description' => 'Used when a product does not define its own customer limit. 0 means no additional default limit.',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'preorder_default_advance_fixed',
                'value' => '0.00',
                'type' => 'decimal',
                'group' => 'preorder',
                'properties' => [
                    'label' => 'Default Fixed Advance',
                    'input' => 'number',
                    'validation' => 'nullable|numeric|min:0|max:99999999.99',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'preorder_default_advance_percentage',
                'value' => '20',
                'type' => 'decimal',
                'group' => 'preorder',
                'properties' => [
                    'label' => 'Default Advance Percentage',
                    'input' => 'number',
                    'validation' => 'nullable|numeric|min:0|max:100',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'preorder_default_delivery_charge',
                'value' => '0.00',
                'type' => 'decimal',
                'group' => 'preorder',
                'properties' => [
                    'label' => 'Default Required Pre-Order Delivery Charge',
                    'input' => 'number',
                    'validation' => 'nullable|numeric|min:0|max:99999999.99',
                    'description' => 'Charged once per pre-order line when no product-specific delivery charge is configured.',
                ],
                'is_public' => false,
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Upload Settings
        |--------------------------------------------------------------------------
        */
        $this->upload($settings);
    }

    private function upload(array $settings): void
    {
        $now = now();

        foreach ($settings as $setting) {
            $attributes = [
                'key' => $setting['key'],
                'group' => $setting['group'],
            ];

            $values = [
                'value' => $setting['value'],
                'type' => $setting['type'],
                'properties' => isset($setting['properties'])
                    ? json_encode(
                        $setting['properties'],
                        JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
                    )
                    : null,
                'is_public' => $setting['is_public'] ?? false,
                'updated_at' => $now,
            ];

            $query = DB::table('settings')->where($attributes);

            if ($query->exists()) {
                $query->update($values);
            } else {
                DB::table('settings')->insert([
                    ...$attributes,
                    ...$values,
                    'created_at' => $now,
                ]);
            }
        }
    }
}
