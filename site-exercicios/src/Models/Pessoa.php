<?php
declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

class Pessoa
{
    private string $nome;
    private float $peso;
    private float $altura;

    public function __construct(string $nome, float $peso, float $altura)
    {
        $this->setNome($nome);
        $this->setPeso($peso);
        $this->setAltura($altura);
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $nome = trim($nome);

        if ($nome === '') {
            throw new InvalidArgumentException('Informe o nome da pessoa.');
        }

        $this->nome = $nome;
    }

    public function getPeso(): float
    {
        return $this->peso;
    }

    public function setPeso(float $peso): void
    {
        if ($peso <= 0) {
            throw new InvalidArgumentException('O peso deve ser maior que zero.');
        }

        $this->peso = $peso;
    }

    public function getAltura(): float
    {
        return $this->altura;
    }

    public function setAltura(float $altura): void
    {
        if ($altura <= 0) {
            throw new InvalidArgumentException('A altura deve ser maior que zero.');
        }

        $this->altura = $altura;
    }

    public function calcularImc(): float
    {
        return $this->peso / ($this->altura ** 2);
    }

    public function classificarImc(): string
    {
        $imc = $this->calcularImc();

        return match (true) {
            $imc < 18.5 => 'Abaixo do peso',
            $imc < 25 => 'Peso normal',
            $imc < 30 => 'Sobrepeso',
            default => 'Obesidade',
        };
    }
}
