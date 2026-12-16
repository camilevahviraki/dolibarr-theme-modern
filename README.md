# Modern theme for Dolibarr

A modern, clean theme forked from `md`. Same markup and same compatibility as the standard theme, with a refreshed look, a configurable accent color and a dark mode.

## Screenshots

![Light and dark side by side](screenshots/compare-light-dark.png)

The picture above is also the preview shown in *Setup > Display > Theme* (`thumb.png`, 320x240). Below, the same pages in light and in dark.

| Light | Dark |
| --- | --- |
| ![List, light](screenshots/list-light.jpg) | ![List, dark](screenshots/list-dark.jpg) |
| ![Record, light](screenshots/record-light.jpg) | ![Record, dark](screenshots/record-dark.jpg) |
| ![Form, light](screenshots/form-light.jpg) | ![Form, dark](screenshots/form-dark.jpg) |
| ![Setup, light](screenshots/setup-light.jpg) | ![Setup, dark](screenshots/setup-dark.jpg) |
| ![Modules, light](screenshots/modules-light.jpg) | ![Modules, dark](screenshots/modules-dark.jpg) |

## What it changes

- **Palette from the admin settings.** The accent color is derived from the colors set in *Setup > Display > Theme* (top menu background, action button color, link color). Default is indigo.
- **Dark mode.** Follows the standard Dolibarr switch (`THEME_DARKMODEENABLED`): `1` follows the system setting, `2` forces dark. For a quick test add `&THEME_DARKMODEENABLED=2` to any address.
- **Typography.** Poppins (Regular 400, Medium 500, SemiBold 600, latin and latin extended, SIL OFL) bundled in `fonts/`, no external request. Falls back to Segoe UI and the system font.
- **Tables and lists.** Dark bold headers (600, 700 on the sorted column), soft rows, rounded corners, consistent control height, thin scrollbars.
- **Record view.** Two bordered panels side by side, soft label/value rows, rounded photo or icon tile.
- **Forms.** One standard field width (`--m-field-w`, 340px) and one left edge for every control, with room kept for field icons. Textareas and HTML editors share one width (`--m-area-w`). Modern checkboxes and radios.
- **Tabs.** Dark text, accent underline on the active tab (4px, rounded on top).
- **Top bar and left menu.** One dark slate color for both. The left menu takes the full height (290px wide), with clear nesting, a solid highlight on the current item and its parent, and collapsible groups with chevrons.
- **Reduced menu.** The toggle reduces the left menu to an icon bar (56px). Hovering it shows the full menu over the page, icons get tooltips, and the choice is kept in the browser.
- **Components.** Tooltips, toasts, dialogs, pagination, badges, buttons, user menu, setup cards.

## Install and enable

1. Put the theme in `htdocs/theme/modern` (see below to work from a git clone).
2. Select it in *Setup > Display > Theme*.
3. Add the constant `ALLOW_THEME_JS` = `1` in *Setup > Other setup*. Dolibarr then loads `theme/modern/modern.js`, which handles the current left menu item, the collapsible groups, the menu toggle with its saved state, the hover preview and the tooltips. Without it the theme still works, only those behaviors are off.

### Work from a git clone (Windows)

Keep a single copy of the theme: link `htdocs/theme/modern` to the clone with a directory junction, so every change in the clone is live in Dolibarr. Check first that the existing folder has no local changes, then:

```
rmdir /s /q C:\path\to\dolibarr\htdocs\theme\modern
mklink /J C:\path\to\dolibarr\htdocs\theme\modern C:\path\to\dolibarr-theme-modern
```

Run these in `cmd` (or prefix each with `cmd /c` in PowerShell). On Linux or macOS use a symbolic link: `ln -s /path/to/dolibarr-theme-modern /path/to/dolibarr/htdocs/theme/modern`.

### Optional core change: left menu open by default

Dolibarr only opens the left menu by default for the `md` theme. For any other theme the page starts with the menu reduced to icons, until the user opens it with the toggle. To open it by default for this theme too, change one condition in `htdocs/main.inc.php`, next to the comment *If theme MD and classic layer*:

```php
// before
if ($conf->theme == 'md' && !in_array($conf->browser->layout, array('phone', 'tablet')) ...
// after
if (in_array($conf->theme, array('md', 'modern')) && !in_array($conf->browser->layout, array('phone', 'tablet')) ...
```

This change is not part of the theme and is lost on each Dolibarr upgrade.

## Files

| File | Role |
| --- | --- |
| `style.css.php` | Base sheet (from `md`), includes the two files below at the end |
| `modern.inc.css.php` | Design tokens (`--m-*`), dark mode, tables, buttons, badges |
| `components.inc.css.php` | Tabs, forms, record view, left menu, titles, dropdowns, dark fixes |
| `modern.js` | Current left menu item, collapsible groups, menu toggle, hover preview, tooltips (needs `ALLOW_THEME_JS`) |
| `theme_vars.inc.php` | Default colors |
| `fonts/` | Poppins and its license (`LICENSE-Poppins.txt`). The Inter files are left from earlier versions and are not loaded. |

## Notes

- `style.css.php` is sent with `Cache-Control: no-cache` while the theme is being tuned. Restore a longer `max-age` for production.
- Colors in the theme use CSS variables, so a change in one place (`modern.inc.css.php`) is enough to re-theme it.
- Poppins is distributed under the SIL Open Font License, see `fonts/LICENSE-Poppins.txt`.
