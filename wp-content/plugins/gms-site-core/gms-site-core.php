<?php
/**
 * Plugin Name: GMS Site Core
 * Description: Registers Grow My Security runtime content types and form handlers outside the theme.
 * Version: 1.0.0
 * Author: OpenAI Codex
 * Text Domain: gms-site-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-gms-site-core.php';

\GMS\Site_Core\Plugin::boot();
