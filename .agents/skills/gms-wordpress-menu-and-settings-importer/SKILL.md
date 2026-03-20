---
name: gms-wordpress-menu-and-settings-importer
description: Import WordPress menus and site settings for the grow-my-security project. Use when Codex needs to automate nav menu creation, location assignment, reading settings, homepage setup, or similar repeatable site configuration steps.
---

# WordPress Menu & Settings Importer

Automate setup state through stable WordPress APIs and portable identifiers.

## Project Scope

- Use a plugin, importer module, or deployment-safe bootstrap path for repeatable setup.
- Prefer menu names, slugs, and option keys over raw database IDs.
- Keep imports compatible with fresh WordPress installs in this repo structure.

## Workflow

1. Identify which settings must be imported:
   menu terms, menu items, front page, posts page, permalink or reading options, and related assignments.
2. Represent the source data in a portable format such as JSON or PHP arrays.
3. Resolve dependencies in order:
   pages and menus first, then option assignments.
4. Make repeated runs idempotent when practical.
5. Keep remapping rules explicit for page IDs, menu terms, and environment-specific URLs.

## Output Rules

- Do not rely on raw SQL updates for routine site setup.
- Prefer slugs and lookups over hard-coded IDs.
- Keep the importer narrow: only automate the settings the site actually depends on.
