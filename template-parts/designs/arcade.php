<?php
/**
 * Arcade layout. Called once per part: hero, active (the list) or winners.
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

if ( 'hero' === $part && $lead ) : ?>
	<p class="wprt-ar-ticker"><?php /* translators: %s: draw time. */ echo esc_html( sprintf( __( '★ Next draw %s ★ Free entry route ★', 'wpraffle-theme' ), $c::draw_time( $lead, 'D g:ia' ) ) ); ?></p>
	<section class="container wprt-ar-hero" aria-labelledby="wprt-ar-title">
		<div class="wprt-ar-cabinet">
			<div class="wprt-ar-screen"><?php $c::image( $lead, true ); ?></div>
			<div class="wprt-ar-panel">
				<h1 id="wprt-ar-title"><?php echo esc_html( $lead->title ); ?></h1>
				<?php if ( $c::cash( $lead ) ) : ?><p><?php /* translators: %s: amount. */ echo esc_html( sprintf( __( 'or %s', 'wpraffle-theme' ), $c::cash( $lead ) ) ); ?></p><?php endif; ?>
				<a class="wprt-cta" href="<?php echo esc_url( $c::url( $lead ) ); ?>"><?php /* translators: %s: price. */ echo esc_html( sprintf( __( 'Press start · %s', 'wpraffle-theme' ), wpr_price( $lead->ticket_price ) ) ); ?></a>
			</div>
		</div>
		<div class="wprt-ar-live">
			<span class="wprt-ar-dot" aria-hidden="true"></span>
			<div><b><?php esc_html_e( 'Next draw', 'wpraffle-theme' ); ?></b><span><?php echo esc_html( $c::draw_time( $lead ) ); ?></span></div>
			<?php $c::countdown( $lead ); ?>
			<?php if ( ! empty( $lead->live_draw_url ) ) : ?><a href="<?php echo esc_url( $lead->live_draw_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Watch', 'wpraffle-theme' ); ?></a><?php endif; ?>
		</div>
	</section>
<?php elseif ( 'active' === $part ) : ?>
	<section id="active" class="container wprt-block" data-wprt-list>
		<h2 class="wprt-h">&gt; <?php esc_html_e( 'All drops', 'wpraffle-theme' ); ?></h2>
		<?php $c::filters( $comps ); ?>
		<div class="wprt-ar-grid">
			<?php foreach ( $comps as $r ) :
				$p   = $c::percent( $r );
				$new = ! empty( $r->created_at ) && strtotime( $r->created_at ) > strtotime( current_time( 'mysql' ) ) - WEEK_IN_SECONDS;
				$tag = $p >= 90 ? __( 'Last', 'wpraffle-theme' ) : ( $p >= 70 ? __( 'Hot', 'wpraffle-theme' ) : ( $new ? __( 'New', 'wpraffle-theme' ) : '' ) ); ?>
				<a class="wprt-ar-card" href="<?php echo esc_url( $c::url( $r ) ); ?>" data-cats="<?php echo esc_attr( implode( ' ', array_keys( $c::categories( $r ) ) ) ); ?>">
					<span class="wprt-ar-card__media"><?php $c::image( $r ); ?><?php if ( $tag ) : ?><b><?php echo esc_html( $tag ); ?></b><?php endif; ?></span>
					<strong><?php echo esc_html( $r->title ); ?></strong>
					<em><?php echo esc_html( wpr_price( $r->ticket_price ) ); ?></em>
					<?php $c::progress( $r ); ?>
					<span class="wprt-ar-card__foot"><span><?php /* translators: %d: percent. */ echo esc_html( sprintf( __( '%d%% sold', 'wpraffle-theme' ), $p ) ); ?></span><i><?php esc_html_e( 'Play', 'wpraffle-theme' ); ?></i></span>
				</a>
			<?php endforeach; ?>
		</div>
		<p class="wprt-more"><a href="<?php echo esc_url( wpraffle_theme_competitions_url() ); ?>"><?php esc_html_e( 'All competitions', 'wpraffle-theme' ); ?></a></p>
	</section>
	<section class="container wprt-block wprt-ar-two">
		<div class="wprt-ar-box">
			<h2><?php esc_html_e( 'How to play', 'wpraffle-theme' ); ?></h2>
			<ol><?php foreach ( $c::how_steps() as $step ) : ?><li><?php echo esc_html( $step ); ?></li><?php endforeach; ?></ol>
		</div>
		<?php $loot = $lead ? $c::instant_wins( $lead->id ) : array(); if ( $loot ) : ?>
			<div class="wprt-ar-box">
				<h2><?php esc_html_e( 'Instant loot', 'wpraffle-theme' ); ?></h2>
				<ul><?php foreach ( $loot as $name => $n ) : ?><li><span><?php echo esc_html( $name ); ?></span><b><?php echo esc_html( $n['left'] ? /* translators: %d: left. */ sprintf( __( '%d left', 'wpraffle-theme' ), $n['left'] ) : __( 'All won', 'wpraffle-theme' ) ); ?></b></li><?php endforeach; ?></ul>
			</div>
		<?php endif; ?>
	</section>
<?php elseif ( 'winners' === $part ) :
	$winners = $c::winners( 5 );
	if ( $winners ) : ?>
		<section id="winners" class="container wprt-block">
			<div class="wprt-ar-box"><h2><?php esc_html_e( 'High scores', 'wpraffle-theme' ); ?></h2>
				<ol><?php foreach ( $winners as $w ) : ?><li><span><?php echo esc_html( $w['name'] ); ?></span> <b><?php echo esc_html( $w['prize'] ); ?></b></li><?php endforeach; ?></ol></div>
		</section>
	<?php endif;
endif;
