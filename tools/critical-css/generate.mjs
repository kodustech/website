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
  // `extra`: above-the-fold rules that live in a page template's inline <style>
  // further down the HTML. Without the old render-blocking stylesheet the browser
  // paints before that <style> is parsed, so they must be in the critical CSS.
  // Keep in sync with the "Hero background" block in page-home.php.
  homepage: {
    urls: ['/'],
    css: ['kodus-retro.css'],
    extra: `.hero{position:relative}.hero-circuit{position:absolute;left:50%;top:64px;transform:translateX(-50%);width:min(100%,1600px);height:auto;pointer-events:none;z-index:0;display:none}@media(min-width:1200px){.hero-circuit{display:block}}.hc-trace{fill:none;stroke:var(--color-card-lv3);stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:0 9}.hc-sq{fill:none;stroke:var(--color-card-lv3);stroke-width:2}.hc-dot{fill:var(--color-primary);opacity:.85;animation:hc-blink 4s ease-in-out infinite}.hc-dot--1{animation-delay:-1s}.hc-dot--2{animation-delay:-2s}.hc-dot--3{animation-delay:-3s}@keyframes hc-blink{0%,100%{opacity:.35}50%{opacity:.9}}.hc-bubble rect:first-child{fill:none;stroke:var(--color-card-lv3);stroke-width:2}.hc-bubble path{fill:none;stroke:var(--color-card-lv3);stroke-width:2;stroke-linejoin:round}.hc-bubble-dot{fill:var(--color-primary);opacity:.7;animation:hc-typing 1.6s steps(1) infinite}.hc-bubble-dot:nth-of-type(3){animation-delay:.2s}.hc-bubble-dot:nth-of-type(4){animation-delay:.4s}@keyframes hc-typing{0%,60%{opacity:.25}30%{opacity:.8}}@media(prefers-reduced-motion:reduce){.hc-dot,.hc-bubble-dot{animation:none}}/* set_rules: a Kody Rule card (same fields as the app) being written */.srules{width:100%;max-width:286px;font-family:var(--font-mono)}`,
  },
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
  const merged = new CleanCSS({ level: 2 }).minify([...parts, t.extra || ''].join('\n')).styles.replace(/@font-face\{[^}]*\}/g, '');
  const file = css(`critical/${name}.css`);
  writeFileSync(file, merged);
  console.log(`wrote ${path.relative(process.cwd(), file)} (${merged.length} bytes)`);
}
