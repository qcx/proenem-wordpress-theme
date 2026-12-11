<?php
/**
 * Theme Customizer settings.
 *
 * @package Proenem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function proenem_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'proenem_footer_scripts_section',
		array(
			'title'       => esc_html__( 'Scripts do rodapé', 'proenem-wordpress-theme' ),
			'description' => esc_html__( 'Adicione códigos confiáveis que devem ser renderizados no rodapé do site, como botões de suporte ou atendimento.', 'proenem-wordpress-theme' ),
			'priority'    => 180,
		)
	);

	$wp_customize->add_setting(
		'proenem_footer_scripts',
		array(
			'default'           => '',
			'capability'        => 'unfiltered_html',
			'sanitize_callback' => 'proenem_sanitize_footer_scripts',
			'transport'         => 'refresh',
			'type'              => 'theme_mod',
		)
	);

	$wp_customize->add_control(
		'proenem_footer_scripts',
		array(
			'label'       => esc_html__( 'Código do rodapé', 'proenem-wordpress-theme' ),
			'description' => esc_html__( 'Cole aqui apenas scripts fornecidos por serviços confiáveis. O código será impresso antes do fechamento do body.', 'proenem-wordpress-theme' ),
			'section'     => 'proenem_footer_scripts_section',
			'settings'    => 'proenem_footer_scripts',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_section(
		'proenem_home_plans_section',
		array(
			'title'       => esc_html__( 'Planos da home', 'proenem-wordpress-theme' ),
			'description' => esc_html__( 'Links de checkout dos dois planos nas variantes da home. Vazio volta ao link que veio com o tema.', 'proenem-wordpress-theme' ),
			'priority'    => 160,
		)
	);

	foreach ( proenem_get_home_plan_checkout_settings() as $key => $setting ) {
		$id = proenem_home_plan_checkout_setting_id( $key );

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $setting['default'],
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
				'type'              => 'theme_mod',
			)
		);

		$wp_customize->add_control(
			$id,
			array(
				'label'       => $setting['label'],
				'description' => $setting['description'],
				'section'     => 'proenem_home_plans_section',
				'settings'    => $id,
				'type'        => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'proenem_customize_register' );

/**
 * Sanitize trusted footer scripts before saving.
 *
 * @param string $value Footer script markup.
 * @return string
 */
function proenem_sanitize_footer_scripts( $value ) {
	if ( ! current_user_can( 'unfiltered_html' ) ) {
		return '';
	}

	return is_string( $value ) ? $value : '';
}

/**
 * Render trusted footer scripts from the Customizer.
 *
 * @return void
 */
function proenem_render_footer_scripts() {
	$footer_scripts = get_theme_mod( 'proenem_footer_scripts', '' );

	if ( ! is_string( $footer_scripts ) || '' === trim( $footer_scripts ) ) {
		return;
	}

	echo "\n" . $footer_scripts . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted admin-provided footer scripts require raw script output.
}
add_action( 'wp_footer', 'proenem_render_footer_scripts', 20 );

/**
 * Get the editable checkout links of the two home plans.
 *
 * @return array<string,array{label:string,description:string,default:string}>
 */
function proenem_get_home_plan_checkout_settings() {
	return array(
		'enem_pro' => array(
			'label'       => __( 'ENEM PRO: link do checkout', 'proenem-wordpress-theme' ),
			'description' => __( 'Botão "Quero o Enem Pro" nas variantes da home. Vazio volta ao link que veio com o tema.', 'proenem-wordpress-theme' ),
			'default'     => 'https://pay.hotmart.com/T102416176R?off=g8l1zrus&checkoutMode=10&bid=1793301508286',
		),
		'med'      => array(
			'label'       => __( 'MED Performance: link do checkout', 'proenem-wordpress-theme' ),
			'description' => __( 'Botão "Quero a Med Performance" nas variantes da home. Vazio volta ao link que veio com o tema.', 'proenem-wordpress-theme' ),
			'default'     => 'https://pay.hotmart.com/E108194423D?off=mb4xzd1w&checkoutMode=10&bid=1796127938074',
		),
	);
}

/**
 * Get the theme mod name of a home plan checkout setting.
 *
 * @param string $key Setting key.
 * @return string
 */
function proenem_home_plan_checkout_setting_id( $key ) {
	return 'proenem_home_plan_checkout_' . $key;
}

/**
 * Get the checkout URL of a home plan.
 *
 * An empty or invalid saved value falls back to the link shipped with the theme.
 *
 * @param string $key Setting key.
 * @return string
 */
function proenem_get_home_plan_checkout_url( $key ) {
	$settings = proenem_get_home_plan_checkout_settings();

	if ( ! isset( $settings[ $key ] ) ) {
		return '';
	}

	$default = $settings[ $key ]['default'];
	$value   = get_theme_mod( proenem_home_plan_checkout_setting_id( $key ), $default );

	if ( ! is_string( $value ) ) {
		return $default;
	}

	$value = esc_url_raw( trim( $value ) );

	return '' === $value ? $default : $value;
}
