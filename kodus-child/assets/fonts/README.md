# Fonts

| File | Family | Source | License |
|------|--------|--------|---------|
| `KodusPixel-Regular.woff2` | Kodus Pixel | github.com/kodustech/kodus-pixel | OFL 1.1 |
| `Inter-latin.woff2`, `Inter-latin-ext.woff2` | Inter (variable, wght) | Google Fonts, `Inter:wght@400;600;700` latin / latin-ext subsets | OFL 1.1 |
| `JetBrainsMono-latin.woff2`, `JetBrainsMono-latin-ext.woff2` | JetBrains Mono (variable, wght) | Google Fonts, `JetBrains+Mono:wght@400;600;700` latin / latin-ext subsets | OFL 1.1 |

Inter and JetBrains Mono are self-hosted so retro pages don't wait on the
Google Fonts stylesheet. `@font-face` rules are printed inline by
`kodus_font_faces_css()` in `inc/performance.php`, with the same
`unicode-range` split Google uses, so the latin-ext file is only fetched by
pages that need those glyphs.
