<?php
/**
 * Customizer settings: homepage hero, promos, benefits, newsletter, socials.
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register Customizer controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function techstore_custom_customize_register( $wp_customize ) {

	/* ------------------------------------------------ Hero ---------------- */
	$wp_customize->add_section(
		'techstore_hero',
		array(
			'title'       => __( 'Homepage: hero banner', 'techstore-custom' ),
			'priority'    => 30,
			'description' => __( 'The large banner at the top of the homepage.', 'techstore-custom' ),
		)
	);

	$wp_customize->add_setting(
		'techstore_hero_badge',
		array(
			'default'           => __( 'New week, new deals', 'techstore-custom' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'techstore_hero_badge',
		array(
			'label'   => __( 'Small badge text', 'techstore-custom' ),
			'section' => 'techstore_hero',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'techstore_hero_title',
		array(
			'default'           => __( 'Technology and electronic components, delivered fast', 'techstore-custom' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'techstore_hero_title',
		array(
			'label'   => __( 'Heading', 'techstore-custom' ),
			'section' => 'techstore_hero',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'techstore_hero_text',
		array(
			'default'           => __( 'Development boards, modules, electronic components and smart gadgets — original products with warranty and technical support.', 'techstore-custom' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'techstore_hero_text',
		array(
			'label'   => __( 'Description', 'techstore-custom' ),
			'section' => 'techstore_hero',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'techstore_hero_btn_text',
		array(
			'default'           => __( 'Shop now', 'techstore-custom' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'techstore_hero_btn_text',
		array(
			'label'   => __( 'Button label', 'techstore-custom' ),
			'section' => 'techstore_hero',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'techstore_hero_btn_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'techstore_hero_btn_url',
		array(
			'label'       => __( 'Button link', 'techstore-custom' ),
			'description' => __( 'Leave empty to link to the shop page.', 'techstore-custom' ),
			'section'     => 'techstore_hero',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'techstore_hero_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'techstore_hero_image',
			array(
				'label'     => __( 'Hero image', 'techstore-custom' ),
				'section'   => 'techstore_hero',
				'mime_type' => 'image',
			)
		)
	);

	/* ------------------------------------------------ Promos -------------- */
	$wp_customize->add_section(
		'techstore_promos',
		array(
			'title'    => __( 'Homepage: promo banners', 'techstore-custom' ),
			'priority' => 31,
		)
	);

	$promo_fields = array(
		'tag'  => array( __( 'Small label', 'techstore-custom' ), 'text' ),
		'title'=> array( __( 'Title', 'techstore-custom' ), 'text' ),
		'text' => array( __( 'Description', 'techstore-custom' ), 'textarea' ),
		'url'  => array( __( 'Link', 'techstore-custom' ), 'url' ),
	);

	for ( $i = 1; $i <= 2; $i++ ) {
		$wp_customize->add_setting(
			"techstore_promo{$i}_enabled",
			array(
				'default'           => true,
				'sanitize_callback' => 'wp_validate_boolean',
			)
		);
		$wp_customize->add_control(
			"techstore_promo{$i}_enabled",
			array(
				'label'   => sprintf( __( 'Show promo banner %d', 'techstore-custom' ), $i ),
				'section' => 'techstore_promos',
				'type'    => 'checkbox',
			)
		);

		foreach ( $promo_fields as $key => $field ) {
			$setting = "techstore_promo{$i}_{$key}";

			$wp_customize->add_setting(
				$setting,
				array(
					'default'           => '',
					'sanitize_callback' => 'url' === $key ? 'esc_url_raw' : ( 'textarea' === $key ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
				)
			);

			$wp_customize->add_control(
				$setting,
				array(
					/* translators: %d: promo banner number. */
					'label'   => sprintf( __( 'Banner %1$d — %2$s', 'techstore-custom' ), $i, $field[0] ),
					'section' => 'techstore_promos',
					'type'    => $field[1],
				)
			);
		}
	}

	/* ------------------------------------------------ Benefits ------------ */
	$wp_customize->add_section(
		'techstore_benefits',
		array(
			'title'       => __( 'Homepage: store benefits', 'techstore-custom' ),
			'priority'    => 32,
			'description' => __( 'Short trust signals shown under the product sections.', 'techstore-custom' ),
		)
	);

	$wp_customize->add_setting(
		'techstore_benefits_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'techstore_benefits_enabled',
		array(
			'label'   => __( 'Show benefits section', 'techstore-custom' ),
			'section' => 'techstore_benefits',
			'type'    => 'checkbox',
		)
	);

	$benefit_defaults = array(
		1 => array( __( 'Original products', 'techstore-custom' ), __( 'All items are sourced from official distributors.', 'techstore-custom' ) ),
		2 => array( __( 'Fast shipping', 'techstore-custom' ), __( 'Orders are dispatched within one business day.', 'techstore-custom' ) ),
		3 => array( __( 'Technical support', 'techstore-custom' ), __( 'Real engineers answer your pre-sale questions.', 'techstore-custom' ) ),
		4 => array( __( 'Warranty & returns', 'techstore-custom' ), __( '7-day no-questions return policy.', 'techstore-custom' ) ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting(
			"techstore_benefit{$i}_title",
			array(
				'default'           => $benefit_defaults[ $i ][0],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			"techstore_benefit{$i}_title",
			array(
				/* translators: %d: benefit number. */
				'label'   => sprintf( __( 'Benefit %d — title', 'techstore-custom' ), $i ),
				'section' => 'techstore_benefits',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			"techstore_benefit{$i}_text",
			array(
				'default'           => $benefit_defaults[ $i ][1],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			"techstore_benefit{$i}_text",
			array(
				/* translators: %d: benefit number. */
				'label'   => sprintf( __( 'Benefit %d — description', 'techstore-custom' ), $i ),
				'section' => 'techstore_benefits',
				'type'    => 'text',
			)
		);
	}

	/* ------------------------------------------------ Newsletter ---------- */
	$wp_customize->add_section(
		'techstore_newsletter',
		array(
			'title'       => __( 'Homepage: newsletter', 'techstore-custom' ),
			'priority'    => 33,
			'description' => __( 'A simple newsletter signup section. Hide it until you connect a newsletter service.', 'techstore-custom' ),
		)
	);

	$wp_customize->add_setting(
		'techstore_newsletter_enabled',
		array(
			'default'           => false,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'techstore_newsletter_enabled',
		array(
			'label'   => __( 'Show newsletter section', 'techstore-custom' ),
			'section' => 'techstore_newsletter',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'techstore_newsletter_title',
		array(
			'default'           => __( 'Stay in the loop', 'techstore-custom' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'techstore_newsletter_title',
		array(
			'label'   => __( 'Title', 'techstore-custom' ),
			'section' => 'techstore_newsletter',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'techstore_newsletter_text',
		array(
			'default'           => __( 'Get new product alerts and special offers by email.', 'techstore-custom' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'techstore_newsletter_text',
		array(
			'label'   => __( 'Description', 'techstore-custom' ),
			'section' => 'techstore_newsletter',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'techstore_newsletter_action',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'techstore_newsletter_action',
		array(
			'label'       => __( 'Signup form URL', 'techstore-custom' ),
			'description' => __( 'Paste the form action URL from your newsletter service (Mailchimp, MailPoet, …). Until then the form only opens the visitor\'s email app.', 'techstore-custom' ),
			'section'     => 'techstore_newsletter',
			'type'        => 'url',
		)
	);

	/* ------------------------------------------------ Socials ------------- */
	$wp_customize->add_section(
		'techstore_social',
		array(
			'title'    => __( 'Social links', 'techstore-custom' ),
			'priority' => 34,
		)
	);

	$socials = array(
		'telegram'  => __( 'Telegram', 'techstore-custom' ),
		'instagram' => __( 'Instagram', 'techstore-custom' ),
		'aparat'    => __( 'Aparat', 'techstore-custom' ),
		'linkedin'  => __( 'LinkedIn', 'techstore-custom' ),
		'x'         => __( 'X (Twitter)', 'techstore-custom' ),
		'youtube'   => __( 'YouTube', 'techstore-custom' ),
	);

	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting(
			"techstore_social_{$key}",
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			"techstore_social_{$key}",
			array(
				'label'   => $label,
				'section' => 'techstore_social',
				'type'    => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'techstore_custom_customize_register' );

/**
 * Customizer preview JS for selective refresh is not needed; live preview
 * works via full page refresh for these settings.
 */
