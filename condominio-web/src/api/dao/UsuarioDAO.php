<?php
namespace Api\DAO;
use Api\Models\Usuario;
use Api\Database\MysqlDatabase;

class UsuarioDAO
{
    private MysqlDatabase $database;

    public function __construct(MysqlDatabase $databaseInstance) {
        $this->database = $databaseInstance;
    }

    public function verificarLogin(Usuario $usuario): ?Usuario {
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $usuario->getEmail()]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$row) return null;
        if (!password_verify($usuario->getSenha(), $row['senha'])) return null;

        $u = new Usuario();
        $u->setIdUsuario((int) $row['idUsuario']);
        $u->setNomeUsuario($row['nomeUsuario']);
        $u->setEmail($row['email']);
        return $u;
    }
}
