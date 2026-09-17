<?php
namespace Api\Models;
use InvalidArgumentException;
use JsonSerializable;

class Reserva implements JsonSerializable
{
    private int $idReserva;
    private string $dataReserva = "";
    private string $horarioInicio = "";
    private string $horarioFim = "";
    private int $idMorador;
    private int $idArea;

    public function __construct() {}

    public function getIdReserva(): ?int { return $this->idReserva; }
    public function setIdReserva(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idReserva deve ser maior que zero.");
        $this->idReserva = $value;
    }

    public function getDataReserva(): ?string { return $this->dataReserva; }
    public function setDataReserva(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("dataReserva não pode ser vazia.");
        $this->dataReserva = $v;
    }

    public function getHorarioInicio(): ?string { return $this->horarioInicio; }
    public function setHorarioInicio(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("horarioInicio não pode ser vazio.");
        $this->horarioInicio = $v;
    }

    public function getHorarioFim(): ?string { return $this->horarioFim; }
    public function setHorarioFim(string $value): void {
        $v = trim($value);
        if ($v === '') throw new InvalidArgumentException("horarioFim não pode ser vazio.");
        $this->horarioFim = $v;
    }

    public function getIdMorador(): ?int { return $this->idMorador; }
    public function setIdMorador(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idMorador deve ser maior que zero.");
        $this->idMorador = $value;
    }

    public function getIdArea(): ?int { return $this->idArea; }
    public function setIdArea(int $value): void {
        if ($value <= 0) throw new InvalidArgumentException("idArea deve ser maior que zero.");
        $this->idArea = $value;
    }

    public function jsonSerialize(): array {
        return [
            'idReserva' => $this->getIdReserva(),
            'dataReserva' => $this->getDataReserva(),
            'horarioInicio' => $this->getHorarioInicio(),
            'horarioFim' => $this->getHorarioFim(),
            'idMorador' => $this->getIdMorador(),
            'idArea' => $this->getIdArea()
        ];
    }
}
