<?php

namespace atc\WHx4\Modules\Events\Fields;

use atc\WXC\Contracts\FieldGroupInterface;

final class EventFields implements FieldGroupInterface
{
    public static function register(): void
    {
        if ( !function_exists('acf_add_local_field_group') ) return;
        
        //use atc\WHx4\Migrations\FieldKeyMigrator;
        /*
        // Migrate
        FieldKeyMigrator::migrate([
            'field_624775f4b6221' => [
                'new_field_key' => 'field_whx4_modulename_first_name',
                'old_meta_key'  => 'first_name',
                'new_meta_key'  => 'whx4_modulename_first_name',
            ],
            'field_abc123xyz456' => [
                'new_field_key' => 'field_whx4_notes',
                // no meta_key rename
            ],
        ]);
        */
        
        // TODO: add series field
        
        
        acf_add_local_field_group([
            'key'    => 'group_event_fields',
            'title'  => 'WHx4 Event Details',
            'fields' => [
                [
                    'key' => 'field_whx4_events_when_tab',
                    'label' => 'When',
                    'name' => '',
                    'aria-label' => '',
                    'type' => 'tab',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '10',
                        'class' => '',
                        'id' => '',
                    ],
                    'placement' => 'top',
                    'endpoint' => 0,
                    'selected' => 0,
                ],
                [
                    'key'   => 'field_whx4_events_start_date',
                    'label' => 'Start Date',
                    'name'  => 'whx4_events_start_date',
                    'type'  => 'date_picker',
                    'display_format' => 'Y-m-d',
                    'return_format'  => 'Y-m-d',
                    'required' => 0, // TODO: set to 1 when migration from EM is complete
                    //'conditional_logic' => 0,
                    'conditional_logic' => [
                        [
                            [
                                'param'    => 'post_type',
                                'operator' => '==',
                                'value'    => 'whx4_event',
                            ]
                        ]
                    ],
                    'wrapper' => [
                        'width' => '20',
                        'class' => '',
                        'id' => '',
                    ],
                ],
                [
                    'key'   => 'field_whx4_events_start_time',
                    'label' => 'Start Time',
                    'name'  => 'whx4_events_start_time',
                    'type'  => 'time_picker',
                    'display_format' => 'H:i',
                    'return_format'  => 'H:i:s',
                    'required' => 0,
                    //'conditional_logic' => 0,
                    'conditional_logic' => [
                        [
                            [
                                'param'    => 'post_type',
                                'operator' => '==',
                                'value'    => 'whx4_event',
                            ]
                        ]
                    ],
                    'wrapper' => [
                        'width' => '20',
                        'class' => '',
                        'id' => '',
                    ],
                ],
                [
                    'key'   => 'field_whx4_events_end_date',
                    'label' => 'End Date',
                    'name'  => 'whx4_events_end_date',
                    'type'  => 'date_picker',
                    'required' => 0,
                    'display_format' => 'Y-m-d',
                    'return_format'  => 'Y-m-d',
                    //'conditional_logic' => 0,
                    'conditional_logic' => [
                        [
                            [
                                'param'    => 'post_type',
                                'operator' => '==',
                                'value'    => 'whx4_event',
                            ]
                        ]
                    ],
                    'wrapper' => [
                        'width' => '20',
                        'class' => '',
                        'id' => '',
                    ],
                ],
                [
                    'key'   => 'field_whx4_events_end_time',
                    'label' => 'End Time',
                    'name'  => 'whx4_events_end_time',
                    'type'  => 'time_picker',
                    'required' => 0,
                    'display_format' => 'H:i',
                    'return_format'  => 'H:i:s',
                    //'conditional_logic' => 0,
                    'conditional_logic' => [
                        [
                            [
                                'param'    => 'post_type',
                                'operator' => '==',
                                'value'    => 'whx4_event',
                            ]
                        ]
                    ],
                    'wrapper' => [
                        'width' => '20',
                        'class' => '',
                        'id' => '',
                    ],
                ],
                [
                    'key'   => 'field_whx4_events_timezone',
                    'label' => 'Timezone',
                    'name'  => 'whx4_events_timezone',
                    'type'  => 'text',
                    'required' => 0,
                    //'conditional_logic' => 0,
                    'conditional_logic' => [
                        [
                            [
                                'param'    => 'post_type',
                                'operator' => '==',
                                'value'    => 'whx4_event',
                            ]
                        ]
                    ],
                    'wrapper' => [
                        'width' => '20',
                        'class' => '',
                        'id' => '',
                    ],
                ],
                [
                    'key'   => 'field_whx4_events_timezone_txt',
                    'label' => 'Timezone (TXT)',
                    'name'  => 'whx4_events_timezone_txt',
                    'type'  => 'text',
                    'required' => 0,
                    //'conditional_logic' => 0,
                    'conditional_logic' => [
                        [
                            [
                                'param'    => 'post_type',
                                'operator' => '==',
                                'value'    => 'whx4_event',
                            ]
                        ]
                    ],
                    'wrapper' => [
                        'width' => '20',
                        'class' => '',
                        'id' => '',
                    ],
                ],
                [
                    'key'   => 'field_whx4_events_is_all_day',
                    'label' => 'All Day Event',
                    'name' => 'whx4_events_is_all_day',
                    'aria-label' => '',
                    'type' => 'true_false',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '10',
                        'class' => '',
                        'id' => '',
                    ],
                    'message' => '',
                    'default_value' => 0,
                    'ui' => 0,
                    'ui_on_text' => '',
                    'ui_off_text' => '',
                ],
				[
					'key'	=>	'field_whx4_hours_txt',
					'label' => 'Special Hours notice',
					'name' => 'whx4_hours_txt',
					'aria-label' => '',
					'type' => 'text',
					'instructions' => 'Any text saved to this field will be displayed via the [hours] shortcode as an override to the standard start time to end time display.',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '60',
						'class' => '',
						'id' => '',
					],
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				],
                [
                    'key' => 'field_whx4_events_is_recurring',
                    'label' => 'Recurring Event?',
                    'name' => 'whx4_events_is_recurring',
                    'type' => 'true_false',
                    'ui' => 1,
                    //'conditional_logic' => 0,
                    'conditional_logic' => [
                        [
                            [
                                'param'    => 'post_type',
                                'operator' => '==',
                                'value'    => 'whx4_event',
                            ]
                        ]
                    ],
                ],
                // START recurrence rules WIP
                [
                    'key' => 'field_whx4_events_recurrence_tab',
                    'label' => 'Recurrence Rules',
                    'name' => '',
                    'aria-label' => '',
                    'type' => 'tab',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '10',
                        'class' => '',
                        'id' => '',
                    ],
                    'placement' => 'top',
                    'endpoint' => 0,
                    'selected' => 0,                    
                    'conditional_logic' => [
                        [
                            [
                                'field' => 'field_whx4_events_is_recurring',
                                'operator' => '==',
                                'value' => '1',
                            ]
                        ]
                    ],
                ],
                [
                    'key' => 'field_whx4_events_recurrence_human',
                    'label' => 'Repeats',
                    'name' => 'whx4_events_recurrence_human',
                    'type' => 'group',
                    'layout' => 'block',
                    'sub_fields' => [
                        [
                            'key' => 'field_whx4_events_freq',
                            'label' => 'Frequency',
                            'name' => 'freq',
                            'type' => 'select',
                            'choices' => [
                                'DAILY'   => 'Daily',
                                'WEEKLY'  => 'Weekly',
                                'MONTHLY' => 'Monthly',
                                'YEARLY'  => 'Yearly',
                            ],
                            'required' => 1,
                            'wrapper' => [
                                'width' => '20',
                                'class' => '',
                                'id' => '',
                            ],
                        ],
                        [
                            'key' => 'field_whx4_events_interval',
                            'label' => 'Interval',
                            'name' => 'interval',
                            'type' => 'number',
                            'default_value' => 1,
                            'min' => 1,
                            'wrapper' => [
                                'width' => '20',
                                'class' => '',
                                'id' => '',
                            ],
                        ],
                        [
                            'key' => 'field_whx4_events_byday',
                            'label' => 'Days of the Week',
                            'name' => 'byday',
                            'type' => 'checkbox',
                            'choices' => [
                                'MO' => 'Monday',
                                'TU' => 'Tuesday',
                                'WE' => 'Wednesday',
                                'TH' => 'Thursday',
                                'FR' => 'Friday',
                                'SA' => 'Saturday',
                                'SU' => 'Sunday',
                            ],
                            'conditional_logic' => [
                                [
                                    [
                                        'field' => 'field_whx4_events_freq',
                                        'operator' => '==',
                                        'value' => 'WEEKLY',
                                    ]
                                ]
                            ],
                            'wrapper' => [
                                'width' => '20',
                                'class' => '',
                                'id' => '',
                            ],
                        ],
                        [
                            'key' => 'field_whx4_events_bymonth',
                            'label' => 'Months',
                            'name' => 'bymonth',
                            'type' => 'checkbox',
                            'choices' => [
                                '1' => 'January',
                                '2' => 'February',
                                '3' => 'March',
                                '4' => 'April',
                                '5' => 'May',
                                '6' => 'June',
                                '7' => 'July',
                                '8' => 'August',
                                '9' => 'September',
                                '10' => 'October',
                                '11' => 'November',
                                '12' => 'December',
                            ],
                            'conditional_logic' => [
                                [
                                    [
                                        'field' => 'field_whx4_events_freq',
                                        'operator' => '==',
                                        'value' => 'YEARLY',
                                    ]
                                ]
                            ],
                            'wrapper' => [
                                'width' => '20',
                                'class' => '',
                                'id' => '',
                            ],
                        ],
                        [
                            'key' => 'field_whx4_events_count',
                            'label' => 'Number of occurrences',
                            'name' => 'count',
                            'type' => 'number',
                            'min' => 1,
                            'wrapper' => [
                                'width' => '20',
                                'class' => '',
                                'id' => '',
                            ],
                        ],
                        [
                            'key' => 'field_whx4_events_until',
                            'label' => 'Repeat until',
                            'name' => 'until',
                            'type' => 'date_picker',
                            'display_format' => 'Y-m-d',
                            'return_format'  => 'Y-m-d',
                            'wrapper' => [
                                'width' => '20',
                                'class' => '',
                                'id' => '',
                            ],
                        ],
                    ],
                    'conditional_logic' => [
                        [
                            [
                                'field' => 'field_whx4_events_is_recurring',
                                'operator' => '==',
                                'value' => '1',
                            ]
                        ]
                    ],
                ],
                [
                    'key'           => 'field_whx4_events_excluded_dates',
                    'label'         => 'Excluded Dates (Read-only)',
                    'name'          => 'whx4_events_excluded_dates',
                    'type'          => 'textarea',
                    'instructions'  => 'Automatically updated from the instance list.',
                    'readonly'      => 1,
                    'rows'          => 3,
                    'wrapper'       => [
                        'width' => '40',
                    ],
                    'conditional_logic' => [
                        [
                            [
                                'field' => 'field_whx4_events_is_recurring',
                                'operator' => '==',
                                'value' => '1',
                            ]
                        ]
                    ],
                ],
                [
                    'key'   => 'field_whx4_events_rrule',
                    'label' => 'Recurrence Rule',
                    'name'  => 'whx4_events_rrule',
                    'type'  => 'text',
                    'instructions' => 'iCal RRULE format (e.g. FREQ=WEEKLY;BYDAY=MO,WE)',
                    'required' => 0,
                    'readonly' => 1,
                    'wrapper' => [
                        'width' => '20',
                        'class' => '',
                        'id' => '',
                    ],
                    'conditional_logic' => [
                        [
                            [
                                'field' => 'field_whx4_events_is_recurring',
                                'operator' => '==',
                                'value' => '1',
                            ]
                        ]
                    ],
                ],
                // END recurrence rules WIP
                
                [
                    'key'   => 'field_whx4_events_legacy_em_post_id',
                    'label' => 'Legacy EM Event Post ID',
                    'name'  => 'whx4_events_legacy_em_post_id',//was whx4_events_legacy_em_event_id
                    'type'  => 'number',
                    'readonly' => 1,
                    'wrapper' => [
                        'width' => '20',
                    ],
                ],
                [
                    'key'   => 'field_whx4_events_legacy_em_row_id',
                    'label' => 'Legacy `em_events` Row ID',
                    'name'  => 'whx4_events_legacy_em_row_id',
                    'type'  => 'number',
                    'readonly' => 1,
                    'wrapper' => [
                        'width' => '20',
                    ],
                ],
                // -----
                // WHERE
                // -----
                [
                    'key' => 'field_whx4_events_where_tab',
                    'label' => 'Where',
                    'name' => '',
                    'aria-label' => '',
                    'type' => 'tab',
                    'instructions' => '',
                    'required' => 0,
                    //'conditional_logic' => 0,
                    'conditional_logic' => [
                        [
                            [
                                'param'    => 'post_type',
                                'operator' => '==',
                                'value'    => 'whx4_event',
                            ]
                        ]
                    ],
                    'wrapper' => [
                        'width' => '10',
                        'class' => '',
                        'id' => '',
                    ],
                    'placement' => 'top',
                    'endpoint' => 0,
                    'selected' => 0,
                ],
                [
                    'key' => 'field_whx4_events_location', //'key' => 'field_65fa029314e00',
                    'label' => 'Event Location',
                    'name' => 'event_location', // OR: 'location'?
                    'aria-label' => '',
                    'type' => 'post_object',
                    'instructions' => '',
                    'required' => 0,
                    //'conditional_logic' => 0,
                    'conditional_logic' => [
                        [
                            [
                                'param'    => 'post_type',
                                'operator' => '==',
                                'value'    => 'whx4_event',
                            ]
                        ]
                    ],
                    'wrapper' => [
                        'width' => '33',
                        'class' => '',
                        'id' => '',
                    ],
                    'post_type' => [
                        0 => 'venue',
                    ],
                    'post_status' => '',
                    'taxonomy' => '',
                    'return_format' => 'object',
                    'multiple' => 0,
                    'allow_null' => 0,
                    'bidirectional' => 0,
                    'ui' => 1,
                    'bidirectional_target' => [
                    ],
                ],
                [
                    'key' => 'field_whx4_events_location_txt', //'key' => 'field_6620441923668',
                    'label' => 'Event Location TXT',
                    'name' => 'whx4_events_location_txt',
                    'aria-label' => '',
                    'type' => 'text',
                    'instructions' => '',
                    'required' => 0,
                    //'conditional_logic' => 0,
                    'conditional_logic' => [
                        [
                            [
                                'param'    => 'post_type',
                                'operator' => '==',
                                'value'    => 'whx4_event',
                            ]
                        ]
                    ],
                    'wrapper' => [
                        'width' => '33',
                        'class' => '',
                        'id' => '',
                    ],
                    'default_value' => '',
                    'maxlength' => '',
                    'placeholder' => '',
                    'prepend' => '',
                    'append' => '',
                ],
                [
                    'key' => 'field_whx4_events_address_txt', //'key' => 'field_6620443023669',
                    'label' => 'Address TXT',
                    'name' => 'whx4_events_address_txt',
                    'aria-label' => '',
                    'type' => 'text',
                    'instructions' => '',
                    'required' => 0,
                    //'conditional_logic' => 0,
                    'conditional_logic' => [
                        [
                            [
                                'param'    => 'post_type',
                                'operator' => '==',
                                'value'    => 'whx4_event',
                            ]
                        ]
                    ],
                    'wrapper' => [
                        'width' => '33',
                        'class' => '',
                        'id' => '',
                    ],
                    'default_value' => '',
                    'maxlength' => '',
                    'placeholder' => '',
                    'prepend' => '',
                    'append' => '',
                ],
                // -----
                // Series
                // -----
				[
					'key' => 'field_whx4_series_tab',
					'label' => 'Event Series',
					'name' => 'series_tab',
					'aria-label' => '',
					'type' => 'tab',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '',
						'class' => '',
						'id' => '',
					],
					'placement' => 'top',
					'endpoint' => 0,
					'selected' => 0,
				],
				[
					'key'    =>    'field_whx4_632a27ff8450f',
					//'key' => 'field_632a27ff8450f',
					'label' => 'Event Series (v2 bidirectional)',
					'name' => 'event_series',
					'aria-label' => '',
					'type' => 'relationship',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '50',
						'class' => '',
						'id' => '',
					],
					'relevanssi_exclude' => 0,
					'post_type' => [
						0 => 'event_series',
					],
					'post_status' => '',
					'taxonomy' => '',
					'filters' => [
						0 => 'search',
					],
					'return_format' => 'id',
					'min' => '',
					'max' => '',
					'elements' => '',
					'bidirectional' => 0,
					'bidirectional_target' => [],
				],
				/*[
					'key'    =>    'field_whx4_627bf1670a5a7',
					//'key'    =>    'field_whx4_event_series',
					//'key' => 'field_627bf1670a5a7',
					'label' => 'Event Series (v1)',
					'name' => 'event_series_v1',
					'aria-label' => '',
					'type' => 'relationship',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '50',
						'class' => '',
						'id' => '',
					],
					'relevanssi_exclude' => 0,
					'post_type' => [
						0 => 'event_series',
					],
					'post_status' => '',
					'taxonomy' => '',
					'filters' => [
						0 => 'search',
					],
					'return_format' => 'id',
					'min' => '',
					'max' => '',
					'elements' => '',
					'bidirectional' => 0,
					'bidirectional_target' => [],
				],*/
				// Ticketing info
				[
					'key'    =>    'field_whx4_61cb8ef332984',
					//'key'    =>    'field_whx4_event_ticketing_tab',
					//'key' => 'field_61cb8ef332984',
					'label' => 'Ticketing',
					'name' => 'ticketing_tab',
					'aria-label' => '',
					'type' => 'tab',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '',
						'class' => '',
						'id' => '',
					],
					'placement' => 'top',
					'endpoint' => 0,
					'selected' => 0,
				],
				[
					'key'    =>    'field_whx4_6313b5b1a968b',
					//'key'    =>    'field_whx4_show_ticketing_info',
					//'key' => 'field_6313b5b1a968b',
					'label' => 'Show Ticketing Info?',
					'name' => 'show_ticketing_info',
					'aria-label' => '',
					'type' => 'true_false',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '20',
						'class' => '',
						'id' => '',
					],
					'message' => 'Yes, show it on the front end',
					'default_value' => 0,
					'ui' => 0,
					'ui_on_text' => '',
					'ui_off_text' => '',
				],
				[
					'key'    =>    'field_whx4_63125380297ab',
					//'key'    =>    'field_whx4_ticket_info_header',
					//'key' => 'field_63125380297ab',
					'label' => 'Ticket Info Header',
					'name' => 'ticket_info_header',
					'aria-label' => '',
					'type' => 'text',
					'instructions' => 'e.g. "Tickets"',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '80',
						'class' => '',
						'id' => '',
					],
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				],
				[
					'key'    =>    'field_whx4_63125393297ac',
					//'key'    =>    'field_whx4_ticket_info',
					//'key' => 'field_63125393297ac',
					'label' => 'Ticket Info',
					'name' => 'ticket_info',
					'aria-label' => '',
					'type' => 'wysiwyg',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '',
						'class' => '',
						'id' => '',
					],
					'default_value' => '',
					'tabs' => 'all',
					'toolbar' => 'full',
					'media_upload' => 1,
					'delay' => 0,
				],
				[
					'key'    =>    'field_whx4_631253b7297ad',
					//'key'    =>    'field_whx4_show_ticketing_urls',
					//'key' => 'field_631253b7297ad',
					'label' => 'Show Ticketing URLs?',
					'name' => 'show_ticketing_urls',
					'aria-label' => '',
					'type' => 'true_false',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '',
						'class' => '',
						'id' => '',
					],
					'message' => 'Yes, show them on the front end',
					'default_value' => 0,
					'ui' => 0,
					'ui_on_text' => '',
					'ui_off_text' => '',
				],
				[
					'key'    =>    'field_whx4_62eaf8a23a21f',
					//'key'    =>    'field_whx4_ticket_urls',
					//'key' => 'field_62eaf8a23a21f',
					'label' => 'Ticket URLs',
					'name' => 'ticket_urls',
					'aria-label' => '',
					'type' => 'repeater',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '',
						'class' => '',
						'id' => '',
					],
					'collapsed' => '',
					'min' => 0,
					'max' => 0,
					'layout' => 'table',
					'button_label' => 'Add Row',
					'rows_per_page' => 20,
					'sub_fields' => [
						[
							'key'    =>    'field_whx4_62eaf8e03a221',
							//'key'    =>    'field_whx4_ticket_url_link_text',
							//'key' => 'field_62eaf8e03a221',
							'label' => 'Ticket URL Link Text',
							'name' => 'ticket_url_link_text',
							'aria-label' => '',
							'type' => 'text',
							'instructions' => '',
							'required' => 0,
							'conditional_logic' => 0,
							'wrapper' => [
								'width' => '40',
								'class' => '',
								'id' => '',
							],
							'default_value' => '',
							'placeholder' => '',
							'prepend' => '',
							'append' => '',
							'maxlength' => '',
							'parent_repeater' => 'field_whx4_ticket_urls',
						],
						[
							'key'    =>    'field_whx4_63123f8f5da4a',
							//'key'    =>    'field_whx4_ovationtix_id',
							//'key' => 'field_63123f8f5da4a',
							'label' => 'OvationTix Event ID',
							'name' => 'ovationtix_id',
							'aria-label' => '',
							'type' => 'text',
							'instructions' => '',
							'required' => 0,
							'conditional_logic' => 0,
							'wrapper' => [
								'width' => '15',
								'class' => '',
								'id' => '',
							],
							'default_value' => '',
							'placeholder' => '',
							'prepend' => '',
							'append' => '',
							'maxlength' => '',
							'parent_repeater' => 'field_whx4_ticket_urls',
						],
						[
							'key'    =>    'field_whx4_62eaf8c83a220',
							//'key'    =>    'field_whx4_ticket_url',
							//'key' => 'field_62eaf8c83a220',
							'label' => 'Ticket URL',
							'name' => 'ticket_url',
							'aria-label' => '',
							'type' => 'url',
							'instructions' => 'This field is only to be used if the ticket url is NOT in the form https://ci.ovationtix.com/35174/production/OVATIONTIX_ID',
							'required' => 0,
							'conditional_logic' => 0,
							'wrapper' => [
								'width' => '45',
								'class' => '',
								'id' => '',
							],
							'default_value' => '',
							'placeholder' => '',
							'parent_repeater' => 'field_whx4_ticket_urls',
						],
					],
				],
				[
					'key'    =>    'field_whx4_5efa5605dda35',
					//'key'    =>    'field_whx4_primary_ticket_url',
					//'key' => 'field_5efa5605dda35',
					'label' => 'Primary Ticket URL',
					'name' => 'ticket_url',
					'aria-label' => '',
					'type' => 'url',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '',
						'class' => '',
						'id' => '',
					],
					'default_value' => '',
					'placeholder' => '',
				],
				[
					'key'    =>    'field_whx4_5efa5613dda36',
					//'key'    =>    'field_whx4_primary_ticket_url_link_text',
					//'key' => 'field_5efa5613dda36',
					'label' => 'Primary Ticket URL Link Text',
					'name' => 'ticket_url_link_text',
					'aria-label' => '',
					'type' => 'text',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => [
						[
							[
								'field' => 'field_whx4_ticket_url',
								'operator' => '!=empty',
							],
						],
					],
					'wrapper' => [
						'width' => '',
						'class' => '',
						'id' => '',
					],
					'default_value' => 'Buy Tickets',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				],
				// -----
				// Other
				// -----
				[
					'key'    =>    'field_whx4_61cb8f0132985',
					//'key'    =>    'field_whx4_event_other_tab',
					//'key' => 'field_61cb8f0132985',
					'label' => 'Other',
					'name' => 'other_tab',
					'aria-label' => '',
					'type' => 'tab',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '',
						'class' => '',
						'id' => '',
					],
					'placement' => 'top',
					'endpoint' => 0,
					'selected' => 0,
				],
				[
					'key'    =>    'field_whx4_5efa5626dda37',
					//'key'    =>    'field_whx4_event_hide_day_titles',
					//'key' => 'field_5efa5626dda37',
					'label' => 'Hide Day Titles?',
					'name' => 'hide_day_titles',
					'aria-label' => '',
					'type' => 'true_false',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '25',
						'class' => '',
						'id' => '',
					],
					'message' => 'Yes, hide them',
					'default_value' => 0,
					'ui' => 0,
					'ui_on_text' => '',
					'ui_off_text' => '',
				],
				[
					'key'    =>    'field_whx4_event_hide_special_notices',
					'label' => 'Hide Special Notices?',
					'name' => 'hide_special_notices',
					'aria-label' => '',
					'type' => 'true_false',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '25',
						'class' => '',
						'id' => '',
					],
					'message' => 'Yes, hide them',
					'default_value' => 0,
					'ui' => 0,
					'ui_on_text' => '',
					'ui_off_text' => '',
				],
				[
					'key'    =>    'field_whx4_5efa56750f99b',
					//'key'    =>    'field_whx4_event_title_uid',
					//'key' => 'field_5efa56750f99b',
					'label' => 'Title UID',
					'name' => 'title_uid',
					'aria-label' => '',
					'type' => 'text',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,
					'wrapper' => [
						'width' => '',
						'class' => '',
						'id' => '',
					],
					'default_value' => '',
					'placeholder' => '',
					'prepend' => '',
					'append' => '',
					'maxlength' => '',
				],
            ],
            'location' => [
                [
                    [
                        'param'    => 'post_type',
                        'operator' => '==',
                        'value'    => 'event',
                    ],
                ],
                [
                    [
                        'param'    => 'post_type',
                        'operator' => '==',
                        'value'    => 'whx4_event',
                    ],
                ],
				/*[
					[
						'param' => 'post_type',
						'operator' => '==',
						'value' => 'event-recurring',
					],
				], // deprecated (?) */
            ],
        ]);

        // Copied from ATCHQ/Local
        /*acf_add_local_field_group([
            'key' => 'group_65f9fc95e1756',
            'title' => 'Event Details WIP',
            'fields' => [
                [
                    'key' => 'field_6628206cd24ec',
                    'label' => 'Date/Time/Location',
                    'name' => '',
                    'aria-label' => '',
                    'type' => 'tab',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '10',
                        'class' => '',
                        'id' => '',
                    ],
                    'placement' => 'top',
                    'endpoint' => 0,
                    'selected' => 0,
                ],
                [
                    'key' => 'field_65f9fc96b5e13',
                    'label' => 'Event Start Date',
                    'name' => 'event_start_date',
                    'aria-label' => '',
                    'type' => 'date_picker',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '15',
                        'class' => '',
                        'id' => '',
                    ],
                    'display_format' => 'm/d/Y',
                    'return_format' => 'm/d/Y',
                    'first_day' => 1,
                    'default_to_current_date' => 0,
                ],
                [
                    'key' => 'field_65fa00d44c9a8',
                    'label' => 'Event End Date',
                    'name' => 'event_end_date',
                    'aria-label' => '',
                    'type' => 'date_picker',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '15',
                        'class' => '',
                        'id' => '',
                    ],
                    'display_format' => 'm/d/Y',
                    'return_format' => 'm/d/Y',
                    'first_day' => 1,
                    'default_to_current_date' => 0,
                ],
                [
                    'key' => 'field_65fa01c385ac0',
                    'label' => 'Start Time',
                    'name' => 'event_start_time',
                    'aria-label' => '',
                    'type' => 'time_picker',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '10',
                        'class' => '',
                        'id' => '',
                    ],
                    'display_format' => 'H:i',
                    'return_format' => 'H:i',
                ],
                [
                    'key' => 'field_65fa01da85ac1',
                    'label' => 'End Time',
                    'name' => 'event_end_time',
                    'aria-label' => '',
                    'type' => 'time_picker',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '10',
                        'class' => '',
                        'id' => '',
                    ],
                    'display_format' => 'H:i',
                    'return_format' => 'H:i',
                ],
                [
                    'key' => 'field_65fa024f17d24',
                    'label' => 'Event Timezone',
                    'name' => 'event_timezone',
                    'aria-label' => '',
                    'type' => 'text',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '15',
                        'class' => '',
                        'id' => '',
                    ],
                    'default_value' => '',
                    'maxlength' => '',
                    'placeholder' => '',
                    'prepend' => '',
                    'append' => '',
                ],
                [
                    'key' => 'field_66281ea405f6f',
                    'label' => 'Event Date/Time',
                    'name' => 'event_datetime',
                    'aria-label' => '',
                    'type' => 'date_time_picker',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '20',
                        'class' => '',
                        'id' => '',
                    ],
                    'display_format' => 'F j, Y H:i',
                    'return_format' => 'Y-m-d H:i',
                    'first_day' => 1,
                    'default_to_current_date' => 0,
                ],
                [
                    'key' => 'field_66207668c8594',
                    'label' => 'Event Start Timestamp',
                    'name' => 'event_start_ts',
                    'aria-label' => '',
                    'type' => 'text',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '15',
                        'class' => '',
                        'id' => '',
                    ],
                    'default_value' => '',
                    'maxlength' => '',
                    'placeholder' => '',
                    'prepend' => '',
                    'append' => '',
                ],
                [
                    'key' => 'field_6620767fc8595',
                    'label' => 'Event End Timestamp',
                    'name' => 'event_end_ts',
                    'aria-label' => '',
                    'type' => 'text',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '15',
                        'class' => '',
                        'id' => '',
                    ],
                    'default_value' => '',
                    'maxlength' => '',
                    'placeholder' => '',
                    'prepend' => '',
                    'append' => '',
                ],
                [
                    'key' => 'field_6620424b9412f',
                    'label' => 'Event Start GMT',
                    'name' => 'event_start',
                    'aria-label' => '',
                    'type' => 'date_time_picker',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '15',
                        'class' => '',
                        'id' => '',
                    ],
                    'display_format' => 'Y-m-d H:i:s',
                    'return_format' => 'Y-m-d H:i:s',
                    'first_day' => 1,
                    'default_to_current_date' => 0,
                ],
                [
                    'key' => 'field_6620428194130',
                    'label' => 'Event End GMT',
                    'name' => 'event_end',
                    'aria-label' => '',
                    'type' => 'date_time_picker',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '15',
                        'class' => '',
                        'id' => '',
                    ],
                    'display_format' => 'Y-m-d H:i:s',
                    'return_format' => 'Y-m-d H:i:s',
                    'first_day' => 1,
                    'default_to_current_date' => 0,
                ],
                [
                    'key' => 'field_66282082d24ed',
                    'label' => 'iCal Data',
                    'name' => '',
                    'aria-label' => '',
                    'type' => 'tab',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '10',
                        'class' => '',
                        'id' => '',
                    ],
                    'placement' => 'top',
                    'endpoint' => 0,
                    'selected' => 0,
                ],
                [
                    'key' => 'field_65fa02c068d33',
                    'label' => 'Recurrence Info TMP',
                    'name' => '',
                    'aria-label' => '',
                    'type' => 'message',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '25',
                        'class' => '',
                        'id' => '',
                    ],
                    'message' => 'WIP -- vars may include (SEE wpstc_em_events):
            recurrence_id
            recurrence_interval
            recurrence_freq
            recurrence_byday
            recurrence_byweekno
            recurrence_days',
                    'new_lines' => 'wpautop',
                    'esc_html' => 0,
                ],
                [
                    'key' => 'field_6620488a6ad55',
                    'label' => 'Recurring Event',
                    'name' => 'recurring',
                    'aria-label' => '',
                    'type' => 'true_false',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '15',
                        'class' => '',
                        'id' => '',
                    ],
                    'message' => '',
                    'default_value' => 0,
                    'ui' => 0,
                    'ui_on_text' => '',
                    'ui_off_text' => '',
                ],
                [
                    'key' => 'field_662045209dfdf',
                    'label' => 'UID',
                    'name' => 'uid',
                    'aria-label' => '',
                    'type' => 'text',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '40',
                        'class' => '',
                        'id' => '',
                    ],
                    'default_value' => '',
                    'maxlength' => '',
                    'placeholder' => '',
                    'prepend' => '',
                    'append' => '',
                ],
                [
                    'key' => 'field_6620478ead203',
                    'label' => 'UUID',
                    'name' => 'uuid',
                    'aria-label' => '',
                    'type' => 'text',
                    'instructions' => 'iCal field',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '30',
                        'class' => '',
                        'id' => '',
                    ],
                    'default_value' => '',
                    'maxlength' => '',
                    'placeholder' => '',
                    'prepend' => '',
                    'append' => '',
                ],
                [
                    'key' => 'field_662047a6ad204',
                    'label' => 'Unique Identifier',
                    'name' => 'unique_identifier',
                    'aria-label' => '',
                    'type' => 'text',
                    'instructions' => 'iCal field',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '30',
                        'class' => '',
                        'id' => '',
                    ],
                    'default_value' => '',
                    'maxlength' => '',
                    'placeholder' => '',
                    'prepend' => '',
                    'append' => '',
                ],
                [
                    'key' => 'field_66204d1747350',
                    'label' => 'Event URL',
                    'name' => 'event_url',
                    'aria-label' => '',
                    'type' => 'url',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => 0,
                    'wrapper' => [
                        'width' => '',
                        'class' => '',
                        'id' => '',
                    ],
                    'default_value' => '',
                    'placeholder' => '',
                ],
            ],
            'location' => [
                [
                    [
                        'param'    => 'post_type',
                        'operator' => '==',
                        'value'    => 'event',
                    ],
                ],
                [
                    [
                        'param'    => 'post_type',
                        'operator' => '==',
                        'value'    => 'whx4_event',
                    ],
                ],
            ],
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'field',
            'hide_on_screen' => '',
            'active' => true,
            'description' => '',
            'show_in_rest' => 0,
        ]);*/
    }
}
