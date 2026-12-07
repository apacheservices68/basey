import type { ReactNode } from 'react';

// 12072026 Root shell for the React sites. Route handlers (rawhtml sites, /healthz, /api/*) do not use it.
export default function RootLayout({ children }: { children: ReactNode }) {
  return (
    <html lang="vi">
      <body className="fm-body">{children}</body>
    </html>
  );
}
