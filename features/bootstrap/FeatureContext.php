<?php

use Behat\Behat\Context\Context;
use App\ListaExercicio;

class FeatureContext implements Context
{
    private ListaExercicio $lista;

    /**
     * @Given eu tenho uma lista de exercícios vazia
     */
    public function euTenhoUmaListaDeExerciciosVazia()
    {
        $this->lista = new ListaExercicio();
    }

    /**
     * @When eu adiciono o exercício :nome
     */
    public function euAdicionoOExercicio($nome)
    {
        $this->lista->adicionar($nome);
    }

    /**
     * @Then a lista deve conter :qtd exercícios
     */
    public function aListaDeveConterExercicios($qtd)
    {
        if ($this->lista->quantidade() != $qtd) {
            throw new Exception("Esperado $qtd exercícios, mas veio " . $this->lista->quantidade());
        }
    }
}
