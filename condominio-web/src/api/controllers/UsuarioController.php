<?php
namespace Api\Controllers;
use Api\Services\UsuarioService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class UsuarioController
{
    private UsuarioService $service;

    public function __construct(UsuarioService $service) { $this->service = $service; }

    public function loginController(Request $request, Response $response, array $args): Response {
        $body = json_decode($request->getBody()->getContents());
        $resultado = $this->service->loginService($body);
        $resposta = ['success' => true, 'message' => 'Login realizado com sucesso', 'data' => ['usuario' => $resultado['usuario'], 'token' => $resultado['token']]];
        $response->getBody()->write(json_encode($resposta));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }
}
