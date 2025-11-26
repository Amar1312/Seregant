<?php
if ( ! defined( 'WPINC' ) ) { die; }

if ( ! class_exists( 'Mk_Sticky_Container' ) ) {

    class Mk_Sticky_Container {

        private static $instance = null;

        public function __construct() {
            add_action( 'elementor/element/container/section_effects/after_section_end', [$this, 'widget_tab_advanced_add_section'] );
        }

        public function widget_tab_advanced_add_section( $element ) {

            $element->start_controls_section('mk_ext_sticky_section',[
                'label' => esc_html__( 'Custom - Sticky Options', 'studio-fifty-core' ),
                'tab'   => Elementor\Controls_Manager::TAB_ADVANCED,
            ]);

            $element->add_control('mk_ext_is_sticky',[
                'label'        => esc_html__( 'Enbale Sticky Column', 'studio-fifty-core' ),
                'description'  => esc_html__( 'Enbale this option to sticky this element to parent element', 'studio-fifty-core' ),
                'type'         => Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'studio-fifty-core' ),
                'label_off'    => esc_html__( 'No', 'studio-fifty-core' ),
                'prefix_class' => 'mk-sticky-column-',
                'return_value' => 'true',
                'default'      => 'false',
                'frontend_available' => true,
            ]);

            $element->add_control('mk_sticky_effect_note', [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw' => esc_html__( 'NOTE: Please use brower frontend to view sticky effect. ', 'studio-fifty-core' ),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                'condition' => [
                    'mk_ext_is_sticky' => 'true',
                ],
            ]);

            $element->add_control( 'appear_delay', [
                'label' => esc_html__( 'Disable Sticky Column on', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'tablet'       => esc_html__( 'Tablet', 'studio-fifty-core' ),
                    'mobile' => esc_html__( 'Mobile', 'studio-fifty-core' ),
                ],
                'default' => 'tablet',
                'prefix_class' => 'mk-sticky-column-disable-',
            ]);

            $element->end_controls_section();
        }

        public static function get_instance() { if ( null == self::$instance ) {self::$instance = new self; } return self::$instance; }

    }
}

Mk_Sticky_Container::get_instance();