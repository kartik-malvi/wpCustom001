---
name: gms-wordpress-theme-scaffolding
description: Scaffold a custom WordPress theme for the grow-my-security project. Use when Codex needs to create a new theme folder, baseline templates, theme headers, asset structure, or a starter architecture ready for custom pages or Elementor integration.
---

# WordPress Theme Scaffolding

Build a clean custom theme skeleton under `wp-content/themes`.

## Project Scope

- This repo currently contains only the default WordPress themes.
- New custom themes should live in `wp-content/themes/<theme-slug>/`.
- Default to a simple, maintainable PHP theme unless the user explicitly wants a block theme.

## Workflow

1. Choose the theme slug and scaffold the minimum viable theme:
   `style.css`, `functions.php`, `index.php`, and `screenshot.png` only if needed.
2. Add a stable folder layout when the work will grow:
   `assets/`, `inc/`, `template-parts/`, and optional `templates/`.
3. Keep `functions.php` thin by loading feature-specific files from `inc/`.
4. Register theme supports, menus, and asset loading only when they are part of the theme baseline.
5. Preserve WordPress template hierarchy instead of inventing a custom routing system.

## Output Rules

- The `style.css` header must be complete and valid.
- Use PHP template files that fail gracefully when content is missing.
- Do not put Elementor-specific logic into the scaffold unless the user asked for Elementor support.
