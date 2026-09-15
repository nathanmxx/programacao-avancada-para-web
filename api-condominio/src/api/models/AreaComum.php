<?php
namespace Api\Models;
use InvalidArgumentException;
use JsonSerializable;

class AreaComum implements JsonSerializable
{
    private int $idArea;
    private string $nomeArea = "";
    private int $capacidade;
    private string $descricao = "";

    public function __construct() {}

    public function getIdArea(): ?int { return $this->idArea; }
    public function setIdArea(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idArea deve ser maior que zero.");
        $this->idArea = $value;
    }

    public function getNomeArea(): ?string { return $this->nomeArea; }
    public function setNomeArea(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("nomeArea não pode ser vazio.");
        $this->nomeArea = $v;
    }

    public function getCapacidade(): ?int { return $this->capacidade; }
    public function setCapacidade(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("capacidade deve ser maior que zero.");
        $this->capacidade = $value;
    }

    public function getDescricao(): ?string { return $this->descricao; }
    public function setDescricao(string $value): void { $this->descricao = trim($value); }

    public function jsonSerialize(): array {
        return [
            'idArea' => $this->getIdArea(),
            'nomeArea' => $this->getNomeArea(),
            'capacidade' => $this->getCapacidade(),
            'descricao' => $this->getDescricao()
        ];
    }
}
