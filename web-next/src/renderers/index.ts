import { rawHtmlRenderer } from './rawhtml';
import type { Renderer } from './types';

// 12072026 layout name (page.layout from the API) -> renderer. Add a line per layout that has been ported.
const renderers: Record<string, Renderer> = {
  rawhtml: rawHtmlRenderer,
};

export const rendererFor = (layout: string): Renderer | null => renderers[layout] ?? null;
