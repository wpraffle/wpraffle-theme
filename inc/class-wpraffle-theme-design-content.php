<?php
/**
 * Data and building blocks behind the design layouts (1.5.0).
 *
 * "Theme details" are optional extras the owner adds to a competition: a short
 * line, key facts, extra photos and a floor plan. They are stored on the
 * competition's product, and every block that uses them is left out when empty,
 * so nothing is ever invented.
 *
 * @package WPRaffle_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class WPRaffle_Theme_Design_Content {

	const META = '_wprt_details';

	public static function init() {
		add_action( 'wpraffle_admin_form_sections', array( __CLASS__, 'form' ) );
		add_action( 'wpraffle_admin_raffle_saved', array( __CLASS__, 'save' ) );
		add_action( 'wpraffle_single_after_media', array( __CLASS__, 'single_thumbs' ) );
		add_action( 'wpraffle_single_after_title', array( __CLASS__, 'single_tagline' ) );
		add_action( 'wpraffle_single_after_layout', array( __CLASS__, 'single_details' ) );
	}

	/* ------------------------------------------------------- Competition page */

	public static function single_thumbs( $raffle ) {
		$d = self::details( $raffle );
		if ( ! WPRaffle_Theme_Designs::current() || ! $d['photos'] || ! $raffle->prize_image ) {
			return;
		}
		echo '<div class="wprt-thumbs">';
		foreach ( array_merge( array( $raffle->prize_image ), $d['photos'] ) as $i => $url ) {
			/* translators: %d: photo number. */
			printf( '<button type="button" data-wprt-thumb="%1$s" aria-pressed="%2$s" aria-label="%3$s"><img src="%1$s" alt="" loading="lazy"></button>', esc_url( $url ), 0 === $i ? 'true' : 'false', esc_attr( sprintf( __( 'Photo %d', 'wpraffle-theme' ), $i + 1 ) ) );
		}
		echo '</div>';
	}

	/** Price, cash alternative and draw day on one line, as each design draws it. */
	public static function single_tagline( $raffle ) {
		if ( ! WPRaffle_Theme_Designs::current() ) {
			return;
		}
		/* translators: %s: ticket price. */
		$parts = array( sprintf( __( '%s a ticket', 'wpraffle-theme' ), wpr_price( $raffle->ticket_price ) ) );
		if ( self::cash( $raffle ) ) {
			/* translators: %s: amount. */
			$parts[] = sprintf( __( 'or %s cash', 'wpraffle-theme' ), self::cash( $raffle ) );
		}
		if ( $raffle->draw_date ) {
			/* translators: %s: draw time. */
			$parts[] = sprintf( __( 'draw %s', 'wpraffle-theme' ), self::draw_time( $raffle, 'l j M, g:ia' ) );
		}
		echo '<p class="wprt-single-meta">' . esc_html( implode( ' · ', $parts ) ) . '</p>';
	}

	/** Early-bird and bonus prizes, exactly as the owner listed them. */
	public static function bonus( $raffle ) {
		$d = self::details( $raffle );
		if ( ! $d['bonus'] ) {
			return;
		}
		echo '<div class="wprt-bonus"><h2 class="wprt-h">' . esc_html__( 'Bonus prizes', 'wpraffle-theme' ) . '</h2><ul>';
		foreach ( $d['bonus'] as $b ) {
			echo '<li><strong>' . esc_html( $b[0] ) . '</strong><span>' . esc_html( $b[1] ) . '</span></li>';
		}
		echo '</ul></div>';
	}

	/** Each design presents the key facts in its own way. */
	public static function single_details( $raffle ) {
		$design = WPRaffle_Theme_Designs::current();
		if ( ! $design ) {
			return;
		}
		$d      = self::details( $raffle );
		self::bonus( $raffle );
		$blocks = array(
			'jackpot'   => array( __( 'What you win', 'wpraffle-theme' ), 'wprt-jp-facts' ),
			'motor'     => array( __( 'The car', 'wpraffle-theme' ), 'wprt-mo-table' ),
			'fairway'   => array( __( "What's in the bag", 'wpraffle-theme' ), 'wprt-checklist' ),
			'maison'    => array( __( 'The piece', 'wpraffle-theme' ), 'wprt-ms-table' ),
			'residence' => array( __( 'The property', 'wpraffle-theme' ), 'wprt-rs-tiles' ),
			'arcade'    => array( __( 'Full spec', 'wpraffle-theme' ), 'wprt-ar-spec' ),
		);
		if ( 'residence' === $design ) {
			echo '<section class="wprt-single-facts"><h2>' . esc_html( $blocks[ $design ][0] ) . '</h2>';
			self::specs( $d['specs'], 'wprt-rs-tiles' );
			self::property_tabs( $raffle );
			echo '</section>';
		} elseif ( $d['specs'] ) {
			echo '<section class="wprt-single-facts"><h2>' . esc_html( $blocks[ $design ][0] ) . '</h2>';
			self::specs( $d['specs'], $blocks[ $design ][1] );
			echo '</section>';
		}
	}

	/* ------------------------------------------------------------------ Admin */

	public static function form( $raffle ) {
		$d = self::details( $raffle );
		?>
		<div class="postbox wpr-form-extra">
			<div class="postbox-header"><h2 class="hndle"><?php esc_html_e( 'Theme details (optional)', 'wpraffle-theme' ); ?></h2></div>
			<div class="inside">
				<input type="hidden" name="wprt_details[present]" value="1">
				<table class="form-table" role="presentation">
					<tr><th scope="row"><label for="wprt_tagline"><?php esc_html_e( 'Short line', 'wpraffle-theme' ); ?></label></th>
						<td><input type="text" class="large-text" id="wprt_tagline" name="wprt_details[tagline]" value="<?php echo esc_attr( $d['tagline'] ); ?>" placeholder="<?php esc_attr_e( 'e.g. Full service history, two keys', 'wpraffle-theme' ); ?>"></td></tr>
					<tr><th scope="row"><label for="wprt_specs"><?php esc_html_e( 'Key facts', 'wpraffle-theme' ); ?></label></th>
						<td><textarea class="large-text" rows="6" id="wprt_specs" name="wprt_details[specs]" placeholder="BHP | 480&#10;Mileage | 6,200&#10;Gearbox | Automatic"><?php echo esc_textarea( $d['specs_text'] ); ?></textarea>
						<p class="description"><?php esc_html_e( 'One per line as Name | Value. Shown as the spec strip, "what\'s in the bag" or property facts, depending on the theme.', 'wpraffle-theme' ); ?></p></td></tr>
					<tr><th scope="row"><label for="wprt_bonus"><?php esc_html_e( 'Bonus prizes', 'wpraffle-theme' ); ?></label></th>
						<td><textarea class="large-text" rows="3" id="wprt_bonus" name="wprt_details[bonus]" placeholder="<?php esc_attr_e( '£1,000 cash | Enter by 31 January', 'wpraffle-theme' ); ?>"><?php echo esc_textarea( $d['bonus_text'] ); ?></textarea>
						<p class="description"><?php esc_html_e( 'Prize | Condition, one per line, for early-bird or bonus prizes. These are shown only: you draw and award them yourself, so put the rules in the competition terms.', 'wpraffle-theme' ); ?></p></td></tr>
					<tr><th scope="row"><label for="wprt_story"><?php esc_html_e( 'Story sections', 'wpraffle-theme' ); ?></label></th>
						<td><textarea class="large-text" rows="4" id="wprt_story" name="wprt_details[story]" placeholder="<?php esc_attr_e( 'Mornings by the water | Full-width doors open on to the terrace.', 'wpraffle-theme' ); ?>"><?php echo esc_textarea( $d['story_text'] ); ?></textarea>
						<p class="description"><?php esc_html_e( 'Heading | Text, one per line. The Residence homepage pairs each with one of your extra photos.', 'wpraffle-theme' ); ?></p></td></tr>
					<tr><th scope="row"><label for="wprt_photos"><?php esc_html_e( 'More photos', 'wpraffle-theme' ); ?></label></th>
						<td><textarea class="large-text" rows="3" id="wprt_photos" name="wprt_details[photos]" placeholder="<?php esc_attr_e( 'One image address per line', 'wpraffle-theme' ); ?>"><?php echo esc_textarea( implode( "\n", $d['photos'] ) ); ?></textarea></td></tr>
					<tr><th scope="row"><label for="wprt_floorplan"><?php esc_html_e( 'Floor plan image', 'wpraffle-theme' ); ?></label></th>
						<td><input type="url" class="large-text" id="wprt_floorplan" name="wprt_details[floorplan]" value="<?php echo esc_attr( $d['floorplan'] ); ?>"></td></tr>
				</table>
			</div>
		</div>
		<?php
	}

	/** Runs inside the competition save, after its nonce and permission checks. */
	public static function save( $raffle_id ) {
		if ( empty( $_POST['wprt_details']['present'] ) || ! current_user_can( 'manage_options' ) && ! current_user_can( 'manage_woocommerce' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$raffle = wpraffle_get_raffle( $raffle_id );
		if ( ! $raffle || ! $raffle->wc_product_id ) {
			return;
		}
		update_post_meta( $raffle->wc_product_id, self::META, wp_slash( self::clean( wp_unslash( $_POST['wprt_details'] ) ) ) ); // phpcs:ignore
	}

	public static function clean( $in ) {
		$in    = is_array( $in ) ? $in : array();
		$text  = static function ( $key ) use ( $in ) {
			return isset( $in[ $key ] ) && is_scalar( $in[ $key ] ) ? (string) $in[ $key ] : '';
		};
		$specs = array();
		foreach ( preg_split( '/\r\n|\r|\n/', $text( 'specs' ) ) as $line ) {
			$parts = array_map( 'sanitize_text_field', explode( '|', $line, 2 ) );
			if ( 2 === count( $parts ) && '' !== $parts[0] && '' !== $parts[1] && count( $specs ) < 16 ) {
				$specs[] = $parts;
			}
		}
		$pairs = array();
		foreach ( array( 'bonus' => 8, 'story' => 6 ) as $key => $max ) {
			$pairs[ $key ] = array();
			foreach ( preg_split( '/\r\n|\r|\n/', $text( $key ) ) as $line ) {
				$parts = array_map( 'sanitize_text_field', explode( '|', $line, 2 ) );
				if ( 2 === count( $parts ) && '' !== $parts[0] && '' !== $parts[1] && count( $pairs[ $key ] ) < $max ) {
					$pairs[ $key ][] = $parts;
				}
			}
		}
		$photos = array_values( array_filter( array_map( static function ( $url ) {
			return esc_url_raw( trim( $url ), array( 'http', 'https' ) );
		}, preg_split( '/\r\n|\r|\n/', $text( 'photos' ) ) ) ) );

		return array(
			'tagline'   => sanitize_text_field( $text( 'tagline' ) ),
			'specs'     => $specs,
			'bonus'     => $pairs['bonus'],
			'story'     => $pairs['story'],
			'photos'    => array_slice( $photos, 0, 12 ),
			'floorplan' => esc_url_raw( trim( $text( 'floorplan' ) ), array( 'http', 'https' ) ),
		);
	}

	/* ------------------------------------------------------------------- Data */

	public static function details( $raffle ) {
		$saved = $raffle && ! empty( $raffle->wc_product_id ) ? get_post_meta( $raffle->wc_product_id, self::META, true ) : array();
		$d     = wp_parse_args( is_array( $saved ) ? $saved : array(), array( 'tagline' => '', 'specs' => array(), 'bonus' => array(), 'story' => array(), 'photos' => array(), 'floorplan' => '' ) );
		foreach ( array( 'specs', 'bonus', 'story' ) as $key ) {
			$d[ $key . '_text' ] = implode( "\n", array_map( static function ( $s ) {
				return $s[0] . ' | ' . $s[1];
			}, $d[ $key ] ) );
		}
		return $d;
	}

	/** Open competitions, soonest draw first. */
	public static function open_raffles( $limit = 12 ) {
		global $wpdb;
		if ( ! wpraffle_theme_has_plugin() ) {
			return array();
		}
		$now = current_time( 'mysql' );
		return $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$wpdb->prefix}raffles
				 WHERE status = 'active' AND draw_date > %s AND sold_tickets < total_tickets AND (start_date IS NULL OR start_date <= %s)
				 ORDER BY draw_date ASC, id ASC LIMIT %d",
				$now,
				$now,
				$limit
			)
		);
	}

	/** Recent winners; names follow the plugin's publish-full-name setting. */
	public static function winners( $limit = 3 ) {
		if ( ! class_exists( 'Raffle_Winners_Gallery' ) ) {
			return array();
		}
		$out = array();
		foreach ( Raffle_Winners_Gallery::query( $limit, 1 )['rows'] as $w ) {
			$name  = Raffle_Public::winner_display_name( $w->featured_name ? $w->featured_name : (string) $w->buyer_name );
			$out[] = array(
				'name'   => $name ? $name : __( 'Winner', 'wpraffle-theme' ),
				'prize'  => $w->prize,
				'ticket' => Raffle_Tickets::format_ticket_number( $w->ticket_number, $w->total_tickets ),
				'video'  => $w->draw_video_url,
			);
		}
		return $out;
	}

	/** Instant win prizes of one competition: name => [ left, total ]. */
	public static function instant_wins( $raffle_id ) {
		$out = array();
		if ( ! class_exists( 'Raffle_Instant_Wins' ) ) {
			return $out;
		}
		foreach ( Raffle_Instant_Wins::get_instant_wins( $raffle_id ) as $w ) {
			if ( ! isset( $out[ $w->prize_name ] ) ) {
				$out[ $w->prize_name ] = array( 'left' => 0, 'total' => 0 );
			}
			++$out[ $w->prize_name ]['total'];
			$out[ $w->prize_name ]['left'] += 'won' === $w->status ? 0 : 1;
		}
		return $out;
	}

	public static function url( $raffle ) {
		return $raffle->wc_product_id ? get_permalink( $raffle->wc_product_id ) : wpraffle_theme_competitions_url();
	}

	public static function percent( $raffle ) {
		return $raffle->total_tickets > 0 ? min( 100, (int) floor( $raffle->sold_tickets / $raffle->total_tickets * 100 ) ) : 0;
	}

	public static function draw_time( $raffle, $format = 'D j M, g:ia' ) {
		$d = new DateTimeImmutable( $raffle->draw_date, wp_timezone() );
		return wp_date( $format, $d->getTimestamp() );
	}

	public static function cash( $raffle ) {
		return ! empty( $raffle->enable_cash_alternative ) ? wpr_price( $raffle->cash_alternative_amount ) : '';
	}

	/** Category names of a competition's product, for chips and tabs. */
	public static function categories( $raffle ) {
		$terms = $raffle->wc_product_id ? get_the_terms( $raffle->wc_product_id, 'product_cat' ) : false;
		$out   = array();
		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			if ( 'uncategorized' !== $term->slug ) {
				$out[ $term->slug ] = $term->name;
			}
		}
		return $out;
	}

	/* ----------------------------------------------------------------- Blocks */

	public static function countdown( $raffle, $extra = '' ) {
		wp_enqueue_script( 'raffle-shop-countdown', RAFFLE_SYSTEM_URL . 'assets/js/shop-countdown.js', array( 'jquery' ), RAFFLE_SYSTEM_VERSION, true );
		$iso = ( new DateTimeImmutable( $raffle->draw_date, wp_timezone() ) )->format( DATE_ATOM );
		echo '<div class="rc-card__countdown wprt-countdown ' . esc_attr( $extra ) . '" data-draw-date="' . esc_attr( $iso ) . '">';
		foreach ( array( 'days' => __( 'Days', 'wpraffle-theme' ), 'hours' => __( 'Hrs', 'wpraffle-theme' ), 'mins' => __( 'Mins', 'wpraffle-theme' ), 'secs' => __( 'Secs', 'wpraffle-theme' ) ) as $unit => $label ) {
			echo '<div class="rc-card__cd-unit"><span class="rc-card__cd-num rc-cd-' . esc_attr( $unit ) . '">0</span><span class="rc-card__cd-label">' . esc_html( $label ) . '</span></div>';
		}
		echo '</div>';
	}

	public static function progress( $raffle ) {
		$p = self::percent( $raffle );
		echo '<div class="wprt-bar" role="progressbar" aria-label="' . esc_attr__( 'Tickets sold', 'wpraffle-theme' ) . '" aria-valuemin="0" aria-valuemax="100" aria-valuenow="' . esc_attr( $p ) . '"><span style="width:' . esc_attr( $p ) . '%"></span></div>';
	}

	public static function image( $raffle, $eager = false ) {
		if ( $raffle->prize_image ) {
			echo '<img src="' . esc_url( $raffle->prize_image ) . '" alt="" ' . ( $eager ? 'fetchpriority="high"' : 'loading="lazy"' ) . '>';
		}
	}

	/** Key facts as a definition list; $class picks the look. */
	public static function specs( $specs, $class, $limit = 16 ) {
		if ( ! $specs ) {
			return;
		}
		echo '<dl class="' . esc_attr( $class ) . '">';
		foreach ( array_slice( $specs, 0, $limit ) as $s ) {
			echo '<div><dt>' . esc_html( $s[0] ) . '</dt><dd>' . esc_html( $s[1] ) . '</dd></div>';
		}
		echo '</dl>';
	}

	/** Category filter buttons; only shown when there are at least two. */
	public static function filters( $raffles ) {
		$cats = array();
		foreach ( $raffles as $r ) {
			$cats += self::categories( $r );
		}
		if ( count( $cats ) < 2 ) {
			return;
		}
		echo '<div class="wprt-filters" role="group" aria-label="' . esc_attr__( 'Filter competitions', 'wpraffle-theme' ) . '"><button type="button" aria-pressed="true" data-wprt-filter="">' . esc_html__( 'All', 'wpraffle-theme' ) . '</button>';
		foreach ( $cats as $slug => $name ) {
			echo '<button type="button" aria-pressed="false" data-wprt-filter="' . esc_attr( $slug ) . '">' . esc_html( $name ) . '</button>';
		}
		echo '</div>';
	}

	public static function how_steps() {
		$s = WPRaffle_Theme_Settings::instance()->get_settings();
		return array(
			$s['hiw_step1_title'] ? $s['hiw_step1_title'] : __( 'Pick a competition', 'wpraffle-theme' ),
			$s['hiw_step2_title'] ? $s['hiw_step2_title'] : __( 'Answer the question, or post free', 'wpraffle-theme' ),
			$s['hiw_step3_title'] ? $s['hiw_step3_title'] : __( 'Watch the draw and check it', 'wpraffle-theme' ),
		);
	}

	/** Tour / Photos / Floor plan / Rules, built from what the owner has added. */
	public static function property_tabs( $raffle ) {
		$d     = self::details( $raffle );
		$panes = array();
		if ( ! empty( $raffle->description ) ) {
			$panes['tour'] = array( __( 'Tour', 'wpraffle-theme' ), '<div class="wprt-story">' . wp_kses_post( wpautop( $raffle->description ) ) . '</div>' );
		}
		if ( $d['photos'] ) {
			$html = '<div class="wprt-photos">';
			foreach ( $d['photos'] as $url ) {
				$html .= '<a href="' . esc_url( $url ) . '" data-fancybox="wprt-property"><img src="' . esc_url( $url ) . '" alt="" loading="lazy"></a>';
			}
			$panes['photos'] = array( __( 'Photos', 'wpraffle-theme' ), $html . '</div>' );
		}
		if ( $d['floorplan'] ) {
			$panes['plan'] = array( __( 'Floor plan', 'wpraffle-theme' ), '<img class="wprt-plan" src="' . esc_url( $d['floorplan'] ) . '" alt="' . esc_attr__( 'Floor plan', 'wpraffle-theme' ) . '" loading="lazy">' );
		}
		$rules = '<p>' . esc_html__( 'No purchase necessary: a free postal entry route is available for every draw.', 'wpraffle-theme' ) . '</p>';
		if ( ! empty( $raffle->postal_instructions ) ) {
			$rules .= wp_kses_post( wpautop( $raffle->postal_instructions ) );
		}
		$panes['rules'] = array( __( 'Rules', 'wpraffle-theme' ), $rules );

		$first = key( $panes );
		echo '<div class="wprt-tabs" data-wprt-tabs><div class="wprt-tabs__list" role="tablist">';
		foreach ( $panes as $key => $pane ) {
			printf( '<button type="button" role="tab" id="wprt-tab-%1$s" aria-controls="wprt-pane-%1$s" aria-selected="%2$s">%3$s</button>', esc_attr( $key ), $key === $first ? 'true' : 'false', esc_html( $pane[0] ) );
		}
		echo '</div>';
		foreach ( $panes as $key => $pane ) {
			printf( '<div role="tabpanel" id="wprt-pane-%1$s" aria-labelledby="wprt-tab-%1$s"%2$s>%3$s</div>', esc_attr( $key ), $key === $first ? '' : ' hidden', $pane[1] ); // phpcs:ignore -- escaped above.
		}
		echo '</div>';
	}
}
WPRaffle_Theme_Design_Content::init();
