<?php

/**
 * Date helper for Christmas-related calculations.
 *
 * Centralizes all Christmas date logic used across the plugin:
 * schedule checking, countdown shortcode, and Gutenberg block.
 *
 * @since      1.2.0
 * @package    Rs_Christmas_Santa
 * @subpackage Rs_Christmas_Santa/includes
 */
class Rs_Christmas_Santa_Date_Helper {

	/**
	 * Get a DateTimeImmutable representing "now" in the site's timezone.
	 *
	 * @since 1.2.0
	 * @return DateTimeImmutable
	 */
	public static function now() {
		return new DateTimeImmutable( 'now', wp_timezone() );
	}

	/**
	 * Check if today is Christmas Day (December 25).
	 *
	 * @since 1.2.0
	 * @return bool
	 */
	public static function is_christmas_day() {
		$now = self::now();
		return ( '12' === $now->format( 'm' ) && '25' === $now->format( 'd' ) );
	}

	/**
	 * Get the number of days remaining until the next Christmas.
	 *
	 * Returns 0 on Christmas Day itself.
	 * After Dec 25, counts toward next year's Christmas.
	 *
	 * @since 1.2.0
	 * @return int Days left (0 on Christmas Day).
	 */
	public static function get_days_until_christmas() {
		if ( self::is_christmas_day() ) {
			return 0;
		}

		$now  = self::now();
		$next = self::get_next_christmas();
		$diff = $now->diff( $next );

		return max( 0, (int) $diff->days + ( $diff->h > 0 || $diff->i > 0 || $diff->s > 0 ? 1 : 0 ) );
	}

	/**
	 * Get a DateTimeImmutable for the next Christmas (Dec 25 00:00:00).
	 *
	 * If Christmas has already passed this year (past Dec 25 23:59:59),
	 * returns next year's Christmas.
	 *
	 * @since 1.2.0
	 * @return DateTimeImmutable
	 */
	public static function get_next_christmas() {
		$now  = self::now();
		$year = (int) $now->format( 'Y' );

		$christmas_start = new DateTimeImmutable( $year . '-12-25 00:00:00', wp_timezone() );
		$christmas_end   = new DateTimeImmutable( $year . '-12-25 23:59:59', wp_timezone() );

		if ( $now > $christmas_end ) {
			return new DateTimeImmutable( ( $year + 1 ) . '-12-25 00:00:00', wp_timezone() );
		}

		return $christmas_start;
	}

	/**
	 * Check if the current time is within the schedule window.
	 *
	 * When scheduling is disabled, always returns true.
	 * When enabled, returns true only if the current time is within
	 * the configured number of days/hours before Christmas.
	 *
	 * @since 1.2.0
	 * @return bool
	 */
	public static function is_within_schedule() {
		$schedule_active = get_option( 'rs_christmas_santa_schedule_active', '0' );
		if ( '1' !== (string) $schedule_active ) {
			return true; // Not scheduled = always active when enabled.
		}

		$schedule_before_date = get_option( 'rs_christmas_santa_schedule_before_date', '10 days' );
		$parts = explode( ' ', trim( $schedule_before_date ) );
		$count = isset( $parts[0] ) ? absint( $parts[0] ) : 10;
		$unit  = isset( $parts[1] ) ? strtolower( $parts[1] ) : 'days';

		$now       = self::now();
		$christmas = self::get_next_christmas();

		// If it's Christmas day, schedule is active.
		if ( self::is_christmas_day() ) {
			return true;
		}

		$diff_seconds = $christmas->getTimestamp() - $now->getTimestamp();

		// Past Christmas (shouldn't happen after get_next_christmas, but guard).
		if ( $diff_seconds < 0 ) {
			return false;
		}

		$allowed_seconds = ( false !== strpos( $unit, 'hour' ) )
			? ( $count * 3600 )
			: ( $count * 86400 );

		return ( $diff_seconds <= $allowed_seconds );
	}

	/**
	 * Get the countdown display text.
	 *
	 * @since 1.2.0
	 * @param string $after_text Text to append after the day count (e.g., "Days Left").
	 * @return string
	 */
	public static function get_countdown_text( $after_text = '' ) {
		if ( self::is_christmas_day() ) {
			return __( 'Merry Christmas!', 'rs-christmas-santa' );
		}

		$days = self::get_days_until_christmas();
		return sprintf( '%d %s', $days, $after_text );
	}
}
