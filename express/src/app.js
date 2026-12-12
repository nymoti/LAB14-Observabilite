require('dotenv').config({ quiet: true });
require('./tracing');
const express = require('express');
const { timingSafeEqual } = require('node:crypto');
const { readFileSync } = require('node:fs');
const { join } = require('node:path');
const swaggerUi = require('swagger-ui-express');
const swaggerJsdoc = require('swagger-jsdoc');
const yaml = require('js-yaml');
const pool = require('./config/db');
const { observe, registry, logger } = require('./metrics');
const productRoutes = require('./routes/productRoutes');
const categoryRoutes = require('./routes/categoryRoutes');
const { notFound, errorHandler } = require('./middlewares/errorHandler');

const app = express();
const PORT = process.env.PORT || 3000;

app.use(express.json());
app.use(observe);

app.get('/metrics', async (req, res) => {
  res.set('Content-Type', registry.contentType).send(await registry.metrics());
});
app.post('/alerts', (req, res) => {
  logger.info({ alert_group: req.body.groupLabels, alert_status: req.body.status }, 'Alertmanager notification');
  res.sendStatus(204);
});

const spec = swaggerJsdoc({
  definition: yaml.load(readFileSync(join(__dirname, '../openapi.yaml'), 'utf8')),
  apis: [],
});
app.get('/api-docs.json', (req, res) => res.json(spec));
app.use('/api-docs', swaggerUi.serve, swaggerUi.setup(spec));
app.get('/api/health', (req, res) => res.json({ status: 'ok' }));

app.use('/api', (req, res, next) => {
  const expected = Buffer.from(process.env.API_KEY || '');
  const supplied = Buffer.from(req.get('X-API-Key') || '');
  if (expected.length && (expected.length !== supplied.length || !timingSafeEqual(expected, supplied))) {
    return res.status(401).json({ message: 'Invalid API key.' });
  }
  next();
});

app.use('/api/products', productRoutes);
app.use('/api/categories', categoryRoutes);

app.use(notFound);
app.use(errorHandler);

// lancé avec node src/app.js (pas dans les tests)
if (require.main === module) {
  app.listen(PORT, async () => {
    console.log(`Serveur démarré sur le port ${PORT}`);
    try {
      await pool.query('SELECT 1');
      console.log(`Connecté à MySQL : base ${process.env.DB_NAME} (utilisateur ${process.env.DB_USER})`);
    } catch (error) {
      console.error(`Connexion à MySQL impossible : ${error.message}`);
    }
  });
}

module.exports = app;
