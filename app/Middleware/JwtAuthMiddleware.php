<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Service\AuthService;
use Hyperf\Context\Context;
use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpMessage\Stream\SwooleStream;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class JwtAuthMiddleware implements MiddlewareInterface
{
    /**
     * Chave usada para armazenar o payload do usuário no Context da requisição.
     * Outros controllers/services podem recuperá-lo com:
     *   Context::get(JwtAuthMiddleware::AUTH_USER_KEY)
     */
    public const AUTH_USER_KEY = 'auth.user';

    #[Inject]
    protected AuthService $authService;

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $authHeader = $request->getHeaderLine('Authorization');

        try {
            // Extrai e valida o token
            $token   = $this->authService->extractTokenFromHeader($authHeader);
            $payload = $this->authService->decodeToken($token);

            // Armazena o payload no Context para uso nos controllers
            Context::set(self::AUTH_USER_KEY, $payload);

            // Adiciona o userId como atributo da request para conveniência
            $request = $request->withAttribute('auth_user_id', $payload->sub)
                                ->withAttribute('auth_payload', $payload);

            Context::set(ServerRequestInterface::class, $request);

        } catch (\RuntimeException $e) {
            return $this->unauthorizedResponse($e->getMessage());
        }

        return $handler->handle($request);
    }

    /**
     * Retorna resposta 401 formatada em JSON.
     */
    private function unauthorizedResponse(string $message): ResponseInterface
    {
        $body = json_encode([
            'success' => false,
            'message' => $message,
        ], JSON_UNESCAPED_UNICODE);

        return \Hyperf\Context\ApplicationContext::getContainer()
            ->get(\Hyperf\HttpServer\Contract\ResponseInterface::class)
            ->withStatus(401)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(new SwooleStream($body));
    }
}
