describe('Excluir exercícios', () => {
    it('remove um exercício da lista', () => {
        cy.visit('http://127.0.0.1:8000');

        cy.get('#input-exercicio').type('Supino');
        cy.get('#btn-add').click();

        cy.get('#input-exercicio').type('Agachamento');
        cy.get('#btn-add').click();

        // Deve ter 2
        cy.get('#lista li').should('have.length', 2);

        // Clicar no botão de excluir do primeiro item
        cy.get('#lista li').first().find('button').click();

        // Agora deve ter só 1
        cy.get('#lista li').should('have.length', 1);

        // E o que sobrou não pode ser "Supino"
        cy.get('#lista li').first().should('contain', 'Agachamento');
    });
});
