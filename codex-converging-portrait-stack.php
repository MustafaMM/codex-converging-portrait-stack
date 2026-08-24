<?php
/**
 * Plugin Name: Codex Converging Portrait Stack for Elementor
 * Description: A full-width, scroll-scrubbed portrait gallery that converges into a layered stack while a caption enters from the right.
 * Version: 1.0.16
 * Author: Codex
 * Text Domain: codex-converging-portrait-stack
 * Requires at least: 6.4
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CPSG_VERSION', '1.0.16' );
define( 'CPSG_PATH', plugin_dir_path( __FILE__ ) );
define( 'CPSG_URL', plugin_dir_url( __FILE__ ) );

final class Codex_Converging_Portrait_Stack_Plugin {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ), 20 );
	}

	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'elementor_missing_notice' ) );
			return;
		}

		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/frontend/before_register_scripts', array( $this, 'register_assets' ), 30 );
		add_action( 'elementor/frontend/before_register_styles', array( $this, 'register_assets' ), 30 );
		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'register_assets' ), 30 );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ), 30 );
	}

	public function register_assets() {
		if ( ! wp_script_is( 'cpsg-gsap', 'registered' ) ) {
			wp_register_script( 'cpsg-gsap', CPSG_URL . 'assets/vendor/gsap.min.js', array(), '3.13.0', true );
			wp_register_script( 'cpsg-scrolltrigger', CPSG_URL . 'assets/vendor/ScrollTrigger.min.js', array( 'cpsg-gsap' ), '3.13.0', true );
			wp_register_script( 'cpsg-flip', CPSG_URL . 'assets/vendor/Flip.min.js', array( 'cpsg-gsap' ), '3.13.0', true );
			wp_register_script(
				'cpsg-widget',
				CPSG_URL . 'assets/js/widget.js',
				array( 'jquery', 'elementor-frontend', 'cpsg-gsap', 'cpsg-scrolltrigger', 'cpsg-flip' ),
				CPSG_VERSION,
				true
			);
		}

		if ( ! wp_style_is( 'cpsg-widget', 'registered' ) ) {
			wp_register_style( 'cpsg-widget', CPSG_URL . 'assets/css/widget.css', array(), CPSG_VERSION );
		}
	}

	public function register_widgets( $widgets_manager ) {
		require_once CPSG_PATH . 'includes/class-cpsg-widget.php';
		$widgets_manager->register( new \Codex_Converging_Portrait_Stack_Widget() );
	}

	public function elementor_missing_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		echo '<div class="notice notice-warning"><p>';
		echo esc_html__( 'Codex Converging Portrait Stack requires Elementor to be installed and active.', 'codex-converging-portrait-stack' );
		echo '</p></div>';
	}
}

Codex_Converging_Portrait_Stack_Plugin::instance();
