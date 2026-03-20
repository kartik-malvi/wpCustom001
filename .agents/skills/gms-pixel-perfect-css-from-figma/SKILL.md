---
name: gms-pixel-perfect-css-from-figma
description: Translate Figma layouts into pixel-accurate CSS for the grow-my-security project. Use when Codex needs to turn Figma spacing, sizing, typography, effects, and responsive behavior into maintainable theme CSS or scoped Elementor overrides.
---

# Pixel-Perfect CSS from Figma

Match the design closely without filling the codebase with brittle one-off values.

## Project Scope

- Prefer theme CSS under `wp-content/themes/<theme-slug>/style.css` or `assets/css/`.
- Use scoped Elementor overrides only when native controls cannot express the design.
- Reuse the project token system before introducing new raw values.

## Workflow

1. Read the Figma measurements, hierarchy, and responsive variants.
2. Decide whether the CSS belongs to the theme, a page template, a widget stylesheet, or an Elementor override.
3. Build the layout from tokens first, then add exact overrides only where the design requires them.
4. Encode responsive behavior deliberately for desktop, tablet, and mobile.
5. Check alignment, spacing, type rhythm, and hover states against the supplied design.

## Output Rules

- Prefer modern layout primitives such as flexbox and grid over absolute positioning.
- Avoid magic numbers unless they are design-specific and unavoidable.
- Keep selectors narrow enough to avoid breaking WordPress admin or editor screens.
