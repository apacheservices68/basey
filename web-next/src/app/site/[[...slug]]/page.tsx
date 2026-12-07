import type { Metadata } from 'next';
import { headers } from 'next/headers';
import { notFound } from 'next/navigation';
import { loadPage } from '@/sites/loader';
import Page from '@/sites/Page';

type Props = {
  params: Promise<{ slug?: string[] }>;
  searchParams: Promise<Record<string, string | string[] | undefined>>;
};

const hostOf = async (): Promise<string | null> => {
  const h = await headers();
  return h.get('x-forwarded-host') ?? h.get('host');
};

// 12072026 Title, description, keywords and robots come from the page row; an article overrides them with its own SEO fields.
export async function generateMetadata({ params, searchParams }: Props): Promise<Metadata> {
  const loaded = await loadPage(await hostOf(), (await params).slug, await searchParams);
  if (!loaded) {
    return {};
  }
  const { page } = loaded.payload;
  const article = loaded.ctx.article;
  return {
    title: article?.title ?? page.title,
    description: article?.description || page.description || undefined,
    keywords: article?.keyword || page.keywords || undefined,
    robots: { index: page.allow_index === 1, follow: page.allow_follow === 1 },
    icons: { icon: [{ url: '/favicon.svg', type: 'image/svg+xml' }, { url: '/favicon-32.png', sizes: '32x32', type: 'image/png' }] },
  };
}

// 12072026 One React page for every URL of a React site (the proxy rewrites the host's paths to /site/*).
export default async function SitePage({ params, searchParams }: Props) {
  const loaded = await loadPage(await hostOf(), (await params).slug, await searchParams);
  return loaded ? <Page {...loaded} /> : notFound();
}
