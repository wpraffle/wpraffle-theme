<?php
/**
 * Full theme designs (1.5.0).
 *
 * A design is a preset with its own layout, type and card style. Nothing here
 * runs unless one of these presets is selected, so existing sites keep their
 * current look until the owner chooses a new theme.
 *
 * @package WPRaffle_Theme
 * @since   1.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class WPRaffle_Theme_Designs {

	/** Designs and the fonts each one uses (self-hosted from assets/fonts). */
	const DESIGNS = array(
		'jackpot' => array(
			'head' => 'Anton',
			'body' => 'Archivo',
		),
		'motor'   => array(
			'head' => 'Saira Condensed',
			'body' => 'Saira',
		),
		'fairway'   => array( 'head' => 'Oswald', 'body' => 'Source Sans 3' ),
		'maison'    => array( 'head' => 'Cormorant Garamond', 'body' => 'Jost' ),
		'residence' => array( 'head' => 'Fraunces', 'body' => 'Inter' ),
		'arcade'    => array( 'head' => 'Press Start 2P', 'body' => 'Space Grotesk' ),
	);

	/** Font files shipped with the theme: family => [ file slug, weights ]. */
	const FONTS = array(
		'Anton'           => array( 'anton', array( 400 ) ),
		'Archivo'         => array( 'archivo', array( 500, 700, 800 ) ),
		'Saira Condensed' => array( 'saira-condensed', array( 600, 800 ) ),
		'Saira'           => array( 'saira', array( 400, 600 ) ),
		'Oswald'             => array( 'oswald', array( 500, 600 ) ),
		'Source Sans 3'      => array( 'source-sans-3', array( 400, 600, 700 ) ),
		'Cormorant Garamond' => array( 'cormorant-garamond', array( 500, 600 ) ),
		'Jost'               => array( 'jost', array( 400, 500 ) ),
		'Fraunces'           => array( 'fraunces', array( 600, 700 ) ),
		'Inter'              => array( 'inter', array( 400, 600 ) ),
		'Press Start 2P'     => array( 'press-start-2p', array( 400 ) ),
		'Space Grotesk'      => array( 'space-grotesk', array( 400, 500, 700 ) ),
	);

	public static function init() {
		add_filter( 'wpraffle_theme_settings', array( __CLASS__, 'settings' ), 20 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ), 1100 );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ), 20 );
		add_action( 'wpraffle_theme_header_actions', array( __CLASS__, 'header_cta' ) );
	}

	/** The selected design, or an empty string for every other preset. */
	public static function current() {
		$settings = WPRaffle_Theme_Settings::instance()->get_settings();
		$preset   = isset( $settings['preset'] ) ? $settings['preset'] : '';
		return isset( self::DESIGNS[ $preset ] ) ? $preset : '';
	}

	/**
	 * These designs are drawn for one colour scheme, so the Day / Night switch
	 * is turned off while one is selected.
	 */
	public static function settings( $settings ) {
		if ( isset( $settings['preset'] ) && isset( self::DESIGNS[ $settings['preset'] ] ) ) {
			$settings['dark_mode'] = 'off';
		}
		return $settings;
	}

	public static function body_class( $classes ) {
		if ( self::current() ) {
			$classes[] = 'wprt-design';
		}
		return $classes;
	}

	/** Residence keeps a way into the lead draw in the header. */
	public static function header_cta() {
		if ( 'residence' !== self::current() ) {
			return;
		}
		$lead = self::hero_raffle();
		if ( $lead ) {
			echo '<a class="wprt-header-cta" href="' . esc_url( WPRaffle_Theme_Design_Content::url( $lead ) ) . '">' . esc_html__( 'Enter now', 'wpraffle-theme' ) . '</a>';
		}
	}

	public static function enqueue() {
		$design = self::current();
		if ( ! $design ) {
			return;
		}
		$base = WPRAFFLE_THEME_URI . '/assets/css/designs/';
		wp_enqueue_style( 'wprt-design-base', $base . 'base.css', array(), WPRAFFLE_THEME_VERSION );
		wp_enqueue_style( 'wprt-design-' . $design, $base . $design . '.css', array( 'wprt-design-base' ), WPRAFFLE_THEME_VERSION );
		wp_add_inline_style( 'wprt-design-' . $design, self::font_css( $design ) );
		wp_enqueue_script( 'wprt-designs', WPRAFFLE_THEME_URI . '/assets/js/designs.js', array(), WPRAFFLE_THEME_VERSION, true );
		$headings = array(
			'jackpot'   => __( 'How many tickets?', 'wpraffle-theme' ),
			'motor'     => __( 'Choose your entries', 'wpraffle-theme' ),
			'fairway'   => __( 'Pick your tickets', 'wpraffle-theme' ),
			'maison'    => __( 'Number of entries', 'wpraffle-theme' ),
			'residence' => __( 'Choose your entry bundle', 'wpraffle-theme' ),
			'arcade'    => __( 'Select tickets', 'wpraffle-theme' ),
		);
		wp_localize_script(
			'wprt-designs',
			'wprtDesign',
			array(
				'heading' => $headings[ $design ],
				'add'     => 'maison' === $design ? __( 'Add to bag', 'wpraffle-theme' ) : __( 'Add to basket', 'wpraffle-theme' ),
				'qty'     => __( 'quantity', 'wpraffle-theme' ),
				'back'    => __( 'Back to online entry', 'wpraffle-theme' ),
				'postal'  => __( 'Free postal entry', 'wpraffle-theme' ),
				'how'     => __( 'How the draw works', 'wpraffle-theme' ),
				'steps'   => WPRaffle_Theme_Design_Content::how_steps(),
			)
		);
	}

	/**
	 * @font-face rules plus the design's type. A font the owner picked on the
	 * Typography screen still wins over the design's own.
	 */
	public static function font_css( $design ) {
		$css = '';
		$settings = WPRaffle_Theme_Settings::instance()->get_settings();
		$picked   = array_intersect( array( $settings['heading_font'], $settings['body_font'] ), array_keys( self::FONTS ) );
		foreach ( array_unique( array_merge( array_values( self::DESIGNS[ $design ] ), $picked ) ) as $family ) {
			// Inter is also the stock "theme's own font" value, so only load it when the design uses it.
			if ( 'Inter' === $family && ! in_array( 'Inter', self::DESIGNS[ $design ], true ) ) {
				continue;
			}
			list( $slug, $weights ) = self::FONTS[ $family ];
			foreach ( $weights as $weight ) {
				foreach ( array(
					'latin'     => 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD',
					'latin-ext' => 'U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+1D00-1DBF,U+1E00-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF',
				) as $subset => $range ) {
					$file = WPRAFFLE_THEME_URI . '/assets/fonts/' . $slug . '-' . $subset . '-' . $weight . '-normal.woff2';
					$css .= '@font-face{font-family:"' . $family . '";font-style:normal;font-weight:' . $weight . ';font-display:swap;src:url("' . esc_url_raw( $file ) . '") format("woff2");unicode-range:' . $range . '}';
				}
			}
		}

		$defaults = WPRaffle_Theme_Settings::get_defaults();
		$vars     = '';
		if ( $settings['heading_font'] === $defaults['heading_font'] ) {
			$vars .= '--wpr-font-head:"' . self::DESIGNS[ $design ]['head'] . '",system-ui,sans-serif;';
		}
		if ( $settings['body_font'] === $defaults['body_font'] ) {
			$vars .= '--wpr-font-sans:"' . self::DESIGNS[ $design ]['body'] . '",system-ui,sans-serif;';
		}
		return $css . ( $vars ? 'body.wpr-preset-' . $design . '{' . $vars . '}' : '' );
	}

	/**
	 * The competition the design homepage leads with: the open one drawing
	 * soonest that still has tickets. Null when there is none.
	 */
	public static function hero_raffle() {
		global $wpdb;
		if ( ! wpraffle_theme_has_plugin() ) {
			return null;
		}
		$raffle = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM {$wpdb->prefix}raffles
				 WHERE status = 'active' AND draw_date > %s AND sold_tickets < total_tickets AND (start_date IS NULL OR start_date <= %s)
				 ORDER BY draw_date ASC, id ASC LIMIT 1",
				current_time( 'mysql' ),
				current_time( 'mysql' )
			)
		);
		if ( ! $raffle || 'live' !== Raffle_Public::get_raffle_state( $raffle ) ) {
			return null;
		}
		return apply_filters( 'wpraffle_theme_hero_raffle', $raffle );
	}
}
WPRaffle_Theme_Designs::init();
