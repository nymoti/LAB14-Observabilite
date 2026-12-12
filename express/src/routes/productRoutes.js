const { Router } = require('express');
const controller = require('../controllers/productController');
const { validate, idParam, productRules, productWithCategoryRules, searchRules } = require('../middlewares/validation');

const router = Router();
const productService = require('../services/productService');
const pool = require('../config/db');
const { sql } = require('../metrics');

router.use((req, res, next) => {
  res.locals.metricsBase = req.baseUrl;
  next();
});

router.get('/', controller.getAll);
// avant /:id
router.get('/search', searchRules, validate, controller.search);
router.post('/with-category', productWithCategoryRules, validate, controller.createWithCategory);
router.get('/analytics', async (req, res) => {
  const stop = sql.startTimer();
  try {
    const [rows] = await pool.query(
      'SELECT c.id, c.name, COUNT(p.id) AS products, AVG(p.price) AS average_price '
      + 'FROM categories c LEFT JOIN products p ON p.category_id = c.id GROUP BY c.id, c.name',
    );
    res.json(rows);
  } finally {
    stop();
  }
});
router.get('/:id', idParam, validate, controller.getById);
router.get('/:id/price', idParam, validate, async (req, res) => {
  const { price } = await productService.getProductById(req.params.id);
  res.json({ price });
});
router.post('/', productRules, validate, controller.create);
router.put('/:id', idParam, productRules, validate, controller.update);
router.delete('/:id', idParam, validate, controller.remove);

module.exports = router;
