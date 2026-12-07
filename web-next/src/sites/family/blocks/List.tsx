import { fetchArticles, fetchTerm, fetchTermBySlug } from '@/lib/api';
import type { ArticleCard, ListScope, Term } from '@/lib/types';
import type { BlockProps } from '@/sites/types';
import { formatDateTime } from '@/sites/format';
import { articleUrl, termUrl } from '../urls';
import Pager from './Pager';
import Thumb from './Thumb';

const TERM_FROM_PAGE = -1;

// 12072026 term > 0 is that term, 0 is the whole taxonomy, -1 is the term named by the page slug ("giao-duc" page lists term "giao-duc").
async function resolveTerm(term: number, pageSlug: string, taxonomy: number): Promise<Term | null | false> {
  if (term === 0) {
    return null;
  }
  const found = term > 0 ? await fetchTerm(term) : term === TERM_FROM_PAGE ? await fetchTermBySlug(taxonomy, pageSlug) : null;
  return found ?? false;
}

const Title = ({ title, term }: { title: string; term: Term | null }) =>
  title === '' ? null : <h2 className="fm-box-title">{term ? <a href={termUrl(term)}>{title}</a> : title}</h2>;

const MiniList = ({ items }: { items: ArticleCard[] }) => (
  <ul className="fm-list-mini">
    {items.map((item) => (
      <li key={item.id}>
        <a href={articleUrl(item)}>
          <Thumb src={item.thumbnail} alt="" />
          <span>{item.title}</span>
        </a>
      </li>
    ))}
  </ul>
);

function Section({ items, title, term }: { items: ArticleCard[]; title: string; term: Term | null }) {
  const [lead, ...rest] = items;
  return (
    <section className="fm-section">
      <Title title={title} term={term} />
      <div className="row">
        <div className="col-md-6">
          <a className="fm-card-lead" href={articleUrl(lead)}>
            <Thumb src={lead.thumbnail} alt={lead.title} />
            <h3>{lead.title}</h3>
            <p>{lead.excerpt}</p>
          </a>
        </div>
        <div className="col-md-6">
          <MiniList items={rest} />
        </div>
      </div>
    </section>
  );
}

const Cards = ({ items, title, term, pager }: { items: ArticleCard[]; title: string; term: Term | null; pager: React.ReactNode }) => (
  <section className="fm-section">
    <Title title={title} term={term} />
    {items.map((item) => (
      <article key={item.id} className="fm-card">
        <a className="fm-card-thumb" href={articleUrl(item)}>
          <Thumb src={item.thumbnail} alt="" />
        </a>
        <div className="fm-card-body">
          <h3>
            <a href={articleUrl(item)}>{item.title}</a>
          </h3>
          <p>{item.excerpt}</p>
          <time>{formatDateTime(item.published_at)}</time>
        </div>
      </article>
    ))}
    {pager}
  </section>
);

const Ranked = ({ items, title, term }: { items: ArticleCard[]; title: string; term: Term | null }) => (
  <section className="fm-box">
    <Title title={title} term={term} />
    <ol className="fm-ranked">
      {items.map((item) => (
        <li key={item.id}>
          <a href={articleUrl(item)}>{item.title}</a>
        </li>
      ))}
    </ol>
  </section>
);

// 12072026 family_list: article list of a term in one of four styles (section, list, ranked, compact), optional pagination (?page=N).
export default async function List({ params, ctx }: BlockProps) {
  const term = await resolveTerm(Number(params.term ?? 0), ctx.pageSlug, ctx.taxonomy);
  if (term === false) {
    return null;
  }
  const number = Math.max(1, Number(params.number ?? 5));
  const paginate = Number(params.paginate ?? 0) === 1;
  const scope: ListScope = term ? { term: term.id } : { taxonomy: ctx.taxonomy };
  const order = params.order === 'views' ? 'views' : 'latest';
  const list = await fetchArticles(scope, number, paginate ? (ctx.pageNumber - 1) * number : 0, order);
  if (list.items.length === 0) {
    return null;
  }
  const title = String(params.title ?? '') !== '' ? String(params.title) : (term?.name ?? '');
  switch (params.style) {
    case 'list':
      return <Cards items={list.items} title={title} term={term} pager={paginate ? <Pager path={ctx.path} page={ctx.pageNumber} pages={Math.ceil(list.total / number)} /> : null} />;
    case 'ranked':
      return <Ranked items={list.items} title={title} term={term} />;
    case 'compact':
      return (
        <section className="fm-box">
          <Title title={title} term={term} />
          <MiniList items={list.items} />
        </section>
      );
    default:
      return <Section items={list.items} title={title} term={term} />;
  }
}
