EXPLAIN (ANALYZE, BUFFERS)
SELECT count(*), coalesce(sum(amount),0) FROM deals
WHERE stage='won' AND closed_at >= '2026-06-01T00:00:00+03:00'
AND closed_at < '2026-07-01T00:00:00+03:00';
