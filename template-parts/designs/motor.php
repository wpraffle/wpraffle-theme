<?php
/**
 * Motor layout. Called once per part: hero, active (the list) or winners.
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
	<section class="wprt-mo-hero" aria-labelledby="wprt-mo-title">
		<div class="wprt-mo-hero__media"><?php $c::image( $lead, true ); ?>
			<div class="wprt-mo-hero__text container">
				<p class="wprt-tag"><?php /* translators: %s: draw time. */ echo esc_html( sprintf( __( 'Ends %s', 'wpraffle-theme' ), $c::draw_time( $lead, 'l g:ia' ) ) ); ?></p>
				<h1 id="wprt-mo-title"><?php echo esc_html( $lead->title ); ?></h1>
				<?php if ( $c::cash( $lead ) ) : ?><p class="wprt-mo-cash"><?php /* translators: %s: amount. */ echo esc_html( sprintf( __( 'or %s cash', 'wpraffle-theme' ), $c::cash( $lead ) ) ); ?></p><?php endif; ?>
			</div>
		</div>
		<div class="container">
			<?php $c::specs( $d['specs'], 'wprt-mo-strip', 4 ); ?>
			<div class="wprt-mo-bar">
				<?php $c::countdown( $lead ); ?>
				<a class="wprt-cta" href="<?php echo esc_url( $c::url( $lead ) ); ?>"><?php /* translators: %s: price. */ echo esc_html( sprintf( __( 'Enter from %s', 'wpraffle-theme' ), wpr_price( $lead->ticket_price ) ) ); ?></a>
			</div>
		</div>
	</section>
<?php elseif ( 'active' === $part ) : ?>
	<section id="active" class="container wprt-block" data-wprt-list>
		<h2 class="wprt-h"><?php esc_html_e( 'On the forecourt', 'wpraffle-theme' ); ?></h2>
		<?php $c::filters( $comps ); ?>
		<div class="wprt-mo-rows">
			<?php foreach ( $comps as $r ) : $d = $c::details( $r ); ?>
				<a class="wprt-mo-row" href="<?php echo esc_url( $c::url( $r ) ); ?>" data-cats="<?php echo esc_attr( implode( ' ', array_keys( $c::categories( $r ) ) ) ); ?>">
					<span class="wprt-mo-row__media"><?php $c::image( $r ); ?></span>
					<span class="wprt-mo-row__body">
						<strong><?php echo esc_html( $r->title ); ?></strong>
						<span><?php echo esc_html( implode( ' · ', array_filter( array( $d['tagline'], /* translators: %s: draw day. */ sprintf( __( 'Draw %s', 'wpraffle-theme' ), $c::draw_time( $r, 'D j M' ) ) ) ) ) ); ?></span>
						<?php $c::progress( $r ); ?>
						<span class="wprt-mo-row__foot"><em><?php echo esc_html( wpr_price( $r->ticket_price ) ); ?> <small><?php /* translators: %d: percent sold. */ echo esc_html( sprintf( __( 'per entry · %d%% sold', 'wpraffle-theme' ), $c::percent( $r ) ) ); ?></small></em><i><?php esc_html_e( 'Enter', 'wpraffle-theme' ); ?></i></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
		<p class="wprt-more"><a href="<?php echo esc_url( wpraffle_theme_competitions_url() ); ?>"><?php esc_html_e( 'All competitions', 'wpraffle-theme' ); ?></a></p>
	</section>
<?php elseif ( 'winners' === $part ) :
	foreach ( $c::winners( 1 ) as $w ) : ?>
		<section id="winners" class="container wprt-block">
			<div class="wprt-mo-handed">
				<h2><?php esc_html_e( 'Handed over', 'wpraffle-theme' ); ?></h2>
				<p><?php /* translators: 1: winner, 2: prize, 3: ticket. */ echo esc_html( sprintf( __( '%1$s · %2$s · Ticket %3$s', 'wpraffle-theme' ), $w['name'], $w['prize'], $w['ticket'] ) ); ?></p>
				<?php if ( $w['video'] ) : ?><a href="<?php echo esc_url( $w['video'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Watch the draw', 'wpraffle-theme' ); ?></a> · <?php endif; ?>
				<a href="<?php echo esc_url( wpraffle_theme_winners_url() ); ?>"><?php esc_html_e( 'All winners', 'wpraffle-theme' ); ?></a>
			</div>
		</section>
	<?php endforeach;
endif;
