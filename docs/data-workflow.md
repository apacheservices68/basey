# Workflow dữ liệu: MySQL → RabbitMQ → Worker → Redis → Frontend

Cập nhật 08/12/2026. Tác giả: Banh Vinh <apacheservices68@gmail.com>

Dữ liệu hiển thị ngoài frontend (bài viết, term, page, block, danh sách app/domain, key storage) được đọc từ
**Redis** (`DATA_DRIVER=redis`). Redis chỉ được **ghi bởi worker**, worker nhận lệnh qua **RabbitMQ**.
Không có request web hay lệnh console nào ghi Redis trực tiếp.

## 1. Sơ đồ

```
 Backend / API (biên tập viên)               Console: import, seeder, hit-flush, feed/rebuild
        │ lưu / sửa / xóa Article, Term, Page, Block, Menu, App, KeyStorageItem
        ▼
 FeedSyncBehavior ─► FeedPublisher::push(kind, id)          chờ COMMIT, gộp trùng (kind,id)
        │ FeedLane chọn queue
        ├── rmb        bài                        ─► tiến trình feed
        ├── rmbLayout  page, block, term, menu…   ─► tiến trình feed-layout
        └── rmbBulk    mọi job từ console         ─► tiến trình feed-bulk
                       feed/rebuild ─► RebuildBatchJob ─► 500 job + bước kế ─► …
        ▼
 FeedJob  – khóa kind:id (FeedLock)
        ▼
 FeedIndexer::sync  – đọc lại từ MySQL, ghi Redis DB 2 trong MULTI/EXEC, tên key từ FeedKey
        │   term bị tắt / bật lại / đổi taxonomy ─► đẩy thêm job article (làn bulk)
        ├─► Redis feed (DATA_PREFIX:feed:*)
        │        ├─ RedisCacheLayer: page, block, apps, term, key storage
        │        ├─ RedisArticleSource: bài của site afamily
        │        └─ FeedReader: API v2 (Next đọc qua đây)
        ├─► sink phụ theo FEED_SINKS (S3, Elasticsearch)
        └─► web-next POST /api/revalidate: xóa cache theo tag (mục 2.2)
```

## 2. Các loại job (kind)

> Ý nghĩa từng key Redis, cách đọc tên key và ví dụ lệnh: **`docs/redis-flow.md`**.
> Tổng kết đợt nâng cấp 08/12/2026: **`docs/feed-nang-cap-08122026.md`**.

| kind | id | Redis key được ghi |
|---|---|---|
| `article` | id bài | `art:{id}` (đủ trường), `card:{id}` (rút gọn cho danh sách), `artslug` (hash slug→id), zset `l:t:{term}` / `l:x:{taxonomy}` (điểm = published_at), `v:t:{term}` / `v:x:{taxonomy}` (điểm = views), `p1..p3:{t|x}:{id}` (nấc nổi bật của bài), `tp{nấc}:t:{term}` (nấc trong term), set `m:{id}` (các list bài đang thuộc về) |
| `term` | id term | `term:{id}`, `termslug:{taxonomy}:{slug}`, `termslug:{slug}` (dạng cũ), `termfull:{id}`, `termfullslug:{slug}` (có children và chuỗi parent). Term bị tắt, bật lại hoặc đổi taxonomy thì đẩy thêm job `article` cho các bài của nó |
| `page` | id page | `page:{id}`, `pageslug:{slug}`, `pageblocks:{id}` (vị trí block). Đổi vị trí block cũng dựng lại page. Ghi thêm file `storage/feed/404.html` (xem mục 10) |
| `block` | id block | `block:{id}`. Ghi thêm file `storage/feed/404.html` (xem mục 10) |
| `arrangement` | `{page}-{block}` | `arr:{page}:{block}` và `arr:{page}:{block}:{nb}` (xếp trang) |
| `menu` | key menu | `menu:{key}` (items của widget menu, đọc bởi `FeedMenu`) |
| `apps` | 0 | `apps` (bảng domain → app slug, từ `AppRegistry`) |
| `key` | tên key | `ks:{key}`. Riêng `frontend.debug` ghi thêm file `storage/feed/debug.flag` (xem mục 10) |
| `tag` | id tag | `tag:{id}`, `tagslug:{slug}`; tag bị xóa thì xóa cả `l:g:{id}` |
| `trending` | 0 | `v7:{t|x}:{id}`: xem nhiều 7 ngày, tính từ `hit:d:{Ymd}`. `hit-flush` đẩy job này |
| `flush` | 0 | xóa mọi key của prefix feed (dùng SCAN, không dùng KEYS) |

Mọi `sync*` đều idempotent (tính lại cả thực thể), nên job chạy lại hay chạy trùng không gây hại.
Bài xóa, chưa xuất bản hay hết hạn sẽ bị gỡ khỏi mọi list nhờ set `m:{id}`.
Bài có `published_at` trong tương lai vẫn nằm trong list, được lọc lúc đọc (`score < now`).

### 2.1 Ba làn (queue)

| Làn (component) | Queue | Job | Tiến trình |
|---|---|---|---|
| `rmb` | `QUEUE_NAME` | `article` do biên tập viên lưu | `feed` (`rmb/listen`) |
| `rmbLayout` | `QUEUE_NAME_layout` | `page`, `block`, `term`, `menu`, `key`, `apps`, `arrangement` | `feed-layout` (`rmb-layout/listen`) |
| `rmbBulk` | `QUEUE_NAME_bulk` | `feed/rebuild`, `flush`, mọi job do tiến trình console đẩy (import, seeder, `hit-flush`, job bài do worker sinh ra khi term đổi) | `feed-bulk` (`rmb-bulk/listen`) |

- Chọn làn ở `common/components/feed/FeedLane.php`. Console vào làn bulk nhờ `params['feed.bulk']` trong `console/config/console.php`.
- Hai làn có thể cùng xử lý một bài, nên `FeedJob` giữ khóa `<DATA_PREFIX>:lock:{kind}:{id}` trong lúc chạy. Bận quá 30 giây thì job được thử lại.
- `feed-bulk` giữ `numprocs=1`: `flush` phải xong trước khi các job rebuild chạy.

### 2.2 Xóa cache của web-next

Ghi Redis xong, worker gửi `POST /api/revalidate` cho Next với các tag đã cũ (`common/components/feed/CacheTags.php`,
phải trùng tag trong `web-next/src/lib/api.ts`):

| kind | tag |
|---|---|
| `article` | `article:{slug}`, `articles:{"term":id}`, `articles:{"taxonomy":id}` (cả chỗ cũ và mới) |
| `term` | `term:{id}`, `termslug:{taxonomy}:{slug}` |
| `page`, `block` | `page:{app hoặc host}:{slug}` của page đó, hoặc các page chứa block |
| `menu` | `menu:{key}` |

- Bật bằng `NEXT_REVALIDATE_URL` và `NEXT_REVALIDATE_SECRET` trong `.env`, rồi `docker compose up -d worker`
  (và dựng lại `web-next` để nó nhận cùng secret). Để trống là tắt.
- Chỉ là cố gắng tốt nhất: gọi lỗi thì ghi log, ngừng gọi 30 giây, job vẫn thành công.
- nginx cache `/v2/` 5 giây, nên Next có thể lấy phải bản cũ nếu URL đó vừa được gọi trong 5 giây trước.

## 3. Cách đọc

- `RedisCacheLayer` (`common/components/data/RedisCacheLayer.php`) kế thừa `DbLayer`, chỉ ghi đè các hàm
  frontend thật sự dùng: `getPageDetail`, `getBlockDetail`, `getPageBlocks`, `getApps`, `getTermDetail`,
  `getKeyStorageItem`. Các hàm cũ còn lại vẫn đọc MySQL như trước.
- `ArticleFeed` (afamily) chọn nguồn theo `layout.family.data_provider` (mục 9): `RedisArticleSource`, `DbArticleSource`...
  (trong `template/desktop/family/services/`, chung interface `ArticleSource`).
- `FeedReader` (`common/components/feed/`) là bản đọc dùng chung cho API v2.
- **Không có dự phòng:** provider nào được chọn thì chỉ đọc provider đó. Thiếu dữ liệu thì hiển thị rỗng, không đọc MySQL.

## 4. Vận hành

```bash
docker compose up -d                                   # gồm service `worker` (tự restart)
docker compose logs -f worker                          # xem job chạy
docker compose exec app php console/yii feed/rebuild   # xếp job dựng lại TẤT CẢ (hoặc --kinds=article,page)
docker compose exec app php console/yii feed/rebuild --kinds=article --ids=12,15   # chỉ vài thực thể, vào làn gấp
docker compose exec app php console/yii feed/flush     # xếp job xóa feed (sau đó chạy rebuild)
docker compose exec app php console/yii feed/status    # đếm key hiện có trong Redis
```

- `feed/rebuild` và `feed/flush` **chỉ đẩy job vào RabbitMQ**, worker mới là bên ghi.
- `feed/rebuild` chỉ đẩy **một** `RebuildBatchJob`. Worker bulk lấy 500 id kế tiếp (`id > id cuối`), đẩy 500 job rồi tự đẩy bước sau,
  nên queue chỉ chứa khoảng một lô và worker khởi động lại thì chạy tiếp từ lô đang dở.
- Sau khi import hàng loạt hoặc `deleteAll()` (không phát sự kiện model) thì chạy `feed/rebuild`.
- Seeder afamily (`family/seed`) lưu bài bằng model nên tự sinh job; có thể chạy thêm `feed/rebuild`.
- Quản lý RabbitMQ: http://localhost:15672 (user/mật khẩu trong `docker-compose.yml`), vhost `media_hub`.
- Tốc độ tham khảo: khoảng 30 job/giây trên một worker. 614 job (toàn bộ dữ liệu dev) xong trong vài chục giây.
  Chạy nhiều consumer: tăng `numprocs` của `[program:feed]` hoặc `[program:feed-layout]` trong file cấu hình supervisor rồi `docker compose restart worker`.
- Service `worker` chạy `supervisord` với 5 tiến trình: `feed`, `feed-layout`, `feed-bulk` (mục 2.1), `hit` (queue `HIT_QUEUE`), `hit-flush` (không dùng queue).
  Xem trạng thái: `docker compose exec worker supervisorctl status`.
  Khởi động lại một tiến trình (ví dụ sau khi sửa code): `docker compose exec worker supervisorctl restart feed:*`.
- Cấu hình mẫu: `docker/supervisor/supervisord.conf.dist`, được map vào `/etc/supervisord.conf` trong container. Muốn sửa riêng trên máy:
  `cp docker/supervisor/supervisord.conf.dist docker/supervisor/supervisord.conf`, thêm `SUPERVISOR_CONF=./docker/supervisor/supervisord.conf`
  vào `.env`, rồi `docker compose up -d worker`.
- Tiến trình lỗi liên tục sẽ ở trạng thái `FATAL` trong khi container vẫn `Up`, nên kiểm tra bằng `supervisorctl status`.
- Đổi `.env` (ví dụ `DATA_DRIVER`) xong phải `docker compose up -d app worker` để container nhận biến mới.

## 5. Cấu hình `.env`

| Biến | Tác dụng |
|---|---|
| `DATA_DRIVER` | `redis` (mặc định mới) hoặc `db` (đọc MySQL, không cần worker) |
| `DATA_PREFIX` | Tiền tố key Redis |
| `REDIS_DB_FEED` | Redis DB riêng cho feed (mặc định 2). FLUSH không đụng dữ liệu khác |
| `QUEUE_*` | Kết nối RabbitMQ |

## 6. Test

| File | Nội dung |
|---|---|
| `tests/common/unit/RedisArticleFeedTest.php` | Chạy lại toàn bộ test của `ArticleFeedTest` nhưng đọc từ Redis (cùng một hợp đồng với MySQL) |
| `tests/common/unit/FeedSyncTest.php` | Lưu/xóa bài sinh đúng 1 job; job chờ commit, bỏ khi rollback; indexer (đổi term, gỡ bài, bài thiếu meta, idempotent); `RedisCacheLayer` đọc apps/term/key storage |
| `tests/common/unit/FeedControllerTest.php` | `feed/rebuild`, `feed/flush` chỉ xếp job; `--ids` vào làn gấp |
| `tests/common/unit/FeedLaneTest.php` | Job vào đúng làn; khóa theo thực thể |
| `tests/common/unit/FeedRebuildBatchTest.php` | Chuỗi lô đi hết mọi id đúng một lần, queue không phình |
| `tests/common/unit/FeedRevalidateTest.php` | Tag gửi cho web-next; Next lỗi không làm hỏng job |
| `tests/common/unit/TermReactivationFeedTest.php` | Tắt rồi bật lại term, đổi taxonomy: danh sách vẫn đúng |
| `tests/common/unit/TermFamilyFeedTest.php` | Term cha được ghi lại khi con đổi; slug trùng giữa các taxonomy |
| `tests/common/unit/TrendingFeedTest.php` | Danh sách xem nhiều 7 ngày |
| `tests/common/unit/TagFeedTest.php` | Danh sách theo tag, tra tag theo slug |
| `tests/common/unit/StaticMirrorTest.php` | File mirror 404 và `debug.flag`, đọc lại đúng giá trị |
| `tests/common/unit/FeedRabbitMqRoundTripTest.php` | Vòng đi thật: job qua RabbitMQ → consumer → Redis (bỏ qua nếu không có RabbitMQ) |

Trong test, `rmb`, `rmbLayout`, `rmbBulk` là `RecordingQueue` (`tests/common/_support/`, ghi job trong bộ nhớ, không cần broker),
`feedRedis` dùng DB 15 và prefix `zyztest`, `DATA_DRIVER=db`.

## 7. Những lỗi của workflow cũ đã sửa

| Lỗi cũ | Cách xử lý |
|---|---|
| Xóa bài lỗi (thiếu `beforeDelete`) | `FeedSyncBehavior` nghe cả delete; job thấy bài mất thì gỡ khỏi Redis |
| Push job trước khi commit | `FeedPublisher` chờ `EVENT_COMMIT_TRANSACTION` |
| Handler đăng ký lại mỗi lần lưu | Bỏ `rmb->on()` trong `afterSave` |
| `getKeys()` phụ thuộc meta/category | Tính key từ bảng `article_term` |
| `attempts=3000`, chỉ bắt `ErrorException` | Tối đa 5 lần, lỗi dữ liệu không retry |
| Ghi Redis không atomic | `MULTI/EXEC` |
| Mỗi lần lưu đọc cả list, ghi `zyz_cache`, S3 | Chỉ `ZADD` một id. `zyz_cache` và S3 không còn được ghi |
| Chi tiết bài nằm trong FileCache | Nằm trong Redis |
| Hai client Redis | Dùng `yii\redis\Connection` (`feedRedis`) |
| `DataProvider::init` thiếu `break`, `servers.redis` bị comment | Sửa; `redis` dùng `RedisCacheLayer` |
| `print_r()` in thẳng vào response trong `Taggable`/`Termable` | Dùng `print_r($x, true)` |

Phần cũ không còn dùng: `RedisLayer`, `RedisHelper`, `WorkerJob` (đã xóa), `CacheableBehavior` (đã xóa), bảng
`zyz_cache` và các lệnh `app/test-*` build cache cũ. `RedisLayer`/`RedisHelper` chưa xóa; xóa khi chắc chắn
không ai gọi.

## 8. Giới hạn đã biết

- Dữ liệu sau khi lưu mất vài giây (độ trễ của worker) mới xuất hiện ngoài frontend.
- Thứ tự danh sách "xem nhiều" lệch nhẹ với bài có thời gian đăng trong tương lai.
- Với provider khác `db`, menu đọc từ Redis (`menu:{key}`). Provider `db` vẫn dùng `DbMenu` và cache Yii.
- Thay đổi qua `deleteAll()` hay SQL trực tiếp cần `feed/rebuild`.
- Lưu bài vẫn phụ thuộc RabbitMQ: broker tắt thì `push()` ném lỗi (đã chọn giữ như vậy).

## 9. Provider theo từng layout (db / redis / s3 / elasticsearch)

- Chọn provider bằng cách thêm key `layout.family.data_provider` ở backend **Key-Value Storage** (giá trị db/redis/s3/elasticsearch),
  hoặc đặt `LAYOUT_FAMILY_DATA_PROVIDER` trong `.env` (key storage ưu tiên hơn). Không đặt hoặc
  giá trị lạ thì dùng `db`. Chỉ layout đọc qua `ArticleSource` (hiện là `family`) áp dụng; layout cũ vẫn theo `DATA_DRIVER`.
- Worker ghi thêm S3 / Elasticsearch theo `FEED_SINKS` (mặc định `redis`). Redis luôn được ghi.
- Biến `.env`: `FEED_SINKS`, `FEED_S3_ENDPOINT|KEY|SECRET|BUCKET|REGION`, `FEED_ES_URL`, `FEED_ES_PREFIX`, `FEED_ES_REFRESH`.
  Không dùng `AWS_*` (bucket production).
- Service `s3` và `elasticsearch` đang được comment trong `docker-compose.yml` (08/12/2026, chưa dùng). Muốn dùng: bỏ comment (cả volume `esdata`), đặt `FEED_SINKS=redis,s3,elasticsearch` trong `.env`,
  `docker compose up -d --force-recreate app worker`, `docker compose --profile s3 --profile search up -d`, rồi `feed/rebuild`.
- Không có failover: provider được chọn là nguồn duy nhất; chưa build hoặc lỗi thì hiện trang 404 (mục 10).
- Header `X-Data-Provider` cho biết provider đang dùng. S3 không hỗ trợ "xem nhiều" (trả bài mới nhất).
- Job `flush` không bao giờ retry.
- Test: `LayoutProviderTest`. `S3ArticleFeedTest` và `ElasticArticleFeedTest` đang được comment cùng với hai service (08/12/2026); bật lại thì bỏ comment cả test.

## 10. Trang chỉ chạy bằng provider đã chọn, và trang 404

Khi `layout.family.data_provider` khác `db`, trang afamily không được gọi MySQL. Đo bằng general log của MySQL: trang chủ,
danh mục, bài viết và 404 đều 0 query.

- **`DataPlaneGuard`** (`common/components/feed/`, bootstrap đầu tiên của frontend): nếu domain là afamily và provider khác `db`
  thì thay `db` bằng `LockedConnection` (mở kết nối là ném lỗi) và tắt target log `DbTarget`. Không xác định được provider
  (Redis chết) thì khóa luôn. Lỗi vẫn ghi vào file log. Layout và app slug khai báo trong `DataPlaneGuard::APPS`.
- **`FeedKeyStorage`**: khi `DATA_DRIVER=redis`, key storage của frontend đọc `ks:{key}` từ Redis, không đọc MySQL.
- **`FeedArticle` / `FeedTerm`**: object dựng từ Redis có sẵn danh sách cột, không chạy `SHOW COLUMNS`/`SHOW CREATE TABLE`.
- **`FeedMenu`**: menu đọc từ `menu:{key}`.
- **`LayoutProvider`** không nuốt lỗi đọc key: Redis chết thì ra 404, không tự chuyển sang `db`.
- Bảng `page` tĩnh (`PageController`) bị bỏ qua khi DB bị khóa; URL lạ là 404 sạch.

### Trang 404 và `frontend.debug`

- `SwitchableErrorHandler` xử lý mọi lỗi của frontend. Đường lỗi **chỉ đọc file**, không đụng MySQL hay Redis:
  - `storage/feed/debug.flag`: `1` thì hiện trang debug đầy đủ, còn lại (hoặc không có file) hiện trang 404.
  - `storage/feed/404-{app}.html`: HTML trang 404 **của app sở hữu domain đang truy cập**. App xác định bằng
    `AppRegistry::slugFor(host)` (file cache hoặc `.env`, không DB). Không có file thì dùng view tích hợp
    `common/components/error/views/404.php` (song ngữ Anh - Việt).
- Worker ghi hai loại file này (`StaticMirror`), nên **file do worker sinh, không phải request web**:
  - Mỗi page-builder page đang bật tên **`{app}-404-page`** (ví dụ `afamily-404-page`, `mynails-404-page`) được ghi ra
    `404-{app}.html` từ block HTML đầu tiên của nó (loại `family_html`, `raw_html` hoặc `html`).
    `FeedIndexer::mirrorNotFound()` chạy sau mỗi job `page` và `block`, và xóa file của app không còn trang 404
    (kể cả file cũ `404.html` dùng chung).
  - Key `frontend.debug` (backend Settings, giá trị 0 hoặc 1) đổi thì `syncKey` ghi `debug.flag`.
- Lỗi không phải HttpException được ghi bằng `error_log()` (stderr), không ghi vào bảng log.
- Thư mục mirror đổi được bằng `FEED_MIRROR_DIR` (test dùng thư mục tạm). `/storage/feed/*` nằm trong `.gitignore`.
- Sau khi cập nhật code: `docker compose up -d --force-recreate worker` rồi `feed/rebuild --kinds=menu,key,page` một lần để tạo file mirror và key menu.
- Backend **System → Cache → fileCache → Flush Cache** xóa cache file (danh sách layout/block, bản đồ domain); hệ thống tự dựng lại bản đồ domain ngay sau đó (`AppRegistry::rebuild()` trong `CacheController`).
  Worker chạy code cũ sẽ không biết kind `menu`.

## 11. Bản đồ domain → app (`AppRegistry`)

`AppRegistry` (`common/components/app/AppRegistry.php`) trả bản đồ `scheme://host` → app slug, dùng để ghép slug page
(`{app}-{type}`, ví dụ `afamily-home`). Nguồn dữ liệu là bảng **`zyz_app`** (model `common\models\App`, cột `domain`, `slug`, `status`)
cộng biến `.env` `APP_CONFIG_DEFAULT`.

### Quy tắc

1. **Đọc không bao giờ chạm MySQL.** `AppRegistry::domains()` chỉ có hai nguồn: file cache, và nếu không có file thì map trong `.env`.
2. **Chỉ bước build mới đọc MySQL.** `AppRegistry::build()` ghép `.env` với các dòng `app` đang bật (`status=1`, `domain` khác rỗng).
   Dòng DB thắng `.env` khi trùng host; mỗi dòng DB sinh cả `http://` và `https://`. `rebuild()` gọi `build()` rồi ghi file.
   Nếu DB lỗi thì `rebuild()` giữ nguyên file cũ, không ghi đè bằng map thiếu.
3. **File cache không hết hạn.** Lưu bằng component `fileCache` (`common/runtime/fileCache`, key `APP_SECRET::app`, thời hạn 0).
   Dùng `fileCache` vì component `cache` của mỗi app một khác, còn `fileCache` có ở mọi app và worker, cùng đường dẫn.
4. **`.env` là bản dự phòng.** Mọi domain cần chạy khi cache trống phải có trong `APP_CONFIG_DEFAULT`
   (định dạng `http://host,slug|http://host2,slug2`; hiện có `defaults`, `bhd`, `news`, `afamily` và `afamily.….internal`).

### Khi nào file cache được dựng lại (`rebuild()`)

| Nơi | Thời điểm |
|---|---|
| `App::afterSave` / `App::afterDelete` | Mọi thao tác thêm, sửa, xóa ở backend `/pb/app/index`, chạy ngay trong request |
| `FeedPublisher::flush` | Mỗi lần publish job lên RabbitMQ (page, block, term, menu, key, app...). Trong transaction thì sau COMMIT. Lô chỉ có `article` thì bỏ qua |
| `FeedIndexer::sync` | Sau mỗi job worker xử lý (kể cả `flush`), **trừ job `article`** |

Lưu hoặc build bài viết không dựng lại bản đồ domain: bản đồ chỉ đổi khi có chuyên mục (term) mới, page, block (thêm, bớt, đổi vị trí), menu, app hoặc key.
Nhờ vậy seed hàng loạt bài không tốn thêm query vào bảng `app`.

`family/seed` hoặc xóa file trong `common/runtime/fileCache` bằng tay làm bản đồ quay về `.env` cho tới lần `rebuild()` kế tiếp (job tiếp theo hoặc lưu một `App`).
Bấm **Flush Cache** ở backend (System → Cache) thì không bị vậy, vì `CacheController` tự gọi `AppRegistry::rebuild()` sau khi xóa.

### Ghi lại `.env` khi CRUD App

`App::afterSave` / `afterDelete` (backend `/pb/app/index`) ngoài việc dựng lại file cache còn ghi lại dòng **`APP_CONFIG_DEFAULT`** trong `.env`
(`common/components/app/EnvDomainFile.php`), để `.env` luôn là bản backup đúng của bản đồ domain:

- Thêm hoặc sửa App đang bật: ghi `http://{domain},{slug}`, thay mục cũ của host đó. Đổi domain thì bỏ host cũ.
- Tắt App hoặc xóa App: bỏ host đó khỏi `.env`.
- Mục `.env` không thuộc App nào bị sửa/xóa (ví dụ `http://yii2-starter-kit.localhost,defaults`) được giữ nguyên.
- Chỉ dòng `APP_CONFIG_DEFAULT` bị viết lại (giữ nguyên dấu nháy kép và mọi dòng khác); file được ghi qua rename cùng thư mục.
- Chỉ ghi `http://` (đủ cho `.env`; bản đồ trong cache tự sinh cả `https://`).
- Container đang chạy giữ nguyên biến môi trường lúc tạo, nên giá trị mới trong `.env` chỉ có hiệu lực sau
  `docker compose up -d --force-recreate app worker`.
- Test dùng `APP_ENV_FILE` trỏ vào file tạm, không bao giờ đụng `.env` thật.

### Ai dùng

- `DataPlaneGuard` (chọn domain nào bị khóa MySQL) gọi `domains()`, nên đọc file hoặc `.env`, không query DB lúc bootstrap.
- `getDomains()` / `detectPageSlug()` (chọn page theo domain) đi qua `dbHelper->getApps()`. Với `DATA_DRIVER=redis` là key Redis `apps`,
  do worker ghi từ `AppRegistry::build()` mỗi khi `App` đổi (kind `apps`). Hai đường cùng được dựng từ `build()`.
- Hàm cũ: `loadConfig()` trả `domains()`, `loadConfigFromEnv()` trả `AppRegistry::fromEnv()`.

### Backend CRUD

Menu **Apps (domains)** (`/pb/app/index`, `backend/modules/pb/controllers/AppController.php`) có danh sách, sửa và xóa.
**Chưa có thao tác tạo mới** (không có `actionCreate` và `views/app/create.php`); hiện bản ghi mới chỉ tạo bằng seeder hoặc SQL.

### Test và lưu ý

- `tests/common/unit/EnvDomainFileTest.php`: thêm, thay, đổi domain, tắt và xóa App chỉ sửa đúng dòng `APP_CONFIG_DEFAULT`; không có file thì không ghi.
- `tests/common/unit/AppRegistryTest.php`: không có file thì chỉ dùng `.env` và không query DB (kiểm bằng `LockedConnection`),
  `rebuild()` ghi file, xóa App qua model thì domain biến mất ngay.
- Test dùng `fileCache` riêng ở thư mục tạm (`tests/config/base.php`), không ghi đè cache của dev.
- Đổi `.env` (ví dụ `APP_CONFIG_DEFAULT`) xong phải `docker compose up -d --force-recreate app worker`, rồi `docker compose restart nginx`
  nếu nginx trả 502 do giữ IP cũ của container `app`.
