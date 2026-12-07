import { config } from './config';
import type { Site } from './types';

// 12072026 SITE_APP wins; otherwise the API maps the host to an app (table `app`, domain column).
export function resolveSite(host: string | null, forcedApp: string = config.siteApp): Site | null {
  if (forcedApp !== '') {
    return { app: forcedApp };
  }
  const name = (host ?? '').split(':')[0].trim().toLowerCase();
  return name !== '' ? { host: name } : null;
}
