import type { NextConfig } from 'next';

// 12072026 `standalone` makes a small production image later; the dev hosts are *.localhost names served through nginx.
const config: NextConfig = {
  output: 'standalone',
  poweredByHeader: false,
  allowedDevOrigins: ['*.yii2-starter-kit.localhost'],
  // 12072026 The repo root has its own package-lock.json (webpack); pin the workspace root to this folder.
  turbopack: { root: process.cwd() },
};

export default config;
