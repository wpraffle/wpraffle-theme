<?php
/**
 * Jackpot layout. Called once per part: hero, active (the list) or winners.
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
	<p class="wprt-jp-strip"><?php /* translators: %s: draw time. */ echo esc_html( sprintf( __( 'Next draw · %s · Free postal entry', 'wpraffle-theme' ), $c::draw_time( $lead, 'l g:ia' ) ) ); ?></p>
	<?php get_template_part( 'template-parts/hero-showcase' ); ?>
<?php elseif ( 'active' === $part ) : ?>
	<section id="active" class="container wprt-block" data-wprt-list>
		<?php $c::filters( $comps ); ?>
		<h2 class="wprt-h"><?php esc_html_e( 'Drawn next', 'wpraffle-theme' ); ?></h2>
		<div class="wprt-jp-grid">
			<?php foreach ( $comps as $r ) : ?>
				<a class="wprt-jp-card" href="<?php echo esc_url( $c::url( $r ) ); ?>" data-cats="<?php echo esc_attr( implode( ' ', array_keys( $c::categories( $r ) ) ) ); ?>">
					<span class="wprt-jp-card__media"><?php $c::image( $r ); ?><b><?php echo esc_html( $c::draw_time( $r, 'D g:ia' ) ); ?></b></span>
					<span class="wprt-jp-card__body">
						<strong><?php echo esc_html( $r->title ); ?></strong>
						<em><?php echo esc_html( wpr_price( $r->ticket_price ) ); ?></em>
						<?php $c::progress( $r ); ?>
						<small><?php /* translators: %d: percent sold. */ echo esc_html( sprintf( __( '%d%% sold', 'wpraffle-theme' ), $c::percent( $r ) ) ); ?></small>
						<i><?php esc_html_e( 'Enter', 'wpraffle-theme' ); ?></i>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
		<?php if ( ! $comps ) : ?><p><?php esc_html_e( 'New competitions are on the way.', 'wpraffle-theme' ); ?></p><?php endif; ?>
		<p class="wprt-more"><a href="<?php echo esc_url( wpraffle_theme_competitions_url() ); ?>"><?php esc_html_e( 'All competitions', 'wpraffle-theme' ); ?></a></p>
	</section>
	<section class="container wprt-block">
		<h2 class="wprt-h"><?php esc_html_e( 'How it works', 'wpraffle-theme' ); ?></h2>
		<ol class="wprt-jp-steps"><?php foreach ( $c::how_steps() as $step ) : ?><li><?php echo esc_html( $step ); ?></li><?php endforeach; ?></ol>
	</section>
<?php elseif ( 'winners' === $part ) :
	$winners = $c::winners( 4 );
	if ( $winners ) : ?>
		<section id="winners" class="container wprt-block">
			<div class="wprt-jp-won">
				<h2><?php esc_html_e( 'Just won', 'wpraffle-theme' ); ?></h2>
				<ul><?php foreach ( $winners as $w ) : ?><li><span><?php echo esc_html( $w['name'] ); ?></span><strong><?php echo esc_html( $w['prize'] ); ?></strong></li><?php endforeach; ?></ul>
				<a href="<?php echo esc_url( wpraffle_theme_winners_url() ); ?>"><?php esc_html_e( 'See all winners', 'wpraffle-theme' ); ?></a>
			</div>
		</section>
	<?php endif;
endif;
