import type { PageBlock } from '@/lib/types';
import type { LayoutProps } from '../types';
import './family.css';
import './grid.css';

const blocksOf = (payload: LayoutProps['payload'], region: number): PageBlock[] => payload.regions.find((r) => r.region === region)?.blocks ?? [];

// 12072026 Layout "family" (regions: 0 header, 1 content, 2 sidebar, 3 footer), the same shape as layouts/main.php.
export default function FamilyLayout({ payload, renderBlock }: LayoutProps) {
  const region = (id: number) => blocksOf(payload, id).map(renderBlock);
  return (
    <>
      <header className="fm-header">{region(0)}</header>
      <main className="container fm-main">
        <div className="row">
          <div className="col-lg-8 fm-content">{region(1)}</div>
          <aside className="col-lg-4 fm-sidebar">{region(2)}</aside>
        </div>
      </main>
      <footer className="fm-footer">{region(3)}</footer>
    </>
  );
}
