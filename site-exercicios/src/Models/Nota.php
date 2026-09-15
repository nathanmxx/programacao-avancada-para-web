<?php
declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

class Nota
{
    private string $nomeAluno;
    private float $nota1;
    private float $nota2;

    public function __construct(string $nomeAluno, float $nota1, float $nota2)
    {
        $this->setNomeAluno($nomeAluno);
        $this->setNota1($nota1);
        $this->setNota2($nota2);
    }

    public function getNomeAluno(): string
    {
        return $this->nomeAluno;
    }

    public function setNomeAluno(string $nomeAluno): void
    {
        $nomeAluno = trim($nomeAluno);

        if ($nomeAluno === '') {
            throw new InvalidArgumentException('Informe o nome do aluno.');
        }

        $this->nomeAluno = $nomeAluno;
    }

    public function getNota1(): float
    {
        return $this->nota1;
    }

    public function setNota1(float $nota1): void
    {
        $this->nota1 = $this->validarNota($nota1, 'nota 1');
    }

    public function getNota2(): float
    {
        return $this->nota2;
    }

    public function setNota2(float $nota2): void
    {
        $this->nota2 = $this->validarNota($nota2, 'nota 2');
    }

    public function calcularMedia(): float
    {
        return ($this->nota1 + $this->nota2) / 2;
    }

    public function determinarSituacao(): string
    {
        $media = $this->calcularMedia();

        return match (true) {
            $media < 3 => 'Reprovado',
            $media < 6 => 'Recuperacao',
            default => 'Aprovado',
        };
    }

    private function validarNota(float $nota, string $label): float
    {
        if ($nota < 0 || $nota > 10) {
            throw new InvalidArgumentException("A {$label} deve estar entre 0 e 10.");
        }

        return $nota;
    }
}
