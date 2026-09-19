<?php
namespace Api\Middlewares\Usuario;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Server\MiddlewareInterface;
use Api\Http\ErrorResponse;

class ValidateUsuarioLoginBody implements MiddlewareInterface
{
    public function process(Request $request, RequestHandler $handler): Response
    {
        $objPHP = json_decode($request->getBody()->getContents());

        if (!isset($objPHP->usuario)) {
            throw new ErrorResponse(400, "Erro na validação de dados", ["message" => "O campo 'usuario' é obrigatório!"]);
        }
        $usuario = $objPHP->usuario;

        if (!isset($usuario->email) || empty(trim($usuario->email))) {
            throw new ErrorResponse(400, "Erro na validação de dados", ["message" => "O campo 'email' é obrigatório!"]);
        }
        if (!filter_var($usuario->email, FILTER_VALIDATE_EMAIL)) {
            throw new ErrorResponse(400, "Erro na validação de dados", ["message" => "Email inválido!"]);
        }
        if (!isset($usuario->senha) || empty(trim($usuario->senha))) {
            throw new ErrorResponse(400, "Erro na validação de dados", ["message" => "O campo 'senha' é obrigatório!"]);
        }

        return $handler->handle($request);
    }
}
