# Packaging A Client Theme

Use the packaging script when you want a renamed client theme ZIP.

From PowerShell:

```powershell
cd "C:\Users\This User\Documents\Codex\2026-06-01\starter-theme-ew\starter-theme-modern"

.\scripts\package-client-theme.ps1 -ThemeName "Kollel Theme" -ThemeSlug "kollel-theme"
```

The script creates:

```text
dist/kollel-theme/
dist/kollel-theme.zip
```

Upload `dist/kollel-theme.zip` to WordPress.

## What The Script Changes

- Theme folder name.
- `Theme Name` in `style.css`.
- Theme name comment at the top of `functions.php`.
- `CHILD_THEME_NAME` in `functions.php`.
- `@import "/wp-content/themes/.../css/global.css";` in `css/editor-style.css`.

The script does not change the author. The author stays `Esti Wolo`.

The script does not change `CHILD_THEME_URL`. Update that manually per client site if you want it set.

## Slug

The slug should match the final WordPress theme folder name.

Good examples:

```text
kollel-theme
school-theme
therapy-theme
```

If you leave out `-ThemeSlug`, the script creates one from the theme name.
