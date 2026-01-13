<?php
defined( 'ABSPATH' ) || exit;

class WPML_ACF_Field_Key_Fix {

	/**
	 * Log messages to debug.log
	 */
	public static function log( $message ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[WPML ACF FIX] ' . $message );
		}
	}

	/**
	 * Get ACF field name => field key map for a post
	 */
	public static function get_acf_fields( $post_id ) {

		if ( ! function_exists( 'acf_get_field_groups' ) ) {
			return [];
		}

		$map    = [];
		$groups = acf_get_field_groups( [ 'post_id' => $post_id ] );

		foreach ( $groups as $group ) {
			$fields = acf_get_fields( $group['key'] );

			foreach ( $fields as $field ) {
				if ( ! empty( $field['name'] ) && ! empty( $field['key'] ) ) {
					$map[ $field['name'] ] = $field['key'];
				}
			}
		}

		return $map;
	}

	/**
	 * Check whether translation still needs fixing
	 */
	public static function needs_fix( $post_id, $master_post_id ) {

		if ( get_post_meta( $post_id, WPML_ACF_TRANSLATION_FIX_META_FLAG, true ) ) {
			return false;
		}

		$fields = self::get_acf_fields( $master_post_id );

		foreach ( $fields as $field_name => $field_key ) {
			if ( ! metadata_exists( 'post', $post_id, '_' . $field_name ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Fix missing ACF field keys
	 */
	public static function fix( $post_id, $master_post_id ) {

		$fields = self::get_acf_fields( $master_post_id );
		$fixed  = 0;

		foreach ( $fields as $field_name => $field_key ) {

			if ( metadata_exists( 'post', $post_id, '_' . $field_name ) ) {
				continue;
			}

			update_post_meta( $post_id, '_' . $field_name, $field_key );
			$fixed++;

			self::log(
				sprintf(
					esc_html__( 'Fixed field "%1$s" on post %2$d (master %3$d)', 'wpml-acf-translation-fix' ),
					$field_name,
					$post_id,
					$master_post_id
				)
			);
		}

		update_post_meta( $post_id, WPML_ACF_TRANSLATION_FIX_META_FLAG, 1 );

		self::log(
			sprintf(
				esc_html__( 'Post %1$d marked as fixed (%2$d fields)', 'wpml-acf-translation-fix' ),
				$post_id,
				$fixed
			)
		);

		return $fixed;
	}
}
