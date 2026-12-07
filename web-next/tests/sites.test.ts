import { afterEach, describe, expect, it, vi } from 'vitest';
import { routeFromSegments } from '@/lib/path';
import { isReactSite, parseSiteMap, resolveSite } from '@/lib/site';
import { loadPage } from '@/sites/loader';
import { unwrapDocument } from '@/sites/family/blocks/Html';

afterEach(() => vi.unstubAllGlobals());

describe('routes of a news site', () => {
  it('maps home, pages and articles', () => {
    expect(routeFromSegments(undefined)).toEqual({ pageSlug: 'home' });
    expect(routeFromSegments(['giao-duc.htm'])).toEqual({ pageSlug: 'giao-duc' });
    expect(routeFromSegments(['article', 'bai-viet-1.htm'])).toEqual({ pageSlug: 'detail', articleSlug: 'bai-viet-1' });
    expect(routeFromSegments(['article', '..%2Fx.htm'])).toBeNull();
    expect(routeFromSegments(['a', 'b', 'c'])).toBeNull();
  });
});

describe('site map', () => {
  const map = 'dailynails2.localhost=dailynail, Afamily2.localhost = afamily';

  it('parses pairs and ignores junk', () => {
    expect(parseSiteMap(map)).toEqual({ 'dailynails2.localhost': 'dailynail', 'afamily2.localhost': 'afamily' });
    expect(parseSiteMap('broken,=x,y=')).toEqual({});
  });

  it('maps a host to its app, otherwise falls back', () => {
    expect(resolveSite('afamily2.localhost:3000', '', map)).toEqual({ app: 'afamily' });
    expect(resolveSite('other.com', '', map)).toEqual({ host: 'other.com' });
    expect(resolveSite('other.com', 'forced', map)).toEqual({ app: 'forced' });
  });

  it('knows which apps are React sites', () => {
    expect(isReactSite({ app: 'afamily' }, ['afamily'])).toBe(true);
    expect(isReactSite({ app: 'dailynail' }, ['afamily'])).toBe(false);
    expect(isReactSite({ host: 'x' }, ['afamily'])).toBe(false);
  });
});

describe('whole HTML documents inside a block', () => {
  it('keeps style and body content', () => {
    const doc = unwrapDocument('<!DOCTYPE html><html><head><style>.c{color:red}</style></head><body><main>404</main></body></html>');
    expect(doc).toEqual({ style: '.c{color:red}', body: '<main>404</main>' });
    expect(unwrapDocument('<p>plain</p>')).toBeNull();
  });
});

describe('loadPage', () => {
  const page = (layout: string) => ({ app: 'afamily', page: { id: 1, slug: 'detail', title: 't', description: '', keywords: '', layout, display_type: 'detail', allow_index: 1, allow_follow: 1 }, regions: [] });

  function api(answers: Record<string, unknown>) {
    vi.stubGlobal('fetch', vi.fn(async (url: string) => {
      const hit = Object.keys(answers).find((key) => url.includes(key));
      return hit ? Response.json(answers[hit]) : new Response('{}', { status: 404 });
    }));
  }

  it('loads the detail page with its article', async () => {
    vi.stubEnv('SITE_APP', 'afamily');
    api({ 'slug=detail': page('family'), 'article/a-1': { id: 5, slug: 'a-1', title: 'A' } });
    const loaded = await loadPage('x.localhost', ['article', 'a-1.htm']);
    expect(loaded?.ctx.article?.slug).toBe('a-1');
    expect(loaded?.ctx.taxonomy).toBe(2);
  });

  it('is null for a missing article or an unported layout', async () => {
    api({ 'slug=detail': page('family') });
    expect(await loadPage('afamily2.localhost', ['article', 'zzz.htm'])).toBeNull();
    api({ 'slug=home': page('weird') });
    expect(await loadPage('afamily2.localhost', undefined)).toBeNull();
  });
});
