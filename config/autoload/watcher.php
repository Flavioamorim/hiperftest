<?php

declare(strict_types=1);

use Hyperf\Watcher\Driver\ScanFileDriver;

return [
    // ScanFileDriver usa polling (verifica timestamps) — funciona no Docker/Windows
    // sem depender de inotify ou eventos do filesystem
    'driver' => ScanFileDriver::class,

    'watch' => [
        'dir'  => ['app', 'config'],
        'file' => ['.env'],
    ],

    'ext' => ['.php', '.env'],
];
