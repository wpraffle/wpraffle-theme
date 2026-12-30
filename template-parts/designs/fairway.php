<?php
/**
 * Fairway layout. Called once per part: hero, active (the list) or winners.
 *
 * @package WPRaffle_Theme
 * @since   1.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$c     = 'WPRaffle_Theme_Design_Content';
$part  = $args['part'];
$lead  = WPRaffle_Theme_Designs::hero_raffle();
$comps = 'active' === $part ? $c::open_raffles() : array();

if ( 'hero' === $part && $lead ) :
	$d = $c::details( $lead ); ?>
	<section class="wprt-fw-hero" aria-labelledby="wprt-fw-title">
		<div class="wprt-fw-hero__media"><?php $c::image( $lead, true ); ?></div>
		<div class="wprt-fw-hero__panel">
			<p class="wprt-fw-kicker"><?php esc_html_e( "This week's major", 'wpraffle-theme' ); ?></p>
			<h1 id="wprt-fw-title"><?php echo esc_html( $lead->title ); ?></h1>
			<?php if ( $d['tagline'] ) : ?><p><?php echo esc_html( $d['tagline'] ); ?></p><?php endif; ?>
			<?php if ( $c::cash( $lead ) ) : ?><p><strong><?php /* translators: %s: amount. */ echo esc_html( sprintf( __( 'Or %s cash', 'wpraffle-theme' ), $c::cash( $lead ) ) ); ?></strong></p><?php endif; ?>
			<a class="wprt-cta" href="<?php echo esc_url( $c::url( $lead ) ); ?>"><?php /* translators: %s: price. */ echo esc_html( sprintf( __( 'Enter · %s', 'wpraffle-theme' ), wpr_price( $lead->ticket_price ) ) ); ?></a>
		</div>
	</section>
<?php elseif ( 'active' === $part ) : ?>
	<section id="active" class="container wprt-block" data-wprt-list>
		<?php $c::filters( $comps ); ?>
		<h2 class="wprt-fw-rule"><?php esc_html_e( 'Drawing soon', 'wpraffle-theme' ); ?></h2>
		<div class="wprt-fw-grid">
			<?php foreach ( $comps as $r ) : ?>
				<a class="wprt-fw-card" href="<?php echo esc_url( $c::url( $r ) ); ?>" data-cats="<?php echo esc_attr( implode( ' ', array_keys( $c::categories( $r ) ) ) ); ?>">
					<span class="wprt-fw-card__media"><?php $c::image( $r ); ?><b><?php echo esc_html( $c::draw_time( $r, 'l' ) ); ?></b></span>
					<strong><?php echo esc_html( $r->title ); ?></strong>
					<em><?php echo esc_html( wpr_price( $r->ticket_price ) ); ?></em>
					<?php $c::progress( $r ); ?>
					<small><?php /* translators: %d: percent. */ echo esc_html( sprintf( __( '%d%% sold', 'wpraffle-theme' ), $c::percent( $r ) ) ); ?></small>
					<i><?php esc_html_e( 'Enter now', 'wpraffle-theme' ); ?></i>
				</a>
			<?php endforeach; ?>
		</div>
		<p class="wprt-more"><a href="<?php echo esc_url( wpraffle_theme_competitions_url() ); ?>"><?php esc_html_e( 'All competitions', 'wpraffle-theme' ); ?></a></p>
	</section>
<?php elseif ( 'winners' === $part ) :
	$winners = $c::winners( 5 );
	if ( $winners ) : ?>
		<section id="winners" class="container wprt-block">
			<h2 class="wprt-fw-rule"><?php esc_html_e( 'Recent winners', 'wpraffle-theme' ); ?></h2>
			<div class="wprt-fw-winners">
				<ul>
					<?php foreach ( $winners as $w ) : ?>
						<li>
							<span class="wprt-fw-initials" aria-hidden="true"><?php echo esc_html( strtoupper( implode( '', array_map( static function ( $p ) { return function_exists( 'mb_substr' ) ? mb_substr( $p, 0, 1 ) : substr( $p, 0, 1 ); }, array_slice( preg_split( '/\s+/', trim( $w['name'] ) ), 0, 2 ) ) ) ) ); ?></span>
							<span><strong><?php echo esc_html( $w['name'] ); ?></strong><?php /* translators: 1: prize, 2: ticket. */ echo esc_html( sprintf( __( '%1$s · ticket %2$s', 'wpraffle-theme' ), $w['prize'], $w['ticket'] ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<a href="<?php echo esc_url( wpraffle_theme_winners_url() ); ?>"><?php esc_html_e( 'See all winners', 'wpraffle-theme' ); ?></a>
			</div>
		</section>
	<?php endif;
endif;
