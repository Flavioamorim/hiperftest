<?php

declare(strict_types=1);

use App\Controller\UsersController;
use Hyperf\HttpServer\Router\Router;

/**
 * Rotas de Usuários - CRUD completo
 * Base URL: http://localhost:9501/users
 */
Router::addGroup('/users', function () {
    // GET /users         - Listar todos os usuários
    Router::get('', [UsersController::class, 'index']);

    // POST /users        - Criar novo usuário
    Router::post('', [UsersController::class, 'store']);

    // GET /users/{id}    - Buscar usuário por ID
    Router::get('/{id:\d+}', [UsersController::class, 'show']);

    // PUT /users/{id}    - Atualizar usuário por ID
    Router::put('/{id:\d+}', [UsersController::class, 'update']);

    // DELETE /users/{id} - Deletar usuário por ID
    Router::delete('/{id:\d+}', [UsersController::class, 'destroy']);
});

// Rota de health check
Router::get('/', function () {
    return [
        'status' => 'ok',
        'app' => 'HyperF Users API',
        'version' => '1.0.0',
    ];
});
