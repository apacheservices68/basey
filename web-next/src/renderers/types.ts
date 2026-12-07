import type { PagePayload } from '@/lib/types';

// 12072026 A renderer turns a page of one layout into a response. Layouts that are the whole document (rawhtml) answer
// with HTML text; React layouts (family, news) will be added as separate renderers behind the same registry.
export interface Renderer {
  render(payload: PagePayload, init: { status: number }): Response | Promise<Response>;
}
