# Render page block: cách viết một block mới

Author: Banh Vinh <apacheservices68@gmail.com> · Cập nhật 09/12/2026

Tài liệu này dành cho người viết block mới. Làm theo `template/desktop/family/` là đúng cấu trúc.

## 1. Năm quy tắc phải nhớ

1. **Template chỉ lo giao diện** và gọi block. Không đặt service dữ liệu trong `template/`.
2. **Class chính của block làm hết logic:** nhận tham số, lấy dữ liệu, đưa sang output. Không tách ra ngoài.
3. **Lấy dữ liệu qua `z()->dbHelper->...`**, không query thẳng database ở frontend.
4. **Hiển thị qua `<id>_block_output.php`.** Có nhiều kiểu thì output gọi tiếp sang `views/`.
5. **Hằng số ít thì khai báo ngay trong class.** Nhiều mới tách file (trong thư mục block; dùng chung cả template thì đặt cạnh `app_info.ini`).

## 2. Một trang được dựng thế nào

```
URL ─► Page (cấu hình ở backend /pb/page, chọn layout)
        └─► file layout (template/desktop/<layout>/layouts/*.php)
              └─► BlockRenderTemplateWidget cho từng region (Header, Content, Sidebar, Footer)
                    └─► dbHelper->getBlocksByPageRegion()  : các block đã đặt vào region
                          └─► class của block: run()
                                ├─ đọc tham số đã lưu ở backend
                                ├─ lấy dữ liệu qua dbHelper
                                └─ render <id>_block_output.php
```

## 3. Cấu trúc thư mục

```
template/desktop/<layout>/
  app_info.ini            khai báo template
  assets/                 css, js, ảnh
  layouts/                khung trang; info.ini khai báo types và regions
  blocks/
    <id>/
      info.ini                 khai báo block                      (bắt buộc)
      <TenClass>.php           class chính: toàn bộ logic          (bắt buộc)
      <id>_block_input.php     form cấu hình trong backend         (bắt buộc)
      <id>_block_output.php    giao diện ngoài frontend            (bắt buộc)
      views/                   các kiểu hiển thị phụ               (khi cần)
```

`<id>` là tên thư mục, đồng thời là phần đầu tên file input và output.

**`<id>` phải duy nhất trên mọi template**, vì hệ thống tìm block chỉ theo id. Hãy thêm tên layout làm tiền tố: `family_hero`, `ttc_menu`.

## 4. Viết block mới từng bước

Ví dụ: block `family_latest`, hiện N bài mới nhất.

### 4.1. `blocks/family_latest/info.ini`

```ini
; Block family_latest
[block]
id=family_latest
name=family_latest
version=1.0
class=FamilyLatest
```

### 4.2. `blocks/family_latest/FamilyLatest.php`

Block hiện danh sách bài thì kế thừa `FamilyDataBlock` để dùng được chức năng "Xếp trang" (mục 6).

```php
<?php

declare(strict_types=1);

namespace template\desktop\family\blocks\family_latest;

use template\desktop\family\blocks\FamilyDataBlock;

class FamilyLatest extends FamilyDataBlock
{
    public $id = 'family_latest';
    public $number = 5;

    # 12092026 Every name here is a public property that the backend form saves.
    public function params(): array
    {
        return ['number' => 'Number of stories'];
    }

    public function validate(): bool
    {
        parent::validate();
        if ((int)$this->number < 1 || (int)$this->number > 20) {
            $this->addError('number', 'Number must be between 1 and 20.');
        }
        return !$this->hasErrors();
    }

    public function arrangementSlots(): array
    {
        return [1 => max(1, (int)$this->number)];
    }

    protected function automaticItems(): array
    {
        return [1 => z()->dbHelper->getListByTermV2(self::TAXONOMY_ID, 0, max(1, (int)$this->number))];
    }

    protected function renderItems(array $items): string
    {
        $list = $items[1] ?? [];
        return $list ? $this->output(['items' => $list]) : '';
    }
}
```

### 4.3. `blocks/family_latest/family_latest_block_input.php`

Tên ô nhập luôn là `Block[<tên tham số>]`. Giá trị hiện tại đọc từ `$block_model`.

```php
<?php
use yii\helpers\Html;

/** @var object $block_model */
?>
<div class="form-group"><label>Number of stories (1-20)</label>
    <?= Html::input('number', 'Block[number]', $block_model->number, ['class' => 'form-control']) ?></div>
```

### 4.4. `blocks/family_latest/family_latest_block_output.php`

Output chỉ hiển thị dữ liệu được đưa vào. `$this->context` chính là object block.

```php
<?php
use yii\helpers\Html;

/** @var array[] $items */
?>
<ul class="fm-list-mini">
    <?php foreach ($items as $item): ?>
        <li><a href="<?= $this->context->articleUrl($item) ?>">
            <img src="<?= $this->context->thumbnail($item) ?>" alt="">
            <span><?= Html::encode($item['title']) ?></span>
        </a></li>
    <?php endforeach ?>
</ul>
```

Nhiều kiểu hiển thị (xem `family_list`): output chọn file rồi gọi tiếp.

```php
echo $this->render('views/' . $style, ['items' => $items]);
```

### 4.5. Đưa block lên trang

1. Backend **System → Cache → fileCache → Flush Cache**. Danh sách block được cache, không flush thì không thấy block mới.
2. Mở `/pb/page`, tạo block loại `family_latest`, điền form, kéo vào một region của trang.
3. Mở trang ngoài frontend để kiểm tra. Với `DATA_DRIVER=redis`, thay đổi đi qua worker nên trễ vài giây.

## 5. Lấy dữ liệu qua `dbHelper`

`DATA_DRIVER` trong `.env` quyết định nguồn (`db` = MySQL, `redis` = Redis). Block không cần biết đang đọc từ đâu.

| Hàm (`z()->dbHelper->...`) | Trả về |
|---|---|
| `getListByTermV2($taxonomyId, $termId, $limit, $offset, $order)` | bài theo chuyên mục; `$termId = 0` là mọi chuyên mục của taxonomy; `$order` là `latest` hoặc `views` |
| `getListByPriorV2($taxonomyId, $termId, $limit)` | bài có độ ưu tiên 1 đến 3 (không bù bài) |
| `countByTermV2($taxonomyId, $termId)` | số bài, dùng cho phân trang |
| `getObjectDetailBySlugV2($slug)` | chi tiết bài đã đăng, hoặc `null` |
| `getTermByIdV2($taxonomyId, $id)` | chuyên mục theo id |
| `getTermBySlugV2($slug, $taxonomyId)` | chuyên mục theo slug (chú ý thứ tự tham số) |
| `getPrimaryTermIdV2($articleId)` | id chuyên mục gốc của bài |
| `getArrangementV2($pageId, $blockId)` | bài đã xếp tay |
| `getMenuItemsV2($key)` | các mục của menu |

Dữ liệu trả về là **mảng**, không phải object: `$item['title']`.

Các hàm không có đuôi `V2` như `getListByTerm()`, `getListByPrior()` còn dựa trên model `Object` cũ. Đừng dùng cho block mới.

**Thiếu hàm đọc thì làm sao?** Không sửa hàm cũ. Thêm hàm `...V2` ở đủ ba chỗ trong `common/components/data/`:

| File | Việc |
|---|---|
| `DataProvider.php` | hàm public, chuyển tiếp xuống tầng dữ liệu |
| `ArticleReadV2.php` | bản đọc MySQL |
| `RedisArticleReadV2.php` | bản đọc Redis, đi qua `common/components/feed/FeedReader.php` |

Hai bản phải trả về cùng một dạng dữ liệu. Key Redis mới thì cập nhật `docs/redis-flow.md`.

## 6. "Xếp trang": block danh sách có hai nguồn

Block danh sách bài xếp được phải có đủ hai nguồn (xem `docs/xep-trang.md`):

- **Mở khóa:** hiện đúng các bài biên tập viên chọn tay, không tự bù.
- **Khóa:** lấy danh sách tự động của block.

`FamilyDataBlock` đã lo việc chọn nguồn. Block chỉ cần viết:

| Hàm | Việc |
|---|---|
| `arrangementSlots()` | các vị trí và sức chứa, ví dụ `[1 => 1, 2 => 4]`; trả `[]` nếu không cho xếp |
| `automaticItems()` | danh sách tự động, cùng dạng `vị trí => bài` |
| `renderItems($items)` | gọi `$this->output(...)`, dùng chung cho cả hai nguồn |
| `prepare()` (tùy chọn) | trả `false` để ẩn block, ví dụ chuyên mục không tồn tại |

Block không phải danh sách (menu, HTML, chi tiết bài) thì kế thừa `FamilyBlock` và viết `renderBlock()`.

## 7. Class gốc `FamilyBlock` cho sẵn

| Thành phần | Công dụng |
|---|---|
| `TAXONOMY_ID` | taxonomy riêng của site `family` |
| `setParams()`, `validate()`, `addError()` | nhận và kiểm tra tham số từ backend |
| `beforeBlockSave()`, `afterBlockSave()` | móc trước và sau khi lưu |
| `output($data)` | render `<id>_block_output.php` |
| `articleUrl()`, `termUrl()`, `thumbnail()` | dùng trong output qua `$this->context` |

Làm template mới thì tạo class gốc riêng của template đó theo cùng cách.

## 8. Kiểm tra trước khi xong

- [ ] Thư mục có `info.ini`, class, `_block_input.php`, `_block_output.php`; id duy nhất.
- [ ] Mọi tên trong `params()` là thuộc tính `public`.
- [ ] Không có `::find()` hay câu SQL trong phần chạy ở frontend. Query để đổ danh sách chọn trong form backend thì được.
- [ ] Output dùng `Html::encode()` cho dữ liệu người nhập.
- [ ] Flush cache, đặt block lên trang, xem thử cả `DATA_DRIVER=db` và `redis`.
- [ ] `docker compose exec -u 1000 app composer test`.

## 9. Lưu ý khi đọc code cũ

Vài block trong `ttc` và `news` không theo đúng các bước trên (ví dụ `_block_output.php` để trống và class gọi thẳng `views/`). Đừng chép phần đó. Block mới làm theo tài liệu này.
