# Resize ảnh (service `resizer`)

Cập nhật 08/12/2026. Tác giả: Banh Vinh <apacheservices68@gmail.com>

Tool resize viết bằng Go, chạy trong docker compose (service `resizer`, image `onthefly:latest`, mã nguồn ở repo riêng).

**Khi làm giao diện frontend mới, dùng ảnh đã resize** cho thumbnail và ảnh trong danh sách, không tải ảnh gốc.

## Cách hoạt động (theo `docker/nginx/vhost.conf`)

```
http://storage.<domain>/source/<thư mục>/i/s<số>/<tên file>
  -> có sẵn trong storage/thumbs: nginx trả luôn (cache 4 giờ)
  -> chưa có: nginx chuyển sang resizer:8080
```

Chèn `i/<size>/` ngay trước tên file. Ảnh gốc `/source/family/img-13.jpg`, ảnh 440x249 là `/source/family/i/s440/img-13.jpg`.

- Chỉ áp dụng cho ảnh dưới `/source/`, đuôi `jpg`, `jpeg`, `png`, `gif`.
- Ảnh gốc đọc từ `storage/web`, bản resize lưu ở `storage/thumbs`.

## Danh sách size

`s440` là **tên size**, không phải tham số tự do: size không có trong bảng (ví dụ `s300`) trả 404.

| Size | Kích thước | Kiểu |
|---|---|---|
| `s1280` | rộng 1280 | giữ tỉ lệ |
| `s640` | 640x360 | cắt |
| `s626` | rộng 665 | giữ tỉ lệ |
| `s490` | 490x276 | cắt |
| `s480` | rộng 480 | giữ tỉ lệ |
| `s440` | 440x249 | cắt |
| `s200` | 200x200 | cắt |
| `s146` | 146x82 | cắt |
| `s141` | 141x210 | cắt |
| `s140` | 140x140 | cắt |

- **Giữ tỉ lệ:** thu theo chiều rộng, chiều cao tự tính; ảnh gốc nhỏ hơn thì không phóng to.
- **Cắt:** cắt đúng tỉ lệ rồi resize. Ảnh quá cao cắt trên 1/4, dưới 3/4 phần thừa; ảnh quá rộng cắt đều hai bên. Ảnh gốc nhỏ hơn
  size đích **vẫn bị phóng to**.

Danh sách chính thức là `docker/resizer/sizes.yml` (mount vào container). Sửa file đó thì chạy
`docker compose restart resizer` và cập nhật bảng này; đổi kích thước của size đang dùng thì xóa thêm `storage/thumbs/*/i/<size>`.

## Cấu hình

Cấu hình khác (số worker, giới hạn ảnh, `SMART_CROP`...) có sẵn chú thích trong `docker/resizer/.env.dist`. Muốn đổi thì:

```bash
cp docker/resizer/.env.dist docker/resizer/.env     # file .env không commit
docker compose up -d resizer
```
