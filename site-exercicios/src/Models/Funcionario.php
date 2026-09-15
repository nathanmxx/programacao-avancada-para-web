<?php
declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

class Funcionario
{
    private string $nome;
    private float $valorHora;
    private float $valorHoraExtra;
    private int $qtdHoras;
    private int $qtdHorasExtras;

    public function __construct(
        string $nome,
        float $valorHora,
        float $valorHoraExtra,
        int $qtdHoras,
        int $qtdHorasExtras
    ) {
        $this->setNome($nome);
        $this->setValorHora($valorHora);
        $this->setValorHoraExtra($valorHoraExtra);
        $this->setQtdHoras($qtdHoras);
        $this->setQtdHorasExtras($qtdHorasExtras);
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $nome = trim($nome);

        if ($nome === '') {
            throw new InvalidArgumentException('Informe o nome do funcionario.');
        }

        $this->nome = $nome;
    }

    public function getValorHora(): float
    {
        return $this->valorHora;
    }

    public function setValorHora(float $valorHora): void
    {
        if ($valorHora < 0) {
            throw new InvalidArgumentException('O valor da hora normal nao pode ser negativo.');
        }

        $this->valorHora = $valorHora;
    }

    public function getValorHoraExtra(): float
    {
        return $this->valorHoraExtra;
    }

    public function setValorHoraExtra(float $valorHoraExtra): void
    {
        if ($valorHoraExtra < 0) {
            throw new InvalidArgumentException('O valor da hora extra nao pode ser negativo.');
        }

        $this->valorHoraExtra = $valorHoraExtra;
    }

    public function getQtdHoras(): int
    {
        return $this->qtdHoras;
    }

    public function setQtdHoras(int $qtdHoras): void
    {
        if ($qtdHoras < 0) {
            throw new InvalidArgumentException('A quantidade de horas normais nao pode ser negativa.');
        }

        $this->qtdHoras = $qtdHoras;
    }

    public function getQtdHorasExtras(): int
    {
        return $this->qtdHorasExtras;
    }

    public function setQtdHorasExtras(int $qtdHorasExtras): void
    {
        if ($qtdHorasExtras < 0) {
            throw new InvalidArgumentException('A quantidade de horas extras nao pode ser negativa.');
        }

        $this->qtdHorasExtras = $qtdHorasExtras;
    }

    public function calcularSalarioBase(): float
    {
        return $this->valorHora * $this->qtdHoras;
    }

    public function calcularSalarioExtra(): float
    {
        return $this->valorHoraExtra * $this->qtdHorasExtras;
    }

    public function calcularSalarioFinal(): float
    {
        return $this->calcularSalarioBase() + $this->calcularSalarioExtra();
    }
}
