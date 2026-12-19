// Regenerate the critical (above-the-fold) CSS inlined by kodus_inline_critical_css().
//
// Needs a running copy of the site with the current theme (local Docker env or
// staging). Usage:
//   cd tools/critical-css && npm install
//   BASE_URL=http://localhost:8088 node generate.mjs [homepage pricing post]
//
// Each target is rendered at five viewports (phone → wide desktop) and the
// rules every viewport needs are merged into one file, so the async stylesheet
// swap causes no layout shift at any width.
import { generate } from 'critical';
import CleanCSS from 'clean-css';
import { readFileSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const here = path.dirname(fileURLToPath(import.meta.url));
const theme = path.resolve(here, '../../kodus-child');
const css = (f) => path.join(theme, 'assets/css', f);
const base = (process.env.BASE_URL || 'http://localhost:8088').replace(/\/$/, '');

const TARGETS = {
  homepage: { urls: ['/'], css: ['kodus-retro.css'] },
  pricing: { urls: ['/pricing/'], css: ['kodus-retro.css', 'pricing-calculator.css'] },
  // One file serves every blog post (single.php): render a few with different
  // shapes (pt/en, long titles, with/without TOC) and merge.
  post: {
    urls: ['/boas-praticas-code-review/', '/en/best-practices-for-code-reviews/', '/en/coderabbit-alternative/'],
    css: ['kodus-retro.css', 'kodus-toc.css'],
  },
};

const DIMENSIONS = [
  { width: 375, height: 800 },
  { width: 414, height: 896 },
  { width: 768, height: 1024 },
  { width: 1366, height: 900 },
  { width: 1920, height: 1080 },
];

const wanted = process.argv.slice(2);
const names = wanted.length ? wanted : Object.keys(TARGETS);

for (const name of names) {
  const t = TARGETS[name];
  if (!t) throw new Error(`unknown target ${name}`);
  const parts = [];
  for (const u of t.urls) {
    const { css: out } = await generate({
      src: base + u,
      css: t.css.map(css),
      dimensions: DIMENSIONS,
      inline: false,
      request: { https: { rejectUnauthorized: false } },
      penthouse: { timeout: 120000, renderWaitTime: 300, forceInclude: [':root', 'html', 'body', /:has\(/] },
    });
    parts.push(out);
    console.log(`${name} ${u}: ${out.length} bytes`);
  }
  // Drop @font-face: fonts are declared once in kodus_font_faces_css().
  const merged = new CleanCSS({ level: 2 }).minify(parts.join('\n')).styles.replace(/@font-face\{[^}]*\}/g, '');
  const file = css(`critical/${name}.css`);
  writeFileSync(file, merged);
  console.log(`wrote ${path.relative(process.cwd(), file)} (${merged.length} bytes)`);
}
