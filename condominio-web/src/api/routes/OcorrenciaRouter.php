<?php
namespace Api\Routes;
use Slim\App;
use Api\Middlewares\Usuario\ValidateToken;
use Api\Controllers\OcorrenciaController;

class OcorrenciaRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/ocorrencias', [OcorrenciaController::class, 'createController'])->add(ValidateToken::class);
        $this->app->get('/ocorrencias', [OcorrenciaController::class, 'findAllController'])->add(ValidateToken::class);
        $this->app->get('/ocorrencias/count', [OcorrenciaController::class, 'countController'])->add(ValidateToken::class);
        $this->app->get('/ocorrencias/{idOcorrencia}', [OcorrenciaController::class, 'findByIdController'])->add(ValidateToken::class);
        $this->app->put('/ocorrencias/{idOcorrencia}', [OcorrenciaController::class, 'updateController'])->add(ValidateToken::class);
        $this->app->delete('/ocorrencias/{idOcorrencia}', [OcorrenciaController::class, 'deleteController'])->add(ValidateToken::class);
    }
}
