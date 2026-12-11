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
		foreach ( array_keys( proenem_get_home_plan_customizer_fields() ) as $key ) {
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

	/**
	 * Prices keep the number shipped with the theme until a value is saved.
	 *
	 * @return void
	 */
	public function test_price_falls_back_to_the_theme_default() {
		$settings = proenem_get_home_plan_price_settings();

		$this->assertSame( '46,99', proenem_get_home_plan_price( 'enem_pro_installment' ) );
		$this->assertSame( $settings['med_cash']['default'], proenem_get_home_plan_price( 'med_cash' ) );
		$this->assertSame( '', proenem_get_home_plan_price( 'unknown' ) );
	}

	/**
	 * A saved price replaces the default, and a leading currency prefix is removed.
	 *
	 * @return void
	 */
	public function test_price_uses_a_saved_number_and_ignores_empty() {
		set_theme_mod( proenem_home_plan_checkout_setting_id( 'med_installment' ), 'R$ 90,00' );
		$this->assertSame( '90,00', proenem_get_home_plan_price( 'med_installment' ) );

		set_theme_mod( proenem_home_plan_checkout_setting_id( 'med_installment' ), '   ' );
		$this->assertSame( '85,54', proenem_get_home_plan_price( 'med_installment' ) );
	}
}
