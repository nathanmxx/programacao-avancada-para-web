<?php
namespace Api\Routes;
use Slim\App;
use Api\Middlewares\Usuario\ValidateToken;
use Api\Controllers\ReservaController;

class ReservaRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/reservas', [ReservaController::class, 'createController'])->add(ValidateToken::class);
        $this->app->get('/reservas', [ReservaController::class, 'findAllController'])->add(ValidateToken::class);
        $this->app->get('/reservas/count', [ReservaController::class, 'countController'])->add(ValidateToken::class);
        $this->app->get('/reservas/{idReserva}', [ReservaController::class, 'findByIdController'])->add(ValidateToken::class);
        $this->app->put('/reservas/{idReserva}', [ReservaController::class, 'updateController'])->add(ValidateToken::class);
        $this->app->delete('/reservas/{idReserva}', [ReservaController::class, 'deleteController'])->add(ValidateToken::class);
    }
}
