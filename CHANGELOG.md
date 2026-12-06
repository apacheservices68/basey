# Changelog

Author: Banh Vinh <apacheservices68@gmail.com>

## 2026-12-06 — Data provider per layout (db / redis / s3 / elasticsearch)

- Each layout picks its provider in Key-Value Storage `layout.<id>.data_provider` (add the key in backend Key-Value Storage), or `.env` `LAYOUT_<ID>_DATA_PROVIDER` as fallback.
  Unset or unknown means `db`. Today only `family` reads through `ArticleSource`; legacy layouts keep `DATA_DRIVER`.
- New read models written by the worker next to Redis, chosen by `FEED_SINKS` (`redis,s3,elasticsearch`):
  `S3Sink`/`S3ArticleSource`, `ElasticSink`/`ElasticArticleSource`, with `FailoverArticleSource` (MySQL while the
  feed is not built or the backend is down). Response header `X-Data-Provider` shows the active provider.
- Compose: services `s3` (adobe/s3mock) and `elasticsearch`, profiles `s3` and `search`.
- `flush` jobs are never retried (a late retry would wipe a rebuilt feed). S3 does not support "most viewed".
- Fixed: S3 lists ignored the "published before now" cut-off (future posts leaked); found by `S3ArticleFeedTest`.
- Tests: `LayoutProviderTest`, `S3ArticleFeedTest`, `ElasticArticleFeedTest`.

## 2026-12-06 — Redis read model fed by RabbitMQ

Frontend data now comes from Redis (`DATA_DRIVER=redis`). Redis is written only by the queue worker.
Full description: [docs/data-workflow.md](docs/data-workflow.md).

### Added
- `common/components/feed/`: `FeedStore` (Redis wrapper), `FeedIndexer` (builds the read model), `FeedJob`
  (RabbitMQ job), `FeedPublisher` (queues jobs after DB commit, de-duplicated).
- `common/behaviors/FeedSyncBehavior` on `Article`, `Term`, `DynamicPage`, `DynamicPageBlock`, `Block`, `App`,
  `KeyStorageItem`: every insert, update and delete queues a job.
- `common/components/data/RedisCacheLayer`: pages, blocks, apps, terms and key storage read from Redis;
  MySQL only while the feed has never been built (`DATA_FEED_FALLBACK`).
- afamily: `ArticleSource` interface with `RedisArticleSource` and `DbArticleSource`; `ArticleFeed` picks one.
- Console `feed/rebuild`, `feed/flush`, `feed/status` (they only enqueue jobs / read).
- Docker service `worker` running `php console/yii rmb/listen`.
- `.env`: `REDIS_DB_FEED` (default 2), `DATA_FEED_FALLBACK`; `DATA_DRIVER` is now `redis`.
- Tests: `RedisArticleFeedTest`, `FeedSyncTest`, `FeedFallbackTest`, `FeedControllerTest`,
  `FeedRabbitMqRoundTripTest`, `RecordingQueue` test double (tests need no broker).

### Changed
- Redis feed lives in its own database (`feedRedis`); values are JSON, lists are sorted sets of ids.
- Queue `rmb` attempts lowered from 3000 to 5; `FeedJob` retries at most 5 times and never retries bad payloads.
- Tests always run with `DATA_DRIVER=db`, prefix `zyztest`, feed Redis DB 15.

### Fixed
- Deleting an article crashed (the old behavior had no `beforeDelete`) and left it in Redis.
- Jobs were pushed before the DB transaction committed.
- Queue handlers were registered again on every save.
- Cache keys depended on `articleMetas[4]` and the category, which broke on articles without them.
- Redis writes were not atomic (now `MULTI/EXEC`).
- Saving an article no longer reads whole lists, writes `zyz_cache` or uploads to S3.
- `DataProvider::init` fell through the `api` case (missing `break`).
- `Taggable`/`Termable` printed `print_r()` output straight into responses.

### Removed
- `WorkerJob`, `CacheableBehavior`. The old `RedisLayer`/`RedisHelper` are no longer used (files kept for now).
- Table `zyz_cache` and S3 mirroring are no longer written.

## 2026-12-06 — Backend on AdminLTE 4 and Bootstrap 5

- Backend uses AdminLTE 4 and `yii2-bootstrap5`; frontend and templates stay on Bootstrap 4.
- Control sidebar replaced by the page `/system/settings/index`.
- Removed AdminLTE 3, `jquery-slimscroll`, `ratelimiter-advanced`, `yii2tech/spreadsheet`, `google/apiclient`;
  `symfony/process` moved to dev.
- Project cleanup (archives, old scripts, Heroku/Travis files, `tests/_legacy`).
- New git repository, new README.
