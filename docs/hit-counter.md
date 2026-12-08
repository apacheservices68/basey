# Hit counter (pixel)

Flow: article page -> `<img src="HIT_URL/image.gif?uid=...">` -> `hit/web/index.php` (no Yii) -> RabbitMQ queue `hit_counter` -> `hit/listen` (program `hit`, service `worker`) -> Redis -> `hit/flush` every 30 min (program `hit-flush`, same service) -> `article.views` + feed refresh.

- **uid** = `{id36}-{exp36}-{sig}`: article id, expiry (minutes) and a 12-char HMAC-SHA256 (`HIT_SECRET`). No IP/device inside, so cached HTML can carry it. `HitToken::issue()` / `parse()`.
- **Endpoint** always answers the same 1x1 gif with `Cache-Control: no-store`. It publishes only when the token is valid AND the request looks like a browser loading an image (`HitGuard`: not a bot/curl UA, `Sec-Fetch-Dest: image` or an image `Accept`, Referer under `HIT_ALLOWED_HOSTS`). The visitor is a hash of ip + user agent + language, never the raw IP. nginx `limit_req` (20 r/s per IP) sits in front.
- **Redis** (database `REDIS_DB_HIT`, default 3): `hit:seen:{article}:{visitor}` (SET NX EX 1800 = one count per visitor per 30 min), `hit:d:{Ymd}` (hits per article per day, kept 40 days; source for week/month rankings), `hit:f:{Ymd}` (already added to `article.views`).
- **Flush** adds only the delta since the last run (idempotent), under a Redis lock, then queues an article feed sync so cards and "most viewed" lists update.
- Commands: `php console/yii hit/status`, `hit/flush [--days=2]`, `hit/listen`, `hit/flush-loop 1800`.
- Production: run `hit/listen` as a service, `hit/flush` from a real cron/scheduler, Redis with AOF/RDB (the day history only lives there), `HIT_TRUST_PROXY=1` behind a load balancer.
- Known limits: a client that forges every browser header and rotates IPs can still inflate counts; the dedupe window and nginx rate limit only bound it.
