import { fetchArticle, fetchPage } from '@/lib/api';
import { routeFromSegments } from '@/lib/path';
import { resolveSite } from '@/lib/site';
import type { PagePayload, Site } from '@/lib/types';
import { kits, type SiteKit } from './registry';
import type { PageContext } from './types';

export interface LoadedPage {
  payload: PagePayload;
  kit: SiteKit;
  ctx: PageContext;
}

const pageNumber = (raw: string | string[] | undefined): number => {
  const n = Number(Array.isArray(raw) ? raw[0] : raw);
  return Number.isInteger(n) && n > 0 ? n : 1;
};

// 12072026 Page + layout kit + context of a request, or null (unknown site, page, article or layout not ported).
export async function loadPage(host: string | null, segments: string[] | undefined, search: Record<string, string | string[] | undefined> = {}): Promise<LoadedPage | null> {
  const site = resolveSite(host);
  const route = routeFromSegments(segments);
  if (site === null || route === null) {
    return null;
  }
  const [payload, article] = await Promise.all([fetchPage(site, route.pageSlug), route.articleSlug ? fetchArticle(route.articleSlug) : Promise.resolve(null)]);
  const kit = payload ? kits[payload.page.layout] : undefined;
  if (!payload || !kit || (route.articleSlug && !article)) {
    return null;
  }
  const path = `/${(segments ?? []).join('/')}`;
  return { payload, kit, ctx: { site, taxonomy: kit.taxonomy, pageSlug: route.pageSlug, path, pageNumber: pageNumber(search.page), article } };
}

// 12072026 The "<app>-404-page" page of the site drawn with its own layout; null when the site has none.
export async function load404(host: string | null): Promise<LoadedPage | null> {
  const site: Site | null = resolveSite(host);
  const payload = site ? await fetchPage(site, '404-page') : null;
  const kit = payload ? kits[payload.page.layout] : undefined;
  return site && payload && kit ? { payload, kit, ctx: { site, taxonomy: kit.taxonomy, pageSlug: '404-page', path: '/404', pageNumber: 1, article: null } } : null;
}
