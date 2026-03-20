---
name: gms-figma-design-token-extractor
description: Extract Figma design tokens for the grow-my-security WordPress project. Use when Codex needs to turn Figma colors, typography, spacing, shadows, radii, or breakpoints into reusable CSS variables, theme.json values, or Elementor-ready style data.
---

# Figma Design Token Extractor

Create project-ready tokens from Figma without drifting from the source design.

## Project Scope

- This repository is a WordPress install rooted at the repo root.
- Prefer theme outputs in `wp-content/themes/<theme-slug>/`.
- If Elementor output is requested, keep it importable and do not assume Elementor is installed yet.

## Workflow

1. Read the supplied Figma nodes, variables, screenshots, or style specs.
2. Normalize values into a compact canonical set:
   colors, typography, spacing, radius, shadows, container widths, and breakpoints.
3. Choose the target format before writing files:
   theme CSS variables, `theme.json`, Elementor global styles, or a combined token map.
4. Prefer semantic token names such as `--gms-color-accent` over raw color names.
5. Preserve desktop, tablet, and mobile scales explicitly when Figma defines them.
6. Mark inferred values when the design leaves gaps instead of pretending they came from Figma.

## Output Rules

- Prefer reusable tokens over scattered hard-coded values.
- Keep typography scales and spacing steps internally consistent.
- When both WordPress theme code and Elementor styles are involved, define one source of truth and derive the rest from it.
