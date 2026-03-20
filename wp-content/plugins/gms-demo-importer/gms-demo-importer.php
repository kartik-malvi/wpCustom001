<?php
/**
 * Plugin Name: GMS Demo Importer
 * Description: Imports the Grow My Security demo pages, menus, theme settings, and Elementor data in one click.
 * Version: 1.1.0
 * Author: OpenAI Codex
 * Text Domain: gms-demo-importer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-gms-demo-importer.php';

\GMS\Demo_Importer\Plugin::boot();
