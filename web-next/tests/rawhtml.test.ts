import { describe, expect, it } from 'vitest';
import { rawHtmlOf } from '@/renderers/rawhtml';
import type { PagePayload } from '@/lib/types';

const page = (regions: PagePayload['regions']): PagePayload => ({
  app: 'x',
  page: { id: 1, slug: 'home', title: 't', description: '', keywords: '', layout: 'rawhtml', display_type: 'blank', allow_index: 1, allow_follow: 1 },
  regions,
});
const block = (id: number, html: string, type = 'raw_html') => ({ id, type, name: `b${id}`, params: { html } });

describe('rawHtmlOf', () => {
  it('prints the raw_html blocks of region 0 in order, untouched', () => {
    const payload = page([{ region: 0, key: 'page', blocks: [block(1, '<!DOCTYPE html><html>'), block(2, '<p>a & b</p>'), block(3, '</html>')] }]);
    expect(rawHtmlOf(payload, {})).toBe('<!DOCTYPE html><html><p>a & b</p></html>');
  });

  it('ignores other regions and other block types', () => {
    const payload = page([
      { region: 0, key: 'page', blocks: [block(1, 'A'), block(2, 'X', 'html')] },
      { region: 1, key: 'side', blocks: [block(3, 'B')] },
    ]);
    expect(rawHtmlOf(payload, {})).toBe('A');
  });

  it('fills PUBLIC_ placeholders only', () => {
    const payload = page([{ region: 0, key: 'page', blocks: [block(1, 'id={{env:PUBLIC_GA_MEASUREMENT_ID}} s={{env:SECRET_KEY}} m={{env:PUBLIC_MISSING}}')] }]);
    expect(rawHtmlOf(payload, { PUBLIC_GA_MEASUREMENT_ID: 'G-1', SECRET_KEY: 'nope' })).toBe('id=G-1 s={{env:SECRET_KEY}} m=');
  });
});
