import type { BlockComponent } from '@/sites/types';
import Article from './Article';
import Hero from './Hero';
import Html from './Html';
import List from './List';
import Menu from './Menu';

// 12072026 block.type (from the page builder) -> React component. Add a line when a block is ported.
export const familyBlocks: Record<string, BlockComponent> = {
  family_menu: Menu,
  family_hero: Hero,
  family_list: List,
  family_html: Html,
  family_article: Article,
};
