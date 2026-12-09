# Changelog

Author: Banh Vinh <apacheservices68@gmail.com>

## 2026-12-09 — Resizer configuration
- Sizes live in `docker/resizer/sizes.yml`; optional settings in `docker/resizer/.env` (template `.env.dist`). See `docs/image-resize.md`.

## 2026-12-09 — afamily follows the page-block design
- `template/desktop/family/services/` is gone. Each block reads its own data through `z()->dbHelper->...V2()` and renders `<id>_block_output.php`.
- New V2 reads: `common/components/data/ArticleReadV2` (MySQL), `RedisArticleReadV2` (Redis, through `FeedReader`). V1 methods are untouched.
- The source follows `DATA_DRIVER`. `layout.family.data_provider` now only controls the MySQL lock; the S3 and Elasticsearch readers are removed.

## 2026-12-08 — Feed: lanes, batched rebuild, tags and weekly lists
Summary with diagrams: `docs/feed-nang-cap-08122026.md`. 
- Fix: a term turned off and on again (or moved to another taxonomy) kept empty or wrong article lists.
- Key names live in `FeedKey`. Priority lists are now one per level (`p1:`, `p2:`, `p3:`).
- Three queues by urgency (`rmb`, `rmbLayout`, `rmbBulk`) with a per-entity lock; the worker runs `feed`, `feed-layout`, `feed-bulk`.
- `feed/rebuild` runs in self-chaining batches; `--kinds=<kind> --ids=<list>` rebuilds single entities in the urgent lane.
- Optional cache revalidation of `web-next` (`NEXT_REVALIDATE_URL`, `NEXT_REVALIDATE_SECRET`).
- Fix: parent and child terms are rewritten when a term changes; a slug shared by two taxonomies resolves predictably.
- "Most viewed" ranks by the last 7 days, then all-time (`v7:` lists, rebuilt by `hit-flush`).
- Article lists by tag: `GET /v2/articles?tag=<slug>`.

**Upgrade:** `docker compose restart worker` (or update your own `SUPERVISOR_CONF` copy with the two new programs), then `feed/rebuild` once (moves the old `p:` keys, builds tags and weekly lists).

## 2026-12-08 — On-the-fly image resize
- Service `resizer` (local image `onthefly:latest`, built from its own repository) behind `/source/.../i/<size>/<file>` on the storage domain, cached in `storage/thumbs`. Sizes: `docs/image-resize.md`.

## 2026-12-08 — Xếp trang (hand-made article placement)
- New screen **Page builder → Xếp trang**: pick a layout and page, unlock a block on the scaled live preview, drag articles into its positions, save and publish. User guide: `docs/xep-trang.md`.
- Table `page_arrangement`, feed kind `arrangement`, Redis keys `arr:{page}:{block}[:{nb}]`; `family_hero` and `family_list` read them. Run `migrate/up` and restart the worker.
- Hit counter fix: about one token in six was rejected when its signature contained `-`.
- S3 and Elasticsearch feed tests are commented out while those services are off.

## 2026-12-08 — One `worker` service under supervisord
- Feed queue renamed `test_queue` -> `feed_queue`: set `QUEUE_NAME` in `.env`, then `docker compose up -d --force-recreate app worker` and `docker compose restart nginx`. Delete the old queue afterwards (`docker compose exec rabbitmq rabbitmqctl delete_queue -p media_hub test_queue`): it stays bound to the exchange and keeps receiving a copy of every job.
- `mailpit` is commented out too; sending mail fails until it is uncommented.
- Unused services `s3` and `elasticsearch` are commented out in `docker-compose.yml`; `.env.dist` now has `FEED_SINKS=redis`.
- Services `hit-worker` and `hit-flush` are gone; `worker` runs `feed`, `hit` and `hit-flush` as supervisord programs (sample `docker/supervisor/supervisord.conf.dist` mounted at `/etc/supervisord.conf`, override with `SUPERVISOR_CONF`). Rebuild with `docker compose up -d --build --remove-orphans`.

## 2026-12-07 — Resource tool rebuilt (backend/modules/resource)

### Cleanup (2026-12-07)
- Unused theme assets (`desktop/{ttcv2s,ttcv2,ttr,tl,ttc}`, `mobile/{ttcv2,ttc}`) packed into `asset/archive/asset-unused-themes.tar.xz` (git-ignored) and removed; see `docs/archived-assets.md`.
- Removed the duplicate `lib/components/editor/froalar/wysiwyg` (the asset uses `lib/external/wysiwyg`) and the unused `backend/web/js/clean/js/genk.js`.

### Daily Nails site (2026-12-07)
- New site `dailynail` (rawhtml layout, 10 pages, blocks split per section) built from a rebranded static theme; images registered in the Resource tool as jpg and served as webp. Console `dailynail/register-images|seed`, build scripts in `docs/dailynail-site/`, notes in `docs/dailynail-site.md`.
- Own 404 page (header/footer kept, large gradient 404, blue/orange palette), centred header logo on mobile, social links and business hours from the owner's Facebook/Yelp pages.
- Raw HTML blocks accept `{{env:PUBLIC_*}}` placeholders; nginx serves `/dailynail/` assets with CORS.

### Hit counter (2026-12-07)
- New pixel counter: `common/components/hit/*`, endpoint `hit/web/index.php` (domain `dt.*`), console `hit/listen|flush|flush-loop|status`, docker services `hit-worker` and `hit-flush`, Redis database `REDIS_DB_HIT`. Details in `docs/hit-counter.md`.
- afamily article page carries the pixel and shows the view count.

### Article built-in and afamily priority (2026-12-07)
- Article: `content` is the editor HTML, `body` plain text and `content_filtered` are derived on save; category/filekit optional; SEO fields; thumbnail from the Resource tool (see `docs/article-builtin.md`, `docs/backlog.md`).
- afamily hero block: new param `lead` (`priority` default / `latest`); the big story is the newest article with priority 1, then 2 and 3, padded with the latest. Redis gets `_priority` in cards and `p:t:{term}` / `p:x:{taxonomy}` lists (only db and redis providers; s3/elasticsearch fall back to latest).
- Migration `m261207_120000_afamily_priority`: priorities for the afamily demo articles and `lead=priority` on the hero block.
- Removed the 250 faker demo articles (ids 1-250, no author name) and their term/meta/tag/attachment links; afamily articles (210) remain.

See `docs/resource-tool.md`.

- Fixed: `/rs/resource/create` returned 500 (missing `2amigos/yii2-file-upload-widget`, wrong `@old-bower` alias); the old
  uploader returned JSON with a HeadersAlreadySent trace appended; the editor button never appeared because the article
  form script died on `.tab()` (no jQuery plugin in Bootstrap 5) and its crop dialog was broken.
- Security: content-based file checks (extension whitelist + finfo), random file names, per-type size limits aligned with
  nginx/PHP, POST+CSRF delete that also removes the file (was GET and left the file), owner/administrator check,
  nginx storage domain no longer executes PHP under `/source/`. `storage/web/index.php` (glide) fixed.
- New UI: drag & drop, paste, progress, search/filter, infinite scroll, alt text, duplicate detection (sha1), EXIF stripping,
  server-side crop/rotate saved as a new file, glide sizes and WebP. Froala "Thư viện" button inserts through postMessage.
- Removed: old widgets/views (`components/`, `views/v1`), `Constant` (ttnew/ttct/tvo aliases, swf/flv/wmv/avi…),
  `ResourceBehavior`, `ResourceSearch`, module copy of the table migration, unused `.env` keys.
- Migration `m261207_100000_resource_meta` adds `alt`, `hash`, `size`, `width`, `height` to `zyz_resource`.
- Backend sidebar: new "Resources" link.
- Articles keep resource files as domain-free paths flagged `alt_source_from="rs"` (`ResourceUrlCodec`, `ResourceUrlBehavior`);
  the editor, `family_article` block, frontend article views and the API expand them with the current `RESOURCE_URL`.
- Fixed: saving an article from the backend form threw `UnknownPropertyException` for `Article::priority`. Priority (0 none,
  1 top story, 2, 3) is stored in `article_meta` (key `priority`): `Article` now accepts it on assignment and upserts it after save.
- Fixed: saving an article with no terms chosen crashed in `Termable` (`foreach` over the "" the empty multi-select posts).

## 2026-12-06 — Data provider per layout (db / redis / s3 / elasticsearch)

- Feed-only pages: when a domain's layout provider is not `db`, `DataPlaneGuard` replaces `db` with `LockedConnection`
  (any MySQL access fails and shows the 404 page). `FeedKeyStorage` serves frontend settings from Redis (`ks:*`) when
  `DATA_DRIVER=redis`, and `FeedArticle`/`FeedTerm` skip the table-schema queries. afamily pages now run 0 MySQL queries.
- Frontend error handling: `common/components/error/SwitchableErrorHandler` reads Key-Value Storage `frontend.debug`.
  `0` (or unset) = every error, including a failing Redis/S3/Elasticsearch provider, shows the standalone 404 page;
  `1` = full debug page, 404 page off. Editable in backend Settings.
- Each layout picks its provider in Key-Value Storage `layout.<id>.data_provider` (add the key in backend Key-Value Storage), or `.env` `LAYOUT_<ID>_DATA_PROVIDER` as fallback.
  Unset or unknown means `db`. Today only `family` reads through `ArticleSource`; legacy layouts keep `DATA_DRIVER`.
- New read models written by the worker next to Redis, chosen by `FEED_SINKS` (`redis,s3,elasticsearch`):
  `S3Sink`/`S3ArticleSource`, `ElasticSink`/`ElasticArticleSource`, with no failover: the chosen provider is the only source. Response header `X-Data-Provider` shows the active provider.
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
  no MySQL fallback, a missing key is empty data.
- afamily: `ArticleSource` interface with `RedisArticleSource` and `DbArticleSource`; `ArticleFeed` picks one.
- Console `feed/rebuild`, `feed/flush`, `feed/status` (they only enqueue jobs / read).
- Docker service `worker` running `php console/yii rmb/listen`.
- `.env`: `REDIS_DB_FEED` (default 2); `DATA_DRIVER` is now `redis`.
- Tests: `RedisArticleFeedTest`, `FeedSyncTest`, `FeedControllerTest`,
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
