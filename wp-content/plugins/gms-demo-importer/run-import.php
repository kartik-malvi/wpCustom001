<?php
/**
 * CLI helper for validating the demo import.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

\GMS\Demo_Importer\Plugin::run_import();
echo "import-complete\n";
