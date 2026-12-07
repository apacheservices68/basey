import { headers } from 'next/headers';
import { load404 } from '@/sites/loader';
import Page from '@/sites/Page';

// 12072026 A React site shows its own 404 page (header and footer kept); anything else gets a plain message.
export default async function NotFound() {
  const h = await headers();
  const loaded = await load404(h.get('x-forwarded-host') ?? h.get('host'));
  return loaded ? <Page {...loaded} bare /> : <p>Page not found</p>;
}
