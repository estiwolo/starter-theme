# Starter Theme Modernization Report

This is a separate local repository. The original `peninah2/starter-theme` repository was not edited.

Local repo:

`C:\Users\This User\Documents\Codex\2026-06-01\starter-theme-modern`

## What Changed From The Previous Test Version

- Removed the block widget-area footer.
- Replaced it with a named synced pattern footer.
- Removed PHP-only field definitions for the reusable blocks.
- Added `acf-json/` field groups so fields can be synced, edited, and saved through ACF admin.
- Simplified the reusable block fields to better match your current workflow.
- Changed Logo Carousel from repeater-based logos to an ACF Gallery field.
- Changed Testimonials into an actual simple slider.
- Removed unnecessary heading/column/option fields from the reusable blocks.
- Added editor-preview JS hooks for interactive blocks.
- Header logo now uses the WordPress Custom Logo setting first, with `/images/logo.svg` only as a fallback.
- `theme.json` is back to version 2 to avoid changing the editor spacing/padding UI more than necessary.

## Footer Workflow

The footer is pattern/block-based again.

It uses a synced pattern stored as a `wp_block` post with this slug:

`site-footer`

The theme renders that pattern in the Genesis footer. It does not rely on a hardcoded numeric block ID.

### How To Create/Edit The Footer

Go to:

`Appearance > Footer Pattern`

If the `site-footer` pattern exists, the page gives you an **Edit Footer Pattern** button.

If it does not exist, the page gives you a **Create Footer Pattern** button.

The default footer pattern is also created automatically when the theme is activated, as long as the `wp_block` post type is available.

### Where Footer Content Lives

Footer content lives in WordPress as a synced pattern:

- Post type: `wp_block`
- Title: `Site Footer`
- Slug: `site-footer`

This keeps the footer editable in the block editor and portable between sites.

### Fresh Install Behavior

On a fresh install:

1. Activate Genesis.
2. Activate this child theme.
3. The theme creates a default `Site Footer` synced pattern.
4. Go to `Appearance > Footer Pattern`.
5. Edit the footer pattern in the block editor.

If the pattern is missing for any reason, the frontend falls back to a simple copyright line.

### Per-Client Changes

For each client site, edit the `Site Footer` pattern in the block editor.

Do not change PHP unless the footer structure itself needs to change globally across starter sites.

## ACF Field Workflow

The reusable block fields are now managed through ACF Local JSON.

Field groups live in:

`acf-json/`

ACF loads and saves JSON through:

`inc/acf-blocks.php`

### How To Edit A Block Field Group

1. Go to `ACF > Field Groups`.
2. If ACF shows sync prompts, sync the groups from JSON first.
3. Open the block field group you want to adjust.
4. Edit fields normally in ACF admin.
5. Save the field group.
6. ACF writes the updated JSON back to `acf-json/`.

This keeps the fields editable per project while still allowing field groups to travel with the starter theme.

## Current Block Fields

### FAQ / Accordion

Fields:

- Items repeater
- Question
- Answer
- First item open by default?

No default heading field.

### Testimonials

Fields:

- Testimonials repeater
- Testimonial
- Author
- Role / Detail
- Image optional

The frontend is a simple slider with previous/next controls.

### Tabs

Fields:

- Tabs repeater
- Tab title
- Content

Simple repeater-based setup.

### Logo Carousel

Fields:

- Logos gallery

This is intentionally a gallery field so you can upload/select a batch of logos quickly.

### Number Counter

Fields:

- Numbers repeater
- Prefix
- Number
- Suffix
- Label

No extra heading or mode settings.

### Spacer

The original Spacer block fields were moved to `acf-json/`.

### SVG Image

The SVG block remains.

The field group is now in `acf-json/`, and output is sanitized through a theme SVG allowlist.

## SVG Block Security

The SVG block is kept because it is part of your real workflow.

Implemented approach:

- Keep the textarea-based inline SVG block.
- Sanitize output with a strict allowlist in `hct_kses_svg()`.
- Strip unsupported tags/attributes, scripts, event attributes, and external embeds.

Safest option:

- Only allow trusted admins to add/edit SVG code, and use Media Library SVG uploads through a sanitizer plugin for client-managed SVGs.

Most practical option:

- Keep this sanitized SVG block for site-builder/admin use.
- Do not train regular client editors to paste arbitrary SVG code.

Recommendation:

- Keep the sanitized block.
- Use it as a trusted-builder tool.
- If a client needs to upload SVGs themselves, use a dedicated SVG sanitizer plugin and normal image blocks.

## Font Workflow

The font workflow has not been redesigned.

Current places:

- Font files or imports can be loaded in `css/global.css`.
- Font families are defined in `theme.json`.
- Theme styles use variables such as `var(--wp--preset--font-family--main)`.

### Local Fonts

Add `@font-face` rules in:

`css/global.css`

Then update the matching `theme.json` font family value:

`settings.typography.fontFamilies`

Example:

```json
{
  "fontFamily": "Your Font, Arial, sans-serif",
  "slug": "main",
  "name": "Your Font"
}
```

### Adobe Fonts / Typekit

Recommended approach:

1. Enqueue the Adobe Fonts stylesheet in `functions.php`, or add the official CSS import in the safest project-specific place.
2. Set the font family names in `theme.json`.
3. Continue using theme variables in CSS:

```css
font-family: var(--wp--preset--font-family--main);
```

`theme.json` does not load Adobe Fonts by itself. It defines the font family names WordPress exposes and the CSS variables the theme uses.

## Logo Workflow

The header now prefers the native WordPress Custom Logo setting.

Set it here:

`Appearance > Customize > Site Identity > Logo`

or through whichever Site Identity screen your WordPress install exposes.

If no Custom Logo is set, the theme falls back to:

`/images/logo.svg`

That fallback keeps compatibility with older sites using the original starter-theme workflow, but new client sites should use the WordPress logo setting.

## Padding / Spacing Controls

The first modernization pass changed `theme.json` to version 3. That can make the block editor's spacing UI look different on newer WordPress versions.

This has been reverted to `theme.json` version 2 so the padding/spacing editing experience should stay closer to the original starter theme.

ACF Blocks V3 does not require `theme.json` version 3.

## Block Registration

Blocks are registered automatically from:

`blocks/*/block.json`

Registration lives in:

`inc/acf-blocks.php`

Folders beginning with `_` are skipped, so `_block-template` is not registered.

## JavaScript Loading

Block JS is loaded through each block's `block.json`.

Blocks with JS:

- FAQ / Accordion: `blocks/faq-accordion/faq-accordion.js`
- Testimonials: `blocks/testimonials/testimonials.js`
- Tabs: `blocks/tabs/tabs.js`
- Logo Carousel: `blocks/logo-carousel/logo-carousel.js`
- Number Counter: `blocks/number-counter/number-counter.js`

The scripts include ACF editor preview hooks where needed.

Testimonials and Logo Carousel use Swiper. Swiper is enqueued in `functions.php` from jsDelivr:

- `swiper@12/swiper-bundle.min.css`
- `swiper@12/swiper-bundle.min.js`

The Swiper settings live in the block JS files so they are easy to adjust per project.

Logo Carousel is set as a continuous slow scroll with no arrows, no pagination, and no dragging.

Testimonials is a normal one-slide fade slider with custom arrow buttons.

Global JS:

- `js/global.js`

GSAP and ScrollTrigger are enqueued before `global.js`.

## Files Added

- `acf-json/group_616d7edc6b490.json`
- `acf-json/group_6243440366f50.json`
- `acf-json/group_hct_faq_accordion.json`
- `acf-json/group_hct_testimonials.json`
- `acf-json/group_hct_tabs.json`
- `acf-json/group_hct_logo_carousel.json`
- `acf-json/group_hct_number_counter.json`
- `blocks/testimonials/testimonials.js`

## Files Modified

- `inc/footer.php`
- `inc/acf-blocks.php`
- `inc/header.php`
- `functions.php`
- `theme.json`
- `blocks/acf-block-setup.php`
- `blocks/faq-accordion/render.php`
- `blocks/faq-accordion/faq-accordion.js`
- `blocks/testimonials/block.json`
- `blocks/testimonials/render.php`
- `blocks/testimonials/testimonials.css`
- `blocks/logo-carousel/render.php`
- `blocks/logo-carousel/logo-carousel.js`
- `blocks/number-counter/render.php`
- `blocks/number-counter/number-counter.js`
- `blocks/tabs/render.php`
- `blocks/tabs/tabs.js`
- `blocks/_block-template/README.md`
- `REPORT.md`
- `ROADMAP.md`

## Files Removed

Removed PHP-only block field files:

- `blocks/_block-template/fields.php`
- `blocks/faq-accordion/fields.php`
- `blocks/testimonials/fields.php`
- `blocks/tabs/fields.php`
- `blocks/logo-carousel/fields.php`
- `blocks/number-counter/fields.php`

## Fresh Install Test Steps

1. Install Genesis.
2. Install ACF Pro.
3. Upload and activate this theme.
4. Go to `ACF > Field Groups`.
5. Sync any available field groups from `acf-json/`.
6. Create a test page.
7. Add each Theme Block:
   - FAQ / Accordion
   - Testimonials
   - Tabs
   - Logo Carousel
   - Number Counter
   - SVG Image
   - Spacer
8. Check editor preview.
9. Publish and check frontend.
10. Go to `Appearance > Footer Pattern`.
11. Edit the footer pattern.
12. Confirm the footer changes on the frontend.

## Requirements

Recommended:

- WordPress 6.6+
- ACF Pro 6.3+
- PHP 8.0+
- Genesis Framework parent theme

## Verification Done Here

- Validated `block.json`, `theme.json`, and `acf-json/*.json`.
- Syntax-checked JavaScript by parsing files with Node.

PHP linting was not available in this shell because `php` is not installed here, so final PHP validation should happen on your local/staging WordPress install.
