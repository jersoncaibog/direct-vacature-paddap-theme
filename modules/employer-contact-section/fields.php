<?php

add_action( 'acf/include_fields', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

	acf_add_local_field_group( [
		'key'    => 'group_employer_contact_section',
		'title'  => 'Block - Employer Contact Section',
		'fields' => [

			// ─── Content ───────────────────────────────────────────────────
			[
				'key'       => 'field_ecs_content_tab',
				'label'     => 'Content',
				'type'      => 'tab',
				'placement' => 'left',
			],
			[
				'key'   => 'field_ecs_label',
				'label' => 'Eyebrow Label',
				'name'  => 'label',
				'type'  => 'text',
			],
			[
				'key'           => 'field_ecs_heading_centered',
				'label'         => 'Centered',
				'name'          => 'heading_centered',
				'type'          => 'true_false',
				'default_value' => 0,
				'ui'            => 1,
			],
			[
				'key'   => 'field_ecs_heading',
				'label' => 'Heading',
				'name'  => 'heading',
				'type'  => 'text',
			],
			[
				'key'   => 'field_ecs_subheading',
				'label' => 'Subheading',
				'name'  => 'subheading',
				'type'  => 'textarea',
				'rows'  => 3,
			],

			// ─── Form ──────────────────────────────────────────────────────
			[
				'key'       => 'field_ecs_form_tab',
				'label'     => 'Form',
				'type'      => 'tab',
				'placement' => 'left',
			],
			[
				'key'           => 'field_ecs_form_id',
				'label'         => 'Gravity Form ID',
				'name'          => 'form_id',
				'type'          => 'number',
				'instructions'  => 'ID of the Gravity Form to render. Find it in Forms > All Forms (the "ID" column).',
				'default_value' => 1,
				'min'           => 1,
				'step'          => 1,
			],
			[
				'key'           => 'field_ecs_submit_label',
				'label'         => 'Submit Button Label',
				'name'          => 'submit_label',
				'type'          => 'text',
				'default_value' => 'Versturen',
			],

			// ─── Settings ──────────────────────────────────────────────────
			[
				'key'       => 'field_ecs_settings_tab',
				'label'     => 'Settings',
				'type'      => 'tab',
				'placement' => 'left',
			],
			[
				'key'            => 'field_ecs_bg_color',
				'label'          => 'Background Color',
				'name'           => 'bg_color',
				'type'           => 'color_picker',
				'enable_opacity' => 1,
			],
			[
				'key'           => 'field_ecs_theme_color',
				'label'         => 'Theme Color',
				'name'          => 'theme_color',
				'type'          => 'select',
				'choices'       => ['green' => 'Green', 'dark' => 'Dark'],
				'default_value' => 'green',
				'return_format' => 'value',
				'instructions'  => 'Applied to the dot, submit button, and input focus ring.',
			],

			// ─── Spacings ──────────────────────────────────────────────────
			[
				'key'       => 'field_ecs_spacings_tab',
				'label'     => 'Spacings',
				'type'      => 'tab',
				'placement' => 'left',
			],
			[
				'key'        => 'field_ecs_spacings',
				'label'      => 'Spacings',
				'name'       => 'spacings',
				'type'       => 'group',
				'layout'     => 'row',
				'sub_fields' => [
					[
						'key'           => 'field_ecs_spacings_pt',
						'label'         => 'Padding Top',
						'name'          => 'padding_top',
						'type'          => 'true_false',
						'default_value' => 1,
						'ui'            => 1,
					],
					[
						'key'           => 'field_ecs_spacings_pb',
						'label'         => 'Padding Bottom',
						'name'          => 'padding_bottom',
						'type'          => 'true_false',
						'default_value' => 1,
						'ui'            => 1,
					],
				],
			],

		],
		'location' => [
			[
				[
					'param'    => 'block',
					'operator' => '==',
					'value'    => 'acf/employer-contact-section',
				],
			],
		],
		'active' => true,
	] );
} );
