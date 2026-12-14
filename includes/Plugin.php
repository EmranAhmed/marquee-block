<?php
/**
 * Main Plugin Class File.
 *
 * @package    StorePress/MarqueeBlock
 * @since      1.0.0
 * @version    1.0.0
 */

declare( strict_types=1 );

namespace StorePress\MarqueeBlock;

use StorePress\MarqueeBlock\Containers\Container;
use StorePress\MarqueeBlock\ServiceProviders\BlocksServiceProvider;
use StorePress\MarqueeBlock\ServiceProviders\DeactivationServiceProvider;
use StorePress\MarqueeBlock\ServiceProviders\ServiceProviders;

defined( 'ABSPATH' ) || die( 'Keep Silent' );

/**
 * Main Plugin Class.
 *
 * @phpstan-consistent-constructor
 */
class Plugin {

	/**
	 * Initialize the plugin.
	 *
	 * @since 1.0.0
	 */
	protected function __construct() {
		$this->includes();
		$this->init();

		/**
		 * Action to signal that Plugin has finished loading.
		 *
		 * @param Plugin $instance Plugin Object.
		 *
		 * @since 1.0.0
		 */
		do_action( 'storepress_marquee_block_plugin_loaded', $this );
	}

	/**
	 * Loads the Composer autoloader and plugin utility functions.
	 *
	 * @return void
	 * @since  1.0.0
	 * @see    init()
	 */
	public function includes(): void {

		require_once untrailingslashit( plugin_dir_path( __DIR__ ) ) . '/includes/functions.php';

		$vendor_path = untrailingslashit( plugin_dir_path( __DIR__ ) ) . '/vendor';

		if ( file_exists( $vendor_path . '/autoload_packages.php' ) ) {
			require_once $vendor_path . '/autoload_packages.php';
		}
	}

	/**
	 * Boots all service providers.
	 *
	 * @return void
	 * @since  1.0.0
	 * @see    service_providers()
	 */
	public function init(): void {
		$this->service_providers();
	}

	/**
	 * Instantiates and returns the ServiceProviders runner.
	 *
	 * @return  ServiceProviders
	 * @since   1.0.0
	 * @see     get_service_providers()
	 * @example Plugin::instance()->service_providers();
	 */
	public function service_providers(): ServiceProviders {
		return ServiceProviders::instance( $this->get_service_providers() );
	}

	/**
	 * Returns the singleton Plugin instance, creating it on first call.
	 *
	 * @return self
	 * @since  1.0.0
	 */
	public static function instance(): self {
		/**
		 * Static instances.
		 *
		 * @var array<string, static> $instances
		 */
		static $instances = array();

		if ( ! isset( $instances[ static::class ] ) ) {
			$instances[ static::class ] = new static();
		}

		return $instances[ static::class ];
	}

	/**
	 * Returns all service provider class names to register and boot.
	 *
	 * @return  array<int, class-string>
	 * @since   1.0.0
	 * @see     service_providers()
	 * @example Plugin::instance()->get_service_providers();
	 */
	public function get_service_providers(): array {
		$service_providers = array(
			BlocksServiceProvider::class,
			DeactivationServiceProvider::class,
		);

		/**
		 * Filters the list of service provider class names to register and boot.
		 *
		 * @param array<int, class-string> $service_providers Service provider class names.
		 * @param Plugin $plugin Plugin instance.
		 *
		 * @since 2.0.0
		 */
		return apply_filters( 'storepress_marquee_block_service_providers', $service_providers, $this );
	}

	// =====================================================================
	// Service Provider Registration Methods
	// =====================================================================

	/**
	 * Returns the absolute path to the plugin main file.
	 *
	 * @return string
	 * @since 1.0.0
	 */
	public function get_plugin_file(): string {
		return get_plugin_file();
	}

	/**
	 * Get container.
	 *
	 * @return Container
	 */
	public function get_container(): Container {
		return get_container();
	}
}
