# Built-in article (zyz_article)

- **Terms**: an article has many terms. `article_term.data = 1` is the single primary term, `0` a secondary term. Not a priority.
- **Priority**: `article_meta.priority` (0 none, 1 top story, 2, 3). Independent of terms.
- **Category**: `category_id` (legacy `article_category`) is optional and not validated. Terms are preferred.
- **Content columns**: `content` = editor HTML (resource URLs stored domain-free, `alt_source_from="rs"`); `body` = plain text derived on save (tags stripped, text and file/link URLs kept); `content_filtered` = content without control / zero-width / nbsp characters. Legacy rows with empty `content` are served from `body` via `Article::html()`.
- **Media**: Resource tool is the article's media (editor button + "Thumbnail from Resource"); filekit thumbnail/attachments stay optional and unvalidated.
- **SEO**: `description` + `keyword` columns, meta keys `seo_title`, `seo_image`.
- **Counters**: `views` (not `view`); NULL counters are set to 0 on save; `name` mirrors `title`.
