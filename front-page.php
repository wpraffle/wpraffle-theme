<?php
/**
 * The homepage template.
 *
 * Renders sections dynamically based on the Homepage tab config (order +
 * enabled state) in Theme Options, with conditional display checks so empty
 * sections (e.g. no testimonials) don't render.
 *
 * @package WPRaffle_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Map section keys to their template part files.
$section_map = array(
	'hero'         => 'hero',
	'winners'      => 'winners-carousel',
	'active'       => 'active-competitions',
	'countdown'    => 'countdown',
	'live_draw'    => 'live-draw',
	'charity'      => 'charity-donations',
	'testimonials' => 'testimonials',
	'faq'          => 'faq',
	'trust'        => 'instant-payouts',
	// v1.2.0 new sections.
	'how_it_works' => 'how-it-works',
	'stats_counter' => 'stats-counter',
	'featured'     => 'featured-competition',
);

$sections = wpraffle_theme_get_homepage_sections();

// A full design draws its own hero, list and winners, in the owner's chosen order.
$design = WPRaffle_Theme_Designs::current();
if ( $design && wpraffle_theme_has_plugin() ) {
	// The design's hero already counts down to the next draw.
	if ( in_array( 'hero', $sections, true ) && WPRaffle_Theme_Designs::hero_raffle() ) {
		$sections = array_values( array_diff( $sections, array( 'countdown' ) ) );
	}
	// Sections the design's homepage does without; themes can filter this list.
	$sections = array_values( array_diff( $sections, apply_filters( 'wpraffle_theme_design_skip_sections', array( 'trust' ), $design ) ) );
	// Competitions come before winners.
	$w = array_search( 'winners', $sections, true );
	$a = array_search( 'active', $sections, true );
	if ( false !== $w && false !== $a && $w < $a ) {
		array_splice( $sections, $w, 1 );
		array_splice( $sections, $a, 0, 'winners' );
	}
}
?>
<main id="main" class="site-main">

	<?php
	// Hook before the first homepage section (for widget areas / promos).
	do_action( 'wpraffle_theme_before_homepage_sections' );

	foreach ( $sections as $section_key ) {
		if ( ! isset( $section_map[ $section_key ] ) ) {
			continue;
		}
		// Conditional display check (e.g. hide testimonials if none exist).
		// A design lists recent draw results; the standard carousel needs a featured winner.
		$show = ( 'winners' === $section_key && $design && wpraffle_theme_has_plugin() )
			? (bool) WPRaffle_Theme_Design_Content::winners( 1 )
			: wpraffle_theme_section_should_show( $section_key );
		// A design leaves out the charity block until there is a cause to show in it.
		if ( 'charity' === $section_key && $design && class_exists( 'Raffle_Charity' ) && ! Raffle_Charity::get_active_charities() ) {
			$show = false;
		}
		if ( ! $show ) {
			continue;
		}

		// Hook before each section.
		do_action( 'wpraffle_theme_before_section_' . $section_key );

		$use_design = $design && wpraffle_theme_has_plugin() && in_array( $section_key, array( 'hero', 'active', 'winners' ), true )
			&& ( 'hero' !== $section_key || WPRaffle_Theme_Designs::hero_raffle() );
		if ( $use_design ) {
			get_template_part( 'template-parts/designs/' . $design, null, array( 'part' => $section_key ) );
		} else {
			get_template_part( 'template-parts/' . $section_map[ $section_key ] );
		}

		// Hook after each section.
		do_action( 'wpraffle_theme_after_section_' . $section_key );
	}

	// Hook after all homepage sections.
	do_action( 'wpraffle_theme_after_homepage_sections' );
	?>

</main>
<?php
get_footer();
