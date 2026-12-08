# Basey (Zyz CMS)

Multi-app CMS on **Yii2 advanced** with a drag-and-drop **page builder**. One codebase serves several
sites (apps) chosen by domain. PHP 8.5, everything runs in Docker.

- **frontend** public sites, rendered from page-builder templates (`template/`, `asset/`)
- **backend** admin panel on AdminLTE 4 + Bootstrap 5 (`yii2-bootstrap5`)
- **api** REST API (Swagger docs at `/site/docs`)
- **console** migrations, seeders, queue workers

## Quick start

```bash
cp .env.dist .env
docker compose up -d --build
docker compose exec app composer install              # installs into packages/
docker compose exec app php console/yii migrate/up --interactive=0
docker compose exec app php console/yii app/setup --interactive=0
docker compose run --rm -u 1000 -e HOME=/tmp -e NODE_OPTIONS=--openssl-legacy-provider node \
  sh -c 'npm install --legacy-peer-deps && npm run build'   # backend/frontend CSS+JS bundles
```

| What | URL |
|---|---|
| Frontend | http://yii2-starter-kit.localhost (pages end with `.htm`) |
| Backend | http://backend.yii2-starter-kit.localhost (webmaster/webmaster, manager/manager, user/user) |
| API docs | http://api.yii2-starter-kit.localhost/site/docs |
| Mail UI | http://localhost:8025 (off: uncomment `mailpit` in `docker-compose.yml`) |
| RabbitMQ | http://localhost:15672 |

Optional demo site (afamily-style news portal with ~210 sample articles):

```bash
docker compose exec app php console/yii family/seed
# http://afamily.yii2-starter-kit.localhost
```

## Data flow

Frontend data is read from Redis. Saving a model queues a job on RabbitMQ, the `worker` service
(supervisord running `rmb/listen`, `rmb-layout/listen`, `rmb-bulk/listen`, `hit/listen` and `hit/flush-loop`) rebuilds the Redis entry. After a bulk import run
`docker compose exec app php console/yii feed/rebuild`. Details: `docs/data-workflow.md`; Redis keys: `docs/redis-flow.md`.
Hand-picking the articles of a page: `docs/xep-trang.md`.

## Sites and domains

A domain maps to an app slug in the `zyz_app` table (managed in backend: **Page builder → Apps**).
`APP_CONFIG_DEFAULT` in `.env` is the fallback when the DB has no match.
Each app picks a layout from `template/desktop/<layout>/` and pages are built from blocks in the backend.

## Tests

```bash
docker compose exec -u 1000 app composer test
```

Codeception 5: `common console backend frontend api smoke`. The smoke suite makes real HTTP calls
(override with `SMOKE_URL_FRONTEND|BACKEND|API|AFAMILY`).

## Layout

```
api/ backend/ frontend/ console/   applications
common/                            shared models, components, config
lib/                               custom components and local packages (lib/external)
template/  asset/                  page-builder layouts and their static files
docker/                            nginx, php, mysql config
docs/                              guides (see below)
tests/                             Codeception suites
```

Composer `vendor-dir` is `packages/`.

## Docs

- `docs/huong-dan-tao-trang-web.md` create a new site step by step (Vietnamese)
- `docs/afamily.MD` how the demo site was built
- `docs/data-workflow.md` MySQL → RabbitMQ → worker → Redis data flow (Vietnamese)
- `docs/feed-nang-cap-08122026.md` feed upgrade of 12/08/2026 with diagrams (Vietnamese)
- `CHANGELOG.md` notable changes
- `docs/database-erd.md` database diagram
- `docs/testing.md`, `docs/console.md`, `docs/components.md`

Based on [yii2-starter-kit](https://github.com/yii2-starter-kit/yii2-starter-kit). See `LICENSE.md`.

Author: Banh Vinh <apacheservices68@gmail.com>
