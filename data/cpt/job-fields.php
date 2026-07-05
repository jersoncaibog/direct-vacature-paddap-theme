<?php

/**
 * Push all taxonomy metaboxes for the job post type below the ACF side boxes
 * by moving them from 'core' priority to 'default', ensuring Uitgelicht (ACF
 * 'high' priority) always renders first in the sidebar.
 */
add_action('add_meta_boxes_job', function () {
    global $wp_meta_boxes;
    $side = &$wp_meta_boxes['job']['side'] ?? null;
    if (!$side) return;

    $taxonomy_box_ids = ['dienstverbanddiv', 'opdrachtgeverdiv', 'recruiterdiv'];

    foreach (['core', 'high'] as $priority) {
        if (empty($side[$priority])) continue;
        foreach ($taxonomy_box_ids as $id) {
            if (isset($side[$priority][$id])) {
                $side['default'][$id] = $side[$priority][$id];
                unset($side[$priority][$id]);
            }
        }
    }
}, 999);

add_action('acf/save_post', function ($post_id) {
    if (get_post_type($post_id) !== 'job') return;
    $title = get_field('title', $post_id);
    if ($title) {
        remove_action('acf/save_post', __FUNCTION__);
        wp_update_post(['ID' => $post_id, 'post_title' => $title]);
    }
}, 20);

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_job_details',
        'title'  => 'Job Details',
        'fields' => [

            /* ── Title ─────────────────────────────────────────────── */
            [
                'key'   => 'field_job_title',
                'label' => 'Title',
                'name'  => 'title',
                'type'  => 'text',
            ],

            /* ── Excerpt ────────────────────────────────────────────── */
            [
                'key'   => 'field_job_excerpt',
                'label' => 'Excerpt',
                'name'  => 'excerpt',
                'type'  => 'textarea',
                'rows'  => 3,
            ],
            
            /* ── Intro Paragraph ────────────────────────────────────── */
            [
                'key'          => 'field_job_description',
                'label'        => 'Intro Paragraph',
                'name'         => 'description',
                'type'         => 'wysiwyg',
                'tabs'         => 'all',
                'media_upload' => 0,
            ],

            /* ── Content (rich text) ─────────────────────────────────── */
            [
                'key'          => 'field_job_content',
                'label'        => 'Content',
                'name'         => 'content',
                'type'         => 'wysiwyg',
                'instructions' => 'Gebruik H2/H3 voor tussenkopjes en de bulletlijst-knop voor opsommingen.',
                'tabs'         => 'all',
                'toolbar'      => 'full',
                'media_upload' => 0,
            ],

            /* ── Location ─────────────────────────────────────────────── */
            [
                'key'               => 'field_job_location',
                'label'             => 'Location',
                'name'              => 'location',
                'aria-label'        => '',
                'type'              => 'google_map',
                'instructions'      => '',
                'required'          => 0,
                'conditional_logic' => 0,
                'wrapper'           => [
                    'width' => '',
                    'class' => '',
                    'id'    => '',
                ],
                'center_lat'        => '52.3676',
                'center_lng'        => '4.9041',
                'zoom'              => 10,
                'height'            => 300,
                'allow_in_bindings' => 0,
            ],

            /* ── Travel Time ──────────────────────────────────────────── */
            [
                'key'           => 'field_job_show_travel_time',
                'label'         => 'Toon reistijd-module',
                'name'          => 'show_travel_time',
                'type'          => 'true_false',
                'instructions'  => 'Aan: toon de "Bereken je reistijd"-sectie op de vacaturepagina. Vereist een ingestelde locatie.',
                'ui'            => 1,
                'default_value' => 0,
            ],

            /* ── Salary ─────────────────────────────────────────────── */
            [
                'key'         => 'field_job_salary',
                'label'       => 'Salary',
                'name'        => 'salary',
                'type'        => 'text',
                'placeholder' => 'e.g. €3.000 – €4.500 per month',
            ],

            /* ── City ───────────────────────────────────────────────── */
            [
                'key'         => 'field_job_city',
                'label'       => 'City',
                'name'        => 'city',
                'type'        => 'text',
                'placeholder' => 'e.g. Amsterdam',
                'wrapper'     => ['width' => '50'],
            ],

            /* ── External ID ────────────────────────────────────────── */
            [
                'key'         => 'field_job_external_id',
                'label'       => 'External ID',
                'name'        => 'external_id',
                'type'        => 'text',
                'instructions'=> 'ID from the external job source (e.g. RecruitNow).',
                'wrapper'     => ['width' => '50'],
            ],


            // Employment Type, Number of Hours and Education Level are now
            // taxonomies (see data/cpt/job-taxonomies.php). Healthcare Setting
            // is covered by the Branches taxonomy.

            // Recruiter is now selected via the Recruiters taxonomy metabox.

            // Not used in current design — uncomment when needed:

            /*
            [ // Experience level
                'key'           => 'field_job_experience_level',
                'label'         => 'Experience Level',
                'name'          => 'experience_level',
                'type'          => 'select',
                'choices'       => [
                    'no_experience' => 'No experience required',
                    'junior'        => 'Junior (0–2 years)',
                    'medior'        => 'Medior (2–5 years)',
                    'senior'        => 'Senior (5+ years)',
                ],
                'multiple'      => 0,
                'return_format' => 'value',
                'ui'            => 1,
            ],
            [ // Skills required
                'key'          => 'field_job_skills',
                'label'        => 'Skills Required',
                'name'         => 'skills',
                'type'         => 'textarea',
                'rows'         => 4,
                'instructions' => 'One skill per line.',
            ],
            [ // Employer
                'key'        => 'field_job_employer',
                'label'      => 'Employer',
                'name'       => 'employer',
                'type'       => 'group',
                'layout'     => 'block',
                'sub_fields' => [
                    [
                        'key'   => 'field_job_employer_name',
                        'label' => 'Name',
                        'name'  => 'name',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_job_employer_description',
                        'label' => 'Description',
                        'name'  => 'description',
                        'type'  => 'textarea',
                        'rows'  => 4,
                    ],
                ],
            ],
            [ // Work setup
                'key'           => 'field_job_work_setup',
                'label'         => 'Work Setup',
                'name'          => 'work_setup',
                'type'          => 'select',
                'choices'       => [
                    'onsite' => 'On-site',
                    'remote' => 'Remote',
                    'hybrid' => 'Hybrid',
                ],
                'multiple'      => 0,
                'return_format' => 'value',
                'ui'            => 1,
            ],
            [ // Contract length
                'key'          => 'field_job_contract_length',
                'label'        => 'Contract Length',
                'name'         => 'contract_length',
                'type'         => 'text',
                'placeholder'  => 'e.g. 6 months, Permanent',
                'instructions' => 'Leave blank if not applicable.',
            ],
            [ // Language requirements
                'key'         => 'field_job_languages',
                'label'       => 'Language Requirements',
                'name'        => 'language_requirements',
                'type'        => 'text',
                'placeholder' => 'e.g. Dutch (fluent), English (basic)',
            ],
            */

        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'job',
                ],
            ],
        ],
        'menu_order'        => 0,
        'position'          => 'normal',
        'label_placement'   => 'top',
        'active'            => true,
    ]);

    acf_add_local_field_group([
        'key'      => 'group_job_uitgelicht',
        'title'    => 'Uitgelicht',
        'fields'   => [
            [
                'key'           => 'field_job_uitgelicht',
                'label'         => 'Uitgelicht',
                'name'          => 'uitgelicht',
                'type'          => 'true_false',
                'instructions'  => 'Markeer deze vacature als uitgelicht.',
                'default_value' => 0,
                'ui'            => 1,
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'job',
                ],
            ],
        ],
        'menu_order'      => 0,
        'position'        => 'side',
        'label_placement' => 'top',
        'active'          => true,
    ]);

    acf_add_local_field_group([
        'key'      => 'group_job_internal_job',
        'title'    => 'Internal Job',
        'fields'   => [
            [
                'key'           => 'field_job_internal_job',
                'label'         => 'Internal Job',
                'name'          => 'internal_job',
                'type'          => 'true_false',
                'instructions'  => 'Toon deze vacature als gerelateerde vacature op niet-vacature pagina\'s.',
                'default_value' => 0,
                'ui'            => 1,
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'job',
                ],
            ],
        ],
        'menu_order'      => 1,
        'position'        => 'side',
        'label_placement' => 'top',
        'active'          => true,
    ]);

    acf_add_local_field_group([
        'key'    => 'group_job_pie_chart',
        'title'  => 'Pie Chart',
        'fields' => [
            [
                'key'           => 'field_job_show_pie_chart',
                'label'         => 'Toon pie chart',
                'name'          => 'show_pie_chart',
                'type'          => 'true_false',
                'instructions'  => 'Aan: toon de "Zo ziet je dag eruit"-sectie op de vacaturepagina.',
                'ui'            => 1,
                'default_value' => 0,
            ],
            [
                'key'          => 'field_job_pie_heading',
                'label'        => 'Heading',
                'name'         => 'pie_heading',
                'type'         => 'textarea',
                'rows'         => 3,
                'instructions' => 'Use line breaks to split across lines. Leave the whole section empty to hide it.',
            ],
            [
                'key'          => 'field_job_pie_parts',
                'label'        => 'Pie Parts',
                'name'         => 'pie_parts',
                'type'         => 'repeater',
                'button_label' => 'Add Part',
                'layout'       => 'block',
                'instructions' => 'Percentages should add up to 100 for a complete pie.',
                'sub_fields'   => [
                    [
                        'key'           => 'field_job_pie_part_percentage',
                        'label'         => 'Percentage',
                        'name'          => 'percentage',
                        'type'          => 'number',
                        'min'           => 0,
                        'max'           => 100,
                        'append'        => '%',
                        'default_value' => 25,
                        'wrapper'       => ['width' => '30'],
                    ],
                    [
                        'key'     => 'field_job_pie_part_title',
                        'label'   => 'Title',
                        'name'    => 'title',
                        'type'    => 'text',
                        'wrapper' => ['width' => '70'],
                    ],
                    [
                        'key'   => 'field_job_pie_part_description',
                        'label' => 'Description',
                        'name'  => 'description',
                        'type'  => 'textarea',
                        'rows'  => 4,
                    ],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'job',
                ],
            ],
        ],
        'menu_order'        => 2,
        'position'          => 'normal',
        'label_placement'   => 'top',
        'active'            => true,
    ]);

    acf_add_local_field_group([
        'key'    => 'group_job_career_prospects',
        'title'  => 'Career Prospects',
        'fields' => [
            [
                'key'           => 'field_job_cp_show',
                'label'         => 'Show Career Prospects',
                'name'          => 'show_career_prospects',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 1,
            ],
            [
                'key'           => 'field_job_cp_heading',
                'label'         => 'Heading',
                'name'          => 'career_prospects_heading',
                'type'          => 'text',
                'default_value' => 'Jouw carrièreperspectief',
            ],
            [
                'key'          => 'field_job_cp_rows',
                'label'        => 'Growth Opportunities',
                'name'         => 'career_prospects',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add growth opportunity',
                'sub_fields'   => [
                    [
                        'key'     => 'field_job_cp_title',
                        'label'   => 'Title',
                        'name'    => 'title',
                        'type'    => 'text',
                        'wrapper' => ['width' => '40'],
                    ],
                    [
                        'key'           => 'field_job_cp_steps',
                        'label'         => 'Number of steps',
                        'name'          => 'steps',
                        'type'          => 'number',
                        'min'           => 1,
                        'max'           => 12,
                        'default_value' => 4,
                        'instructions'  => 'Total steps including the final diploma. E.g. 4 = three numbered circles + the diploma.',
                        'wrapper'       => ['width' => '30'],
                    ],
                    [
                        'key'          => 'field_job_cp_active',
                        'label'        => 'Active from step',
                        'name'         => 'active_from',
                        'type'         => 'number',
                        'min'          => 1,
                        'instructions' => 'From which step the path turns dark toward the diploma. Leave empty for none.',
                        'wrapper'      => ['width' => '30'],
                    ],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'job',
                ],
            ],
        ],
        'menu_order'        => 3,
        'position'          => 'normal',
        'label_placement'   => 'top',
        'active'            => true,
    ]);
});
