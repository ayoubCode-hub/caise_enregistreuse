import assert from 'node:assert/strict';
import { generateKeyPairSync, sign } from 'node:crypto';
import { createRequire } from 'node:module';
import { mkdtempSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import test from 'node:test';

const require = createRequire(import.meta.url);
const { loadLicense, storeLicense } = require('../electron-app/license-manager.js');

function makeLicense(privateKey, hardwareId, overrides = {}) {
    const payload = {
        version: 1,
        licenseId: 'test-license',
        customer: 'Test customer',
        hardwareId,
        issuedAt: new Date().toISOString(),
        expiresAt: null,
        ...overrides,
    };

    return {
        payload,
        signature: sign(null, Buffer.from(JSON.stringify(payload)), privateKey).toString('base64'),
    };
}

test('signed licenses activate only for their Hardware ID', () => {
    const directory = mkdtempSync(path.join(tmpdir(), 'caisse-license-'));
    try {
        const { privateKey, publicKey } = generateKeyPairSync('ed25519');
        const publicKeyPath = path.join(directory, 'public.pem');
        const hardwareId = 'a'.repeat(64);
        writeFileSync(publicKeyPath, publicKey.export({ type: 'spki', format: 'pem' }));

        const license = makeLicense(privateKey, hardwareId);
        assert.equal(loadLicense(license, hardwareId, publicKeyPath).customer, 'Test customer');
        assert.throws(() => loadLicense(license, 'b'.repeat(64), publicKeyPath), /autre ordinateur/);

        const tampered = { ...license, payload: { ...license.payload, customer: 'Modified' } };
        assert.throws(() => loadLicense(tampered, hardwareId, publicKeyPath), /signature.*invalide/i);
        assert.throws(() => loadLicense({ ...license, signature: 'invalid' }, hardwareId, publicKeyPath), /signature.*invalide/i);
    } finally {
        rmSync(directory, { recursive: true, force: true });
    }
});

test('expired and impossible expiry dates are rejected', () => {
    const { privateKey, publicKey } = generateKeyPairSync('ed25519');
    const directory = mkdtempSync(path.join(tmpdir(), 'caisse-license-'));
    try {
        const publicKeyPath = path.join(directory, 'public.pem');
        writeFileSync(publicKeyPath, publicKey.export({ type: 'spki', format: 'pem' }));
        const hardwareId = 'c'.repeat(64);

        assert.throws(() => loadLicense(
            makeLicense(privateKey, hardwareId, { expiresAt: '2020-01-01' }),
            hardwareId,
            publicKeyPath
        ), /expiré/);
        assert.throws(() => loadLicense(
            makeLicense(privateKey, hardwareId, { expiresAt: '2026-02-31' }),
            hardwareId,
            publicKeyPath
        ), /contenu.*invalide/i);
    } finally {
        rmSync(directory, { recursive: true, force: true });
    }
});

test('license files are atomically persisted as JSON', () => {
    const directory = mkdtempSync(path.join(tmpdir(), 'caisse-license-'));
    try {
        const license = { payload: { licenseId: 'test' }, signature: 'signature' };
        storeLicense(directory, license);
        assert.deepEqual(JSON.parse(readFileSync(path.join(directory, 'license.json'), 'utf8')), license);
        const replacement = { ...license, signature: 'replacement' };
        storeLicense(directory, replacement);
        assert.deepEqual(JSON.parse(readFileSync(path.join(directory, 'license.json'), 'utf8')), replacement);
    } finally {
        rmSync(directory, { recursive: true, force: true });
    }
});
