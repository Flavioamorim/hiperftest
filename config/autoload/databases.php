<?php

declare(strict_types=1);

return [
    'default' => [
        'driver'    => getenv('DB_DRIVER')    ?: 'mysql',
        'host'      => getenv('DB_HOST')      ?: 'mysql',
        'database'  => getenv('DB_DATABASE')  ?: 'hyperf_db',
        'port'      => (int) (getenv('DB_PORT') ?: 3306),
        'username'  => getenv('DB_USERNAME')  ?: 'hyperf',
        'password'  => getenv('DB_PASSWORD')  ?: 'secret',
        'charset'   => getenv('DB_CHARSET')   ?: 'utf8mb4',
        'collation' => getenv('DB_COLLATION') ?: 'utf8mb4_unicode_ci',
        'prefix'    => getenv('DB_PREFIX')    ?: '',
        'pool' => [
            'min_connections' => 1,
            'max_connections' => 10,
            'connect_timeout' => 10.0,
            'wait_timeout'    => 3.0,
            'heartbeat'       => -1,
            'max_idle_time'   => (float) (getenv('DB_MAX_IDLE_TIME') ?: 60),
        ],
        'migrations' => 'migrations',
        'commands' => [
            'gen:model' => [
                'path'        => 'app/Model',
                'force_casts' => true,
                'inheritance' => 'Model',
            ],
        ],
    ],
];
