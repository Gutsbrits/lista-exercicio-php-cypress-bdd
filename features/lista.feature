Feature: Lista de Exercícios
  Para garantir que o sistema funciona
  Como usuário
  Quero validar as operações básicas

  Scenario: Contar exercícios da lista
    Given eu tenho uma lista de exercícios vazia
    When eu adiciono o exercício "Supino"
    And eu adiciono o exercício "Agachamento"
    Then a lista deve conter 2 exercícios
