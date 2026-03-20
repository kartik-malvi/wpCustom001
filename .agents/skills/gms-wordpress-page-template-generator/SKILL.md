---
name: gms-wordpress-page-template-generator
description: Generate WordPress page templates for the grow-my-security project. Use when Codex needs to create PHP page templates, template parts, or page-specific scaffolds that fit WordPress hierarchy and can coexist with Elementor or custom fields.
---

# WordPress Page Template Generator

Create page templates that follow WordPress conventions and stay easy to extend.

## Project Scope

- Put reusable templates in the active theme under `wp-content/themes/<theme-slug>/`.
- Use `templates/` or top-level `page-*.php` files based on the theme structure.
- Assume custom fields or Elementor may be layered on later, not hard-coded from the start.

## Workflow

1. Choose the right template form:
   page template, hierarchy template, partial, or reusable section.
2. Add the required WordPress template header when the file should be selectable in admin.
3. Keep content areas, sidebars, and shared sections as separate partials when reuse is likely.
4. Make loops and content fallbacks explicit.
5. Pair page templates with the minimum CSS or asset loading they need.

## Output Rules

- Respect WordPress template hierarchy before inventing custom routing.
- Avoid embedding global site logic inside one page template.
- Keep template names clear enough for editors to select confidently.
