<?php
namespace Api\Routes;
use Slim\App;
use Api\Middlewares\Usuario\ValidateToken;
use Api\Controllers\AreaComumController;

class AreaComumRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/areas', [AreaComumController::class, 'createController'])->add(ValidateToken::class);
        $this->app->get('/areas', [AreaComumController::class, 'findAllController'])->add(ValidateToken::class);
        $this->app->get('/areas/count', [AreaComumController::class, 'countController'])->add(ValidateToken::class);
        $this->app->get('/areas/{idArea}', [AreaComumController::class, 'findByIdController'])->add(ValidateToken::class);
        $this->app->put('/areas/{idArea}', [AreaComumController::class, 'updateController'])->add(ValidateToken::class);
        $this->app->delete('/areas/{idArea}', [AreaComumController::class, 'deleteController'])->add(ValidateToken::class);
    }
}
