<?php

/**
 * Settings registration for the Rs Christmas Santa admin.
 *
 * Centralizes all register_setting, add_settings_section, and
 * add_settings_field calls. Field render callbacks are defined
 * in class-rs-christmas-santa-fields.php.
 *
 * @since      1.2.0
 * @package    Rs_Christmas_Santa
 * @subpackage Rs_Christmas_Santa/admin/includes
 */
class Rs_Christmas_Santa_Settings {

	/**
	 * The field renderer instance (provides all render_* callbacks).
	 *
	 * @since 1.2.0
	 * @var   Rs_Christmas_Santa_Fields
	 */
	private $fields;

	/**
	 * Constructor.
	 *
	 * @since 1.2.0
	 * @param Rs_Christmas_Santa_Fields $fields Field renderer instance.
	 */
	public function __construct( Rs_Christmas_Santa_Fields $fields ) {
		$this->fields = $fields;
	}

	/**
	 * Register all settings, sections, and fields.
	 *
	 * Capability check is handled by the WordPress Settings API combined
	 * with the menu page registration (`manage_options` capability).
	 *
	 * @since 1.0.0
	 */
	public function register() {

		// --- Santa Pop-Up ---
		register_setting( 'rs_christmas_santa_options_group', 'rs_christmas_santa_awesome_santa', 'absint' );
		register_setting( 'rs_christmas_santa_options_group', 'rs_christmas_santa_pop_up_type', 'sanitize_file_name' );
		register_setting( 'rs_christmas_santa_options_group', 'rs_christmas_santa_pop_up_position', 'absint' );
		register_setting( 'rs_christmas_santa_options_group', 'rs_christmas_santa_awesome_santa_flying', 'absint' );
		register_setting( 'rs_christmas_santa_options_group', 'rs_christmas_santa_awesome_santa_flying_type', 'sanitize_html_class' );
		register_setting( 'rs_christmas_santa_options_group', 'rs_christmas_santa_awesome_santa_show_on_page', array( $this->fields, 'sanitize_array_int' ) );
		register_setting( 'rs_christmas_santa_options_group', 'rs_christmas_santa_disable_mobile', 'absint' );
		if ( $is_pro ) {
			register_setting( 'rs_christmas_santa_options_group', 'rs_santa_pro_custom_mascot_url', 'esc_url_raw' );
		}

		add_settings_section( 'rs_christmas_santa_pop_up_section', __( 'Santa Pop-Up Settings', 'rs-christmas-santa' ), null, 'rs_christmas_santa_pop_up_option' );
		add_settings_field( 'rs_christmas_santa_awesome_santa', __( 'Enable Santa Pop-Up', 'rs-christmas-santa' ), array( $this->fields, 'render_awesome_santa_field' ), 'rs_christmas_santa_pop_up_option', 'rs_christmas_santa_pop_up_section' );
		if ( $is_pro ) {
			add_settings_field( 'rs_santa_pro_custom_mascot_url', __( 'Custom Brand Mascot Upload', 'rs-christmas-santa' ), array( $this->fields, 'render_custom_mascot_field' ), 'rs_christmas_santa_pop_up_option', 'rs_christmas_santa_pop_up_section' );
		}
		add_settings_field( 'rs_christmas_santa_pop_up_type', __( 'Santa Avatar Style', 'rs-christmas-santa' ), array( $this->fields, 'render_pop_up_type_field' ), 'rs_christmas_santa_pop_up_option', 'rs_christmas_santa_pop_up_section' );
		add_settings_field( 'rs_christmas_santa_pop_up_position', __( 'Screen Position', 'rs-christmas-santa' ), array( $this->fields, 'render_pop_up_position_field' ), 'rs_christmas_santa_pop_up_option', 'rs_christmas_santa_pop_up_section' );
		add_settings_field( 'rs_christmas_santa_awesome_santa_flying', __( 'Flying Santa Animation', 'rs-christmas-santa' ), array( $this->fields, 'render_santa_flying_field' ), 'rs_christmas_santa_pop_up_option', 'rs_christmas_santa_pop_up_section' );
		add_settings_field( 'rs_christmas_santa_awesome_santa_flying_type', __( 'Animation Effect', 'rs-christmas-santa' ), array( $this->fields, 'render_flying_type_field' ), 'rs_christmas_santa_pop_up_option', 'rs_christmas_santa_pop_up_section' );
		add_settings_field( 'rs_christmas_santa_disable_mobile', __( 'Mobile Devices', 'rs-christmas-santa' ), array( $this->fields, 'render_disable_mobile_field' ), 'rs_christmas_santa_pop_up_option', 'rs_christmas_santa_pop_up_section' );
		add_settings_field( 'rs_christmas_santa_awesome_santa_show_on_page', __( 'Display on Specific Pages', 'rs-christmas-santa' ), array( $this->fields, 'render_santa_show_on_page_field' ), 'rs_christmas_santa_pop_up_option', 'rs_christmas_santa_pop_up_section' );

		// --- Music ---
		register_setting( 'rs_christmas_santa_music_options_group', 'rs_christmas_santa_music_activation', 'absint' );
		register_setting( 'rs_christmas_santa_music_options_group', 'rs_christmas_santa_music_item', 'sanitize_file_name' );
		register_setting( 'rs_christmas_santa_music_options_group', 'rs_christmas_santa_music_show_on_page', array( $this->fields, 'sanitize_array_int' ) );
		if ( $is_pro ) {
			register_setting( 'rs_christmas_santa_music_options_group', 'rs_santa_pro_custom_music_url', 'esc_url_raw' );
		}

		add_settings_section( 'rs_christmas_santa_music_section', __( 'Holiday Music Settings', 'rs-christmas-santa' ), null, 'rs_christmas_santa_music_option' );
		add_settings_field( 'rs_christmas_santa_music_activation', __( 'Enable Music Player', 'rs-christmas-santa' ), array( $this->fields, 'render_music_activation_field' ), 'rs_christmas_santa_music_option', 'rs_christmas_santa_music_section' );
		if ( $is_pro ) {
			add_settings_field( 'rs_santa_pro_custom_music_url', __( 'Custom Holiday Music MP3 Upload', 'rs-christmas-santa' ), array( $this->fields, 'render_custom_music_field' ), 'rs_christmas_santa_music_option', 'rs_christmas_santa_music_section' );
		}
		add_settings_field( 'rs_christmas_santa_music_item', __( 'Select Christmas Track', 'rs-christmas-santa' ), array( $this->fields, 'render_music_item_field' ), 'rs_christmas_santa_music_option', 'rs_christmas_santa_music_section' );
		add_settings_field( 'rs_christmas_santa_music_show_on_page', __( 'Display on Specific Pages', 'rs-christmas-santa' ), array( $this->fields, 'render_music_show_on_page_field' ), 'rs_christmas_santa_music_option', 'rs_christmas_santa_music_section' );

		// --- Snowfall ---
		register_setting( 'rs_christmas_santa_snow_options_group', 'rs_christmas_santa_snow_active', 'absint' );
		register_setting( 'rs_christmas_santa_snow_options_group', 'rs_christmas_santa_snow_density', 'sanitize_key' );
		register_setting( 'rs_christmas_santa_snow_options_group', 'rs_christmas_santa_snow_color', 'sanitize_hex_color' );

		add_settings_section( 'rs_christmas_santa_snow_section', __( 'Snowfall Animation Settings', 'rs-christmas-santa' ), null, 'rs_christmas_santa_snow_option' );
		add_settings_field( 'rs_christmas_santa_snow_active', __( 'Enable Snowfall Effect', 'rs-christmas-santa' ), array( $this->fields, 'render_snow_active_field' ), 'rs_christmas_santa_snow_option', 'rs_christmas_santa_snow_section' );
		add_settings_field( 'rs_christmas_santa_snow_density', __( 'Snow Intensity', 'rs-christmas-santa' ), array( $this->fields, 'render_snow_density_field' ), 'rs_christmas_santa_snow_option', 'rs_christmas_santa_snow_section' );
		add_settings_field( 'rs_christmas_santa_snow_color', __( 'Snowflake Color', 'rs-christmas-santa' ), array( $this->fields, 'render_snow_color_field' ), 'rs_christmas_santa_snow_option', 'rs_christmas_santa_snow_section' );

		// --- Christmas Lights ---
		register_setting( 'rs_christmas_santa_lights_options_group', 'rs_christmas_santa_lights_active', 'absint' );
		register_setting( 'rs_christmas_santa_lights_options_group', 'rs_christmas_santa_lights_style', 'sanitize_key' );
		register_setting( 'rs_christmas_santa_lights_options_group', 'rs_christmas_santa_lights_color', 'sanitize_key' );
		register_setting( 'rs_christmas_santa_lights_options_group', 'rs_christmas_santa_lights_position', 'sanitize_key' );

		add_settings_section( 'rs_christmas_santa_lights_section', __( 'Christmas Lights / Fairy Lights', 'rs-christmas-santa' ), null, 'rs_christmas_santa_lights_option' );
		add_settings_field( 'rs_christmas_santa_lights_active', __( 'Enable Christmas Lights', 'rs-christmas-santa' ), array( $this->fields, 'render_lights_active_field' ), 'rs_christmas_santa_lights_option', 'rs_christmas_santa_lights_section' );
		add_settings_field( 'rs_christmas_santa_lights_style', __( 'Bulb Style', 'rs-christmas-santa' ), array( $this->fields, 'render_lights_style_field' ), 'rs_christmas_santa_lights_option', 'rs_christmas_santa_lights_section' );
		add_settings_field( 'rs_christmas_santa_lights_color', __( 'Color Scheme', 'rs-christmas-santa' ), array( $this->fields, 'render_lights_color_field' ), 'rs_christmas_santa_lights_option', 'rs_christmas_santa_lights_section' );
		add_settings_field( 'rs_christmas_santa_lights_position', __( 'Position', 'rs-christmas-santa' ), array( $this->fields, 'render_lights_position_field' ), 'rs_christmas_santa_lights_option', 'rs_christmas_santa_lights_section' );

		// --- Cursor Trail ---
		register_setting( 'rs_christmas_santa_cursor_options_group', 'rs_christmas_santa_cursor_active', 'absint' );
		register_setting( 'rs_christmas_santa_cursor_options_group', 'rs_christmas_santa_cursor_style', 'sanitize_key' );

		add_settings_section( 'rs_christmas_santa_cursor_section', __( 'Festive Cursor Trail', 'rs-christmas-santa' ), null, 'rs_christmas_santa_cursor_option' );
		add_settings_field( 'rs_christmas_santa_cursor_active', __( 'Enable Cursor Trail', 'rs-christmas-santa' ), array( $this->fields, 'render_cursor_active_field' ), 'rs_christmas_santa_cursor_option', 'rs_christmas_santa_cursor_section' );
		add_settings_field( 'rs_christmas_santa_cursor_style', __( 'Trail Particle Style', 'rs-christmas-santa' ), array( $this->fields, 'render_cursor_style_field' ), 'rs_christmas_santa_cursor_option', 'rs_christmas_santa_cursor_section' );

		// --- Sleigh ---
		register_setting( 'rs_christmas_santa_sleigh_options_group', 'rs_christmas_santa_sleigh_active', 'absint' );
		register_setting( 'rs_christmas_santa_sleigh_options_group', 'rs_christmas_santa_sleigh_direction', 'sanitize_key' );
		register_setting( 'rs_christmas_santa_sleigh_options_group', 'rs_christmas_santa_sleigh_interval', 'absint' );
		register_setting( 'rs_christmas_santa_sleigh_options_group', 'rs_christmas_santa_sleigh_speed', 'sanitize_text_field' );
		if ( $is_pro ) {
			register_setting( 'rs_christmas_santa_sleigh_options_group', 'rs_santa_pro_sleigh_drop', 'absint' );
		}

		add_settings_section( 'rs_christmas_santa_sleigh_section', __( 'Santa Sleigh Fly-Across', 'rs-christmas-santa' ), null, 'rs_christmas_santa_sleigh_option' );
		add_settings_field( 'rs_christmas_santa_sleigh_active', __( 'Enable Sleigh Animation', 'rs-christmas-santa' ), array( $this->fields, 'render_sleigh_active_field' ), 'rs_christmas_santa_sleigh_option', 'rs_christmas_santa_sleigh_section' );
		if ( $is_pro ) {
			add_settings_field( 'rs_santa_pro_sleigh_drop', __( 'Parachute Gift Drops', 'rs-christmas-santa' ), array( $this->fields, 'render_sleigh_drop_field' ), 'rs_christmas_santa_sleigh_option', 'rs_christmas_santa_sleigh_section' );
		}
		add_settings_field( 'rs_christmas_santa_sleigh_direction', __( 'Fly Direction', 'rs-christmas-santa' ), array( $this->fields, 'render_sleigh_direction_field' ), 'rs_christmas_santa_sleigh_option', 'rs_christmas_santa_sleigh_section' );
		add_settings_field( 'rs_christmas_santa_sleigh_interval', __( 'Repeat Every (seconds)', 'rs-christmas-santa' ), array( $this->fields, 'render_sleigh_interval_field' ), 'rs_christmas_santa_sleigh_option', 'rs_christmas_santa_sleigh_section' );
		add_settings_field( 'rs_christmas_santa_sleigh_speed', __( 'Flight Speed', 'rs-christmas-santa' ), array( $this->fields, 'render_sleigh_speed_field' ), 'rs_christmas_santa_sleigh_option', 'rs_christmas_santa_sleigh_section' );

		// --- Confetti ---
		register_setting( 'rs_christmas_santa_confetti_options_group', 'rs_christmas_santa_confetti_active', 'absint' );

		add_settings_section( 'rs_christmas_santa_confetti_section', __( 'Confetti Celebration Burst', 'rs-christmas-santa' ), null, 'rs_christmas_santa_confetti_option' );
		add_settings_field( 'rs_christmas_santa_confetti_active', __( 'Enable Confetti Burst', 'rs-christmas-santa' ), array( $this->fields, 'render_confetti_active_field' ), 'rs_christmas_santa_confetti_option', 'rs_christmas_santa_confetti_section' );

		// --- Banner ---
		register_setting( 'rs_christmas_santa_banner_options_group', 'rs_christmas_santa_banner_active', 'absint' );
		register_setting( 'rs_christmas_santa_banner_options_group', 'rs_christmas_santa_banner_text', 'sanitize_text_field' );
		register_setting( 'rs_christmas_santa_banner_options_group', 'rs_christmas_santa_banner_link_text', 'sanitize_text_field' );
		register_setting( 'rs_christmas_santa_banner_options_group', 'rs_christmas_santa_banner_link_url', 'esc_url_raw' );

		add_settings_section( 'rs_christmas_santa_banner_section', __( 'Holiday Announcement Bar', 'rs-christmas-santa' ), null, 'rs_christmas_santa_banner_option' );
		add_settings_field( 'rs_christmas_santa_banner_active', __( 'Enable Banner', 'rs-christmas-santa' ), array( $this->fields, 'render_banner_active_field' ), 'rs_christmas_santa_banner_option', 'rs_christmas_santa_banner_section' );
		add_settings_field( 'rs_christmas_santa_banner_text', __( 'Banner Greeting Text', 'rs-christmas-santa' ), array( $this->fields, 'render_banner_text_field' ), 'rs_christmas_santa_banner_option', 'rs_christmas_santa_banner_section' );
		add_settings_field( 'rs_christmas_santa_banner_link_text', __( 'Button / Link Text', 'rs-christmas-santa' ), array( $this->fields, 'render_banner_link_text_field' ), 'rs_christmas_santa_banner_option', 'rs_christmas_santa_banner_section' );
		add_settings_field( 'rs_christmas_santa_banner_link_url', __( 'Button / Link URL', 'rs-christmas-santa' ), array( $this->fields, 'render_banner_link_url_field' ), 'rs_christmas_santa_banner_option', 'rs_christmas_santa_banner_section' );

		// --- Countdown ---
		register_setting( 'rs_christmas_santa_countdown_options_group', 'rs_christmas_santa_countdown_active', 'absint' );
		register_setting( 'rs_christmas_santa_countdown_options_group', 'rs_christmas_santa_countdown_type', 'sanitize_file_name' );
		register_setting( 'rs_christmas_santa_countdown_options_group', 'rs_christmas_santa_countdown_before_text', 'sanitize_text_field' );
		register_setting( 'rs_christmas_santa_countdown_options_group', 'rs_christmas_santa_countdown_after_text', 'sanitize_text_field' );

		add_settings_section( 'rs_christmas_santa_count_down_section', __( 'Christmas Countdown Settings', 'rs-christmas-santa' ), null, 'rs_christmas_santa_count_down_option' );
		add_settings_field( 'rs_christmas_santa_countdown_active', __( 'Enable Countdown', 'rs-christmas-santa' ), array( $this->fields, 'render_countdown_active_field' ), 'rs_christmas_santa_count_down_option', 'rs_christmas_santa_count_down_section' );
		add_settings_field( 'rs_christmas_santa_countdown_before_text', __( 'Header Label', 'rs-christmas-santa' ), array( $this->fields, 'render_countdown_before_text_field' ), 'rs_christmas_santa_count_down_option', 'rs_christmas_santa_count_down_section' );
		add_settings_field( 'rs_christmas_santa_countdown_after_text', __( 'Days Suffix Label', 'rs-christmas-santa' ), array( $this->fields, 'render_countdown_after_text_field' ), 'rs_christmas_santa_count_down_option', 'rs_christmas_santa_count_down_section' );
		add_settings_field( 'rs_christmas_santa_countdown_type', __( 'Countdown Graphic Style', 'rs-christmas-santa' ), array( $this->fields, 'render_countdown_type_field' ), 'rs_christmas_santa_count_down_option', 'rs_christmas_santa_count_down_section' );

		// --- Schedule ---
		register_setting( 'rs_christmas_santa_schedule_options_group', 'rs_christmas_santa_schedule_active', 'absint' );
		register_setting( 'rs_christmas_santa_schedule_options_group', 'rs_christmas_santa_schedule_before_date', 'sanitize_text_field' );

		add_settings_section( 'rs_christmas_santa_schedule_section', __( 'Automated Schedule Settings', 'rs-christmas-santa' ), null, 'rs_christmas_santa_schedule_option' );
		add_settings_field( 'rs_christmas_santa_schedule_active', __( 'Enable Auto-Schedule', 'rs-christmas-santa' ), array( $this->fields, 'render_schedule_active_field' ), 'rs_christmas_santa_schedule_option', 'rs_christmas_santa_schedule_section' );
		add_settings_field( 'rs_christmas_santa_schedule_before_date', __( 'Activate Effects Before Christmas', 'rs-christmas-santa' ), array( $this->fields, 'render_schedule_before_date_field' ), 'rs_christmas_santa_schedule_option', 'rs_christmas_santa_schedule_section' );

		// --- Pro FX & Commerce (Pro Only) ---
		if ( $is_pro ) {
			register_setting( 'rs_christmas_santa_pro_options_group', 'rs_santa_pro_gift_box_enable', 'absint' );
			register_setting( 'rs_christmas_santa_pro_options_group', 'rs_santa_pro_gift_coupon', 'sanitize_text_field' );
			register_setting( 'rs_christmas_santa_pro_options_group', 'rs_santa_pro_gift_discount', 'sanitize_text_field' );
			register_setting( 'rs_christmas_santa_pro_options_group', 'rs_santa_pro_exit_intent_enable', 'absint' );
			register_setting( 'rs_christmas_santa_pro_options_group', 'rs_santa_pro_checkout_protect', 'absint' );

			add_settings_section( 'rs_christmas_santa_pro_commerce_section', __( 'Holiday E-Commerce & Pro Conversion Powerhouse', 'rs-christmas-santa' ), null, 'rs_christmas_santa_pro_commerce_option' );
			add_settings_field( 'rs_santa_pro_gift_box_enable', __( 'Floating Holiday Gift Box Pop-Up', 'rs-christmas-santa' ), array( $this->fields, 'render_gift_box_field' ), 'rs_christmas_santa_pro_commerce_option', 'rs_christmas_santa_pro_commerce_section' );
			add_settings_field( 'rs_santa_pro_exit_intent_enable', __( 'Exit-Intent Holiday Retention Modal', 'rs-christmas-santa' ), array( $this->fields, 'render_exit_intent_field' ), 'rs_christmas_santa_pro_commerce_option', 'rs_christmas_santa_pro_commerce_section' );
			add_settings_field( 'rs_santa_pro_checkout_protect', __( 'WooCommerce Checkout Protection', 'rs-christmas-santa' ), array( $this->fields, 'render_checkout_protect_field' ), 'rs_christmas_santa_pro_commerce_option', 'rs_christmas_santa_pro_commerce_section' );
		}
	}
}
