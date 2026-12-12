import http from 'k6/http';
import { check } from 'k6';

export const options = {
  scenarios: {
    node: {
      executor: 'constant-arrival-rate',
      rate: 100,
      timeUnit: '1s',
      duration: '2m',
      preAllocatedVUs: 30,
      maxVUs: 150,
    },
  },
  thresholds: { checks: ['rate>0.99'], dropped_iterations: ['count==0'] },
};

export default function () {
  check(http.get(`${__ENV.NODE_URL || 'http://localhost:8082'}/api/products`), {
    'HTTP 200': response => response.status === 200,
  });
}
