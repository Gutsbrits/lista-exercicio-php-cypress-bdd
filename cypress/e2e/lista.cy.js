describe('Lista de Exercícios', () => {
    it('adiciona dois exercícios na lista', () => {
        cy.visit('http://localhost:8000');

        cy.get('#input-exercicio').type('Supino');
        cy.get('#btn-add').click();

        cy.get('#input-exercicio').type('Agachamento');
        cy.get('#btn-add').click();

        cy.get('#lista li').should('have.length', 2);
        cy.contains('#lista li', 'Supino');
        cy.contains('#lista li', 'Agachamento');
    });
});
