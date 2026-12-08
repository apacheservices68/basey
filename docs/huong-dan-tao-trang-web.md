# Hướng dẫn tạo một trang web hoàn chỉnh (ví dụ: trang tin tức `news`)

Tác giả: Banh Vinh <apacheservices68@gmail.com>
Cập nhật: 06/12/2026

Tài liệu này nhắc lại **toàn bộ quy trình** từ lúc dựng môi trường, tạo dữ liệu trong backend (term, menu, block, page) đến khi trang chạy ở frontend. Ví dụ xuyên suốt là trang tin tức `news` chạy ở `http://news.localhost`.

## Cách đọc độ tin cậy

Mỗi khẳng định kỹ thuật được gắn một ký hiệu:

| Ký hiệu | Nghĩa |
|---|---|
| ✅ | Đã chạy/kiểm tra thật trên dự án này (HTTP, DB, log). |
| 📖 | Đọc từ code, hiểu được luồng nhưng chưa chạy thử riêng phần đó. |
| ❓ | Chưa biết hoặc chưa kiểm tra. Cần xác minh trước khi tin. |

---

## Mục lục

1. [Bức tranh tổng thể](#1-bức-tranh-tổng-thể)
2. [Khái niệm và quy ước đặt tên](#2-khái-niệm-và-quy-ước-đặt-tên)
3. [Luồng xử lý khi người dùng truy cập (từ A đến Z)](#3-luồng-xử-lý-khi-người-dùng-truy-cập-từ-a-đến-z)
4. [Bước 0: Dựng môi trường Docker](#4-bước-0-dựng-môi-trường-docker)
5. [Bước 1: Cấu hình ENV và tên miền](#5-bước-1-cấu-hình-env-và-tên-miền)
5b. [Ví dụ từ A đến Z: có `baochi.com`, thêm site con `news.baochi.com`](#5b-ví-dụ-từ-a-đến-z-thêm-site-con-newsbaochicom)
6. [Bước 2: Backend, dữ liệu nền (taxonomy, term, menu, bài viết)](#6-bước-2-backend-dữ-liệu-nền-taxonomy-term-menu-bài-viết)
7. [Bước 3: Backend, tạo Block](#7-bước-3-backend-tạo-block)
8. [Bước 4: Backend, tạo Page và ghép Block](#8-bước-4-backend-tạo-page-và-ghép-block)
9. [Bước 5: Frontend, URL, render và kiểm tra](#9-bước-5-frontend-url-render-và-kiểm-tra)
10. [Bước 6: Dữ liệu Redis cho block "featured"](#10-bước-6-dữ-liệu-redis-cho-block-featured)
11. [Tạo template, layout, block mới (cho lập trình viên)](#11-tạo-template-layout-block-mới-cho-lập-trình-viên)
12. [Checklist tạo một site mới](#12-checklist-tạo-một-site-mới)
13. [Xử lý sự cố (đã gặp thật)](#13-xử-lý-sự-cố-đã-gặp-thật)
14. [Phụ lục: URL, tài khoản, vị trí code, bảng DB](#14-phụ-lục)
15. [Những điều chưa chắc](#15-những-điều-chưa-chắc)

---

## 1. Bức tranh tổng thể

Dự án là CMS Yii2 (kiến trúc "Zyz", kế thừa từ CMS Yii1 của hệ thống báo chí cũ). Có 4 ứng dụng:

| App | Vai trò | Thư mục |
|---|---|---|
| backend | Quản trị: tạo term, menu, block, page, bài viết | `backend/` |
| frontend | Trang công khai cho độc giả | `frontend/` |
| api | REST API | `api/` |
| console | Lệnh nền (migrate, seed, build dữ liệu) | `console/` |

Phần **giao diện** của frontend nằm ở thư mục `template/`, không nằm trong `frontend/views`. Mỗi "app/site" (ví dụ `news`) có một thư mục layout và một bộ block riêng.

```
Backend (ghép trang)                        Frontend (hiển thị)
┌─────────────┐   ┌───────────────┐        ┌─────────────────────────────┐
│ Page        │──<│ Placement     │>──┐    │ URL → slug → Page           │
│ (slug,      │   │ (region,      │   │    │  → layout (main/detail/...) │
│  layout,    │   │  order,       │ ┌─▼──┐ │  → từng region              │
│  display_   │   │  status)      │ │Block│ │  → từng block (widget)     │
│  type)      │   └───────────────┘ │(loại│ │  → params (JSON)           │
└─────────────┘                     │+JSON)│ └─────────────────────────────┘
                                    └──────┘
```

- **Page** (`zyz_dynamic_page`): một trang, có `slug`, `layout`, `display_type`.
- **Block** (`zyz_block`): một thành phần (menu, danh sách tin nổi bật, HTML tự do...). Gồm `type` và `params` (JSON).
- **Placement** (`zyz_dynamic_page_block`): "đặt block X vào region Y của page Z, thứ tự N, bật/tắt".
- **Term** (`zyz_term`): chuyên mục tin tức. Bài viết gắn với term qua `zyz_article_term`.

Sơ đồ bảng đầy đủ xem [database-erd.md](database-erd.md).

---

## 2. Khái niệm và quy ước đặt tên

### 2.1. App slug (slug của site)

Mỗi tên miền ứng với một **app slug** (`news`, `bhd`, `defaults`). Ánh xạ được khai báo trong `.env`:

```
APP_CONFIG_DEFAULT="http://yii2-starter-kit.localhost,defaults|http://bhd.localhost,bhd|http://news.localhost,news"
```

Định dạng: `domain,slug|domain,slug|...` ✅. Lưu ý domain **gồm cả `http://`** (xem [mục 3.4](#34-năm-hàm-helper-và-vai-trò-từng-hàm)).

### 2.2. Slug của page

```
{app slug} - {loại trang} [ - {thiết bị} ]
   news    -    home       -  mobile      →  news-home-mobile
```

- Loại trang đã dùng: `home`, `detail`, `search`, `tag`, `signin` ✅ (khai báo trong `APP_PREFIX`: `home,detail,search,tag,home-mobile,detail-mobile,mobile`).
- Hậu tố thiết bị: `-mobile`, `-tablet`. Nếu không có trang riêng cho thiết bị thì hệ thống lùi về trang `pc` ✅.
- Trang chuyên mục (category) theo quy ước Yii1: `news-{slug của term}` 📖 (xem [mục 6.2](#62-term-chuyên-mục)).

### 2.3. Layout và display_type

- **Layout** là bộ giao diện (`news`, `defaults`, `ttc`...), khai báo ở `template/desktop/{layout}/layouts/info.ini` ✅.
- **display_type** là loại màn hình trong layout đó, lấy từ mục `[types]` trong `info.ini`. Layout `news` có: `main`, `detail`, `category`, `keyword`, `blank` ✅.
- Khi render, frontend ghép đường dẫn `path_layout + '/' + display_type` → ví dụ `template/desktop/news/layouts/main.php` 📖.

### 2.4. Region

Region là "vị trí" trong layout, khai báo ở mục `[regions]` của `info.ini`. Layout `news` ✅:

| id | Tên | Slug (`region_key`) |
|---|---|---|
| 0 | Navigation | `navigation` |
| 1 | Container | `container` |
| 2 | Footer | `footer` |
| 3 | Ads | `ads` |

**Cảnh báo quan trọng** ✅: một region chỉ được hiển thị nếu file layout **gọi** `BlockRenderTemplateWidget` cho region đó. Trong [main.php của layout news](../template/desktop/news/layouts/main.php), chỉ region `0` và `1` được gọi, còn `2` (Footer) và `3` (Ads) đang bị comment. Block đặt ở region 3 vẫn có thể hiện nếu một block khác tự gọi (các view của block `featured` gọi `getBlocksByPageRegion($page['id'], '3')`) 📖.

### 2.5. Ba cách phân loại bài viết (dễ nhầm)

| Cách | Bảng | Dùng ở đâu |
|---|---|---|
| **Category** (`ArticleCategory`) | `zyz_article_category` | Bài viết có đúng 1 `category_id`, là phân loại gốc của starter-kit |
| **Term** | `zyz_term` + `zyz_article_term` | Chuyên mục của CMS Zyz, 1 bài nhiều term, mỗi liên kết có độ ưu tiên `data` |
| **Tag** | `zyz_tag` + `zyz_tag_relationship` | Thẻ tự do |

Khi sinh khóa danh sách cho frontend, hệ thống tạo khóa theo cả ba loại (cat, term, tag) ✅ ([helpers.php `getKeys()`](../common/helpers.php)).

### 2.6. Block và `params`

- Mỗi block có `type` (`menu`, `featured`, `html`, `detail`, `authenticate`).
- `params` là **JSON** ✅ (từ 06/12/2026; dữ liệu cũ dạng `base64(serialize())` vẫn đọc được qua `BlockParamsCodec`).
- Mỗi loại block có tham số riêng (hàm `params()` của class block):

| Loại | Tham số | Ghi chú |
|---|---|---|
| `html` | `html` | Chèn HTML tự do ✅ |
| `menu` | `menu_id`, `display_device` | `menu_id` là **key** của menu trong `zyz_widget_menu` ✅ |
| `featured` | `dataSource`, `items[]`, `viewFile` | Mỗi item: `prior`, `type`, `number`, `term` (id term, `-1` = không chọn) ✅ |
| `detail` | `choice`, `number`, `viewFile` | Hiển thị chi tiết bài viết 📖 |

---

## 3. Luồng xử lý khi người dùng truy cập (từ A đến Z)

Đây là phần quan trọng nhất để hiểu **vì sao một URL ra đúng một trang**. Có hai trường hợp: `abc.com/` (trang chủ gốc) và `abc.com/slug.htm` (trang page-builder).

### 3.1. Phần chung: từ trình duyệt tới ứng dụng Yii

```
Trình duyệt ── http://news.localhost/home.htm
   │
   ▼  (1) nginx: khớp server_name → vhost FRONTEND, root = /app/frontend/web
      try_files $uri /index.php?$args   → chuyển cho PHP-FPM        ✅
   ▼  (2) frontend/web/index.php
      nạp autoload → common/env.php (đọc .env) → Yii → bootstrap
      → gộp config (common base+web, frontend base+web) → Application->run()
   ▼  (3) UrlManager (pretty URL, suffix ".htm")
      → quyết định "route" (controller/action) và tham số             ✅
```

Điều kiện (1): tên miền **phải có trong `server_name`** của vhost frontend ([vhost.conf](../docker/nginx/vhost.conf)). Nếu thiếu, nginx đẩy sang vhost mặc định (API) và bạn bị chuyển tới `/site/docs` ✅ (đã gặp thật).

### 3.2. Trường hợp A: `http://abc.com/` (đường dẫn rỗng)

```
(3) UrlManager: đường dẫn rỗng → defaultRoute = "site/index"    ✅ frontend/config/web.php
 ▼
(4) SiteController::actionIndex()
      → $this->render('index')     ← view mặc định của starter-kit
```

**Không có hàm helper nào trong 5 hàm được gọi** ✅. Hai dòng định tuyến sang page-builder đang bị comment trong [SiteController::actionIndex](../frontend/controllers/SiteController.php):

```php
//        $slug = detectPageSlug('home');
//        return parent::renderPageSlug($slug);
```

Hệ quả đã thấy thật ✅: `http://news.localhost/` và `http://yii2-starter-kit.localhost/` cho ra **cùng một trang** (cùng 33190 byte), không phải trang `news-home`.

> Muốn `/` hiển thị page-builder: bỏ comment hai dòng trên. `SiteController` đã kế thừa `FrontendController` nên gọi `parent::renderPageSlug()` được 📖. Sau đó trang gốc của mỗi tên miền sẽ là `{app}-home`.

### 3.3. Trường hợp B: `http://abc.com/slug.htm` (ví dụ `/home.htm`)

Đây là đường chính của page-builder. Đánh số theo thứ tự thực thi:

```
(3) UrlManager
    - bỏ đuôi ".htm" (suffix)
    - duyệt rules theo thứ tự: sitemap.* → login → register → '<slug>'  ✅ _urlManager.php
    - '/home.htm' khớp '<slug>' → route "page/view", slug = "home"
 ▼
(4) PageController::actionView($slug = 'home')                     ✅ code
    - làm sạch: fn_clean_input(plainText($slug))
    - nếu URL có tham số ?ajax=...  → renderPageSlug($slug) thẳng (không thêm tiền tố domain)
    - ngược lại → renderPageSlug( detectPageSlug($slug) )
 ▼
(5) detectPageSlug('home')                       ← HÀM helper số 3
      ├─ detectDomain()   → "http://news.localhost"      ← HÀM helper số 1
      ├─ getDomains()     → ["http://news.localhost"=>"news", ...]  ← HÀM helper số 2
      └─ kết quả: "news" . "-" . "home" = "news-home"
 ▼
(6) FrontendController::renderPageSlug('news-home')   (method, KHÁC hàm helper cùng tên)
    - nếu là POST mang khóa bí mật APP_PAGE_SECRET → trả tham số trang (dành cho AJAX nội bộ)
    - nếu ?ajax=...--- → processAjax (render riêng một block)
    - ngược lại → processPage(...)
 ▼
(7) FrontendController::processPage($controller, 'news-home', ...)
    a. $dv = detectDevice()                           ← HÀM helper số 4
         "pc" → giữ nguyên;  "mobile"/"tablet" → slug .= "-mobile"/"-tablet"
    b. getPageBySlug(slug)  — tìm trong DB (có cache 7200s), chỉ lấy page status = active
    c. không thấy → thử lại bằng slug pc (không hậu tố thiết bị)
    d. vẫn không thấy → ném HttpException 404
         PageController bắt lỗi này, thử tìm trong bảng "Page" tĩnh (zyz_page) theo slug GỐC
         ("home", không có tiền tố), không có nữa thì mới trả 404 thật
 ▼
(8) buildRawPage($page, $device)
    - tìm thư mục layout theo $page['layout'] ("news") và thiết bị
    - ghép "{path_layout}/{display_type}" → ví dụ .../news/layouts/main
    - gán title, description, keywords của page cho controller
    - renderPage(): render file layout đó, truyền biến $page
 ▼
(9) File layout (ví dụ main.php) gọi, cho TỪNG region đã được viết trong file:
      BlockRenderTemplateWidget::widget(['page'=>$page, 'region'=>'0'])
      BlockRenderTemplateWidget::widget(['page'=>$page, 'region'=>'1'])
 ▼
(10) BlockRenderTemplateWidget cho một region
    - dbHelper->getBlocksByPageRegion(page_id, region)
        → lấy các placement status = active, sắp theo block_order (cache theo (page, region))
        → mỗi placement trả về dữ liệu block (cache theo id block)
    - với từng block: blockRender():
        · tìm class theo block.type
          (@common/blocks/{type} nếu có, không thì TemplateHelpers::getDetailBlockById(type, layout, device))
        · gọi  $class::widget(['block'=>..., 'page'=>...])
 ▼
(11) Class block (ví dụ MenuBlock, Featured)
    - đọc params:  ZyzHelpers::b64_serialize_decode($this->block['params'])  → mảng (JSON)
    - lấy dữ liệu (menu từ zyz_widget_menu, danh sách bài từ Redis...)
    - render view của block (template/.../blocks/{type}/views/*.php)
 ▼
(12) HTML ghép từ các region → trả về trình duyệt
```

Nếu một bước trong chuỗi này không thành, đây là chỗ cần xem:

| Triệu chứng | Bước nghi ngờ |
|---|---|
| Bị chuyển `/site/docs` hoặc JSON `{"error":"Page not found."}` | (1) tên miền chưa có trong `server_name` |
| 404 "Oops! Page not found!" | (5)/(7): sai domain trong `APP_CONFIG_DEFAULT`, hoặc chưa có page đúng slug, hoặc page `status` không active |
| 500 `InvalidConfigException` ở `DbMenu` | (11): `menu_id` của block menu không có trong `zyz_widget_menu` |
| Trang lên nhưng thiếu một vùng | (9): layout không gọi region đó (xem [2.4](#24-region)) |
| Trang lên nhưng danh sách bài trống | (11): chưa nạp dữ liệu Redis, xem [mục 10](#10-bước-6-dữ-liệu-redis-cho-block-featured) |

### 3.4. Năm hàm helper và vai trò từng hàm

Tất cả nằm trong [common/helpers.php](../common/helpers.php).

#### `detectDomain($http = true)` ✅
Trả về `protocol + host` hiện tại, **bỏ cổng**.
- Host lấy từ `$_SERVER['HTTP_HOST']`, nếu thiếu thì `SERVER_NAME`, mặc định `localhost`.
- Protocol là `https://` nếu `HTTPS` bật hoặc header `X-Forwarded-Proto` là `https`, ngược lại `http://`.
- Ví dụ: `http://news.localhost:8080/x` → `http://news.localhost`.
- Tham số `$http` hiện không được dùng.

#### `getDomains()` ✅
Trả bảng tra `domain → app slug`. Thực chất là `z()->dbHelper->getApps(0)`, và hàm này gọi `loadConfig()` → `AppRegistry::domains()`. Nguồn: bảng `zyz_app` (cột `domain`, `status = 1`) ghi đè biến `APP_CONFIG_DEFAULT` trong `.env`; `.env` là dự phòng ✅ (xem [5b, bước 2](#5b-ví-dụ-từ-a-đến-z-thêm-site-con-newsbaochicom)).
- Kết quả được cache 3600 giây (`loadConfig()`), nên **sửa `.env` xong phải xóa cache** hoặc chờ.
- Docblock ghi "(page and term)" nhưng hiện chỉ ánh xạ domain → app. Quan hệ với term nằm ở `ZyzHelpers::getListForSort()` (code Yii1, nghi đã chết, xem [mục 15](#15-những-điều-chưa-chắc)).

#### `detectPageSlug($slug)` ✅
Ghép tiền tố app vào slug:
```php
return isset(getDomains()[$domain]) ? getDomains()[$domain] . '-' . $slug : $slug;
```
- Domain có trong bảng → `news` + `-` + `home` = `news-home`.
- Domain **không** có trong bảng → giữ nguyên `home`.
- Nơi gọi: `PageController` (mọi `/<slug>.htm`), `SiteController` (`'home'`, đang comment), `ViewController` (`'detail'`, trang chi tiết bài viết), layout `user.php` của news (`'signin'`).

#### `renderPageSlug($slug)` (hàm global) ✅
Làm ngược lại `detectPageSlug`: gỡ tiền tố app khỏi slug (`news-home` → `home`).
- **Không được gọi ở đâu cả** (đã tìm toàn bộ code, trừ `vendor`/`packages`).
- Đừng nhầm với method `FrontendController::renderPageSlug()`, là hàm khác cùng tên và là hàm thực sự chạy (bước 6).

#### `detectDevice($check_cookie = true)` ✅
Trả `pc`, `mobile` hoặc `tablet`:
- Nếu `getenv('VARNISH_ENABLE') == 0` (kể cả khi biến không tồn tại, vì `false == 0`): dùng `lib\single\MobileDetector`. Máy tính bảng được coi là `pc`; điện thoại là `mobile`.
- Ngược lại đọc header `X-DEVICE` do Varnish gắn: `mobile-tablet` → `tablet`; `mobile-smart/android/iphone/wp/other` → `mobile`; còn lại `pc`.
- `.env` hiện **không** có `VARNISH_ENABLE`, nên đang dùng `MobileDetector`.
- Dùng ở: `processPage` (hậu tố slug) và `BlockRenderTemplateWidget` (chọn class block desktop hay mobile).

#### Quan hệ giữa 5 hàm

```
              ┌────────────── detectDomain() ──┐
URL slug ───► detectPageSlug() ──► getDomains() │      → "news-home"
                    ▲   (gọi cả hai hàm trên)  ─┘
                    │ ngược lại: renderPageSlug()  (không dùng)
processPage:  detectDevice() ──► thêm "-mobile"/"-tablet" ──► tìm page theo slug
```

Hai trục độc lập: **tên miền** quyết định tiền tố app, **thiết bị** quyết định hậu tố. Slug cuối cùng là `{app}-{loại}[-{thiết bị}]`.

### 3.5. Các URL khác của frontend

| URL | Route | Ghi chú |
|---|---|---|
| `/` | `site/index` | Trang starter-kit, không qua page-builder ✅ |
| `/<slug>.htm` | `page/view` | Đường chính của page-builder ✅ |
| `/article/<slug>.htm` | `view/index` (ViewController) | Gọi `detectPageSlug('detail')` → cần page **`{app}-detail`** ✅. Hiện chưa có page này nên trả 404 ✅ |
| `/article/view/<slug>.htm` | `article/view` | Trang bài viết có sẵn của starter-kit, không qua page-builder, đang trả 200 ✅ |
| `/article/index.htm` | `article/index` | Danh sách bài viết starter-kit 📖 |
| `/login.htm`, `/register.htm` | module `user` | 📖 |
| `/sitemap.xml`, `.txt`, `.xml.gz` | `site/sitemap` | Không có đuôi `.htm` ✅ |

Mọi URL (trừ sitemap) **bắt buộc có đuôi `.htm`** ✅.

---

## 4. Bước 0: Dựng môi trường Docker

Máy host không có PHP/composer; mọi thứ chạy trong Docker ([docker-compose.yml](../docker-compose.yml)). Lệnh theo [CLAUDE.md](../CLAUDE.md):

```bash
cp .env.dist .env                                          # chỉ lần đầu
docker compose up -d --build
docker compose exec app composer install                   # cài vào thư mục packages/
docker compose exec app php console/yii migrate/up --interactive=0
docker compose exec app php console/yii app/setup --interactive=0
```

`app/setup` ✅ (xem [AppController::actionSetup](../console/controllers/AppController.php)) làm lần lượt:
1. đặt quyền ghi, sinh khóa vào `.env`;
2. `migrate/up` (common), `rbac-migrate`, migration của `mdm/admin`, và migration của module page-builder (`@backend/modules/pb/migrates`);
3. nạp dữ liệu mẫu: page-builder (`seed-pb`), quyền (`seed-permission`), term (`seed-term`), ảnh mẫu, tài nguyên, tag, bài viết.

Build CSS/JS cho frontend/backend (nếu thiếu thì `/assets/*/style.css|app.js` bị 404):

```bash
docker compose run --rm -u 1000 -e HOME=/tmp -e NODE_OPTIONS=--openssl-legacy-provider node \
  sh -c 'npm install --legacy-peer-deps && npm run build'
```

Tên miền `*.localhost` thường tự trỏ về máy bạn; nếu không, thêm vào `/etc/hosts`:
```
127.0.0.1 news.localhost bhd.localhost yii2-starter-kit.localhost backend.yii2-starter-kit.localhost
```

Các dịch vụ: mysql (`db`), redis, rabbitmq, nginx, app, worker. `mailpit` (UI mail tại http://localhost:8025) đang được comment trong `docker-compose.yml`, bỏ comment khi cần thử gửi mail.

---

## 5. Bước 1: Cấu hình ENV và tên miền

Với một site mới tên `news`, cần sửa **3 nơi** và làm **2 việc sau cùng**.

### 5.1. `.env`

| Biến | Ý nghĩa | Ví dụ |
|---|---|---|
| `APP_CONFIG_DEFAULT` | Ánh xạ `domain,app-slug` ngăn cách bởi `\|` | `http://news.localhost,news` ✅ |
| `APP_PREFIX` | Danh sách "loại trang" để suy ra domain ở danh sách trang backend | `home,detail,search,tag,...` ✅ |
| `APP_DOMAIN_DEFAULT` | Domain mặc định (hiển thị ở cột Domain khi không khớp) | `http://yii2-starter-kit.localhost` ✅ |
| `APP_ID_DEFAULT` | Id app dùng cho khóa danh sách `latest` | `1` ✅ |
| `APP_CACHE_DEFAULT_TIMESTAMP` | TTL cache page/block (giây) | `7200` ✅ |
| `FRONTEND_HOST_INFO`, `BACKEND_HOST_INFO`... | URL gốc từng app | ✅ |
| `DB_DSN`, `DB_TABLE_PREFIX` | Kết nối DB, tiền tố bảng `zyz_` | ✅ |
| `REDIS_HOST`, `REDIS_PORT`, `REDIS_DB` | Redis | ✅ |

> Domain trong `APP_CONFIG_DEFAULT` phải **khớp tuyệt đối** với `detectDomain()`: có `http://`, không có cổng. Truy cập bằng `https://news.localhost` sẽ **không khớp** `http://news.localhost`, khi đó slug mất tiền tố (`home` thay vì `news-home`) ✅. Domain khai báo trong bảng `zyz_app` thì không bị lỗi này vì tự khớp cả hai giao thức.

### 5.2. nginx: `docker/nginx/vhost.conf`

Thêm tên miền vào `server_name` của khối FRONTEND ✅:

```nginx
server_name yii2-starter-kit.localhost bhd.localhost news.localhost yii2-starter-kit.internal;
```

### 5.3. Hai việc sau cùng (rất dễ quên) ✅

1. **Restart nginx**, không chỉ reload:
   ```bash
   docker compose restart nginx
   ```
   File `vhost.conf` được bind-mount theo từng file; khi trình soạn thảo/`sed -i` tạo file mới (inode mới) thì container vẫn thấy bản cũ, `nginx -s reload` không đủ.
2. **Xóa cache** (hoặc chờ 1 giờ) để `getDomains()` đọc lại `.env`: `docker compose exec app php console/yii cache/flush-all` 📖 (lệnh có sẵn của Yii, chưa chạy riêng).

---

## 5b. Ví dụ từ A đến Z: thêm site con `news.baochi.com`

**Tình huống:** bạn đã có `baochi.com` (site chính). Giờ muốn thêm `news.baochi.com` là một site tin tức riêng, dùng chung code và DB.

Nguyên tắc cốt lõi ✅: **một code, một DB, nhiều tên miền**. Mỗi tên miền được gán một *app slug*; slug đó làm tiền tố cho các page (`{app}-home`...). Không cần nhân bản code hay tạo database mới.

Trong ví dụ dùng quy ước (tên tự đặt, đổi được):

| Tên miền | App slug | Layout dùng | Page gốc |
|---|---|---|---|
| `baochi.com` | `baochi` | `defaults` (hoặc layout riêng của bạn) | `baochi-home` |
| `news.baochi.com` | `news` | `news` | `news-home` |

> Lưu ý ✅: **app slug** (tiền tố page) và **layout** (thư mục `template/desktop/{layout}`) là hai thứ khác nhau. Trùng tên `news` ở đây chỉ là tiện. Một page `baochi-home` vẫn có thể chọn layout `news`.

### Bước 1. DNS (ngoài code)

Tạo bản ghi trỏ về cùng máy chủ với `baochi.com`:

```
news.baochi.com.   A   <IP máy chủ>      # hoặc CNAME baochi.com.
```
Hoặc một bản ghi wildcard `*.baochi.com`. ❓ Chưa thử trên máy chủ thật.
Ở máy dev, dùng `*.localhost` (tự trỏ về 127.0.0.1) hoặc thêm vào `/etc/hosts`.

### Bước 2. Khai báo domain → app slug (DB ghi đè `.env`)

Nguồn cấu hình, theo thứ tự ưu tiên ✅ (class [AppRegistry](../common/components/app/AppRegistry.php)):

1. **Bảng `zyz_app`** (các dòng `status = 1` có `domain`): ghi đè hoặc bổ sung.
2. **`.env`** `APP_CONFIG_DEFAULT`: nền và dự phòng. DB trống, dòng bị tắt, hoặc DB lỗi thì dùng `.env`.

**Cách A (khuyên dùng): thêm một dòng vào `zyz_app`** (qua backend hoặc SQL)

| Cột | Giá trị ví dụ | Ghi chú |
|---|---|---|
| `name` | `News BaoChi` | Tên hiển thị, tự đặt |
| `slug` | `news` | App slug, tiền tố của page (`news-home`) |
| `domain` | `news.baochi.com` | Host thuần, tự chuẩn hóa chữ thường, bỏ `http(s)://`, cổng, đường dẫn. **Duy nhất** |
| `status` | `1` | `1` bật, `0` tắt |

Chỉ cần ghi host: hệ thống tự khớp cả `http://` và `https://` ✅, nên hết lỗi mất tiền tố do giao thức (khi đứng sau proxy vẫn cần header `X-Forwarded-Proto`). Lưu bằng model `common\models\App` thì cache tự xóa ✅. Quản lý ở backend: **System → Apps (domains)** (http://backend.yii2-starter-kit.localhost/pb/app/index) ✅. Form tạo nằm ngay trên danh sách; lưu hoặc xóa đều tự xóa cache. Cột "Pages" cho biết có bao nhiêu page đang mang tiền tố slug đó. Slug chỉ gồm chữ, số, `_` (không có `-`, vì slug page tách tiền tố ở dấu `-` đầu tiên). Nếu sửa bằng SQL thì chạy `cache/flush-all`.

Hoặc SQL:

```sql
INSERT INTO zyz_app (name, slug, domain, status, description, created_at, updated_at)
VALUES ('News BaoChi', 'news', 'news.baochi.com', 1, 'News BaoChi', UNIX_TIMESTAMP(), UNIX_TIMESTAMP());
```

**Cách B (dự phòng): `.env`**

```
APP_CONFIG_DEFAULT="http://baochi.com,baochi|http://news.baochi.com,news"
```
Ở cách này domain phải có đúng giao thức (`https://...` nếu chạy HTTPS), không cổng, không dấu `/` cuối ✅.

Lưu ý về hành vi ✅ (đã chạy thử):
- DB ghi đè `.env` cho cùng domain (đổi slug trong DB → có hiệu lực ngay).
- **Tắt dòng trong DB (`status = 0`) không làm domain biến mất nếu `.env` vẫn còn domain đó**: nó lùi về giá trị của `.env`. Muốn gỡ hẳn, phải gỡ ở cả hai nơi.
- DB lỗi: ghi cảnh báo vào log và chạy bằng `.env`.
- Hai dòng seed ban đầu: `bhd.localhost → bhd` và `news.localhost → news` (migration `m261206_120000_app_domain`). Dòng `default` chưa có domain nên bị bỏ qua, vì slug `default` lệch với `defaults` trong `.env`.

Đồng thời kiểm tra `FRONTEND_HOST_INFO` ✅ vẫn đúng với site chính.

### Bước 3. nginx: nhận tên miền mới

Trong `docker/nginx/vhost.conf` (hoặc vhost trên máy chủ thật), thêm tên miền vào `server_name` của khối frontend:

```nginx
server_name baochi.com news.baochi.com;
```
Sau đó `docker compose restart nginx` (xem [5.3](#53-hai-việc-sau-cùng-rất-dễ-quên-)). Trên máy chủ thật dùng `nginx -t && systemctl reload nginx`. Nếu dùng chứng chỉ HTTPS thì chứng chỉ phải bao gồm `news.baochi.com` (hoặc dùng wildcard) ❓.

### Bước 4. Xóa cache cấu hình

Lưu bằng model `App` thì tự xóa cache; sửa bằng SQL hoặc `.env` thì chạy:

```bash
docker compose exec app php console/yii cache/flush-all
```
Vì `getDomains()` cache 3600 giây ✅. Không làm bước này, tên miền mới có thể không được nhận trong 1 giờ.

### Bước 5. Backend: tạo nội dung cho site con

Backend **dùng chung một địa chỉ** cho mọi site (không có backend riêng cho `news.baochi.com`) ✅.

1. **Term** cho site tin tức (`/content/term/create`, taxonomy 1).
2. **Menu** mới, ví dụ key `frontend.vi.news`, ở `/widget/menu/index`.
3. **Block**: menu (`menu_id` = key ở trên), featured, html... ở `/pb/block/create`.
4. **Page** `news-home` ở `/pb/page/create`:
   - `slug = news-home` (**tiền tố `news-` phải đúng app slug ở bước 2**),
   - `layout = news`, `display_type = main`, `status = Active`,
   - ghép block vào region 0 (Navigation) và 1 (Container).
5. Tạo thêm `news-detail` (trang chi tiết bài), page chuyên mục `news-{term}` nếu cần.

Có thể tạo page nhanh bằng cách đặt `parent` là một page đã có rồi dùng nút **Copy blocks from parent page** ✅.

### Bước 6. Kiểm tra

```bash
curl -sI http://news.baochi.com/home.htm | head -1     # kỳ vọng 200
curl -sI http://baochi.com/home.htm | head -1          # page baochi-home; 404 nếu chưa tạo
```

Cùng một đường dẫn `/home.htm` ở hai tên miền cho **hai page khác nhau** (`news-home` và `baochi-home`) ✅. Đây chính là tác dụng của `detectPageSlug()` ([mục 3.4](#34-năm-hàm-helper-và-vai-trò-từng-hàm)):

```
news.baochi.com/home.htm  → detectDomain()="http://news.baochi.com" → "news"   → news-home
baochi.com/home.htm       → detectDomain()="http://baochi.com"      → "baochi" → baochi-home
```

### Bước 7. Trang chủ `/` của site con

`http://news.baochi.com/` hiện **chưa** chạy page-builder (xem [3.2](#32-trường-hợp-a-httpabccom-đường-dẫn-rỗng)): nó ra view `site/index` của starter-kit. Hai cách:
- Dùng `http://news.baochi.com/home.htm` làm trang chủ ✅ (không sửa code).
- Hoặc bỏ comment hai dòng trong `SiteController::actionIndex` để `/` → `{app}-home` 📖. Khi đó **mọi** tên miền đều cần có page `{app}-home`, tên miền chưa cấu hình sẽ dùng slug trần `home`.

### Những điểm cần lưu ý khi chạy nhiều tên miền

- ✅ **Tên miền không có trong `APP_CONFIG_DEFAULT`** → slug không có tiền tố (`home`), thường 404.
- ✅ **Menu, block, term dùng chung** cho mọi site; muốn tách thì đặt tên/key riêng theo site (ví dụ `frontend.vi.news`).
- ✅ **Khóa danh sách Redis dùng chung** ([mục 10](#10-bước-6-dữ-liệu-redis-cho-block-featured)); các block `featured` lọc theo term/độ ưu tiên chứ không theo tên miền. Hai site hiển thị cùng kho bài nếu cấu hình giống nhau.
- ❓ **Cookie/session giữa `baochi.com` và `news.baochi.com`**: chưa kiểm tra có chia sẻ hay không (phụ thuộc `cookieDomain` của `session`/`user`).
- ❓ **Sitemap** (`/sitemap.xml`): chưa kiểm tra có tách theo tên miền không.
- ❓ **Thiết bị mobile**: tạo thêm `news-home-mobile` nếu muốn giao diện riêng, nếu không sẽ lùi về `news-home` ✅.

### Checklist rút gọn

1. ☐ DNS `news.baochi.com` → máy chủ
2. ☐ Thêm dòng `zyz_app` (`domain=news.baochi.com`, `slug=news`, `status=1`), hoặc `.env` `APP_CONFIG_DEFAULT` += `|http://news.baochi.com,news`
3. ☐ nginx `server_name` += `news.baochi.com` (+ HTTPS nếu có) rồi restart/reload
4. ☐ `cache/flush-all`
5. ☐ Backend: term, menu, block, page `news-home` (+ `news-detail`)
6. ☐ Mở `http://news.baochi.com/home.htm`

---

## 6. Bước 2: Backend, dữ liệu nền (taxonomy, term, menu, bài viết)

Đăng nhập backend: http://backend.yii2-starter-kit.localhost/sign-in/login ✅ (tài khoản ở [phụ lục](#14-phụ-lục)).

> Sidebar backend **không có mục** cho module page-builder ✅. Vào thẳng bằng URL ở [phụ lục](#14-phụ-lục).

### 6.1. Taxonomy

Taxonomy là "nhóm" chứa các term. Term và form block `featured` đều mặc định dùng **`taxonomy_id = 1`** ✅. Migration `m261206_110000_seed_taxonomy` đã seed taxonomy `id=1` ("Category") ✅. Không cần tạo thêm cho trang tin tức.

### 6.2. Term (chuyên mục)

- Danh sách: http://backend.yii2-starter-kit.localhost/content/term/index ✅
- Tạo: http://backend.yii2-starter-kit.localhost/content/term/create (form đã sửa sang Bootstrap 4; **chưa thử bấm lưu** ❓)
- Xem (kèm panel "block đang dùng term này"): `/content/term/view?id=ID` ✅

Các trường của term ✅: `name`, `slug`, `description`, `order`, `status`, `parent` (term cha, `0` = gốc), `taxonomy_id`.

Ví dụ trang tin tức, tạo các chuyên mục gốc: **Thời sự** (`thoi-su`), **Thế giới** (`the-gioi`), **Thể thao** (`the-thao`).

Quy ước về trang chuyên mục (kế thừa Yii1, 📖): page có slug `news-the-thao` tương ứng term `the-thao`. Trang xem term có panel "Pages named after this term" tìm theo đúng quy ước này ✅.

### 6.3. Menu (widget menu)

Block loại `menu` hiển thị một menu lấy từ bảng `zyz_widget_menu` theo **key** ✅.

- Danh sách, đồng thời là nơi tạo menu mới (form nằm trên trang danh sách): http://backend.yii2-starter-kit.localhost/widget/menu/index ✅
- Sửa: `/widget/menu/update?id=ID` ✅

Các trường ✅: `key`, `title`, `items` (JSON, soạn bằng trình soạn thảo Ace), `status`.

Ví dụ ✅ (menu đã seed bằng migration `m261206_100003_seed_news_menu`):

```json
[
  {"label": "Trang chủ", "url": "/"},
  {"label": "Thế giới",  "url": "/the-gioi.htm"},
  {"label": "Thể thao",  "url": "/the-thao.htm"}
]
```

Key phải trùng với `menu_id` trong params của block menu (ví dụ `frontend.vi.news`). Nếu thiếu key, **toàn bộ trang bị 500** ✅ (đã chặn bằng cách bắt lỗi trong `MenuBlock`: giờ chỉ để trống menu và ghi log cảnh báo 📖, chưa thử vì menu đã tồn tại).

### 6.4. Bài viết

Backend: `/content/article/index` (tạo/sửa bài). Các trường chính 📖: `title`, `slug` (để trống thì tự sinh), `category_id`, term (chọn ở form, nạp từ `Term` có `taxonomy_id = 1`), `status`, `published_at`, ảnh đại diện/tệp đính kèm, tag, độ ưu tiên.

Bài chỉ xuất hiện ở frontend khi **đã xuất bản** (`status` bật và `published_at` ≤ hiện tại) ✅.

---

## 7. Bước 3: Backend, tạo Block

Thư viện block: http://backend.yii2-starter-kit.localhost/pb/block/index ✅

### 7.1. Tạo block

1. Mở `/pb/block/create`, **chọn loại block** (có ô tìm kiếm) ✅.
2. Điền form theo loại (form lấy từ file `*_block_input.php` của block) ✅.
3. Lưu → chuyển sang trang sửa ✅.

Mẹo: thêm `?layout=news` vào URL (`/pb/block/create?type=featured&layout=news`) để hệ thống tìm class block đúng layout 📖.

### 7.2. Ví dụ các block của trang tin tức

Đây là dữ liệu thật của trang `news-home` ✅:

| Block | Loại | Params chính | Region |
|---|---|---|---|
| `[News] Menu Blocks` | `menu` | `menu_id = frontend.vi.news`, `display_device = 1` | 0 Navigation |
| `[News] Featured Blocks` | `featured` | 3 item (`prior` 1, 2, 3; `number` 1, 1, 3; `term -1`) | 1 Container |
| `[News] Featured Ads Middle` | `html` | HTML quảng cáo | 1 Container (thứ tự 2) |
| `[News] Featured Latest News` | `featured` | `prior 0`, `number 10`, `viewFile = news_latest.php` | 1 Container (thứ tự 3) |
| `[News] Featured Ads` | `html` | HTML quảng cáo | 3 Ads |

### 7.3. Block `featured` và term

Mỗi item của block `featured` là một "ô danh sách bài":

| Tham số | Ý nghĩa |
|---|---|
| `prior` | Độ ưu tiên: `0` mới nhất, `1`-`4` ưu tiên 1-4, `100` xem nhiều nhất ✅ |
| `term` | Id term cần lọc; `-1` = không lọc ✅ |
| `number` | Số bài hiển thị ✅ |
| `viewFile` | File view trong `template/desktop/news/blocks/featured/views/` (`-1` = file cùng tên layout) ✅ |

Cách chọn nguồn bài ✅ ([Featured.php](../template/desktop/news/blocks/featured/Featured.php)):
- `prior = 0` và `term = -1` → danh sách bài **mới nhất** (`latest`);
- `prior = 0` và có `term` → bài thuộc term đó;
- `prior > 0` và không có `term` → bài theo độ ưu tiên;
- có cả hai → bài thuộc term với độ ưu tiên đó;
- `prior = 100` → bài xem nhiều nhất.

### 7.4. Block đang dùng, sửa, xóa

- Mỗi block có 3 tab ✅: **Settings**, **Revisions** (xem và khôi phục phiên bản cũ), **Used on** (các page đang dùng).
- Block đang được đặt vào page thì **không xóa được** ✅ (khóa ngoại RESTRICT); phải gỡ khỏi các page trước.
- Nhân bản block: nút "Duplicate" ở thư viện ✅.

---

## 8. Bước 4: Backend, tạo Page và ghép Block

- Danh sách: http://backend.yii2-starter-kit.localhost/pb/page/index ✅
- Tạo: http://backend.yii2-starter-kit.localhost/pb/page/create ✅
- Sửa (ví dụ trang `news-home`): `/pb/page/update?id=3` ✅

### 8.1. Các trường của page ✅

| Trường | Ý nghĩa |
|---|---|
| `name` | Tên nội bộ (dùng trong backend) |
| `title` | Tiêu đề hiển thị ở frontend |
| `slug` | **Quan trọng**: theo quy ước `{app}-{loại}`, ví dụ `news-home` |
| `description`, `keywords` | SEO |
| `status` | Active / Disable (chỉ page Active mới hiện ở frontend) |
| `layout` | Layout, ví dụ `news` |
| `display_type` | Loại màn hình của layout (`main`, `detail`, `category`...). Danh sách tự đổi theo layout |
| `display_app` | App hiển thị (`all` hoặc một app) |
| `parent` | Page nguồn để **sao chép block** (không phải page cha theo nghĩa cây URL) 📖 |
| `cache_value` | `-1` không cache, `0` cache vĩnh viễn, `>0` số giây |
| `allow_index`, `allow_follow` | Cờ robots |

### 8.2. Các page tối thiểu cho một site tin tức

| Slug | `display_type` | Dùng khi | Hiện có |
|---|---|---|---|
| `news-home` | `main` | `/home.htm` ✅ | ✅ có |
| `news-detail` | `detail` | `/article/<slug>.htm` ✅ | ❌ chưa có → trang bài viết 404 |
| `news-{slug term}` | `category` | trang chuyên mục 📖 | ❌ chưa có |
| `news-signin` | (tùy) | layout `user.php` của news gọi `detectPageSlug('signin')` ✅ | ❌ chưa có |
| `news-search`, `news-tag` | (tùy) | khai báo trong `APP_PREFIX` 📖 | ❌ chưa có |

### 8.3. Ghép block bằng giao diện kéo thả ✅

Màn hình sửa page chia hai cột:
- **Cột trái, "Block library"**: ô tìm kiếm, lọc loại, danh sách block. Mỗi block có nút **Add** và có thể **kéo** sang phải. Nút **New block** mở hộp thoại tạo block mới ngay trong trang.
- **Cột phải**: các **region** của layout đang chọn. Kéo block vào region, kéo để đổi thứ tự hoặc chuyển region.
- Mỗi block đã đặt có: công tắc **Enabled/Disabled**, nút sửa nhanh (✎, mở hộp thoại), nút lên/xuống (▲▼), nút xóa (✕).
- Một block có thể đặt **nhiều lần**, kể cả cùng một region ✅.

Các thao tác đặc biệt ✅:
- **Đổi layout**: block tự chuyển theo **tên** region (`region_key`), không theo số. Block ở region không còn trong layout mới hiện ở thẻ vàng "không có trong layout"; nếu để nguyên khi lưu, chúng sẽ **bị bỏ** (có hỏi xác nhận).
- **Copy blocks from parent page**: chọn page nguồn ở ô `parent`, bấm nút để chép toàn bộ vị trí block sang page này (hỏi xác nhận nếu page đang có block).
- Rời trang khi chưa lưu sẽ có cảnh báo.

Lưu ý ✅: ghép block vào region chưa chắc đã hiển thị, tùy layout có gọi region đó không ([mục 2.4](#24-region)).

### 8.4. Khi lưu page

Hệ thống lưu page và danh sách vị trí block trong **một transaction**, sau đó xóa cache liên quan ✅. Placement trỏ tới block không tồn tại sẽ bị từ chối và hiện lỗi trên form (không còn 500) ✅. Xóa page sẽ xóa luôn các placement (khóa ngoại CASCADE) ✅.

---

## 9. Bước 5: Frontend, URL, render và kiểm tra

Sau khi có page `news-home` và tên miền cấu hình đúng:

```bash
curl -s -o /dev/null -w "%{http_code}\n" --resolve news.localhost:80:127.0.0.1 http://news.localhost/home.htm   # kỳ vọng 200
```

Kiểm tra từng lớp nếu lỗi: xem [mục 3.3](#33-trường-hợp-b-httpabccomslughtm-ví-dụ-homehtm) và [mục 13](#13-xử-lý-sự-cố-đã-gặp-thật).

Kết quả đã thấy thật ✅ với dữ liệu hiện tại:

| URL | Kết quả |
|---|---|
| `http://news.localhost/` | 200, trang starter-kit (không phải page-builder) |
| `http://news.localhost/home.htm` | 200, trang `news-home` có menu |
| `http://news.localhost/article/view/<slug>.htm` | 200, trang bài viết starter-kit |
| `http://news.localhost/article/<slug>.htm` | 404, thiếu page `news-detail` |

Cache page: `getPageBySlug` cache 7200 giây theo slug; lưu page trong backend sẽ xóa cache theo id và slug ✅ (qua `CacheInvalidateBehavior`). Nếu sửa trực tiếp DB, phải xóa cache thủ công.

---

## 10. Bước 6: Dữ liệu Redis cho block "featured"

**Đây là chỗ dễ gây hiểu lầm nhất.** Block `featured` **không** đọc bài viết trực tiếp từ MySQL ✅. Nó đọc danh sách bài đã dựng sẵn trong cache/Redis:

- Hàm `getListByKey($key, ...)` ([helpers.php](../common/helpers.php)) lấy danh sách theo **khóa** (`latest`, theo term, theo tag, theo category, theo độ ưu tiên...) ✅;
- Khóa được sinh bởi `ConstantDefine::run(...)` và `getKeys($id)` ✅.

Hiện trạng đã đo ✅: trang `news-home` lên 200 nhưng có **0 liên kết tới bài viết**, và Redis (db 1) chỉ có 6 khóa kiểu md5 (cache của Yii), **không có khóa danh sách nào**. Nghĩa là các block featured đang hiển thị trống, dù DB có 250 bài.

Việc nạp danh sách do một lệnh console thực hiện 📖: `app/test-set-keys` ([AppController::actionTestSetKeys](../console/controllers/AppController.php)). Lệnh này `zadd` từng bài vào Redis theo các khóa trên và ghi vào bảng `zyz_cache`. Có các lệnh liên quan: `app/set-detail` (cache chi tiết bài theo slug), `app/build-msv` (danh sách xem nhiều).

Cảnh báo ❓ (chưa chạy thử lệnh nào ở đây):
- Tên có chữ `test` nhưng đây dường như là lệnh nạp dữ liệu thật;
- Số bài xử lý bị cố định `250` (`$i = 250`), vòng lặp đọc `$ar[$incr]` nên nếu có **ít hơn 250** bài đã xuất bản có thể gây lỗi chỉ số;
- Chưa rõ khi lưu bài ở backend thì danh sách Redis có tự cập nhật không (wiki Yii1 nói việc này do worker nền qua RabbitMQ). `getKeys()` có comment "Need to remove".

→ Việc cần làm: chạy thử `app/test-set-keys` trên môi trường dev, xem log và danh sách bài có hiện ở frontend không. Đây là việc **chưa kiểm chứng**.

---

## 11. Tạo template, layout, block mới (cho lập trình viên)

Cấu trúc thư mục ✅ (xem `template/desktop/news/`):

```
template/desktop/{app}/
├── app_info.ini            # id, name, device (desktop|mobile)
├── layouts/
│   ├── info.ini            # id, name, [types], [regions]
│   ├── main.php, detail.php, category.php, blank.php, ...   # mỗi file = một display_type
│   └── ...
├── blocks/
│   └── {type}/
│       ├── info.ini                  # id, name, version, class
│       ├── {Class}.php               # widget: params(), validate(), beforeBlockSave(), run()
│       ├── {type}_block_input.php    # form nhập tham số trong backend
│       └── views/*.php               # giao diện hiển thị ở frontend
├── assets/, models/
```

Ví dụ ✅:

```ini
; layouts/info.ini
[layout]
id=news
name = News
version = 1.0
[types]
types[0]= main
types[1]= detail
[regions]
regions[0] = Navigation
regions[1] = Container
```
```ini
; blocks/menu/info.ini
[block]
id=menu
name=Menu
version=2.0
class=MenuBlock
```

Quy tắc ✅:
- Class block phải có `params()` trả `['tên_tham_số' => 'nhãn']`. Backend đọc và ghi các tham số này vào `block.params` (JSON).
- Form nhập tham số là file `{type}_block_input.php`, nhận `$model` (Block), `$block_model` (class block) và `$form` (`yii\bootstrap4\ActiveForm`), dùng tên input dạng `Block[tên_tham_số]`.
- Muốn region xuất hiện ở frontend, **file layout phải gọi** `BlockRenderTemplateWidget::widget(['page'=>$page,'region'=>'N', ...])`.
- Tên region trong `info.ini` được đổi thành `region_key` (slug), ví dụ `Main Content` → `main-content`. Đừng đổi tên region sau khi đã có dữ liệu nếu muốn giữ liên kết theo tên.
- Dùng **Bootstrap 4** (`yii\bootstrap4\...`). Gói Bootstrap 3 (`yii\bootstrap\`) **không được cài** ✅. Bootstrap 5 có gói riêng (`yii2-bootstrap5`) nhưng dự án chưa dùng.

Đọc `params` trong class block ✅: `ZyzHelpers::b64_serialize_decode($this->block['params'])` (tên cũ, nhưng giờ đọc được cả JSON lẫn dữ liệu cũ).

---

## 12. Checklist tạo một site mới

Ví dụ site `news` chạy tại `http://news.localhost`:

1. ☐ Docker đã chạy, `app/setup` đã xong, đã build assets ([mục 4](#4-bước-0-dựng-môi-trường-docker)).
2. ☐ Thêm dòng `zyz_app` (`domain`, `slug`, `status=1`), hoặc thêm `http://news.localhost,news` vào `APP_CONFIG_DEFAULT` trong `.env`.
3. ☐ `docker/nginx/vhost.conf`: thêm `news.localhost` vào `server_name` của khối FRONTEND.
4. ☐ `docker compose restart nginx` (không chỉ reload).
5. ☐ Xóa cache (`cache/flush-all`) hoặc chờ 1 giờ.
6. ☐ Backend: tạo **term** (chuyên mục) và kiểm tra taxonomy 1 đã có.
7. ☐ Backend: tạo **menu** (`/widget/menu/index`) với key khớp `menu_id`.
8. ☐ Backend: tạo/nhập **bài viết** (đã xuất bản, đã gắn term).
9. ☐ Backend: tạo **block** (`menu`, `featured`, `html`, `detail`...) trong thư viện block.
10. ☐ Backend: tạo **page** `news-home` (layout `news`, `display_type` `main`), ghép block vào các region mà layout **có gọi**.
11. ☐ Backend: tạo thêm page `news-detail` (`detail`), page chuyên mục `news-{term}` (`category`), `news-signin` nếu dùng.
12. ☐ Nạp dữ liệu danh sách bài cho block featured ([mục 10](#10-bước-6-dữ-liệu-redis-cho-block-featured)) ❓.
13. ☐ Mở `http://news.localhost/home.htm`, kiểm tra menu, danh sách bài, quảng cáo.
14. ☐ (Tùy chọn) bỏ comment trong `SiteController::actionIndex` để `/` cũng chạy page-builder.

---

## 13. Xử lý sự cố (đã gặp thật)

| Triệu chứng | Nguyên nhân | Cách xử lý |
|---|---|---|
| Vào `news.localhost` bị chuyển `/site/docs`, hoặc JSON `{"error":"Page not found."}` | Tên miền chưa có trong `server_name` frontend, hoặc container nginx vẫn dùng file cũ | Thêm vào `vhost.conf` rồi `docker compose restart nginx` ✅ |
| 404 "Oops! Page not found!" cho `/xxx.htm` | Chưa có page `{app}-xxx` đang Active; hoặc domain không khớp `APP_CONFIG_DEFAULT` (sai `http/https`) | Tạo page đúng slug; kiểm tra `.env` và xóa cache ✅ |
| 500 `InvalidConfigException` ở `common/widgets/DbMenu.php` | Block menu trỏ `menu_id` không có trong `zyz_widget_menu` | Tạo menu đúng key ở `/widget/menu/index` ✅ |
| Page lên nhưng một vùng bị mất | Layout không gọi region đó | Sửa file layout hoặc đặt block vào region có gọi ✅ |
| Page lên nhưng danh sách bài trống | Chưa nạp danh sách Redis | [Mục 10](#10-bước-6-dữ-liệu-redis-cho-block-featured) ❓ |
| Sửa `.env` mà không có tác dụng | `loadConfig()` cache 1 giờ | `cache/flush-all` hoặc chờ ✅ |
| Không xóa được block | Block đang được đặt vào page | Gỡ khỏi các page trước (tab "Used on") ✅ |
| Form term báo `yii\bootstrap\ActiveForm not found` | Gói Bootstrap 3 chưa cài | Đã sửa sang `yii\bootstrap4` ✅ |
| Thẻ `<title>` của trang rỗng | Chưa rõ; layout `news` có thể không in `pageTitle` | ❓ chưa điều tra |
| `/assets/*/style.css` 404 | Chưa build assets | Chạy lệnh `npm run build` ở [mục 4](#4-bước-0-dựng-môi-trường-docker) ✅ |

---

## 14. Phụ lục

### 14.1. URL backend

Đăng nhập: http://backend.yii2-starter-kit.localhost/sign-in/login

| Chức năng | URL |
|---|---|
| Danh sách page | `/pb/page/index` ✅ |
| Tạo page | `/pb/page/create` ✅ |
| Sửa page | `/pb/page/update?id=ID` ✅ |
| Thư viện block | `/pb/block/index` ✅ |
| Tạo block | `/pb/block/create` (`?type=...&layout=...`) ✅ |
| Sửa block (tab `settings`, `revisions`, `usage`) | `/pb/block/update?id=ID&tab=...` ✅ |
| Danh sách term | `/content/term/index` ✅ |
| Tạo term | `/content/term/create` ✅ |
| Xem term | `/content/term/view?id=ID` ✅ |
| Danh sách menu | `/widget/menu/index` ✅ |
| Apps / domain (`zyz_app`) | `/pb/app/index`, `/pb/app/update?id=ID` ✅ (có trong sidebar, mục System) |
| Sửa menu | `/widget/menu/update?id=ID` ✅ |
| Bài viết | `/content/article/index` 📖 |

### 14.2. Tài khoản (từ CLAUDE.md)

| Tài khoản | Mật khẩu | Vai trò |
|---|---|---|
| `webmaster` | `webmaster` | Quản trị |
| `manager` | `manager` | Manager |
| `user` | `user` | User |

### 14.3. Vị trí code quan trọng

| Việc | File |
|---|---|
| 5 hàm helper | [common/helpers.php](../common/helpers.php) (`detectDomain`, `getDomains`, `detectPageSlug`, `renderPageSlug`, `detectDevice`) |
| Cấu hình URL frontend | [frontend/config/_urlManager.php](../frontend/config/_urlManager.php) |
| Controller trang | [frontend/controllers/PageController.php](../frontend/controllers/PageController.php), [ViewController.php](../frontend/controllers/ViewController.php), [SiteController.php](../frontend/controllers/SiteController.php) |
| Dựng trang, chọn layout | [common/components/frontend/FrontendController.php](../common/components/frontend/FrontendController.php) |
| Render block theo region | [template/widgets/BlockRenderTemplateWidget.php](../template/widgets/BlockRenderTemplateWidget.php) |
| Truy vấn page/block/placement + cache | [common/components/data/DbLayer.php](../common/components/data/DbLayer.php) |
| Backend page-builder | [backend/modules/pb/](../backend/modules/pb/) (controllers, services, views, JS ở `assets/web/page-builder.js`) |
| Đọc/ghi `params` JSON | [common/components/pageblock/BlockParamsCodec.php](../common/components/pageblock/BlockParamsCodec.php) |
| Tên region → `region_key` | [common/components/pageblock/RegionKeyResolver.php](../common/components/pageblock/RegionKeyResolver.php) |
| Lệnh console, seed dữ liệu | [console/controllers/AppController.php](../console/controllers/AppController.php) |
| Template site `news` | [template/desktop/news/](../template/desktop/news/) |

### 14.4. Bảng DB liên quan

| Bảng | Nội dung |
|---|---|
| `zyz_dynamic_page` | Page |
| `zyz_block` | Block |
| `zyz_dynamic_page_block` | Placement (page, block, region, `region_key`, order, status) |
| `zyz_block_revision` | Lịch sử sửa block |
| `zyz_term`, `zyz_taxonomy`, `zyz_article_term` | Chuyên mục và liên kết bài viết |
| `zyz_widget_menu` | Menu (key, items JSON) |
| `zyz_article`, `zyz_article_category`, `zyz_tag`, `zyz_tag_relationship` | Bài viết, category, tag |
| `zyz_app` | App/site: `domain` (host), `slug` (tiền tố page), `status`. Ghi đè `APP_CONFIG_DEFAULT` ✅ |
| `zyz_*_bak12062026` | 3 bảng sao lưu trước khi dựng lại page-builder; có thể xóa khi chắc chắn |

### 14.5. Migration

| Nhóm | Đường dẫn | Chạy bằng |
|---|---|---|
| DB chung | `common/migrations/db` | `migrate/up` |
| RBAC | `common/migrations/rbac` | `rbac-migrate/up` |
| Page-builder | `backend/modules/pb/migrates` | `migrate/up --migrationPath=@backend/modules/pb/migrates` |

---

## 15. Những điều chưa chắc

Danh sách việc cần kiểm tra trước khi coi tài liệu này là đầy đủ:

1. ❓ **Nạp dữ liệu danh sách bài (Redis)**: chưa chạy `app/test-set-keys`, chưa rõ cơ chế tự cập nhật khi lưu bài ([mục 10](#10-bước-6-dữ-liệu-redis-cho-block-featured)).
2. ❓ **Trang chuyên mục**: quy ước `news-{term-slug}` lấy từ wiki Yii1. Chưa tạo thử một page chuyên mục để xem frontend có tự lọc bài theo term không.
3. ❓ **`ZyzHelpers::getListForSort()`**: gọi class `PageDynamic` và `SortPage` của Yii1; chưa kiểm tra class đó còn tồn tại.
4. ❓ **Page `news-detail`**: chưa tạo; chưa biết block `detail` lấy bài từ URL bằng cách nào.
5. ❓ **Form tạo/sửa term**: đã sửa sang Bootstrap 4 và mở được trang, nhưng chưa thử lưu.
6. ❓ **JS page-builder trên trình duyệt thật**: đã kiểm tra cú pháp và các luồng lưu qua HTTP; kéo thả và hộp thoại sửa nhanh được người dùng xác nhận chạy ổn.
7. ❓ **Thẻ `<title>` rỗng** ở trang `news-home`.
8. ❓ **Trang mobile** (`-mobile`): chưa tạo và chưa thử.
9. ❓ **Máy chủ production** (Varnish, `VARNISH_ENABLE`, HTTPS): chưa thử; nhớ rằng khóa `APP_CONFIG_DEFAULT` phụ thuộc `http/https`.
10. ❓ **Module `comment`** của frontend đang tắt (gói rỗng), theo [CLAUDE.md](../CLAUDE.md).

Tài liệu liên quan: [database-erd.md](database-erd.md), [CLAUDE.md](../CLAUDE.md), wiki cũ Yii1 trong [docs/old/tto.wiki/](old/tto.wiki/).
