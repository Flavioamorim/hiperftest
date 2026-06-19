<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\UserRepository;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Hyperf\Config\Annotation\Value;
use Hyperf\Di\Annotation\Inject;

class AuthService
{
    #[Inject]
    protected UserRepository $userRepository;

    #[Value('jwt.secret')]
    protected string $secret;

    #[Value('jwt.alg')]
    protected string $alg;

    #[Value('jwt.ttl')]
    protected int $ttl;

    /**
     * Autentica o usuário e retorna o token JWT.
     *
     * @throws \RuntimeException
     */
    public function login(string $email, string $password): array
    {
        $user = $this->userRepository->findByEmail($email);

        if (! $user) {
            throw new \RuntimeException('Credenciais inválidas.', 401);
        }

        if (! $user->active) {
            throw new \RuntimeException('Usuário inativo.', 403);
        }

        if (! password_verify($password, $user->password)) {
            throw new \RuntimeException('Credenciais inválidas.', 401);
        }

        $now     = time();
        $payload = [
            'iss' => 'hyperf-users-api',   // issuer
            'iat' => $now,                  // issued at
            'exp' => $now + $this->ttl,     // expiration
            'sub' => $user->id,             // subject (user id)
            'email' => $user->email,
            'name'  => $user->name,
        ];

        $token = JWT::encode($payload, $this->secret, $this->alg);

        return [
            'token'      => $token,
            'token_type' => 'Bearer',
            'expires_in' => $this->ttl,
            'user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ];
    }

    /**
     * Decodifica e valida um token JWT.
     * Retorna o payload decodificado.
     *
     * @throws \RuntimeException se o token for inválido ou expirado
     */
    public function decodeToken(string $token): object
    {
        try {
            return JWT::decode($token, new Key($this->secret, $this->alg));
        } catch (\Firebase\JWT\ExpiredException $e) {
            throw new \RuntimeException('Token expirado.', 401);
        } catch (\Throwable $e) {
            throw new \RuntimeException('Token inválido.', 401);
        }
    }

    /**
     * Extrai o token Bearer do header Authorization.
     *
     * @throws \RuntimeException se o header estiver ausente ou malformado
     */
    public function extractTokenFromHeader(string $authHeader): string
    {
        if (! str_starts_with($authHeader, 'Bearer ')) {
            throw new \RuntimeException('Token não fornecido ou formato inválido. Use: Bearer <token>', 401);
        }

        $token = trim(substr($authHeader, 7));

        if (empty($token)) {
            throw new \RuntimeException('Token vazio.', 401);
        }

        return $token;
    }
}
