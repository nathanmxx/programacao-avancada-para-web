<?php
namespace Api\Models;
use InvalidArgumentException;
use JsonSerializable;

class Veiculo implements JsonSerializable
{
    private int $idVeiculo;
    private string $placa = "";
    private string $modelo = "";
    private string $cor = "";
    private int $idMorador;

    public function __construct() {}

    public function getIdVeiculo(): ?int { return $this->idVeiculo; }
    public function setIdVeiculo(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idVeiculo deve ser maior que zero.");
        $this->idVeiculo = $value;
    }

    public function getPlaca(): ?string { return $this->placa; }
    public function setPlaca(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("placa não pode ser vazia.");
        $this->placa = $v;
    }

    public function getModelo(): ?string { return $this->modelo; }
    public function setModelo(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("modelo não pode ser vazio.");
        $this->modelo = $v;
    }

    public function getCor(): ?string { return $this->cor; }
    public function setCor(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("cor não pode ser vazia.");
        $this->cor = $v;
    }

    public function getIdMorador(): ?int { return $this->idMorador; }
    public function setIdMorador(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idMorador deve ser maior que zero.");
        $this->idMorador = $value;
    }

    public function jsonSerialize(): array {
        return [
            'idVeiculo' => $this->getIdVeiculo(),
            'placa' => $this->getPlaca(),
            'modelo' => $this->getModelo(),
            'cor' => $this->getCor(),
            'idMorador' => $this->getIdMorador()
        ];
    }
}
