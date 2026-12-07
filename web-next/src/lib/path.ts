const SLUG = /^[a-z0-9][a-z0-9_-]*$/;

// 12072026 Public URLs end in .htm (UrlManager suffix of the PHP frontend); `/` is the home page. Anything that is not a
// plain page slug (favicon.ico, nested paths, odd characters) is not a page and gives null.
export function slugFromSegments(segments: string[] | undefined): string | null {
  if (!segments || segments.length === 0) {
    return 'home';
  }
  if (segments.length > 1) {
    return null;
  }
  let name: string;
  try {
    name = decodeURIComponent(segments[0]).toLowerCase();
  } catch {
    return null;
  }
  name = name.replace(/\.htm$/, '');
  return SLUG.test(name) ? name : null;
}

export interface PageRoute {
  pageSlug: string;
  articleSlug?: string;
}

// 12072026 Routes of a news site: `/` and `/<slug>.htm` are pages, `/article/<slug>.htm` is the detail page showing that article.
export function routeFromSegments(segments: string[] | undefined): PageRoute | null {
  if (segments && segments.length === 2 && segments[0] === 'article') {
    const articleSlug = slugFromSegments([segments[1]]);
    return articleSlug === null ? null : { pageSlug: 'detail', articleSlug };
  }
  const pageSlug = slugFromSegments(segments);
  return pageSlug === null ? null : { pageSlug };
}
