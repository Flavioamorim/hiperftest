<?php

declare(strict_types=1);

use Hyperf\Contract\StdoutLoggerInterface;
use Psr\Log\LogLevel;

/**
 * Este arquivo é carregado MUITO cedo pelo ScanConfig (antes do autoloader
 * registrar os helpers do HyperF), por isso usamos getenv() nativo do PHP
 * em vez de env().
 */
return [
    'app_name'       => getenv('APP_NAME')  ?: 'HyperF-Users',
    'app_env'        => getenv('APP_ENV')   ?: 'dev',
    'scan_cacheable' => filter_var(getenv('SCAN_CACHEABLE') ?: 'false', FILTER_VALIDATE_BOOLEAN),

    StdoutLoggerInterface::class => [
        'log_level' => [
            LogLevel::ALERT,
            LogLevel::CRITICAL,
            LogLevel::DEBUG,
            LogLevel::EMERGENCY,
            LogLevel::ERROR,
            LogLevel::INFO,
            LogLevel::NOTICE,
            LogLevel::WARNING,
        ],
    ],
];
