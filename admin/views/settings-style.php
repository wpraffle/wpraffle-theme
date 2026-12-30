<?php
/**
 * Settings page — Style tab.
 *
 * @package WPRaffle_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = WPRaffle_Theme_Settings::instance()->get_settings();
$presets  = WPRaffle_Theme_Settings::get_presets();
$current_preset = isset( $settings['preset'] ) ? $settings['preset'] : 'default';

$fields = array(
	'accent'   => __( 'Accent (Primary)', 'wpraffle-theme' ),
	'accent_2' => __( 'Accent 2 (Secondary)', 'wpraffle-theme' ),
	'dark'     => __( 'Dark', 'wpraffle-theme' ),
	'light'    => __( 'Light', 'wpraffle-theme' ),
	'success'  => __( 'Success', 'wpraffle-theme' ),
	'danger'   => __( 'Danger', 'wpraffle-theme' ),
	'warning'  => __( 'Warning', 'wpraffle-theme' ),
	'body'     => __( 'Body Text', 'wpraffle-theme' ),
);
?>
<div class="wpr-panel">
	<p class="wpr-panel-intro"><?php esc_html_e( 'Pick colours to re-theme the whole site. These drive both the theme and the WPRaffles plugin components. Derived shades (darker, lighter, borders) are generated automatically.', 'wpraffle-theme' ); ?></p>

	<h3><?php esc_html_e( 'Presets', 'wpraffle-theme' ); ?></h3>
	<?php foreach ( WPRaffle_Theme_Control_Center::style_groups( array_keys( $presets ) ) as $group ) : ?>
	<h4 class="wprt-group-title"><?php echo esc_html( $group['label'] ); ?></h4>
	<p class="wprt-group-intro"><?php echo esc_html( $group['intro'] ); ?></p>
	<div class="wpr-presets">
		<?php foreach ( $group['keys'] as $slug ) : $preset = $presets[ $slug ]; ?>
			<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'themes.php?page=wpraffle-theme-settings&tab=style&preset=' . $slug ), 'wprt_apply_preset', 'wprt_preset_nonce' ) ); ?>"
				class="wpr-preset <?php echo $current_preset === $slug ? 'is-active' : ''; ?>"
				data-preset="<?php echo esc_attr( $slug ); ?>">
				<span class="wpr-preset-swatches">
					<?php foreach ( array( 'accent', 'accent_2', 'dark', 'light' ) as $ck ) : ?>
						<span style="background:<?php echo esc_attr( $preset['colours'][ $ck ] ); ?>;"></span>
					<?php endforeach; ?>
				</span>
				<span class="wpr-preset-name"><?php echo esc_html( $preset['name'] ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
	<?php endforeach; ?>

	<h3><?php esc_html_e( 'Custom Colours', 'wpraffle-theme' ); ?></h3>
	<table class="form-table" role="presentation">
		<tbody>
			<?php foreach ( $fields as $key => $label ) : ?>
				<tr>
					<th scope="row"><label for="wpr-colour-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
					<td>
						<input type="text"
							id="wpr-colour-<?php echo esc_attr( $key ); ?>"
							name="wpr_settings[<?php echo esc_attr( $key ); ?>]"
							value="<?php echo esc_attr( $settings[ $key ] ); ?>"
							class="wpr-color-picker"
							data-default-color="<?php echo esc_attr( WPRaffle_Theme_Settings::get_defaults()[ $key ] ); ?>" />
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<input type="hidden" name="wpr_settings[preset]" value="custom">
</div>
