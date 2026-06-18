<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\UsersService;
use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\DeleteMapping;
use Hyperf\HttpServer\Annotation\GetMapping;
use Hyperf\HttpServer\Annotation\PostMapping;
use Hyperf\HttpServer\Annotation\PutMapping;
use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;
use Psr\Http\Message\ResponseInterface as PsrResponseInterface;

#[Controller(prefix: '/users')]
class UsersController
{
    #[Inject]
    protected UsersService $usersService;

    #[Inject]
    protected ResponseInterface $response;

    /**
     * GET /users
     * Lista todos os usuários com paginação.
     */
    #[GetMapping(path: '')]
    public function index(RequestInterface $request): PsrResponseInterface
    {
        $perPage = (int) $request->query('per_page', '15');
        $users = $this->usersService->listAll($perPage);

        return $this->response->json([
            'success' => true,
            'data'    => $users,
        ]);
    }

    /**
     * GET /users/{id}
     * Busca um usuário específico por ID.
     */
    #[GetMapping(path: '/{id:\d+}')]
    public function show(int $id): PsrResponseInterface
    {
        try {
            $user = $this->usersService->findById($id);

            return $this->response->json([
                'success' => true,
                'data'    => $user,
            ]);
        } catch (\RuntimeException $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * POST /users
     * Cria um novo usuário.
     *
     * Body JSON esperado:
     * {
     *   "name":     "João Silva",
     *   "email":    "joao@example.com",
     *   "password": "senhaSegura123",
     *   "phone":    "11999999999",   // opcional
     *   "active":   true             // opcional, padrão: true
     * }
     */
    #[PostMapping(path: '')]
    public function store(RequestInterface $request): PsrResponseInterface
    {
        $data = $request->getParsedBody();

        $validation = $this->validateCreatePayload($data);
        if ($validation !== null) {
            return $this->response->json(['success' => false, 'message' => $validation])->withStatus(422);
        }

        try {
            $user = $this->usersService->create($data);

            return $this->response->json([
                'success' => true,
                'message' => 'Usuário criado com sucesso.',
                'data'    => $user,
            ])->withStatus(201);
        } catch (\RuntimeException $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * PUT /users/{id}
     * Atualiza um usuário existente.
     *
     * Body JSON (todos os campos são opcionais no update):
     * {
     *   "name":     "João Atualizado",
     *   "email":    "novo@example.com",
     *   "password": "novaSenha123",
     *   "phone":    "11888888888",
     *   "active":   false
     * }
     */
    #[PutMapping(path: '/{id:\d+}')]
    public function update(int $id, RequestInterface $request): PsrResponseInterface
    {
        $data = $request->getParsedBody();

        if (empty($data)) {
            return $this->response->json([
                'success' => false,
                'message' => 'Nenhum dado fornecido para atualização.',
            ])->withStatus(422);
        }

        try {
            $user = $this->usersService->update($id, $data);

            return $this->response->json([
                'success' => true,
                'message' => 'Usuário atualizado com sucesso.',
                'data'    => $user,
            ]);
        } catch (\RuntimeException $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * DELETE /users/{id}
     * Remove um usuário pelo ID.
     */
    #[DeleteMapping(path: '/{id:\d+}')]
    public function destroy(int $id): PsrResponseInterface
    {
        try {
            $this->usersService->delete($id);

            return $this->response->json([
                'success' => true,
                'message' => "Usuário com ID {$id} removido com sucesso.",
            ]);
        } catch (\RuntimeException $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Validação básica do payload de criação.
     */
    private function validateCreatePayload(mixed $data): ?string
    {
        if (! is_array($data)) {
            return 'Payload inválido. Envie um JSON válido.';
        }

        if (empty($data['name'])) {
            return 'O campo "name" é obrigatório.';
        }

        if (empty($data['email'])) {
            return 'O campo "email" é obrigatório.';
        }

        if (! filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'O campo "email" deve ser um e-mail válido.';
        }

        if (empty($data['password']) || strlen($data['password']) < 6) {
            return 'O campo "password" é obrigatório e deve ter ao menos 6 caracteres.';
        }

        return null;
    }

    /**
     * Formata a resposta de erro a partir de uma RuntimeException.
     */
    private function errorResponse(\RuntimeException $e): PsrResponseInterface
    {
        $code = $e->getCode() ?: 500;
        $httpCode = in_array($code, [400, 404, 422, 500]) ? $code : 500;

        return $this->response->json([
            'success' => false,
            'message' => $e->getMessage(),
        ])->withStatus($httpCode);
    }
}
