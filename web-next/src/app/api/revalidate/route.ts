import { revalidateTag } from 'next/cache';
import { config } from '@/lib/config';

// 12072026 Drops cached pages by tag so a change shows up without waiting for REVALIDATE_SECONDS.
// POST /api/revalidate  header x-revalidate-secret: <REVALIDATE_SECRET>  body {"tags": ["page:dailynail:home"]}
// Not called by the feed worker yet; that is the next step once the pilot works.
export async function POST(request: Request): Promise<Response> {
  if (config.revalidateSecret === '' || request.headers.get('x-revalidate-secret') !== config.revalidateSecret) {
    return new Response('Forbidden', { status: 403 });
  }
  const body = (await request.json().catch(() => ({}))) as { tags?: unknown };
  const tags = Array.isArray(body.tags) ? body.tags.filter((tag): tag is string => typeof tag === 'string') : [];
  tags.forEach((tag) => revalidateTag(tag, 'max'));
  return Response.json({ revalidated: tags });
}
