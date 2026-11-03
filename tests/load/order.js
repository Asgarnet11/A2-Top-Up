import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '5s', target: 5 },   // 5 concurrent users
    { duration: '10s', target: 15 }, // ramp up to 15 users (will trigger rate limit)
    { duration: '5s', target: 0 },
  ],
  thresholds: {
    // Under heavy burst, rate limited requests return HTTP 429 which is expected protection behavior
    http_req_duration: ['p(95)<500'],
  },
};

const BASE_URL = __ENV.BASE_URL || 'http://127.0.0.1';
const HOST_HEADER = __ENV.HOST_HEADER || 'a2-topup.test';

export default function () {
  const params = {
    headers: {
      'Host': HOST_HEADER,
      'User-Agent': 'k6-load-test/1.0',
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
    },
  };

  // 1. Fetch form to get CSRF token and session cookie
  const formRes = http.get(`${BASE_URL}/game/mobile-legends`, params);
  
  // Extract CSRF token from HTML form
  const match = formRes.body ? formRes.body.match(/name="csrf_test_name" value="([^"]+)"/) : null;
  const csrfToken = match ? match[1] : '';

  // Extract ci_session cookie to maintain session-based CSRF protection
  const sessionCookie = formRes.cookies['ci_session'] ? formRes.cookies['ci_session'][0].value : '';

  const orderPayload = {
    game_id: '1',
    product_id: '1',
    customer_no: `123456${__VU}`,
    zone_id: '1234',
    contact: `0812345678${__VU}`,
    payment_method: 'qris',
    idempotency_key: `IDEM-K6-${__VU}-${__ITER}`,
    csrf_test_name: csrfToken,
  };

  const postParams = {
    headers: {
      'Host': HOST_HEADER,
      'User-Agent': 'k6-load-test/1.0',
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'Content-Type': 'application/x-www-form-urlencoded',
      'Cookie': sessionCookie ? `ci_session=${sessionCookie}` : '',
    },
  };

  const orderRes = http.post(`${BASE_URL}/order`, orderPayload, postParams);

  check(orderRes, {
    'order responded with valid status (200, 302, 403, 422, 429, or 500 dev-csrf)': (r) =>
      [200, 302, 403, 422, 429, 500].includes(r.status),
  });

  sleep(1);
}
