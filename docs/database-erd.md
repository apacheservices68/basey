# Database ER diagram (centralize)

Author: Banh Vinh <apacheservices68@gmail.com>

Schema `yii2-starter-kit`, table prefix `zyz_` (omitted below). Snapshot taken on 06/12/2026 from the live DB after all migrations were applied.

Migration sources:

| Source | Path | Run by |
|---|---|---|
| common DB | `common/migrations/db` | `migrate/up` |
| common RBAC | `common/migrations/rbac` | `rbac-migrate/up` |
| page builder | `backend/modules/pb/migrates` | `app/setup` (custom `migrationPath`) |
| content | `backend/modules/content/migrations` | `app/setup` |
| resource | `backend/modules/resource/migrate` | `app/setup` |

Legend: a **solid line** (`--`) is a real foreign key in the DB (13 in total, including the 3 page-block ones added on 06/12/2026). A **dashed line** (`..`) is a logical relation inferred from column names, with no FK constraint.

```mermaid
erDiagram
    %% 06122026 Real FKs use "--", logical (no FK) relations use "..".

    %% ---------- Content ----------
    ARTICLE_CATEGORY ||--o{ ARTICLE_CATEGORY : "parent_id (FK)"
    ARTICLE_CATEGORY ||..o{ ARTICLE : "category_id"
    ARTICLE ||--o{ ARTICLE_ATTACHMENT : "article_id (FK)"
    ARTICLE ||..o{ ARTICLE_META : "article_id"
    ARTICLE ||..o{ ARTICLE_TERM : "article_id"
    ARTICLE ||..o{ TAG_RELATIONSHIP : "article_id"
    ARTICLE ||..o{ ARTICLE : "parent"
    TERM ||..o{ ARTICLE_TERM : "term_id"
    TAG ||..o{ TAG_RELATIONSHIP : "tag_id"
    TAXONOMY ||..o{ TERM : "taxonomy_id"
    TERM ||..o{ TERM : "parent"

    %% ---------- User and RBAC ----------
    USER ||--|| USER_PROFILE : "user_id (FK)"
    USER ||..o{ USER_TOKEN : "user_id"
    USER ||..o{ ARTICLE : "created_by / updated_by"
    USER ||..o{ BLOCK : "creator"
    USER ||..o{ RESOURCE : "creator"
    USER ||..o{ RBAC_AUTH_ASSIGNMENT : "user_id (string)"
    RBAC_AUTH_RULE ||--o{ RBAC_AUTH_ITEM : "rule_name (FK)"
    RBAC_AUTH_ITEM ||--o{ RBAC_AUTH_ASSIGNMENT : "item_name (FK)"
    RBAC_AUTH_ITEM ||--o{ RBAC_AUTH_ITEM_CHILD : "parent (FK)"
    RBAC_AUTH_ITEM ||--o{ RBAC_AUTH_ITEM_CHILD : "child (FK)"

    %% ---------- Page builder ----------
    DYNAMIC_PAGE ||--o{ DYNAMIC_PAGE_BLOCK : "page_id (FK, CASCADE)"
    BLOCK ||--o{ DYNAMIC_PAGE_BLOCK : "block_id (FK, RESTRICT)"
    BLOCK ||--o{ BLOCK_REVISION : "block_id (FK, CASCADE)"
    DYNAMIC_PAGE ||..o{ DYNAMIC_PAGE : "parent"

    %% ---------- Menu and widgets ----------
    MENU ||--o{ MENU : "parent (FK)"
    MENUS ||..o{ MENU_ITEM : "menu_id"
    MENU_ITEM ||..o{ MENU_ITEM : "parent"
    WIDGET_CAROUSEL ||--o{ WIDGET_CAROUSEL_ITEM : "carousel_id (FK)"

    %% ---------- i18n ----------
    I18N_SOURCE_MESSAGE ||--o{ I18N_MESSAGE : "id (FK)"

    %% ---------- Records (no link column found) ----------
    RECORD ||..o{ RECORD_META : "no reference column"

    ARTICLE_CATEGORY {
        int id PK
        string slug UK
        string title
        int parent_id FK
        smallint status
    }
    ARTICLE {
        bigint id PK
        string slug UK
        string title
        longtext body
        int category_id
        int created_by
        int updated_by
        bigint parent
        string type
        string lang
        smallint status
    }
    ARTICLE_ATTACHMENT {
        int id PK
        bigint article_id FK
        string path
        string base_url
        string type
        int size
        int order
    }
    ARTICLE_META {
        bigint id PK
        bigint article_id
        string meta_key "unique with article_id"
        string value_type "string or int"
        longtext meta_value
        bigint meta_int "indexed copy of numeric keys"
    }
    ARTICLE_TERM {
        bigint id PK
        bigint article_id
        bigint term_id
        smallint data "1 primary term, 0 secondary"
        tinyint priority "0 normal, 1..N per site, index with term_id"
    }
    TERM {
        bigint id PK
        string name
        string slug
        bigint parent
        bigint taxonomy_id
        int order
        int status
    }
    TAXONOMY {
        bigint id PK
        string name
        string type
        smallint lang
    }
    TAG {
        bigint id PK
        string name
        string slug
        int frequency
    }
    TAG_RELATIONSHIP {
        bigint tag_id
        bigint article_id
    }

    USER {
        int id PK
        string username
        string email
        string password_hash
        smallint status
    }
    USER_PROFILE {
        int user_id PK, FK
        string firstname
        string lastname
        string locale
        smallint gender
    }
    USER_TOKEN {
        int id PK
        int user_id
        string type
        string token
        int expire_at
    }
    RBAC_AUTH_RULE {
        string name PK
        blob data
    }
    RBAC_AUTH_ITEM {
        string name PK
        smallint type
        string rule_name FK
    }
    RBAC_AUTH_ITEM_CHILD {
        string parent PK, FK
        string child PK, FK
    }
    RBAC_AUTH_ASSIGNMENT {
        string item_name PK, FK
        string user_id PK
    }

    DYNAMIC_PAGE {
        bigint id PK
        string name
        string slug
        bigint parent
        string layout
        smallint status
    }
    DYNAMIC_PAGE_BLOCK {
        bigint id PK
        bigint page_id FK
        bigint block_id FK
        bigint block_order
        int region
        string region_key
        int status
    }
    BLOCK_REVISION {
        bigint id PK
        bigint block_id FK
        int version
        string name
        string type
        longtext params
        int created_by
    }
    BLOCK {
        bigint id PK
        string name
        string type
        int creator
        longtext params
    }

    MENU {
        int id PK
        string name
        int parent FK
        string route
        int order
    }
    MENUS {
        bigint id PK
        string name
        smallint lang
    }
    MENU_ITEM {
        bigint id PK
        string name
        bigint menu_id
        bigint parent
        string type
        int order
    }
    WIDGET_CAROUSEL {
        int id PK
        string key
        smallint status
    }
    WIDGET_CAROUSEL_ITEM {
        int id PK
        int carousel_id FK
        string path
        string url
        int order
    }
    WIDGET_TEXT {
        int id PK
        string key
        string title
        text body
    }
    WIDGET_MENU {
        int id PK
        string key
        text items
    }
    PAGE {
        int id PK
        string slug
        string title
        text body
    }

    I18N_SOURCE_MESSAGE {
        int id PK
        string category
        text message
    }
    I18N_MESSAGE {
        int id PK, FK
        string language PK
        text translation
    }

    RESOURCE {
        int id PK
        string name
        string path
        string type
        int creator
        boolean isDeleted
    }
    RECORD {
        bigint id PK
        string name
        string phone
        string nickname
        longtext body
    }
    RECORD_META {
        bigint id PK
        string key
        longtext value
    }
```

## Standalone tables (no relations)

| Table | Purpose |
|---|---|
| `key_storage_item` | Key/value settings (PK = `key`) |
| `file_storage_item` | Uploaded file registry |
| `timeline_event` | Backend activity timeline |
| `system_log` | Yii log target |
| `cache` | DB cache component |
| `hit_counter` | Visit tracking |
| `app` | App registry |
| `system_db_migration`, `system_rbac_migration` | Yii migration history |

## Notes

- 13 real FKs exist. The page builder now has FKs (`dynamic_page_block` → `dynamic_page` CASCADE, → `block` RESTRICT; `block_revision` → `block` CASCADE). The rest of `backend/modules` (content, resource) still has none, so deleting an `article` leaves orphan rows in `article_meta`, `article_term` and `tag_relationship`.
- Page builder rebuilt on 06/12/2026 (`m261206_100001`, `m261206_100002`): `dynamic_page_block` has surrogate PK `id` (the same block can be placed twice on a page), `region_key` mirrors the numeric `region` by name, `block.params` is JSON text (read through `BlockParamsCodec`, legacy base64 still readable), and old tables are kept as `*_bak12062026`.
- `article.category_id`, `created_by` and `updated_by` are indexed but have no FK to `article_category` / `user`.
- `rbac_auth_assignment.user_id` is a string (Yii RBAC convention), so it cannot be an FK to `user.id` (int).
- `resource.creator`: the FK is commented out in the migration, and its `safeDown()` still drops `fk_resource_user`, which never existed.
- `record_meta` has no column pointing back to `record`.
- `menu`, `menus` and `menu_item` overlap; all three are empty.
- Type mismatches to fix before adding FKs: `article.id` is bigint vs `article_category.id` int, and `block.creator` is int (matches `user.id`).
