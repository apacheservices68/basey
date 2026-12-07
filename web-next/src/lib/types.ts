// 12072026 Shapes of the v2 content API (see docs/api-v2.md). Params are plain JSON, decoded by the API.
export interface PageBlock {
  id: number;
  type: string;
  name: string;
  params: Record<string, unknown>;
}

export interface PageRegion {
  region: number;
  key: string;
  blocks: PageBlock[];
}

export interface PageRecord {
  id: number;
  slug: string;
  title: string;
  description: string;
  keywords: string;
  layout: string;
  display_type: string;
  allow_index: number;
  allow_follow: number;
}

export interface PagePayload {
  app: string;
  page: PageRecord;
  regions: PageRegion[];
}

// 12072026 A site is found by its public host, or forced by app slug (pilot and local development).
export type Site = { app: string } | { host: string };

export interface MenuItem {
  label: string;
  url: string;
}

export interface Term {
  id: number;
  name: string;
  slug: string;
  description: string;
  parent: number;
  taxonomy_id: number;
}

export interface ArticleCard {
  id: number;
  slug: string;
  title: string;
  excerpt: string;
  thumbnail: string;
  published_at: number;
  views: number;
  author_name: string;
  primary_term: number;
  priority: number;
}

export interface ArticleList {
  total: number;
  items: ArticleCard[];
}

export interface Article extends ArticleCard {
  content: string;
  description: string;
  keyword: string;
}

// 12072026 Which articles a list asks for: one term, or every article of a taxonomy.
export type ListScope = { term: number } | { taxonomy: number };
