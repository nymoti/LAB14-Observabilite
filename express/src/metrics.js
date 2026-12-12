const client = require('prom-client');
const pino = require('pino');
const { trace } = require('@opentelemetry/api');

const logger = pino();
client.collectDefaultMetrics();

const requests = new client.Counter({
  name: 'nodejs_http_requests_total',
  help: 'Completed HTTP requests',
  labelNames: ['method', 'route', 'status'],
});
const duration = new client.Histogram({
  name: 'nodejs_http_request_duration_seconds',
  help: 'HTTP request duration in seconds',
  labelNames: ['method', 'route', 'status'],
});
const sql = new client.Histogram({
  name: 'nodejs_product_summary_sql_seconds',
  help: 'Duration of the grouped product summary query',
});

function observe(req, res, next) {
  const started = process.hrtime.bigint();
  const traceId = trace.getActiveSpan()?.spanContext().traceId;
  res.on('finish', () => {
    const route = req.route ? (res.locals.metricsBase || '') + req.route.path : 'unmatched';
    const labels = { method: req.method, route, status: String(res.statusCode) };
    const seconds = Number(process.hrtime.bigint() - started) / 1e9;
    requests.inc(labels);
    duration.observe(labels, seconds);
    logger.info({ ...labels, status: res.statusCode, duration_ms: seconds * 1000, trace_id: traceId }, 'HTTP request');
  });
  next();
}

module.exports = { observe, registry: client.register, sql, logger };
