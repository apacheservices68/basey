# Built-in article (zyz_article)

- **Terms**: an article has many terms. `article_term.data = 1` is the single primary term, `0` a secondary term. Not a priority.
- **Priority (home page)**: `article_meta.priority` (0 none, 1 top story, 2, 3). Independent of terms. `article_meta` is unique per `(article_id, meta_key)` and written by `ArticleMetaWriter` (one upsert); numeric keys also fill the indexed `meta_int`.
- **Priority (inside a term)**: `article_term.priority` (0 normal, 1..N). Separate from `article_term.data` (primary flag). N is `params['termPriorityMax']` (default 3, see `TermPriorityLevels`). In the article form right-click a chosen term to set it. The form refuses terms without a primary term and priorities outside 0..N (`Termable::termInputErrors`). Saves that carry no term data leave the rows untouched. The Redis feed keeps one list per term and level, `tp<level>:t:<termId>`, and `_terms[].priority` in the article json.
- **Legacy readers**: `DbLayer`, `RedisLayer` and the two `PriorBehavior` still read `article_term.data` as a priority; they are left as they are on purpose. New code reads `priority` (add a `...V2` next to the old method).
- **Category**: `category_id` (legacy `article_category`) is optional and not validated. Terms are preferred.
- **Content columns**: `content` = editor HTML (resource URLs stored domain-free, `alt_source_from="rs"`); `body` = plain text derived on save (tags stripped, text and file/link URLs kept); `content_filtered` = content without control / zero-width / nbsp characters. Legacy rows with empty `content` are served from `body` via `Article::html()`.
- **Media**: Resource tool is the article's media (editor button + "Thumbnail from Resource"); filekit thumbnail/attachments stay optional and unvalidated.
- **SEO**: `description` + `keyword` columns, meta keys `seo_title`, `seo_image`.
- **Counters**: `views` (not `view`); NULL counters are set to 0 on save; `name` mirrors `title`.
