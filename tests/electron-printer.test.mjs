import assert from 'node:assert/strict';
import { createRequire } from 'node:module';
import test from 'node:test';

const require = createRequire(import.meta.url);
const { ticketBytes, rapportBytes } = require('../electron-app/printer-service.js');

test('ticket data is rendered as ESC/POS and formatted as plain ASCII', () => {
    const bytes = ticketBytes({
        invoiceNumber: 'FAC-001',
        date: '31/10/2026 10:30',
        total: 14.5,
        lines: [{ name: 'Café crème', quantity: 2, total: 14.5 }],
    });

    assert.equal(bytes[0], 0x1b);
    assert.match(bytes.toString('ascii'), /Cafe creme/);
    assert.match(bytes.toString('ascii'), /14\.50 MAD/);
});

test('rapport Z renders payment totals', () => {
    const bytes = rapportBytes({
        sessionId: 7,
        cashier: 'Test',
        openedAt: '31/10/2026 08:00',
        closedAt: '31/10/2026 18:00',
        total: 20,
        lines: [{ label: 'Especes', amount: 20 }],
    });

    assert.match(bytes.toString('ascii'), /RAPPORT Z/);
    assert.match(bytes.toString('ascii'), /20\.00 MAD/);
});

test('invalid printer input is rejected', () => {
    assert.throws(() => ticketBytes({ lines: [] }), /Montant d’impression invalide/);
    assert.throws(() => rapportBytes({ lines: new Array(51).fill({}) }), /Données de rapport Z invalides/);
});
