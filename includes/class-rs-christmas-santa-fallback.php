<?php
/**
 * Free edition fallback stub for Rs Christmas Santa Pro.
 *
 * Included only in the free WordPress.org distribution when the full
 * Pro edition is not installed. Provides graceful defaults and upsell UI.
 *
 * @since      1.2.0
 * @package    Rs_Christmas_Santa
 * @subpackage Rs_Christmas_Santa/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Rs_Christmas_Santa_Pro' ) ) {
	class Rs_Christmas_Santa_Pro {

		public static function is_pro_active() {
			return false;
		}

		public static function has_feature( $feature ) {
			return false;
		}

		public static function get_upgrade_url( $campaign = 'admin_settings' ) {
			return add_query_arg( array(
				'utm_source'   => 'free_plugin',
				'utm_medium'   => 'inside_plugin',
				'utm_campaign' => sanitize_key( $campaign ),
			), 'https://wp.therssoftware.com/plugins/rs-christmas-santa/' );
		}

		public static function render_admin_card() {
			$upgrade = self::get_upgrade_url( 'license_tab' );
			?>
			<div class="rs-santa-pro-card" style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:24px;margin:16px 0;max-width:600px;">
				<h3 style="margin-top:0;color:#991b1b;">🎅 <?php esc_html_e( 'Upgrade to Rs Christmas Santa Pro', 'rs-christmas-santa' ); ?></h3>
				<p class="description"><?php esc_html_e( 'Unlock custom mascot and music uploads, interactive gift box coupon, and multi-holiday schedules.', 'rs-christmas-santa' ); ?></p>
				<p>
					<a href="<?php echo esc_url( $upgrade ); ?>" target="_blank" class="button button-primary" style="background:#dc2626;border-color:#b91c1c;padding:6px 16px;font-size:14px;font-weight:600;">⭐ <?php esc_html_e( 'Get Pro License & Download Pro Edition', 'rs-christmas-santa' ); ?> &rarr;</a>
				</p>
			</div>
			<?php
		}

		public static function render_pro_badge() {
			$upgrade = self::get_upgrade_url( 'locked_badge' );
			echo '<a href="' . esc_url( $upgrade ) . '" target="_blank" class="rs-pro-badge rs-pro-locked" style="background:#fef3c7;color:#b45309;font-size:10px;font-weight:700;padding:2px 6px;border-radius:4px;margin-left:6px;text-transform:uppercase;text-decoration:none;display:inline-block;">🔒 PRO</a>';
		}
	}
}
