<?php
namespace Api\Routes;
use Slim\App;
use Api\Controllers\AreaComumController;

class AreaComumRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/areas', [AreaComumController::class, 'createController']);
        $this->app->get('/areas', [AreaComumController::class, 'findAllController']);
        $this->app->get('/areas/count', [AreaComumController::class, 'countController']);
        $this->app->get('/areas/{idArea}', [AreaComumController::class, 'findByIdController']);
        $this->app->put('/areas/{idArea}', [AreaComumController::class, 'updateController']);
        $this->app->delete('/areas/{idArea}', [AreaComumController::class, 'deleteController']);
    }
}
