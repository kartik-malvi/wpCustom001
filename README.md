# Grow My Security

Custom WordPress build for the Grow My Security marketing site.

## What is tracked

This repository tracks only the custom project source:

- `wp-content/themes/grow-my-security`
- `wp-content/plugins/gms-site-core`
- `wp-content/plugins/gms-demo-importer`
- `.agents/skills`
- `docs`
- `design`

WordPress core, uploads, and third-party plugins are intentionally ignored so the repository stays focused on the custom deliverables.

## Runtime stack

- WordPress
- Elementor
- `Grow My Security` theme
- `GMS Site Core` plugin
- `GMS Demo Importer` plugin

## Install

1. Install WordPress.
2. Install and activate Elementor.
3. Copy this repo's custom theme and plugins into `wp-content/`.
4. Activate `GMS Site Core`.
5. Activate `Grow My Security`.
6. Activate `GMS Demo Importer` and run the demo import from `Appearance > GMS Demo Import`.

## Performance approach

- Theme fonts are bundled locally, not loaded from a remote runtime CDN.
- Styles and scripts are enqueued through WordPress APIs.
- The theme avoids requiring a generic speed optimization plugin just to serve its own assets efficiently.

## Design references

- Figma source files: `design/source-files`
- Screenshot references: `design/screenshots`
