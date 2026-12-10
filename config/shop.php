<?php

/*
| Online shop settings shared by the website and the server. The website reads them
| from here (the template's data.js values are overridden), so prices and fees the
| customer sees are the ones the server charges.
*/

return [
    'currency' => 'UGX',

    // How long a quotation request stays valid, in days.
    'quote_validity_days' => (int) env('SHOP_QUOTE_VALIDITY_DAYS', 14),

    // Most of one product a single order may contain.
    'max_quantity' => 9999,
];
