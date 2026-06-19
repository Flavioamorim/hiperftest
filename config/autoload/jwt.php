<?php

declare(strict_types=1);

return [
    // Chave secreta para assinar o token — defina JWT_SECRET no .env
    'secret' => getenv('JWT_SECRET') ?: 'change_this_to_a_long_random_secret_key',

    // Algoritmo de assinatura
    'alg' => 'HS256',

    // Tempo de expiração em segundos (padrão: 2 horas)
    'ttl' => (int) (getenv('JWT_TTL') ?: 7200),
];
