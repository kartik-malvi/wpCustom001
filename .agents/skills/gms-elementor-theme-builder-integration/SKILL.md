---
name: gms-elementor-theme-builder-integration
description: Integrate a theme in this project with Elementor Theme Builder. Use when Codex needs to register theme locations, add Elementor compatibility hooks, or make a custom theme work cleanly with Elementor headers, footers, singles, and archives.
---

# Elementor Theme Builder Integration

Wire a WordPress theme to Elementor Theme Builder without hard-coding the site around the plugin.

## Project Scope

- Treat Elementor as optional until the plugin is confirmed present.
- Put reusable integration code in the active theme, usually under `wp-content/themes/<theme-slug>/inc/`.
- Guard Elementor hooks with `class_exists()` or action checks.

## Workflow

1. Detect whether the task is about an existing theme or a new custom theme.
2. Register Elementor theme support and theme locations only when needed.
3. Keep native theme fallbacks for header, footer, single, and archive output.
4. Separate Elementor compatibility code from general theme bootstrap code.
5. If the plugin is absent, generate the integration layer but keep it dormant.

## Output Rules

- Use WordPress hooks and Elementor public extension points, not brittle plugin internals.
- Avoid fatal errors when Elementor is inactive.
- Keep template ownership clear: Theme Builder handles layout, the theme handles structure and support.
