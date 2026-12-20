-- Run only in a new disposable database.
DO $$ BEGIN
 IF current_database() <> 'crm_perf' OR EXISTS (SELECT FROM clients) THEN
   RAISE EXCEPTION 'Expected an empty crm_perf';
 END IF;
END $$;
INSERT INTO clients(company,name,email)
SELECT 'Бюро '||i, 'Менеджер '||i, 'client'||i||'@example.org' FROM generate_series(1,10000) i;
INSERT INTO deals(client_id,manager_id,title,amount,stage,closed_at)
SELECT 1+(i%10000), 1+(i%2), 'Заказ '||i, 1000+i%100000,
 CASE WHEN i%5=0 THEN 'lost' WHEN i%5=1 THEN 'new' ELSE 'won' END,
 CASE WHEN i%5<>1 THEN timestamptz '2024-01-01 00:00+03'+ (i%1096)*interval '1 day' END
FROM generate_series(1,1000000) i;
VACUUM ANALYZE deals;
