const { Router } = require('express');
const controller = require('../controllers/categoryController');
const { validate, idParam, categoryRules } = require('../middlewares/validation');

const router = Router();

router.use((req, res, next) => {
  res.locals.metricsBase = req.baseUrl;
  next();
});

router.get('/', controller.getAll);
router.get('/:id', idParam, validate, controller.getById);
router.post('/', categoryRules, validate, controller.create);
router.put('/:id', idParam, categoryRules, validate, controller.update);
router.delete('/:id', idParam, validate, controller.remove);

module.exports = router;
