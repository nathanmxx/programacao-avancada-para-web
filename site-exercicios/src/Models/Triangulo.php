<?php
declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

class Triangulo
{
    private float $ladoA;
    private float $ladoB;
    private float $ladoC;

    public function __construct(float $ladoA, float $ladoB, float $ladoC)
    {
        $this->validarLados($ladoA, $ladoB, $ladoC);

        $this->ladoA = $ladoA;
        $this->ladoB = $ladoB;
        $this->ladoC = $ladoC;
    }

    public function getLadoA(): float
    {
        return $this->ladoA;
    }

    public function getLadoB(): float
    {
        return $this->ladoB;
    }

    public function getLadoC(): float
    {
        return $this->ladoC;
    }

    public function determinarTipo(): string
    {
        if ($this->ladoA === $this->ladoB && $this->ladoB === $this->ladoC) {
            return 'Equilatero';
        }

        if ($this->ladoA === $this->ladoB || $this->ladoA === $this->ladoC || $this->ladoB === $this->ladoC) {
            return 'Isosceles';
        }

        return 'Escaleno';
    }

    public function calcularPerimetro(): float
    {
        return $this->ladoA + $this->ladoB + $this->ladoC;
    }

    public function calcularArea(): float
    {
        $semiPerimetro = $this->calcularPerimetro() / 2;

        return sqrt(
            $semiPerimetro *
            ($semiPerimetro - $this->ladoA) *
            ($semiPerimetro - $this->ladoB) *
            ($semiPerimetro - $this->ladoC)
        );
    }

    private function validarLados(float $ladoA, float $ladoB, float $ladoC): void
    {
        if ($ladoA <= 0 || $ladoB <= 0 || $ladoC <= 0) {
            throw new InvalidArgumentException('Todos os lados devem ser maiores que zero.');
        }

        if (
            $ladoA + $ladoB <= $ladoC ||
            $ladoA + $ladoC <= $ladoB ||
            $ladoB + $ladoC <= $ladoA
        ) {
            throw new InvalidArgumentException('Os valores informados nao formam um triangulo valido.');
        }
    }
}
