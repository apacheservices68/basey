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
