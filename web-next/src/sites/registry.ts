import type { ComponentType } from 'react';
import type { BlockComponent, LayoutProps } from './types';
import FamilyLayout from './family/Layout';
import { familyBlocks } from './family/blocks';

export interface SiteKit {
  layout: ComponentType<LayoutProps>;
  blocks: Record<string, BlockComponent>;
  taxonomy: number;
}

// 12072026 page.layout (from the API) -> layout component and its blocks. A new React site adds one line here.
export const kits: Record<string, SiteKit> = {
  family: { layout: FamilyLayout, blocks: familyBlocks, taxonomy: 2 },
};
