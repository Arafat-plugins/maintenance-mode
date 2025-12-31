<?php
/**
 * Settings page handler
 *
 * @package Heartbeat_Maintenance_Mode
 */

namespace Heartbeat_Maintenance_Mode;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings Class
 */
class Settings {

	/**
	 * Singleton instance
	 *
	 * @var Settings
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 *
	 * @return Settings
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
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_notices', array( $this, 'settings_notices' ) );
	}

	/**
	 * Add settings page
	 */
	public function add_settings_page() {
		add_management_page(
			__( 'Heartbeat Maintenance Mode', 'heartbeat-maintenance-mode' ),
			__( 'Maintenance Mode', 'heartbeat-maintenance-mode' ),
			'manage_options',
			'heartbeat-maintenance-mode',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Register settings
	 */
	public function register_settings() {
		register_setting( 'hmm_settings', 'hmm_maintenance_mode', array( 'default' => false ) );
		register_setting( 'hmm_settings', 'hmm_maintenance_title', array( 'default' => __( 'Maintenance Mode', 'heartbeat-maintenance-mode' ) ) );
		register_setting( 'hmm_settings', 'hmm_maintenance_message', array( 'default' => __( 'We are currently performing scheduled maintenance. Please check back soon.', 'heartbeat-maintenance-mode' ) ) );
	}

	/**
	 * Render settings page
	 */
	public function render_settings_page() {
		$is_enabled = get_option( 'hmm_maintenance_mode', false );
		$title = get_option( 'hmm_maintenance_title', __( 'Maintenance Mode', 'heartbeat-maintenance-mode' ) );
		$message = get_option( 'hmm_maintenance_message', __( 'We are currently performing scheduled maintenance. Please check back soon.', 'heartbeat-maintenance-mode' ) );
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			
			<div class="card" style="max-width: 800px;">
				<form method="post" action="options.php">
					<?php settings_fields( 'hmm_settings' ); ?>
					
					<table class="form-table">
						<tr>
							<th scope="row"><?php esc_html_e( 'Maintenance Mode', 'heartbeat-maintenance-mode' ); ?></th>
							<td>
								<label>
									<input type="checkbox" name="hmm_maintenance_mode" value="1" <?php checked( $is_enabled, true ); ?>>
									<?php esc_html_e( 'Enable maintenance mode', 'heartbeat-maintenance-mode' ); ?>
								</label>
								<p class="description">
									<?php esc_html_e( 'When enabled, non-admin users will see a maintenance page. Admins can still access the site normally.', 'heartbeat-maintenance-mode' ); ?>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="hmm_maintenance_title"><?php esc_html_e( 'Title', 'heartbeat-maintenance-mode' ); ?></label>
							</th>
							<td>
								<input type="text" id="hmm_maintenance_title" name="hmm_maintenance_title" value="<?php echo esc_attr( $title ); ?>" class="regular-text">
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="hmm_maintenance_message"><?php esc_html_e( 'Message', 'heartbeat-maintenance-mode' ); ?></label>
							</th>
							<td>
								<textarea id="hmm_maintenance_message" name="hmm_maintenance_message" rows="5" class="large-text"><?php echo esc_textarea( $message ); ?></textarea>
							</td>
						</tr>
					</table>
					
					<?php submit_button(); ?>
				</form>
			</div>
			
			<div class="card" style="max-width: 800px; margin-top: 20px;">
				<h2><?php esc_html_e( 'Quick Toggle', 'heartbeat-maintenance-mode' ); ?></h2>
				<p>
					<?php esc_html_e( 'You can also toggle maintenance mode directly from the admin bar using the heartbeat indicator.', 'heartbeat-maintenance-mode' ); ?>
				</p>
				<p>
					<strong><?php esc_html_e( 'Current Status:', 'heartbeat-maintenance-mode' ); ?></strong>
					<span id="hmm-status-display">
						<?php echo $is_enabled ? '<span style="color: #ff0040;">' . esc_html__( 'ACTIVE', 'heartbeat-maintenance-mode' ) . '</span>' : '<span style="color: #00ff40;">' . esc_html__( 'INACTIVE', 'heartbeat-maintenance-mode' ) . '</span>'; ?>
					</span>
				</p>
			</div>
		</div>
		<?php
	}

	/**
	 * Display settings notices
	 */
	public function settings_notices() {
		if ( isset( $_GET['settings-updated'] ) && $_GET['page'] === 'heartbeat-maintenance-mode' ) {
			?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Settings saved successfully.', 'heartbeat-maintenance-mode' ); ?></p>
			</div>
			<?php
		}
	}
}

