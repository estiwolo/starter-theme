# ACF Block Template

Copy this folder when creating a new reusable ACF block.

1. Rename `_block-template` to the new block slug.
2. Rename `block-template.css` and `block-template.js` to match the slug.
3. Update `block.json` name, title, icon, keywords, style, and script.
4. Create the field group in ACF admin and set the location to the new block.
5. Save the field group so ACF writes it to `acf-json/`.
6. Update `render.php` markup and escaping.

Use inline editing only for simple text-based blocks. Repeater-heavy blocks are usually easier for clients to edit through normal ACF block fields.
