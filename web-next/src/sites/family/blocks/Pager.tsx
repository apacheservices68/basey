// 12072026 Bootstrap-4 style pagination with plain links (?page=N); renders nothing for a single page.
export default function Pager({ path, page, pages }: { path: string; page: number; pages: number }) {
  if (pages <= 1) {
    return null;
  }
  const href = (n: number): string => (n === 1 ? path : `${path}?page=${n}`);
  return (
    <ul className="pagination justify-content-center">
      {Array.from({ length: pages }, (_, index) => index + 1).map((n) => (
        <li key={n} className={`page-item${n === page ? ' active' : ''}`}>
          <a className="page-link" href={href(n)}>
            {n}
          </a>
        </li>
      ))}
    </ul>
  );
}
