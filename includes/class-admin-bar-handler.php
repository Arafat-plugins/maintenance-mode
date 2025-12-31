<?php
/**
 * Admin bar handler
 *
 * @package Heartbeat_Maintenance_Mode
 */

namespace Heartbeat_Maintenance_Mode;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin Bar Handler Class
 */
class Admin_Bar_Handler {

	/**
	 * Singleton instance
	 *
	 * @var Admin_Bar_Handler
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 *
	 * @return Admin_Bar_Handler
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Get plugin instance
	 *
	 * @return Heartbeat_Maintenance_Mode
	 */
	private function get_plugin() {
		// Main class is in global namespace, access with leading backslash
		return \Heartbeat_Maintenance_Mode::get_instance();
	}

	/**
	 * Constructor
	 */
	private function __construct() {

		add_action( 'admin_bar_menu', array( $this, 'add_heartbeat_indicator' ), 999 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'wp_ajax_hmm_toggle_maintenance', array( $this, 'ajax_toggle_maintenance' ) );
		add_action( 'wp_ajax_hmm_get_status', array( $this, 'ajax_get_status' ) );
	}

	/**
	 * Add heartbeat indicator to admin bar
	 *
	 * @param \WP_Admin_Bar $wp_admin_bar Admin bar instance
	 */
	public function add_heartbeat_indicator( $wp_admin_bar ) {
		// Only show to admins
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$is_enabled = Maintenance_Handler::get_instance()->is_maintenance_mode_enabled();
		$status_class = $is_enabled ? 'hmm-status-active' : 'hmm-status-inactive';
		$title = $is_enabled
			? __( 'Maintenance Mode: ON (Click to disable)', 'heartbeat-maintenance-mode' )
			: __( 'Maintenance Mode: OFF (Click to enable)', 'heartbeat-maintenance-mode' );

		// Build title with indicator text and heartbeat
		$indicator_text = '';
		if ( $is_enabled ) {
			$indicator_text = '<span class="hmm-status-label hmm-status-label-active">' . esc_html__( 'MAINTENANCE MODE: ACTIVE', 'heartbeat-maintenance-mode' ) . '</span>';
		}

		$wp_admin_bar->add_node(
			array(
				'id'    => 'hmm-heartbeat-indicator',
				'title' => '<div class="hmm-indicator-wrapper">
					' . $indicator_text . '
					<div class="hmm-heartbeat-container ' . esc_attr( $status_class ) . '" data-maintenance-status="' . ( $is_enabled ? '1' : '0' ) . '">
					<svg class="hmm-heartbeat-line" viewBox="0 0 100 20" preserveAspectRatio="none">
						<defs>
							<linearGradient id="hmmGradientActive" x1="0%" y1="0%" x2="100%" y2="0%">
								<stop offset="0%" style="stop-color:#ff0040;stop-opacity:1" />
								<stop offset="50%" style="stop-color:#ff3366;stop-opacity:1" />
								<stop offset="100%" style="stop-color:#ff0040;stop-opacity:1" />
							</linearGradient>
							<linearGradient id="hmmGradientInactive" x1="0%" y1="0%" x2="100%" y2="0%">
								<stop offset="0%" style="stop-color:#00ff40;stop-opacity:1" />
								<stop offset="50%" style="stop-color:#33ff66;stop-opacity:1" />
								<stop offset="100%" style="stop-color:#00ff40;stop-opacity:1" />
							</linearGradient>
							<filter id="hmmGlow">
								<feGaussianBlur stdDeviation="1.5" result="coloredBlur"/>
								<feMerge>
									<feMergeNode in="coloredBlur"/>
									<feMergeNode in="SourceGraphic"/>
								</feMerge>
							</filter>
						</defs>
						<path class="hmm-ecg-line" 
							  d="M0,10 L5,10 L6,5 L7,10 L8,10 L9,15 L10,10 L11,10 L12,6 L13,10 L14,10 L15,12 L16,10 L17,10 L18,8 L19,10 L20,10 L22,8 L24,10 L26,10 L28,9 L30,10 L32,10 L34,11 L36,10 L38,10 L40,9.5 L42,10 L44,10 L46,8.5 L48,10 L50,10 L52,10.5 L54,10 L56,10 L58,7.5 L60,10 L62,10 L64,11.5 L66,10 L68,10 L70,8.8 L72,10 L74,10 L76,9.2 L78,10 L80,10 L82,9.8 L84,10 L86,10 L88,9.9 L90,10 L92,10 L94,9.95 L96,10 L100,10" 
							  stroke="url(#hmmGradientActive)" 
							  stroke-width="2" 
							  fill="none" 
							  filter="url(#hmmGlow)"
							  stroke-linecap="round"
							  stroke-linejoin="round"/>
					</svg>
				</div>
				</div>',
				'meta'  => array(
					'title' => $title,
					'class' => 'hmm-admin-bar-node',
				),
			)
		);
	}

	/**
	 * Enqueue assets
	 */
	public function enqueue_assets() {
		// Only load for admin bar
		if ( ! is_admin_bar_showing() ) {
			return;
		}

		$plugin = $this->get_plugin();

		// Enqueue styles
		wp_enqueue_style(
			'hmm-admin-bar-style',
			$plugin->plugin_url . 'assets/css/admin-bar.css',
			array(),
			\Heartbeat_Maintenance_Mode::VERSION
		);

		// Enqueue scripts
		wp_enqueue_script(
			'hmm-admin-bar-script',
			$plugin->plugin_url . 'assets/js/admin-bar.js',
			array( 'jquery' ),
			\Heartbeat_Maintenance_Mode::VERSION,
			true
		);

		// Localize script
		wp_localize_script(
			'hmm-admin-bar-script',
			'hmmData',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'hmm_toggle_maintenance' ),
				'isActive' => Maintenance_Handler::get_instance()->is_maintenance_mode_enabled() ? '1' : '0',
			)
		);
	}

	/**
	 * AJAX handler to toggle maintenance mode
	 */
	public function ajax_toggle_maintenance() {
		// Verify nonce
		if ( ! check_ajax_referer( 'hmm_toggle_maintenance', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed', 'heartbeat-maintenance-mode' ) ) );
		}

		// Check permissions
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions', 'heartbeat-maintenance-mode' ) ) );
		}

		// Toggle maintenance mode
		$current_status = get_option( 'hmm_maintenance_mode', false );
		$new_status = ! $current_status;
		update_option( 'hmm_maintenance_mode', $new_status );

		wp_send_json_success(
			array(
				'status'  => $new_status ? 'active' : 'inactive',
				'message' => $new_status
					? __( 'Maintenance mode enabled', 'heartbeat-maintenance-mode' )
					: __( 'Maintenance mode disabled', 'heartbeat-maintenance-mode' ),
			)
		);
	}

	/**
	 * AJAX handler to get current status
	 */
	public function ajax_get_status() {
		// Verify nonce
		if ( ! check_ajax_referer( 'hmm_toggle_maintenance', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed', 'heartbeat-maintenance-mode' ) ) );
		}

		// Check permissions
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions', 'heartbeat-maintenance-mode' ) ) );
		}

		$is_enabled = get_option( 'hmm_maintenance_mode', false );

		wp_send_json_success(
			array(
				'status' => $is_enabled ? 'active' : 'inactive',
			)
		);
	}
}

