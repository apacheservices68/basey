// 12072026 All settings come from the environment, so the same image runs in every environment.
export const config = {
  // Base URL of the PHP content API, reachable from the Next container.
  apiBase: (process.env.API_BASE_URL ?? 'http://api.yii2-starter-kit.internal').replace(/\/$/, ''),
  // When set, every request is served as this app (one app for every host).
  siteApp: process.env.SITE_APP ?? '',
  // 12072026 host=app pairs (comma separated): several public hosts served by one Next process, each as its own app.
  siteMap: process.env.SITE_MAP ?? '',
  // Apps drawn by React pages (src/sites/*); every other app is a whole HTML document from a route handler.
  reactApps: (process.env.REACT_APPS ?? '').split(',').map((app) => app.trim()).filter(Boolean),
  // Zone used to print publish dates (the PHP app prints in its own zone).
  timezone: process.env.APP_TIMEZONE ?? 'Asia/Ho_Chi_Minh',
  // How long a page stays in the Next data cache before the API is asked again.
  revalidateSeconds: Number(process.env.REVALIDATE_SECONDS ?? 30),
  revalidateSecret: process.env.REVALIDATE_SECRET ?? '',
};
