<?php
/**
 * Plugin Name: WPML ACF Translation Fix
 * Description: Fix missing ACF field keys on duplicated WPML translations.
 * Version: 1.0.0
 * Author: Dinesh Kesharwani
 * Text Domain: wpml-acf-translation-fix
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;

define( 'WPML_ACF_TRANSLATION_FIX_META_FLAG', '_wpml_acf_translation_fixed' );
define( 'WPML_ACF_TRANSLATION_FIX_PATH', plugin_dir_path( __FILE__ ) );

require_once WPML_ACF_TRANSLATION_FIX_PATH . 'includes/class-wpml-acf-field-key-fix.php';
require_once WPML_ACF_TRANSLATION_FIX_PATH . 'includes/class-wpml-acf-translation-fix.php';

add_action( 'plugins_loaded', function () {

	load_plugin_textdomain(
		'wpml-acf-translation-fix',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);

	WPML_ACF_Translation_Fix::init();
} );
