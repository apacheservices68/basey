import type { ReactNode } from 'react';
import type { Article, PageBlock, PagePayload, Site } from '@/lib/types';

// 12072026 What every block of a React site gets: its params, plus where we are (page, URL, article).
export interface PageContext {
  site: Site;
  taxonomy: number;
  pageSlug: string;
  path: string;
  pageNumber: number;
  article: Article | null;
}

export interface BlockProps {
  params: Record<string, unknown>;
  ctx: PageContext;
}

// 12072026 A block is an async server component: it calls the content API itself, so a page is built from independent pieces.
export type BlockComponent = (props: BlockProps) => Promise<ReactNode> | ReactNode;

export interface LayoutProps {
  payload: PagePayload;
  ctx: PageContext;
  renderBlock: (block: PageBlock) => ReactNode;
}
