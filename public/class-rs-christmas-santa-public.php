<?php

/**
 * The public-facing functionality of the plugin.
 *
 * Renders all festive effects on the front-end and conditionally
 * enqueues CSS/JS assets based on feature toggles.
 *
 * @since      1.0.0
 * @package    Rs_Christmas_Santa
 * @subpackage Rs_Christmas_Santa/public
 * @author     Khorshed Alam <robelsust@gmail.com>
 */
class Rs_Christmas_Santa_Public {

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
	 * @param string $plugin_name The name of the plugin.
	 * @param string $version     The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	// =========================================================================
	// Guard Helpers
	// =========================================================================

	/**
	 * Check if the holiday schedule window is currently active.
	 *
	 * Delegates to the centralized date helper.
	 *
	 * @since 1.1.0
	 * @return bool
	 */
	private function is_schedule_active() {
		return Rs_Christmas_Santa_Date_Helper::is_within_schedule();
	}

	/**
	 * Check if the current page is in the allowed pages list.
	 *
	 * Returns true when the list is empty (show on all pages).
	 *
	 * @since 1.1.0
	 * @param array|string $allowed_pages List of page IDs, or empty for all.
	 * @return bool
	 */
	private function is_page_allowed( $allowed_pages ) {
		if ( empty( $allowed_pages ) || ! is_array( $allowed_pages ) ) {
			return true;
		}
		$page_id = get_queried_object_id();
		return in_array( (string) $page_id, array_map( 'strval', $allowed_pages ), true );
	}

	/**
	 * Check if effects should be hidden on mobile devices.
	 *
	 * @since 1.1.0
	 * @return bool True if effects should be hidden.
	 */
	private function is_mobile_hidden() {
		return ( '1' === (string) get_option( 'rs_christmas_santa_disable_mobile', '0' ) && wp_is_mobile() );
	}

	/**
	 * Standard guard: skip rendering on admin, mobile-hidden, or inactive schedule.
	 *
	 * @since 1.2.0
	 * @return bool True if rendering should be skipped.
	 */
	private function should_skip() {
		return ( is_admin() || $this->is_mobile_hidden() || ! $this->is_schedule_active() );
	}

	// =========================================================================
	// Frontend Renderers
	// =========================================================================

	/**
	 * Render Santa popup on the front-end.
	 *
	 * @since 1.0.0
	 */
	public function show_popup() {
		if ( $this->should_skip() ) {
			return;
		}

		$awesome_santa = get_option( 'rs_christmas_santa_awesome_santa', '0' );
		if ( '1' !== (string) $awesome_santa ) {
			return;
		}

		$show_on_page = get_option( 'rs_christmas_santa_awesome_santa_show_on_page', array() );
		if ( ! $this->is_page_allowed( $show_on_page ) ) {
			return;
		}

		$flying          = get_option( 'rs_christmas_santa_awesome_santa_flying', '0' );
		$flying_type     = sanitize_html_class( get_option( 'rs_christmas_santa_awesome_santa_flying_type', 'bounceIn' ) );
		$pop_up_type     = sanitize_file_name( get_option( 'rs_christmas_santa_pop_up_type', 'popup_11.png' ) );
		$pop_up_position = get_option( 'rs_christmas_santa_pop_up_position', '1' );
		$music_active    = get_option( 'rs_christmas_santa_music_activation', '0' );

		$img_url = RS_CHRISTMAS_SANTA_URL . 'public/images/pop-up/' . $pop_up_type;
		$btn_url = RS_CHRISTMAS_SANTA_URL . 'public/images/close-btn/x_button.png';

		$close_label = esc_attr__( 'Close', 'rs-christmas-santa' );
		$santa_alt   = esc_attr__( 'Christmas Santa', 'rs-christmas-santa' );

		if ( '1' === (string) $flying ) {
			printf(
				'<div id="rs_pop_up" class="rs_flying-santa animated %s">
					<button type="button" id="rs_pop_up_close" class="rs_pop-up-close" aria-label="%s">
						<img src="%s" alt="%s">
					</button>
					<img class="rs_pop-up-img" src="%s" alt="%s">
				</div>',
				esc_attr( $flying_type ),
				$close_label,
				esc_url( $btn_url ),
				$close_label,
				esc_url( $img_url ),
				$santa_alt
			);
		} else {
			$pos_class    = ( '1' === (string) $pop_up_position ) ? 'rs_pop-up-class-right' : 'rs_pop-up-class-left';
			$bottom_class = ( '1' === (string) $music_active ) ? 'rs_pop-up-bottom-m-music' : 'rs_pop-up-bottom-m';

			printf(
				'<div id="rs_pop_up" class="%s %s">
					<button type="button" id="rs_pop_up_close" class="rs_pop-up-close" aria-label="%s">
						<img src="%s" alt="%s">
					</button>
					<img class="rs_pop-up-img" src="%s" alt="%s">
				</div>',
				esc_attr( $pos_class ),
				esc_attr( $bottom_class ),
				$close_label,
				esc_url( $btn_url ),
				$close_label,
				esc_url( $img_url ),
				$santa_alt
			);
		}
	}

	/**
	 * Render festive music player on the front-end.
	 *
	 * @since 1.0.0
	 */
	public function show_audio() {
		if ( $this->should_skip() ) {
			return;
		}

		$music_activation = get_option( 'rs_christmas_santa_music_activation', '0' );
		if ( '1' !== (string) $music_activation ) {
			return;
		}

		$music_show_on_page = get_option( 'rs_christmas_santa_music_show_on_page', array() );
		if ( ! $this->is_page_allowed( $music_show_on_page ) ) {
			return;
		}

		$music_item = sanitize_file_name( get_option( 'rs_christmas_santa_music_item', 'jingle-bells.mp3' ) );
		if ( empty( $music_item ) || '0' === $music_item ) {
			$music_item = 'jingle-bells.mp3';
		}

		$audio_url = RS_CHRISTMAS_SANTA_URL . 'public/mp3/' . $music_item;
		$btn_url   = RS_CHRISTMAS_SANTA_URL . 'public/images/close-btn/x_button.png';

		?>
		<div id="rs_audio_div" class="rs_audio">
			<button type="button" id="rs_audio_close" aria-label="<?php esc_attr_e( 'Close Music', 'rs-christmas-santa' ); ?>">
				<img src="<?php echo esc_url( $btn_url ); ?>" alt="<?php esc_attr_e( 'Close', 'rs-christmas-santa' ); ?>">
			</button>
			<audio id="mytrack" preload="metadata">
				<source src="<?php echo esc_url( $audio_url ); ?>" type="audio/mpeg">
			</audio>
			<nav class="rs_audio-nav">
				<button type="button" id="rs_playButton" aria-label="<?php esc_attr_e( 'Play / Pause', 'rs-christmas-santa' ); ?>"></button>
				<div class="rs_audio-timeline">
					<div id="rs_defaultBar"><div id="rs_progressBar"></div></div>
					<div class="rs_audio-time-wrap">
						<span id="rs_currentTime">0:00</span>
						<span id="rs_fullDuration">0:00</span>
					</div>
				</div>
			</nav>
		</div>
		<?php
	}

	/**
	 * Render holiday announcement banner if enabled.
	 *
	 * @since 1.1.0
	 */
	public function show_banner() {
		if ( is_admin() || ! $this->is_schedule_active() ) {
			return;
		}

		$banner_active = get_option( 'rs_christmas_santa_banner_active', '0' );
		if ( '1' !== (string) $banner_active ) {
			return;
		}

		$banner_text      = get_option( 'rs_christmas_santa_banner_text', __( '🎅 Merry Christmas & Happy Holidays!', 'rs-christmas-santa' ) );
		$banner_link_text = get_option( 'rs_christmas_santa_banner_link_text', '' );
		$banner_link_url  = get_option( 'rs_christmas_santa_banner_link_url', '' );

		?>
		<div id="rs_xmas_announcement_bar" class="sticky-top">
			<span><?php echo esc_html( $banner_text ); ?></span>
			<?php if ( ! empty( $banner_link_text ) && ! empty( $banner_link_url ) ) : ?>
				<a href="<?php echo esc_url( $banner_link_url ); ?>"><?php echo esc_html( $banner_link_text ); ?> &raquo;</a>
			<?php endif; ?>
			<button type="button" id="rs_xmas_banner_close" aria-label="<?php esc_attr_e( 'Dismiss Banner', 'rs-christmas-santa' ); ?>">&times;</button>
		</div>
		<?php
	}

	/**
	 * Render Christmas Lights on the front-end.
	 *
	 * Outputs pure CSS animated string lights. All HTML is generated
	 * internally — no user input is used in the markup.
	 *
	 * @since 1.2.0
	 */
	public function show_lights() {
		if ( $this->should_skip() ) {
			return;
		}

		$lights_active = get_option( 'rs_christmas_santa_lights_active', '0' );
		if ( '1' !== (string) $lights_active ) {
			return;
		}

		$style    = sanitize_key( get_option( 'rs_christmas_santa_lights_style', 'classic' ) );
		$color    = sanitize_key( get_option( 'rs_christmas_santa_lights_color', 'multicolor' ) );
		$position = sanitize_key( get_option( 'rs_christmas_santa_lights_position', 'top' ) );

		$allowed_styles = array( 'classic', 'c9', 'round', 'star', 'icicle' );
		if ( ! in_array( $style, $allowed_styles, true ) ) {
			$style = 'classic';
		}

		$allowed_colors = array( 'multicolor', 'warm', 'redgreen', 'bluesilver', 'gold' );
		if ( ! in_array( $color, $allowed_colors, true ) ) {
			$color = 'multicolor';
		}

		// Generate bulb <li> elements. Safe: internally generated, no user input.
		$bulb_count = 30;
		$bulbs_html = '';
		$is_star    = ( 'star' === $style );
		for ( $i = 0; $i < $bulb_count; $i++ ) {
			$bulbs_html .= $is_star
				? '<li><span class="rs-star-inner"></span></li>'
				: '<li></li>';
		}

		$classes = sprintf(
			'rs-xmas-lights rs-xmas-lights--%s rs-xmas-lights--%s',
			esc_attr( $style ),
			esc_attr( $color )
		);

		// Top lights.
		echo '<div class="' . $classes . '" aria-hidden="true">';  // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- classes built from whitelisted values above.
		echo '<ul>' . $bulbs_html . '</ul>';  // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- internally generated HTML.
		echo '</div>';

		// Bottom lights if position is "both".
		if ( 'both' === $position ) {
			echo '<div class="' . $classes . ' rs-xmas-lights--bottom" aria-hidden="true">';  // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '<ul>' . $bulbs_html . '</ul>';  // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</div>';
		}
	}

	/**
	 * Register countdown shortcode.
	 *
	 * @since 1.0.0
	 */
	public function register_countdown_shortcode() {
		add_shortcode( 'rs_christmas_santa_count_down', array( $this, 'render_countdown_shortcode' ) );
	}

	/**
	 * Shortcode callback for Christmas Countdown.
	 *
	 * Uses the centralized date helper for calculations.
	 *
	 * @since 1.0.0
	 * @param array $atts Shortcode attributes (unused).
	 * @return string Countdown HTML.
	 */
	public function render_countdown_shortcode( $atts ) {
		$countdown_active = get_option( 'rs_christmas_santa_countdown_active', '1' );
		if ( '1' !== (string) $countdown_active ) {
			return '';
		}

		$before_text    = get_option( 'rs_christmas_santa_countdown_before_text', __( 'Christmas in', 'rs-christmas-santa' ) );
		$after_text     = get_option( 'rs_christmas_santa_countdown_after_text', __( 'Days Left', 'rs-christmas-santa' ) );
		$countdown_type = sanitize_file_name( get_option( 'rs_christmas_santa_countdown_type', 'count-down-1.png' ) );
		$img_url        = RS_CHRISTMAS_SANTA_URL . 'public/images/count-down/' . $countdown_type;

		$display_text = Rs_Christmas_Santa_Date_Helper::get_countdown_text( esc_html( $after_text ) );

		ob_start();
		?>
		<div class="rs_count-down-main">
			<div class="rs_cr-count-down">
				<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr__( 'Christmas Countdown', 'rs-christmas-santa' ); ?>">
				<div class="rs_cr-count-down-content">
					<p>
						<?php if ( ! empty( $before_text ) ) : ?>
							<span><?php echo esc_html( $before_text ); ?></span>
						<?php endif; ?>
						<strong><?php echo esc_html( $display_text ); ?></strong>
					</p>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	// =========================================================================
	// Asset Enqueue
	// =========================================================================

	/**
	 * Register the stylesheets for the public-facing side.
	 *
	 * Only enqueues feature-specific CSS when that feature is enabled,
	 * keeping the page weight minimal.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_styles() {
		if ( is_admin() ) {
			return;
		}

		$base_url = RS_CHRISTMAS_SANTA_URL . 'public/';

		wp_enqueue_style(
			$this->plugin_name . '-animate',
			$base_url . 'css/animate.css',
			array(),
			$this->version,
			'all'
		);

		wp_enqueue_style(
			$this->plugin_name,
			$base_url . 'css/rs-christmas-santa-public.css',
			array(),
			$this->version,
			'all'
		);

		// Christmas Lights CSS — only when enabled.
		if ( '1' === (string) get_option( 'rs_christmas_santa_lights_active', '0' ) && ! $this->is_mobile_hidden() && $this->is_schedule_active() ) {
			wp_enqueue_style(
				$this->plugin_name . '-lights',
				$base_url . 'css/christmas-lights.css',
				array(),
				$this->version,
				'all'
			);
		}

		// Sleigh CSS — only when enabled.
		if ( '1' === (string) get_option( 'rs_christmas_santa_sleigh_active', '0' ) && ! $this->is_mobile_hidden() && $this->is_schedule_active() ) {
			wp_enqueue_style(
				$this->plugin_name . '-sleigh',
				$base_url . 'css/sleigh.css',
				array(),
				$this->version,
				'all'
			);
		}
	}

	/**
	 * Register JavaScript for the public-facing side.
	 *
	 * All scripts are vanilla JS with zero external dependencies.
	 * Feature scripts are conditionally loaded only when enabled.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_scripts() {
		if ( is_admin() ) {
			return;
		}

		$base_url = RS_CHRISTMAS_SANTA_URL . 'public/';

		// Core public script (popup close, banner dismiss).
		wp_enqueue_script(
			$this->plugin_name,
			$base_url . 'js/rs-christmas-santa-public.js',
			array(),
			$this->version,
			true
		);

		// Audio player.
		if ( '1' === (string) get_option( 'rs_christmas_santa_music_activation', '0' ) ) {
			wp_enqueue_script(
				$this->plugin_name . '-audio',
				$base_url . 'js/audio.js',
				array(),
				$this->version,
				true
			);
		}

		// Snowfall.
		if ( '1' === (string) get_option( 'rs_christmas_santa_snow_active', '0' ) && ! $this->is_mobile_hidden() && $this->is_schedule_active() ) {
			wp_enqueue_script(
				$this->plugin_name . '-snow',
				$base_url . 'js/snow.js',
				array(),
				$this->version,
				true
			);

			$density_map = array( 'light' => 45, 'medium' => 85, 'heavy' => 160 );
			$density     = get_option( 'rs_christmas_santa_snow_density', 'medium' );
			$flake_count = isset( $density_map[ $density ] ) ? $density_map[ $density ] : 85;

			wp_localize_script( $this->plugin_name . '-snow', 'rsChristmasSantaSnowConfig', array(
				'enabled'    => true,
				'flakeCount' => $flake_count,
				'color'      => sanitize_hex_color( get_option( 'rs_christmas_santa_snow_color', '#ffffff' ) ) ?: '#ffffff',
			) );
		}

		// Cursor Trail.
		if ( '1' === (string) get_option( 'rs_christmas_santa_cursor_active', '0' ) && ! $this->is_mobile_hidden() && $this->is_schedule_active() ) {
			wp_enqueue_script(
				$this->plugin_name . '-cursor-trail',
				$base_url . 'js/cursor-trail.js',
				array(),
				$this->version,
				true
			);

			wp_localize_script( $this->plugin_name . '-cursor-trail', 'rsChristmasCursorConfig', array(
				'enabled' => true,
				'style'   => sanitize_key( get_option( 'rs_christmas_santa_cursor_style', 'snowflakes' ) ),
			) );
		}

		// Sleigh Fly-Across.
		if ( '1' === (string) get_option( 'rs_christmas_santa_sleigh_active', '0' ) && ! $this->is_mobile_hidden() && $this->is_schedule_active() ) {
			wp_enqueue_script(
				$this->plugin_name . '-sleigh',
				$base_url . 'js/sleigh.js',
				array(),
				$this->version,
				true
			);

			wp_localize_script( $this->plugin_name . '-sleigh', 'rsChristmasSleighConfig', array(
				'enabled'   => true,
				'direction' => sanitize_key( get_option( 'rs_christmas_santa_sleigh_direction', 'ltr' ) ),
				'interval'  => absint( get_option( 'rs_christmas_santa_sleigh_interval', 60 ) ),
				'speed'     => sanitize_text_field( get_option( 'rs_christmas_santa_sleigh_speed', '12s' ) ),
			) );
		}

		// Confetti Burst.
		if ( '1' === (string) get_option( 'rs_christmas_santa_confetti_active', '0' ) && $this->is_schedule_active() ) {
			wp_enqueue_script(
				$this->plugin_name . '-confetti',
				$base_url . 'js/confetti.js',
				array(),
				$this->version,
				true
			);

			wp_localize_script( $this->plugin_name . '-confetti', 'rsChristmasConfettiConfig', array(
				'enabled' => true,
				'delay'   => 800,
				'colors'  => array( '#ff4136', '#2ecc40', '#ffd700', '#0074d9', '#ff851b', '#b10dc9', '#ffffff' ),
			) );
		}
	}
}
