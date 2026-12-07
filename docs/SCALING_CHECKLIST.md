# Scaling checklist for roughly one million weekly users

The code removes common correctness bottlenecks, but traffic capacity depends on infrastructure, query plans, product hot spots, cache hit rate, and load testing.

## Application

- Run multiple stateless PHP-FPM or Octane application instances behind a load balancer.
- Store sessions, cache, named rate limiters, and unique-job locks in Redis.
- Use CDN/object storage for product images and static assets.
- Enable OPcache and production Composer autoload optimization.

## Database

- Use a managed MySQL/PostgreSQL primary with tested backups and point-in-time recovery.
- Add read replicas for catalog/admin reporting; checkout and immediate post-write reads must use the writer or a sticky connection.
- Monitor slow queries and verify the included indexes using real production query plans.
- Keep the checkout transaction free of HTTP calls.
- Consider inventory reservation/queueing for extremely hot limited-stock SKUs.

## Queue

- Use Redis, SQS, or another durable queue for SMS/email, courier booking, analytics, and search indexing.
- Separate queues by workload and define retry/backoff/dead-letter behavior.
- Make every external side effect idempotent at the provider boundary.

## Payments and couriers

- Add adapter interfaces and webhook inbox tables before enabling mobile gateways.
- Verify webhook signatures and provider transaction IDs server-to-server.
- Do not mark an order paid from browser return parameters.
- Reconcile payment/courier states on a schedule.

## Operations

- Load-test checkout with realistic hot-product contention and retry behavior.
- Track p95/p99 latency, lock wait time, deadlocks, queue lag, payment errors, and stock inconsistencies.
- Alert on database connection saturation and queue backlog.
- Archive or partition append-only audit tables only after measuring growth and query needs.
