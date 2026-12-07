# Backlog (deferred on purpose)

The owner is building a small site first (12072026). Do these only when asked.

1. **Article workflow** – only draft (0) / published (1) today. Later: "pending review" status, article revisions (`block_revision` exists only for blocks), optional audit through `timeline_event`.
2. **Comments** – frontend `comment` module is disabled (package `zyz_external\comments` is empty). Rebuild later.
3. **Not ported from the old TTO Object model**: ObjectLock, ObjectScore (royalty), Transfer (workflow history / role groups).
4. **Frontend search page** – not verified.
5. **Article ordering by `priority` meta on afamily** – feed still sorts by `published_at`.
