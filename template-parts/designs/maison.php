<?php
/**
 * Maison layout. Called once per part: hero, active (the list) or winners.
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
	<section class="wprt-ms-hero" aria-labelledby="wprt-ms-title">
		<div class="wprt-ms-hero__media"><?php $c::image( $lead, true ); ?></div>
		<div class="wprt-ms-hero__text">
			<p class="wprt-ms-kicker"><?php echo esc_html( sprintf( /* translators: 1: competition number, 2: draw date. */ __( 'Draw No. %1$d · %2$s', 'wpraffle-theme' ), $lead->id, $c::draw_time( $lead, 'j F' ) ) ); ?></p>
			<h1 id="wprt-ms-title"><?php echo esc_html( $lead->title ); ?></h1>
			<?php if ( $d['tagline'] ) : ?><p class="wprt-ms-ref"><?php echo esc_html( $d['tagline'] ); ?></p><?php endif; ?>
			<a class="wprt-cta" href="<?php echo esc_url( $c::url( $lead ) ); ?>"><?php /* translators: %s: price. */ echo esc_html( sprintf( __( 'Enter · %s', 'wpraffle-theme' ), wpr_price( $lead->ticket_price ) ) ); ?></a>
		</div>
	</section>
<?php elseif ( 'active' === $part ) : ?>
	<section id="active" class="container wprt-block">
		<h2 class="wprt-ms-head"><?php esc_html_e( 'The collection', 'wpraffle-theme' ); ?></h2>
		<?php foreach ( $comps as $r ) : $d = $c::details( $r ); ?>
			<a class="wprt-ms-item" href="<?php echo esc_url( $c::url( $r ) ); ?>">
				<span class="wprt-ms-item__media"><?php $c::image( $r ); ?></span>
				<span class="wprt-ms-item__body">
					<strong><?php echo esc_html( $r->title ); ?></strong>
					<?php if ( $d['tagline'] ) : ?><span><?php echo esc_html( $d['tagline'] ); ?></span><?php endif; ?>
					<?php $c::progress( $r ); ?>
					<span class="wprt-ms-item__foot"><em><?php echo esc_html( wpr_price( $r->ticket_price ) ); ?></em><span><?php /* translators: %s: tickets left. */ echo esc_html( sprintf( __( '%s remaining', 'wpraffle-theme' ), number_format_i18n( max( 0, $r->total_tickets - $r->sold_tickets ) ) ) ); ?></span></span>
					<i><?php esc_html_e( 'View', 'wpraffle-theme' ); ?></i>
				</span>
			</a>
		<?php endforeach; ?>
		<p class="wprt-more"><a href="<?php echo esc_url( wpraffle_theme_competitions_url() ); ?>"><?php esc_html_e( 'View all', 'wpraffle-theme' ); ?></a></p>
	</section>
<?php elseif ( 'winners' === $part ) :
	foreach ( $c::winners( 1 ) as $w ) : ?>
		<section id="winners" class="container wprt-block wprt-ms-winner">
			<p class="wprt-ms-kicker"><?php esc_html_e( 'Most recent recipient', 'wpraffle-theme' ); ?></p>
			<h2><?php echo esc_html( $w['name'] ); ?></h2>
			<p><?php /* translators: 1: prize, 2: ticket. */ echo esc_html( sprintf( __( '%1$s · ticket %2$s', 'wpraffle-theme' ), $w['prize'], $w['ticket'] ) ); ?></p>
			<p><a href="<?php echo esc_url( wpraffle_theme_winners_url() ); ?>"><?php esc_html_e( 'All winners', 'wpraffle-theme' ); ?></a></p>
		</section>
	<?php endforeach;
endif;
