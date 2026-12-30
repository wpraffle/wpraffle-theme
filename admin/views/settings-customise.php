<?php
/**
 * Control Center view.
 *
 * @package WPRaffle_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = WPRaffle_Theme_Settings::instance()->get_settings();
$state    = WPRaffle_Theme_Customise::state( $settings );
$presets  = WPRaffle_Theme_Settings::get_presets();
$designs  = WPRaffle_Theme_Designs::DESIGNS;
$order    = array_merge( array_keys( $designs ), array_diff( array_keys( $presets ), array_keys( $designs ) ) );
$bgs      = WPRaffle_Theme_Customise::backgrounds();
$default  = WPRaffle_Theme_Settings::get_defaults();

$section_labels = array(
	'hero'          => __( 'Hero banner', 'wpraffle-theme' ),
	'active'        => __( 'Open competitions', 'wpraffle-theme' ),
	'winners'       => __( 'Winners', 'wpraffle-theme' ),
	'countdown'     => __( 'Next draw countdown', 'wpraffle-theme' ),
	'live_draw'     => __( 'Live draw', 'wpraffle-theme' ),
	'charity'       => __( 'Charity donations', 'wpraffle-theme' ),
	'testimonials'  => __( 'Testimonials', 'wpraffle-theme' ),
	'faq'           => __( 'FAQs', 'wpraffle-theme' ),
	'trust'         => __( 'Trust block', 'wpraffle-theme' ),
	'how_it_works'  => __( 'How it works', 'wpraffle-theme' ),
	'stats_counter' => __( 'Stats strip', 'wpraffle-theme' ),
	'featured'      => __( 'Featured spotlight', 'wpraffle-theme' ),
);
$card_labels = array(
	'draw'      => __( 'Draw date', 'wpraffle-theme' ),
	'countdown' => __( 'Countdown', 'wpraffle-theme' ),
	'cash'      => __( 'Cash alternative', 'wpraffle-theme' ),
	'progress'  => __( 'Sales progress', 'wpraffle-theme' ),
	'charity'   => __( 'Charity', 'wpraffle-theme' ),
	'cta'       => __( 'Enter button', 'wpraffle-theme' ),
);
$fonts = array_values( array_diff( array_keys( WPRaffle_Theme_Designs::FONTS ), array( 'Inter', 'Press Start 2P' ) ) );

$pages = array( __( 'Homepage', 'wpraffle-theme' ) => home_url( '/' ) );
if ( wpraffle_theme_has_plugin() ) {
	$pages[ __( 'Competitions page', 'wpraffle-theme' ) ] = wpraffle_theme_competitions_url();
	$open = WPRaffle_Theme_Design_Content::open_raffles( 1 );
	if ( $open ) {
		$pages[ __( 'A competition', 'wpraffle-theme' ) ] = WPRaffle_Theme_Design_Content::url( reset( $open ) );
	}
}

$done     = isset( $_GET['done'] ) ? sanitize_key( wp_unslash( $_GET['done'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$messages = array(
	'published' => __( 'Published. Your site now uses these settings.', 'wpraffle-theme' ),
	'saved'     => __( 'Look saved. Your live site has not changed.', 'wpraffle-theme' ),
	'full'      => __( 'You have 20 saved looks. Delete one before saving another.', 'wpraffle-theme' ),
	'deleted'   => __( 'Saved look deleted.', 'wpraffle-theme' ),
);
if ( isset( $messages[ $done ] ) ) {
	echo '<div class="notice notice-' . ( 'full' === $done ? 'warning' : 'success' ) . ' inline"><p>' . esc_html( $messages[ $done ] ) . '</p></div>';
}
?>
<form class="wprt-cc" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
	data-nonce="<?php echo esc_attr( wp_create_nonce( 'wprt_preview' ) ); ?>"
	data-default-font="<?php echo esc_attr( $default['body_font'] ); ?>">
	<input type="hidden" name="action" value="wprt_customise">
	<?php wp_nonce_field( 'wprt_customise' ); ?>

	<div class="wprt-cc__bar">
		<p class="wprt-cc__status" role="status"><?php esc_html_e( 'No unpublished changes.', 'wpraffle-theme' ); ?></p>
		<a class="button" href="<?php echo esc_url( admin_url( 'themes.php?page=wpraffle-theme-settings&tab=customise' ) ); ?>"><?php esc_html_e( 'Discard changes', 'wpraffle-theme' ); ?></a>
		<button type="submit" class="button button-primary" name="wprt_do" value="publish"><?php esc_html_e( 'Publish', 'wpraffle-theme' ); ?></button>
	</div>

	<div class="wprt-cc__controls">
		<details open>
			<summary><?php esc_html_e( 'Theme', 'wpraffle-theme' ); ?></summary>
			<?php foreach ( WPRaffle_Theme_Control_Center::style_groups( $order ) as $group ) : ?>
			<p class="wprt-group-title"><?php echo esc_html( $group['label'] ); ?></p>
			<div class="wprt-cc__themes">
				<?php foreach ( $group['keys'] as $slug ) : $p = $presets[ $slug ]; ?>
					<label class="wprt-cc__theme">
						<input type="radio" name="wpr_settings[preset]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $state['preset'], $slug ); ?>
							data-accent="<?php echo esc_attr( $p['colours']['accent'] ); ?>"
							data-second="<?php echo esc_attr( $p['colours']['accent_2'] ); ?>"
							data-bg="<?php echo esc_attr( isset( $bgs[ $slug ] ) ? $bgs[ $slug ] : $p['colours']['light'] ); ?>"
							data-design="<?php echo isset( $designs[ $slug ] ) ? '1' : ''; ?>">
						<span class="wprt-cc__swatch" style="background:<?php echo esc_attr( isset( $bgs[ $slug ] ) ? $bgs[ $slug ] : $p['colours']['dark'] ); ?>">
							<i style="background:<?php echo esc_attr( $p['colours']['accent'] ); ?>"></i>
							<i style="background:<?php echo esc_attr( $p['colours']['accent_2'] ); ?>"></i>
						</span>
						<span class="wprt-cc__name"><?php echo esc_html( $p['name'] ); ?></span>
						<small><?php echo isset( $designs[ $slug ] ) ? esc_html__( 'Full design', 'wpraffle-theme' ) : esc_html__( 'Colour style', 'wpraffle-theme' ); ?></small>
					</label>
				<?php endforeach; ?>
			</div>
			<?php endforeach; ?>
		</details>

		<details open>
			<summary><?php esc_html_e( 'Colours', 'wpraffle-theme' ); ?></summary>
			<label class="wprt-cc__row"><?php esc_html_e( 'Main accent', 'wpraffle-theme' ); ?> <input type="color" name="wpr_settings[accent]" value="<?php echo esc_attr( $state['accent'] ); ?>"></label>
			<label class="wprt-cc__row"><?php esc_html_e( 'Second accent', 'wpraffle-theme' ); ?> <input type="color" name="wpr_settings[accent_2]" value="<?php echo esc_attr( $state['accent_2'] ); ?>"></label>
			<p class="wprt-cc__warn" data-wprt-warn hidden><?php esc_html_e( 'The main accent is hard to see against this theme’s background. Try a lighter or darker shade.', 'wpraffle-theme' ); ?></p>
			<button type="button" class="button-link" data-wprt-reset><?php esc_html_e( 'Reset to the theme’s colours and fonts', 'wpraffle-theme' ); ?></button>
		</details>

		<details data-wprt-fonts>
			<summary><?php esc_html_e( 'Fonts', 'wpraffle-theme' ); ?></summary>
			<?php foreach ( array( 'heading_font' => __( 'Headings', 'wpraffle-theme' ), 'body_font' => __( 'Body text', 'wpraffle-theme' ) ) as $key => $label ) : ?>
				<label class="wprt-cc__row"><?php echo esc_html( $label ); ?>
					<select name="wpr_settings[<?php echo esc_attr( $key ); ?>]">
						<option value="<?php echo esc_attr( $default[ $key ] ); ?>"><?php esc_html_e( 'Theme’s own', 'wpraffle-theme' ); ?></option>
						<?php if ( $state[ $key ] !== $default[ $key ] && ! in_array( $state[ $key ], $fonts, true ) ) : ?>
							<option value="<?php echo esc_attr( $state[ $key ] ); ?>" selected><?php echo esc_html( $state[ $key ] ); ?></option>
						<?php endif; ?>
						<?php foreach ( $fonts as $font ) : ?>
							<option value="<?php echo esc_attr( $font ); ?>" <?php selected( $state[ $key ], $font ); ?> data-design-only><?php echo esc_html( $font ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			<?php endforeach; ?>
			<p class="description"><?php esc_html_e( 'These fonts are served from your own site.', 'wpraffle-theme' ); ?></p>
		</details>

		<details open>
			<summary><?php esc_html_e( 'Homepage sections', 'wpraffle-theme' ); ?></summary>
			<p class="description"><?php esc_html_e( 'Drag, or use the arrows, to reorder. Full designs always show competitions before winners.', 'wpraffle-theme' ); ?></p>
			<ul class="wprt-cc__sections">
				<?php $i = 0; foreach ( $state['sections'] as $key => $cfg ) : if ( ! isset( $section_labels[ $key ] ) ) { continue; } $i++; ?>
					<li>
						<span class="dashicons dashicons-menu" aria-hidden="true"></span>
						<label><input type="checkbox" name="wpr_settings[sections][<?php echo esc_attr( $key ); ?>][enabled]" value="1" <?php checked( ! empty( $cfg['enabled'] ) ); ?>> <?php echo esc_html( $section_labels[ $key ] ); ?></label>
						<input type="hidden" name="wpr_settings[sections][<?php echo esc_attr( $key ); ?>][order]" value="<?php echo (int) $i; ?>" data-order>
						<button type="button" data-move="up" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: section name. */ __( 'Move %s up', 'wpraffle-theme' ), $section_labels[ $key ] ) ); ?>">&#9650;</button>
						<button type="button" data-move="down" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: section name. */ __( 'Move %s down', 'wpraffle-theme' ), $section_labels[ $key ] ) ); ?>">&#9660;</button>
					</li>
				<?php endforeach; ?>
			</ul>
		</details>

		<details>
			<summary><?php esc_html_e( 'Competition cards', 'wpraffle-theme' ); ?></summary>
			<p class="description"><?php esc_html_e( 'Applies to the standard cards. Image, title and price always show.', 'wpraffle-theme' ); ?></p>
			<?php foreach ( array( 'title', 'image', 'price' ) as $key ) : ?>
				<input type="hidden" name="wpr_settings[card_fields][]" value="<?php echo esc_attr( $key ); ?>">
			<?php endforeach; ?>
			<?php foreach ( $card_labels as $key => $label ) : if ( 'cta' === $key ) { continue; } ?>
				<label class="wprt-cc__check"><input type="checkbox" name="wpr_settings[card_fields][]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $state['card_fields'], true ) ); ?>> <?php echo esc_html( $label ); ?></label>
			<?php endforeach; ?>
		</details>

		<details>
			<summary><?php esc_html_e( 'Saved looks', 'wpraffle-theme' ); ?></summary>
			<p class="description"><?php esc_html_e( 'Save what you see here to try again later. Saving does not publish.', 'wpraffle-theme' ); ?></p>
			<div class="wprt-cc__save">
				<input type="text" name="look_name" maxlength="60" aria-label="<?php esc_attr_e( 'Name for this look', 'wpraffle-theme' ); ?>" placeholder="<?php esc_attr_e( 'e.g. Summer sale', 'wpraffle-theme' ); ?>">
				<button type="submit" class="button" name="wprt_do" value="save_look"><?php esc_html_e( 'Save look', 'wpraffle-theme' ); ?></button>
			</div>
			<ul class="wprt-cc__looks">
				<?php foreach ( WPRaffle_Theme_Customise::looks() as $id => $look ) : ?>
					<li>
						<span><?php echo esc_html( $look['name'] ); ?></span>
						<button type="button" class="button button-small" data-wprt-look="<?php echo esc_attr( wp_json_encode( $look['state'] ) ); ?>"><?php esc_html_e( 'Load', 'wpraffle-theme' ); ?></button>
						<button type="submit" class="button-link button-link-delete" name="wprt_do" value="delete:<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Delete', 'wpraffle-theme' ); ?></button>
					</li>
				<?php endforeach; ?>
			</ul>
		</details>
	</div>

	<div class="wprt-cc__preview">
		<div class="wprt-cc__toolbar">
			<select data-wprt-page aria-label="<?php esc_attr_e( 'Page to preview', 'wpraffle-theme' ); ?>">
				<?php foreach ( $pages as $label => $url ) : ?>
					<option value="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
			<span class="wprt-cc__devices">
				<button type="button" class="button" data-device="desktop" aria-pressed="true"><?php esc_html_e( 'Desktop', 'wpraffle-theme' ); ?></button>
				<button type="button" class="button" data-device="phone" aria-pressed="false"><?php esc_html_e( 'Phone', 'wpraffle-theme' ); ?></button>
			</span>
		</div>
		<div class="wprt-cc__stage" data-device="desktop">
			<iframe title="<?php esc_attr_e( 'Live preview of your site', 'wpraffle-theme' ); ?>"></iframe>
		</div>
		<p class="description"><?php esc_html_e( 'Only you can see this preview. Visitors see nothing until you publish.', 'wpraffle-theme' ); ?></p>
	</div>
</form>
