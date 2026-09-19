<?php
namespace Api\Server;

use Slim\App;
use Psr\Http\Message\ServerRequestInterface;
use Api\Http\ErrorResponse;
use Api\Routes\ApartamentoRouter;
use Api\Routes\MoradorRouter;
use Api\Routes\VeiculoRouter;
use Api\Routes\AreaComumRouter;
use Api\Routes\ReservaRouter;
use Api\Routes\OcorrenciaRouter;
use Api\Routes\UsuarioRouter;

class Server
{
    private App $app;
    private ApartamentoRouter $apartamentoRouter;
    private MoradorRouter $moradorRouter;
    private VeiculoRouter $veiculoRouter;
    private AreaComumRouter $areaComumRouter;
    private ReservaRouter $reservaRouter;
    private OcorrenciaRouter $ocorrenciaRouter;
    private UsuarioRouter $usuarioRouter;

    public function __construct(
        App $app,
        ApartamentoRouter $apartamentoRouter,
        MoradorRouter $moradorRouter,
        VeiculoRouter $veiculoRouter,
        AreaComumRouter $areaComumRouter,
        ReservaRouter $reservaRouter,
        OcorrenciaRouter $ocorrenciaRouter,
        UsuarioRouter $usuarioRouter
    ) {
        $this->app = $app;
        $this->apartamentoRouter = $apartamentoRouter;
        $this->moradorRouter = $moradorRouter;
        $this->veiculoRouter = $veiculoRouter;
        $this->areaComumRouter = $areaComumRouter;
        $this->reservaRouter = $reservaRouter;
        $this->ocorrenciaRouter = $ocorrenciaRouter;
        $this->usuarioRouter = $usuarioRouter;

        $this->setupMiddlewares();
        $this->setupRoutes();
        $this->setupErrorHandling();
    }

    private function setupMiddlewares(): void
    {
        $this->app->addBodyParsingMiddleware();
        $this->app->add(function ($request, $handler) {
            $response = $handler->handle($request);
            return $response
                ->withHeader('Access-Control-Allow-Origin', '*')
                ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        });
    }

    private function setupRoutes(): void
    {
        $this->usuarioRouter->setupRoutes();
        $this->apartamentoRouter->setupRoutes();
        $this->moradorRouter->setupRoutes();
        $this->veiculoRouter->setupRoutes();
        $this->areaComumRouter->setupRoutes();
        $this->reservaRouter->setupRoutes();
        $this->ocorrenciaRouter->setupRoutes();
    }

    private function setupErrorHandling(): void
    {
        $errorMiddleware = $this->app->addErrorMiddleware(true, true, true);
        $errorMiddleware->setDefaultErrorHandler(
            function (ServerRequestInterface $request, \Throwable $exception) {
                $response = new \Slim\Psr7\Response();
                $status = 500;
                if ($exception instanceof ErrorResponse) {
                    $payload = ['success' => false, 'message' => $exception->getMessage(), 'error' => $exception->getError() ?? (object) []];
                    $status = $exception->getHttpCode();
                } else {
                    $payload = ['success' => false, 'message' => $exception->getMessage(), 'error' => ['code' => $exception->getCode(), 'file' => $exception->getFile(), 'line' => $exception->getLine()]];
                }
                $response->getBody()->write(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                return $response->withHeader('Content-Type', 'application/json')->withStatus($status);
            }
        );
    }

    public function run(): void { $this->app->run(); }
}
