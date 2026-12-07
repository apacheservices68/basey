# Daily Nails site (dailynail)

A copy of a static salon theme, rebranded **Daily Nails** (ocean blue + orange accents), running as app `dailynail` on `dailynail.yii2-starter-kit.localhost` with the `rawhtml` layout. Home page slug: `dailynail-home`; other pages `dailynail-services|deals|happy-hour|gallery|employment|party|promotion|contact|sign-up` (URL `/services.htm`, ...).

## How it is built
1. `docs/dailynail-site/crawl2.py` downloads the source site (html, css, js, fonts, images) into a scratch folder.
2. `recolor.py` shifts vivid reds to blue (skin and hair are protected by hue/saturation thresholds) and saves **jpg** (png only where transparency is needed: logo, favicon, leaf, egift). The logo is regenerated as "DAILY NAILS".
3. `php console/yii dailynail/register-images --dir=... --map=...` registers every picture in the **Resource tool** (table `resource`, files in `storage/web/source/zyz/r/...`) and writes a JSON map with the raw url and the signed `fm=webp` glide url.
4. `build.py` rewrites text (name, address, phone, links), colours (css hex/rgb: red -> blue, gold -> orange) and image urls (pages use the **webp** variant), splits every page into blocks (`head`, `header`, `content`, `footer`, `scripts`; identical parts are shared), copies css/js/fonts to `storage/web/dailynail/` and writes `site.json`.
5. `php console/yii dailynail/seed --site=...` creates the app, `raw_html` blocks and pages; the feed worker publishes them to Redis.

## Notes
- Business data (phone, GA id) must be confirmed by the owner; edit the `content contact`, `footer *` blocks in Page builder > Blocks.
- Google Analytics id comes from `.env`: `PUBLIC_GA_MEASUREMENT_ID` (placeholder `G-DAILYN0000`); blocks use `{{env:PUBLIC_GA_MEASUREMENT_ID}}`. Only `PUBLIC_*` names are readable from blocks.
- Forms are kept but not connected (the original posted to its own ASP.NET backend); those ajax calls are disabled. E-Gift links point to `#`.
- Facebook and Yelp icons point to the owner's pages (Facebook `Daily-Nails-100067800857964`, Yelp `daily-nails-gray`); the Google link is the owner's. Hours (Mon-Sat 9am-7pm, Sun closed) and the address come from the Yelp listing. Custom 404 block (`404`, page `404-page`) is mirrored to a static file by the worker; the mobile header logo is centred by CSS appended to `theme.css`.
- Generated assets (`storage/web/dailynail`, resources, blocks) are data, not code: rebuild with the steps above on a new machine.
