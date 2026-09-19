<?php
namespace Api\Routes;
use Slim\App;
use Api\Middlewares\Usuario\ValidateToken;
use Api\Controllers\VeiculoController;

class VeiculoRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/veiculos', [VeiculoController::class, 'createController'])->add(ValidateToken::class);
        $this->app->get('/veiculos', [VeiculoController::class, 'findAllController'])->add(ValidateToken::class);
        $this->app->get('/veiculos/count', [VeiculoController::class, 'countController'])->add(ValidateToken::class);
        $this->app->get('/veiculos/{idVeiculo}', [VeiculoController::class, 'findByIdController'])->add(ValidateToken::class);
        $this->app->put('/veiculos/{idVeiculo}', [VeiculoController::class, 'updateController'])->add(ValidateToken::class);
        $this->app->delete('/veiculos/{idVeiculo}', [VeiculoController::class, 'deleteController'])->add(ValidateToken::class);
    }
}
