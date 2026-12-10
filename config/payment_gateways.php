<?php

/*
| Online payment service providers, by slug. Each slug matches a Payment Method
| (Administration > Payment Methods). Credentials are entered in
| General Settings > Payment Service Providers. To add a provider, write a class
| implementing App\Services\Payments\Contracts\PaymentGateway and list it here.
*/

return [
    'pesapal' => App\Services\Payments\Gateways\PesapalGateway::class,
];
