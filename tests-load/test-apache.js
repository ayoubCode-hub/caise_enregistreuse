
import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  vus: 10,
  duration: '60s',
};

export default function () {
  const response = http.get('http://localhost/', {
    timeout: '10s',
  });

  const success = check(response, {
    'Page accessible': (r) => r.status === 200,
  });

  if (!success) {
    console.log(JSON.stringify({
      status: response.status,
      error: response.error,
      error_code: response.error_code,
      url: response.url,
    }));
  }

  sleep(1);
}
