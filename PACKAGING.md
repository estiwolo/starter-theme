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
- `Author` in `style.css`.
- `CHILD_THEME_NAME` in `functions.php`.
- `CHILD_THEME_URL` in `functions.php`.
- `@import "/wp-content/themes/.../css/global.css";` in `css/editor-style.css`.

## Slug

The slug should match the final WordPress theme folder name.

Good examples:

```text
kollel-theme
school-theme
therapy-theme
```

If you leave out `-ThemeSlug`, the script creates one from the theme name.
