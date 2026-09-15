<?php
namespace Api\Routes;
use Slim\App;
use Api\Controllers\ReservaController;

class ReservaRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/reservas', [ReservaController::class, 'createController']);
        $this->app->get('/reservas', [ReservaController::class, 'findAllController']);
        $this->app->get('/reservas/count', [ReservaController::class, 'countController']);
        $this->app->get('/reservas/{idReserva}', [ReservaController::class, 'findByIdController']);
        $this->app->put('/reservas/{idReserva}', [ReservaController::class, 'updateController']);
        $this->app->delete('/reservas/{idReserva}', [ReservaController::class, 'deleteController']);
    }
}
