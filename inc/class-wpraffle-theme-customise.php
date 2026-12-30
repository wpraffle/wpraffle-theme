<?php
/**
 * Control Center: one screen for theme, colours, fonts, homepage and cards,
 * with a private live preview. Nothing changes on the site until Publish.
 *
 * @package WPRaffle_Theme
 * @since   1.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class WPRaffle_Theme_Customise {

	const LOOKS     = 'wpraffle_theme_looks';
	const MAX_LOOKS = 20;

	public static function init() {
		add_action( 'admin_post_wprt_customise', array( __CLASS__, 'handle' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
	}

	public static function assets( $hook ) {
		if ( 'appearance_page_wpraffle-theme-settings' !== $hook || ! isset( $_GET['tab'] ) || 'customise' !== $_GET['tab'] ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		wp_enqueue_style( 'wprt-customise', WPRAFFLE_THEME_URI . '/admin/css/wpraffle-theme-customise.css', array(), WPRAFFLE_THEME_VERSION );
		wp_enqueue_script( 'wprt-customise', WPRAFFLE_THEME_URI . '/admin/js/wpraffle-theme-customise.js', array( 'jquery', 'jquery-ui-sortable' ), WPRAFFLE_THEME_VERSION, true );
	}

	/** Page backgrounds of the full designs, for the contrast warning. */
	public static function backgrounds() {
		return array( 'jackpot' => '#111013', 'motor' => '#0b0c0e', 'fairway' => '#f7f4ea', 'maison' => '#f5f3ef', 'residence' => '#fbf8f2', 'arcade' => '#0a0e2a' );
	}

	/** The part of the settings this screen edits. */
	public static function state( $settings ) {
		$sections = isset( $settings['sections'] ) ? $settings['sections'] : array();
		foreach ( WPRaffle_Theme_Settings::get_defaults()['sections'] as $key => $cfg ) {
			$sections[ $key ] = isset( $sections[ $key ] ) ? $sections[ $key ] : $cfg;
		}
		uasort( $sections, static function ( $a, $b ) {
			return (int) $a['order'] <=> (int) $b['order'];
		} );
		return array(
			'preset'       => isset( $settings['preset'] ) ? $settings['preset'] : 'default',
			'accent'       => $settings['accent'],
			'accent_2'     => $settings['accent_2'],
			'heading_font' => $settings['heading_font'],
			'body_font'    => $settings['body_font'],
			'sections'     => $sections,
			'card_fields'  => WPRaffle_Theme_Preview::card_fields( isset( $settings['card_fields'] ) ? $settings['card_fields'] : null ),
		);
	}

	public static function looks() {
		$looks = get_option( self::LOOKS, array() );
		return is_array( $looks ) ? $looks : array();
	}

	/** Writes the screen's choices into the live settings. */
	public static function publish( $posted ) {
		$clean = WPRaffle_Theme_Preview::clean( $posted );
		$saved = get_option( WPRaffle_Theme_Settings::OPTION, array() );
		update_option( WPRaffle_Theme_Settings::OPTION, array_merge( is_array( $saved ) ? $saved : array(), $clean ) );
	}

	/** Keeps the screen's choices under a name, without publishing them. */
	public static function save_look( $name, $posted ) {
		$clean = WPRaffle_Theme_Preview::clean( $posted );
		$keys  = array( 'preset', 'accent', 'accent_2', 'heading_font', 'body_font', 'sections', 'card_fields' );
		$looks = self::looks();
		if ( count( $looks ) >= self::MAX_LOOKS ) {
			return false;
		}
		$name = sanitize_text_field( $name );
		$looks[ wp_generate_password( 8, false ) ] = array(
			/* translators: %d: number of the saved look. */
			'name'  => '' !== $name ? $name : sprintf( __( 'Look %d', 'wpraffle-theme' ), count( $looks ) + 1 ),
			'state' => array_intersect_key( $clean, array_flip( $keys ) ),
		);
		return update_option( self::LOOKS, $looks, false );
	}

	public static function delete_look( $id ) {
		$looks = self::looks();
		unset( $looks[ $id ] );
		update_option( self::LOOKS, $looks, false );
	}

	public static function handle() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Administrator access required.', 'wpraffle-theme' ), '', 403 );
		}
		check_admin_referer( 'wprt_customise' );
		$posted = isset( $_POST['wpr_settings'] ) ? (array) wp_unslash( $_POST['wpr_settings'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$do     = isset( $_POST['wprt_do'] ) ? sanitize_text_field( wp_unslash( $_POST['wprt_do'] ) ) : '';
		$done   = '';
		if ( 'publish' === $do ) {
			self::publish( $posted );
			$done = 'published';
		} elseif ( 'save_look' === $do ) {
			$done = self::save_look( isset( $_POST['look_name'] ) ? wp_unslash( $_POST['look_name'] ) : '', $posted ) ? 'saved' : 'full'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		} elseif ( 0 === strpos( $do, 'delete:' ) ) {
			self::delete_look( substr( $do, 7 ) );
			$done = 'deleted';
		}
		wp_safe_redirect( admin_url( 'themes.php?page=wpraffle-theme-settings&tab=customise&done=' . $done ) );
		exit;
	}
}
WPRaffle_Theme_Customise::init();
