<?php

return [
    'name' => 'Customer',

    /* Password broker configured in config/auth.php for customer accounts. */
    'password_broker' => env('CUSTOMER_PASSWORD_BROKER', 'customers'),
];
