# Starter Theme Roadmap

## Current Reusable Blocks

- FAQ / Accordion
- Testimonials
- Tabs
- Logo Carousel
- Number Counter
- Spacer
- SVG Image

## Field Management

Block fields should be managed in ACF admin and saved through Local JSON.

Use:

`acf-json/`

Do not add block field groups as PHP files unless there is a specific project reason.

## Current Field Group Locations

- `acf-json/group_hct_faq_accordion.json`
- `acf-json/group_hct_testimonials.json`
- `acf-json/group_hct_tabs.json`
- `acf-json/group_hct_logo_carousel.json`
- `acf-json/group_hct_number_counter.json`
- `acf-json/group_616d7edc6b490.json`
- `acf-json/group_6243440366f50.json`

## Inline Editing Guidance

### Good candidates for inline editing

- Very simple CTA block
- Simple heading/text/button block
- Simple stat block without repeaters

### Poor candidates for inline editing

- FAQ / Accordion
- Testimonials
- Tabs
- Logo Carousel
- Repeater-heavy blocks
- Blocks with galleries/images/links

For your workflow, most reusable blocks should stay field-based in ACF.

## How To Create A New Block

1. Copy `blocks/_block-template/`.
2. Rename the folder to the new block slug.
3. Rename the CSS and JS files to match the slug.
4. Update `block.json`.
5. Create a new ACF Field Group in WordPress admin.
6. Set the field group location to the new block.
7. Save the field group.
8. Confirm ACF writes the JSON file to `acf-json/`.
9. Update `render.php`.
10. Add block-specific CSS.
11. Add block-specific JS only if needed.

## Naming Conventions

- Folder names: lowercase kebab-case, for example `faq-accordion`
- Block names: `acf/block-slug`
- CSS classes: block-specific BEM, for example `faq-accordion__item`
- Field names: simple snake_case, for example `question`, `answer`, `items`
- PHP function prefix: `hct_`

## Recommended Folder Structure

```text
blocks/block-name/
  block.json
  render.php
  block-name.css
  block-name.js
```

Only include `block-name.js` when the block needs JavaScript.

For sliders and carousels, use Swiper when the block needs real slider behavior or familiar per-project settings.

Current Swiper files:

- `blocks/testimonials/testimonials.js`
- `blocks/logo-carousel/logo-carousel.js`

Field groups live in:

```text
acf-json/
  group_block_name.json
```

## Footer Direction

The footer should stay synced-pattern based.

Current approach:

- Synced pattern post type: `wp_block`
- Pattern title: `Site Footer`
- Pattern slug: `site-footer`
- Admin shortcut: `Appearance > Footer Pattern`

This keeps the footer editable in the block editor without relying on a hardcoded reusable block ID.

## Recommended Future Reusable Blocks

- Simple CTA
- Icon Cards
- Team Members
- Featured Posts
- Process Steps
- Before / After

Add these only when they match repeated real project needs.

## Font Direction

Keep fonts code-first:

- Load local font files or Adobe Fonts in code.
- Define font family names in `theme.json`.
- Use WordPress font-family variables in CSS.

Do not depend on Appearance settings as the only font workflow.

## Logo Direction

Use the native WordPress Custom Logo setting for new sites:

`Appearance > Customize > Site Identity > Logo`

The file-based `/images/logo.svg` fallback is only for compatibility with the older starter-theme workflow.

## Editor Spacing Direction

Keep `theme.json` conservative. ACF Blocks V3 can be used without changing `theme.json` to version 3.

Only expand spacing/padding controls when a real editing need appears on client sites.

## Version Requirements

Recommended:

- WordPress 6.6+
- ACF Pro 6.3+
- PHP 8.0+
- Genesis Framework parent theme
