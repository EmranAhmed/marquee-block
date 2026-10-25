<?php
/**
 * Marquee Block Render Template File.
 *
 * @package    StorePress/MarqueeBlock
 * @since      1.0.0
 * @version    1.0.0
 */

declare( strict_types=1 );

namespace StorePress\MarqueeBlock;

defined( 'ABSPATH' ) || die( 'Keep Silent' );

use WP_Block;
use WP_HTML_Tag_Processor;

/**
 * Dynamic Block Template.
 *
 * @var   array{
 *     orientation: string,
 *     animationDirection: 'normal'|'reverse',
 *     hoverAnimationState: 'paused'|'running',
 *     animationSpeed: string,
 *     gap: string,
 *     whiteSpace: 'wrap'|'nowrap',
 *     overlayColor?: string,
 *     align?: 'wide'|'full',
 *     className?: string
 * } $attributes - A clean associative array of block attributes.
 * @var   WP_Block $block - The block instance. All the block settings and attributes.
 * @var   string $content - The block inner HTML (usually empty unless using inner blocks).
 */

$marquee_block_classes = array(
	'has-overlay-color' => isset( $attributes['overlayColor'] ),
	'orientation-x'     => 'x' === $attributes['orientation'],
	'orientation-y'     => 'y' === $attributes['orientation'],
);

$marquee_block_styles = array(
	'--animation-direction'  => esc_attr( $attributes['animationDirection'] ),
	'--animation-speed'      => esc_attr( $attributes['animationSpeed'] ),
	'--content-gap'          => esc_attr( $attributes['gap'] ),
	'--overlay-color'        => isset( $attributes['overlayColor'] ) ? sanitize_hex_color( $attributes['overlayColor'] ) : 'transparent',
	'--white-space'          => esc_attr( $attributes['whiteSpace'] ),
	'--animation-name'       => sprintf( 'storepress-marquee-animation-%s', esc_attr( $attributes['orientation'] ) ),
	'--animation-play-state' => esc_attr( $attributes['hoverAnimationState'] ),
);

$marquee_block_wrapper_attrs = array(
	'class' => esc_attr( get_blocks()->get_css_classes( $marquee_block_classes ) ),
	'style' => esc_attr( get_blocks()->get_inline_styles( $marquee_block_styles ) ),
);

$marquee_block_allowed_html = get_blocks()->get_kses_allowed_html();

$marquee_block_content = wp_kses( $content, $marquee_block_allowed_html );

$marquee_block_mirror = new WP_HTML_Tag_Processor( $marquee_block_content );

while ( $marquee_block_mirror->next_tag() ) {
	$marquee_block_mirror->remove_attribute( 'id' );

	if ( in_array( $marquee_block_mirror->get_tag(), array( 'A', 'BUTTON', 'SUMMARY' ), true ) || null !==
	                                                                                              $marquee_block_mirror->get_attribute( 'tabindex' ) ) {
		$marquee_block_mirror->set_attribute( 'tabindex', '-1' );
	}
}
?>
<div <?php echo wp_kses_post( get_block_wrapper_attributes( $marquee_block_wrapper_attrs ) ); ?>>
	<div
		class="wp-block-storepress-marquee__item"><?php echo $marquee_block_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped with wp_kses() above.
		?></div>
	<!-- Mirrors the content, removed ID attributes from mirror contents. -->
	<div class="wp-block-storepress-marquee__item mirror"
	     aria-hidden="true"><?php echo $marquee_block_mirror->get_updated_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped with wp_kses() above.
		?></div>
</div>
