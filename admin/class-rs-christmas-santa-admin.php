<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * Handles menu registration, settings page rendering, and
 * admin asset enqueueing. Settings registration and field
 * rendering are delegated to dedicated classes.
 *
 * @since      1.0.0
 * @package    Rs_Christmas_Santa
 * @subpackage Rs_Christmas_Santa/admin
 * @author     Khorshed Alam <robelsust@gmail.com>
 */
class Rs_Christmas_Santa_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since 1.0.0
	 * @var   string
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since 1.0.0
	 * @var   string
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since 1.0.0
	 * @param string $plugin_name The name of this plugin.
	 * @param string $version     The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Create admin menu page.
	 *
	 * @since 1.0.0
	 */
	public function register_menu() {
		add_menu_page(
			__( 'Rs Christmas Santa', 'rs-christmas-santa' ),
			__( 'Rs Christmas Santa', 'rs-christmas-santa' ),
			'manage_options',
			'rs-christmas-santa',
			array( $this, 'render_settings_page' ),
			'dashicons-buddicons-groups',
			80
		);
	}

	/**
	 * Register all settings via the dedicated settings class.
	 *
	 * Capability check is handled by the WordPress Settings API
	 * combined with the menu page registration (`manage_options`).
	 *
	 * @since 1.0.0
	 */
	public function register_settings() {
		require_once RS_CHRISTMAS_SANTA_DIR . 'admin/includes/class-rs-christmas-santa-fields.php';
		require_once RS_CHRISTMAS_SANTA_DIR . 'admin/includes/class-rs-christmas-santa-settings.php';

		$fields   = new Rs_Christmas_Santa_Fields();
		$settings = new Rs_Christmas_Santa_Settings( $fields );
		$settings->register();
	}

	/**
	 * Display settings page.
	 *
	 * @since 1.0.0
	 */
	public function render_settings_page() {
		$active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'rs_pop_up';

		$rs_christmas_santa_tabs = array(
			'rs_pop_up'                   => __( '🎅 Santa Pop-Up', 'rs-christmas-santa' ),
			'rs_music'                    => __( '🎵 Music', 'rs-christmas-santa' ),
			'rs_snow'                     => __( '❄️ Snowfall', 'rs-christmas-santa' ),
			'rs_lights'                   => __( '🎄 Lights', 'rs-christmas-santa' ),
			'rs_cursor'                   => __( '✨ Cursor Trail', 'rs-christmas-santa' ),
			'rs_sleigh'                   => __( '🛷 Sleigh', 'rs-christmas-santa' ),
			'rs_confetti'                 => __( '🎊 Confetti', 'rs-christmas-santa' ),
			'rs_banner'                   => __( '🎁 Banner', 'rs-christmas-santa' ),
			'rs_count_down'               => __( '⏱️ Countdown', 'rs-christmas-santa' ),
			'rs_christmas_santa_schedule' => __( '📅 Schedule', 'rs-christmas-santa' ),
		);

		if ( Rs_Christmas_Santa_Pro::is_pro_active() ) {
			$rs_christmas_santa_tabs['rs_pro_commerce'] = __( '👑 Pro FX & Commerce', 'rs-christmas-santa' );
			$rs_christmas_santa_tabs['rs_pro']          = __( '🔑 Pro License', 'rs-christmas-santa' );
		} else {
			$rs_christmas_santa_tabs['rs_pro']          = __( '⭐ Upgrade to Pro', 'rs-christmas-santa' );
		}

		$settings_groups = array(
			'rs_pop_up'                   => 'rs_christmas_santa_options_group',
			'rs_music'                    => 'rs_christmas_santa_music_options_group',
			'rs_snow'                     => 'rs_christmas_santa_snow_options_group',
			'rs_lights'                   => 'rs_christmas_santa_lights_options_group',
			'rs_cursor'                   => 'rs_christmas_santa_cursor_options_group',
			'rs_sleigh'                   => 'rs_christmas_santa_sleigh_options_group',
			'rs_confetti'                 => 'rs_christmas_santa_confetti_options_group',
			'rs_banner'                   => 'rs_christmas_santa_banner_options_group',
			'rs_count_down'               => 'rs_christmas_santa_countdown_options_group',
			'rs_christmas_santa_schedule' => 'rs_christmas_santa_schedule_options_group',
			'rs_pro_commerce'             => 'rs_christmas_santa_pro_options_group',
		);

		$sections = array(
			'rs_pop_up'                   => 'rs_christmas_santa_pop_up_option',
			'rs_music'                    => 'rs_christmas_santa_music_option',
			'rs_snow'                     => 'rs_christmas_santa_snow_option',
			'rs_lights'                   => 'rs_christmas_santa_lights_option',
			'rs_cursor'                   => 'rs_christmas_santa_cursor_option',
			'rs_sleigh'                   => 'rs_christmas_santa_sleigh_option',
			'rs_confetti'                 => 'rs_christmas_santa_confetti_option',
			'rs_banner'                   => 'rs_christmas_santa_banner_option',
			'rs_count_down'               => 'rs_christmas_santa_count_down_option',
			'rs_christmas_santa_schedule' => 'rs_christmas_santa_schedule_option',
			'rs_pro_commerce'             => 'rs_christmas_santa_pro_commerce_option',
		);
		?>
		<div class="wrap rs-xmas-admin-wrap">
			<div class="rs-xmas-header">
				<div class="rs-xmas-title">
					<h1>Rs Christmas <span class="accent-red">Santa</span> <span class="badge-version">v<?php echo esc_html( $this->version ); ?></span></h1>
					<p class="subtitle"><?php esc_html_e( 'Bring joy and festive holiday magic to your WordPress website!', 'rs-christmas-santa' ); ?></p>
				</div>
			</div>

			<?php settings_errors(); ?>

			<nav class="nav-tab-wrapper rs-nav-tab-wrapper">
				<?php foreach ( $rs_christmas_santa_tabs as $tab_key => $tab_label ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'tab', $tab_key, admin_url( 'admin.php?page=rs-christmas-santa' ) ) ); ?>" class="nav-tab <?php echo ( $active_tab === $tab_key ) ? 'nav-tab-active' : ''; ?>">
						<?php echo esc_html( $tab_label ); ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<div class="rs-xmas-main-layout">
				<div class="rs-xmas-form-col">
					<?php if ( 'rs_pro' === $active_tab ) : ?>
						<div class="rs-xmas-card">
							<?php Rs_Christmas_Santa_Pro::render_admin_card(); ?>
						</div>
					<?php else : ?>
					<form method="post" action="options.php" class="rs-xmas-card">
						<?php
						if ( isset( $settings_groups[ $active_tab ] ) ) {
							settings_fields( $settings_groups[ $active_tab ] );
						}
						if ( isset( $sections[ $active_tab ] ) ) {
							do_settings_sections( $sections[ $active_tab ] );
						}
						submit_button( __( 'Save Changes', 'rs-christmas-santa' ), 'primary rs-save-btn' );
						?>
					</form>
					<?php endif; ?>
				</div>

				<div class="rs-xmas-sidebar-col">
					<?php if ( 'rs_santa' === $active_tab ) : ?>
					<div class="rs-xmas-card rs-xmas-preview-card">
						<div class="rs-card-header">
							<h3><?php esc_html_e( '👁️ Santa Live Preview', 'rs-christmas-santa' ); ?></h3>
						</div>
						<div id="rs-live-preview-box" class="rs-live-preview-box">
							<div id="rs-preview-inner">
								<!-- Dynamically updated by admin JS -->
								<img id="rs-preview-santa-img" src="<?php echo esc_url( RS_CHRISTMAS_SANTA_URL . 'public/images/pop-up/' . sanitize_file_name( get_option( 'rs_christmas_santa_pop_up_type', 'popup_11.png' ) ) ); ?>" alt="Santa Preview" style="max-width: 140px; display: block; margin: 0 auto;">
							</div>
						</div>
						<p class="preview-hint"><?php esc_html_e( 'Preview changes interactively as you configure options.', 'rs-christmas-santa' ); ?></p>
					</div>
					<?php endif; ?>

					<div class="rs-xmas-card rs-xmas-help-card">
						<div class="rs-card-header">
							<h3><?php esc_html_e( '🎄 Quick Info & Help', 'rs-christmas-santa' ); ?></h3>
						</div>
						<ul class="rs-quick-links">
							<li class="rs-quick-shortcode-item">
								<div class="rs-shortcode-label">
									<span class="dashicons dashicons-shortcode"></span>
									<strong><?php esc_html_e( 'Countdown Shortcode', 'rs-christmas-santa' ); ?></strong>
								</div>
								<div class="rs-shortcode-box">
									<code id="rs-countdown-code" title="<?php esc_attr_e( 'Click to copy', 'rs-christmas-santa' ); ?>">[rs_christmas_santa_count_down]</code>
									<button type="button" id="rs-copy-shortcode-btn" class="rs-copy-btn" aria-label="<?php esc_attr_e( 'Copy to clipboard', 'rs-christmas-santa' ); ?>" title="<?php esc_attr_e( 'Copy to clipboard', 'rs-christmas-santa' ); ?>">
										<span class="dashicons dashicons-admin-page"></span>
									</button>
								</div>
							</li>
							<li><span class="dashicons dashicons-admin-links"></span> <a href="https://wordpress.org/plugins/rs-christmas-santa/" target="_blank"><?php esc_html_e( 'Plugin on WordPress.org', 'rs-christmas-santa' ); ?></a></li>
							<li><span class="dashicons dashicons-sos"></span> <a href="https://wordpress.org/support/plugin/rs-christmas-santa/" target="_blank"><?php esc_html_e( 'Support Forum', 'rs-christmas-santa' ); ?></a></li>
							<li><span class="dashicons dashicons-star-filled"></span> <a href="https://wordpress.org/support/plugin/rs-christmas-santa/reviews/#new-post" target="_blank"><?php esc_html_e( 'Rate 5 Stars ★★★★★', 'rs-christmas-santa' ); ?></a></li>
						</ul>

						<div class="rs-custom-work-section">
							<div class="rs-custom-work-header">
								<span class="dashicons dashicons-hammer"></span>
								<strong><?php esc_html_e( 'Need Custom Work?', 'rs-christmas-santa' ); ?></strong>
							</div>
							<p class="rs-custom-work-desc">
								<?php esc_html_e( 'Need custom WordPress development, bespoke features, or theme customization?', 'rs-christmas-santa' ); ?>
							</p>
							<a href="https://therssoftware.com" target="_blank" rel="noopener noreferrer" class="rs-custom-work-btn">
								<span class="dashicons dashicons-external"></span>
								<?php esc_html_e( 'Contact The RS Software', 'rs-christmas-santa' ); ?>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	// =========================================================================
	// Asset Enqueue
	// =========================================================================

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * Only loads on the plugin's own settings page.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_styles() {
		$screen = get_current_screen();
		if ( ! $screen || 'toplevel_page_rs-christmas-santa' !== $screen->id ) {
			return;
		}

		wp_enqueue_style(
			$this->plugin_name,
			RS_CHRISTMAS_SANTA_URL . 'admin/css/rs-christmas-santa-admin.css',
			array(),
			$this->version,
			'all'
		);
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * Only loads on the plugin's own settings page.
	 * Vanilla JS — no jQuery dependency.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_scripts() {
		$screen = get_current_screen();
		if ( ! $screen || 'toplevel_page_rs-christmas-santa' !== $screen->id ) {
			return;
		}

		wp_enqueue_media();

		wp_enqueue_script(
			$this->plugin_name,
			RS_CHRISTMAS_SANTA_URL . 'admin/js/rs-christmas-santa-admin.js',
			array(),
			$this->version,
			true
		);
	}

	/**
	 * Add custom action links on the plugins page.
	 *
	 * @since 1.2.0
	 * @param array $links Array of action links.
	 * @return array Modified array of action links.
	 */
	public function add_action_links( $links ) {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=' . $this->plugin_name ) ),
			esc_html__( 'Settings', 'rs-christmas-santa' )
		);
		array_unshift( $links, $settings_link );

		if ( ! Rs_Christmas_Santa_Pro::is_pro_active() ) {
			$links[] = sprintf(
				'<a href="%s" target="_blank" style="color:#dc2626;font-weight:600;">%s</a>',
				esc_url( Rs_Christmas_Santa_Pro::get_upgrade_url( 'plugins_page' ) ),
				esc_html__( '🎅 Upgrade to Pro', 'rs-christmas-santa' )
			);
		}

		return $links;
	}

	/**
	 * Add custom row meta links on the plugins page.
	 *
	 * @since 1.2.0
	 * @param array  $links Array of row meta links.
	 * @param string $file  Plugin file name.
	 * @return array Modified array of row meta links.
	 */
	public function add_row_meta( $links, $file ) {
		if ( plugin_basename( RS_CHRISTMAS_SANTA_DIR . 'rs-christmas-santa.php' ) === $file ) {
			$links[] = sprintf(
				'<a href="%s" target="_blank" style="color: #ef4444; font-weight: 600;">%s</a>',
				'https://wordpress.org/support/plugin/rs-christmas-santa/reviews/#new-post',
				esc_html__( '★ Rate 5 Stars', 'rs-christmas-santa' )
			);
			$links[] = sprintf(
				'<a href="%s" target="_blank">%s</a>',
				'https://wordpress.org/support/plugin/rs-christmas-santa/',
				esc_html__( 'Support', 'rs-christmas-santa' )
			);
		}
		return $links;
	}
}
