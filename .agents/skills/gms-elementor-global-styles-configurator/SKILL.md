---
name: gms-elementor-global-styles-configurator
description: Configure Elementor global styles for the grow-my-security project. Use when Codex needs to map project design tokens into Elementor kit settings, global colors, typography, spacing, or reusable defaults for pages and templates.
---

# Elementor Global Styles Configurator

Treat Elementor global styles as a projection of the project design system, not a second design system.

## Project Scope

- Prefer deriving Elementor kit values from the same tokens used by the theme.
- Keep output portable so it can be imported or reapplied across environments.
- If Elementor is not installed yet, generate the config artifacts without requiring live plugin state.

## Workflow

1. Gather the source token set for colors, type, spacing, and widths.
2. Map those values to Elementor kit settings and global defaults.
3. Preserve responsive intent across desktop, tablet, and mobile where Elementor exposes it.
4. Keep global styles broad enough for reuse, and push exceptions down to templates or widgets.
5. Validate that the resulting style system still matches the theme baseline.

## Output Rules

- Avoid conflicting definitions between theme CSS variables and Elementor globals.
- Do not encode page-specific hacks as site-wide defaults.
- Keep naming and grouping predictable so later template work can reuse the same style primitives.
