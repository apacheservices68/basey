# Workflow dữ liệu: MySQL → RabbitMQ → Worker → Redis → Frontend

Cập nhật 12/06/2026. Tác giả: Banh Vinh <apacheservices68@gmail.com>

Dữ liệu hiển thị ngoài frontend (bài viết, term, page, block, danh sách app/domain, key storage) được đọc từ
**Redis** (`DATA_DRIVER=redis`). Redis chỉ được **ghi bởi worker**, worker nhận lệnh qua **RabbitMQ**.
Không có request web hay lệnh console nào ghi Redis trực tiếp.

## 1. Sơ đồ

```
 Backend / API / Console            lưu / sửa / xóa Article, Term, DynamicPage, DynamicPageBlock,
        │                           Block, App, KeyStorageItem
        ▼
 FeedSyncBehavior (afterInsert/afterUpdate/afterDelete)      common/behaviors/FeedSyncBehavior.php
        │
        ▼
 FeedPublisher::push(kind, id)                                common/components/feed/FeedPublisher.php
        │  - trong transaction thì chờ COMMIT mới gửi (rollback thì bỏ)
        │  - cùng (kind,id) trong một lần chỉ gửi 1 job
        ▼
 RabbitMQ  (component `rmb`, vhost media_hub, queue test_queue)
        │
        ▼
 Worker  = docker compose service `worker`  →  php console/yii rmb/listen
        │
        ▼
 FeedJob::execute()                                           common/components/feed/FeedJob.php
        │
        ▼
 FeedIndexer::sync(kind, id)  – dựng lại thực thể từ MySQL    common/components/feed/FeedIndexer.php
        │  ghi vào Redis DB 2 (component `feedRedis`) trong MULTI/EXEC
        ▼
 Redis feed (prefix DATA_PREFIX:feed:*)
        │
        ├─ DataProvider (`dbHelper`) → RedisCacheLayer: page, block, apps, term, key storage
        └─ ArticleFeed → RedisArticleSource: danh sách và chi tiết bài của site afamily
```

## 2. Các loại job (kind)

| kind | id | Redis key được ghi |
|---|---|---|
| `article` | id bài | `art:{id}` (đủ trường), `card:{id}` (rút gọn cho danh sách), `artslug` (hash slug→id), zset `l:t:{term}` / `l:x:{taxonomy}` (điểm = published_at), `v:t:{term}` / `v:x:{taxonomy}` (điểm = views), set `m:{id}` (các list bài đang thuộc về) |
| `term` | id term | `term:{id}`, `termslug:{slug}`, `termfull:{id}`, `termfullslug:{slug}` (có children và chuỗi parent) |
| `page` | id page | `page:{id}`, `pageslug:{slug}`, `pageblocks:{id}` (vị trí block). Đổi vị trí block cũng dựng lại page |
| `block` | id block | `block:{id}` |
| `apps` | 0 | `apps` (bảng domain → app slug, từ `AppRegistry`) |
| `key` | tên key | `ks:{key}` |
| `flush` | 0 | xóa mọi key của prefix feed (dùng SCAN, không dùng KEYS) |

Mọi `sync*` đều idempotent (tính lại cả thực thể), nên job chạy lại hay chạy trùng không gây hại.
Bài xóa, chưa xuất bản hay hết hạn sẽ bị gỡ khỏi mọi list nhờ set `m:{id}`.
Bài có `published_at` trong tương lai vẫn nằm trong list, được lọc lúc đọc (`score < now`).

## 3. Cách đọc

- `RedisCacheLayer` (`common/components/data/RedisCacheLayer.php`) kế thừa `DbLayer`, chỉ ghi đè các hàm
  frontend thật sự dùng: `getPageDetail`, `getBlockDetail`, `getPageBlocks`, `getApps`, `getTermDetail`,
  `getKeyStorageItem`. Các hàm cũ còn lại vẫn đọc MySQL như trước.
- `ArticleFeed` (afamily) chọn nguồn theo `DATA_DRIVER`: `RedisArticleSource` hoặc `DbArticleSource`
  (cả hai trong `template/desktop/family/services/`, chung interface `ArticleSource`).
- **Dự phòng:** khi feed chưa từng được build (chưa có key `apps`) thì đọc MySQL và ghi cảnh báo
  `Feed miss ...`. Khi feed đã build, thiếu key nghĩa là không tìm thấy thật, không hỏi MySQL nữa.
  Tắt hẳn dự phòng bằng `DATA_FEED_FALLBACK=0`.

## 4. Vận hành

```bash
docker compose up -d                                   # gồm service `worker` (tự restart)
docker compose logs -f worker                          # xem job chạy
docker compose exec app php console/yii feed/rebuild   # xếp job dựng lại TẤT CẢ (hoặc --kinds=article,page)
docker compose exec app php console/yii feed/flush     # xếp job xóa feed (sau đó chạy rebuild)
docker compose exec app php console/yii feed/status    # đếm key hiện có trong Redis
```

- `feed/rebuild` và `feed/flush` **chỉ đẩy job vào RabbitMQ**, worker mới là bên ghi.
- Sau khi import hàng loạt hoặc `deleteAll()` (không phát sự kiện model) thì chạy `feed/rebuild`.
- Seeder afamily (`family/seed`) lưu bài bằng model nên tự sinh job; có thể chạy thêm `feed/rebuild`.
- Quản lý RabbitMQ: http://localhost:15672 (user/mật khẩu trong `docker-compose.yml`), vhost `media_hub`.
- Tốc độ tham khảo: khoảng 30 job/giây trên một worker. 614 job (toàn bộ dữ liệu dev) xong trong vài chục giây.
  Chạy nhiều worker bằng `docker compose up -d --scale worker=3`.
- Đổi `.env` (ví dụ `DATA_DRIVER`) xong phải `docker compose up -d app worker` để container nhận biến mới.

## 5. Cấu hình `.env`

| Biến | Tác dụng |
|---|---|
| `DATA_DRIVER` | `redis` (mặc định mới) hoặc `db` (đọc MySQL, không cần worker) |
| `DATA_PREFIX` | Tiền tố key Redis |
| `REDIS_DB_FEED` | Redis DB riêng cho feed (mặc định 2). FLUSH không đụng dữ liệu khác |
| `DATA_FEED_FALLBACK` | `1` = đọc MySQL khi feed chưa build; `0` = tắt |
| `QUEUE_*` | Kết nối RabbitMQ |

## 6. Test

| File | Nội dung |
|---|---|
| `tests/common/unit/RedisArticleFeedTest.php` | Chạy lại toàn bộ test của `ArticleFeedTest` nhưng đọc từ Redis (cùng một hợp đồng với MySQL) |
| `tests/common/unit/FeedSyncTest.php` | Lưu/xóa bài sinh đúng 1 job; job chờ commit, bỏ khi rollback; indexer (đổi term, gỡ bài, bài thiếu meta, idempotent); `RedisCacheLayer` đọc apps/term/key storage |
| `tests/common/unit/FeedFallbackTest.php` | Chỉ dự phòng MySQL khi feed rỗng |
| `tests/common/unit/FeedControllerTest.php` | `feed/rebuild`, `feed/flush` chỉ xếp job |
| `tests/common/unit/FeedRabbitMqRoundTripTest.php` | Vòng đi thật: job qua RabbitMQ → consumer → Redis (bỏ qua nếu không có RabbitMQ) |

Trong test, `rmb` là `RecordingQueue` (`tests/common/_support/`, ghi job trong bộ nhớ, không cần broker),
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
- Menu widget và cấu trúc bài của page builder vẫn đi qua cache Yii (FileCache) sau khi lấy từ Redis.
- Thay đổi qua `deleteAll()` hay SQL trực tiếp cần `feed/rebuild`.
- Lưu bài vẫn phụ thuộc RabbitMQ: broker tắt thì `push()` ném lỗi (đã chọn giữ như vậy).

## 9. Provider theo từng layout (db / redis / s3 / elasticsearch)

- Chọn provider bằng cách thêm key `layout.family.data_provider` ở backend **Key-Value Storage** (giá trị db/redis/s3/elasticsearch),
  hoặc đặt `LAYOUT_FAMILY_DATA_PROVIDER` trong `.env` (key storage ưu tiên hơn). Không đặt hoặc
  giá trị lạ thì dùng `db`. Chỉ layout đọc qua `ArticleSource` (hiện là `family`) áp dụng; layout cũ vẫn theo `DATA_DRIVER`.
- Worker ghi thêm S3 / Elasticsearch theo `FEED_SINKS` (mặc định `redis,s3,elasticsearch`). Redis luôn được ghi.
- Biến `.env`: `FEED_SINKS`, `FEED_S3_ENDPOINT|KEY|SECRET|BUCKET|REGION`, `FEED_ES_URL`, `FEED_ES_PREFIX`, `FEED_ES_REFRESH`.
  Không dùng `AWS_*` (bucket production).
- Bật dịch vụ: `docker compose --profile s3 --profile search up -d`, rồi `feed/rebuild`.
- Nếu backend của provider chưa build hoặc lỗi, `FailoverArticleSource` đọc MySQL (`DATA_FEED_FALLBACK=0` để tắt).
- Header `X-Data-Provider` cho biết provider đang dùng. S3 không hỗ trợ "xem nhiều" (trả bài mới nhất).
- Job `flush` không bao giờ retry.
- Test: `LayoutProviderTest`, `S3ArticleFeedTest`, `ElasticArticleFeedTest` (bỏ qua nếu S3/ES không chạy).
