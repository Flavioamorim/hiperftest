<?php

declare(strict_types=1);

namespace App\Controller;

use App\Middleware\JwtAuthMiddleware;
use App\Repository\UserRepository;
use App\Service\AuthService;
use Hyperf\Context\Context;
use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;
use Psr\Http\Message\ResponseInterface as PsrResponseInterface;

class AuthController
{
    #[Inject]
    protected AuthService $authService;

    #[Inject]
    protected UserRepository $userRepository;

    #[Inject]
    protected ResponseInterface $response;

    /**
     * POST /auth/login
     *
     * Body JSON:
     * {
     *   "email":    "joao@example.com",
     *   "password": "senha123"
     * }
     *
     * Resposta de sucesso:
     * {
     *   "success": true,
     *   "token": "eyJ...",
     *   "token_type": "Bearer",
     *   "expires_in": 7200,
     *   "user": { "id": 1, "name": "João", "email": "joao@example.com" }
     * }
     */
    public function login(RequestInterface $request): PsrResponseInterface
    {
        $data = $request->getParsedBody();

        if (empty($data['email']) || empty($data['password'])) {
            return $this->response->json([
                'success' => false,
                'message' => 'Os campos "email" e "password" são obrigatórios.',
            ])->withStatus(422);
        }

        try {
            $result = $this->authService->login($data['email'], $data['password']);

            return $this->response->json([
                'success' => true,
                ...$result,
            ]);
        } catch (\RuntimeException $e) {
            $code = in_array($e->getCode(), [401, 403]) ? $e->getCode() : 401;

            return $this->response->json([
                'success' => false,
                'message' => $e->getMessage(),
            ])->withStatus($code);
        }
    }

    /**
     * GET /auth/me
     * Rota protegida — requer header: Authorization: Bearer <token>
     *
     * Retorna os dados do usuário autenticado.
     */
    public function me(): PsrResponseInterface
    {
        // O JwtAuthMiddleware já validou o token e armazenou o payload no Context
        $payload = Context::get(JwtAuthMiddleware::AUTH_USER_KEY);

        if (! $payload) {
            return $this->response->json([
                'success' => false,
                'message' => 'Não autenticado.',
            ])->withStatus(401);
        }

        // Busca os dados atualizados do banco
        $user = $this->userRepository->findById((int) $payload->sub);

        if (! $user) {
            return $this->response->json([
                'success' => false,
                'message' => 'Usuário não encontrado.',
            ])->withStatus(404);
        }

        return $this->response->json([
            'success' => true,
            'data'    => $user,
        ]);
    }
}
