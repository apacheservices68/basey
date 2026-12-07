import { NextResponse, type NextRequest } from 'next/server';
import { isReactSite, resolveSite } from '@/lib/site';

// 12072026 A route handler and a page cannot share one URL, so the hosts drawn by React pages are rewritten to /site/*
// (the browser URL does not change). Every other host keeps the catch-all HTML route handler.
export function proxy(request: NextRequest) {
  const host = request.headers.get('x-forwarded-host') ?? request.headers.get('host');
  if (!isReactSite(resolveSite(host))) {
    return NextResponse.next();
  }
  const url = request.nextUrl.clone();
  url.pathname = `/site${url.pathname === '/' ? '' : url.pathname}`;
  return NextResponse.rewrite(url);
}

// 12072026 Next internals, the health check and the BFF route handlers are never rewritten.
export const config = { matcher: ['/((?!_next/|api/|healthz|favicon|site/).*)'] };
