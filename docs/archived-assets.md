# Archived unused theme assets

Author: Banh Vinh <apacheservices68@gmail.com>

Date: 2026-12-07

## Where is it
`asset/archive/asset-unused-themes.tar.xz` (about 29 MB, git-ignored via `/asset/archive/`).
It is local only: it is NOT in git, so copy it along when moving the project to another machine.

## What is inside (paths relative to `asset/`)
`desktop/ttcv2s`, `desktop/ttcv2`, `desktop/ttr`, `desktop/tl`, `desktop/ttc`, `mobile/ttcv2`, `mobile/ttc`.

They were removed because no page in `zyz_dynamic_page` uses those layouts
(only `family`, `rawhtml`, `defaults`, `news` are used). Their `template/` folders were kept.

## Restore
```
tar -tJf asset/archive/asset-unused-themes.tar.xz | head      # list
tar -C asset -xJf asset/archive/asset-unused-themes.tar.xz    # restore everything
tar -C asset -xJf asset/archive/asset-unused-themes.tar.xz desktop/ttcv2   # restore one theme
```

## Without the archive
The removed files are still in git history (commit before the removal), e.g.
`git checkout <commit> -- asset/desktop/ttcv2`.
