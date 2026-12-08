# Frontend Next.js (`web-next/`)

Author: Banh Vinh <apacheservices68@gmail.com>

Ngày: 07/12/2026

## Nằm ở đâu
Cùng repo, thư mục `web-next/` ở gốc, cạnh `api/ backend/ frontend/`. Là một service riêng (Next.js 16, React 19, TypeScript),
có `package.json` và `node_modules` riêng. Không có file PHP nào bị đổi; nó chỉ **đọc** qua API v2 (`docs/api-v2.md`).

```
web-next/
├── src/app/[[...slug]]/route.ts    bắt mọi đường dẫn: domain -> site, đường dẫn -> slug page, gọi API, render
├── src/app/healthz/route.ts        kiểm tra sống
├── src/app/api/revalidate/route.ts xóa cache theo tag (worker gọi sau mỗi job)
├── src/lib/                        api.ts (gọi v2, cache theo tag), site.ts, path.ts, config.ts, types.ts
├── src/renderers/                  mỗi layout một renderer: rawhtml.ts (đã có), index.ts (đăng ký layout -> renderer)
└── tests/                          vitest (path, rawhtml, route)
```

## Chạy
```
docker compose --profile next up -d web-next        # dev server, cổng 3000 trong mạng compose
```
Mở http://dailynails2.yii2-starter-kit.localhost (nginx chuyển sang `web-next`). Domain `dailynail` cũ vẫn do PHP phục vụ, không bị đụng tới.
Test / kiểm tra kiểu / build (trong Docker, theo quy ước của repo):
```
docker compose run --rm -u 1000 -e HOME=/tmp node sh -c 'cd web-next && npx vitest run && npx tsc --noEmit && npx next build'
```

## Hai kiểu site
- `rawhtml` (dailynails2): cả trang là HTML dựng sẵn, route handler, xem `docs/dailynails2-nextjs.md`.
- `family` (afamily2): trang ghép từ block, mỗi block là React component tự gọi API, xem `docs/afamily2-nextjs.md`.
Biến môi trường: `SITE_MAP` (host=app), `REACT_APPS` (app vẽ bằng React; `src/proxy.ts` rewrite host đó sang `/site/*`).

## Cách hoạt động (pilot Daily Nails)
1. Request vào `dailynails2...` -> nginx -> Next.
2. Site: nếu có `SITE_APP` thì dùng luôn (pilot: `dailynail`, nội dung của site cũ), nếu không thì gửi `host` cho API để tra app.
3. `/` là `home`, `/services.htm` là `services` (bỏ hậu tố `.htm`). Đường dẫn không phải slug (vd `favicon.ico`) là 404.
4. Gọi `GET /v2/page`, cache 30 giây trong Next (`REVALIDATE_SECONDS`), có tag `page:<app>:<slug>`. Worker feed xóa tag này khi dữ liệu đổi (xem `docs/data-workflow.md` mục 2.2).
5. Chọn renderer theo `page.layout`. `rawhtml` nối các block `raw_html` của vùng 0 y như PHP, thay `{{env:PUBLIC_*}}` (chỉ tên bắt đầu bằng `PUBLIC_`).
6. Không có page thì lấy trang `404-page` của site, trả status 404.

Kết quả đã so với site PHP: home, services, gallery, contact có HTML giống từng byte.

## Thêm một layout mới
Viết renderer trong `src/renderers/`, đăng ký trong `src/renderers/index.ts`. Layout chưa port trả 501.
**Giới hạn đã biết:** `route.ts` và `page.tsx` không thể cùng một đường dẫn. `rawhtml` là cả tài liệu HTML nên dùng route handler.
Layout React (family) đã giải bằng `src/proxy.ts`: host React được rewrite sang `/site/*` (nhóm `page.tsx`).

## Quy tắc: trình duyệt không gọi thẳng API PHP
Trình duyệt -> Next (route handler trung gian, có cache và giới hạn tốc độ) -> API v2 (chỉ trong mạng nội bộ).
Tính năng tương tác (tìm kiếm, xem thêm) phải qua route handler trong `web-next/`, không gọi `api.*` từ client component.
CORS của v2 đã đóng và nginx cache `/v2/` 5 giây (07/12/2026). Trước khi lên production: chỉ cho mạng nội bộ truy cập API và thêm `limit_req` cho `/v2/`.

## Chưa làm
Image production (Dockerfile, `output: standalone` đã bật), layout `news`, route handler đếm view (`/api/hit`), tìm kiếm, tag, sitemap.
