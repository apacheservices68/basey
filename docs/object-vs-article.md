# Mô hình Object (TTO cũ) so với Article hiện tại, và mô hình DB đề xuất

Author: Banh Vinh <apacheservices68@gmail.com>

Date: 2026-12-07

Nguồn: `docs/old/tto.wiki/cms-object.md` (mô hình cũ), `common/models/{Article,ArticleMeta,ArticleTerm,Term,Tag}.php`, `common/behaviors/{Termable,Taggable,Metable}.php`, schema `yii2-starter-kit` (snapshot 07/12/2026).
Mục tiêu của chủ dự án: lấy các điểm hay của TTO nhưng phải phù hợp với article của site nhỏ/vừa. Các quyết định đã chốt với chủ dự án ngày 07/12/2026 nằm ở mục 5. Chưa có migration nào được viết.

## 1. Hai mô hình

**TTO cũ: một bảng `Object` chung cho mọi loại nội dung**
- `Object` giữ thông tin cơ bản. Article, tagprofile và media là các loại extend từ `Object`, mỗi loại là một thư mục `content_type` (`form.php`, `info.ini`, `ContentIdObject.php`, `assets`).
- Bảng phụ: `ObjectMeta` (meta theo từng loại, ghi ở `afterSave`), `ObjectResource` (ảnh/file, gom nhóm slideshow/files), `ObjectTerm`, `ObjectScore` (nhuận bút), `ObjectLock` (khóa người đang soạn), `Transfer` (lịch sử workflow).
- Luồng đăng bài: Backend ghi MySQL và Elasticsearch, đẩy job; Console build Redis và xóa cache Varnish; Frontend đọc Redis.

**Hiện tại: bảng riêng cho từng loại**
- `zyz_article` (`content`, `body`, `content_filtered`, `views`) và `zyz_article_meta` (key/value, hiện chỉ có key `priority`).
- `zyz_article_term` (`data` = 1 term gốc, 0 term phụ), `zyz_term`, `zyz_taxonomy`.
- `zyz_tag` và `zyz_tag_relationship` (behavior `Taggable`).
- `zyz_resource` (công cụ Resource) và `zyz_article_attachment`.
- Luồng đăng bài: model behavior -> `FeedPublisher` -> RabbitMQ -> worker -> Redis; frontend đọc Redis. Gần như giống luồng cũ.
- `zyz_record` / `zyz_record_meta` (phone, address, nickname) là thứ khác, không liên quan.

## 2. Bảng so sánh

| Tiêu chí | Object (TTO cũ) | Article + Term + Tag + Meta (hiện tại) |
|---|---|---|
| Phạm vi | Báo lớn, nhiều loại nội dung, nhiều người soạn | Site nhỏ/vừa, bài viết và trang |
| Thêm loại nội dung | Plugin hóa (`content_type`), không đụng lõi | Thêm bảng và model mới, hoặc dùng page builder |
| Meta | `ObjectMeta` theo từng loại | `article_meta` key/value, `articleMetaKeys()` khai báo form |
| Phân loại | `ObjectTerm` gộp chuyên mục và phân loại khác | `article_term` gốc/phụ, tag tách riêng |
| Media | `ObjectResource` gom nhóm | Resource tool độc lập, dùng lại được |
| Workflow | `Transfer` và `ObjectLock` | Chưa có (backlog) |
| Nhuận bút | `ObjectScore` | Không có (cố ý không port) |
| Tìm kiếm | Elasticsearch | MySQL `LIKE` |
| Cache | Redis và Varnish invalidate | Redis qua queue, không Varnish |

## 3. Ưu điểm của hiện tại

- Đơn giản: mỗi bảng một nhiệm vụ.
- Có index đúng chỗ (`article_term`: `article_id`, `term_id`, `data`; `article_meta`: `article_id`, `meta_key`).
- Term gốc/phụ rõ nghĩa: mỗi bài đúng một term gốc, URL chính tắc không mơ hồ.
- Tách `content` / `body` / `content_filtered`: có sẵn text thuần cho tìm kiếm và trích dẫn.
- Resource tool độc lập, URL lưu không kèm domain, đổi CDN không phải sửa bài.
- Luồng ghi qua queue và đọc từ Redis đã giữ được từ thiết kế cũ.
- Có test Codeception và seed.

## 4. Nhược điểm của hiện tại

- Không mở rộng loại nội dung: video, profile, media đều phải thêm bảng và lặp lại cả bộ behavior.
- `article_meta`:
  - không có unique `(article_id, meta_key)`, `savePendingMeta()` tìm rồi ghi nên hai request đồng thời có thể tạo trùng;
  - mỗi key một lần `findOne` và một lần save (N+1 khi lưu);
  - không có kiểu dữ liệu, không lọc/sắp xếp theo số được.
- `priority` nằm trong meta: "bài nổi bật mới nhất" phải join meta theo key, chậm hơn cột có index.
- `Metable` là behavior rỗng: logic meta lẫn trong `Article`, loại nội dung khác không dùng lại được.
- Tag và term tách riêng, hai bảng và hai behavior cùng ý tưởng.
- Chưa có workflow/lịch sử, khóa người soạn (hai người sửa cùng lúc sẽ ghi đè nhau).
- Không có tìm kiếm full-text.
- Chưa có invalidate cache phía trước Redis (Varnish/CDN).
- Còn code legacy gây hiểu nhầm: `article_category`, các cột `view`, `name`, và `Object::` bị comment trong `DbLayer`.

## 5. Quyết định đã chốt (07/12/2026)

| # | Chủ đề | Quyết định |
|---|---|---|
| 1 | Tag | Giữ tag riêng (không gộp vào term). `tag_relationship` thêm unique `(tag_id, article_id)` và khóa ngoại; `frequency` cập nhật bằng code. |
| 2 | Priority trang chủ | Học theo TTO: nằm trong `article_meta`, key `priority` (chính 1, 2, 3). Không thêm cột vào `article`, không có bảng `placement`. Số nấc cấu hình theo site. |
| 3 | Priority trong chuyên mục | Cột mới `article_term.priority` (0 = bình thường, 1 đến 3 = ưu tiên 1 đến 3; số nấc tối đa cấu hình theo site, có site chỉ dùng nấc 1). Dùng để chia block ngoài frontend và build key. |
| 3b | Term gốc / phụ | `article_term.data` giữ nguyên: 1 = term gốc, 0 = term phụ. Không đổi tên. Khác hoàn toàn với `priority`. |
| 3c | Ràng buộc term gốc | Validate ở form tạo và form sửa (nên đặt rule trong model để console/seed/API dùng chung). Không có ràng buộc DB. Một bài có đúng một term gốc khi đã chọn term; mọi term đều có priority riêng. |
| 3d | Giao diện chọn priority | Chuột phải vào term đã chọn (select2 choice) -> hiện selection nhỏ 0..N. Giá trị gửi lên theo từng term, ví dụ `term_priority[termId]`. |
| 4 | Loại nội dung | PHP backed enum `ContentType` chặn giá trị sai của `article.type`. Chưa tạo bảng `content_type`; nâng lên bảng khi có loại thứ hai. |
| 5 | Version, revision, lock | Có `article.version` (kiêm optimistic lock qua `optimisticLock()`) và `article_revision`. Không có bảng `article_lock`: người không phải author chỉ được xem, làm bằng RBAC Rule. |
| 6 | Cột cũ | Bỏ `view`, `name`, `category_id`, nhưng chỉ sau khi grep kỹ toàn bộ nơi còn đọc. |
| 7 | Không làm | Không port `ObjectScore` (nhuận bút). Elasticsearch, Varnish hoãn lại. |
| 8 | Hướng sau | Chức năng xếp trang (kéo thả) sẽ đọc dữ liệu từ hai nguồn: `article_meta.priority` (trang chủ) và `article_term.priority` (chuyên mục). |

Điểm hay của TTO được giữ lại: `ObjectMeta` (sửa lỗi trùng key), `ObjectResource` có nhóm, `ObjectTerm` với priority theo từng term, lịch sử nội dung (qua revision), và ý tưởng đăng ký loại nội dung (bản enum nhẹ). Các thứ bị bỏ hoặc hoãn đã ghi ở bảng trên.

## 6. Priority: ba thứ khác nhau, đừng nhầm

| Thứ | Lưu ở | Giá trị | Dùng để |
|---|---|---|---|
| Term gốc của bài | `article_term.data` | 1 = gốc, 0 = phụ | URL chính tắc, breadcrumb, chuyên mục chính |
| Priority trong chuyên mục | `article_term.priority` | 0 đến 3 (theo site) | Chia block trên trang chuyên mục, build key feed |
| Priority trang chủ | `article_meta` key `priority` | 0 đến 3 (theo site) | Chính 1, 2, 3 trên trang chủ |

**Cảnh báo về code cũ:** nhiều nơi đang đọc `article_term.data` theo nghĩa priority (kế thừa từ TTO, nơi `data` là priority). Khi `priority` thành cột riêng, các chỗ này phải chuyển sang cột mới:
- `common/components/data/DbLayer.php` (`getListByTerm`, `buildListByTerm`, các chỗ gán `'prior'`),
- `common/components/data/RedisLayer.php` (khoảng dòng 574, dựng menu với `TERM_ORDER_PRIMARY`),
- `common/behaviors/PriorBehavior.php` và `backend/modules/content/behaviors/PriorBehavior.php` (luật "mỗi term chỉ một bài ở nấc 4": bỏ nếu site không dùng nấc 4),
- nhãn "Priority 1..4" và `getTermOrder()`, `getTermOrderV2()` trong `backend/modules/content/config/Constant.php` (hai nhánh của `getTermOrderV2()` đang trả về giống hệt nhau).

Dữ liệu hiện tại (07/12/2026): 207 dòng `data=1`, không bài nào có hai dòng `data=1`, không có dòng `data` 2 đến 4. Khi thêm cột `priority`, backfill `priority = data` để các block đang chạy ở frontend không đổi nội dung; sau đó biên tập viên chỉnh `priority` độc lập.

## 7. Mô hình DB theo bản đã chốt

Quy ước: tiền tố `zyz_` được lược bỏ. Đường liền là khóa ngoại thật. Dấu `*` ghi chú thay đổi so với hiện tại.

```mermaid
erDiagram
    %% 07122026 Final proposal after owner decisions, not migrated yet.

    ARTICLE ||--o{ ARTICLE_META : "article_id (FK, unique with meta_key)"
    ARTICLE ||--o{ ARTICLE_TERM : "article_id (FK)"
    TERM ||--o{ ARTICLE_TERM : "term_id (FK)"
    TAXONOMY ||--o{ TERM : "taxonomy_id (FK)"
    TERM ||--o{ TERM : "parent"
    ARTICLE ||--o{ TAG_RELATIONSHIP : "article_id (FK)"
    TAG ||--o{ TAG_RELATIONSHIP : "tag_id (FK)"
    ARTICLE ||--o{ ARTICLE_RESOURCE : "article_id (FK)"
    RESOURCE ||--o{ ARTICLE_RESOURCE : "resource_id (FK)"
    ARTICLE ||--o{ ARTICLE_REVISION : "article_id (FK)"
    ARTICLE ||--o{ ARTICLE_TRANSFER : "article_id (FK, later)"

    ARTICLE {
        bigint id PK
        varchar type "validated by PHP enum ContentType *"
        varchar title
        varchar slug
        longtext content
        longtext body "plain text"
        longtext content_filtered
        smallint status
        int version "optimistic lock + revision number *"
        int views
        int published_at
        int created_by "author, others are view-only (RBAC rule) *"
        int updated_by
        int created_at
        int updated_at
    }

    ARTICLE_META {
        bigint id PK
        bigint article_id FK
        varchar meta_key "unique with article_id *"
        varchar value_type "string|int|bool|json *"
        text meta_value "priority = home page 1..3 lives here"
        bigint meta_int "indexed copy for numeric keys *"
    }

    ARTICLE_TERM {
        bigint id PK
        bigint article_id FK
        bigint term_id FK
        tinyint data "1 primary term, 0 secondary (unchanged)"
        tinyint priority "0 normal, 1..3 per site, index (term_id, priority) *"
        smallint sort "optional order inside a block *"
    }

    TAXONOMY {
        bigint id PK
        varchar name
        varchar type
    }

    TERM {
        bigint id PK
        bigint taxonomy_id FK
        bigint parent
        varchar name
        varchar slug
        int order
        int status
    }

    TAG {
        bigint id PK
        varchar name
        varchar slug
        int frequency
    }

    TAG_RELATIONSHIP {
        bigint id PK
        bigint tag_id FK "unique with article_id *"
        bigint article_id FK
    }

    RESOURCE {
        int id PK
        varchar path
        varchar type
        varchar hash
        int width
        int height
    }

    ARTICLE_RESOURCE {
        bigint id PK
        bigint article_id FK
        int resource_id FK
        varchar grp "thumbnail|inline|slideshow|files *"
        smallint sort
        varchar caption
    }

    ARTICLE_REVISION {
        bigint id PK
        bigint article_id FK
        int version
        varchar title
        longtext content
        json meta_snapshot
        int created_by
        int created_at
        varchar note
    }

    ARTICLE_TRANSFER {
        bigint id PK
        bigint article_id FK
        int from_user_id
        int to_user_id
        smallint before_status
        smallint after_status
        tinyint kind "1 role, 2 user, 3 status"
        varchar note
        int created_at
    }
```

### Thay đổi so với hiện tại

| Bảng | Thay đổi | Giải quyết |
|---|---|---|
| `article` | thêm `version`; bỏ `view`, `name`, `category_id` (sau khi grep); `type` được enum PHP kiểm tra | ghi đè khi sửa đồng thời, cột trùng nghĩa, giá trị `type` sai |
| `article_meta` | unique `(article_id, meta_key)`, thêm `value_type`, `meta_int` (index), ghi bằng upsert | trùng key, N+1, không lọc số |
| `article_term` | thêm `priority` (+ index `(term_id, priority)`), tuỳ chọn `sort`; `data` giữ nguyên | priority theo từng term, tách khỏi cờ term gốc |
| `tag_relationship` | unique `(tag_id, article_id)` và khóa ngoại | gắn trùng tag, mồ côi dữ liệu |
| `article_attachment` | thay bằng `article_resource` (nhóm + sort) | media thống nhất qua Resource tool |
| `article_revision` | bảng mới | không mất nội dung khi sửa đè |
| `article_transfer` | bảng mới, làm sau (backlog workflow) | lịch sử và workflow |

`Metable` nên thành trait/behavior thật dùng chung cho `Article`, `Page` và các loại sau, thay vì class rỗng.

### Thứ tự thực hiện gợi ý (mỗi bước một migration, không phá dữ liệu cũ)

1. `article_meta`: dọn dòng trùng, thêm unique, `value_type`, `meta_int`; đổi `savePendingMeta()` sang upsert.
2. `article_term.priority`: thêm cột và index, backfill `priority = data`; chuyển các nơi đọc `data` (mục 6) sang `priority`; thêm UI chuột phải chọn priority và rule validate một term gốc; reindex feed.
3. `tag_relationship`: dọn trùng, thêm unique và khóa ngoại.
4. `article.version`, `article_revision`, RBAC Rule "không phải author thì chỉ xem".
5. `article_resource` thay `article_attachment`.
6. Enum `ContentType`.
7. Grep toàn bộ nơi còn gọi `view`, `name`, `category_id`; báo danh sách trước khi drop; sau đó drop.
8. (Sau) `article_transfer` và chức năng xếp trang.

### Rủi ro cần lưu ý

- Bước 2 chạm cả frontend lẫn feed Redis (`FeedIndexer`, `RedisLayer`); phải reindex và chạy lại test.
- Bài cũ phải tiếp tục lưu được không lỗi (không bắt buộc `article_category`, không validate filekit, bài chưa có term gốc vẫn lưu được).
- Bước 7 chỉ drop khi grep xác nhận không còn chỗ đọc (code, template, feed, test, `DbLayer`).
- Fixtures test và `docs/database-erd.md` phải cập nhật cùng migration.
