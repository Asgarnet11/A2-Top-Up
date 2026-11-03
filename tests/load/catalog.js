import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '5s', target: 20 },
    { duration: '10s', target: 40 },
    { duration: '5s', target: 0 },
  ],
  thresholds: {
    http_req_duration: ['p(95)<350'],
    http_req_failed: ['rate<0.01'],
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

  // 1. Browse All Games Catalog
  const resCatalog = http.get(`${BASE_URL}/game`, params);
  check(resCatalog, {
    'catalog status is 200': (r) => r.status === 200,
    'contains games catalog': (r) => r.body && r.body.includes('Katalog Game'),
  });

  sleep(0.3);

  // 2. View Product Detail (Mobile Legends)
  const resDetail = http.get(`${BASE_URL}/game/mobile-legends`, params);
  check(resDetail, {
    'game detail status is 200': (r) => r.status === 200,
    'contains game title': (r) => r.body && r.body.includes('Mobile Legends'),
  });

  sleep(0.5);
}

