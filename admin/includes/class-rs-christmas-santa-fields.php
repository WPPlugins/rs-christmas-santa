<?php

/**
 * Settings field render callbacks for the Rs Christmas Santa admin.
 *
 * Each public method renders the HTML for one settings field.
 * All methods follow the WordPress Settings API render callback signature.
 *
 * @since      1.0.0
 * @package    Rs_Christmas_Santa
 * @subpackage Rs_Christmas_Santa/admin/includes
 */
class Rs_Christmas_Santa_Fields {

	// =========================================================================
	// Sanitizers
	// =========================================================================

	/**
	 * Sanitize an array of integers.
	 *
	 * @since 1.0.0
	 * @param mixed $input Raw input value.
	 * @return array Sanitized array of non-negative integers.
	 */
	public function sanitize_array_int( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}
		return array_map( 'absint', $input );
	}

	// =========================================================================
	// Santa Pop-Up Fields
	// =========================================================================

	/**
	 * @since 1.0.0
	 */
	public function render_awesome_santa_field() {
		$val = get_option( 'rs_christmas_santa_awesome_santa', '0' );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_awesome_santa" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Display floating Santa avatar on website.', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.0.0
	 */
	public function render_pop_up_type_field() {
		$selected = get_option( 'rs_christmas_santa_pop_up_type', 'popup_11.png' );
		$path     = RS_CHRISTMAS_SANTA_DIR . 'public/images/pop-up';
		$url      = RS_CHRISTMAS_SANTA_URL . 'public/images/pop-up';
		$images   = file_exists( $path ) ? scandir( $path ) : array();

		echo '<div class="rs-grid-picker" id="rs_popup_picker">';
		$idx = 1;
		foreach ( $images as $img ) {
			if ( '.' === $img || '..' === $img || ! preg_match( '/\.(png|jpg|gif)$/i', $img ) ) {
				continue;
			}
			$is_checked = ( $selected === $img );
			?>
			<div class="rs-picker-item <?php echo $is_checked ? 'selected' : ''; ?>">
				<label>
					<input type="radio" name="rs_christmas_santa_pop_up_type" value="<?php echo esc_attr( $img ); ?>" <?php checked( $is_checked ); ?> data-preview-url="<?php echo esc_url( $url . '/' . $img ); ?>">
					<div class="rs-picker-thumb">
						<img src="<?php echo esc_url( $url . '/' . $img ); ?>" alt="Santa <?php echo esc_attr( $idx ); ?>">
					</div>
					<span class="rs-picker-label"><?php echo esc_html( sprintf( __( 'Style %d', 'rs-christmas-santa' ), $idx ) ); ?></span>
				</label>
			</div>
			<?php
			$idx++;
		}
		echo '</div>';
	}

	/**
	 * @since 1.0.0
	 */
	public function render_pop_up_position_field() {
		$val = get_option( 'rs_christmas_santa_pop_up_position', '1' );
		?>
		<div class="rs-radio-group">
			<label class="rs-radio-btn">
				<input type="radio" name="rs_christmas_santa_pop_up_position" value="1" <?php checked( $val, 1 ); ?>>
				<span>📍 <?php esc_html_e( 'Bottom Right Corner', 'rs-christmas-santa' ); ?></span>
			</label>
			<label class="rs-radio-btn">
				<input type="radio" name="rs_christmas_santa_pop_up_position" value="2" <?php checked( $val, 2 ); ?>>
				<span>📍 <?php esc_html_e( 'Bottom Left Corner', 'rs-christmas-santa' ); ?></span>
			</label>
		</div>
		<?php
	}

	/**
	 * @since 1.0.0
	 */
	public function render_santa_flying_field() {
		$val = get_option( 'rs_christmas_santa_awesome_santa_flying', '0' );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_awesome_santa_flying" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Enable continuous flying animation loop for Santa.', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.0.0
	 */
	public function render_flying_type_field() {
		$val     = get_option( 'rs_christmas_santa_awesome_santa_flying_type', 'bounceIn' );
		$options = array(
			__( 'Attention Seekers', 'rs-christmas-santa' ) => array( 'bounce', 'flash', 'pulse', 'rubberBand', 'shake', 'swing', 'tada', 'wobble', 'jello', 'heartBeat' ),
			__( 'Bouncing', 'rs-christmas-santa' )          => array( 'bounceIn', 'bounceInDown', 'bounceInLeft', 'bounceInRight', 'bounceInUp' ),
			__( 'Fading', 'rs-christmas-santa' )            => array( 'fadeIn', 'fadeInDown', 'fadeInLeft', 'fadeInRight', 'fadeInUp' ),
			__( 'Sliding & Zooming', 'rs-christmas-santa' ) => array( 'slideInUp', 'slideInDown', 'slideInLeft', 'slideInRight', 'zoomIn', 'zoomInDown', 'zoomInLeft', 'zoomInRight' ),
			__( 'Specials', 'rs-christmas-santa' )          => array( 'jackInTheBox', 'rollIn' ),
		);
		?>
		<select name="rs_christmas_santa_awesome_santa_flying_type" class="rs-select">
			<?php foreach ( $options as $group_label => $animations ) : ?>
				<optgroup label="<?php echo esc_attr( $group_label ); ?>">
					<?php foreach ( $animations as $anim ) : ?>
						<option value="<?php echo esc_attr( $anim ); ?>" <?php selected( $val, $anim ); ?>><?php echo esc_html( $anim ); ?></option>
					<?php endforeach; ?>
				</optgroup>
			<?php endforeach; ?>
		</select>
		<?php
	}

	/**
	 * @since 1.1.0
	 */
	public function render_disable_mobile_field() {
		$val = get_option( 'rs_christmas_santa_disable_mobile', '0' );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_disable_mobile" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Hide festive popup and effects on mobile phones for cleaner navigation.', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.0.0
	 */
	public function render_santa_show_on_page_field() {
		$pages    = get_pages( array( 'post_type' => 'page', 'post_status' => 'publish' ) );
		$selected = (array) get_option( 'rs_christmas_santa_awesome_santa_show_on_page', array() );
		?>
		<div class="rs-page-list-wrap">
			<p class="field-desc"><?php esc_html_e( 'Leave all unchecked to display on all pages.', 'rs-christmas-santa' ); ?></p>
			<div class="rs-page-checkbox-grid">
				<?php foreach ( $pages as $page ) : ?>
					<label class="rs-checkbox-label">
						<input type="checkbox" name="rs_christmas_santa_awesome_santa_show_on_page[]" value="<?php echo esc_attr( $page->ID ); ?>" <?php checked( in_array( $page->ID, $selected, false ) ); ?>>
						<span><?php echo esc_html( $page->post_title ?: '#' . $page->ID ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

	// =========================================================================
	// Music Fields
	// =========================================================================

	/**
	 * @since 1.0.0
	 */
	public function render_music_activation_field() {
		$val = get_option( 'rs_christmas_santa_music_activation', '0' );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_music_activation" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Show holiday background music player at the bottom of the screen.', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.0.0
	 */
	public function render_music_item_field() {
		$selected = get_option( 'rs_christmas_santa_music_item', 'jingle-bells.mp3' );
		$dir      = RS_CHRISTMAS_SANTA_DIR . 'public/mp3';
		$files    = file_exists( $dir ) ? scandir( $dir ) : array();

		$tracks = array();
		foreach ( $files as $f ) {
			if ( preg_match( '/\.mp3$/i', $f ) ) {
				$tracks[] = $f;
			}
		}

		if ( empty( $tracks ) ) {
			$tracks = array( 'jingle-bells.mp3', 'we-wish-you.mp3', 'silent-night.mp3', 'deck-the-halls.mp3' );
		}
		?>
		<select name="rs_christmas_santa_music_item" class="rs-select">
			<?php foreach ( $tracks as $track ) : ?>
				<?php $label = ucwords( str_replace( array( '-', '_' ), ' ', pathinfo( $track, PATHINFO_FILENAME ) ) ); ?>
				<option value="<?php echo esc_attr( $track ); ?>" <?php selected( $selected, $track ); ?>>
					🎵 <?php echo esc_html( $label ); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	/**
	 * @since 1.0.0
	 */
	public function render_music_show_on_page_field() {
		$pages    = get_pages( array( 'post_type' => 'page', 'post_status' => 'publish' ) );
		$selected = (array) get_option( 'rs_christmas_santa_music_show_on_page', array() );
		?>
		<div class="rs-page-list-wrap">
			<p class="field-desc"><?php esc_html_e( 'Leave all unchecked to display on all pages.', 'rs-christmas-santa' ); ?></p>
			<div class="rs-page-checkbox-grid">
				<?php foreach ( $pages as $page ) : ?>
					<label class="rs-checkbox-label">
						<input type="checkbox" name="rs_christmas_santa_music_show_on_page[]" value="<?php echo esc_attr( $page->ID ); ?>" <?php checked( in_array( $page->ID, $selected, false ) ); ?>>
						<span><?php echo esc_html( $page->post_title ?: '#' . $page->ID ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

	// =========================================================================
	// Snowfall Fields
	// =========================================================================

	/**
	 * @since 1.1.0
	 */
	public function render_snow_active_field() {
		$val = get_option( 'rs_christmas_santa_snow_active', '0' );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_snow_active" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Activate a realistic, smooth 60fps snowfall effect across your whole website.', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.1.0
	 */
	public function render_snow_density_field() {
		$val = get_option( 'rs_christmas_santa_snow_density', 'medium' );
		?>
		<select name="rs_christmas_santa_snow_density" class="rs-select">
			<option value="light" <?php selected( $val, 'light' ); ?>><?php esc_html_e( '❄️ Light Snowfall (Gentle)', 'rs-christmas-santa' ); ?></option>
			<option value="medium" <?php selected( $val, 'medium' ); ?>><?php esc_html_e( '❄️❄️ Medium Snowfall (Festive)', 'rs-christmas-santa' ); ?></option>
			<option value="heavy" <?php selected( $val, 'heavy' ); ?>><?php esc_html_e( '❄️❄️❄️ Heavy Blizzard (Winter Wonder)', 'rs-christmas-santa' ); ?></option>
		</select>
		<?php
	}

	/**
	 * @since 1.1.0
	 */
	public function render_snow_color_field() {
		$val = get_option( 'rs_christmas_santa_snow_color', '#ffffff' );
		?>
		<input type="color" name="rs_christmas_santa_snow_color" value="<?php echo esc_attr( $val ); ?>" class="rs-color-input">
		<span class="field-desc"><?php esc_html_e( 'Default is white (#ffffff).', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	// =========================================================================
	// Christmas Lights Fields
	// =========================================================================

	/**
	 * @since 1.2.0
	 */
	public function render_lights_active_field() {
		$val = absint( get_option( 'rs_christmas_santa_lights_active', '0' ) );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_lights_active" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Display animated string lights hanging along the top of your website.', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.2.0
	 */
	public function render_lights_style_field() {
		$val    = get_option( 'rs_christmas_santa_lights_style', 'classic' );
		$styles = array(
			'classic' => __( 'Classic Bulbs', 'rs-christmas-santa' ),
			'c9'      => __( 'C9 / Large Bulbs', 'rs-christmas-santa' ),
			'round'   => __( 'Round / Globe', 'rs-christmas-santa' ),
			'star'    => __( 'Star-Shaped', 'rs-christmas-santa' ),
			'icicle'  => __( 'Icicle Drops', 'rs-christmas-santa' ),
		);
		?>
		<select name="rs_christmas_santa_lights_style" class="rs-select">
			<?php foreach ( $styles as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $val, $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	/**
	 * @since 1.2.0
	 */
	public function render_lights_color_field() {
		$val    = get_option( 'rs_christmas_santa_lights_color', 'multicolor' );
		$colors = array(
			'multicolor' => __( '🌈 Multicolor', 'rs-christmas-santa' ),
			'warm'       => __( '🔥 Warm White', 'rs-christmas-santa' ),
			'redgreen'   => __( '🎄 Red & Green', 'rs-christmas-santa' ),
			'bluesilver' => __( '❄️ Blue & Silver', 'rs-christmas-santa' ),
			'gold'       => __( '⭐ Gold', 'rs-christmas-santa' ),
		);
		?>
		<select name="rs_christmas_santa_lights_color" class="rs-select">
			<?php foreach ( $colors as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $val, $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	/**
	 * @since 1.2.0
	 */
	public function render_lights_position_field() {
		$val       = get_option( 'rs_christmas_santa_lights_position', 'top' );
		$positions = array(
			'top'  => __( 'Top Edge Only', 'rs-christmas-santa' ),
			'both' => __( 'Top + Bottom Edges', 'rs-christmas-santa' ),
		);
		?>
		<select name="rs_christmas_santa_lights_position" class="rs-select">
			<?php foreach ( $positions as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $val, $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	// =========================================================================
	// Cursor Trail Fields
	// =========================================================================

	/**
	 * @since 1.2.0
	 */
	public function render_cursor_active_field() {
		$val = absint( get_option( 'rs_christmas_santa_cursor_active', '0' ) );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_cursor_active" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Show a festive particle trail following the mouse cursor. Automatically hidden on touch devices.', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.2.0
	 */
	public function render_cursor_style_field() {
		$val    = get_option( 'rs_christmas_santa_cursor_style', 'snowflakes' );
		$styles = array(
			'snowflakes' => __( '❄️ Snowflakes', 'rs-christmas-santa' ),
			'stars'      => __( '⭐ Stars', 'rs-christmas-santa' ),
			'sparkles'   => __( '✨ Sparkles', 'rs-christmas-santa' ),
		);
		?>
		<select name="rs_christmas_santa_cursor_style" class="rs-select">
			<?php foreach ( $styles as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $val, $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	// =========================================================================
	// Sleigh Fields
	// =========================================================================

	/**
	 * @since 1.2.0
	 */
	public function render_sleigh_active_field() {
		$val = absint( get_option( 'rs_christmas_santa_sleigh_active', '0' ) );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_sleigh_active" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Periodically fly Santa\'s sleigh with reindeer across the screen.', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.2.0
	 */
	public function render_sleigh_direction_field() {
		$val = get_option( 'rs_christmas_santa_sleigh_direction', 'ltr' );
		?>
		<select name="rs_christmas_santa_sleigh_direction" class="rs-select">
			<option value="ltr" <?php selected( $val, 'ltr' ); ?>><?php esc_html_e( '← Left to Right →', 'rs-christmas-santa' ); ?></option>
			<option value="rtl" <?php selected( $val, 'rtl' ); ?>><?php esc_html_e( '→ Right to Left ←', 'rs-christmas-santa' ); ?></option>
		</select>
		<?php
	}

	/**
	 * @since 1.2.0
	 */
	public function render_sleigh_interval_field() {
		$val = absint( get_option( 'rs_christmas_santa_sleigh_interval', 60 ) );
		?>
		<input type="number" name="rs_christmas_santa_sleigh_interval" value="<?php echo esc_attr( $val ); ?>" min="15" max="600" step="5" class="small-text">
		<span class="field-desc"><?php esc_html_e( 'seconds between each sleigh flight (15–600).', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.2.0
	 */
	public function render_sleigh_speed_field() {
		$val    = get_option( 'rs_christmas_santa_sleigh_speed', '12s' );
		$speeds = array(
			'8s'  => __( 'Fast', 'rs-christmas-santa' ),
			'12s' => __( 'Normal', 'rs-christmas-santa' ),
			'18s' => __( 'Slow (Scenic)', 'rs-christmas-santa' ),
		);
		?>
		<select name="rs_christmas_santa_sleigh_speed" class="rs-select">
			<?php foreach ( $speeds as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $val, $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	// =========================================================================
	// Confetti Fields
	// =========================================================================

	/**
	 * @since 1.2.0
	 */
	public function render_confetti_active_field() {
		$val = absint( get_option( 'rs_christmas_santa_confetti_active', '0' ) );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_confetti_active" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Trigger a celebratory confetti explosion when a visitor first arrives during the holiday season. Fires once per session.', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	// =========================================================================
	// Banner Fields
	// =========================================================================

	/**
	 * @since 1.1.0
	 */
	public function render_banner_active_field() {
		$val = get_option( 'rs_christmas_santa_banner_active', '0' );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_banner_active" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Show a sticky festive announcement bar at the top of your website.', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.1.0
	 */
	public function render_banner_text_field() {
		$val = get_option( 'rs_christmas_santa_banner_text', __( '🎅 Merry Christmas & Happy Holidays!', 'rs-christmas-santa' ) );
		?>
		<input type="text" name="rs_christmas_santa_banner_text" value="<?php echo esc_attr( $val ); ?>" class="regular-text">
		<?php
	}

	/**
	 * @since 1.1.0
	 */
	public function render_banner_link_text_field() {
		$val = get_option( 'rs_christmas_santa_banner_link_text', '' );
		?>
		<input type="text" name="rs_christmas_santa_banner_link_text" value="<?php echo esc_attr( $val ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'e.g. Shop Holiday Deals', 'rs-christmas-santa' ); ?>">
		<?php
	}

	/**
	 * @since 1.1.0
	 */
	public function render_banner_link_url_field() {
		$val = get_option( 'rs_christmas_santa_banner_link_url', '' );
		?>
		<input type="url" name="rs_christmas_santa_banner_link_url" value="<?php echo esc_attr( $val ); ?>" class="regular-text" placeholder="https://">
		<?php
	}

	// =========================================================================
	// Countdown Fields
	// =========================================================================

	/**
	 * @since 1.0.0
	 */
	public function render_countdown_active_field() {
		$val = get_option( 'rs_christmas_santa_countdown_active', '1' );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_countdown_active" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Enable countdown shortcode [rs_christmas_santa_count_down].', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.0.0
	 */
	public function render_countdown_before_text_field() {
		$val = get_option( 'rs_christmas_santa_countdown_before_text', __( 'Christmas in', 'rs-christmas-santa' ) );
		?>
		<input type="text" name="rs_christmas_santa_countdown_before_text" value="<?php echo esc_attr( $val ); ?>" class="regular-text">
		<?php
	}

	/**
	 * @since 1.0.0
	 */
	public function render_countdown_after_text_field() {
		$val = get_option( 'rs_christmas_santa_countdown_after_text', __( 'Days Left', 'rs-christmas-santa' ) );
		?>
		<input type="text" name="rs_christmas_santa_countdown_after_text" value="<?php echo esc_attr( $val ); ?>" class="regular-text">
		<?php
	}

	/**
	 * @since 1.0.0
	 */
	public function render_countdown_type_field() {
		$selected = get_option( 'rs_christmas_santa_countdown_type', 'count-down-1.png' );
		$path     = RS_CHRISTMAS_SANTA_DIR . 'public/images/count-down';
		$url      = RS_CHRISTMAS_SANTA_URL . 'public/images/count-down';
		$images   = file_exists( $path ) ? scandir( $path ) : array();

		echo '<div class="rs-grid-picker" id="rs_countdown_picker">';
		$idx = 1;
		foreach ( $images as $img ) {
			if ( '.' === $img || '..' === $img || ! preg_match( '/\.(png|jpg|gif)$/i', $img ) ) {
				continue;
			}
			$is_checked = ( $selected === $img );
			?>
			<div class="rs-picker-item <?php echo $is_checked ? 'selected' : ''; ?>">
				<label>
					<input type="radio" name="rs_christmas_santa_countdown_type" value="<?php echo esc_attr( $img ); ?>" <?php checked( $is_checked ); ?> data-preview-url="<?php echo esc_url( $url . '/' . $img ); ?>">
					<div class="rs-picker-thumb">
						<img src="<?php echo esc_url( $url . '/' . $img ); ?>" alt="Countdown <?php echo esc_attr( $idx ); ?>">
					</div>
					<span class="rs-picker-label"><?php echo esc_html( sprintf( __( 'Theme %d', 'rs-christmas-santa' ), $idx ) ); ?></span>
				</label>
			</div>
			<?php
			$idx++;
		}
		echo '</div>';
	}

	// =========================================================================
	// Schedule Fields
	// =========================================================================

	/**
	 * @since 1.1.0
	 */
	public function render_schedule_active_field() {
		$val = get_option( 'rs_christmas_santa_schedule_active', '0' );
		?>
		<label class="rs-switch">
			<input type="checkbox" name="rs_christmas_santa_schedule_active" value="1" <?php checked( $val, 1 ); ?>>
			<span class="rs-slider"></span>
		</label>
		<span class="field-desc"><?php esc_html_e( 'Automatically activate all effects only within the chosen days/hours leading up to Christmas.', 'rs-christmas-santa' ); ?></span>
		<?php
	}

	/**
	 * @since 1.1.0
	 */
	public function render_schedule_before_date_field() {
		$val        = get_option( 'rs_christmas_santa_schedule_before_date', '10 days' );
		$time_units = array(
			'hour' => 23,
			'day'  => 30,
		);
		?>
		<select name="rs_christmas_santa_schedule_before_date" class="rs-select">
			<?php
			foreach ( $time_units as $unit => $max ) {
				for ( $i = 1; $i <= $max; $i++ ) {
					$label = $i . ' ' . $unit . ( $i > 1 ? 's' : '' );
					?>
					<option value="<?php echo esc_attr( $label ); ?>" <?php selected( $val, $label ); ?>>
						<?php echo esc_html( $label ); ?>
					</option>
					<?php
				}
			}
			?>
		</select>
		<?php
	}

	// =========================================================================
	// Pro Feature Fields
	// =========================================================================

	public function render_custom_mascot_field() {
		$url = (string) get_option( 'rs_santa_pro_custom_mascot_url', '' );
		?>
		<div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:14px;max-width:620px;">
			<div style="display:flex;gap:12px;align-items:center;margin-top:8px;">
				<input type="url" id="rs_santa_pro_custom_mascot_url" name="rs_santa_pro_custom_mascot_url" value="<?php echo esc_url( $url ); ?>" class="regular-text" placeholder="https://example.com/brand-mascot.png">
				<button type="button" id="rs_santa_custom_mascot_btn" class="button">
					<?php esc_html_e( 'Upload Artwork', 'rs-christmas-santa' ); ?>
				</button>
			</div>
			<?php if ( ! empty( $url ) ) : ?>
				<div style="margin-top:10px;">
					<img src="<?php echo esc_url( $url ); ?>" alt="Custom Mascot Preview" style="max-height:80px;border-radius:6px;border:1px solid #cbd5e1;padding:4px;background:#f8fafc;">
				</div>
			<?php endif; ?>
			<p class="description" style="margin-top:6px;"><?php esc_html_e( 'Upload your company mascot, branded logo character, or custom holiday avatar (.png, .webp, .svg) to replace the stock Santa.', 'rs-christmas-santa' ); ?></p>
		</div>
		<?php
	}

	public function render_custom_music_field() {
		$url = (string) get_option( 'rs_santa_pro_custom_music_url', '' );
		?>
		<div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:14px;max-width:620px;">
			<div style="display:flex;gap:12px;align-items:center;margin-top:8px;">
				<input type="url" id="rs_santa_pro_custom_music_url" name="rs_santa_pro_custom_music_url" value="<?php echo esc_url( $url ); ?>" class="regular-text" placeholder="https://example.com/holiday-jingle.mp3">
				<button type="button" id="rs_santa_custom_music_btn" class="button">
					<?php esc_html_e( 'Upload MP3', 'rs-christmas-santa' ); ?>
				</button>
			</div>
			<p class="description" style="margin-top:6px;"><?php esc_html_e( 'Upload your own custom MP3 holiday soundtrack via WordPress Media Library to replace the bundled tracks.', 'rs-christmas-santa' ); ?></p>
		</div>
		<?php
	}

	public function render_sleigh_drop_field() {
		$enabled = (int) get_option( 'rs_santa_pro_sleigh_drop', 0 );
		?>
		<div>
			<div style="margin-top:6px;">
				<label>
					<input type="checkbox" name="rs_santa_pro_sleigh_drop" value="1" <?php checked( $enabled, 1 ); ?>>
					<strong><?php esc_html_e( 'Enable Santa Flying Parachute Gift Drops', 'rs-christmas-santa' ); ?></strong>
				</label>
			</div>
			<p class="description"><?php esc_html_e( 'When the sleigh flies across the screen, Santa drops a floating parachute gift package. Clicking it opens a secret discount gift voucher for visitors!', 'rs-christmas-santa' ); ?></p>
		</div>
		<?php
	}

	public function render_gift_box_field() {
		$enabled  = (int) get_option( 'rs_santa_pro_gift_box_enable', 0 );
		$coupon   = (string) get_option( 'rs_santa_pro_gift_coupon', 'SANTA20' );
		$discount = (string) get_option( 'rs_santa_pro_gift_discount', 'Get 20% OFF Your Entire Holiday Order!' );
		?>
		<div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:16px;max-width:640px;">
			<div style="margin-top:6px;">
				<label>
					<input type="checkbox" name="rs_santa_pro_gift_box_enable" value="1" <?php checked( $enabled, 1 ); ?>>
					<strong><?php esc_html_e( 'Enable Floating Animated Gift Box Pop-Up', 'rs-christmas-santa' ); ?></strong>
				</label>
			</div>

			<div style="margin-top:12px;display:grid;grid-template-columns:1fr 1fr;gap:12px;">
				<div>
					<label><strong><?php esc_html_e( 'WooCommerce Coupon Code:', 'rs-christmas-santa' ); ?></strong></label>
					<input type="text" name="rs_santa_pro_gift_coupon" value="<?php echo esc_attr( $coupon ); ?>" class="widefat" placeholder="SANTA20" style="margin-top:4px;">
				</div>
				<div>
					<label><strong><?php esc_html_e( 'Reward Headline Text:', 'rs-christmas-santa' ); ?></strong></label>
					<input type="text" name="rs_santa_pro_gift_discount" value="<?php echo esc_attr( $discount ); ?>" class="widefat" placeholder="Get 20% OFF Your Order!" style="margin-top:4px;">
				</div>
			</div>
			<p class="description" style="margin-top:8px;"><?php esc_html_e( 'Places a gently bouncing, wrapped holiday gift box in the corner. When clicked, it bursts with confetti and reveals the exclusive discount voucher with 1-click clipboard copy!', 'rs-christmas-santa' ); ?></p>
		</div>
		<?php
	}

	public function render_exit_intent_field() {
		$enabled = (int) get_option( 'rs_santa_pro_exit_intent_enable', 0 );
		?>
		<div>
			<div style="margin-top:6px;">
				<label>
					<input type="checkbox" name="rs_santa_pro_exit_intent_enable" value="1" <?php checked( $enabled, 1 ); ?>>
					<strong><?php esc_html_e( 'Enable Exit-Intent Holiday Retention Modal', 'rs-christmas-santa' ); ?></strong>
				</label>
			</div>
			<p class="description"><?php esc_html_e( 'Detects when a visitor moves their cursor to close the browser tab and swoops in with Santa and a last-chance holiday discount to recover abandoning shoppers.', 'rs-christmas-santa' ); ?></p>
		</div>
		<?php
	}

	public function render_checkout_protect_field() {
		$protect = (int) get_option( 'rs_santa_pro_checkout_protect', 1 );
		?>
		<div>
			<div style="margin-top:6px;">
				<label>
					<input type="checkbox" name="rs_santa_pro_checkout_protect" value="1" <?php checked( $protect, 1 ); ?>>
					<strong><?php esc_html_e( 'Smart Checkout Protection: Automatically hide effects on WooCommerce Cart & Checkout', 'rs-christmas-santa' ); ?></strong>
				</label>
			</div>
			<p class="description"><?php esc_html_e( 'Suppresses all floating avatars, sleigh animations, music, and pop-ups on the checkout page to maximize sales conversions.', 'rs-christmas-santa' ); ?></p>
		</div>
		<?php
	}
}
