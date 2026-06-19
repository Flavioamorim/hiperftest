<?php

declare(strict_types=1);

use App\Controller\AuthController;
use App\Controller\UsersController;
use App\Middleware\JwtAuthMiddleware;
use Hyperf\HttpServer\Router\Router;

// ---------------------------------------------------------------
// Rotas públicas (sem autenticação)
// ---------------------------------------------------------------

// Health check
Router::get('/', function () {
    return [
        'status'  => 'ok',
        'app'     => 'HyperF Users API',
        'version' => '1.0.0',
    ];
});

// Login — gera o token JWT
Router::post('/auth/login', [AuthController::class, 'login']);

// ---------------------------------------------------------------
// Rotas protegidas (exigem: Authorization: Bearer <token>)
// ---------------------------------------------------------------

$authMiddleware = ['middleware' => [JwtAuthMiddleware::class]];

// Dados do usuário autenticado
Router::get('/auth/me', [AuthController::class, 'me'], $authMiddleware);

// CRUD de usuários
Router::addGroup('/users', function () {
    // GET  /users         - Listar todos os usuários
    Router::get('', [UsersController::class, 'index']);

    // POST /users         - Criar novo usuário
    Router::post('', [UsersController::class, 'store']);

    // GET  /users/{id}    - Buscar usuário por ID
    Router::get('/{id:\d+}', [UsersController::class, 'show']);

    // PUT  /users/{id}    - Atualizar usuário
    Router::put('/{id:\d+}', [UsersController::class, 'update']);

    // DELETE /users/{id}  - Deletar usuário
    Router::delete('/{id:\d+}', [UsersController::class, 'destroy']);
}, $authMiddleware);
