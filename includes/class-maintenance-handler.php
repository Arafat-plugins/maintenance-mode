<?php
/**
 * Maintenance mode handler
 *
 * @package Heartbeat_Maintenance_Mode
 */

namespace Heartbeat_Maintenance_Mode;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Maintenance Handler Class
 */
class Maintenance_Handler {

	/**
	 * Singleton instance
	 *
	 * @var Maintenance_Handler
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 *
	 * @return Maintenance_Handler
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
		add_action( 'template_redirect', array( $this, 'maybe_show_maintenance_page' ), 1 );
	}

	/**
	 * Check if maintenance mode is enabled
	 *
	 * @return bool
	 */
	public function is_maintenance_mode_enabled() {
		return (bool) get_option( 'hmm_maintenance_mode', false );
	}

	/**
	 * Show maintenance page if needed
	 */
	public function maybe_show_maintenance_page() {
		// Skip if maintenance mode is disabled
		if ( ! $this->is_maintenance_mode_enabled() ) {
			return;
		}

		// Allow admins to view the site normally
		if ( current_user_can( 'manage_options' ) ) {
			return;
		}

		// Set 503 status
		status_header( 503 );
		nocache_headers();

		// Set Retry-After header (1 hour)
		header( 'Retry-After: 3600' );

		// Load maintenance template
		$this->render_maintenance_page();
		exit;
	}

	/**
	 * Render maintenance page
	 */
	private function render_maintenance_page() {
		$title = get_option( 'hmm_maintenance_title', __( 'Maintenance Mode', 'heartbeat-maintenance-mode' ) );
		$message = get_option( 'hmm_maintenance_message', __( 'We are currently performing scheduled maintenance. Please check back soon.', 'heartbeat-maintenance-mode' ) );
		?>
		<!DOCTYPE html>
		<html <?php language_attributes(); ?>>
		<head>
			<meta charset="<?php bloginfo( 'charset' ); ?>">
			<meta name="viewport" content="width=device-width, initial-scale=1.0">
			<title><?php echo esc_html( $title ); ?> - <?php bloginfo( 'name' ); ?></title>
			<style>
				* {
					margin: 0;
					padding: 0;
					box-sizing: border-box;
				}
				body {
					font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
					background:rgb(0, 0, 0);
					color: #fff;
					display: flex;
					align-items: center;
					justify-content: center;
					min-height: 100vh;
					padding: 20px;
				}
				.maintenance-container {
					text-align: center;
					max-width: 600px;
					width: 100%;
				}
				.heartbeat-monitor {
					width: 100%;
					height: 200px;
					background: #000;
					margin-bottom: 40px;
					position: relative;
					overflow: hidden;
				}
				.heartbeat-line {
					width: 100%;
					height: 100%;
				}
				h1 {
					font-size: 2.5em;
					margin-bottom: 20px;
					color: #fff;
				}
				p {
					font-size: 1.2em;
					line-height: 1.6;
					color: #ccc;
				}
			</style>
		</head>
		<body>
			<div class="maintenance-container">
				<div class="heartbeat-monitor">
					<svg class="heartbeat-line" viewBox="0 0 400 200" preserveAspectRatio="none">
						<defs>
							<linearGradient id="heartbeatGradient" x1="0%" y1="0%" x2="100%" y2="0%">
								<stop offset="0%" style="stop-color:#ff0040;stop-opacity:1" />
								<stop offset="50%" style="stop-color:#ff3366;stop-opacity:1" />
								<stop offset="100%" style="stop-color:#ff0040;stop-opacity:1" />
							</linearGradient>
							<filter id="glow">
								<feGaussianBlur stdDeviation="2" result="coloredBlur"/>
								<feMerge>
									<feMergeNode in="coloredBlur"/>
									<feMergeNode in="SourceGraphic"/>
								</feMerge>
							</filter>
						</defs>
						<path d="M0,100 L20,100 L25,50 L30,100 L35,100 L40,150 L45,100 L50,100 L55,60 L60,100 L65,100 L70,120 L75,100 L80,100 L90,80 L100,100 L110,100 L120,90 L130,100 L140,100 L150,110 L160,100 L170,100 L180,95 L190,100 L200,100 L210,85 L220,100 L230,100 L240,105 L250,100 L260,100 L270,75 L280,100 L290,100 L300,115 L310,100 L320,100 L330,88 L340,100 L350,100 L360,92 L370,100 L380,100 L390,98 L400,100" 
							  stroke="url(#heartbeatGradient)" 
							  stroke-width="3" 
							  fill="none" 
							  filter="url(#glow)"
							  stroke-linecap="round"
							  stroke-linejoin="round">
							<animate attributeName="d" 
									 dur="2s" 
									 repeatCount="indefinite"
									 values="M0,100 L20,100 L25,50 L30,100 L35,100 L40,150 L45,100 L50,100 L55,60 L60,100 L65,100 L70,120 L75,100 L80,100 L90,80 L100,100 L110,100 L120,90 L130,100 L140,100 L150,110 L160,100 L170,100 L180,95 L190,100 L200,100 L210,85 L220,100 L230,100 L240,105 L250,100 L260,100 L270,75 L280,100 L290,100 L300,115 L310,100 L320,100 L330,88 L340,100 L350,100 L360,92 L370,100 L380,100 L390,98 L400,100;
											M0,100 L20,100 L25,50 L30,100 L35,100 L40,150 L45,100 L50,100 L55,60 L60,100 L65,100 L70,120 L75,100 L80,100 L90,80 L100,100 L110,100 L120,90 L130,100 L140,100 L150,110 L160,100 L170,100 L180,95 L190,100 L200,100 L210,85 L220,100 L230,100 L240,105 L250,100 L260,100 L270,75 L280,100 L290,100 L300,115 L310,100 L320,100 L330,88 L340,100 L350,100 L360,92 L370,100 L380,100 L390,98 L400,100;
											M0,100 L20,100 L25,55 L30,100 L35,100 L40,145 L45,100 L50,100 L55,65 L60,100 L65,100 L70,115 L75,100 L80,100 L90,85 L100,100 L110,100 L120,95 L130,100 L140,100 L150,105 L160,100 L170,100 L180,100 L190,100 L200,100 L210,90 L220,100 L230,100 L240,100 L250,100 L260,100 L270,80 L280,100 L290,100 L300,110 L310,100 L320,100 L330,93 L340,100 L350,100 L360,97 L370,100 L380,100 L390,99 L400,100;
											M0,100 L20,100 L25,50 L30,100 L35,100 L40,150 L45,100 L50,100 L55,60 L60,100 L65,100 L70,120 L75,100 L80,100 L90,80 L100,100 L110,100 L120,90 L130,100 L140,100 L150,110 L160,100 L170,100 L180,95 L190,100 L200,100 L210,85 L220,100 L230,100 L240,105 L250,100 L260,100 L270,75 L280,100 L290,100 L300,115 L310,100 L320,100 L330,88 L340,100 L350,100 L360,92 L370,100 L380,100 L390,98 L400,100"/>
						</path>
					</svg>
				</div>
				<h1><?php echo esc_html( $title ); ?></h1>
				<p><?php echo esc_html( $message ); ?></p>
			</div>
		</body>
		</html>
		<?php
	}
}

