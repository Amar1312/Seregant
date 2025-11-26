<?php
/**
 * Test Effects extension class.
 */

namespace MKElements\Extensions;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || die();

class MK_Cursor_Move_Effects {

    public static function init() {
        add_action( 'elementor/element/common/_section_style/after_section_end', [__CLASS__, 'register_mouse_move_effect_controls', ] );
        add_action( 'elementor/element/container/section_layout/after_section_end', [__CLASS__, 'register_mouse_move_effect_controls' ] );
    }

    public static function register_mouse_move_effect_controls( $element ) {

        $element->start_controls_section('_section_mk_mouse_move_area', [
            'label' => esc_html__( 'Custom - Mouse Move Effect', 'studio-fifty-core' ),
            'tab'   => Controls_Manager::TAB_ADVANCED,
        ]);

        $element->add_control('mk_enable_mouse_move_effect', [
            'label'              => esc_html__( 'Enable', 'studio-fifty-core' ),
            'type'               => Controls_Manager::SWITCHER,
            'frontend_available' => true,
            'return_value'       => 'yes',
            'prefix_class'       => 'mk-enable-mouse-move-effect-'
        ]);

        $element->add_control('mk_mouse_move_area_trigger', [
            'label'              => esc_html__( 'Movement Wrapper', 'studio-fifty-core' ),
            'type'               => Controls_Manager::SELECT,
            'default'            => '',
            'options'            => [
                ''       => esc_html__( 'Default', 'studio-fifty-core' ),
                'custom' => esc_html__( 'Custom', 'studio-fifty-core' ),
            ],
            'condition'          => [ 'mk_enable_mouse_move_effect!' => '' ],
            'frontend_available' => true,
            'render_type'        => 'none',
        ]);

        $element->add_control('mk_custom_mouse_move_area', [
            'label'              => esc_html__( 'Custom Area', 'studio-fifty-core' ),
            'description'        => esc_html__( 'Please use the parent section or container class where the element will be movable.', 'studio-fifty-core' ),
            'type'               => Controls_Manager::TEXT,
            'ai'                 => false,
            'placeholder'        => esc_html__( '.movement_area', 'studio-fifty-core' ),
            'frontend_available' => true,
            'render_type'        => 'none',
            'condition'          => [
                'mk_mouse_move_area_trigger'   => 'custom',
                'mk_enable_mouse_move_effect!' => '',
            ]
        ]);

        $element->add_control('mk_mouse_move_x', [
            'label'              => esc_html__( 'Move X', 'studio-fifty-core' ),
            'type'               => Controls_Manager::NUMBER,
            'default'            => 70,
            'frontend_available' => true,
            'condition'          => [ 'mk_enable_mouse_move_effect!' => '' ],
            'render_type'        => 'none',
        ]);

        $element->add_control('mk_mouse_move_y', [
            'label'              => esc_html__( 'Move Y', 'studio-fifty-core' ),
            'type'               => Controls_Manager::NUMBER,
            'default'            => 70,
            'frontend_available' => true,
            'condition'          => [ 'mk_enable_mouse_move_effect!' => '' ],
            'render_type'        => 'none',
        ]);

        $element->add_control('mk_mouse_move_duration', [
            'label'              => esc_html__( 'Duration', 'studio-fifty-core' ),
            'type'               => Controls_Manager::NUMBER,
            'default'            => 0.5,
            'render_type'        => 'none', // template
            'condition'          => [
                'mk_enable_mouse_move_effect!' => '',
            ],
            'frontend_available' => true,
        ]);

        $element->add_control('mk_mouse_move_custom', [
            'label'       => esc_html__( 'Customs', 'studio-fifty-core' ),
            'type'        => Controls_Manager::TEXTAREA,
            'rows'        => 5,
            'placeholder' => esc_html__( 'property:value, property2:value2', 'studio-fifty-core' ),
            'render_type' => 'none', // template
            'frontend_available' => true,
            'condition'   => [
                'mk_enable_mouse_move_effect!' => '',
            ],
        ]);

        $element->end_controls_section();
    }
}

MK_Cursor_Move_Effects::init();
