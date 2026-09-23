<?php

/**
 * Fired during plugin activation
 *
 * @package    Rs_Christmas_Santa
 * @subpackage Rs_Christmas_Santa/includes
 * @author     Khorshed Alam <robelsust@gmail.com>
 */
class Rs_Christmas_Santa_Activator {

	/**
	 * Plugin activation method
	 */
	public static function activate() {
		$default_options = array(
			'rs_christmas_santa_pop_up_type'              => 'popup_11.png',
			'rs_christmas_santa_pop_up_position'          => 1,
			'rs_christmas_santa_awesome_santa'            => 0,
			'rs_christmas_santa_awesome_santa_flying'     => 0,
			'rs_christmas_santa_awesome_santa_flying_type' => 'bounceIn',
			'rs_christmas_santa_music_item'               => 'jingle-bells.mp3',
			'rs_christmas_santa_music_activation'         => 0,
			'rs_christmas_santa_countdown_active'         => 1,
			'rs_christmas_santa_countdown_type'           => 'count-down-1.png',
			'rs_christmas_santa_countdown_before_text'    => __( 'Christmas in', 'rs-christmas-santa' ),
			'rs_christmas_santa_countdown_after_text'     => __( 'Days Left', 'rs-christmas-santa' ),
			'rs_christmas_santa_snow_active'              => 0,
			'rs_christmas_santa_snow_density'             => 'medium',
			'rs_christmas_santa_snow_color'               => '#ffffff',
			'rs_christmas_santa_banner_active'            => 0,
			'rs_christmas_santa_banner_text'              => __( '🎅 Merry Christmas & Happy Holidays!', 'rs-christmas-santa' ),
			'rs_christmas_santa_banner_link_text'         => '',
			'rs_christmas_santa_banner_link_url'          => '',
			'rs_christmas_santa_disable_mobile'           => 0,
			'rs_christmas_santa_schedule_active'          => 0,
			'rs_christmas_santa_schedule_before_date'     => '10 days',
			// v1.2.0 — Christmas Lights
			'rs_christmas_santa_lights_active'            => 0,
			'rs_christmas_santa_lights_style'             => 'classic',
			'rs_christmas_santa_lights_color'             => 'multicolor',
			'rs_christmas_santa_lights_position'          => 'top',
			// v1.2.0 — Cursor Trail
			'rs_christmas_santa_cursor_active'            => 0,
			'rs_christmas_santa_cursor_style'             => 'snowflakes',
			// v1.2.0 — Sleigh Fly-Across
			'rs_christmas_santa_sleigh_active'            => 0,
			'rs_christmas_santa_sleigh_direction'         => 'ltr',
			'rs_christmas_santa_sleigh_interval'          => 60,
			'rs_christmas_santa_sleigh_speed'             => '12s',
			// v1.2.0 — Confetti Burst
			'rs_christmas_santa_confetti_active'          => 0,
		);

		foreach ( $default_options as $option => $value ) {
			if ( false === get_option( $option ) ) {
				add_option( $option, $value );
			}
		}

		// Migrate renamed option key from pre-1.2.0 installs.
		$old_music_pages = get_option( 'rs_music_show_on_page', false );
		if ( false !== $old_music_pages && false === get_option( 'rs_christmas_santa_music_show_on_page' ) ) {
			add_option( 'rs_christmas_santa_music_show_on_page', $old_music_pages );
			delete_option( 'rs_music_show_on_page' );
		}
	}
}
