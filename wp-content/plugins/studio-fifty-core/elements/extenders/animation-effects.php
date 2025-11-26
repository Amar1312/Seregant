<?php

namespace MKElements\Extensions;
use Elementor\Element_Base;

defined( 'ABSPATH' ) || die();

class Mk_Animation_Effects {

    public static function init() {

        //animation controls
        add_action( 'elementor/element/common/_section_style/after_section_end', [__CLASS__, 'register_animation_controls', ] );
        add_action( 'elementor/element/container/section_layout/after_section_end', [__CLASS__, 'register_animation_controls' ] );

        add_action( 'elementor/frontend/widget/before_render', [ __CLASS__, 'wcf_attributes' ] );
        add_action( 'elementor/frontend/container/before_render', [ __CLASS__, 'wcf_attributes' ] );
    }

    public static function wcf_attributes( $element ) {
        if ( ! empty( $element->get_settings( 'mk_enable_scroll_smoother' ) ) ) {
            $attributes = [];

            if ( ! empty( $element->get_settings( 'data-speed' ) ) ) {
                $attributes['data-speed'] = $element->get_settings( 'data-speed' );
            }
            if ( ! empty( $element->get_settings( 'data-lag' ) ) ) {
                $attributes['data-lag'] = $element->get_settings( 'data-lag' );
            }

            $element->add_render_attribute( '_wrapper', $attributes );
        }
    }

    public static function register_animation_controls( $element ) {
        $element->start_controls_section('_section_wcf_animation', [
            'label' => esc_html__( 'Custom - Animation', 'studio-fifty-core' ),
            'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
        ]);

        $element->add_control('mk-animation-effect', [
            'label'              => esc_html__( 'Animation', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SELECT,
            'default'            => 'none',
            'separator'          => 'before',
            'options'            => [
                'none' => esc_html__( 'none', 'studio-fifty-core' ),
                'fade' => esc_html__( 'fade animation', 'studio-fifty-core' ),
            ],
            'render_type'        => 'none', // template
            'frontend_available' => true,
            'prefix_class'       => 'mk-enable-fade-animation-'
        ]);

        $element->add_control('mk_enable_animation_editor', [
            'label'              => esc_html__( 'Enable On Editor', 'studio-fifty-core' ),
            'description'        => esc_html__( 'For better performance in editor mode, keep the setting turned off.', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SWITCHER,
            'frontend_available' => true,
            'return_value'       => 'yes',
            'condition'          => ['mk-animation-effect!' => 'none', ],
        ]);

        $element->add_control('play_animation_content', [
            'label' => esc_html__( 'Play Animation', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::BUTTON,
            'separator' => 'after',
            'button_type' => 'success',
            'text' => esc_html__( 'Play', 'studio-fifty-core' ),
            'event' => 'mk:editor:play_animation',
            'condition'   => ['mk-animation-effect!' => 'none', 'mk_enable_animation_editor' => 'yes' ],
        ]);

        $element->add_control('delay', [
            'label'              => esc_html__( 'Delay', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::NUMBER,
            'min'                => 0,
            'max'                => 10,
            'step'               => 0.1,
            'default'            => .15,
            'render_type'        => 'none', // template
            'condition'          => ['mk-animation-effect!' => 'none', ],
            'frontend_available' => true,
        ]);

        $element->add_control('on-scroll', [
            'label'              => esc_html__( 'Animation on scroll', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SWITCHER,
            'label_on'           => esc_html__( 'Yes', 'studio-fifty-core' ),
            'label_off'          => esc_html__( 'No', 'studio-fifty-core' ),
            'return_value'       => 1,
            'default'            => 1,
            'render_type'        => 'none', // template
            'frontend_available' => true,
            'condition'          => ['mk-animation-effect!' => 'none', ],
        ]);

        $element->add_control('fade-from', [
            'label'              => esc_html__( 'Fade from', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SELECT,
            'default'            => 'top',
            'render_type'        => 'none', // template
            'options'            => [
                'top'    => esc_html__( 'Top', 'studio-fifty-core' ),
                'bottom' => esc_html__( 'Bottom', 'studio-fifty-core' ),
                'left'   => esc_html__( 'Left', 'studio-fifty-core' ),
                'right'  => esc_html__( 'Right', 'studio-fifty-core' ),
                'in'     => esc_html__( 'In', 'studio-fifty-core' ),
            ],
            'frontend_available' => true,
            'condition'          => ['mk-animation-effect!' => 'none', ],
        ]);

        $element->add_control('data-duration', [
            'label'              => esc_html__( 'Duration', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::NUMBER,
            'default'            => 1.5,
            'render_type'        => 'none', // template
            'condition'          => ['mk-animation-effect!' => 'none', ],
            'frontend_available' => true,
        ]);

        $element->add_control('ease', [
            'label'              => esc_html__( 'Ease', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SELECT,
            'default'            => 'power2.out',
            'render_type'        => 'none', // template
            'options'            => [
                'power2.out' => esc_html__( 'Power2.out', 'studio-fifty-core' ),
                'bounce'     => esc_html__( 'Bounce', 'studio-fifty-core' ),
                'back'       => esc_html__( 'Back', 'studio-fifty-core' ),
                'elastic'    => esc_html__( 'Elastic', 'studio-fifty-core' ),
                'slowmo'     => esc_html__( 'Slowmo', 'studio-fifty-core' ),
                'stepped'    => esc_html__( 'Stepped', 'studio-fifty-core' ),
                'sine'       => esc_html__( 'Sine', 'studio-fifty-core' ),
                'expo'       => esc_html__( 'Expo', 'studio-fifty-core' ),
            ],
            'condition'          => ['mk-animation-effect!' => 'none', ],
            'frontend_available' => true,
        ]);

        $element->add_control('fade-offset', [
            'label'              => esc_html__( 'Fade offset', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::NUMBER,
            'default'            => 50,
            'render_type'        => 'none', // template
            'condition'          => ['mk-animation-effect!' => 'none', ],
            'frontend_available' => true,
        ]);

        $dropdown_options = [
            '' => esc_html__( 'All', 'studio-fifty-core' ),
        ];

        foreach ( \Elementor\Plugin::$instance->breakpoints->get_active_breakpoints() as $breakpoint_key => $breakpoint_instance ) {

            $dropdown_options[ $breakpoint_key ] = sprintf(
            /* translators: 1: Breakpoint label, 2: `>` character, 3: Breakpoint value. */
                esc_html__( '%1$s (%2$dpx)', 'studio-fifty-core' ),
                $breakpoint_instance->get_label(),
                $breakpoint_instance->get_value()
            );
        }

        $element->add_control('fade_animation_breakpoint', [
            'label'              => esc_html__( 'Breakpoint', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SELECT,
            'description'        => esc_html__( 'Note: Choose at which breakpoint animation will work.', 'studio-fifty-core' ),
            'options'            => $dropdown_options,
            'frontend_available' => true,
            'render_type'        => 'none', // template
            'default'            => '',
            'condition'          => ['mk-animation-effect!' => 'none', ],
        ]);

        $element->add_control('fade_breakpoint_min_max', [
            'label'     => esc_html__( 'Breakpoint Min/Max', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'min',
            'render_type'        => 'none', // template
            'options'   => [
                'min' => esc_html__( 'Min(>)', 'studio-fifty-core' ),
                'max' => esc_html__( 'Max(<)', 'studio-fifty-core' ),
            ],
            'frontend_available' => true,
            'condition' => [
                'wcf-animation!'             => 'none',
                'fade_animation_breakpoint!' => '',
            ],
        ]);

        //smooth scroll animation
        $element->add_control('mk_enable_scroll_smoother', [
            'label'        => esc_html__( 'Enable Scroll Smoother', 'studio-fifty-core' ),
            'description'  => esc_html__( 'If you want to use scroll smooth, please enable global settings first from Admin > Appearance > Customize > General > Smooth Scroll', 'studio-fifty-core' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'label_on'     => esc_html__( 'Yes', 'studio-fifty-core' ),
            'label_off'    => esc_html__( 'No', 'studio-fifty-core' ),
            'return_value' => 'yes',
            'render_type'  => 'none', // template
            'separator'    => 'before',
        ]);

        $element->add_control('data-speed', [
            'label'       => esc_html__( 'Speed', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'default'     => 0.9,
            'render_type' => 'none', // template
            'condition'   => [ 'mk_enable_scroll_smoother' => 'yes' ],
        ]);

        $element->add_control('data-lag', [
            'label'       => esc_html__( 'Lag', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'default'     => 0,
            'render_type' => 'none', // template
            'condition'   => [ 'mk_enable_scroll_smoother' => 'yes' ],
        ]);

        $element->end_controls_section();
    }

}

Mk_Animation_Effects::init();