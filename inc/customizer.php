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
			'description' => esc_html__( 'Textos, preços e links dos dois planos nas variantes da home. Um campo vazio volta ao valor que veio com o tema.', 'proenem-wordpress-theme' ),
			'priority'    => 160,
		)
	);

	foreach ( proenem_get_home_plan_customizer_fields() as $key => $setting ) {
		$id = proenem_home_plan_checkout_setting_id( $key );

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $setting['default'],
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => proenem_home_plan_setting_sanitizer( $setting['type'] ),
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
				'type'        => proenem_home_plan_control_type( $setting['type'] ),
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
 * Get the editable prices of the two home plans.
 *
 * The stored value is only the number. The surrounding copy stays in the template.
 *
 * @return array<string,array{label:string,description:string,default:string}>
 */
function proenem_get_home_plan_price_settings() {
	return array(
		'enem_pro_installment' => array(
			'label'       => __( 'ENEM PRO: parcela', 'proenem-wordpress-theme' ),
			'description' => __( 'Número em destaque, sem o "12x de R$". Ex.: 46,99. Vazio volta ao valor do tema.', 'proenem-wordpress-theme' ),
			'default'     => '46,99',
		),
		'enem_pro_cash'        => array(
			'label'       => __( 'ENEM PRO: preço à vista', 'proenem-wordpress-theme' ),
			'description' => __( 'Só o número da linha "ou R$ … à vista". Ex.: 563,83. Vazio volta ao valor do tema.', 'proenem-wordpress-theme' ),
			'default'     => '563,83',
		),
		'med_installment'      => array(
			'label'       => __( 'MED Performance: parcela', 'proenem-wordpress-theme' ),
			'description' => __( 'Número em destaque, sem o "12x de R$". Ex.: 85,54. Vazio volta ao valor do tema.', 'proenem-wordpress-theme' ),
			'default'     => '85,54',
		),
		'med_cash'             => array(
			'label'       => __( 'MED Performance: preço à vista', 'proenem-wordpress-theme' ),
			'description' => __( 'Só o número da linha "ou R$ … à vista". Ex.: 1.026,51. Vazio volta ao valor do tema.', 'proenem-wordpress-theme' ),
			'default'     => '1.026,51',
		),
	);
}

/**
 * Get the editable copy of the plans section and of each plan card.
 *
 * @return array<string,array{label:string,description:string,default:string,type:string}>
 */
function proenem_get_home_plan_copy_settings() {
	$lines = static function ( array $items ) {
		return implode( "\n", $items );
	};

	return array(
		'section_title'      => array(
			'label'       => __( 'Seção: título', 'proenem-wordpress-theme' ),
			'description' => __( 'Primeira linha do título da seção de planos. Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( 'Sua preparação completa.', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'section_lead'       => array(
			'label'       => __( 'Seção: complemento do título', 'proenem-wordpress-theme' ),
			'description' => __( 'Trecho antes do destaque. Ex.: Do diagnóstico. Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( 'Do diagnóstico', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'section_emphasis'   => array(
			'label'       => __( 'Seção: destaque do título', 'proenem-wordpress-theme' ),
			'description' => __( 'Trecho em negrito. Ex.: até a prova. Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( 'até a prova.', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'section_intro'      => array(
			'label'       => __( 'Seção: texto de apoio', 'proenem-wordpress-theme' ),
			'description' => __( 'Parágrafo abaixo do título. Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( 'Plataforma completa por 12 meses, com diagnóstico, plano personalizado, aulas, questões, simulados e redação. Com 7 dias de garantia.', 'proenem-wordpress-theme' ),
			'type'        => 'textarea',
		),
		'enem_pro_label'     => array(
			'label'       => __( 'ENEM PRO: selo', 'proenem-wordpress-theme' ),
			'description' => __( 'Etiqueta acima do nome. Vazio esconde o selo.', 'proenem-wordpress-theme' ),
			'default'     => __( 'Estude no seu ritmo', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'enem_pro_name'      => array(
			'label'       => __( 'ENEM PRO: nome', 'proenem-wordpress-theme' ),
			'description' => __( 'Nome do plano. Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( 'ENEM PRO', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'enem_pro_summary'   => array(
			'label'       => __( 'ENEM PRO: resumo', 'proenem-wordpress-theme' ),
			'description' => __( 'Frase abaixo do nome. Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( 'Tudo o que você precisa para organizar sua preparação para o Enem.', 'proenem-wordpress-theme' ),
			'type'        => 'textarea',
		),
		'enem_pro_features'  => array(
			'label'       => __( 'ENEM PRO: o que está incluso', 'proenem-wordpress-theme' ),
			'description' => __( 'Um item por linha. Vazio volta à lista do tema.', 'proenem-wordpress-theme' ),
			'default'     => $lines(
				array(
					__( 'Diagnóstico inicial e nota prevista', 'proenem-wordpress-theme' ),
					__( 'Cronograma de estudos personalizado até a prova', 'proenem-wordpress-theme' ),
					__( 'Aulas gravadas com professores do Pro', 'proenem-wordpress-theme' ),
					__( 'Apostilas completas em PDF', 'proenem-wordpress-theme' ),
					__( 'Banco de questões para praticar', 'proenem-wordpress-theme' ),
					__( 'Simulados com nota TRI', 'proenem-wordpress-theme' ),
					__( '2 correções de redação por mês', 'proenem-wordpress-theme' ),
					__( 'Acesso por 12 meses', 'proenem-wordpress-theme' ),
				)
			),
			'type'        => 'textarea',
		),
		'enem_pro_prefix'    => array(
			'label'       => __( 'ENEM PRO: prefixo do preço', 'proenem-wordpress-theme' ),
			'description' => __( 'Texto antes da parcela. Ex.: 12x de R$. Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( '12x de R$', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'enem_pro_guarantee' => array(
			'label'       => __( 'ENEM PRO: garantia', 'proenem-wordpress-theme' ),
			'description' => __( 'Linha abaixo do botão. Vazio esconde a garantia.', 'proenem-wordpress-theme' ),
			'default'     => __( '7 dias de garantia', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'enem_pro_button'    => array(
			'label'       => __( 'ENEM PRO: texto do botão', 'proenem-wordpress-theme' ),
			'description' => __( 'Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( 'Quero o Enem Pro', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'med_label'          => array(
			'label'       => __( 'MED Performance: selo', 'proenem-wordpress-theme' ),
			'description' => __( 'Etiqueta acima do nome. Vazio esconde o selo.', 'proenem-wordpress-theme' ),
			'default'     => __( 'Foco no resultado', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'med_name'           => array(
			'label'       => __( 'MED Performance: nome', 'proenem-wordpress-theme' ),
			'description' => __( 'Nome do plano. Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( 'MED Performance', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'med_summary'        => array(
			'label'       => __( 'MED Performance: resumo', 'proenem-wordpress-theme' ),
			'description' => __( 'Frase abaixo do nome. Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( 'Conteúdo, estratégia e orientação para acompanhar sua evolução rumo à aprovação.', 'proenem-wordpress-theme' ),
			'type'        => 'textarea',
		),
		'med_features'       => array(
			'label'       => __( 'MED Performance: o que está incluso', 'proenem-wordpress-theme' ),
			'description' => __( 'Um item por linha. Vazio volta à lista do tema.', 'proenem-wordpress-theme' ),
			'default'     => $lines(
				array(
					__( 'Acesso até dezembro de 2027', 'proenem-wordpress-theme' ),
					__( 'Plano de estudos personalizado e curso de nivelamento', 'proenem-wordpress-theme' ),
					__( '576 módulos de aulas gravadas e apostilas em PDF', 'proenem-wordpress-theme' ),
					__( 'Banco com mais de 50 mil questões', 'proenem-wordpress-theme' ),
					__( 'Aprofundamentos em Matemática e Natureza', 'proenem-wordpress-theme' ),
					__( '10 simulados com nota TRI', 'proenem-wordpress-theme' ),
					__( 'Check-ups semanais com boletim de desempenho', 'proenem-wordpress-theme' ),
					__( 'Assistente virtual de estudos e tira-dúvidas', 'proenem-wordpress-theme' ),
					__( '4 correções de redação por mês', 'proenem-wordpress-theme' ),
					__( 'A partir de fevereiro de 2027:', 'proenem-wordpress-theme' ),
					__( 'Aulas ao vivo de seg a sex', 'proenem-wordpress-theme' ),
					__( 'Mentoria de Performance VIP e metodologia Arrase na TRI', 'proenem-wordpress-theme' ),
					__( 'Comunidade de redação', 'proenem-wordpress-theme' ),
				)
			),
			'type'        => 'textarea',
		),
		'med_prefix'         => array(
			'label'       => __( 'MED Performance: prefixo do preço', 'proenem-wordpress-theme' ),
			'description' => __( 'Texto antes da parcela. Ex.: 12x de R$. Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( '12x de R$', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'med_guarantee'      => array(
			'label'       => __( 'MED Performance: garantia', 'proenem-wordpress-theme' ),
			'description' => __( 'Linha abaixo do botão. Vazio esconde a garantia.', 'proenem-wordpress-theme' ),
			'default'     => __( '7 dias de garantia', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
		'med_button'         => array(
			'label'       => __( 'MED Performance: texto do botão', 'proenem-wordpress-theme' ),
			'description' => __( 'Vazio volta ao texto do tema.', 'proenem-wordpress-theme' ),
			'default'     => __( 'Quero a Med Performance', 'proenem-wordpress-theme' ),
			'type'        => 'text',
		),
	);
}

/**
 * Get the Customizer fields of the home plans, grouped by plan.
 *
 * @return array<string,array{label:string,description:string,default:string,type:string}>
 */
function proenem_get_home_plan_customizer_fields() {
	$urls   = proenem_get_home_plan_checkout_settings();
	$prices = proenem_get_home_plan_price_settings();
	$copy   = proenem_get_home_plan_copy_settings();
	$fields = array();

	foreach ( array( 'section_title', 'section_lead', 'section_emphasis', 'section_intro' ) as $key ) {
		$fields[ $key ] = $copy[ $key ];
	}

	foreach ( array( 'enem_pro', 'med' ) as $plan ) {
		foreach ( array( 'label', 'name', 'summary', 'features', 'prefix' ) as $part ) {
			$key            = $plan . '_' . $part;
			$fields[ $key ] = $copy[ $key ];
		}

		foreach ( array( 'installment', 'cash' ) as $part ) {
			$key            = $plan . '_' . $part;
			$fields[ $key ] = array_merge( $prices[ $key ], array( 'type' => 'price' ) );
		}

		foreach ( array( 'guarantee', 'button' ) as $part ) {
			$key            = $plan . '_' . $part;
			$fields[ $key ] = $copy[ $key ];
		}

		$fields[ $plan ] = array_merge( $urls[ $plan ], array( 'type' => 'url' ) );
	}

	return $fields;
}

/**
 * Resolve the sanitizer for a home plan Customizer field.
 *
 * @param string $type Field type.
 * @return callable
 */
function proenem_home_plan_setting_sanitizer( $type ) {
	$sanitizers = array(
		'url'      => 'esc_url_raw',
		'price'    => 'proenem_sanitize_home_plan_price',
		'textarea' => 'sanitize_textarea_field',
	);

	return $sanitizers[ $type ] ?? 'sanitize_text_field';
}

/**
 * Resolve the control type shown in the Customizer.
 *
 * @param string $type Field type.
 * @return string
 */
function proenem_home_plan_control_type( $type ) {
	return in_array( $type, array( 'url', 'textarea' ), true ) ? $type : 'text';
}

/**
 * Keep only the numeric part of a home plan price.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function proenem_sanitize_home_plan_price( $value ) {
	if ( ! is_string( $value ) ) {
		return '';
	}

	$value = trim( wp_strip_all_tags( $value ) );
	$value = preg_replace( '/^R\$\s*/u', '', $value );

	return is_string( $value ) ? trim( $value ) : '';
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

/**
 * Get a home plan price.
 *
 * An empty saved value falls back to the number shipped with the theme.
 *
 * @param string $key Setting key.
 * @return string
 */
function proenem_get_home_plan_price( $key ) {
	$settings = proenem_get_home_plan_price_settings();

	if ( ! isset( $settings[ $key ] ) ) {
		return '';
	}

	$default = $settings[ $key ]['default'];
	$value   = get_theme_mod( proenem_home_plan_checkout_setting_id( $key ), $default );
	$value   = proenem_sanitize_home_plan_price( $value );

	return '' === $value ? $default : $value;
}

/**
 * Get a piece of home plan copy.
 *
 * An empty saved value falls back to the text shipped with the theme, unless
 * the field is allowed to be cleared.
 *
 * @param string $key         Setting key.
 * @param bool   $allow_empty Whether a saved empty value stays empty.
 * @return string
 */
function proenem_get_home_plan_copy( $key, $allow_empty = false ) {
	$settings = proenem_get_home_plan_copy_settings();

	if ( ! isset( $settings[ $key ] ) ) {
		return '';
	}

	$default = $settings[ $key ]['default'];
	$stored  = get_theme_mod( proenem_home_plan_checkout_setting_id( $key ), null );

	if ( null === $stored || false === $stored ) {
		return $default;
	}

	$value = 'textarea' === $settings[ $key ]['type'] ? sanitize_textarea_field( $stored ) : sanitize_text_field( $stored );
	$value = trim( $value );

	if ( '' === $value ) {
		return $allow_empty ? '' : $default;
	}

	return $value;
}

/**
 * Get the included items of a home plan, one saved line per item.
 *
 * @param string $plan Plan key, enem_pro or med.
 * @return string[]
 */
function proenem_get_home_plan_features( $plan ) {
	$lines = preg_split( '/\r\n|\r|\n/', proenem_get_home_plan_copy( $plan . '_features' ) );

	if ( ! is_array( $lines ) ) {
		return array();
	}

	return array_values(
		array_filter(
			array_map( 'trim', $lines ),
			static function ( $line ) {
				return '' !== $line;
			}
		)
	);
}

/**
 * Build one home plan card from the Customizer values.
 *
 * @param string $key      Plan key, enem_pro or med.
 * @param bool   $featured Whether the card is highlighted.
 * @return array<string,mixed>
 */
function proenem_get_home_variant_plan( $key, $featured ) {
	return array(
		'name'          => proenem_get_home_plan_copy( $key . '_name' ),
		'price_prefix'  => proenem_get_home_plan_copy( $key . '_prefix' ),
		'price'         => proenem_get_home_plan_price( $key . '_installment' ),
		'price_details' => sprintf(
			/* translators: %s: cash price. */
			__( 'ou R$ %s à vista', 'proenem-wordpress-theme' ),
			proenem_get_home_plan_price( $key . '_cash' )
		),
		'guarantee'     => proenem_get_home_plan_copy( $key . '_guarantee', true ),
		'summary'       => proenem_get_home_plan_copy( $key . '_summary' ),
		'featured'      => $featured,
		'label'         => proenem_get_home_plan_copy( $key . '_label', true ),
		'button_label'  => proenem_get_home_plan_copy( $key . '_button' ),
		'button_url'    => proenem_get_home_plan_checkout_url( $key ),
		'features'      => proenem_get_home_plan_features( $key ),
	);
}
