# Hướng dẫn tạo một trang web mới từ A đến Z (không cần biết lập trình)

Tác giả: Banh Vinh <apacheservices68@gmail.com> · Cập nhật 12/07/2026

Tài liệu này dành cho người **chưa biết kỹ thuật**. Bạn chỉ cần có sẵn:

- Một **thư mục giao diện HTML** gồm các file `.html` và các thư mục `css`, `js`, `img` (ảnh).
- Một **tên miền** đã chọn.
- Một **tài khoản đăng nhập trang quản trị (backend)**.

Ví dụ xuyên suốt: website giới thiệu tiệm nails **My Nails Studio** ở Houston, Texas, tên miền
`mynails.yii2-starter-kit.localhost`, có 4 trang: **Trang chủ, Dịch vụ (Services), Bảng giá (Pricing), Liên hệ (Contact)**.
Bạn thay tên, domain, nội dung bằng của mình.

> Muốn tập trước? Thư mục mẫu nằm ở `docs/examples/mynails-site/` (4 trang HTML + css + js + ảnh). Làm đúng các bước dưới đây với nó.

---

## 0. Hiểu nhanh 4 khái niệm (đọc 1 phút)

| Từ trong trang quản trị | Nghĩa dễ hiểu | Ví dụ |
|---|---|---|
| **App** | "Một website". Gắn **tên miền** với một **mã ngắn (slug)** | tên miền `mynails.…` ↔ mã `mynails` |
| **Block** | "Một khối nội dung". Ở đây mỗi block chứa **toàn bộ mã HTML của một trang** | block `mynails home` chứa HTML trang chủ |
| **Page** | "Một trang". Mỗi trang đặt 1 block vào và có **tên gọi theo quy tắc** `mã-app` + `-` + `tên-trang` | `mynails-home`, `mynails-services` |
| **Slug** | Tên viết liền, không dấu, dùng làm địa chỉ | `services` ↔ địa chỉ `/services.htm` |

Cách chúng nối với nhau:

```
Tên miền  ──(App)──►  mã "mynails"
Địa chỉ /services.htm  ──►  Page tên "mynails-services"  ──►  Block chứa HTML trang Dịch vụ
```

**Quy tắc đặt tên trang (quan trọng nhất, sai chỗ này là trang không hiện):**

| Người dùng mở địa chỉ | Phải có Page tên (slug) |
|---|---|
| `http://mynails.yii2-starter-kit.localhost/` (trang chủ) | `mynails-home` |
| `…/services.htm` | `mynails-services` |
| `…/pricing.htm` | `mynails-pricing` |
| `…/contact.htm` | `mynails-contact` |

Tức là: **địa chỉ `/tên.htm` ↔ page `mãApp-tên`**. Đuôi là `.htm` (không phải `.html`).

---

## 1. Việc cần làm một lần bởi người kỹ thuật (hỏi quản trị viên, bạn không phải làm)

Nếu hệ thống đã chạy sẵn, bỏ qua mục này. Bạn chỉ cần chắc chắn:

1. Hệ thống đang chạy, **bao gồm cả "worker"** (`docker compose up -d`). Worker là bộ phận đưa thay đổi lên trang web. Nếu tắt, trang sẽ không cập nhật.
2. Domain dạng `ten.yii2-starter-kit.localhost` đã được máy chủ web nhận sẵn (có dấu `*`). Với domain khác dạng đó, người kỹ thuật phải thêm vào `server_name` của file `docker/nginx/vhost.conf` rồi khởi động lại nginx.
3. Trình duyệt tự hiểu `*.localhost` (Chrome, Edge, Firefox đều được). Nếu máy bạn không mở được domain, nhờ người kỹ thuật thêm dòng `127.0.0.1 mynails.yii2-starter-kit.localhost` vào file `hosts` của máy.
4. Có kiểu giao diện **"Raw HTML - full page"** (đã được cài sẵn trong hệ thống). Đây là kiểu "để nguyên HTML của bạn, không thêm gì xung quanh".
   Nếu vừa có người thêm một kiểu giao diện (template) mới mà chưa thấy trong danh sách **Layout** hoặc danh sách loại block, hãy xóa bộ nhớ đệm của danh sách này: đăng nhập backend → **System → Cache** (địa chỉ `http://backend.yii2-starter-kit.localhost/system/cache/index`) → ở dòng **`fileCache`** bấm **Flush Cache** → xác nhận. An toàn: hệ thống tự dựng lại danh sách domain ngay sau đó.

---

## Bước A. Chuẩn bị HTML (làm trên máy bạn, bằng Notepad hoặc VS Code)

Các file HTML của bạn đang gọi css, js, ảnh bằng **đường dẫn tương đối** (ví dụ `css/style.css`). Khi chạy trên web mới, các đường dẫn đó phải đổi thành **địa chỉ đầy đủ**. Bạn làm 2 việc: đổi đường dẫn tài nguyên, và đổi link giữa các trang.

### A1. Đổi đường dẫn css, js, ảnh

Mở **từng file HTML**, dùng chức năng **Tìm và Thay thế (Find & Replace, phím Ctrl+H)** và thay lần lượt:

| Tìm | Thay bằng |
|---|---|
| `href="css/` | `href="http://storage.yii2-starter-kit.localhost/mynails/css/` |
| `src="js/` | `src="http://storage.yii2-starter-kit.localhost/mynails/js/` |
| `src="img/` | `src="http://storage.yii2-starter-kit.localhost/mynails/img/` |

Ví dụ trước và sau:

```html
<!-- trước -->  <link rel="stylesheet" href="css/style.css">
<!-- sau   -->  <link rel="stylesheet" href="http://storage.yii2-starter-kit.localhost/mynails/css/style.css">
```

Lưu ý:
- Đổi `mynails` thành **tên thư mục bạn sẽ tạo ở Bước 1** (cứ dùng đúng mã app cho dễ nhớ).
- Nếu trong HTML có ảnh nền kiểu `style="background:url(img/ten.jpg)"` hoặc `srcset="img/..."` thì đổi tương tự.
- **Trong file `.css`, đường dẫn ảnh kiểu `url(../img/ten.png)` thì KHÔNG cần đổi**, vì css và ảnh cùng nằm trên một nơi.

### A2. Đổi link giữa các trang

Link menu (ví dụ `<a href="services.html">`) phải trỏ sang địa chỉ mới:

| Trong HTML cũ | Đổi thành |
|---|---|
| `href="index.html"` | `href="/"` |
| `href="services.html"` | `href="/services.htm"` |
| `href="pricing.html"` | `href="/pricing.htm"` |
| `href="contact.html"` | `href="/contact.htm"` |

Quy tắc: **bỏ `.html`, thêm `.htm`, thêm dấu `/` ở đầu**. Trang chủ chỉ là `/`.

### A3. Tiêu đề và mô tả của trang nằm trong HTML

Hệ thống **không tự thêm** gì vào trang. Tiêu đề (thẻ `<title>`) và mô tả (`<meta name="description" …>`) bạn phải để sẵn **trong HTML**, nằm giữa `<head>` và `</head>`. Mỗi trang nên có tiêu đề riêng.

---

## Bước 1. Đưa css, js, ảnh lên (Files → Manager)

1. Đăng nhập trang quản trị: **http://backend.yii2-starter-kit.localhost**
2. Menu bên trái chọn **Files → Manager**. Bạn thấy một trình quản lý file giống Windows Explorer.
3. Bấm vào thư mục gốc (tên **web**) ở khung bên trái.
4. Bấm **chuột phải vào khoảng trống** → **New folder** (Thư mục mới) → gõ tên `mynails` → Enter.
5. Bấm đúp vào thư mục `mynails` để mở. Tạo thêm 3 thư mục con bằng cách làm lại như bước 4: `css`, `js`, `img`.
6. Mở thư mục `css`, bấm nút **Upload** trên thanh công cụ (hoặc **kéo file từ máy vào khung**) rồi chọn các file `.css` của bạn. Làm tương tự: file `.js` → thư mục `js`, ảnh → thư mục `img`.

Cấu trúc đúng sẽ là:

```
web/
└── mynails/
    ├── css/style.css
    ├── js/main.js
    └── img/logo.svg ...
```

**Kiểm tra ngay:** mở địa chỉ dưới đây trong trình duyệt (đổi `style.css` thành tên file của bạn). Bạn phải thấy **chữ mã css** hiện ra, không phải trang lỗi:

```
http://storage.yii2-starter-kit.localhost/mynails/css/style.css
```

> Nếu thấy trang trắng hoặc lỗi thay vì mã css: file chưa lên hoặc nằm sai thư mục. Hãy kiểm tra lại cây thư mục ở trên.

---

## Bước 2. Tạo "App" (gắn tên miền với website)

1. Menu bên trái: **Page builder → Apps (domains)**.
2. Phần đầu trang có khung **"Create a new app"**. Điền:

| Ô | Điền gì | Ví dụ |
|---|---|---|
| **Name** | Tên dễ nhớ của website | `My Nails Studio` |
| **Slug** | Mã ngắn: **chỉ chữ, số, gạch dưới `_`. KHÔNG có dấu gạch ngang `-`**, không dấu cách | `mynails` |
| **Domain** | Chỉ phần tên miền, không có `http://` | `mynails.yii2-starter-kit.localhost` |
| **Description** | Ghi chú (tùy chọn) | `Tiệm nails ở Houston TX` |
| **Active** | **Phải được tick** | ✔ |

3. Bấm **Create**. Bạn thấy dòng mới trong bảng bên dưới.

> **Vì sao slug không được có dấu `-`?** Vì tên trang sẽ là `mãApp-tênTrang` (ví dụ `mynails-home`); hệ thống tách chữ ở dấu `-` đầu tiên. Nếu mã app có `-`, trang sẽ không tìm thấy.

Sau bước này hệ thống tự ghi nhớ domain `mynails.yii2-starter-kit.localhost` thuộc về app `mynails`. Bạn không cần làm gì thêm.

---

## Bước 3. Tạo "Block" cho từng trang (dán HTML)

Làm **4 lần** (mỗi trang một block).

1. Menu bên trái: **Page builder → Blocks**.
2. Bấm nút xanh **New block** (góc phải).
3. Trang **"Choose a block type"**: chọn loại **Raw HTML**. (Có ô tìm kiếm, gõ `raw` cho nhanh.)
4. Điền:
   - **Name**: tên block, ví dụ `mynails home`. Mẹo: dùng `mãApp + tên trang` để sau này dễ tìm.
   - **HTML**: mở file HTML của trang (đã sửa ở Bước A), **chọn hết (Ctrl+A), sao chép (Ctrl+C)**, dán (Ctrl+V) vào ô này. Dán **cả trang**, từ `<!DOCTYPE html>` đến `</html>`.
5. Bấm **Save**.

Lặp lại cho các trang còn lại:

| Tên block | Dán nội dung của file |
|---|---|
| `mynails home` | `index.html` |
| `mynails services` | `services.html` |
| `mynails pricing` | `pricing.html` |
| `mynails contact` | `contact.html` |

> Ô HTML bắt buộc phải có nội dung, để trống sẽ báo lỗi "HTML is required".

---

## Bước 4. Tạo "Page" cho từng trang

Làm **4 lần**. Đây là bước gắn tên trang với block.

1. Menu bên trái: **Page builder → Pages**, bấm nút xanh **Create Dynamic Page**.
2. Điền **phần trên của form**:

| Ô | Điền gì | Ví dụ trang chủ |
|---|---|---|
| **Name** | Tên nội bộ | `MyNails Home` |
| **Title** | Tiêu đề trang | `Home \| My Nails Studio, Houston TX` |
| **Slug** | **Đúng quy tắc `mãApp-tênTrang`** | `mynails-home` |
| **Keywords** | Từ khóa, cách nhau dấu phẩy | `nails, manicure, pedicure, Houston` |
| **Description** | Mô tả ngắn | `Family-owned nail salon in Houston, Texas.` |

3. **Hàng thiết lập kế tiếp:**

| Ô | Chọn |
|---|---|
| **Status** | `Active` |
| **Cache value** | để nguyên `-1` |
| **Allow index**, **Allow follow** | tick cả hai |

4. **Hàng chọn kiểu giao diện (quan trọng):**

| Ô | Chọn |
|---|---|
| **Layout** | **`Raw HTML - full page`** |
| **Display type** | **`blank`** (sau khi chọn Layout, ô này mới có lựa chọn) |
| **Display app** | `All` |
| **Parent** | để nguyên (không có) |

5. Kéo xuống phần **Blocks**. Bạn thấy:
   - Một khung **Block library** (thư viện block) có ô tìm kiếm, liệt kê các block bạn đã tạo.
   - Một vùng tên **Page** (hiện dòng "Drop blocks here" khi còn trống).
6. Trong **Block library**, tìm block `mynails home`. Ở dòng đó, chọn **Add to region** = `Page`, rồi bấm **Add**. Block xuất hiện trong vùng **Page**.
7. Bấm **Save** ở cuối form. Thấy thông báo "Save page successfully!" là xong.

Làm lại cho 3 trang còn lại, **chú ý Slug và Block phải khớp nhau**:

| Page (Name) | **Slug** | Block đặt vào vùng Page |
|---|---|---|
| MyNails Home | `mynails-home` | `mynails home` |
| MyNails Services | `mynails-services` | `mynails services` |
| MyNails Pricing | `mynails-pricing` | `mynails pricing` |
| MyNails Contact | `mynails-contact` | `mynails contact` |

> Mỗi page chỉ đặt **đúng 1 block** của nó. Đừng đặt 2 block vào một page, vì HTML sẽ bị nối vào nhau.

---

## Bước 5. Kiểm tra website

Chờ khoảng **5 đến 10 giây** sau khi bấm Save lần cuối (hệ thống cần chút thời gian đưa thay đổi lên). Sau đó mở trình duyệt:

| Mở địa chỉ | Phải thấy |
|---|---|
| `http://mynails.yii2-starter-kit.localhost/` | Trang chủ, có logo, nền hồng, menu |
| `http://mynails.yii2-starter-kit.localhost/services.htm` | Trang Dịch vụ |
| `http://mynails.yii2-starter-kit.localhost/pricing.htm` | Trang Bảng giá |
| `http://mynails.yii2-starter-kit.localhost/contact.htm` | Trang Liên hệ |

Kiểm tra thêm:
- Bấm các mục trên menu: chuyển trang đúng.
- Trang có **đúng màu và hình** như bản gốc. Nếu thấy chữ trơn không màu, xem mục Sự cố bên dưới.
- Mở địa chỉ bậy như `…/khong-co.htm` sẽ ra trang **404** (đúng).

---

## 5b. (Tùy chọn, nên làm) Trang 404 riêng cho website của bạn

Khi khách mở một địa chỉ không tồn tại (hoặc hệ thống đang gặp sự cố), website hiện **trang 404**. Nếu bạn không làm gì, website sẽ hiện trang 404 mặc định của hệ thống (chữ trắng đơn giản, song ngữ Anh - Việt). Để trang 404 **đẹp và đúng thương hiệu**, mỗi website tạo trang 404 riêng:

1. Chuẩn bị một file HTML 404 (làm Bước A1 nếu có css hoặc ảnh), có lời xin lỗi và nút về trang chủ (`<a href="/">`).
2. **Page builder → Blocks → New block** → loại **Raw HTML** → Name `mynails 404` → dán HTML → **Save**.
3. **Page builder → Pages → Create Dynamic Page**, điền như Bước 4 nhưng **Slug phải là đúng `mynails-404-page`** (mã app + `-404-page`), Layout **Raw HTML - full page**, Display type **blank**. Đặt block `mynails 404` vào vùng **Page**. **Save**.
4. Chờ 10 giây, mở thử `http://mynails.yii2-starter-kit.localhost/khong-co.htm`: phải thấy trang 404 của bạn, có thanh trạng thái 404.

Điểm cần biết:
- Mỗi website (mỗi App) có trang 404 riêng, đặt tên theo quy tắc **`mãApp-404-page`**. Website nào chưa tạo thì dùng trang mặc định.
- Trang 404 là **HTML thuần**: nó vẫn hiện được khi cơ sở dữ liệu hay bộ nhớ đệm hỏng, vì vậy **không dùng được PHP hay thành phần động** trong đó. Css, ảnh phải dùng địa chỉ đầy đủ (Bước A1).
- Nếu page `mãApp-404-page` để `Disable` hoặc bị xóa, website quay về trang 404 mặc định.

---

## 6. Sau này muốn thay đổi

| Muốn | Làm |
|---|---|
| **Sửa chữ, giá trên một trang** | **Page builder → Blocks**, bấm vào block của trang đó, sửa trong ô **HTML**, **Save**, chờ 5 đến 10 giây, bấm F5 |
| **Đổi hình hoặc css** | **Files → Manager**, vào đúng thư mục, tải file mới **cùng tên** lên để ghi đè. Bấm Ctrl+F5 trên trang web |
| **Thêm một trang mới** (ví dụ "Gallery") | (1) Tạo file HTML mới và làm Bước A. (2) Tạo block `mynails gallery` (Bước 3). (3) Tạo page **slug `mynails-gallery`** (Bước 4). (4) Thêm link `<a href="/gallery.htm">` vào menu các trang khác. Địa chỉ mới sẽ là `/gallery.htm` |
| **Tạm ẩn một trang** | **Page builder → Pages**, sửa page, đổi **Status** thành `Disable`, Save |
| **Xóa một trang** | **Page builder → Pages**, bấm **Delete** ở dòng đó |
| **Đổi tên miền** | **Page builder → Apps (domains)**, bấm vào dòng của app, sửa **Domain**, Save |
| **Tạm ngưng website** | **Page builder → Apps (domains)**, bỏ tick **Active** của app, Save. Domain không còn gắn với website nails (sẽ hiện trang mặc định). Tick lại và Save để mở lại |

---

## 7. Gặp sự cố? Tra bảng này

| Hiện tượng | Nguyên nhân thường gặp | Cách xử lý |
|---|---|---|
| Mở domain thấy **trang mặc định "Yii starter kit"** (không phải trang nails) | Chưa có page `mynails-home`, hoặc page đó đang `Disable` | Kiểm tra **Pages**: có page slug đúng `mynails-home` và Status = `Active` |
| Trang chính có nhưng **trang con ra 404** | Slug page sai (ví dụ gõ `mynails_services` hoặc `services`) | Slug phải là `mynails-services` (có dấu `-`), đúng như quy tắc ở mục 0 |
| **Chữ trơn, không có màu, không có hình** | Đường dẫn css và ảnh chưa đổi (Bước A1) hoặc file chưa lên (Bước 1) | Mở lại block, kiểm tra đường dẫn bắt đầu bằng `http://storage.yii2-starter-kit.localhost/mynails/…`. Mở thử địa chỉ file css trực tiếp trong trình duyệt, phải thấy mã |
| Bấm menu thì ra trang lạ hoặc 404 | Link giữa các trang chưa đổi (Bước A2) | Đổi `services.html` thành `/services.htm` |
| **Vừa sửa xong nhưng trang chưa đổi** | Hệ thống chưa kịp cập nhật, hoặc trình duyệt giữ bản cũ | Chờ 10 giây rồi bấm **Ctrl+F5**. Nếu vẫn không đổi, báo người kỹ thuật kiểm tra "worker" có đang chạy không |
| Báo lỗi **"HTML is required"** khi lưu block | Ô HTML để trống | Dán HTML vào ô rồi Save |
| Báo lỗi ở ô **Slug** của App | Có dấu `-`, dấu cách hoặc ký tự đặc biệt | Chỉ dùng chữ, số, gạch dưới, ví dụ `mynails` |
| Báo lỗi **"Domain … has already been taken"** (domain đã có người dùng) | Domain này đã gắn cho app khác | Vào **Apps (domains)**, tìm app đang dùng domain đó, sửa hoặc xóa |
| **Domain không mở được** ("không thể truy cập trang web") | Máy chưa nhận ra tên miền | Nhờ người kỹ thuật làm mục 1, điểm 2 và 3 |
| Địa chỉ sai hiện trang 404 **trắng đơn giản song ngữ** thay vì trang của mình | Website chưa có trang 404 riêng | Làm mục 5b (page slug `mynails-404-page`) |
| Đã làm mục 5b nhưng vẫn hiện trang 404 mặc định | Slug sai (phải đúng `mãApp-404-page`), page đang `Disable`, block rỗng hoặc chưa đặt vào vùng **Page** | Kiểm tra slug và block; chờ 10 giây rồi F5 |
| Kiểu giao diện hoặc loại block mới không thấy trong danh sách | Danh sách đang được lưu đệm | **System → Cache** → dòng `fileCache` → **Flush Cache** |

---

## 8. Những điều nên biết

- **Chỉ người đáng tin cậy mới được vào trang quản trị.** Block "Raw HTML" xuất nguyên văn mọi thứ bạn dán vào (kể cả `<script>`), nên ai sửa được block là sửa được trang.
- **Tiêu đề và mô tả nằm trong HTML**, các ô Title, Keywords, Description ở form Page chỉ để quản lý nội bộ với kiểu giao diện này.
- Mỗi trang là **một block chứa cả file HTML**. Phần chung (menu, chân trang) lặp lại trong mỗi block, nên khi đổi menu bạn phải sửa trong cả 4 block.
- Mọi thay đổi (domain, page, block) cần vài giây để hiện lên website.
- Trang 404 của mỗi website là riêng (mục 5b). Website nào chưa có thì dùng trang 404 mặc định của hệ thống.
- Thư mục `docs/examples/mynails-site/` là mẫu HTML để tập. File css, js, ảnh trong đó dùng đường dẫn tương đối, nên **bắt buộc làm Bước A trước khi dán**.

---

## Tóm tắt 6 việc, theo thứ tự

1. **Bước A**: sửa đường dẫn css/js/ảnh và link giữa các trang trong HTML.
2. **Bước 1**: Files → Manager, tạo thư mục `mynails/css|js|img`, tải file lên.
3. **Bước 2**: Page builder → Apps (domains), tạo app (slug `mynails`, domain).
4. **Bước 3**: Page builder → Blocks, tạo mỗi trang một block loại **Raw HTML**, dán HTML.
5. **Bước 4**: Page builder → Pages, tạo mỗi trang một page: slug `mynails-<tên>`, Layout **Raw HTML - full page**, Display type **blank**, đặt block vào vùng **Page**.
6. **Bước 5**: mở domain, kiểm tra từng trang.
7. **Mục 5b** (nên làm): tạo trang 404 riêng, page slug `mynails-404-page`.
