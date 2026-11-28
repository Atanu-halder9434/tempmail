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
