---
name: gms-wordpress-theme-zip-packager
description: Package a distributable WordPress theme ZIP for the grow-my-security project. Use when Codex needs to validate a theme folder, exclude development-only files, and build a clean installable archive for handoff or deployment.
---

# WordPress Theme ZIP Packager

Build a clean archive that a WordPress admin can install without cleanup first.

## Project Scope

- Package themes from `wp-content/themes/<theme-slug>/`.
- Output archives to a predictable path such as the theme directory parent or `/tmp`.
- Exclude editor junk, caches, and development dependencies unless explicitly required.

## Workflow

1. Confirm the theme has the required headers and core files.
2. Identify files that should not ship:
   caches, logs, source archives, `.DS_Store`, `node_modules`, and local build clutter.
3. Keep built assets that the theme needs at runtime.
4. Build the ZIP from the theme root so the archive extracts into a single theme folder.
5. Verify the final archive name matches the theme slug and versioning scheme if one exists.

## Output Rules

- Do not package the entire WordPress install when only the theme is needed.
- Keep the archive reproducible and easy to inspect.
- Flag missing required files before packaging instead of silently producing a broken ZIP.
