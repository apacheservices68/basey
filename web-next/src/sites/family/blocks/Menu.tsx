import { fetchMenu } from '@/lib/api';
import { formatDate } from '@/sites/format';
import type { BlockProps } from '@/sites/types';
import { HOME_URL } from '../urls';

const isActive = (url: string, path: string): boolean => url === path || (url === HOME_URL && path === '/');

// 12072026 family_menu: top strip, brand and the main navigation read from /v2/menu/<menu_id>.
export default async function Menu({ params, ctx }: BlockProps) {
  const items = await fetchMenu(String(params.menu_id ?? ''));
  return (
    <>
      <div className="fm-topbar">
        <div className="container d-flex justify-content-between">
          <span>{formatDate(Math.floor(Date.now() / 1000))}</span>
          <span className="d-none d-md-inline">{String(params.tagline ?? '')}</span>
        </div>
      </div>
      <div className="container fm-brandbar">
        <a className="fm-brand" href={HOME_URL}>
          <span className="fm-brand-mark">N</span>
          {String(params.brand ?? '')}
        </a>
      </div>
      <nav className="fm-navbar">
        <div className="container">
          <ul className="fm-nav">
            {items.map((item) => (
              <li key={item.url} className={isActive(item.url, ctx.path) ? 'active' : undefined}>
                <a href={item.url}>{item.label}</a>
              </li>
            ))}
          </ul>
        </div>
      </nav>
    </>
  );
}
