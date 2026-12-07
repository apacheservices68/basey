import { config } from './config';
import type { Site } from './types';

// 12072026 "host=app,host=app" -> map. Hosts are compared lowercase and without a port.
export function parseSiteMap(raw: string): Record<string, string> {
  const map: Record<string, string> = {};
  for (const pair of raw.split(',')) {
    const [host, app] = pair.split('=').map((part) => part.trim().toLowerCase());
    if (host && app) {
      map[host] = app;
    }
  }
  return map;
}

export const hostName = (host: string | null): string => (host ?? '').split(':')[0].trim().toLowerCase();

// 12072026 SITE_MAP wins, then SITE_APP (one app for every host); otherwise the API maps the host to an app (table `app`, domain column).
export function resolveSite(host: string | null, forcedApp: string = config.siteApp, siteMap: string = config.siteMap): Site | null {
  const name = hostName(host);
  const mapped = parseSiteMap(siteMap)[name];
  if (mapped) {
    return { app: mapped };
  }
  if (forcedApp !== '') {
    return { app: forcedApp };
  }
  return name !== '' ? { host: name } : null;
}

// 12072026 True when the site is drawn by React pages, so the proxy sends it to /site/* instead of the HTML route handler.
export const isReactSite = (site: Site | null, reactApps: string[] = config.reactApps): boolean => site !== null && 'app' in site && reactApps.includes(site.app);
