import http from 'k6/http';
import { check } from 'k6';

export const options = {
  vus: 1, iterations: 60,
  summaryTrendStats: ['avg', 'med', 'p(95)', 'p(99)'],
  thresholds: {http_req_duration:['p(95)<400'],http_req_failed:['rate<0.01'],checks:['rate==1']},
};
export default function () {
  const res = http.get('http://anna:perf@crm-perf:8000/api/sales?from=2026-06-01&to=2026-06-30');
  check(res, {'correct report': r => r.status === 200 && r.json('count') === 16416 && r.json('total') === 837459768});
}
export function handleSummary({metrics}) {
  const t = metrics.http_req_duration.values;
  const row = [__ENV.RUN,metrics.http_reqs.values.count,metrics.http_reqs.values.rate,t.avg,t.med,t['p(95)'],t['p(99)'],metrics.http_req_failed.values.rate,metrics.checks.values.rate];
  return {stdout:row.join(',')+'\n'};
}
