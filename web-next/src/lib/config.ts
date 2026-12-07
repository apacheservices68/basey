// 12072026 All settings come from the environment, so the same image runs in every environment.
export const config = {
  // Base URL of the PHP content API, reachable from the Next container.
  apiBase: (process.env.API_BASE_URL ?? 'http://api.yii2-starter-kit.internal').replace(/\/$/, ''),
  // When set, every request is served as this app (pilot: a new host showing the content of an existing site).
  siteApp: process.env.SITE_APP ?? '',
  // How long a page stays in the Next data cache before the API is asked again.
  revalidateSeconds: Number(process.env.REVALIDATE_SECONDS ?? 30),
  revalidateSecret: process.env.REVALIDATE_SECRET ?? '',
};
