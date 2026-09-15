<?php
namespace Api\Routes;
use Slim\App;
use Api\Controllers\MoradorController;

class MoradorRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/moradores', [MoradorController::class, 'createController']);
        $this->app->get('/moradores', [MoradorController::class, 'findAllController']);
        $this->app->get('/moradores/count', [MoradorController::class, 'countController']);
        $this->app->get('/moradores/{idMorador}', [MoradorController::class, 'findByIdController']);
        $this->app->put('/moradores/{idMorador}', [MoradorController::class, 'updateController']);
        $this->app->delete('/moradores/{idMorador}', [MoradorController::class, 'deleteController']);
    }
}
