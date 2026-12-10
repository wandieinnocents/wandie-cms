<?php

/*
| Platform (central console) settings. See documentation/WANDIE_CMS_TENANCY_GUIDE.md.
*/

return [
    // Self-service sign-up at /signup on the central domain. Off unless switched on.
    'signup' => [
        'enabled' => (bool) env('SIGNUP_ENABLED', false),
    ],

    // Custom domains: a client proves ownership with a DNS TXT record before the
    // domain is attached. Record name: <prefix>.<domain>, value: wandie-verify=<token>.
    'domain_verification' => [
        'record_prefix' => '_wandie-verify',
        // Server IP or hostname clients point their domain at (shown in the console).
        'target' => env('PLATFORM_DNS_TARGET'),
    ],

    // Content-changed webhooks sent to each tenant's front-end.
    'webhooks' => [
        'timeout' => 10,
        'tries' => 3,
    ],

    // Tenant backups (database dump + uploaded files), kept on the local disk.
    'backups' => [
        'path' => storage_path('app/backups'),
        'keep' => (int) env('TENANT_BACKUPS_KEEP', 7),
    ],
];
