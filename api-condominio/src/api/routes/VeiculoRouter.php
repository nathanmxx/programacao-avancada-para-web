<?php
namespace Api\Routes;
use Slim\App;
use Api\Controllers\VeiculoController;

class VeiculoRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/veiculos', [VeiculoController::class, 'createController']);
        $this->app->get('/veiculos', [VeiculoController::class, 'findAllController']);
        $this->app->get('/veiculos/count', [VeiculoController::class, 'countController']);
        $this->app->get('/veiculos/{idVeiculo}', [VeiculoController::class, 'findByIdController']);
        $this->app->put('/veiculos/{idVeiculo}', [VeiculoController::class, 'updateController']);
        $this->app->delete('/veiculos/{idVeiculo}', [VeiculoController::class, 'deleteController']);
    }
}
