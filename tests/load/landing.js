import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '5s', target: 20 },  // Ramp-up to 20 VUs
    { duration: '10s', target: 40 }, // Hold at 40 VUs
    { duration: '5s', target: 0 },   // Ramp-down
  ],
  thresholds: {
    http_req_duration: ['p(95)<300'], // 95% of requests must complete below 300ms
    http_req_failed: ['rate<0.01'],    // Error rate must be less than 1%
  },
};

const BASE_URL = __ENV.BASE_URL || 'http://127.0.0.1';
const HOST_HEADER = __ENV.HOST_HEADER || 'a2-topup.test';

export default function () {
  const params = {
    headers: {
      'Host': HOST_HEADER,
      'User-Agent': 'k6-load-test/1.0',
    },
  };

  const res = http.get(`${BASE_URL}/`, params);

  check(res, {
    'landing page status is 200': (r) => r.status === 200,
    'contains brand title': (r) => r.body && r.body.includes('A2'),
  });

  sleep(0.5);
}

