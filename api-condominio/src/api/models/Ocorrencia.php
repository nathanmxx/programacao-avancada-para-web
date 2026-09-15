<?php
namespace Api\Models;
use InvalidArgumentException;
use JsonSerializable;

class Ocorrencia implements JsonSerializable
{
    private int $idOcorrencia;
    private string $titulo = "";
    private string $descricao = "";
    private string $dataOcorrencia = "";
    private string $status = "aberta";
    private int $idMorador;

    public function __construct() {}

    public function getIdOcorrencia(): ?int { return $this->idOcorrencia; }
    public function setIdOcorrencia(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idOcorrencia deve ser maior que zero.");
        $this->idOcorrencia = $value;
    }

    public function getTitulo(): ?string { return $this->titulo; }
    public function setTitulo(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("titulo não pode ser vazio.");
        $this->titulo = $v;
    }

    public function getDescricao(): ?string { return $this->descricao; }
    public function setDescricao(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("descricao não pode ser vazia.");
        $this->descricao = $v;
    }

    public function getDataOcorrencia(): ?string { return $this->dataOcorrencia; }
    public function setDataOcorrencia(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("dataOcorrencia não pode ser vazia.");
        $this->dataOcorrencia = $v;
    }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $value): void {
        $permitidos = ['aberta', 'em andamento', 'resolvida'];
        if (!in_array($value, $permitidos)) throw new InvalidArgumentException("status inválido.");
        $this->status = $value;
    }

    public function getIdMorador(): ?int { return $this->idMorador; }
    public function setIdMorador(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idMorador deve ser maior que zero.");
        $this->idMorador = $value;
    }

    public function jsonSerialize(): array {
        return [
            'idOcorrencia' => $this->getIdOcorrencia(),
            'titulo' => $this->getTitulo(),
            'descricao' => $this->getDescricao(),
            'dataOcorrencia' => $this->getDataOcorrencia(),
            'status' => $this->getStatus(),
            'idMorador' => $this->getIdMorador()
        ];
    }
}
