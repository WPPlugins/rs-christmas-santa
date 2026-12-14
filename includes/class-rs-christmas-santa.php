<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://therssoftware.com
 * @since      1.0.0
 *
 * @package    Rs_Christmas_Santa
 * @subpackage Rs_Christmas_Santa/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Rs_Christmas_Santa
 * @subpackage Rs_Christmas_Santa/includes
 * @author     khorshed Alam <robelsust@gmail.com>
 */
class Rs_Christmas_Santa {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Rs_Christmas_Santa_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'RS_CHRISTMAS_SANTA_VERSION' ) ) {
			$this->version = RS_CHRISTMAS_SANTA_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'rs-christmas-santa';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Rs_Christmas_Santa_Loader. Orchestrates the hooks of the plugin.
	 * - Rs_Christmas_Santa_i18n. Defines internationalization functionality.
	 * - Rs_Christmas_Santa_Admin. Defines all hooks for the admin area.
	 * - Rs_Christmas_Santa_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-rs-christmas-santa-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-rs-christmas-santa-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-rs-christmas-santa-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-rs-christmas-santa-public.php';

		/**
		 * Date helper for centralized Christmas date calculations.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-rs-christmas-santa-date-helper.php';

		/**
		 * Pro feature gate and license management.
		 */
		$pro_file = plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-rs-christmas-santa-pro.php';
		if ( file_exists( $pro_file ) ) {
			require_once $pro_file;
			Rs_Christmas_Santa_Pro::init();
		} else {
			require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-rs-christmas-santa-fallback.php';
		}

		$this->loader = new Rs_Christmas_Santa_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Rs_Christmas_Santa_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {

		$plugin_i18n = new Rs_Christmas_Santa_i18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		$plugin_admin = new Rs_Christmas_Santa_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );

		$this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'register_menu' );

		$plugin_basename = plugin_basename( RS_CHRISTMAS_SANTA_DIR . 'rs-christmas-santa.php' );
		$this->loader->add_filter( 'plugin_action_links_' . $plugin_basename, $plugin_admin, 'add_action_links' );
		$this->loader->add_filter( 'plugin_row_meta', $plugin_admin, 'add_row_meta', 10, 2 );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		$plugin_public = new Rs_Christmas_Santa_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );

		$this->loader->add_action( 'wp_footer', $plugin_public, 'show_popup' );
		$this->loader->add_action( 'wp_footer', $plugin_public, 'show_audio' );
		$this->loader->add_action( 'wp_footer', $plugin_public, 'show_gift_box' );
		$this->loader->add_action( 'wp_body_open', $plugin_public, 'show_banner' );
		$this->loader->add_action( 'wp_footer', $plugin_public, 'show_banner', 5 );
		$this->loader->add_action( 'wp_footer', $plugin_public, 'show_lights' );
		$this->loader->add_action( 'init', $plugin_public, 'register_countdown_shortcode' );

		// Register Gutenberg Countdown Block
		$this->loader->add_action( 'init', $this, 'register_countdown_block' );
	}

	/**
	 * Register the Christmas Countdown Gutenberg block.
	 */
	public function register_countdown_block() {
		$block_dir = plugin_dir_path( dirname( __FILE__ ) ) . 'blocks/countdown';
		if ( ! file_exists( $block_dir . '/block.json' ) ) {
			return;
		}

		register_block_type( $block_dir );

		// Pass plugin URL to editor script
		wp_localize_script(
			'rs-christmas-santa-countdown-editor-script',
			'rsCountdownBlockData',
			array(
				'pluginUrl' => plugin_dir_url( dirname( __FILE__ ) ),
			)
		);
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Rs_Christmas_Santa_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}
	
}
