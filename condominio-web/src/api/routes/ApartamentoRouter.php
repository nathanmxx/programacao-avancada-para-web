<?php
namespace Api\Routes;
use Slim\App;
use Api\Middlewares\Usuario\ValidateToken;
use Api\Controllers\ApartamentoController;

class ApartamentoRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/apartamentos', [ApartamentoController::class, 'createController'])->add(ValidateToken::class);
        $this->app->get('/apartamentos', [ApartamentoController::class, 'findAllController'])->add(ValidateToken::class);
        $this->app->get('/apartamentos/count', [ApartamentoController::class, 'countController'])->add(ValidateToken::class);
        $this->app->get('/apartamentos/{idApartamento}', [ApartamentoController::class, 'findByIdController'])->add(ValidateToken::class);
        $this->app->put('/apartamentos/{idApartamento}', [ApartamentoController::class, 'updateController'])->add(ValidateToken::class);
        $this->app->delete('/apartamentos/{idApartamento}', [ApartamentoController::class, 'deleteController'])->add(ValidateToken::class);
    }
}
