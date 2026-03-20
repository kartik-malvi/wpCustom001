---
name: gms-one-click-demo-importer-plugin-builder
description: Build a one-click demo importer plugin for the grow-my-security project. Use when Codex needs to create a plugin that imports demo content, options, menus, templates, or setup defaults into a fresh WordPress site with as little manual wiring as possible.
---

# One-Click Demo Importer Plugin Builder

Package onboarding imports into a dedicated plugin, not scattered setup scripts.

## Project Scope

- Prefer a standalone plugin under `wp-content/plugins/<plugin-slug>/`.
- Keep import payloads versioned inside the plugin or theme assets.
- Support WordPress-first data and optionally Elementor artifacts when present.

## Workflow

1. Define what the import includes:
   content, theme mods, menus, widgets, Elementor templates, or options.
2. Build the importer around repeatable file-based payloads instead of hidden database assumptions.
3. Map IDs by slugs, names, or lookup rules wherever possible.
4. Add post-import steps for front page assignment, menu locations, and media relinking only when needed.
5. Make reruns safe or clearly reject destructive duplicates.

## Output Rules

- Keep environment-specific URLs replaceable.
- Do not couple the importer to one local database state.
- Prefer administrative actions and WP APIs over raw SQL.
