# Redis: luồng dữ liệu và ý nghĩa các key

Cập nhật 08/12/2026. Tác giả: Banh Vinh <apacheservices68@gmail.com>

Chi tiết vận hành worker, job và provider xem `docs/data-workflow.md`.

## Luồng dữ liệu

**Ghi** (chỉ worker ghi Redis feed):

```
Lưu bài / term / page / block / menu / key ở backend
  -> FeedSyncBehavior -> FeedPublisher::push(kind, id)
  -> RabbitMQ: feed_queue (bài) | feed_queue_layout (bố cục) | feed_queue_bulk (rebuild, import)
  -> service worker, tiến trình feed | feed-layout | feed-bulk -> FeedJob (khóa theo kind:id)
  -> FeedIndexer: đọc lại từ MySQL, ghi Redis DB 2 trong MULTI/EXEC
  -> POST /api/revalidate: web-next bỏ cache cũ (khi đã cấu hình NEXT_REVALIDATE_URL)
```

**Dựng lại** (`feed/rebuild`, làn bulk):

```
một RebuildBatchJob -> 500 job FeedJob + bước kế -> ... hết loại này sang loại khác
```

**Đọc** (không đụng MySQL):

```
Frontend PHP        -> dbHelper (RedisCacheLayer) -> Redis DB 2
Trình duyệt -> Next -> API v2 -> FeedReader                 -> Redis DB 2
```

**Lượt xem:**

```
pixel -> RabbitMQ hit_counter -> tiến trình hit -> Redis DB 3
  -> hit-flush (30 phút/lần) -> article.views trong MySQL -> job article -> cập nhật Redis DB 2
```

**Ví dụ khi sửa một bài:** worker ghi lại `card:{id}`, `art:{id}`, `artslug`, thêm id vào các danh sách mới, gỡ khỏi danh sách cũ
(nhờ `m:{id}`). Bài bị gỡ xuất bản hoặc xóa thì biến mất khỏi mọi danh sách.

## 1. Mỗi database chứa gì

| DB | Biến `.env` | Nội dung | Ai ghi |
|---|---|---|---|
| 1 | `REDIS_DB` | Dữ liệu khác của ứng dụng, không thuộc feed | ứng dụng |
| **2** | `REDIS_DB_FEED` | **Feed**: dữ liệu để hiển thị (bài, term, page, block, menu...) | chỉ worker `feed` (`FeedIndexer`) |
| 3 | `REDIS_DB_HIT` | Đếm lượt xem | worker `hit`, `hit-flush` |

Mở đúng database bằng `-n`:

```bash
docker compose exec redis redis-cli -n 2
```

## 2. Cách đọc tên key (DB 2)

Mọi key feed có dạng `zyz:feed:<tên>`. `zyz` là `DATA_PREFIX`. Các bảng dưới đây **bỏ phần `zyz:feed:`** cho gọn.

**Key danh sách** ghép từ 3 phần `<kiểu>:<phạm vi>:<id>`:

| Phần | Giá trị | Nghĩa |
|---|---|---|
| kiểu | `l` | latest: mới nhất |
| | `v` | views: xem nhiều (tổng từ trước tới nay) |
| | `v7` | xem nhiều trong 7 ngày gần nhất |
| | `p1`, `p2`, `p3` | priority: bài được đánh dấu nổi bật ở nấc 1, 2, 3 (chung cho cả bài) |
| | `tp1`, `tp2`... | term priority: bài ở nấc 1, 2... **trong riêng một term** |
| phạm vi | `t` | term (chuyên mục) |
| | `x` | taxonomy (cả cây chuyên mục) |
| | `g` | tag (chỉ có `l:g:{tag}`) |
| id | số | id của term hoặc taxonomy |

Ví dụ: `l:t:117` = bài mới nhất của term 117. `v:x:2` = bài xem nhiều của taxonomy 2. `tp1:t:117` = bài nấc 1 trong term 117.

## 3. Danh sách bài (sorted set)

Danh sách **chỉ chứa id bài**. Nội dung hiển thị lấy tiếp từ `card:{id}`.

| Key | Chứa bài nào | Score (thứ tự) |
|---|---|---|
| `l:t:{term}`, `l:x:{taxonomy}` | Mọi bài đã xuất bản | `published_at` |
| `v:t:{term}`, `v:x:{taxonomy}` | Mọi bài đã xuất bản | `views` |
| `l:g:{tag}` | Bài đã xuất bản có tag đó | `published_at` |
| `v7:t:{term}`, `v7:x:{taxonomy}` | 100 bài nhiều lượt nhất trong 7 ngày | số lượt trong 7 ngày |
| `p{nấc}:t:{term}`, `p{nấc}:x:{taxonomy}` | Bài có `article_meta.priority = nấc` (1 đến 3) | `published_at` |
| `tp{nấc}:t:{term}` | Bài có `article_term.priority = nấc` trong term đó | `published_at` |

Lưu ý:

- "Xem nhiều" đọc `v7` trước, hết thì lấy tiếp từ `v` (`FeedStore::mostViewedIds`). Provider `db`, `s3`, `elasticsearch` không đổi.
- `v7` do job `trending` dựng lại toàn bộ từ `hit:d:{Ymd}` (DB 3), sau mỗi lần `hit-flush` (30 phút). Chạy tay: `feed/rebuild --kinds=trending`.
- Mỗi nấc một danh sách. Code đọc lấy `p1` trước, thiếu mới lấy tiếp `p2`, `p3` (`FeedStore::prioritizedIds`). Bài nấc 1 dù cũ vẫn đứng đầu.
- Dữ liệu dựng trước 08/12/2026 còn key `p:` cũ: chạy `feed/rebuild --kinds=article` một lần.
- Hai loại priority khác nhau: `p{nấc}` dùng priority của **bài** (`article_meta`), `tp` dùng priority của **bài trong một term** (`article_term`). Một bài có thể nằm trong `tp1:t:117` mà `_priority` vẫn là 0.
- `tp` đã được ghi nhưng chưa có code đọc.
- Bài hẹn giờ tương lai **đã nằm sẵn** trong danh sách. Người đọc phải lọc `score < giờ hiện tại` (`l`, `p1..p3`), hoặc lọc theo `card.published_at` (`v`).

## 4. Bài viết

| Key | Kiểu | Nội dung |
|---|---|---|
| `card:{id}` | string (JSON) | Bản rút gọn để vẽ danh sách |
| `art:{id}` | string (JSON) | Bản đầy đủ: mọi cột của bài, thêm `_terms`, `_primary`, `_priority` |
| `artslug` | hash | `slug` → id bài. Dùng cho trang chi tiết |
| `m:{id}` | set | Tên các danh sách bài đang nằm trong. Worker dùng để gỡ bài khỏi danh sách cũ |

Các trường của `card`: `id`, `slug`, `title`, `excerpt`, `thumbnail_base_url`, `thumbnail_path`, `published_at`, `views`, `author_name`, `_primary` (id term gốc), `_priority` (0 đến 3).

## Xếp trang (bài do biên tập viên chọn)

| Key | Kiểu | Nội dung |
|---|---|---|
| `arr:{page}:{block}` | string (JSON) | `{"positions":[1,2]}`. **Có key này = block đang được xếp tay** trên trang đó; không có = tự động |
| `arr:{page}:{block}:{nb}` | sorted set | Id bài của nhóm "nổi bật {nb}", score = thứ tự hiển thị (đọc từ thấp đến cao) |

`{page}`, `{block}` là id của page và block trong page builder. Block được mở khóa nhưng chưa có bài nào chỉ có key đầu, với `positions` rỗng.
Bài chưa tới giờ đăng, bị gỡ hoặc bị xóa được lọc lúc đọc. Cách dùng: `docs/xep-trang.md`.

## 5. Term, page, block, cấu hình

| Key | Nội dung |
|---|---|
| `term:{id}` | Term (các cột của bảng) |
| `termslug:{taxonomy}:{slug}` | Term, tra theo taxonomy + slug. **Nên dùng key này** |
| `termslug:{slug}` | Dạng cũ, không phân biệt taxonomy. Trùng slug thì thuộc về term đang bật có **id nhỏ nhất** (giống truy vấn MySQL) |
| `termfull:{id}`, `termfullslug:{slug}` | Term kèm `children` và chuỗi `parent`, cho tầng đọc cũ (`RedisCacheLayer`). Khi một term đổi, term cha (cũ, mới) và mọi con cháu cũng được ghi lại |
| `termfullslug:{taxonomy}:{slug}` | Như trên, tra theo taxonomy + slug (`dbHelper->getTermBySlugV2`) |
| `page:{id}`, `pageslug:{slug}` | Page của page builder. `slug` có tiền tố app, ví dụ `afamily-home` |
| `pageblocks:{id}` | `{"rows":[{"region":0,"block_id":29}, ...]}`: block nào nằm vùng nào, theo thứ tự |
| `block:{id}` | Một block (loại, tham số) |
| `menu:{key}` | `{"items":[...]}`, ví dụ `menu:frontend.vi.afamily` |
| `ks:{key}` | `{"value":...}`: Key-Value Storage ở backend, ví dụ `ks:frontend.debug` |
| `apps` | `{"map":{...}}`: bản đồ domain → app |
| `tag:{id}`, `tagslug:{slug}` | Tag. Hai tag trùng slug thì key slug thuộc về id nhỏ nhất |

Ngoài ra, trong DB 2 có `zyz:lock:{kind}:{id}` (string, tự hết hạn sau 5 phút): khóa của job đang chạy, không thuộc `zyz:feed:` nên `flush` không xóa.

## 6. Đếm lượt xem (DB 3)

Chi tiết ở `docs/hit-counter.md`. Key ở đây không có tiền tố `zyz:feed:`.

| Key | Nội dung |
|---|---|
| `hit:seen:{bài}:{khách}` | Đánh dấu đã đếm, hết hạn sau 30 phút |
| `hit:d:{Ymd}` | hash: id bài → số lượt trong ngày |
| `hit:f:{Ymd}` | hash: phần đã cộng vào `article.views` |

## 7. Ví dụ: từ key ra dữ liệu

**10 tin mới nhất của taxonomy 2:**

```bash
# 1. Lấy id (kèm published_at)
docker compose exec redis redis-cli -n 2 zrevrange zyz:feed:l:x:2 0 9 withscores
# 2. Lấy nội dung của một id
docker compose exec redis redis-cli -n 2 get zyz:feed:card:754
```

**Một bài theo slug:**

```bash
docker compose exec redis redis-cli -n 2 hget zyz:feed:artslug chuyen-xoay-quanh-goi-cuon-tom-thit   # ra id
docker compose exec redis redis-cli -n 2 get zyz:feed:art:754
```

**Bài đang nằm trong những danh sách nào:**

```bash
docker compose exec redis redis-cli -n 2 smembers zyz:feed:m:754
# l:t:117  v:t:117  l:x:2  v:x:2  tp1:t:117
```

**Tìm key:** dùng `--scan`, không dùng `KEYS *`.

```bash
docker compose exec redis redis-cli -n 2 --scan --pattern 'zyz:feed:l:*'
```

## 8. Khi dữ liệu sai hoặc thiếu

- Không sửa Redis bằng tay: worker sẽ ghi đè. Sửa ở MySQL (qua backend), hoặc dựng lại bằng `docker compose exec app php console/yii feed/rebuild`.
- Thiếu key thì trang hiện rỗng, không tự đọc MySQL.
- Khi một term bị tắt, xóa, bật lại hoặc chuyển taxonomy, job `term` tự đẩy thêm job `article` cho các bài của term đó, nên mọi danh sách (`l`, `v`, `p1..p3`, `tp`) được tính lại.

## 9. Code liên quan

| Việc | File |
|---|---|
| Đặt tên key (bên ghi và bên đọc dùng chung) | `common/components/feed/FeedKey.php` |
| Ghi mọi key feed | `common/components/feed/FeedIndexer.php` |
| Thao tác Redis, tiền tố key | `common/components/feed/FeedStore.php` |
| Đọc cho API v2 | `common/components/feed/FeedReader.php` |
| Đọc cho site afamily | `common/components/data/RedisArticleReadV2.php` + `common/components/feed/FeedReader.php` |
| Đọc page, block, term, apps | `common/components/data/RedisCacheLayer.php` |

Thêm hoặc đổi key thì cập nhật tài liệu này.
