<?php

return [
    'groups' => [
        'application' => 'Application',
        'logging' => 'Logging',
        'database' => 'Database',
        'drivers' => 'Drivers & Session',
        'redis' => 'Redis & Memcached',
        'mail' => 'Mail',
        'aws' => 'AWS',
        'pusher' => 'Pusher & Vite',
        'custom' => 'Custom',
    ],

    'keys' => [
        'APP_NAME' => ['group' => 'application', 'label' => 'Application name', 'is_sensitive' => false],
        'APP_ENV' => ['group' => 'application', 'label' => 'Environment', 'is_sensitive' => false],
        'APP_DEBUG' => ['group' => 'application', 'label' => 'Debug mode', 'is_sensitive' => false],
        'APP_URL' => ['group' => 'application', 'label' => 'Application URL', 'is_sensitive' => false],
        'DEBUGBAR_ENABLED' => ['group' => 'application', 'label' => 'Debug bar enabled', 'is_sensitive' => false],

        'LOG_CHANNEL' => ['group' => 'logging', 'label' => 'Log channel', 'is_sensitive' => false],
        'LOG_DEPRECATIONS_CHANNEL' => ['group' => 'logging', 'label' => 'Deprecations channel', 'is_sensitive' => false],
        'LOG_LEVEL' => ['group' => 'logging', 'label' => 'Log level', 'is_sensitive' => false],

        'DB_CONNECTION' => ['group' => 'database', 'label' => 'Database connection', 'is_sensitive' => false],
        'DB_HOST' => ['group' => 'database', 'label' => 'Database host', 'is_sensitive' => false],
        'DB_PORT' => ['group' => 'database', 'label' => 'Database port', 'is_sensitive' => false],
        'DB_DATABASE' => ['group' => 'database', 'label' => 'Database name', 'is_sensitive' => false],
        'DB_USERNAME' => ['group' => 'database', 'label' => 'Database username', 'is_sensitive' => false],
        'DB_PASSWORD' => ['group' => 'database', 'label' => 'Database password', 'is_sensitive' => true],

        'BROADCAST_DRIVER' => ['group' => 'drivers', 'label' => 'Broadcast driver', 'is_sensitive' => false],
        'CACHE_DRIVER' => ['group' => 'drivers', 'label' => 'Cache driver', 'is_sensitive' => false],
        'FILESYSTEM_DISK' => ['group' => 'drivers', 'label' => 'Filesystem disk', 'is_sensitive' => false],
        'QUEUE_CONNECTION' => ['group' => 'drivers', 'label' => 'Queue connection', 'is_sensitive' => false],
        'SESSION_DRIVER' => ['group' => 'drivers', 'label' => 'Session driver', 'is_sensitive' => false],
        'SESSION_LIFETIME' => ['group' => 'drivers', 'label' => 'Session lifetime (minutes)', 'is_sensitive' => false],

        'MEMCACHED_HOST' => ['group' => 'redis', 'label' => 'Memcached host', 'is_sensitive' => false],
        'REDIS_HOST' => ['group' => 'redis', 'label' => 'Redis host', 'is_sensitive' => false],
        'REDIS_PASSWORD' => ['group' => 'redis', 'label' => 'Redis password', 'is_sensitive' => true],
        'REDIS_PORT' => ['group' => 'redis', 'label' => 'Redis port', 'is_sensitive' => false],

        'MAIL_MAILER' => ['group' => 'mail', 'label' => 'Mail driver', 'is_sensitive' => false],
        'MAIL_HOST' => ['group' => 'mail', 'label' => 'Mail host', 'is_sensitive' => false],
        'MAIL_PORT' => ['group' => 'mail', 'label' => 'Mail port', 'is_sensitive' => false],
        'MAIL_USERNAME' => ['group' => 'mail', 'label' => 'Mail username', 'is_sensitive' => false],
        'MAIL_PASSWORD' => ['group' => 'mail', 'label' => 'Mail password', 'is_sensitive' => true],
        'MAIL_ENCRYPTION' => ['group' => 'mail', 'label' => 'Mail encryption', 'is_sensitive' => false],
        'MAIL_FROM_ADDRESS' => ['group' => 'mail', 'label' => 'From address', 'is_sensitive' => false],
        'MAIL_FROM_NAME' => ['group' => 'mail', 'label' => 'From name', 'is_sensitive' => false],

        'AWS_ACCESS_KEY_ID' => ['group' => 'aws', 'label' => 'AWS access key ID', 'is_sensitive' => true],
        'AWS_SECRET_ACCESS_KEY' => ['group' => 'aws', 'label' => 'AWS secret access key', 'is_sensitive' => true],
        'AWS_DEFAULT_REGION' => ['group' => 'aws', 'label' => 'AWS default region', 'is_sensitive' => false],
        'AWS_BUCKET' => ['group' => 'aws', 'label' => 'AWS bucket', 'is_sensitive' => false],
        'AWS_USE_PATH_STYLE_ENDPOINT' => ['group' => 'aws', 'label' => 'AWS path style endpoint', 'is_sensitive' => false],

        'PUSHER_APP_ID' => ['group' => 'pusher', 'label' => 'Pusher app ID', 'is_sensitive' => false],
        'PUSHER_APP_KEY' => ['group' => 'pusher', 'label' => 'Pusher app key', 'is_sensitive' => false],
        'PUSHER_APP_SECRET' => ['group' => 'pusher', 'label' => 'Pusher app secret', 'is_sensitive' => true],
        'PUSHER_HOST' => ['group' => 'pusher', 'label' => 'Pusher host', 'is_sensitive' => false],
        'PUSHER_PORT' => ['group' => 'pusher', 'label' => 'Pusher port', 'is_sensitive' => false],
        'PUSHER_SCHEME' => ['group' => 'pusher', 'label' => 'Pusher scheme', 'is_sensitive' => false],
        'PUSHER_APP_CLUSTER' => ['group' => 'pusher', 'label' => 'Pusher cluster', 'is_sensitive' => false],
        'VITE_PUSHER_APP_KEY' => ['group' => 'pusher', 'label' => 'Vite Pusher app key', 'is_sensitive' => false],
        'VITE_PUSHER_HOST' => ['group' => 'pusher', 'label' => 'Vite Pusher host', 'is_sensitive' => false],
        'VITE_PUSHER_PORT' => ['group' => 'pusher', 'label' => 'Vite Pusher port', 'is_sensitive' => false],
        'VITE_PUSHER_SCHEME' => ['group' => 'pusher', 'label' => 'Vite Pusher scheme', 'is_sensitive' => false],
        'VITE_PUSHER_APP_CLUSTER' => ['group' => 'pusher', 'label' => 'Vite Pusher cluster', 'is_sensitive' => false],
    ],

    'blocked_keys' => [
        'APP_KEY',
    ],
];
