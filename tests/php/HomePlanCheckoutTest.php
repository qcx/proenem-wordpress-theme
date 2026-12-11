<?php
/**
 * Home plan checkout link tests.
 *
 * @package Proenem
 */

/**
 * Tests the Customizer checkout links of the two home plans.
 */
class HomePlanCheckoutTest extends WP_UnitTestCase {
	/**
	 * Remove saved checkout links between tests.
	 *
	 * @return void
	 */
	public function tear_down() {
		foreach ( array_keys( proenem_get_home_plan_checkout_settings() ) as $key ) {
			remove_theme_mod( proenem_home_plan_checkout_setting_id( $key ) );
		}

		parent::tear_down();
	}

	/**
	 * Without a saved value, each plan keeps the link shipped with the theme.
	 *
	 * @return void
	 */
	public function test_checkout_url_falls_back_to_the_theme_default() {
		$settings = proenem_get_home_plan_checkout_settings();

		$this->assertSame( $settings['enem_pro']['default'], proenem_get_home_plan_checkout_url( 'enem_pro' ) );
		$this->assertSame( $settings['med']['default'], proenem_get_home_plan_checkout_url( 'med' ) );
		$this->assertSame( '', proenem_get_home_plan_checkout_url( 'unknown' ) );
	}

	/**
	 * A saved URL replaces the default, and an empty value does not remove the button.
	 *
	 * @return void
	 */
	public function test_checkout_url_uses_a_saved_value_and_ignores_empty() {
		$custom = 'https://pay.hotmart.com/E108194423D?off=novo';

		set_theme_mod( proenem_home_plan_checkout_setting_id( 'med' ), $custom );
		$this->assertSame( $custom, proenem_get_home_plan_checkout_url( 'med' ) );

		set_theme_mod( proenem_home_plan_checkout_setting_id( 'med' ), '   ' );
		$this->assertSame(
			proenem_get_home_plan_checkout_settings()['med']['default'],
			proenem_get_home_plan_checkout_url( 'med' )
		);
	}
}
