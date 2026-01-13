<?php
defined( 'ABSPATH' ) || exit;

class WPML_ACF_Translation_Fix {

	public static function init() {
		add_action( 'admin_bar_menu', [ __CLASS__, 'admin_bar_button' ], 100 );
		add_action( 'template_redirect', [ __CLASS__, 'handle_fix_request' ] );

		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			self::register_cli();
		}
	}

	/**
	 * Admin bar button
	 */
	public static function admin_bar_button( $wp_admin_bar ) {

		if ( ! is_singular() || ! is_user_logged_in() ) {
			return;
		}

		$post_id = get_queried_object_id();

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$master_post_id = get_post_meta( $post_id, '_icl_lang_duplicate_of', true );
		if ( ! $master_post_id ) {
			return;
		}

		if ( ! WPML_ACF_Field_Key_Fix::needs_fix( $post_id, $master_post_id ) ) {
			return;
		}

		$url = add_query_arg(
			[
				'fix_acf_translation' => 1,
				'_wpnonce'            => wp_create_nonce( 'wpml_acf_fix_' . $post_id ),
			],
			get_permalink( $post_id )
		);

		$wp_admin_bar->add_node( [
			'id'    => 'wpml-acf-fix',
			'title' => esc_html__( 'Fix ACF Translation', 'wpml-acf-translation-fix' ),
			'href'  => $url,
		] );
	}

	/**
	 * Handle reload-based fixing
	 */
	public static function handle_fix_request() {

		if ( empty( $_GET['fix_acf_translation'] ) || empty( $_GET['_wpnonce'] ) ) {
			return;
		}

		if ( ! is_singular() || ! is_user_logged_in() ) {
			return;
		}

		$post_id = get_queried_object_id();

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if ( ! wp_verify_nonce( $_GET['_wpnonce'], 'wpml_acf_fix_' . $post_id ) ) {
			return;
		}

		$master_post_id = get_post_meta( $post_id, '_icl_lang_duplicate_of', true );
		if ( ! $master_post_id ) {
			return;
		}

		WPML_ACF_Field_Key_Fix::fix( $post_id, $master_post_id );

		wp_safe_redirect(
			remove_query_arg( [ 'fix_acf_translation', '_wpnonce' ] )
		);
		exit;
	}

	/**
	 * WP-CLI command
	 */
	protected static function register_cli() {

		WP_CLI::add_command( 'wpml-acf-fix', function ( $args ) {

			$post_id = intval( $args[0] ?? 0 );

			if ( ! $post_id ) {
				WP_CLI::error(
					esc_html__( 'Post ID is required.', 'wpml-acf-translation-fix' )
				);
			}

			$master_post_id = get_post_meta( $post_id, '_icl_lang_duplicate_of', true );
			if ( ! $master_post_id ) {
				WP_CLI::error(
					esc_html__( 'Post is not a duplicated translation.', 'wpml-acf-translation-fix' )
				);
			}

			if ( ! WPML_ACF_Field_Key_Fix::needs_fix( $post_id, $master_post_id ) ) {
				WP_CLI::success(
					esc_html__( 'Post already fixed.', 'wpml-acf-translation-fix' )
				);
			}

			$count = WPML_ACF_Field_Key_Fix::fix( $post_id, $master_post_id );

			WP_CLI::success(
				sprintf(
					esc_html__( 'Fixed %d ACF fields on post %d.', 'wpml-acf-translation-fix' ),
					$count,
					$post_id
				)
			);
		} );
	}
}
