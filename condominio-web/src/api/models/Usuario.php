<?php
namespace Api\Models;
use InvalidArgumentException;
use JsonSerializable;

class Usuario implements JsonSerializable
{
    private int $idUsuario;
    private string $nomeUsuario = "";
    private string $email = "";
    private string $senha = "";

    public function __construct() {}

    public function getIdUsuario(): ?int { return $this->idUsuario; }
    public function setIdUsuario(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idUsuario deve ser maior que zero.");
        $this->idUsuario = $value;
    }

    public function getNomeUsuario(): ?string { return $this->nomeUsuario; }
    public function setNomeUsuario(string $value): void { $this->nomeUsuario = trim($value); }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $value): void { $this->email = trim($value); }

    public function getSenha(): ?string { return $this->senha; }
    public function setSenha(string $value): void { $this->senha = $value; }

    public function jsonSerialize(): array {
        return [
            'idUsuario' => $this->getIdUsuario(),
            'nomeUsuario' => $this->getNomeUsuario(),
            'email' => $this->getEmail()
        ];
    }
}
