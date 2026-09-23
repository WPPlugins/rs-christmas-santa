<?php

/**
 * Fired when the plugin is uninstalled.
 *
 * @package    Rs_Christmas_Santa
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$options_to_delete = array(
	'rs_christmas_santa_pop_up_type',
	'rs_christmas_santa_pop_up_position',
	'rs_christmas_santa_awesome_santa',
	'rs_christmas_santa_awesome_santa_flying',
	'rs_christmas_santa_awesome_santa_flying_type',
	'rs_christmas_santa_awesome_santa_show_on_page',
	'rs_christmas_santa_music_item',
	'rs_christmas_santa_music_activation',
	'rs_christmas_santa_music_show_on_page',
	'rs_music_show_on_page', // Legacy key — clean up from pre-1.2.0 installs.
	'rs_christmas_santa_countdown_active',
	'rs_christmas_santa_countdown_type',
	'rs_christmas_santa_countdown_before_text',
	'rs_christmas_santa_countdown_after_text',
	'rs_christmas_santa_snow_active',
	'rs_christmas_santa_snow_density',
	'rs_christmas_santa_snow_color',
	'rs_christmas_santa_banner_active',
	'rs_christmas_santa_banner_text',
	'rs_christmas_santa_banner_link_text',
	'rs_christmas_santa_banner_link_url',
	'rs_christmas_santa_disable_mobile',
	'rs_christmas_santa_schedule_active',
	'rs_christmas_santa_schedule_before_date',
	// v1.2.0 — Christmas Lights
	'rs_christmas_santa_lights_active',
	'rs_christmas_santa_lights_style',
	'rs_christmas_santa_lights_color',
	'rs_christmas_santa_lights_position',
	// v1.2.0 — Cursor Trail
	'rs_christmas_santa_cursor_active',
	'rs_christmas_santa_cursor_style',
	// v1.2.0 — Sleigh
	'rs_christmas_santa_sleigh_active',
	'rs_christmas_santa_sleigh_direction',
	'rs_christmas_santa_sleigh_interval',
	'rs_christmas_santa_sleigh_speed',
	// v1.2.0 — Confetti
	'rs_christmas_santa_confetti_active',
);

foreach ( $options_to_delete as $option ) {
	delete_option( $option );
}
