<?php
/**
 * Plugin Name: Heartbeat Maintenance Mode
 * Plugin URI: https://example.com/heartbeat-maintenance-mode
 * Description: Maintenance mode with a live ECG-style heartbeat monitor in the admin bar. Shows red when active, green when inactive.
 * Version: 1.0.0
 * Author: Arafat
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: heartbeat-maintenance-mode
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.2
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin class
 */
final class Heartbeat_Maintenance_Mode {

	/**
	 * Plugin version
	 */
	const VERSION = '1.0.0';

	/**
	 * Minimum PHP version required
	 */
	const MIN_PHP_VERSION = '7.2';

	/**
	 * Singleton instance
	 *
	 * @var Heartbeat_Maintenance_Mode
	 */
	private static $instance = null;

	/**
	 * Plugin directory path
	 *
	 * @var string
	 */
	public $plugin_dir;

	/**
	 * Plugin directory URL
	 *
	 * @var string
	 */
	public $plugin_url;

	/**
	 * Get singleton instance
	 *
	 * @return Heartbeat_Maintenance_Mode
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	private function __construct() {
		$this->plugin_dir = plugin_dir_path( __FILE__ );
		$this->plugin_url = plugin_dir_url( __FILE__ );

		// Check PHP version
		if ( version_compare( PHP_VERSION, self::MIN_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'php_version_notice' ) );
			return;
		}

		// Load dependencies
		if ( ! $this->load_dependencies() ) {
			return;
		}

		$this->init();
	}

	/**
	 * Load plugin dependencies
	 *
	 * @return bool True if all files loaded successfully, false otherwise
	 */
	private function load_dependencies() {
		$files = array(
			'includes/class-maintenance-handler.php',
			'includes/class-admin-bar-handler.php',
			'includes/class-settings.php',
		);

		foreach ( $files as $file ) {
			$file_path = $this->plugin_dir . $file;
			if ( ! file_exists( $file_path ) ) {
				return false;
			}
			require_once $file_path;
		}

		return true;
	}

	/**
	 * Initialize plugin
	 */
	private function init() {
		// Initialize components
		Heartbeat_Maintenance_Mode\Maintenance_Handler::get_instance();
		Heartbeat_Maintenance_Mode\Admin_Bar_Handler::get_instance();
		Heartbeat_Maintenance_Mode\Settings::get_instance();
	}


	/**
	 * PHP version notice
	 */
	public function php_version_notice() {
		?>
		<div class="notice notice-error">
			<p>
				<strong><?php esc_html_e( 'Heartbeat Maintenance Mode', 'heartbeat-maintenance-mode' ); ?></strong>: 
				<?php
				printf(
					/* translators: %s: PHP version */
					esc_html__( 'This plugin requires PHP version %s or higher. You are running PHP %s.', 'heartbeat-maintenance-mode' ),
					self::MIN_PHP_VERSION,
					PHP_VERSION
				);
				?>
			</p>
		</div>
		<?php
	}
}

/**
 * Plugin activation callback
 */
function hmm_activate() {
	// Set default option if not exists
	if ( false === get_option( 'hmm_maintenance_mode', false ) ) {
		update_option( 'hmm_maintenance_mode', false );
	}
}

/**
 * Plugin deactivation callback
 */
function hmm_deactivate() {
	// Optionally disable maintenance mode on deactivation
	// Uncomment if desired:
	// update_option( 'hmm_maintenance_mode', false );
}

/**
 * Initialize plugin
 */
function heartbeat_maintenance_mode() {
	return Heartbeat_Maintenance_Mode::get_instance();
}

// Register activation/deactivation hooks
register_activation_hook( __FILE__, 'hmm_activate' );
register_deactivation_hook( __FILE__, 'hmm_deactivate' );

// Initialize plugin after WordPress is fully loaded
add_action( 'plugins_loaded', 'heartbeat_maintenance_mode', 10 );

