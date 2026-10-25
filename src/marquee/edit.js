/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
	__experimentalColorGradientSettingsDropdown as ColorGradientSettingsDropdown,
	__experimentalUseMultipleOriginColorsAndGradients as useMultipleOriginColorsAndGradients,
} from '@wordpress/block-editor';
import {
	PanelBody,
	__experimentalToggleGroupControl as ToggleGroupControl,
	__experimentalToggleGroupControlOption as ToggleGroupControlOption,
	__experimentalToggleGroupControlOptionIcon as ToggleGroupControlOptionIcon,
} from '@wordpress/components';
import {
	Icon,
	arrowLeft,
	arrowRight,
	arrowUp,
	arrowDown,
} from '@wordpress/icons';

/**
 * External dependencies
 */
import { clsx } from 'clsx';

import { UnitRangeControl } from '@storepress/components';

/**
 * Internal dependencies
 */

import './editor.scss';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const {
		orientation,
		animationDirection,
		hoverAnimationState,
		animationSpeed,
		gap,
		overlayColor,
		whiteSpace,
	} = attributes;

	/**
	 * Create an `onChange` handler that saves the new value to one attribute.
	 *
	 * @param {string} key Attribute name.
	 * @return {(value: string|number|boolean|Object) => void} Handler that stores the value it receives.
	 */
	const set = ( key ) => ( value ) => setAttributes( { [ key ]: value } );

	const blockProps = useBlockProps( {
		className: clsx( {
			'has-overlay-color': overlayColor,
			'orientation-x': orientation === 'x',
			'orientation-y': orientation === 'y',
		} ),
		style: {
			'--overlay-color': overlayColor ?? 'transparent',
			'--white-space': whiteSpace,
		},
	} );

	const colorGradientSettings = useMultipleOriginColorsAndGradients();

	const innerBlockProps = useInnerBlocksProps(
		{
			className: 'wp-block-storepress-marquee__item',
		},
		{
			template: [
				[
					'core/paragraph',
					{
						align: 'center',
						content:
							'Marquee block adds a touch of movement and interactivity to your site and help to capture attention and engage your site visitors in a unique way.',
					},
				],
			],
		}
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'marquee-block' ) }>
					<ToggleGroupControl
						label={ __( 'Orientation', 'marquee-block' ) }
						value={ orientation }
						onChange={ set( 'orientation' ) }
						isBlock
					>
						<ToggleGroupControlOptionIcon
							value="x"
							icon={
								<Icon
									icon={
										<svg>
											<path
												transform="rotate(45 12 12)"
												d="M7 18h4.5v1.5h-7v-7H6V17L17 6h-4.5V4.5h7v7H18V7L7 18Z"
											></path>
										</svg>
									}
								/>
							}
							label={ __( 'Horizontal', 'marquee-block' ) }
						/>

						<ToggleGroupControlOptionIcon
							value="y"
							icon={
								<Icon
									icon={
										<svg>
											<path
												transform="rotate(135 12 12)"
												d="M7 18h4.5v1.5h-7v-7H6V17L17 6h-4.5V4.5h7v7H18V7L7 18Z"
											></path>
										</svg>
									}
								/>
							}
							label={ __( 'Vertical', 'marquee-block' ) }
						/>
					</ToggleGroupControl>

					<ToggleGroupControl
						label={ __( 'Animation Direction', 'marquee-block' ) }
						value={ animationDirection }
						onChange={ set( 'animationDirection' ) }
						isBlock
					>
						<ToggleGroupControlOptionIcon
							value="normal"
							icon={ orientation === 'x' ? arrowLeft : arrowUp }
							label={ __( 'Normal', 'marquee-block' ) }
						/>

						<ToggleGroupControlOptionIcon
							value="reverse"
							icon={
								orientation === 'x' ? arrowRight : arrowDown
							}
							label={ __( 'Reverse', 'marquee-block' ) }
						/>
					</ToggleGroupControl>

					<ToggleGroupControl
						label={ __( 'On Hover Animation', 'marquee-block' ) }
						value={ hoverAnimationState }
						onChange={ set( 'hoverAnimationState' ) }
						isBlock
					>
						<ToggleGroupControlOption
							value="paused"
							label={ __( 'Pause', 'marquee-block' ) }
						/>
						<ToggleGroupControlOption
							value="running"
							label={ __( 'Continue', 'marquee-block' ) }
						/>
					</ToggleGroupControl>

					<UnitRangeControl
						label={ __( 'Animation Speed', 'marquee-block' ) }
						onChange={ set( 'animationSpeed' ) }
						value={ animationSpeed }
						allowedUnits={ [ 's', 'ms' ] }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Style', 'marquee-block' ) }>
					<ToggleGroupControl
						label={ __( 'White Space', 'marquee-block' ) }
						value={ whiteSpace }
						onChange={ set( 'whiteSpace' ) }
						isBlock
					>
						<ToggleGroupControlOption
							value="wrap"
							label={ __( 'Wrap', 'marquee-block' ) }
						/>
						<ToggleGroupControlOption
							value="nowrap"
							label={ __( 'No Wrap', 'marquee-block' ) }
						/>
					</ToggleGroupControl>

					<UnitRangeControl
						label={ __( 'Content Gap', 'marquee-block' ) }
						onChange={ set( 'gap' ) }
						value={ gap }
						allowedUnits={ [ '%', 'px', 'em', 'rem' ] }
					/>
				</PanelBody>
			</InspectorControls>

			<InspectorControls group="color">
				<ColorGradientSettingsDropdown
					panelId={ clientId }
					settings={ [
						{
							label: __( 'Overlay color', 'marquee-block' ),
							colorValue: overlayColor,
							onColorChange: set( 'overlayColor' ),
						},
					] }
					{ ...colorGradientSettings }
				/>
			</InspectorControls>

			<div { ...blockProps }>
				<div { ...innerBlockProps } />
			</div>
		</>
	);
}
