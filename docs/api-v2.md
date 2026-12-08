# API v2: đọc nội dung cho frontend (Next.js hoặc framework khác)

Author: Banh Vinh <apacheservices68@gmail.com>

Ngày: 07/12/2026, cập nhật 08/12/2026

API **chỉ đọc**, công khai, trả JSON. Dữ liệu lấy từ Redis read model (chỉ worker mới ghi, xem `docs/data-workflow.md`), không đọc MySQL.
Module: `api/modules/v2`. Lớp đọc: `common/components/feed/FeedReader.php`. Ghép trang: `common/components/pageblock/PagePayload.php`.
`v1` (REST trên MySQL) giữ nguyên. URL local: `http://api.yii2-starter-kit.localhost` (trong docker: `http://api.yii2-starter-kit.internal`).

> **Quy tắc:** API này không được gọi trực tiếp từ trình duyệt; phải đi qua lớp trung gian (route handler của Next.js). Không có CORS (đã đóng 07/12/2026): trình duyệt gọi sang sẽ bị chặn, chỉ server Next.js gọi được. Xem `CLAUDE.md` và `docs/nextjs-frontend.md`.

**Swagger / OpenAPI:** `api/web/docs/v2/openapi.yaml`, xem tại `http://api.yii2-starter-kit.localhost/docs/v2/` (Swagger UI tải từ CDN). Sửa endpoint thì sửa cả file này.

## Quy ước chung
- Chỉ `GET` và `HEAD`; phương thức khác trả 405. Không gửi header CORS.
- Mọi phản hồi 200 có `ETag` và `Cache-Control: public, max-age=5, stale-while-revalidate=60`. Gửi `If-None-Match` để nhận 304.
- Không tìm thấy: 404 với body lỗi chuẩn của Yii `{"name","message","code","status","type"}`. (Đường dẫn không tồn tại trong app api đang trả 500, hành vi cũ của app, không phải v2.)
- Site được xác định bằng `host` (domain công khai, bảng `zyz_app`) hoặc `app` (slug của app, tiện cho dev).

- nginx cache `/v2/` **5 giây** (`docker/nginx/vhost.conf`, vùng `apiv2`): bỏ `Set-Cookie` và `Expires` của PHP để cache được, header `X-Cache-Status` = MISS/HIT/EXPIRED/UPDATING. Một request làm mới, các request khác nhận bản cũ (`fastcgi_cache_lock`, `use_stale updating`). v1 không bị cache.

## Endpoint

### `GET /v2/page?host=<host>&slug=<slug>` (slug mặc định `home`)
Trang của page builder: bản ghi trang và các block theo vùng, `params` đã giải mã thành JSON (không còn chuỗi PHP serialize).
```json
{
  "app": "dailynail",
  "page": {"id": 925, "slug": "home", "title": "...", "description": "...", "keywords": "...", "layout": "rawhtml", "display_type": "blank", "allow_index": 1, "allow_follow": 1},
  "regions": [
    {"region": 0, "key": "page", "blocks": [{"id": 50, "type": "raw_html", "name": "dailynail head home", "params": {"html": "<!DOCTYPE html>..."}}]}
  ]
}
```
`region` là số trong layout; `key` là tên vùng lấy từ `info.ini` của layout. Frontend chọn React component theo `page.layout` + `display_type`, và theo `block.type`.

### `GET /v2/menu/<key>`
`{"key": "frontend.vi.afamily", "items": [{"label": "Trang chủ", "url": "/home.htm"}, ...]}`

### `GET /v2/term?id=<id>` hoặc `GET /v2/term?taxonomy=<id>&slug=<slug>`
Một term (`id`, `name`, `slug`, `description`, `parent`, `taxonomy_id`...). Slug chỉ unique trong một taxonomy.

### `GET /v2/articles?term=<id>&limit=10&offset=0&order=latest|views`
Thẻ bài của một term, hoặc của cả taxonomy khi gọi `?taxonomy=<id>` (không có `term`). Phải có một trong hai, thiếu trả 400. `limit` tối đa 50; bài hẹn giờ tương lai bị ẩn:
```json
{"term": 119, "limit": 10, "offset": 0, "total": 30,
 "items": [{"id": 673, "slug": "...", "title": "...", "excerpt": "...", "thumbnail": "http://.../family/img-10.jpg",
            "published_at": 1795863605, "views": 12, "author_name": "", "primary_term": 119, "priority": 0}]}
```

`order=views`: bài xem nhiều trong 7 ngày đứng trước, rồi đến bài nhiều lượt xem nhất từ trước tới nay.

### `GET /v2/articles?tag=<slug>&limit=10&offset=0`
Thẻ bài của một tag, mới nhất trước. Tag không tồn tại trả 404.
```json
{"tag": {"id": 102, "name": "du lịch", "slug": "du-lich"}, "limit": 10, "offset": 0, "total": 1, "items": [{"id": 886, "slug": "...", "title": "..."}]}
```

### `GET /v2/articles/highlighted?term=<id>|taxonomy=<id>&limit=5`
Danh sách tin nổi bật: bài có `article_meta.priority` nhỏ nhất đứng đầu (1 = to nhất), cùng nấc thì mới nhất trước, thiếu thì bù bằng bài mới nhất, không trùng. Cùng dạng `items` như trên. Tương đương `ArticleFeed::highlighted` của frontend PHP.

### `GET /v2/article/<slug>`
Một bài đã xuất bản: các trường của thẻ cộng `content` (HTML, URL ảnh/file từ Resource đã đầy đủ domain), `description`, `keyword`, `terms` (mỗi term có `data` 1 = term gốc và `priority`), `type`, `lang`.

## Chưa có (làm khi frontend cần)
Tìm kiếm, sitemap, danh sách theo từng nấc priority (`tp<nấc>:t:<term>` đã có trong Redis, chưa mở endpoint), xem trước bản nháp.

## Hiệu năng đo thực tế (dev, php-fpm, opcache bật, JIT tắt, nginx, 1 máy)
| Endpoint | 1 kết nối | 10 kết nối song song |
|---|---|---|
| `/v2/menu/...` | ~3,7 ms | ~700 req/s |
| `/v2/articles?term=119&limit=10` | ~3,6 ms | ~690 req/s |
| `/v2/page?app=dailynail&slug=home` (53 KB) | ~4,6 ms | ~610 req/s |

Next.js nên cache theo trang và gửi `If-None-Match`, nên API thực tế bị gọi ít hơn nhiều.
