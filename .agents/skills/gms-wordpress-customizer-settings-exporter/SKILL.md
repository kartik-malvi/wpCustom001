---
name: gms-wordpress-customizer-settings-exporter
description: Export WordPress Customizer settings for the grow-my-security project. Use when Codex needs to capture theme mods, customizer options, branding settings, or other portable configuration from a theme into JSON or PHP that can be reapplied elsewhere.
---

# WordPress Customizer Settings Exporter

Export portable settings, not one environment's accidental state.

## Project Scope

- Prefer exports that live with the theme or an importer plugin.
- Focus on settings that are deterministic across installs.
- Treat media IDs, absolute URLs, and page IDs as values that usually need remapping.

## Workflow

1. Identify which settings live in theme mods, options, or related configuration stores.
2. Export only the subset that should travel between environments.
3. Replace unstable IDs with slugs, placeholders, or documented remap steps where possible.
4. Choose the target format:
   JSON for transport, PHP arrays for direct theme or plugin consumption.
5. Keep the export compatible with the import path that will consume it later.

## Output Rules

- Do not export secrets or machine-specific paths.
- Separate site identity values from structural theme settings when reuse differs.
- Prefer readable keys and deterministic ordering in generated files.
