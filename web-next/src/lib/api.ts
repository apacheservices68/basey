import { config } from './config';
import type { Article, ArticleList, ArticleCard, ListScope, MenuItem, PagePayload, Site, Term } from './types';

const siteQuery = (site: Site): string => ('app' in site ? `app=${encodeURIComponent(site.app)}` : `host=${encodeURIComponent(site.host)}`);

export const pageTag = (site: Site, slug: string): string => `page:${'app' in site ? site.app : site.host}:${slug}`;

// 12072026 One GET to the content API. 404 is a normal answer (null); other errors throw so Next serves its error page
// instead of caching a failure. Answers are cached for REVALIDATE_SECONDS and can be dropped by tag.
async function getJson<T>(path: string, tag: string): Promise<T | null> {
  const url = `${config.apiBase}/v2/${path}`;
  const response = await fetch(url, { next: { revalidate: config.revalidateSeconds, tags: [tag] } });
  if (response.status === 404) {
    return null;
  }
  if (!response.ok) {
    throw new Error(`Content API answered ${response.status} for ${url}`);
  }
  return (await response.json()) as T;
}

const scopeQuery = (scope: ListScope): string => ('term' in scope ? `term=${scope.term}` : `taxonomy=${scope.taxonomy}`);

// 12072026 GET /v2/page: one page with its blocks.
export const fetchPage = (site: Site, slug: string): Promise<PagePayload | null> =>
  getJson<PagePayload>(`page?${siteQuery(site)}&slug=${encodeURIComponent(slug)}`, pageTag(site, slug));

// 12072026 GET /v2/menu/<key>.
export async function fetchMenu(key: string): Promise<MenuItem[]> {
  const menu = await getJson<{ items: MenuItem[] }>(`menu/${encodeURIComponent(key)}`, `menu:${key}`);
  return menu?.items ?? [];
}

// 12072026 GET /v2/term by id, or by taxonomy + slug.
export const fetchTerm = (id: number): Promise<Term | null> => getJson<Term>(`term?id=${id}`, `term:${id}`);
export const fetchTermBySlug = (taxonomy: number, slug: string): Promise<Term | null> =>
  getJson<Term>(`term?taxonomy=${taxonomy}&slug=${encodeURIComponent(slug)}`, `termslug:${taxonomy}:${slug}`);

// 12072026 GET /v2/articles: cards of a term (or a whole taxonomy), newest or most viewed first.
export async function fetchArticles(scope: ListScope, limit: number, offset = 0, order: 'latest' | 'views' = 'latest'): Promise<ArticleList> {
  const list = await getJson<ArticleList>(`articles?${scopeQuery(scope)}&limit=${limit}&offset=${offset}&order=${order}`, `articles:${JSON.stringify(scope)}`);
  return list ?? { total: 0, items: [] };
}

// 12072026 GET /v2/articles/highlighted: priority list, big story first.
export async function fetchHighlighted(scope: ListScope, limit: number): Promise<ArticleCard[]> {
  const list = await getJson<{ items: ArticleCard[] }>(`articles/highlighted?${scopeQuery(scope)}&limit=${limit}`, `articles:${JSON.stringify(scope)}`);
  return list?.items ?? [];
}

// 12072026 GET /v2/article/<slug>: one published article with its HTML.
export const fetchArticle = (slug: string): Promise<Article | null> => getJson<Article>(`article/${encodeURIComponent(slug)}`, `article:${slug}`);
