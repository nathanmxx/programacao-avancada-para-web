<?php
namespace Api\Services;
use Api\DAO\UsuarioDAO;
use Api\Models\Usuario;
use Api\Http\ErrorResponse;
use Api\Http\MeuTokenJWT;
use stdClass;

class UsuarioService
{
    private UsuarioDAO $dao;

    public function __construct(UsuarioDAO $dao) { $this->dao = $dao; }

    public function loginService(stdClass $body): array {
        $u = new Usuario();
        $u->setEmail($body->usuario->email);
        $u->setSenha($body->usuario->senha);

        $usuario = $this->dao->verificarLogin($u);
        if (!$usuario) throw new ErrorResponse(401, "Usuário ou senha inválidos", ["message" => "E-mail ou senha inválidos"]);

        $claims = new stdClass();
        $claims->idUsuario = $usuario->getIdUsuario();
        $claims->name = $usuario->getNomeUsuario();
        $claims->email = $usuario->getEmail();

        $jwt = new MeuTokenJWT();
        return ['usuario' => $usuario, 'token' => $jwt->gerarToken($claims)];
    }
}
