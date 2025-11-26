<?php
/**
 * Animation Effects extension class.
 */

namespace MKElements\Extensions;

use Elementor\Controls_Manager;
use Elementor\Plugin;

defined( 'ABSPATH' ) || die();

class Mk_Pin_Effects {

    public static function init() {
        add_action( 'elementor/element/section/section_advanced/after_section_end', [__CLASS__, 'register_ping_area_controls' ] );
        add_action( 'elementor/element/container/section_layout/after_section_end', [__CLASS__, 'register_ping_area_controls' ] );
    }

    public static function register_ping_area_controls( $element ) {
        $element->start_controls_section('_section_pin-area', [
            'label' => esc_html__( 'Custom - Pin Element', 'studio-fifty-core' ),
            'tab'   => Controls_Manager::TAB_ADVANCED,
        ]);

        $element->add_control('mk_enable_pin_area', [
            'label'              => esc_html__( 'Enable Pin', 'studio-fifty-core' ),
            'type'               => Controls_Manager::SWITCHER,
            'frontend_available' => true,
            'render_type'        => 'none',
            'return_value'       => 'yes',
            'prefix_class'       => 'mk-enable-pin-area-',
        ]);

        $element->add_control('mk_pin_alert', [
            'label'           => esc_html__( 'Important Note', 'studio-fifty-core' ),
            'type'            => Controls_Manager::RAW_HTML,
            'raw'             => esc_html__( 'Please use full width Container to work properly and see the result in view mode.', 'studio-fifty-core' ),
            'content_classes' => 'elementor-panel-alert elementor-panel-alert-warning',
            'condition'       => [ 'mk_enable_pin_area!' => '' ],
            'render_type'     => 'none',
        ]);

        $element->add_control('mk_pin_area_trigger', [
            'label'       => esc_html__( 'Pin Wrapper', 'studio-fifty-core' ),
            'type'        => Controls_Manager::SELECT,
            'default'     => '',
            'options'     => [
                ''       => esc_html__( 'Default', 'studio-fifty-core' ),
                'custom' => esc_html__( 'Custom', 'studio-fifty-core' ),
            ],
            'condition'   => [ 'mk_enable_pin_area!' => '' ],
            'render_type' => 'none',
        ]);

        $element->add_control('mk_custom_pin_area', [
            'label'              => esc_html__( 'Custom Pin Area', 'studio-fifty-core' ),
            'description'        => esc_html__( 'Add the section class where the element will be pin. please use the parent section or container class.', 'studio-fifty-core' ),
            'type'               => Controls_Manager::TEXT,
            'ai'                 => false,
            'placeholder'        => esc_html__( '.pin_area', 'studio-fifty-core' ),
            'frontend_available' => true,
            'render_type'        => 'none',
            'condition'          => [
                'mk_pin_area_trigger' => 'custom',
                'mk_enable_pin_area!' => '',
            ]
        ]);

        $element->add_control('mk_pin_end_trigger', [
            'label'              => esc_html__( 'End Trigger', 'studio-fifty-core' ),
            'type'               => Controls_Manager::TEXT,
            'ai'                 => false,
            'placeholder'        => esc_html__( '.end_trigger', 'studio-fifty-core' ),
            'frontend_available' => true,
            'render_type'        => 'none',
            'condition'          => [
                'mk_enable_pin_area!' => '',
            ]
        ]);

        $element->add_control('mk_pin_area_start', [
            'label'              => esc_html__( 'Start', 'studio-fifty-core' ),
            'description'        => esc_html__( 'First value is element position, Second value is display position', 'studio-fifty-core' ),
            'type'               => Controls_Manager::SELECT,
            'separator'          => 'before',
            'default'            => 'top top',
            'frontend_available' => true,
            'options'            => [
                'top top'       => esc_html__( 'Top Top', 'studio-fifty-core' ),
                'top center'    => esc_html__( 'Top Center', 'studio-fifty-core' ),
                'top bottom'    => esc_html__( 'Top Bottom', 'studio-fifty-core' ),
                'center top'    => esc_html__( 'Center Top', 'studio-fifty-core' ),
                'center center' => esc_html__( 'Center Center', 'studio-fifty-core' ),
                'center bottom' => esc_html__( 'Center Bottom', 'studio-fifty-core' ),
                'bottom top'    => esc_html__( 'Bottom Top', 'studio-fifty-core' ),
                'bottom center' => esc_html__( 'Bottom Center', 'studio-fifty-core' ),
                'bottom bottom' => esc_html__( 'Bottom Bottom', 'studio-fifty-core' ),
                'custom'        => esc_html__( 'custom', 'studio-fifty-core' ),
            ],
            'render_type'        => 'none',
            'condition'          => [ 'mk_enable_pin_area!' => '' ],

        ]);

        $element->add_control('mk_pin_area_start_custom', [
            'label'              => esc_html__( 'Custom', 'studio-fifty-core' ),
            'type'               => Controls_Manager::TEXT,
            'default'            => esc_html__( 'top top', 'studio-fifty-core' ),
            'placeholder'        => esc_html__( 'top top+=100', 'studio-fifty-core' ),
            'frontend_available' => true,
            'render_type'        => 'none',
            'condition'          => [
                'mk_enable_pin_area!' => '',
                'mk_pin_area_start'   => 'custom',
            ],
        ]);

        $element->add_control('mk_pin_area_end', [
            'label'              => esc_html__( 'End', 'studio-fifty-core' ),
            'description'        => esc_html__( 'First value is element position, Second value is display position', 'studio-fifty-core' ),
            'type'               => Controls_Manager::SELECT,
            'separator'          => 'before',
            'default'            => 'bottom top',
            'frontend_available' => true,
            'render_type'        => 'none',
            'options'            => [
                'top top'       => esc_html__( 'Top Top', 'studio-fifty-core' ),
                'top center'    => esc_html__( 'Top Center', 'studio-fifty-core' ),
                'top bottom'    => esc_html__( 'Top Bottom', 'studio-fifty-core' ),
                'center top'    => esc_html__( 'Center Top', 'studio-fifty-core' ),
                'center center' => esc_html__( 'Center Center', 'studio-fifty-core' ),
                'center bottom' => esc_html__( 'Center Bottom', 'studio-fifty-core' ),
                'bottom top'    => esc_html__( 'Bottom Top', 'studio-fifty-core' ),
                'bottom center' => esc_html__( 'Bottom Center', 'studio-fifty-core' ),
                'bottom bottom' => esc_html__( 'Bottom Bottom', 'studio-fifty-core' ),
                'custom'        => esc_html__( 'custom', 'studio-fifty-core' ),
            ],
            'condition'          => [ 'mk_enable_pin_area!' => '' ],
        ]);

        $element->add_control('mk_pin_area_end_custom', [
            'label'              => esc_html__( 'Custom', 'studio-fifty-core' ),
            'type'               => Controls_Manager::TEXT,
            'frontend_available' => true,
            'render_type'        => 'none',
            'default'            => esc_html__( 'bottom top', 'studio-fifty-core' ),
            'placeholder'        => esc_html__( 'bottom top+=100', 'studio-fifty-core' ),
            'condition'          => [
                'mk_enable_pin_area!' => '',
                'mk_pin_area_end'     => 'custom',
            ],
        ]);

        $dropdown_options = ['' => esc_html__( 'None', 'studio-fifty-core' ) ];
        $excluded_breakpoints = ['laptop', 'tablet_extra', 'widescreen', ];

        foreach ( Plugin::$instance->breakpoints->get_active_breakpoints() as $breakpoint_key => $breakpoint_instance ) {
            // Exclude the larger breakpoints from the dropdown selector.
            if ( in_array( $breakpoint_key, $excluded_breakpoints, true ) ) {
                continue;
            }

            $dropdown_options[ $breakpoint_key ] = sprintf(
            /* translators: 1: Breakpoint label, 2: `>` character, 3: Breakpoint value. */
                esc_html__( '%1$s (%2$s %3$dpx)', 'studio-fifty-core' ),
                $breakpoint_instance->get_label(),
                '>',
                $breakpoint_instance->get_value()
            );
        }

        $element->add_control('mk_pin_breakpoint', [
            'label'              => esc_html__( 'Breakpoint', 'studio-fifty-core' ),
            'type'               => Controls_Manager::SELECT,
            'separator'          => 'before',
            'description'        => esc_html__( 'Note: Choose at which breakpoint Pin element will work.', 'studio-fifty-core' ),
            'options'            => $dropdown_options,
            'frontend_available' => true,
            'render_type'        => 'none',
            'default'            => 'mobile',
            'condition'          => [ 'mk_enable_pin_area!' => '' ],
        ]);

        $element->add_control('auto_hide_pin', [
            'label'              => esc_html__( 'Auto Hide Pin Container After Second Container Ends', 'studio-fifty-core' ),
            'type'               => Controls_Manager::SWITCHER,
            'frontend_available' => true,
            'render_type'        => 'none',
            'separator'          => 'before',
            'return_value'       => 'yes',
            'prefix_class'       => 'mk-auto-hide-pin-',
            'condition'          => [ 'mk_enable_pin_area!' => '' ],
        ]);

        $element->end_controls_section();
    }
}

Mk_Pin_Effects::init();