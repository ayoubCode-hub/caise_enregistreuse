
import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
    vus: 10,
    duration: '1m',

    thresholds: {
        http_req_failed: ['rate<0.01'],
        http_req_duration: ['p(95)<1000'],
    },
};

export default function () {
    const response = http.get(
        'http://127.0.0.1:8000'
    );

    check(response, {
        'Page accessible': (r) => r.status === 200,
    });

    sleep(1);
}
