import { fetchArticles, fetchHighlighted } from '@/lib/api';
import type { ListScope } from '@/lib/types';
import type { BlockProps } from '@/sites/types';
import { articleUrl } from '../urls';
import Thumb from './Thumb';

// 12072026 family_hero: one big story and a few small ones. lead=priority uses /v2/articles/highlighted, otherwise the newest.
export default async function Hero({ params, ctx }: BlockProps) {
  const term = Number(params.term ?? 0);
  const scope: ListScope = term > 0 ? { term } : { taxonomy: ctx.taxonomy };
  const number = Math.max(2, Number(params.number ?? 5));
  const items = params.lead === 'latest' ? (await fetchArticles(scope, number)).items : await fetchHighlighted(scope, number);
  const [lead, ...side] = items;
  if (!lead) {
    return null;
  }
  return (
    <section className="fm-hero">
      <a className="fm-hero-lead" href={articleUrl(lead)}>
        <Thumb src={lead.thumbnail} alt={lead.title} />
        <span className="fm-hero-caption">{lead.title}</span>
      </a>
      <div className="fm-hero-side">
        {side.map((item) => (
          <a key={item.id} className="fm-hero-item" href={articleUrl(item)}>
            <Thumb src={item.thumbnail} alt="" />
            <span>{item.title}</span>
          </a>
        ))}
      </div>
    </section>
  );
}
