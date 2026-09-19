<?php
namespace Api\Middlewares\Usuario;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Server\MiddlewareInterface;
use Api\Http\ErrorResponse;
use Api\Http\MeuTokenJWT;

class ValidateToken implements MiddlewareInterface
{
    public function process(Request $request, RequestHandler $handler): Response
    {
        $authorization = $request->getHeaderLine('Authorization');

        if (empty($authorization)) {
            throw new ErrorResponse(401, "Acesso não autorizado", ["message" => "Token de autenticação não informado"]);
        }

        if (!str_starts_with($authorization, 'Bearer ')) {
            throw new ErrorResponse(401, "Acesso não autorizado", ["message" => "Formato do token inválido"]);
        }

        $jwt = new MeuTokenJWT();
        if (!$jwt->validateToken($authorization)) {
            throw new ErrorResponse(401, "Acesso não autorizado", ["message" => "Token inválido ou expirado"]);
        }

        $request = $request->withAttribute('jwtPayload', $jwt->getPayload());
        return $handler->handle($request);
    }
}
