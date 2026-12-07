import { config } from './config';
import type { PagePayload, Site } from './types';

const siteQuery = (site: Site): string => ('app' in site ? `app=${encodeURIComponent(site.app)}` : `host=${encodeURIComponent(site.host)}`);

export const pageTag = (site: Site, slug: string): string => `page:${'app' in site ? site.app : site.host}:${slug}`;

// 12072026 One page with its blocks. 404 is a normal answer (null); other errors throw so Next serves its error page
// instead of caching a failure. The response is cached for REVALIDATE_SECONDS and can be dropped by tag.
export async function fetchPage(site: Site, slug: string): Promise<PagePayload | null> {
  const url = `${config.apiBase}/v2/page?${siteQuery(site)}&slug=${encodeURIComponent(slug)}`;
  const response = await fetch(url, { next: { revalidate: config.revalidateSeconds, tags: [pageTag(site, slug)] } });
  if (response.status === 404) {
    return null;
  }
  if (!response.ok) {
    throw new Error(`Content API answered ${response.status} for ${url}`);
  }
  return (await response.json()) as PagePayload;
}
