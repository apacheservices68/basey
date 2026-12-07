# Resource tool (`backend/modules/resource`)

Thư viện media của CMS: upload ảnh / video / âm thanh / tài liệu, dùng trong editor soạn bài.
Tool này **độc lập với page block và feed** (không qua RabbitMQ/Redis): file nằm ở domain storage, bài viết chỉ giữ URL.
Menu: **Resources** (`/rs/resource/index`). Trong form bài viết: nút **Thư viện** trên toolbar Froala.

## Luồng

```
Editor (Froala) --nút--> dialog (iframe /rs/resource/index?embed=1)
      ▲                         │ chọn / upload / cắt ảnh
      └──── postMessage ────────┘   (cỡ ảnh, căn lề, WebP)
```

- `ResourceController`: `index` (trang), `list`, `upload`, `update`, `crop`, `delete` (JSON; mọi thao tác ghi chỉ nhận POST + CSRF).
- `services/`: `FileInspector` (kiểm tra), `FileNamer` (đặt tên), `ImageSanitizer` (bỏ EXIF/GPS, xoay đúng chiều), `ResourceUploader` (pipeline + chống trùng),
  `ImageCropper`, `ResourcePresenter` (URL, kích thước), `ResourceLibrary` (tìm kiếm), `ResourceStorage`/`LocalResourceStorage`.
- Giao diện: `web/library.js` + `library.css` (JS thuần), `web/picker.js` (nút Froala). Cropper.js 1.5 chỉ dùng cho khung cắt.

## Quy tắc an toàn

| Mục | Quy tắc |
| --- | --- |
| Loại file | whitelist đuôi; **nội dung thật** (finfo / getimagesize) phải khớp đuôi, MIME do trình duyệt gửi bị bỏ qua. Không nhận svg/html/php/swf/flv… |
| Tên file | `slug-<8 hex ngẫu nhiên>.ext`, lưu `Y/m/d/` trong `storage/web/source/zyz/r/` |
| Dung lượng | theo loại: ảnh 10, video 60, âm thanh 30, tài liệu 20 MB (đổi bằng `RESOURCE_MAX_MB_*`, không vượt `upload_max_filesize`) |
| Xóa/sửa | POST + CSRF; chỉ người upload hoặc `administrator`; xóa cả dòng DB lẫn file |
| Thực thi | nginx domain storage **không chạy PHP** trong `/source/` (chỉ `index.php` của glide); thêm `nosniff` |
| RBAC | route `/rs/*` đi qua bộ lọc RBAC chung của backend (user `manager` hiện bị 403) |

Cấu hình `.env` (tùy chọn): `RESOURCE_MAX_MB_IMAGE|VIDEO|AUDIO|DOCUMENT`, `RESOURCE_ALLOWED_EXT` (thu hẹp danh sách đuôi).
Nginx backend cho phép body 64 MB; `docker/php/php.ini` đặt `upload_max_filesize`/`post_max_size` = 64M (cần build lại image `app` mới có hiệu lực).

## Tính năng

- Kéo thả, dán ảnh (Ctrl+V), nhiều file cùng lúc, thanh tiến trình từng file.
- Tìm theo tên/mô tả/alt, lọc loại, người upload, khoảng ngày; cuộn vô hạn.
- Alt text, tiêu đề, mô tả; sao chép URL.
- Chống trùng: cùng nội dung (sha1) thì dùng lại bản ghi cũ.
- Cắt ảnh (tỉ lệ tự do/1:1/4:3/16:9/3:2) và xoay 90°; **lưu thành ảnh mới**, ảnh gốc và các bài đang dùng không đổi. Cắt chạy ở server (GD) vì domain storage không có CORS.
- Kích thước 1280/626/440/146 và WebP là URL glide đã ký trên domain storage (server resize cũ `i/s440/` không còn). GIF chỉ có bản gốc để giữ animation.
- Chèn vào bài: ảnh (có thể bọc căn trái/phải/giữa bằng style inline vì frontend dùng Bootstrap 4), `<video>`/`<audio>` HTML5, tài liệu là link.

## Cách lưu trong bài viết (`alt_source_from="rs"`)

Trong editor ảnh/video/link hiển thị với URL đầy đủ, nhưng khi lưu bài chỉ còn đường dẫn, kèm cờ nhận biết:

```html
<img src="/source/zyz/r/2026/12/07/a.jpg" alt="..." alt_source_from="rs">
<img src="/cache/zyz/r/2026/12/07/a.jpg?w=440&amp;s=<chữ ký>" alt_source_from="rs">   <!-- bản resize qua glide -->
```

- `common/components/resource/ResourceUrlCodec`: `compact()` khi lưu, `expand()` khi hiển thị (xóa cờ, gắn lại domain từ `RESOURCE_URL` hiện tại).
  Áp dụng cho `src` của `img/video/audio/source` và `href` của `a`; URL ngoài domain storage không bị đụng tới.
- Lưu: `common\behaviors\ResourceUrlBehavior` gắn trên `Article` (trước insert/update, mọi đường lưu đều qua).
- Hiển thị: form sửa bài trong backend (để editor thấy ảnh), block `family_article`, view `frontend/views/article/*`, API `v1/article`.
  Block hay template mới đọc `body` của bài thì gọi `ResourceUrlCodec::default()->expand($body)` trước khi in.
- Đổi domain storage chỉ cần sửa `RESOURCE_URL`, không phải sửa bài đã lưu (chữ ký glide không phụ thuộc domain).

## Chưa làm / giới hạn

- Chưa có kho S3 (chỉ có interface `ResourceStorage` để cắm sau); chưa upload chia mảnh (resumable) vì giới hạn đã hạ xuống 60 MB.
- Chưa tự tạo poster video / chuyển mã (cần ffmpeg trong image `app`).
- Bài cũ chứa URL kiểu `.../i/s626/...` hoặc shortcode `[VIDEO]...[/VIDEO]` không được tool này sửa lại.
