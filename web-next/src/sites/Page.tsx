import type { PageBlock } from '@/lib/types';
import type { LoadedPage } from './loader';

// 12072026 Draws a loaded page: the layout places regions, each block is looked up by type. Unknown block types are skipped, not fatal.
export default function Page({ payload, kit, ctx, bare = false }: LoadedPage & { bare?: boolean }) {
  const Layout = kit.layout;
  const renderBlock = (block: PageBlock) => {
    const Block = kit.blocks[block.type];
    return Block ? <Block key={block.id} params={block.params} ctx={ctx} /> : null;
  };
  // 12072026 `bare` skips the layout: the 404 page is a standalone screen, as on the PHP site.
  if (bare) {
    return <>{payload.regions.flatMap((region) => region.blocks).map(renderBlock)}</>;
  }
  return <Layout payload={payload} ctx={ctx} renderBlock={renderBlock} />;
}
