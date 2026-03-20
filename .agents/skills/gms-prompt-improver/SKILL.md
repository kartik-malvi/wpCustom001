---
name: gms-prompt-improver
description: Improve prompts for the grow-my-security WordPress workflow. Use when Codex needs to tighten vague requests about Figma, WordPress themes, Elementor templates, importers, or packaging into concrete deliverables, file targets, and validation steps.
---

# Prompt Improver

Refine project requests into execution-ready instructions without slowing the work down.

## Project Scope

- Assume this repository is a WordPress install at the repo root.
- Default outputs usually belong in `wp-content/themes/` or `wp-content/plugins/`.
- Treat Figma, Elementor, theme code, and importer work as the main request families.

## Workflow

1. Rewrite vague verbs into observable deliverables:
   scaffold, generate, map, export, import, integrate, or package.
2. Add the missing project target:
   theme, plugin, Elementor JSON, CSS, or setup data.
3. Add the expected file location whenever it is inferable.
4. Add the minimum acceptance criteria:
   importable, portable, responsive, installable, or safe when Elementor is absent.
5. Keep the final prompt short enough to reuse directly.

## Rewrite Checklist

- Name the artifact to produce.
- Name the WordPress path it should touch.
- State whether Elementor is assumed present or optional.
- State whether output should be portable between installs.
- State what counts as done.
