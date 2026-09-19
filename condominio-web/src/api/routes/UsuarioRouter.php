<?php
namespace Api\Routes;
use Slim\App;
use Api\Controllers\UsuarioController;
use Api\Middlewares\Usuario\ValidateUsuarioLoginBody;

class UsuarioRouter
{
    private App $app;

    public function __construct(App $app) { $this->app = $app; }

    public function setupRoutes(): void {
        $this->app->post('/usuarios/login', [UsuarioController::class, 'loginController'])
            ->add(ValidateUsuarioLoginBody::class);
    }
}
