# Nâng cấp feed Redis (08/12/2026): đã làm gì, vì sao, kiểm tra thế nào

Tác giả: Banh Vinh <apacheservices68@gmail.com>

Trang này là bản tổng kết. Chi tiết nằm ở: [data-workflow.md](data-workflow.md) (luồng ghi),
[redis-flow.md](redis-flow.md) (từng key), [api-v2.md](api-v2.md) (endpoint).

## 1. Toàn cảnh trong một hình

```
  GHI                                                                      ĐỌC

  Biên tập lưu bài ──► rmb ────────► feed ────────┐
  Sửa page/block…  ──► rmbLayout ──► feed-layout ─┼─► FeedIndexer ─► Redis ─┬─► RedisCacheLayer    (page, block, term)
  Import / rebuild ──► rmbBulk ────► feed-bulk ───┘        │                ├─► RedisArticleSource (site afamily, PHP)
                                          ▲                │                └─► FeedReader ─► API v2 ─► Next
  Lượt xem ─► hit ─► hit-flush ───────────┘                └─► Next /api/revalidate (xóa cache cũ)
                     (30 phút/lần: tính lại danh sách 7 ngày)
```

Quy tắc không đổi: **chỉ worker ghi Redis**; web chỉ đọc.

## 2. Trước và sau

| Việc | Trước | Sau |
|---|---|---|
| Tắt rồi bật lại một chuyên mục | Danh sách bài của nó bị trống | Bài được đưa lại vào danh sách |
| Sửa chuyên mục con | Chuyên mục cha vẫn giữ dữ liệu con cũ | Cha cũ, cha mới và các con cháu được ghi lại |
| Hai taxonomy có cùng slug | Cái lưu sau đè cái trước | Có key theo taxonomy; key cũ thuộc term đang bật có id nhỏ nhất |
| Tên key Redis | Ghép chuỗi ở nhiều nơi | Một chỗ: `FeedKey` (riêng `RedisCacheLayer` còn tự ghép) |
| Tin nổi bật | Gộp 3 nấc, cắt 60 bài | Mỗi nấc một danh sách `p1`, `p2`, `p3` |
| Queue | Một queue cho tất cả | 3 làn theo độ gấp |
| `feed/rebuild` | Đẩy mọi job một lúc | Từng lô 500, tự nối tiếp |
| Sửa một thực thể bị sai | Rebuild cả loại | `--kinds=article --ids=12,15` |
| Cache của Next | Chờ hết hạn | Worker báo xóa ngay (tùy chọn, mặc định tắt) |
| "Xem nhiều" | Theo tổng lượt xem, bài cũ đứng mãi | 7 ngày gần nhất trước, rồi mới đến tổng |
| Danh sách theo tag | Chưa có trên Redis | `l:g:{tag}` và `GET /v2/articles?tag=<slug>` |

## 3. Ba làn queue

```
rmb         [bài biên tập]        ▶ nhanh, không bị ai chen
rmbLayout   [page][block][menu]   ▶ sửa giao diện thấy ngay
rmbBulk     [………… hàng nghìn job]  ▶ chạy nền, chậm cũng không sao
```

- Mọi tiến trình console (import, seeder, `hit-flush`) tự vào làn bulk.
- Một bài có thể nằm ở hai làn cùng lúc, nên mỗi job giữ khóa `kind:id` trong lúc ghi.

## 4. Rebuild theo lô

```
feed/rebuild ─► [1 job: "bắt đầu từ id 0"]
                      │ worker lấy 500 id
                      ├─► 500 job build
                      └─► [1 job: "từ id 500"] ─► 500 job + [từ id 1000] ─► … ─► hết
```

Queue chỉ chứa khoảng một lô. Worker khởi động lại thì chạy tiếp từ lô đang dở.

## 5. Xem nhiều 7 ngày

```
hit:d:20261202 ┐
…              ├─ cộng 7 ngày ─► v7:t:{term}, v7:x:{taxonomy}  (tối đa 100 bài)
hit:d:20261208 ┘

Đọc "xem nhiều" = [ danh sách v7 ] + [ danh sách v: (tổng) để bù cho đủ ], không trùng
```

Áp dụng cho API v2 và provider `redis` của afamily. Provider `db`, `s3`, `elasticsearch` giữ cách cũ.

## 6. Danh sách theo tag

```
Lưu bài có tag "du lịch" ─► job article ─► l:g:{tagId}        (id bài, xếp theo ngày đăng)
                        └─► job tag     ─► tag:{id}, tagslug:du-lich

GET /v2/articles?tag=du-lich&limit=10  ─► {"tag": {...}, "total": 1, "items": [...]}
```

Tag chỉ mở qua API v2. Code cũ `dbHelper->getListByTag` vẫn đọc MySQL.

## 7. Vì sao trong `template/` có code đọc Redis

`template/desktop/family/services/` là **lớp dữ liệu riêng của giao diện afamily**:

```
block family_* ─► ArticleFeed ─► ArticleSource (interface)
                                   ├─ DbArticleSource        (mặc định)
                                   ├─ RedisArticleSource
                                   ├─ S3ArticleSource
                                   └─ ElasticArticleSource
                  chọn theo Key-Value Storage `layout.family.data_provider`
```

- `RedisArticleSource` **chỉ đọc**, đổi JSON trong Redis thành object `Article` / `Term` cho view.
- Nó có từ 06/12. `FeedReader` (bản dùng chung, cho API v2) ra đời 07/12. Vì vậy việc đọc danh sách,
  tin nổi bật, chi tiết bài đang **viết hai lần**; đổi cách đọc phải sửa cả hai.
- Hướng gọn lại (chưa làm): `RedisArticleSource` gọi `FeedReader`, chỉ giữ phần đổi mảng thành object.

## 8. Cập nhật trên máy đang chạy

```bash
docker compose restart worker                          # nạp code mới, thêm tiến trình feed-layout, feed-bulk
docker compose exec app php console/yii feed/rebuild   # dựng key mới (p1..p3, v7, tag)
docker compose exec worker supervisorctl status        # 5 tiến trình phải RUNNING
docker compose exec app php console/yii feed/status    # đếm key
```

- Có bản `SUPERVISOR_CONF` riêng thì thêm hai program mới từ `docker/supervisor/supervisord.conf.dist`.
- Muốn Next xóa cache ngay: đặt `NEXT_REVALIDATE_URL`, `NEXT_REVALIDATE_SECRET` trong `.env`
  (xem [data-workflow.md](data-workflow.md) mục 2.2).

## 9. Kiểm tra

`docker compose exec -u 1000 app composer test` (08/12/2026: 287 test, đều qua).

| Test trong `tests/common/unit/` | Giữ đúng điều gì |
|---|---|
| `TermReactivationFeedTest` | Tắt/bật term, đổi taxonomy |
| `TermFamilyFeedTest` | Cha con của term, slug trùng taxonomy |
| `FeedLaneTest` | Job vào đúng làn, khóa theo thực thể |
| `FeedRebuildBatchTest` | Chuỗi lô đi hết mọi id một lần |
| `FeedRevalidateTest` | Tag gửi cho Next, Next lỗi không hỏng job |
| `TrendingFeedTest` | Danh sách 7 ngày |
| `TagFeedTest` | Danh sách theo tag |

## 10. Còn lại, chưa làm

- Chưa nơi nào gọi `getTermBySlugV2` (tra term theo taxonomy + slug): template cũ không biết taxonomy.
- Gộp `RedisArticleSource` với `FeedReader` (mục 7).
- API cho danh sách theo từng nấc ưu tiên trong chuyên mục (`tp<nấc>:t:<term>` đã có trong Redis).
- Biết một bài đang được xếp tay ở những đâu (index ngược).
