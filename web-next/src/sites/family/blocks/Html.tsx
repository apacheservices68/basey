import type { BlockProps } from '@/sites/types';

// 12072026 family_html: free HTML written by backend users (footer, banners), output as is like the PHP block.
// 12072026 Some pages (the 404 page) store a whole HTML document in this block; keep its <style> and <body> content so it can live
// inside the React shell instead of nesting <html> in <html>.
export function unwrapDocument(html: string): { style: string; body: string } | null {
  if (!/^\s*<!doctype/i.test(html)) {
    return null;
  }
  const style = [...html.matchAll(/<style[^>]*>([\s\S]*?)<\/style>/gi)].map((match) => match[1]).join('\n');
  return { style, body: /<body[^>]*>([\s\S]*)<\/body>/i.exec(html)?.[1] ?? '' };
}

export default function Html({ params }: BlockProps) {
  const document = unwrapDocument(String(params.html ?? ''));
  if (document) {
    return (
      <>
        <style dangerouslySetInnerHTML={{ __html: document.style }} />
        <div dangerouslySetInnerHTML={{ __html: document.body }} />
      </>
    );
  }
  const title = String(params.title ?? '');
  return (
    <section className={`fm-html ${String(params.css_class ?? '')}`.trim()}>
      {title !== '' && <h3 className="fm-box-title">{title}</h3>}
      <div dangerouslySetInnerHTML={{ __html: String(params.html ?? '') }} />
    </section>
  );
}
