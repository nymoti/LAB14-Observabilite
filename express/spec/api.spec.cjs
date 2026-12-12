const assert = require('node:assert/strict');
const request = require('supertest');
const app = require('../src/app');

describe('API documentation and access', () => {
  it('publishes the price route in OpenAPI', async () => {
    const response = await request(app).get('/api-docs.json').expect(200);
    assert.ok(response.body.paths['/api/products/{id}/price'].get);
  });

  it('rejects a missing API key', async () => {
    process.env.API_KEY = 'test-key';
    try {
      await request(app).get('/api/products').expect(401);
      await request(app).get('/api/health').expect(200);
    } finally {
      delete process.env.API_KEY;
    }
  });
});
