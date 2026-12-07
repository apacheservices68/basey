import type { PagePayload } from '@/lib/types';
import type { Renderer } from './types';

const PLACEHOLDER = /\{\{env:(PUBLIC_[A-Z0-9_]+)\}\}/g;

// 12072026 Same rule as the PHP RawHtml block: only the blocks of region 0 are printed, exactly as typed, and
// `{{env:PUBLIC_NAME}}` becomes the environment value. Only PUBLIC_ names are readable, so a block author can never print a secret.
export function rawHtmlOf(payload: PagePayload, env: Record<string, string | undefined> = process.env): string {
  const html = payload.regions
    .filter((region) => region.region === 0)
    .flatMap((region) => region.blocks)
    .filter((block) => block.type === 'raw_html')
    .map((block) => String(block.params.html ?? ''))
    .join('');
  return html.replace(PLACEHOLDER, (_match, name: string) => env[name] ?? '');
}

export const rawHtmlRenderer: Renderer = {
  render: (payload, init) =>
    new Response(rawHtmlOf(payload), {
      status: init.status,
      headers: {
        'content-type': 'text/html; charset=utf-8',
        'cache-control': 'public, max-age=0, s-maxage=30, stale-while-revalidate=60',
        'x-content-type-options': 'nosniff',
      },
    }),
};
