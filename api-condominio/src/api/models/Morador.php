<?php
namespace Api\Models;
use InvalidArgumentException;
use JsonSerializable;

class Morador implements JsonSerializable
{
    private int $idMorador;
    private string $nomeMorador = "";
    private string $cpf = "";
    private string $email = "";
    private string $telefone = "";
    private int $idApartamento;

    public function __construct() {}

    public function getIdMorador(): ?int { return $this->idMorador; }
    public function setIdMorador(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idMorador deve ser maior que zero.");
        $this->idMorador = $value;
    }

    public function getNomeMorador(): ?string { return $this->nomeMorador; }
    public function setNomeMorador(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("nomeMorador não pode ser vazio.");
        $this->nomeMorador = $v;
    }

    public function getCpf(): ?string { return $this->cpf; }
    public function setCpf(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("cpf não pode ser vazio.");
        $this->cpf = $v;
    }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $value): void {
        $v = trim($value);
        if (!filter_var($v, FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException("email inválido.");
        $this->email = $v;
    }

    public function getTelefone(): ?string { return $this->telefone; }
    public function setTelefone(string $value): void { $this->telefone = trim($value); }

    public function getIdApartamento(): ?int { return $this->idApartamento; }
    public function setIdApartamento(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idApartamento deve ser maior que zero.");
        $this->idApartamento = $value;
    }

    public function jsonSerialize(): array {
        return [
            'idMorador' => $this->getIdMorador(),
            'nomeMorador' => $this->getNomeMorador(),
            'cpf' => $this->getCpf(),
            'email' => $this->getEmail(),
            'telefone' => $this->getTelefone(),
            'idApartamento' => $this->getIdApartamento()
        ];
    }
}
