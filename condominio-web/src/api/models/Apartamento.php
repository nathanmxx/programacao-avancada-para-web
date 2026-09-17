<?php
namespace Api\Models;
use InvalidArgumentException;
use JsonSerializable;

class Apartamento implements JsonSerializable
{
    private int $idApartamento;
    private string $numero = "";
    private string $bloco = "";
    private int $andar;
    private float $area;

    public function __construct() {}

    public function getIdApartamento(): ?int { return $this->idApartamento; }
    public function setIdApartamento(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idApartamento deve ser maior que zero.");
        $this->idApartamento = $value;
    }

    public function getNumero(): ?string { return $this->numero; }
    public function setNumero(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("numero não pode ser vazio.");
        $this->numero = $v;
    }

    public function getBloco(): ?string { return $this->bloco; }
    public function setBloco(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("bloco não pode ser vazio.");
        $this->bloco = $v;
    }

    public function getAndar(): ?int { return $this->andar; }
    public function setAndar(int $value): void {
        if ($value < 0) throw new InvalidArgumentException("andar deve ser maior ou igual a zero.");
        $this->andar = $value;
    }

    public function getArea(): ?float { return $this->area; }
    public function setArea(float $value): void {
        if ($value <= 0) throw new InvalidArgumentException("area deve ser maior que zero.");
        $this->area = $value;
    }

    public function jsonSerialize(): array {
        return [
            'idApartamento' => $this->getIdApartamento(),
            'numero' => $this->getNumero(),
            'bloco' => $this->getBloco(),
            'andar' => $this->getAndar(),
            'area' => $this->getArea()
        ];
    }
}
