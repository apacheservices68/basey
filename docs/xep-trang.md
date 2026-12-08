# Xếp trang: tự chọn bài cho từng vị trí

Cập nhật 08/12/2026. Tác giả: Banh Vinh <apacheservices68@gmail.com>

## Dành cho biên tập viên

Vào backend: **Page builder → Xếp trang**.

1. Chọn layout, rồi chọn page ở ô **Page** phía trên.
2. Bên phải là trang đang chạy, thu nhỏ. Mọi block đều đang **khóa** (hệ thống tự đổ bài).
3. Bấm **🔒 Mở để xếp** ở block muốn xếp. Block hiện các nhóm **NB1, NB2...** và số bài mỗi nhóm chứa được.
4. Kéo bài từ cột bên trái vào ô. Lọc bài theo chuyên mục hoặc tìm theo tiêu đề.
   - Kéo giữa các ô để đổi thứ tự hoặc đổi nhóm. `✕` để bỏ bài ra.
   - Nhóm đã đầy: thả lên đúng bài muốn thay.
5. Bấm **Lưu & xuất bản**. Chưa bấm thì người đọc không thấy gì thay đổi. Trang ngoài cập nhật sau vài giây.

### Cần nhớ

> **Khóa lại một block đã xếp:** block quay về đổ bài tự động, và **các bài đã xếp trong block đó bị xóa** khi bấm "Lưu & xuất bản". Muốn xếp lại phải kéo từ đầu. Bấm **Hoàn tác** trước khi lưu thì chưa mất gì.

- **Block đã mở khóa chỉ hiện đúng bài bạn đã xếp.** Hệ thống không bù thêm bài. Xếp thiếu thì giao diện bị trống hoặc lệch; không xếp bài nào thì block không hiện gì. Biên tập viên chịu trách nhiệm phần này.
- Một bài không lặp trong cùng một block, nhưng được xuất hiện ở block khác.
- Bài **hẹn giờ** xếp được, nhưng chỉ hiện ngoài trang khi tới giờ.
- Bài bị gỡ hoặc xóa tự biến mất khỏi trang. Trong màn xếp trang nó được đánh dấu "đã gỡ"; phải bỏ ra mới lưu được.
- Xếp theo **page**: cùng một block đặt ở hai trang thì mỗi trang xếp riêng.
- Hai người cùng xếp một trang: người lưu sau ghi đè người lưu trước.

Trên khung xem trước, bài vừa kéo vào chỉ hiện trên ô xếp; trang bên dưới đổi sau khi lưu.

## Dành cho lập trình viên

```
Màn xếp trang -> ArrangementRepository (bảng zyz_page_arrangement)
  -> job arrangement "{page}-{block}" -> RabbitMQ -> worker -> Redis arr:{page}:{block}[:{nb}]
  -> block trên frontend đọc qua ArticleFeed::arranged()
```

- **Bảng `page_arrangement`:** mỗi bài một dòng (`page_id`, `block_id`, `position` = nhóm NB, `sort_order`, `article_id`).
  Dòng `position = 0, article_id = 0` đánh dấu block đang mở khóa.
- **Key Redis:** xem `docs/redis-flow.md`.
- **Quy tắc: block đổ bài xếp được phải có 2 nguồn dữ liệu.** Đang khóa thì lấy nguồn tự động (theo cài đặt của block: term,
  priority, mới nhất, xem nhiều, hoặc một danh sách khác); đang mở khóa thì lấy bài đã xếp.
- **Thêm block mới (họ `family`):** kế thừa `FamilyDataBlock` và viết `arrangementSlots()` (ví dụ `[1 => 1, 2 => 4]`),
  `automaticItems()` (nguồn tự động), `renderItems()` (vẽ, dùng chung cho cả hai nguồn). Xem `FamilyHero`, `FamilyList`.
  Layout khác thì implement `common\components\arrangement\ArrangeableBlock` và giữ đúng quy tắc trên.
- **Đang xếp được:** `family_hero`, `family_list` (trừ block có phân trang). Layout khác chưa có block nào.
- **Page không hiện trong danh sách:** page loại `detail`, `tag`, `search` và trang `-404-page`.
- **Xem trước:** frontend chỉ đánh dấu block khi URL có `?arrange=<token>` ký bằng `APP_SECRET` (hạn 2 giờ). Domain lấy từ
  bản đồ app; trang gửi vị trí block về `BACKEND_HOST_INFO` bằng `postMessage`.
- **Provider:** chạy với `db` và `redis`. `s3` và `elasticsearch` chưa lưu dữ liệu xếp trang, block vẫn tự động.
- **Sau khi triển khai:** `php console/yii migrate/up`, khởi động lại worker (`supervisorctl restart all`).
  Redis bị xóa thì `php console/yii feed/rebuild` dựng lại cả dữ liệu xếp trang.
- **Chưa làm:** site Next.js (`web-next/`) và API v2 chưa đọc dữ liệu xếp trang.
- **Test:** `tests/common/unit/ArrangementTest.php`, `tests/backend/ArrangementCest.php`.
