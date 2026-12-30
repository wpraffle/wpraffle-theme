<?php
/**
 * Residence layout. Called once per part: hero, active (the list) or winners.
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
	<section class="wprt-rs-hero" aria-labelledby="wprt-rs-title">
		<div class="wprt-rs-hero__media"><?php $c::image( $lead, true ); ?><?php if ( $d['tagline'] ) : ?><p><?php echo esc_html( $d['tagline'] ); ?></p><?php endif; ?></div>
		<div class="wprt-rs-hero__text">
			<h1 id="wprt-rs-title"><?php echo esc_html( $lead->title ); ?></h1>
			<?php if ( $c::cash( $lead ) ) : ?><p class="wprt-rs-cash"><?php /* translators: %s: amount. */ echo esc_html( sprintf( __( 'or take %s in cash', 'wpraffle-theme' ), $c::cash( $lead ) ) ); ?></p><?php endif; ?>
			<a class="wprt-cta" href="<?php echo esc_url( $c::url( $lead ) ); ?>"><?php /* translators: %s: price. */ echo esc_html( sprintf( __( 'Enter from %s', 'wpraffle-theme' ), wpr_price( $lead->ticket_price ) ) ); ?></a>
			<p><?php /* translators: %s: closing date. */ echo esc_html( sprintf( __( 'Closes %s · free postal entry available', 'wpraffle-theme' ), $c::draw_time( $lead, 'j F' ) ) ); ?></p>
		</div>
	</section>
	<div class="container wprt-block">
		<?php $c::property_tabs( $lead ); ?>
		<?php $c::specs( $d['specs'], 'wprt-rs-tiles', 4 ); ?>
		<?php foreach ( $d['story'] as $i => $s ) : ?>
			<div class="wprt-rs-story">
				<?php if ( isset( $d['photos'][ $i ] ) ) : ?><img src="<?php echo esc_url( $d['photos'][ $i ] ); ?>" alt="" loading="lazy"><?php endif; ?>
				<div><h2><?php echo esc_html( $s[0] ); ?></h2><p><?php echo esc_html( $s[1] ); ?></p></div>
			</div>
		<?php endforeach; ?>
		<?php $c::bonus( $lead ); ?>
		<?php $prizes = $c::instant_wins( $lead->id ); if ( $prizes ) : ?>
			<h2 class="wprt-h"><?php esc_html_e( 'More to win in this draw', 'wpraffle-theme' ); ?></h2>
			<ul class="wprt-rs-prizes"><?php foreach ( $prizes as $name => $n ) : ?><li><strong><?php echo esc_html( $name ); ?></strong><span><?php /* translators: %d: prizes left. */ echo esc_html( sprintf( __( '%d left · instant win', 'wpraffle-theme' ), $n['left'] ) ); ?></span></li><?php endforeach; ?></ul>
		<?php endif; ?>
	</div>
<?php elseif ( 'active' === $part ) :
	$others = array_filter( $comps, static function ( $r ) use ( $lead ) { return ! $lead || (int) $r->id !== (int) $lead->id; } );
	if ( $others ) : ?>
		<section id="active" class="container wprt-block">
			<h2 class="wprt-h"><?php esc_html_e( 'Also open', 'wpraffle-theme' ); ?></h2>
			<div class="wprt-rs-list">
				<?php foreach ( $others as $r ) : ?>
					<a class="wprt-rs-item" href="<?php echo esc_url( $c::url( $r ) ); ?>">
						<span class="wprt-rs-item__media"><?php $c::image( $r ); ?></span>
						<span><strong><?php echo esc_html( $r->title ); ?></strong><small><?php echo esc_html( wpr_price( $r->ticket_price ) . ' · ' . $c::draw_time( $r, 'j M' ) ); ?></small><?php $c::progress( $r ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif;
elseif ( 'winners' === $part ) :
	$winners = $c::winners( 3 );
	if ( $winners ) : ?>
		<section id="winners" class="container wprt-block">
			<h2 class="wprt-h"><?php esc_html_e( 'Previous winners', 'wpraffle-theme' ); ?></h2>
			<ul class="wprt-rs-prizes"><?php foreach ( $winners as $w ) : ?><li><strong><?php echo esc_html( $w['name'] ); ?></strong><span><?php echo esc_html( $w['prize'] ); ?></span></li><?php endforeach; ?></ul>
		</section>
	<?php endif;
endif;
