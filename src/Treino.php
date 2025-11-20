<?php

namespace App;

class Treino
{
    private array $exercicios = [];

    public function addExercicio(Exercicio $exercicio): void
    {
        $this->exercicios[] = $exercicio;
    }

    public function getExercicios(): array
    {
        return $this->exercicios;
    }

    public function getTotal(): int
    {
        return count($this->exercicios);
    }
}
