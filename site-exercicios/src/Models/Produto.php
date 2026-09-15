<?php
declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

class Produto
{
    private string $nome;
    private float $preco;
    private int $qtdEstoque;

    public function __construct(string $nome, float $preco, int $qtdEstoque = 0)
    {
        $this->setNome($nome);
        $this->setPreco($preco);
        $this->setQtdEstoque($qtdEstoque);
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $nome = trim($nome);

        if ($nome === '') {
            throw new InvalidArgumentException('O nome do produto e obrigatorio.');
        }

        $this->nome = $nome;
    }

    public function getPreco(): float
    {
        return $this->preco;
    }

    public function setPreco(float $preco): void
    {
        if ($preco < 0) {
            throw new InvalidArgumentException('O preco do produto nao pode ser negativo.');
        }

        $this->preco = $preco;
    }

    public function getQtdEstoque(): int
    {
        return $this->qtdEstoque;
    }

    public function setQtdEstoque(int $qtdEstoque): void
    {
        if ($qtdEstoque < 0) {
            throw new InvalidArgumentException('A quantidade em estoque nao pode ser negativa.');
        }

        $this->qtdEstoque = $qtdEstoque;
    }

    public function adicionarAoEstoque(int $quantidade): void
    {
        if ($quantidade < 0) {
            throw new InvalidArgumentException('A quantidade de entrada nao pode ser negativa.');
        }

        $this->qtdEstoque += $quantidade;
    }

    public function removerDoEstoque(int $quantidade): void
    {
        if ($quantidade < 0) {
            throw new InvalidArgumentException('A quantidade de saida nao pode ser negativa.');
        }

        if ($quantidade > $this->qtdEstoque) {
            throw new InvalidArgumentException('Nao e possivel remover mais itens do que o estoque disponivel.');
        }

        $this->qtdEstoque -= $quantidade;
    }

    public function calcularValorTotalEstoque(): float
    {
        return $this->preco * $this->qtdEstoque;
    }
}
