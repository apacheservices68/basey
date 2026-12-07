import { afterEach, describe, expect, it, vi } from 'vitest';
import { GET } from '@/app/[[...slug]]/route';

const payload = (slug: string, html: string) => ({
  app: 'dailynail',
  page: { id: 1, slug, title: 't', description: '', keywords: '', layout: 'rawhtml', display_type: 'blank', allow_index: 1, allow_follow: 1 },
  regions: [{ region: 0, key: 'page', blocks: [{ id: 1, type: 'raw_html', name: 'b', params: { html } }] }],
});

function api(pages: Record<string, unknown>) {
  const fetchMock = vi.fn(async (url: string) => {
    const slug = new URL(url).searchParams.get('slug') ?? '';
    return slug in pages ? Response.json(pages[slug]) : new Response('{"error":"x"}', { status: 404 });
  });
  vi.stubGlobal('fetch', fetchMock);
  return fetchMock;
}

const request = (path: string) => new Request(`http://dailynails2.yii2-starter-kit.localhost${path}`, { headers: { host: 'dailynails2.yii2-starter-kit.localhost' } });
const call = (path: string, slug?: string[]) => GET(request(path), { params: Promise.resolve({ slug }) });

afterEach(() => {
  vi.unstubAllGlobals();
  vi.unstubAllEnvs();
});

describe('catch-all route', () => {
  it('renders the page the API returns', async () => {
    const fetchMock = api({ home: payload('home', '<h1>Home</h1>') });
    const response = await call('/', undefined);
    expect(response.status).toBe(200);
    expect(await response.text()).toBe('<h1>Home</h1>');
    expect(response.headers.get('content-type')).toContain('text/html');
    expect(String(fetchMock.mock.calls[0][0])).toContain('/v2/page?host=dailynails2.yii2-starter-kit.localhost&slug=home');
  });

  it('maps /services.htm to the services page', async () => {
    api({ services: payload('services', 'S') });
    expect(await (await call('/services.htm', ['services.htm'])).text()).toBe('S');
  });

  it('serves the site 404 page with status 404', async () => {
    api({ '404-page': payload('404-page', 'custom 404') });
    const response = await call('/nope.htm', ['nope.htm']);
    expect(response.status).toBe(404);
    expect(await response.text()).toBe('custom 404');
  });

  it('falls back to plain 404 and does not call the API for non-page paths', async () => {
    const fetchMock = api({});
    const response = await call('/favicon.ico', ['favicon.ico']);
    expect(response.status).toBe(404);
    expect(await response.text()).toBe('Page not found');
    expect(fetchMock.mock.calls.every(([url]) => String(url).includes('slug=404-page'))).toBe(true);
  });

  it('answers 501 for a layout that is not ported', async () => {
    api({ home: { ...payload('home', 'x'), page: { ...payload('home', 'x').page, layout: 'family' } } });
    expect((await call('/', undefined)).status).toBe(501);
  });
});
