import type { ArticleCard, Term } from '@/lib/types';

// 12072026 Same public URLs as the PHP frontend, so both can serve one site during a move.
export const articleUrl = (article: Pick<ArticleCard, 'slug'>): string => `/article/${article.slug}.htm`;
export const termUrl = (term: Pick<Term, 'slug'>): string => `/${term.slug}.htm`;
export const HOME_URL = '/home.htm';
