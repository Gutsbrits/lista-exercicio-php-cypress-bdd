<?php

namespace App;

class ListaExercicio
{
    private array $itens = [];

    public function adicionar(string $nome)
    {
        $this->itens[] = $nome;
    }

    public function quantidade(): int
    {
        return count($this->itens);
    }
}
