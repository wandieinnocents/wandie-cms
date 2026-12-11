<?php

/*
| Public and token API (/api/v1 on every site, /api/platform/v1 on the platform).
*/
return [
    // Requests per minute. Anonymous: per visitor per site. Token: per token, and
    // token_ip caps all token calls from one address (so random tokens cannot dodge limits).
    'rate_limits' => [
        'anonymous' => (int) env('API_RATE_LIMIT', 60),
        'token' => (int) env('API_TOKEN_RATE_LIMIT', 300),
        'token_ip' => (int) env('API_TOKEN_IP_RATE_LIMIT', 600),
    ],
];
