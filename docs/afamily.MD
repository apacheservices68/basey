# Afamily: dựng một site tin tức kiểu tạp chí từ A đến Z

Tác giả: Banh Vinh <apacheservices68@gmail.com>
Cập nhật: 06/12/2026

Tài liệu ghi lại **đã làm gì, làm theo thứ tự nào, và cách làm lại** để ra site demo `afamily.yii2-starter-kit.localhost`. Cuối tài liệu là **workflow tổng quát** để dựng một site tương tự (đổi tên miền, đổi giao diện, đổi dữ liệu).

Đọc kèm: [huong-dan-tao-trang-web.md](huong-dan-tao-trang-web.md) (cơ chế page, block, slug, 5 hàm helper).

Ký hiệu: ✅ đã chạy kiểm tra thật · 📖 đọc từ code, chưa chạy riêng · ❓ chưa kiểm chứng.

## 0. Phạm vi và những điều cần biết trước

- **Giao diện**: bố cục kiểu tạp chí (header + thanh menu dính, hero 1 tin lớn + 4 tin nhỏ, các khối chuyên mục, cột phải "Xem nhiều/Tin mới/Quảng cáo", footer). Là bố cục **tương tự** chứ không sao chép: CSS, tên thương hiệu ("Nhà Mình"), logo đều tự viết.
- **Dữ liệu**: toàn bộ là **dữ liệu mẫu do script sinh** (tiêu đề, nội dung, ảnh). Không lấy nội dung hay ảnh của afamily.vn hay bất kỳ trang nào. Bài viết nào cũng ghi "Bài viết mẫu phục vụ thử nghiệm giao diện".
- **Truy vấn dữ liệu**: block đọc thẳng MySQL bằng ActiveRecord của Yii2, **không cache dữ liệu bài viết** (theo yêu cầu). Lưu ý các cache khác của hệ thống vẫn còn (menu 24h, thông tin page, danh sách layout/block), xem [mục 10](#10-lưu-ý-về-cache).
- ❓ Mình **chưa nhìn giao diện bằng trình duyệt thật** (không có ảnh chụp màn hình). Đã kiểm tra HTML, CSS tải được, ảnh tải được, các URL trả 200; còn bố cục có đẹp hay lệch hay không cần bạn mở xem.

## 1. Kết quả

| Thứ | Giá trị |
|---|---|
| Domain | `afamily.yii2-starter-kit.localhost` (dev) và `afamily.yii2-starter-kit.internal` (tên trong mạng docker, dùng cho smoke test) |
| App slug | `afamily` (tiền tố của mọi page: `afamily-home`, `afamily-giao-duc`...) |
| Layout (template) | `family` (thư mục `template/desktop/family`) |
| Taxonomy | id `2` "Afamily" |
| Chuyên mục (term) | `giao-duc`, `lam-dep`, `am-thuc`, `suc-khoe`, `gia-dinh`, `giai-tri`, `du-lich` |
| Bài viết | 210 (30 bài mỗi chuyên mục) |
| Ảnh | 36 ảnh JPEG 640×360, tổng ~290 KB, ở `storage/web/source/family/` |
| Menu | key `frontend.vi.afamily` (Trang chủ + 7 chuyên mục) |
| Block | 15 (tên bắt đầu bằng `[afamily] `) |
| Page | 9: `afamily-home`, `afamily-detail`, và 7 trang chuyên mục |

URL ✅ (đều trả 200):

| URL | Page |
|---|---|
| `/` và `/home.htm` | `afamily-home` |
| `/giao-duc.htm`, `/lam-dep.htm`, `/am-thuc.htm`, `/suc-khoe.htm`, `/gia-dinh.htm`, `/giai-tri.htm`, `/du-lich.htm` | `afamily-<slug>` |
| `/giao-duc.htm?page=2` | trang chuyên mục, phân trang |
| `/article/<slug-bai>.htm` | `afamily-detail` |

## 2. Chạy lại toàn bộ chỉ bằng một lệnh

```bash
docker compose up -d
docker compose exec app php console/yii migrate/up --interactive=0     # thêm cột zyz_app.domain
docker compose exec app php console/yii family/seed                    # ảnh, term, bài, app, menu, block, page
```

Gỡ sạch những gì `family/seed` đã tạo (không đụng 250 bài mẫu cũ):

```bash
docker compose exec app php console/yii family/reset
```

Tùy chọn: `--perCategory=30` (số bài mỗi chuyên mục), `--images=36` (số ảnh). Lệnh chạy lại được nhiều lần (không chèn trùng) ✅.

Trước đó chỉ cần có thêm hai thứ:
1. `nginx` biết tên miền (đã thêm vào `server_name`, xem [bước 4](#bước-4-nginx-và-dns)).
2. Tên miền phân giải về máy bạn. `*.localhost` thường tự được; nếu không thì thêm `127.0.0.1 afamily.yii2-starter-kit.localhost` vào `/etc/hosts`.

## 3. Các bước đã làm (theo thứ tự)

### Bước 1. Phân tích và chọn thiết kế

Rút ra từ giao diện tạp chí: header (thanh ngày tháng, logo, menu chuyên mục) → hero → các khối theo chuyên mục → cột phải xếp hạng → footer. Từ đó chia **4 region** cho layout:

| Region | Tên | Dùng cho |
|---|---|---|
| 0 | Header | Thanh trên, logo, menu |
| 1 | Content | Cột trái: hero, khối chuyên mục, danh sách, bài chi tiết |
| 2 | Sidebar | Cột phải: Xem nhiều, Tin mới, quảng cáo |
| 3 | Footer | Chân trang |

Chỉ cần 5 loại block (mỗi loại làm một việc): `family_menu`, `family_hero`, `family_list`, `family_article`, `family_html`.

### Bước 2. Mở rộng cấu hình domain: cột `domain` cho `zyz_app`

Để thêm site chỉ cần một dòng trong DB (không phải sửa `.env`):

- Migration `common/migrations/db/m261206_120000_app_domain.php` thêm cột `domain` (unique).
- Class `common/components/app/AppRegistry.php` đọc: **DB ghi đè `.env`**, `.env` là dự phòng.
- Backend có trang quản lý: **Page builder → Apps (domains)** (`/pb/app/index`).

Chi tiết xem [huong-dan-tao-trang-web.md, mục 5b](huong-dan-tao-trang-web.md).

### Bước 3. Template `family` (giao diện)

Thư mục `template/desktop/family/`:

```
template/desktop/family/
├── app_info.ini                 id=family, device=desktop     (khai báo template)
├── layouts/
│   ├── info.ini                 [types] main, detail, category, blank · [regions] 0..3
│   ├── _clear.php               khung HTML, nạp FamilyAsset, <title>
│   ├── main.php  detail.php  category.php   header + 2 cột + footer (gọi 4 region)
│   └── blank.php
├── assets/FamilyAsset.php       đăng ký CSS (nguồn: asset/desktop/family/css/family.css)
├── services/ArticleFeed.php     truy vấn bài bằng ActiveRecord
└── blocks/
    ├── FamilyBlock.php          lớp cha chung của 5 block
    ├── family_menu/    FamilyMenu.php   info.ini  family_menu_block_input.php  views/header.php
    ├── family_hero/    FamilyHero.php   ...                                    views/hero.php
    ├── family_list/    FamilyList.php   ...  views/{section,list,ranked,compact,_title}.php
    ├── family_article/ FamilyArticle.php ... views/article.php
    └── family_html/    FamilyHtml.php   ...                                    views/html.php
```

Và file CSS `asset/desktop/family/css/family.css` (bảng màu hồng đậm, bố cục lưới, responsive).

**Quy tắc bắt buộc của template** (đã gặp khi làm) ✅:
- `app_info.ini` (thư mục gốc template) và `layouts/info.ini` quyết định hệ thống thấy layout hay không.
- **Một layout chỉ hiển thị region nếu file layout gọi `BlockRenderTemplateWidget` cho region đó.**
- **Id loại block là toàn cục** (tên thư mục block): hệ thống tìm block theo id trên *tất cả* layout, nên id trùng giữa hai layout sẽ lấy nhầm. Vì vậy các block của family đều có tiền tố `family_`.
- Mỗi block cần: class (kế thừa `FamilyBlock`), `info.ini` (có `class=`), form `<id>_block_input.php` cho backend, và `views/`.
- Danh sách layout/block được cache vào `fileCache`: thêm layout hoặc block mới xong phải xóa cache (lệnh `family/seed` đã xóa).

### Bước 4. nginx và DNS

`docker/nginx/vhost.conf`, khối frontend:

```nginx
server_name yii2-starter-kit.localhost bhd.localhost news.localhost afamily.yii2-starter-kit.localhost afamily.yii2-starter-kit.internal yii2-starter-kit.internal;
```

Sau đó `docker compose restart nginx` ✅ (restart chứ không reload, vì file được bind-mount theo từng file).

Tên `.internal` còn phải là alias của nginx trong `docker-compose.yml` (mục `networks.default.aliases`), rồi `docker compose up -d nginx` để tạo lại container. Lý do: trong container, mọi tên `*.localhost` luôn trỏ về loopback chứ không về nginx.

### Bước 5. Dữ liệu: ảnh, term, bài viết

Mã nguồn: `console/components/family/`.

1. **Ảnh** (`ImageFactory.php`): 36 ảnh JPEG 640×360, chất lượng 55. Mỗi ảnh là gradient hai màu ngẫu nhiên + 5–9 hình elip trong suốt, **không đơn sắc**. Hạt giống cố định theo số thứ tự nên chạy lại ra đúng ảnh cũ.
2. **Taxonomy 2 + 7 term** (`ArticleSeeder::seedTaxonomy/seedTerms`): term của site nằm trong taxonomy riêng để khối "tất cả bài" không lẫn dữ liệu cũ (250 bài mẫu faker thuộc taxonomy 1) ✅.
3. **Bài viết** (`ArticleSeeder`): mỗi chuyên mục 10 chủ đề × 3 kiểu tiêu đề = 30 tiêu đề duy nhất (`CategoryCatalog.php`). Nội dung ghép từ kho câu theo chuyên mục (3 mục "h2", 1 ảnh minh họa). Ghi thẳng bằng `batchInsert` vào `zyz_article` và `zyz_article_term` (`data = 1` là term chính), `guid = 'afamily-demo'` để `reset` nhận ra.
   - `published_at` rải trong 20 ngày gần nhất; `views` ngẫu nhiên 50–5000 (dùng cho "Xem nhiều").

### Bước 6. Cấu hình site: app, menu, block, page

Mã nguồn: `console/components/family/SiteSeeder.php`. Bạn cũng có thể làm tay đúng các bước này trong backend (xem [mục 6](#6-làm-bằng-tay-trong-backend)).

1. **App**: hai dòng `zyz_app` cùng `slug=afamily`, `status=1`: domain `afamily.yii2-starter-kit.localhost` và `afamily.yii2-starter-kit.internal` (nhiều domain dùng chung một slug là được).
2. **Menu** `frontend.vi.afamily` (`zyz_widget_menu`): `Trang chủ → /home.htm`, mỗi chuyên mục `→ /<slug>.htm`.
3. **15 block**:

| Block (`[afamily] ...`) | Loại | Tham số chính |
|---|---|---|
| `menu` | `family_menu` | `menu_id=frontend.vi.afamily`, `brand=Nhà Mình` |
| `hero` | `family_hero` | `term=0` (tất cả), `number=5` |
| `section-<slug>` ×7 | `family_list` | `term=<id>`, `number=5`, `style=section` |
| `category-list` | `family_list` | `term=-1` (lấy theo slug page), `number=10`, `style=list`, `paginate=1` |
| `most-viewed` | `family_list` | `style=ranked`, `order=views`, `number=8` |
| `latest` | `family_list` | `style=compact`, `number=6` |
| `article` | `family_article` | `related=6` |
| `ad`, `footer` | `family_html` | HTML tự do |

4. **9 page** và vị trí block:

| Page (`slug`) | `display_type` | Header (0) | Content (1) | Sidebar (2) | Footer (3) |
|---|---|---|---|---|---|
| `afamily-home` | `main` | menu | hero + 7 section | most-viewed, latest, ad | footer |
| `afamily-detail` | `detail` | menu | article | (như trên) | footer |
| `afamily-<slug>` ×7 | `category` | menu | category-list | (như trên) | footer |

Điểm đáng chú ý: **một block `category-list` dùng chung cho cả 7 trang chuyên mục** nhờ `term=-1` ✅. Block lấy slug của page (`afamily-giao-duc`), bỏ phần tiền tố tới dấu `-` đầu tiên (`giao-duc`) rồi tìm term cùng slug. Vì vậy **slug page chuyên mục bắt buộc là `{app}-{slug term}`**.

### Bước 7. Trang gốc `/`

Mặc định `/` ra trang starter-kit. Đã đổi `SiteController::actionIndex` theo kiểu **bật theo từng app**: nếu app của tên miền nằm trong `params['pageBuilderHomeApps']` (cấu hình ở `common/config/base.php`, hiện là `['afamily']`) thì `/` render page `{app}-home`, ngược lại giữ trang cũ ✅. `news.localhost`, `bhd.localhost` và domain gốc vẫn như cũ.

### Bước 8. Sửa phụ phát sinh

- `console/config/console.php`: khai báo component `frontendCache`. Model menu có behavior xóa cache frontend; lưu từ console mà thiếu component này sẽ lỗi.
- `<title>`: `_clear.php` lấy `view->title` hoặc, nếu rỗng, lấy tiêu đề mà controller đã đọc từ page.

## 4. Cách dữ liệu đi từ DB ra trang (không cache)

```
URL /giao-duc.htm
  → page "afamily-giao-duc" (layout=family, display_type=category)
  → layouts/category.php gọi 4 region
  → region 1: block family_list (term=-1)
        FamilyList::renderBlock()
          → page.slug "afamily-giao-duc" → term slug "giao-duc"
          → ArticleFeed::list(termId, limit, offset)
              Article::find()->published()
                ->innerJoin(article_term) ->where(term_id)
                ->orderBy(published_at DESC) ->limit()->all()
          → views/list.php  (+ yii\data\Pagination, LinkPager)
```

`ArticleFeed` (file `template/desktop/family/services/ArticleFeed.php`) là nơi duy nhất truy vấn bài. Danh sách chỉ `select` các cột nhẹ (không lấy `body`). "Tất cả" (term = 0) dùng điều kiện `EXISTS` theo taxonomy 2 để không bị trùng dòng.

## 5. Quản trị sau khi dựng xong

Backend: http://backend.yii2-starter-kit.localhost (tài khoản `webmaster` / `webmaster`). Sidebar có nhóm **Page builder → Pages, Blocks, Apps (domains)** và nhóm **Taxonomy → Terms, Taxonomies** (`/content/taxonomy/index`; taxonomy còn term thì không xóa được).

| Muốn | Làm ở |
|---|---|
| Đổi thứ tự/ẩn/thêm khối trên trang chủ | Pages → `Afamily Trang chủ` → kéo thả, bật/tắt |
| Đổi số bài, kiểu hiển thị, term của khối | Blocks → sửa block (Number, Style, Term, Order) |
| Thêm chuyên mục | Content → Term (taxonomy `Afamily`), thêm vào menu, **tạo page `afamily-<slug>`** (copy block từ page chuyên mục khác) |
| Đổi menu | Widgets → Menu → key `frontend.vi.afamily` |
| Đổi tên miền | Apps (domains) |
| Đổi tên thương hiệu, chân trang, quảng cáo | Sửa block `menu`, `footer`, `ad` |

## 6. Làm bằng tay trong backend

Nếu không dùng `family/seed`, trình tự là (chi tiết từng ô xem [huong-dan-tao-trang-web.md](huong-dan-tao-trang-web.md)):

1. `Apps (domains)`: tạo app `slug=afamily`, `domain=...`.
2. `Content → Term`: tạo term trong taxonomy 2 (taxonomy phải tồn tại trước).
3. `Content → Articles`: tạo bài, gắn term (term chính có độ ưu tiên `data = 1`).
4. `Widgets → Menu`: tạo menu `frontend.vi.afamily` với `url` dạng `/giao-duc.htm`.
5. `Page builder → Blocks`: tạo từng block (chọn loại `family_*`).
6. `Page builder → Pages`: tạo page `afamily-home` (layout `family`, kiểu `main`), kéo block vào các region; lặp lại cho `afamily-detail` (kiểu `detail`) và `afamily-<slug>` (kiểu `category`).

## 7. Workflow tổng quát: dựng một site mới tương tự

Ví dụ đã làm = "site `afamily`". Thay tên để làm site khác (`<app>` = slug app, `<layout>` = tên template).

| # | Việc | Làm ở đâu | Kiểm tra |
|---|---|---|---|
| 1 | Chọn `<app>`, domain, `<layout>`, danh sách chuyên mục | — | — |
| 2 | Tạo template `<layout>`: `app_info.ini`, `layouts/info.ini`, các file layout, asset CSS | `template/desktop/<layout>/`, `asset/desktop/<layout>/` | `php -l`, xóa `fileCache` |
| 3 | Viết block (hoặc dùng lại block `family_*` bằng cách đổi layout page) | `template/desktop/<layout>/blocks/` | Form hiện ở `/pb/block/create` |
| 4 | Thêm domain vào nginx `server_name`, `docker compose restart nginx` | `docker/nginx/vhost.conf` | `curl -I` ra 200/404 chứ không phải 302 `/site/docs` |
| 5 | Tạo taxonomy + term | Backend hoặc seeder | Term hiện ở `/content/term/index` |
| 6 | Tạo bài viết + ảnh | Backend hoặc seeder | Bài `published`, `published_at` ≤ hiện tại |
| 7 | Tạo app (domain → slug) | `/pb/app/index` | `AppRegistry::domains()` có domain |
| 8 | Tạo menu | `/widget/menu/index` | Key khớp tham số block menu |
| 9 | Tạo block | `/pb/block/create` | Mở lại block thấy đúng tham số |
| 10 | Tạo page `<app>-home`, `<app>-detail`, `<app>-<slug term>` và kéo block | `/pb/page/create` | Mở URL `.htm` ra 200 |
| 11 | (Tùy chọn) bật `/` cho app | `params['pageBuilderHomeApps']` | `/` ra page home |
| 12 | Xóa cache sau khi sửa tay DB/`.env` | `cache/flush-all` | — |

**Quy tắc đặt tên phải nhớ** ✅:
- Slug page = `{app}-{loại}`; trang chuyên mục là `{app}-{slug term}` (block `family_list` với `term = -1` dựa vào đó).
- URL chuyên mục = `/{slug term}.htm` (hệ thống ghép thêm tiền tố app để ra tên page).
- Bài viết: `/article/<slug>.htm` → page `{app}-detail`.
- Slug app **không chứa dấu `-`**.
- Id loại block phải duy nhất trên mọi layout.

**Tự động hoá**: để dựng site mới bằng script, sao chép `console/components/family/` và `FamilyController`, đổi `CategoryCatalog` (chuyên mục/chủ đề), `SiteSeeder` (tên, domain, bố cục) rồi chạy `family/seed` kiểu mới. Nếu site không dùng dữ liệu mẫu, bỏ `ArticleSeeder` và nhập bài ở backend.

## 8. Test

Tất cả đều chạy trong Docker, như các test khác của dự án:

```bash
docker compose exec -T -u 1000 app composer test        # dựng lại test DB, chạy toàn bộ 6 suite
docker compose exec -T -u 1000 app composer exec -- codecept run common --no-redirect      # chỉ suite common
```

Kết quả lần chạy cuối ✅: **117 test, 367 assertion, tất cả đạt**.

`composer test:prepare` giờ chạy thêm migration của page builder (`@backend/modules/pb/migrates`) vào test DB, vì test seeder cần các bảng `dynamic_page`, `block`...

| File test | Suite | Kiểm tra |
|---|---|---|
| `tests/common/unit/AppRegistryTest.php` | common | Chuẩn hóa host; DB thêm cả `http`/`https`; DB ghi đè `.env`; dòng tắt hoặc không có domain thì lùi về `.env`; lưu model làm mới cache |
| `tests/common/unit/AppModelTest.php` | common | Luật của model App: domain chuẩn hóa/rỗng thành `null`/duy nhất, slug không có `-`, bắt buộc name+slug, status 0/1 |
| `tests/common/unit/FamilyTemplateTest.php` | common | 7 chuyên mục × 30 tiêu đề, toàn bộ 210 tiêu đề duy nhất; mọi `params()` là thuộc tính public; `setParams`; `validate` của từng block; thư mục block đủ file; layout đủ 4 region và file |
| `tests/common/unit/ImageFactoryTest.php` | common | Đủ số ảnh, JPEG 640×360, mỗi ảnh < 60 KB, **không đơn sắc**, cùng seed ra cùng file, ảnh khác nhau, không ghi đè file có sẵn |
| `tests/common/unit/ArticleFeedTest.php` | common | Lọc theo term, mới nhất trước, bỏ nháp và bài hẹn giờ, "tất cả" chỉ thuộc taxonomy 2, sắp theo lượt xem, limit/offset, count, `bySlug`, bài liên quan, thumbnail |
| `tests/common/unit/FamilySeedersTest.php` | common | Seed tạo 7 term + bài đúng số lượng, chạy lại không trùng, `reset` không xóa dữ liệu khác; seed site tạo app, menu, 15 block, 9 page, đủ 4 region; chạy lại không nhân đôi |
| `tests/backend/TaxonomyCrudCest.php` | backend | CRUD Taxonomy (guid mặc định, thiếu tên bị từ chối, không xóa được khi còn term, xóa bằng GET bị 405) và 5 link sidebar mới |
| `tests/backend/AppCrudCest.php` | backend | CRUD Apps: danh sách + form, chuẩn hóa domain khi tạo, slug sai bị từ chối, sửa/xóa, xóa bằng GET bị 405, nhóm sidebar Page builder, id lạ trả 404 |
| `tests/smoke/AfamilySmokeCest.php` | smoke | HTTP thật: trang chủ đủ vùng, `/` giống `/home.htm`, 7 trang chuyên mục, phân trang, bài chi tiết từ link, 404 đúng chỗ, domain khác không đổi |

Smoke test cần dữ liệu demo (`family/seed`) và nginx đã nhận tên `.internal`. Có thể đổi địa chỉ bằng biến môi trường `SMOKE_URL_AFAMILY`.

**Test đã bắt được lỗi thật khi viết** (đã sửa) ✅:
- Block gọi `$this->addError()` nhưng `Widget` không có method này: nhập `number` sai trong backend sẽ gây lỗi 500. Đã thêm `addError`/`hasErrors` vào `FamilyBlock`.
- `SiteSeeder::reset()` dùng `LIKE 'afamily-'` kèm `false` (tắt tự thêm `%`) nên không xóa page nào, và guard của block từ chối xóa block đang dùng. Đã đổi thành `afamily-%`.
- Thứ tự menu phụ thuộc cột `Term.order`, mà `Term::beforeSave` ép về `0` ngoài console. Menu giờ lấy thứ tự từ `CategoryCatalog`.
- Test "404" ban đầu đạt giả vì mọi URL đều 404 (sai host). Đã thêm bước khẳng định trang chủ 200 trước.

Lưu ý khi viết test cho site khác:
- `PhpBrowser` kết nối tới đúng host được truyền (kể cả khi đặt header `Host`), nên phải dùng tên phân giải được, như tên `.internal`.
- `Block::beforeSave` lấy `creator` từ user đăng nhập khi không phải console; test cần gán một identity.
- `BackendTester` không có `seeInDatabase`; kiểm bằng model + `PHPUnit\Framework\Assert`.

## 9. Mở rộng

- **Thêm kiểu hiển thị danh sách**: tạo `views/<ten>.php` trong `family_list/views/`, thêm tên vào `FamilyList::STYLES`. View nhận `$items`, `$pager`, `$term`, `$title`.
- **Thêm loại block**: thư mục `blocks/<id>/` với class kế thừa `FamilyBlock` (`params()`, `renderBlock()`), `info.ini`, form `<id>_block_input.php` và view.
- **Thêm trang tìm kiếm / tag**: tạo page `afamily-search`, `afamily-tag`, dùng thêm block mới truy vấn qua `ArticleFeed`.
- ❓ **Giao diện mobile**: chưa làm (`device = mobile`). Hiện thiết bị mobile lùi về page desktop; CSS có vài điểm responsive (≤768px).
- **Bật cache khi cần**: gói lại `ArticleFeed` bằng `Yii::$app->cache->getOrSet()` (khóa theo term/trang); lưu ý xóa khi sửa bài.

## 10. Lưu ý về cache

Dữ liệu bài viết **không** cache. Nhưng các thứ sau vẫn có cache, nên sau khi sửa trực tiếp DB hãy xóa:

| Cache | Thời gian | Xóa bằng |
|---|---|---|
| Ánh xạ domain → app (`AppRegistry`) | 3600s | Lưu qua model/backend (tự xóa), hoặc `cache/flush-all` |
| Menu (`DbMenu`) | 24h | Lưu qua backend (tự xóa), hoặc `cache/flush-all` |
| Thông tin page, block | `APP_CACHE_DEFAULT_TIMESTAMP` (7200s) | Lưu qua backend (tự xóa), hoặc `cache/flush-all` |
| Danh sách layout/block (`fileCache`) | theo cấu hình | Xóa `fileCache` khi thêm layout/block mới |

## 11. Xử lý sự cố đã gặp khi làm

| Triệu chứng | Nguyên nhân | Cách xử lý |
|---|---|---|
| Danh sách "tất cả" lẫn bài tiếng Anh (Alice...) | Term ban đầu nằm trong taxonomy 1, dùng chung với 250 bài faker | Dùng taxonomy riêng (id 2) và lọc theo taxonomy ✅ |
| `Class "Cocur\Slugify\Slugify" not found` | Repo dùng `lib\external\slugify\Slugify` | Đổi `use` ✅ |
| `Getting unknown property: frontendCache` khi chạy console | Console thiếu component mà behavior cần | Khai báo trong `console/config/console.php` ✅ |
| `<title>` rỗng | Layout đọc `view->title`, controller lưu vào `pageTitle` | Lấy `view->title ?: context->pageTitle` ✅ |
| Tên miền ra 302 `/site/docs` | Chưa có trong `server_name` / chưa restart nginx | [Bước 4](#bước-4-nginx-và-dns) ✅ |
| Page 404 dù đã tạo | Slug page không có tiền tố `{app}-` đúng, hoặc chưa có dòng `zyz_app` cho domain | Kiểm tra `zyz_app`, slug page ✅ |
| Khối "hero"/"list" trống | Chưa có bài `published` thuộc taxonomy 2 | Chạy `family/seed` hoặc tạo bài ✅ |

## 12. Danh sách file đã thêm hoặc sửa

Thêm mới:
- `template/desktop/family/**` (layout, asset bundle, service, 5 block)
- `asset/desktop/family/css/family.css`
- `console/components/family/{CategoryCatalog,ImageFactory,ArticleSeeder,SiteSeeder}.php`
- `console/controllers/FamilyController.php`
- `common/components/app/AppRegistry.php`, `common/migrations/db/m261206_120000_app_domain.php`
- `backend/modules/pb/{controllers/AppController.php,models/pb/AppSearch.php,views/app/*}`
- Test: `tests/common/unit/{AppRegistry,AppModel,FamilyTemplate,ImageFactory,ArticleFeed,FamilySeeders}Test.php`, `tests/backend/{AppCrud,TaxonomyCrud}Cest.php`, `tests/smoke/AfamilySmokeCest.php`
- `backend/modules/content/{controllers/TaxonomyController.php,models/TaxonomySearch.php,views/taxonomy/*}`; sửa `common/models/Taxonomy.php` (namespace và chữ ký `beforeSave`)

Sửa:
- `docker/nginx/vhost.conf`, `docker-compose.yml` (thêm domain và alias `.internal`)
- `composer.json` (`test:prepare` chạy thêm migration page builder), `tests/config/common/unit.php` (`frontendCache` giả)
- `frontend/controllers/SiteController.php` (`/` theo từng app), `common/config/base.php` (`pageBuilderHomeApps`)
- `console/config/console.php` (`frontendCache`)
- `common/helpers.php` (`loadConfig` dùng `AppRegistry`), `common/models/App.php`
- `backend/views/layouts/common.php` (nhóm sidebar Page builder)


> Cập nhật 12/06/2026: `ArticleFeed` không còn chỉ đọc MySQL. Khi `DATA_DRIVER=redis` nó đọc từ Redis (`RedisArticleSource`), nguồn MySQL là `DbArticleSource`. Xem `docs/data-workflow.md`.
