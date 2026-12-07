import { fetchPage } from '@/lib/api';
import { slugFromSegments } from '@/lib/path';
import { resolveSite } from '@/lib/site';
import type { PagePayload, Site } from '@/lib/types';
import { rendererFor } from '@/renderers';

const plain = (status: number, text: string): Response => new Response(text, { status, headers: { 'content-type': 'text/plain; charset=utf-8' } });

async function render(payload: PagePayload, status: number): Promise<Response> {
  const renderer = rendererFor(payload.page.layout);
  return renderer ? renderer.render(payload, { status }) : plain(501, `Layout "${payload.page.layout}" is not ported to Next.js yet.`);
}

// 12072026 Every site has its own "<app>-404-page" page (header and footer kept); without one a plain 404 is sent.
async function notFound(site: Site): Promise<Response> {
  const page = await fetchPage(site, '404-page');
  return page ? render(page, 404) : plain(404, 'Page not found');
}

export async function GET(request: Request, context: { params: Promise<{ slug?: string[] }> }): Promise<Response> {
  const { slug } = await context.params;
  const site = resolveSite(request.headers.get('x-forwarded-host') ?? request.headers.get('host'));
  if (site === null) {
    return plain(404, 'Unknown site');
  }
  const pageSlug = slugFromSegments(slug);
  const payload = pageSlug === null ? null : await fetchPage(site, pageSlug);
  return payload ? render(payload, 200) : notFound(site);
}
