<?php
namespace Api\Routes;
use Slim\App;
use Api\Controllers\ApartamentoController;

class ApartamentoRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/apartamentos', [ApartamentoController::class, 'createController']);
        $this->app->get('/apartamentos', [ApartamentoController::class, 'findAllController']);
        $this->app->get('/apartamentos/count', [ApartamentoController::class, 'countController']);
        $this->app->get('/apartamentos/{idApartamento}', [ApartamentoController::class, 'findByIdController']);
        $this->app->put('/apartamentos/{idApartamento}', [ApartamentoController::class, 'updateController']);
        $this->app->delete('/apartamentos/{idApartamento}', [ApartamentoController::class, 'deleteController']);
    }
}
