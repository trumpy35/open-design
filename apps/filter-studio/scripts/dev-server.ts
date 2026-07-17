import { cpSync, mkdirSync } from 'node:fs';

import { context } from 'esbuild';

const DEV_PORT = 17_620;

mkdirSync('./dist', { recursive: true });
cpSync('./index.html', './dist/index.html', { force: true });

const ctx = await context({
  bundle: true,
  entryPoints: ['./src/main.tsx'],
  format: 'esm',
  outdir: './dist',
  platform: 'browser',
  sourcemap: true,
  target: 'es2022',
});

await ctx.watch();
const { hosts, port } = await ctx.serve({ host: '127.0.0.1', port: DEV_PORT, servedir: 'dist' });

// eslint-disable-next-line no-console
console.log(`filter-studio dev server: http://${hosts[0]}:${port}`);
