# Dựng trang afamily2 bằng Next.js (React components)

Author: Banh Vinh <apacheservices68@gmail.com>

Ngày: 07/12/2026

`http://afamily2.yii2-starter-kit.localhost` là bản Next.js của site tin tức `afamily` (PHP, layout `family`, domain `afamily.yii2-starter-kit.localhost`, không bị đụng tới).
Khác dailynails2: ở đây **mỗi block của page builder là một React component** (server component, tự gọi API), nên đây là cách làm cho site có dữ liệu động.
Đọc kèm `docs/afamily.MD` (dữ liệu), `docs/api-v2.md` (API), `docs/nextjs-frontend.md` (khung chung).

## Cách chọn giữa hai kiểu
- `rawhtml`: cả trang là HTML dựng sẵn -> **route handler** (`src/app/[[...slug]]/route.ts`).
- `family`: trang ghép từ block có dữ liệu -> **page React** (`src/app/site/[[...slug]]/page.tsx`).
Một URL chỉ thuộc một trong hai, nên `src/proxy.ts` viết lại (rewrite) mọi đường dẫn của host React sang `/site/*` (URL trên trình duyệt không đổi). Host nào là React do biến `REACT_APPS`.

## Cấu trúc
```
web-next/src/
├── proxy.ts                       host React -> rewrite sang /site/*
├── app/layout.tsx                 vỏ <html lang="vi"> cho site React
├── app/site/[[...slug]]/page.tsx  một page cho mọi URL; generateMetadata (title, description, keywords, robots)
├── app/not-found.tsx              trang 404 của site (page "404-page"), status 404
├── lib/api.ts                     mọi lời gọi API v2 nằm ở đây
└── sites/
    ├── loader.ts                  host + đường dẫn -> {payload, kit, ctx}; null thì 404
    ├── registry.ts                page.layout -> {layout, blocks, taxonomy}
    ├── Page.tsx                   vẽ layout, mỗi block tra theo block.type
    └── family/
        ├── Layout.tsx             4 vùng: 0 header, 1 content, 2 sidebar, 3 footer (giống layouts/main.php)
        ├── family.css, grid.css   CSS gốc (sao từ asset/desktop/family) và vài class Bootstrap 4 cần dùng
        ├── urls.ts                /article/<slug>.htm, /<term>.htm, /home.htm (giống URL PHP)
        └── blocks/                Menu, Hero, List, Html, Article, Pager, Thumb
```

## URL -> page -> block
| URL | Page (slug) | Vùng content |
|---|---|---|
| `/` , `/home.htm` | `home` | `family_hero` + 7 `family_list` (style `section`) |
| `/giao-duc.htm?page=2` | `giao-duc` (mỗi chuyên mục một page) | `family_list` term `-1` (term theo slug page), style `list`, phân trang |
| `/article/<slug>.htm` | `detail` | `family_article` |
| không khớp | `404-page` | một block `family_html` chứa cả tài liệu HTML |

Vùng header: `family_menu`; sidebar: 2 `family_list` (`ranked` xem nhiều, `compact` tin mới) + `family_html` quảng cáo; footer: `family_html`.

## Block -> component -> API
| `block.type` | Component | API gọi |
|---|---|---|
| `family_menu` | `Menu.tsx` | `GET /v2/menu/<menu_id>` (nút đang xem được tô theo URL) |
| `family_hero` | `Hero.tsx` | `lead=priority`: `GET /v2/articles/highlighted?taxonomy=2&limit=<number>`; `lead=latest`: `GET /v2/articles?taxonomy=2&limit=` |
| `family_list` | `List.tsx` (4 style `section/list/ranked/compact`) | `GET /v2/term?id=` hoặc `GET /v2/term?taxonomy=2&slug=<slug page>` (term `-1`), rồi `GET /v2/articles?term=<id>&limit=&offset=&order=latest\|views`; term `0` dùng `?taxonomy=2` |
| `family_html` | `Html.tsx` | không |
| `family_article` | `Article.tsx` | bài đã được `page.tsx` nạp bằng `GET /v2/article/<slug>`; thêm `GET /v2/term?id=<primary_term>` (breadcrumb) và `GET /v2/articles?term=<id>&limit=7` (tin liên quan) |
| (trang) | `loader.ts` | `GET /v2/page?app=afamily&slug=<slug>` |

`params` của block đã được API giải mã sẵn thành JSON, component chỉ đọc `params.term`, `params.number`, `params.style`...
`term: -1` = "term trùng slug của page", `0` = "mọi bài của taxonomy", `> 0` = id term (quy ước của `FamilyList` PHP). Taxonomy của Afamily là `2` (`registry.ts`).

## API mới thêm cho trang này (07/12/2026)
- `GET /v2/articles?taxonomy=<id>` (không cần `term`): bài của cả taxonomy (danh sách `l:x:`/`v:x:` trong Redis).
- `GET /v2/articles/highlighted?term=|taxonomy=&limit=`: tin nổi bật theo `article_term.priority` (1 = to nhất), bù bằng bài mới nhất. Dựa theo `ArticleFeed::highlighted`, không sửa code V1 của PHP.
- Cả hai đã có test (`PagePayloadTest`) và nằm trong `docs/api-v2.md`.

## Đã so với site PHP
Home: 46 ảnh, 70 liên kết (giống). Chuyên mục `?page=2`: 16 ảnh (giống; PHP thêm 2 liên kết trước/sau của LinkPager). Bài viết: tiêu đề, breadcrumb, nội dung giống; PHP thêm 1 ảnh pixel đếm view. `/nope.htm` và `/article/zzz.htm` trả 404 với trang `404-page`.

## Chưa làm
- Đếm lượt xem: PHP chèn pixel `HitPixel` (`dt.*`). Bản Next cần route handler `/api/hit` (qua lớp trung gian, đúng quy tắc không gọi API từ trình duyệt) rồi mới gắn; hiện **chưa đếm**.
- `family_html` in HTML thô như PHP (người viết trong backend tin cậy). Không có tìm kiếm, tag, sitemap.
- CSS là bản sao của `asset/desktop/family/css/family.css`; sửa một nơi phải sửa nơi kia.
- Chưa chạy `next build` production (dev server đang chạy bình thường).

## Làm một site React mới
1. Thêm `host=app` vào `SITE_MAP` và `app` vào `REACT_APPS`; thêm `server_name` vào nginx.
2. Nếu dùng layout mới: viết `src/sites/<layout>/Layout.tsx` + các block trong `blocks/`, đăng ký một dòng trong `src/sites/registry.ts`.
3. Nếu dùng lại layout `family`: không cần code.
