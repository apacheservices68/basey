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
