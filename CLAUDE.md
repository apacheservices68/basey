# CLAUDE.md — centralize (Yii2 advanced, Zyz CMS)

Owner / author: **Banh Vinh <apacheservices68@gmail.com>**

## Goal
Upgrade this legacy PHP 7 project to the latest stable PHP and keep **frontend, backend, api and console** running. Everything runs in **Docker** (host has no PHP/composer).

## Do NOT scan / read / grep
`vendor/`, `packages/` (the real composer vendor-dir), `node_modules/`, `storage/cache/`, `docker/mysql/vol/`, `tests/_output/`, `_generated/`, `*.tar.gz`. (`.env` is local-only and may be read.)
Use `--glob '!{vendor,packages,node_modules}'`-style excludes with any search. Enforced in [.claude/settings.json](.claude/settings.json) and [.claudeignore](.claudeignore).

## Code style
- Clean, reusable, **object-oriented**, short methods, single responsibility; prefer services/components/traits over procedural helpers.
- Target the latest PHP: strict types, typed properties, return types, constructor promotion, enums, `match`, readonly where it fits.
- Every comment line starts with `# mmddYYYY` (today's date) followed by an **English** explanation. Example:
  `# 12062026 Resolve the parent chain of a category recursively.`
- Keep comments short; explain *why*, not *what*.

## Authorship
- Header/docblock author tag: `@author Banh Vinh <apacheservices68@gmail.com>`.
- Never add Claude/Anthropic as author or co-author, in code or in commits/PRs (no `Co-Authored-By`, no "Generated with" lines). Git identity is set in settings.

## Database rules (owner, 12072026)
- Every integer primary key is `bigPrimaryKey()` (BIGINT); columns that point at it (`*_id`, `parent`, `created_by`, `creator`...) are BIGINT too. `tests/common/unit/SchemaKeysTest` enforces it.
- Add an index for every column used to look rows up (WHERE/JOIN/ORDER), plus composites such as `(slug,status)`. Name them `idx_<table>_<columns>` (unique: `uq_<table>_<columns>`) and drop them in `down()`. Old migrations are never edited; add a new one (`common\components\db\KeyWidener` widens keys and adds missing indexes idempotently).
- `term.slug` is unique per taxonomy (blocks/menus use the term id); feed readers look terms up by taxonomy + slug.

## Page arrangement rule (owner, 12082026)
- Every dynamic article block that can be arranged ("Xếp trang") has TWO data sources: the hand-picked articles when unlocked, otherwise its automatic list (term / priority / latest / another list). Family blocks extend `FamilyDataBlock`. See `docs/xep-trang.md`.

## Frontend / API rule (owner, 12072026)
- The PHP API (`api/`, v1 and v2) is never called directly from a browser. A middle layer sits between them: browser -> Next.js (`web-next/`, route handlers such as `/api/search`, which cache and rate-limit) -> API v2 (internal network only).
- Interactive features (search, "load more") get a route handler in `web-next/`; client components call that, never `api.*`.
- CORS on `v2` is closed and nginx microcaches `/v2/` for 5 s (owner, 12072026). `api.*.localhost` is still reachable from the host for local debugging. Before any production use: make the API reachable only from the compose/internal network and add `limit_req` on `/v2/`.

## Workflow
1. **ON HOLD (owner is planning it; do NOT merge or fetch upstream unless asked)** Merge latest upstream **yii2-starter-kit** (https://github.com/yii2-starter-kit/yii2-starter-kit) into this repo and resolve conflicts. Keep local customisations in `lib/`, `common/`, `zyz_*` packages.
2. Run tests (Codeception) in Docker; backend and frontend must both boot and pass.
3. All tooling (php, composer, node, mysql, redis, rabbitmq) lives in `docker-compose.yml`; never rely on host installs.
4. **Commit per task item** (owner rule, 12072026): when a plan has several items, commit each item as its own commit as soon as it is done (code, migration, test, docs of that item together); never batch items. Commits go to `master` only when the owner asked for it.
5. **Never overwrite the owner's hand-written logic** (owner rule, 12072026): the data/list/feed logic (`common/components/data/*` such as `DbLayer`, `RedisLayer`, the two `PriorBehavior`, `Constant::getTermOrder*`) was designed by the owner. Do not edit it in place. Add a sibling `...V2` method/class (e.g. `getListByTermV2`) next to the V1 one and switch callers explicitly.

## Commands (Docker)
```
cp .env.dist .env                                   # first run only (hosts already point to docker services)
docker compose up -d --build
docker compose exec app composer install            # installs into packages/
docker compose exec app php console/yii migrate/up --interactive=0
docker compose exec app php console/yii app/setup --interactive=0
docker compose exec -u 1000 app composer test      # all suites
```
URLs (add to /etc/hosts or rely on *.localhost): http://yii2-starter-kit.localhost (frontend), http://backend.yii2-starter-kit.localhost, http://api.yii2-starter-kit.localhost. Mail UI (http://localhost:8025) is off: `mailpit` is commented out in `docker-compose.yml`.
Note: composer `vendor-dir` is `packages/`; `vendor/` is only an old archive.

## Status (12062026)
- PHP 8.5 (final choice; 8.6 not needed). Frontend, backend, api, console boot OK.
- Tests: Codeception 5, 6 suites (`common console backend frontend api smoke`), 45+ tests green (fixtures in `tests/common/fixtures/data`, loader trait `tests/common/_support/LoadsFixtures.php`). Run: `docker compose exec -u 1000 app composer test` (creates test DB tables, then runs all).
- Smoke suite hits real HTTP; override with `SMOKE_URL_FRONTEND|BACKEND|API` for other environments.
- Demo seed: `app/setup` generates 6 tiny solid-color PNGs (`console/components/SampleImageGenerator`) then seeds 250 articles.
- Backend login: webmaster/webmaster (admin), manager/manager, user/user.
- The `app` container already runs as uid 1000 (compose `user:`), so files are never root-owned.
- Frontend/backend CSS+JS bundles are built by webpack: `docker compose run --rm -u 1000 -e HOME=/tmp -e NODE_OPTIONS=--openssl-legacy-provider node sh -c 'npm install --legacy-peer-deps && npm run build'` (outputs `*/web/bundle`, gitignored). Without it `/assets/*/style.css|app.js` 404.
- Frontend URLs all need the `.htm` suffix (UrlManager suffix); sitemap rules are suffix-less.
- Disabled until restored: frontend `comment` module (package empty), legacy `Object::` calls (commented with date).
- Backend runs on AdminLTE 4 + yii2-bootstrap5 (12062026): `common/assets/AdminLte.php`, `backend/views/layouts/{base,common}.php`, `backend/widgets/MainSidebarMenu.php`; backend `params.bsVersion=5.x` (kartik). Frontend and templates stay on Bootstrap 4. Legacy `.box`/`.card-deck`/`input-group-append` markup is covered by shims at the end of `backend/web/css/style.less` (rebuild the bundle after editing). The old control sidebar is gone; settings live at `/system/settings/index`.
- Data flow (12062026): frontend reads Redis (`DATA_DRIVER=redis`, feed DB `REDIS_DB_FEED`). Writes go only through RabbitMQ: model behavior -> `FeedPublisher` -> `FeedJob` -> docker service `worker` (supervisord program `feed` = `rmb/listen`, next to `hit` and `hit-flush`; config `docker/supervisor/`) -> `FeedIndexer`. See `docs/data-workflow.md`, `docs/redis-flow.md` (every Redis key; update it when keys change) and `CHANGELOG.md`. Tests use `RecordingQueue` and `DATA_DRIVER=db`.
- Upstream yii2-starter-kit merge is ON HOLD.

## Layout
`api/ backend/ frontend/ console/` PHP apps · `web-next/` Next.js frontend (reads the API v2, see `docs/nextjs-frontend.md`) · `common/` shared · `lib/` custom components and local packages (`lib/external/*`) · `docker/` images/config · `tests/` Codeception.
