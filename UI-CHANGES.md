# New UI - what changed

Two files, nothing else. No route, controller, model, migration or JavaScript was touched.

| File | Change |
|---|---|
| `public/assets/themes/basic/css/modern.css` | **New.** The whole new look: layout, colours, typography, dark mode, responsive rules. |
| `resources/views/frontend/themes/basic/layouts/app.blade.php` | One line: loads `modern.css` instead of `vibe.css`. |

## Why it is safe

- Every id and class the JavaScript uses is untouched (`#mainEmail`, `#refresh`, `#delete`,
  `#mailbox`, `.mailbox-item`, `.is_seen_message`, ...). The UI is CSS only.
- `style.css` is still loaded; `modern.css` only overrides it.
- Dark mode follows the visitor's system setting (`prefers-color-scheme`), no toggle needed.

## Rollback

In `layouts/app.blade.php`, swap the `modern.css` line back for the commented `vibe.css` line.

## Notes

- `vibe.css` is no longer loaded. The file is still in the theme folder if you want it back.
- After deploying, hard-refresh once (Ctrl+F5) or bump `SITE_VERSION` in `.env`, because
  browsers cache theme CSS.
- The inbox still needs a working catch-all IMAP mailbox for mail to arrive - see the
  separate troubleshooting guide. This UI work does not change that.

## Background art (second commit)

Three new SVGs in `public/assets/themes/basic/img/`:

- `mail-pattern.svg` - repeating envelope/paper-plane tile, light theme
- `mail-pattern-dark.svg` - same tile tuned for dark theme
- `mail-hero.svg` - the envelope + paper plane illustration behind the hero

They are pure vector (a few KB each), so no extra requests to third parties and no
copyright question. `modern.css` layers them under the gradients; dark mode swaps the tile.

## Footer (third commit)

- `partials/footer.blade.php` - the copyright block now sits **inside** the brand block, under
  the logo, instead of a separate bottom strip. The old `.footer-lower` wrapper is gone.
- `modern.css` - `.tm-brand-hl` highlights the logo with a soft gradient pill and an accent
  underline; the copy lines are left aligned under it (centred on phones).
