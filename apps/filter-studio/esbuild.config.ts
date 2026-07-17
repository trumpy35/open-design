import { cpSync, mkdirSync, rmSync } from 'node:fs';

import { build } from 'esbuild';

rmSync('./dist', { force: true, recursive: true });
mkdirSync('./dist', { recursive: true });

await build({
  bundle: true,
  entryPoints: ['./src/main.tsx'],
  format: 'esm',
  outdir: './dist',
  platform: 'browser',
  target: 'es2022',
});

cpSync('./index.html', './dist/index.html');
