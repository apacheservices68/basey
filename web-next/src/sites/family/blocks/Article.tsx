import { fetchArticles, fetchTerm } from '@/lib/api';
import type { BlockProps } from '@/sites/types';
import { formatDateTime, formatNumber } from '@/sites/format';
import { articleUrl, HOME_URL, termUrl } from '../urls';
import Thumb from './Thumb';

// 12072026 family_article: the article of /article/<slug>.htm (loaded by the page, so the title and meta tags match), crumbs and related.
export default async function ArticleBlock({ params, ctx }: BlockProps) {
  const article = ctx.article;
  if (article === null) {
    return null;
  }
  const relatedCount = Math.max(0, Number(params.related ?? 6));
  const term = article.primary_term > 0 ? await fetchTerm(article.primary_term) : null;
  const related =
    term && relatedCount > 0 ? (await fetchArticles({ term: term.id }, relatedCount + 1)).items.filter((item) => item.id !== article.id).slice(0, relatedCount) : [];
  return (
    <>
      <article className="fm-article">
        {term && (
          <nav className="fm-crumb">
            <a href={HOME_URL}>Trang chủ</a> / <a href={termUrl(term)}>{term.name}</a>
          </nav>
        )}
        <h1>{article.title}</h1>
        <div className="fm-meta">
          {article.author_name || 'Ban biên tập'} · {formatDateTime(article.published_at)} · {formatNumber(article.views)} lượt xem
        </div>
        <p className="fm-sapo">{article.excerpt}</p>
        <div className="fm-body-text" dangerouslySetInnerHTML={{ __html: article.content }} />
      </article>
      {related.length > 0 && (
        <section className="fm-section">
          <h2 className="fm-box-title">Tin liên quan</h2>
          <div className="row">
            {related.map((item) => (
              <div key={item.id} className="col-sm-6 col-md-4">
                <a className="fm-card-lead" href={articleUrl(item)}>
                  <Thumb src={item.thumbnail} alt="" />
                  <h4>{item.title}</h4>
                </a>
              </div>
            ))}
          </div>
        </section>
      )}
    </>
  );
}
