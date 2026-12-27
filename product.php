<?php
/**
 * HIB Back to Top settings and behavior.
 *
 * @package HIB_Essentials
 */

namespace HansIvar\Essentials\HibBackToTop;

defined( 'ABSPATH' ) || exit;

/**
 * Describe settings, validation rules, and translated defaults.
 *
 * @return array Field definitions keyed by setting name.
 */
function fields(): array {
	$display  = __( 'When to show the button', 'hib-back-to-top' );
	$style    = __( 'Button style', 'hib-back-to-top' );
	$progress = __( 'Scroll progress', 'hib-back-to-top' );
	$position = __( 'Desktop and tablet', 'hib-back-to-top' );
	$mobile   = __( 'Mobile', 'hib-back-to-top' );
	$sides    = array(
		'right' => __( 'Right', 'hib-back-to-top' ),
		'left'  => __( 'Left', 'hib-back-to-top' ),
	);
	$size     = array(
		'type' => 'number',
		'min'  => 40,
		'max'  => 100,
		'step' => 1,
	);
	$gap      = array(
		'type' => 'number',
		'min'  => 4,
		'max'  => 160,
		'step' => 1,
	);
	return array(
		'design'           => array(
			'type'    => 'select',
			'group'   => $style,
			'label'   => __( 'Design', 'hib-back-to-top' ),
			'default' => 'classic',
			'options' => array(
				'minimal'  => __( 'Minimal', 'hib-back-to-top' ),
				'classic'  => __( 'Classic', 'hib-back-to-top' ),
				'retro'    => __( 'Retro', 'hib-back-to-top' ),
				'outline'  => __( 'Outline', 'hib-back-to-top' ),
				'progress' => __( 'Progress Ring', 'hib-back-to-top' ),
				'soft'     => __( 'Soft Shadow', 'hib-back-to-top' ),
			),
		),
		'arrow'            => array(
			'type'    => 'select',
			'group'   => $style,
			'label'   => __( 'Arrow', 'hib-back-to-top' ),
			'default' => 'stem',
			'options' => array(
				'stem'    => __( 'Long arrow', 'hib-back-to-top' ),
				'chevron' => __( 'Chevron', 'hib-back-to-top' ),
				'double'  => __( 'Double chevron', 'hib-back-to-top' ),
				'roof'    => __( 'Arrow to line', 'hib-back-to-top' ),
			),
		),
		'shape'            => array(
			'type'    => 'select',
			'group'   => $style,
			'label'   => __( 'Shape', 'hib-back-to-top' ),
			'default' => 'round',
			'options' => array(
				'round'   => __( 'Round', 'hib-back-to-top' ),
				'rounded' => __( 'Rounded', 'hib-back-to-top' ),
				'square'  => __( 'Square', 'hib-back-to-top' ),
			),
		),
		'label'            => array(
			'type'    => 'text',
			'group'   => $style,
			'label'   => __( 'Optional button text', 'hib-back-to-top' ),
			'default' => '',
		),
		'background'       => array(
			'type'    => 'color',
			'group'   => $style,
			'label'   => __( 'Background', 'hib-back-to-top' ),
			'default' => '#264653',
		),
		'color'            => array(
			'type'    => 'color',
			'group'   => $style,
			'label'   => __( 'Icon and text', 'hib-back-to-top' ),
			'default' => '#ffffff',
		),
		'hover_background' => array(
			'type'    => 'color',
			'group'   => $style,
			'label'   => __( 'Hover background', 'hib-back-to-top' ),
			'default' => '#16685f',
		),
		'hover_color'      => array(
			'type'    => 'color',
			'group'   => $style,
			'label'   => __( 'Hover icon and text', 'hib-back-to-top' ),
			'default' => '#ffffff',
		),
		'border'           => array(
			'type'    => 'number',
			'min'     => 0,
			'max'     => 5,
			'step'    => 1,
			'group'   => $style,
			'label'   => __( 'Border width (px)', 'hib-back-to-top' ),
			'default' => 0,
		),
		'border_color'     => array(
			'type'    => 'color',
			'group'   => $style,
			'label'   => __( 'Border color', 'hib-back-to-top' ),
			'default' => '#264653',
		),
		'shadow'           => array(
			'type'    => 'checkbox',
			'group'   => $style,
			'label'   => __( 'Add a shadow', 'hib-back-to-top' ),
			'default' => false,
		),
		'unit'             => array(
			'type'    => 'select',
			'group'   => $display,
			'label'   => __( 'Distance unit', 'hib-back-to-top' ),
			'default' => 'px',
			'options' => array(
				'px'      => __( 'Pixels', 'hib-back-to-top' ),
				'percent' => __( 'Percent', 'hib-back-to-top' ),
			),
		),
		'threshold'        => array(
			'type'    => 'number',
			'min'     => 0,
			'max'     => 100000,
			'step'    => 1,
			'group'   => $display,
			'label'   => __( 'Show after scrolling', 'hib-back-to-top' ),
			'default' => 320,
			'help'    => __( 'For percent, choose 0–100. The bottom of the page is 100%.', 'hib-back-to-top' ),
		),
		'duration'         => array(
			'type'    => 'number',
			'min'     => 0,
			'max'     => 3000,
			'step'    => 10,
			'group'   => $display,
			'label'   => __( 'Scroll duration (ms)', 'hib-back-to-top' ),
			'default' => 480,
			'help'    => __( 'Use 0 for an instant jump. Reduced motion always skips the animation.', 'hib-back-to-top' ),
		),
		'auto_hide'        => array(
			'type'    => 'number',
			'min'     => 0,
			'max'     => 120,
			'step'    => 1,
			'group'   => $display,
			'label'   => __( 'Hide after inactivity (seconds)', 'hib-back-to-top' ),
			'default' => 0,
			'help'    => __( 'Set to 0 to keep the button visible while scrolled down.', 'hib-back-to-top' ),
		),
		'include'          => array(
			'type'    => 'ids',
			'group'   => $display,
			'label'   => __( 'Only show on post and page IDs', 'hib-back-to-top' ),
			'default' => '',
		),
		'exclude'          => array(
			'type'    => 'ids',
			'group'   => $display,
			'label'   => __( 'Exclude post and page IDs', 'hib-back-to-top' ),
			'default' => '',
		),
		'ring'             => array(
			'type'    => 'checkbox',
			'group'   => $progress,
			'label'   => __( 'Show a ring around the arrow', 'hib-back-to-top' ),
			'default' => false,
		),
		'ring_color'       => array(
			'type'    => 'color',
			'group'   => $progress,
			'label'   => __( 'Progress color', 'hib-back-to-top' ),
			'default' => '#e9c46a',
		),
		'thickness'        => array(
			'type'    => 'number',
			'min'     => 1,
			'max'     => 6,
			'step'    => 1,
			'group'   => $progress,
			'label'   => __( 'Ring width (px)', 'hib-back-to-top' ),
			'default' => 3,
		),
		'side'             => array(
			'type'    => 'select',
			'group'   => $position,
			'label'   => __( 'Side', 'hib-back-to-top' ),
			'options' => $sides,
			'default' => 'right',
		),
		'size'             => $size + array(
			'group'   => $position,
			'label'   => __( 'Size (px)', 'hib-back-to-top' ),
			'default' => 54,
		),
		'offset'           => $gap + array(
			'group'   => $position,
			'label'   => __( 'Side margin (px)', 'hib-back-to-top' ),
			'default' => 24,
		),
		'bottom'           => $gap + array(
			'group'   => $position,
			'label'   => __( 'Bottom margin (px)', 'hib-back-to-top' ),
			'default' => 24,
		),
		'mobile'           => array(
			'type'    => 'checkbox',
			'group'   => $mobile,
			'label'   => __( 'Show on phones', 'hib-back-to-top' ),
			'default' => true,
		),
		'mobile_side'      => array(
			'type'    => 'select',
			'group'   => $mobile,
			'label'   => __( 'Side on phones', 'hib-back-to-top' ),
			'options' => $sides,
			'default' => 'right',
		),
		'mobile_size'      => $size + array(
			'group'   => $mobile,
			'label'   => __( 'Phone size (px)', 'hib-back-to-top' ),
			'default' => 46,
		),
		'mobile_offset'    => $gap + array(
			'group'   => $mobile,
			'label'   => __( 'Phone side margin (px)', 'hib-back-to-top' ),
			'default' => 14,
		),
		'mobile_bottom'    => $gap + array(
			'group'   => $mobile,
			'label'   => __( 'Phone bottom margin (px)', 'hib-back-to-top' ),
			'default' => 16,
		),
	);
}

/**
 * Group design values by preset without replacing user content.
 *
 * @return array Setting overrides keyed by design.
 */
function presets(): array {
	$base = array(
		'arrow'            => 'stem',
		'shape'            => 'round',
		'background'       => '#264653',
		'color'            => '#ffffff',
		'hover_background' => '#16685f',
		'hover_color'      => '#ffffff',
		'border'           => 0,
		'border_color'     => '#264653',
		'shadow'           => false,
		'ring'             => false,
		'ring_color'       => '#e9c46a',
		'thickness'        => 3,
	);
	return array(
		'minimal'  => array(
			'arrow'      => 'chevron',
			'background' => '#eef6f2',
			'color'      => '#264653',
		) + $base,
		'classic'  => $base,
		'retro'    => array(
			'arrow'            => 'double',
			'shape'            => 'rounded',
			'background'       => '#e9c46a',
			'color'            => '#203c47',
			'border'           => 2,
			'shadow'           => true,
			'hover_background' => '#264653',
		) + $base,
		'outline'  => array(
			'arrow'      => 'roof',
			'shape'      => 'square',
			'background' => '#ffffff',
			'color'      => '#264653',
			'border'     => 2,
		) + $base,
		'progress' => array(
			'ring'   => true,
			'shadow' => true,
		) + $base,
		'soft'     => array(
			'arrow'      => 'chevron',
			'shape'      => 'rounded',
			'background' => '#ffffff',
			'color'      => '#264653',
			'shadow'     => true,
		) + $base,
	);
}

/**
 * Keep percentage thresholds within the scrollable range.
 *
 * @param array $s Normalized settings.
 *
 * @return array Normalized settings.
 */
function sanitize_settings( array $s ): array {
	if ( 'percent' === $s['unit'] ) {
		$s['threshold'] = min( 100, $s['threshold'] );
	}
	return $s;
}

/**
 * Both standalone plugins ship the same layout helper. WordPress loads it once.
 */
function extra_assets(): void {
	if ( is_admin() ) {
		return;
	}
	wp_enqueue_style( 'hibe-floating-v1', URL . 'floating.css', array(), VERSION );
	wp_enqueue_script(
		'hibe-floating-v1',
		URL . 'floating.js',
		array(),
		VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}

/**
 * Load the scroll control only on eligible pages.
 */
function boot(): void {
	add_action(
		'wp_enqueue_scripts',
		static function () {
			$s  = settings();
			$id = is_singular() ? get_queried_object_id() : 0;
			if ( is_feed() || is_embed() || ( $s['include'] && ! in_array( $id, wp_parse_id_list( $s['include'] ), true ) ) ||
			in_array( $id, wp_parse_id_list( $s['exclude'] ), true ) ) {
				return;
			}
			enqueue_assets();
			add_action(
				'wp_footer',
				static function () use ( $s ) {
					$allowed         = wp_kses_allowed_html( 'post' );
					$allowed['svg']  = array_fill_keys( array( 'aria-hidden', 'viewbox', 'fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin' ), true );
					$allowed['path'] = array( 'd' => true );
					echo wp_kses( render( $s ), $allowed );
				},
				8
			);
		}
	);
}

/**
 * Build the scroll control with desktop and mobile settings.
 *
 * @param array $s       Normalized settings.
 * @param bool  $preview Whether this is an editor or settings preview.
 *
 * @return string HTML for the current context.
 */
function render( array $s, bool $preview = false ): string {
	$paths = array(
		'stem'    => 'M5 11 12 4l7 7M12 5v15',
		'chevron' => 'M4 16 12 8l8 8',
		'double'  => 'M5 12 12 5l7 7M5 19l7-7 7 7',
		'roof'    => 'M5 4h14M6 14l6-6 6 6M12 9v11',
	);
	$css   = '';
	foreach ( array( 'size', 'offset', 'bottom', 'mobile_size', 'mobile_offset', 'mobile_bottom', 'border', 'thickness' ) as $key ) {
		$css .= '--hibbt-' . $key . ':' . (int) $s[ $key ] . 'px;';
	}
	foreach ( array( 'background', 'color', 'hover_background', 'hover_color', 'border_color', 'ring_color' ) as $key ) {
		$css .= '--hibbt-' . $key . ':' . sanitize_hex_color( $s[ $key ] ) . ';';
	}
	$text    = trim( $s['label'] );
	$classes = 'hibbt hibbt-' . $s['shape'] . ( $s['shadow'] ? ' hibbt-shadow' : '' ) . ( $preview ? ' hibbt-preview' : '' );
	ob_start();
	?>
	<button type="button" class="<?php echo esc_attr( $classes ); ?>" style="<?php echo esc_attr( $css ); ?>"
		data-side="<?php echo esc_attr( $s['side'] ); ?>" data-mobile="<?php echo esc_attr( $s['mobile'] ? $s['mobile_side'] : 'hide' ); ?>"
		data-duration="<?php echo (int) $s['duration']; ?>" data-idle="<?php echo (int) $s['auto_hide']; ?>"
		data-threshold="<?php echo (int) $s['threshold']; ?>" data-unit="<?php echo esc_attr( $s['unit'] ); ?>"
		aria-label="<?php echo esc_attr( '' !== $text ? $text : __( 'Back to top', 'hib-back-to-top' ) ); ?>">
		<span class="hibbt-arrow">
			<?php
			if ( $s['ring'] ) :
				?>
				<span aria-hidden="true" class="hibbt-ring"></span><?php endif; ?>
			<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo esc_attr( $paths[ $s['arrow'] ] ); ?>"/></svg>
		</span>
		<?php
		if ( '' !== $text ) :
			?>
			<span class="hibbt-text"><?php echo esc_html( $text ); ?></span><?php endif; ?>
	</button>
	<?php
	return ob_get_clean();
}
