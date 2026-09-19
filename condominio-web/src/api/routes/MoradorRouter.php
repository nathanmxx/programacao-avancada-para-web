<?php
namespace Api\Routes;
use Slim\App;
use Api\Middlewares\Usuario\ValidateToken;
use Api\Controllers\MoradorController;

class MoradorRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/moradores', [MoradorController::class, 'createController'])->add(ValidateToken::class);
        $this->app->get('/moradores', [MoradorController::class, 'findAllController'])->add(ValidateToken::class);
        $this->app->get('/moradores/count', [MoradorController::class, 'countController'])->add(ValidateToken::class);
        $this->app->get('/moradores/{idMorador}', [MoradorController::class, 'findByIdController'])->add(ValidateToken::class);
        $this->app->put('/moradores/{idMorador}', [MoradorController::class, 'updateController'])->add(ValidateToken::class);
        $this->app->delete('/moradores/{idMorador}', [MoradorController::class, 'deleteController'])->add(ValidateToken::class);
    }
}
