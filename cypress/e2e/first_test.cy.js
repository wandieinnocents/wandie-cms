describe('My First Laravel Test with Cypress', () => {
    it('Visits the Laravel welcome page and logs in', () => {
        // Visit the login page
        cy.visit('http://business_monitor_herd.test/login');

        // Wait for the page to load and verify login text is present
        cy.contains('LOGIN').should('be.visible');

        // Enter email with better selector and wait
        cy.get('input[type="email"]')
            .should('be.visible')
            .type('wandieinnocent2@gmail.com', { delay: 100 });

        // Enter password with better selector and wait
        cy.get('input[type="password"]')
            .should('be.visible')
            .type('Wanran22#', { delay: 100 });

        // Submit the form with better error handling
        cy.get('form').first().within(() => {
            cy.get('button[type="submit"]').click();
        });

        // Wait for navigation and verify dashboard
        cy.url().should('include', '/dashboard');
        cy.contains('ADMIN').should('be.visible');
        cy.contains('Dashboard').should('be.visible');

    });
});
