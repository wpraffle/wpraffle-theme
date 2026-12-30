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
	<section class="container wprt-fw-hero" aria-labelledby="wprt-fw-title">
		<p class="wprt-fw-kicker"><?php esc_html_e( 'This week at the clubhouse', 'wpraffle-theme' ); ?></p>
		<h1 id="wprt-fw-title" class="wprt-fw-rule"><?php echo esc_html( $lead->title ); ?></h1>
		<div class="wprt-fw-hero__grid<?php echo $d['specs'] ? '' : ' is-single'; ?>">
			<div class="wprt-fw-hero__media"><?php $c::image( $lead, true ); ?></div>
			<?php if ( $d['specs'] ) : ?>
				<div class="wprt-fw-bag"><h2><?php esc_html_e( "What's in the bag", 'wpraffle-theme' ); ?></h2><?php $c::specs( $d['specs'], 'wprt-checklist', 7 ); ?></div>
			<?php endif; ?>
		</div>
		<p class="wprt-fw-price"><?php echo esc_html( $c::cash( $lead ) ? /* translators: 1: price, 2: cash. */ sprintf( __( '%1$s a ticket · or %2$s cash', 'wpraffle-theme' ), wpr_price( $lead->ticket_price ), $c::cash( $lead ) ) : /* translators: %s: price. */ sprintf( __( '%s a ticket', 'wpraffle-theme' ), wpr_price( $lead->ticket_price ) ) ); ?></p>
		<?php $c::countdown( $lead ); ?>
		<a class="wprt-cta" href="<?php echo esc_url( $c::url( $lead ) ); ?>"><?php esc_html_e( 'Enter the draw', 'wpraffle-theme' ); ?></a>
	</section>
<?php elseif ( 'active' === $part ) : ?>
	<section id="active" class="container wprt-block" data-wprt-list>
		<h2 class="wprt-fw-rule"><?php esc_html_e( 'On the tee', 'wpraffle-theme' ); ?></h2>
		<?php $c::filters( $comps ); ?>
		<div class="wprt-fw-grid">
			<?php foreach ( $comps as $r ) : ?>
				<a class="wprt-fw-card" href="<?php echo esc_url( $c::url( $r ) ); ?>" data-cats="<?php echo esc_attr( implode( ' ', array_keys( $c::categories( $r ) ) ) ); ?>">
					<span class="wprt-fw-card__media"><?php $c::image( $r ); ?></span>
					<strong><?php echo esc_html( $r->title ); ?></strong>
					<span><?php echo esc_html( $c::draw_time( $r, 'l j M' ) ); ?></span>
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
			<h2 class="wprt-fw-rule"><?php esc_html_e( 'Honours board', 'wpraffle-theme' ); ?></h2>
			<table class="wprt-fw-board"><thead><tr><th scope="col"><?php esc_html_e( 'Winner', 'wpraffle-theme' ); ?></th><th scope="col"><?php esc_html_e( 'Prize', 'wpraffle-theme' ); ?></th><th scope="col"><?php esc_html_e( 'Ticket', 'wpraffle-theme' ); ?></th></tr></thead><tbody>
				<?php foreach ( $winners as $w ) : ?><tr><td><?php echo esc_html( $w['name'] ); ?></td><td><?php echo esc_html( $w['prize'] ); ?></td><td><?php echo esc_html( $w['ticket'] ); ?></td></tr><?php endforeach; ?>
			</tbody></table>
		</section>
	<?php endif;
endif;
