# Dựng trang dailynails2 bằng Next.js

Author: Banh Vinh <apacheservices68@gmail.com>

Ngày: 07/12/2026

`http://dailynails2.yii2-starter-kit.localhost` là bản Next.js của site `dailynail` (PHP, domain `dailynail.yii2-starter-kit.localhost`, **không bị đụng tới**).
Cả hai đọc cùng dữ liệu (app `dailynail`, layout `rawhtml`); HTML trả về giống từng byte (đã so: `/`, `/services.htm`, `/gallery.htm`, `/contact.htm`).

## API dùng
Chỉ **một** endpoint, gọi từ server Next (không phải trình duyệt):

| Việc | API | Ghi chú |
|---|---|---|
| Lấy trang và các block | `GET /v2/page?app=dailynail&slug=<slug>` | `slug`: `home`, `services`, `deals`, `happy-hour`, `gallery`, `employment`, `party`, `promotion`, `contact`, `sign-up`, `404-page` |

Mỗi trang là một vùng `page` (region 0) gồm 5 block `raw_html` (`head`, `header`, `content`, `footer`, `scripts`) mà `params.html` là một đoạn HTML.
Không dùng `/v2/menu`, `/v2/term`, `/v2/articles` vì site này không có bài viết, menu nằm sẵn trong HTML.

Trả về của API (rút gọn): `{"app":"dailynail","page":{"slug":"home","layout":"rawhtml","display_type":"blank",...},"regions":[{"region":0,"key":"page","blocks":[{"type":"raw_html","params":{"html":"..."}}]}]}`.

## Luồng một request
1. Trình duyệt -> nginx (`docker/nginx/vhost.conf`, khối `NEXT.JS PILOT`) -> container `web-next:3000`.
2. `src/proxy.ts`: host `dailynails2` không nằm trong `REACT_APPS` nên đi tiếp tới route handler.
3. `src/app/[[...slug]]/route.ts`: host -> app bằng `SITE_MAP` (`dailynails2...=dailynail`), đường dẫn -> slug (`/` = `home`, `/services.htm` = `services`; `favicon.ico` hay đường dẫn lồng nhau là 404).
4. `src/lib/api.ts` gọi `GET /v2/page`, Next cache 30 giây (`REVALIDATE_SECONDS`), tag `page:dailynail:<slug>`.
5. `src/renderers/rawhtml.ts` nối các `raw_html` của region 0 thành một tài liệu HTML, thay `{{env:PUBLIC_*}}` (chỉ tên bắt đầu bằng `PUBLIC_`, ví dụ `PUBLIC_GA_MEASUREMENT_ID`).
6. Không có page: lấy `404-page` của site, trả status 404. Không có luôn: 404 chữ thường.

Vì `rawhtml` là cả tài liệu HTML nên dùng **route handler** (không có React, không có hydrate). Ảnh, css, js vẫn do domain `storage.*` phục vụ như site PHP.

## Cấu hình (docker-compose, service `web-next`, profile `next`)
| Biến | Giá trị | Ý nghĩa |
|---|---|---|
| `API_BASE_URL` | `http://api.yii2-starter-kit.internal` | địa chỉ API trong mạng compose |
| `SITE_MAP` | `dailynails2...=dailynail,afamily2...=afamily` | host -> app |
| `REACT_APPS` | `afamily` | app vẽ bằng React; `dailynail` không có trong đó |
| `REVALIDATE_SECONDS` | `30` | thời gian cache trang trong Next |
| `PUBLIC_GA_MEASUREMENT_ID` | từ `.env` | điền vào `{{env:...}}` |

## Chạy
```
docker compose --profile next up -d web-next
docker compose run --rm -u 1000 -e HOME=/tmp node sh -c 'cd web-next && npx vitest run && npx tsc --noEmit'
```
Sửa nội dung: vẫn sửa block trong backend Page builder, worker đẩy vào Redis, API đọc ra, Next lấy lại sau tối đa 30 giây (cộng 5 giây cache nginx của API).

## Làm site rawhtml thứ hai (ví dụ nailsXXX2)
1. Thêm `host=app` vào `SITE_MAP`, thêm `server_name` vào khối `NEXT.JS PILOT` của nginx.
2. Không cần code mới: layout `rawhtml` đã có renderer.
