<?php
	/**
	 * Service Providers Runner File.
	 *
	 * Iterates and bootstraps all registered service providers.
	 *
	 * @package    StorePress/MarqueeBlock
	 * @since      1.0.0
	 * @version    1.0.0
	 */

	declare( strict_types=1 );

	namespace StorePress\MarqueeBlock\ServiceProviders;

	defined( 'ABSPATH' ) || die( 'Keep Silent' );
	
	use StorePress\AdminUtils\ServiceProviders\ServiceProviderLoader;
	use StorePress\AdminUtils\Traits\SingletonTrait;

	/**
	 * Registers and boots all plugin service providers.
	 *
	 * @name ServiceProviders
	 *
	 * @phpstan-consistent-constructor
	 */
class ServiceProviders extends ServiceProviderLoader {

	use SingletonTrait;
}
