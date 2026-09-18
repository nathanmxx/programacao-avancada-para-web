<?php
namespace Api\Controllers;
use Api\Services\ApartamentoService;
use Api\Http\ErrorResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ApartamentoController
{
    private ApartamentoService $service;

    public function __construct(ApartamentoService $service) { $this->service = $service; }

    public function createController(Request $request, Response $response, array $args): Response {
        $body = json_decode($request->getBody()->getContents());
        $obj = $this->service->createService($body);
        $resposta = ['success' => true, 'message' => 'Cadastro realizado com sucesso', 'data' => ['apartamentos' => [$obj]]];
        $response->getBody()->write(json_encode($resposta));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
    }

    public function findAllController(Request $request, Response $response, array $args): Response {
        $lista = $this->service->findAllService();
        $resposta = ['success' => true, 'message' => 'Busca realizada com sucesso', 'data' => ['apartamentos' => $lista]];
        $response->getBody()->write(json_encode($resposta));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }

    public function findByIdController(Request $request, Response $response, array $args): Response {
        $id = (int) $args['idApartamento'];
        $obj = $this->service->findByIdService($id);
        $resposta = ['success' => true, 'message' => 'Executado com sucesso', 'data' => ['apartamentos' => $obj]];
        $response->getBody()->write(json_encode($resposta));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }

    public function updateController(Request $request, Response $response, array $args): Response {
        $id = (int) $args['idApartamento'];
        $body = json_decode($request->getBody()->getContents());
        $this->service->updateService($id, $body);
        $resposta = ['success' => true, 'message' => 'Atualizado com sucesso'];
        $response->getBody()->write(json_encode($resposta));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }

    public function deleteController(Request $request, Response $response, array $args): Response {
        $id = (int) $args['idApartamento'];
        $this->service->deleteService($id);
        $resposta = ['success' => true, 'message' => 'Excluído com sucesso'];
        $response->getBody()->write(json_encode($resposta));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }

    public function countController(Request $request, Response $response, array $args): Response {
        $total = $this->service->countService();
        $resposta = ['success' => true, 'message' => 'Executado com sucesso', 'data' => ['count' => $total]];
        $response->getBody()->write(json_encode($resposta));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }
}
