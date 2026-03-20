---
name: gms-wordpress-section-image-mapper
description: Map generated images into grow-my-security WordPress and Elementor sections. Use when Codex needs to assign filenames, theme asset paths, widget fields, and template JSON image slots for section-specific visuals.
---

# WordPress Section Image Mapper

Take planned or generated images and wire them into the theme cleanly.

## Project Scope

- Prefer images under `wp-content/themes/grow-my-security/assets/images/` unless a plugin-owned asset is clearly better.
- Keep Elementor JSON, widget defaults, and demo importer data aligned to the same asset names.
- Treat home-page sections as first-class targets because they carry most of the site’s visual weight.

## Workflow

1. Confirm the final asset filename and intended section.
2. Map the image to the correct widget control or template field.
3. Update any related demo JSON or importer data so re-imports do not regress.
4. Check crop behavior, focal point assumptions, and overlay contrast in CSS.
5. Verify the live page uses the intended asset rather than stale Elementor cache.

## Output Rules

- Never swap assets without updating the importer/template source as well.
- Keep filenames descriptive and page-scoped when helpful.
- Call out whether the image is for hero, split media, accordion preview, blog card, or contact section usage.
