<?php

use PHPUnit\Framework\TestCase;
use App\Treino;
use App\Exercicio;

class TreinoTest extends TestCase
{
    public function testAdicionarExercicio()
    {
        $treino = new Treino();
        $treino->addExercicio(new Exercicio("Supino", 10));

        $this->assertEquals(1, $treino->getTotal());
    }

    public function testVariosExercicios()
    {
        $treino = new Treino();
        $treino->addExercicio(new Exercicio("Supino", 10));
        $treino->addExercicio(new Exercicio("Agachamento", 12));

        $this->assertCount(2, $treino->getExercicios());
    }
}
