<?php
namespace Api\Routes;
use Slim\App;
use Api\Controllers\OcorrenciaController;

class OcorrenciaRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/ocorrencias', [OcorrenciaController::class, 'createController']);
        $this->app->get('/ocorrencias', [OcorrenciaController::class, 'findAllController']);
        $this->app->get('/ocorrencias/count', [OcorrenciaController::class, 'countController']);
        $this->app->get('/ocorrencias/{idOcorrencia}', [OcorrenciaController::class, 'findByIdController']);
        $this->app->put('/ocorrencias/{idOcorrencia}', [OcorrenciaController::class, 'updateController']);
        $this->app->delete('/ocorrencias/{idOcorrencia}', [OcorrenciaController::class, 'deleteController']);
    }
}
