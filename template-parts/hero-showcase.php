<?php
/**
 * Homepage hero for the full designs: the next competition to draw.
 *
 * @package WPRaffle_Theme
 * @since   1.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$raffle = WPRaffle_Theme_Designs::hero_raffle();
if ( ! $raffle ) {
	return;
}

$link      = $raffle->wc_product_id ? get_permalink( $raffle->wc_product_id ) : wpraffle_theme_competitions_url();
$progress  = $raffle->total_tickets > 0 ? min( 100, (int) round( $raffle->sold_tickets / $raffle->total_tickets * 100 ) ) : 0;
$draw      = new DateTimeImmutable( $raffle->draw_date, wp_timezone() );
$instant   = function_exists( 'wpraffle_batch_instant_win_counts' ) ? wpraffle_batch_instant_win_counts( array( $raffle->id ) ) : array();
$instant   = isset( $instant[ $raffle->id ] ) ? (int) $instant[ $raffle->id ] : 0;
$cash      = ! empty( $raffle->enable_cash_alternative ) ? wpr_price( $raffle->cash_alternative_amount ) : '';
wp_enqueue_script( 'raffle-shop-countdown', RAFFLE_SYSTEM_URL . 'assets/js/shop-countdown.js', array( 'jquery' ), RAFFLE_SYSTEM_VERSION, true );
?>
<section class="container wprt-showcase" aria-labelledby="wprt-showcase-title">
	<?php if ( $raffle->prize_image ) : ?>
		<div class="wprt-showcase__media"><img src="<?php echo esc_url( $raffle->prize_image ); ?>" alt="" fetchpriority="high"></div>
	<?php endif; ?>
	<div class="wprt-showcase__body">
		<p class="wprt-showcase__when">
			<?php
			/* translators: %s: draw date and time. */
			echo esc_html( sprintf( __( 'Draws %s', 'wpraffle-theme' ), wp_date( 'D j M, g:ia', $draw->getTimestamp() ) ) );
			?>
		</p>
		<h1 class="wprt-showcase__title" id="wprt-showcase-title"><?php echo esc_html( $raffle->title ); ?></h1>
		<?php if ( $cash ) : ?>
			<p class="wprt-showcase__cash">
				<?php
				/* translators: %s: cash alternative amount. */
				echo esc_html( sprintf( __( 'or %s cash', 'wpraffle-theme' ), $cash ) );
				?>
			</p>
		<?php endif; ?>
		<?php if ( $instant ) : ?>
			<p class="wprt-showcase__instant">
				<?php
				/* translators: %d: number of instant win prizes. */
				echo esc_html( sprintf( _n( 'Plus %d instant win', 'Plus %d instant wins', $instant, 'wpraffle-theme' ), $instant ) );
				?>
			</p>
		<?php endif; ?>
		<div class="rc-card__countdown wprt-showcase__countdown" data-draw-date="<?php echo esc_attr( $draw->format( DATE_ATOM ) ); ?>">
			<?php
			foreach ( array(
				'days'  => __( 'Days', 'wpraffle-theme' ),
				'hours' => __( 'Hrs', 'wpraffle-theme' ),
				'mins'  => __( 'Mins', 'wpraffle-theme' ),
				'secs'  => __( 'Secs', 'wpraffle-theme' ),
			) as $unit => $label ) :
				?>
				<div class="rc-card__cd-unit"><span class="rc-card__cd-num rc-cd-<?php echo esc_attr( $unit ); ?>">0</span><span class="rc-card__cd-label"><?php echo esc_html( $label ); ?></span></div>
			<?php endforeach; ?>
		</div>
		<div class="wprt-showcase__progress" role="progressbar" aria-label="<?php esc_attr_e( 'Tickets sold', 'wpraffle-theme' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( $progress ); ?>"><span style="width:<?php echo esc_attr( $progress ); ?>%"></span></div>
		<p class="wprt-showcase__sold">
			<?php
			/* translators: 1: percentage sold, 2: total tickets. */
			echo esc_html( sprintf( __( '%1$d%% of %2$s tickets sold', 'wpraffle-theme' ), $progress, number_format_i18n( $raffle->total_tickets ) ) );
			?>
		</p>
		<a class="wprt-showcase__cta" href="<?php echo esc_url( $link ); ?>">
			<?php
			/* translators: %s: ticket price. */
			echo esc_html( sprintf( __( 'Enter now · %s', 'wpraffle-theme' ), wpr_price( $raffle->ticket_price ) ) );
			?>
		</a>
		<p class="wprt-showcase__free"><?php esc_html_e( 'No purchase necessary. Free postal entry available.', 'wpraffle-theme' ); ?></p>
	</div>
</section>
