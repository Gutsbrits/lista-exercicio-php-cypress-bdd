<?php

namespace App;

class Exercicio
{
    private string $nome;
    private int $repeticoes;

    public function __construct(string $nome, int $repeticoes)
    {
        $this->nome = trim($nome);
        $this->repeticoes = $repeticoes;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getRepeticoes(): int
    {
        return $this->repeticoes;
    }
}
