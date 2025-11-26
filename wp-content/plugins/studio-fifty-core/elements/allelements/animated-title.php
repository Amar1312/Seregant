<?php

if ( ! defined( 'ABSPATH' ) ) { exit; } // Exit if accessed directly

class Mk_Animated_Title extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_animated_title'; }
    public function get_title()          { return esc_html__( 'Animated Title', 'studio-fifty-core' ); }
    public function get_icon()          { return 'mk-el-icon eicon-heading'; }
    public function get_categories()    { return ['mk-general-elements']; }
    public function get_keywords()      { return [ 'theme','title', 'subtitle','heading','title' ]; }
    public function get_style_depends() { return ['mk-core-main']; }
    public function get_script_depends() { return ['mk-gsap', 'mk-scroll-trigger','mk-splittext','mk-widgets']; }

    protected function register_controls() {
        $this->start_controls_section('section_content', ['label' => esc_html__( 'Content', 'studio-fifty-core' ), ] );

        $this->add_control('title', [
            'label'       => esc_html__( 'Title', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::TEXTAREA,
            'ai'          => [
                'type' => 'text',
            ],
            'dynamic'     => [
                'active' => true,
            ],
            'placeholder' => esc_html__( 'Enter your title', 'studio-fifty-core' ),
            'default'     => esc_html__( 'Add Your Heading [Text] Here', 'studio-fifty-core' ),
            'description' => 'For Highlight, keep text in [ ]. Ex. [ Text ]',
        ]);

        $this->add_control('header_size', [
            'label'   => esc_html__( 'HTML Tag', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'h1'   => 'H1',
                'h2'   => 'H2',
                'h3'   => 'H3',
                'h4'   => 'H4',
                'h5'   => 'H5',
                'h6'   => 'H6',
                'div'  => 'div',
                'span' => 'span',
                'p'    => 'p',
            ],
            'default' => 'h2',
        ]);

        $this->add_responsive_control('align', [
            'label'     => esc_html__( 'Alignment', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::CHOOSE,
            'options'   => [
                'left'    => [
                    'title' => esc_html__( 'Left', 'studio-fifty-core' ),
                    'icon'  => 'eicon-text-align-left',
                ],
                'center'  => [
                    'title' => esc_html__( 'Center', 'studio-fifty-core' ),
                    'icon'  => 'eicon-text-align-center',
                ],
                'right'   => [
                    'title' => esc_html__( 'Right', 'studio-fifty-core' ),
                    'icon'  => 'eicon-text-align-right',
                ],
                'justify' => [
                    'title' => esc_html__( 'Justified', 'studio-fifty-core' ),
                    'icon'  => 'eicon-text-align-justify',
                ],
            ],
            'default'   => '',
            'separator' => 'before',
            'selectors' => [
                '{{WRAPPER}}' => 'text-align: {{VALUE}};',
            ],
        ]);


        $this->add_control('mk_text_animation', [
            'label'              => esc_html__( 'Animation', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SELECT,
            'default'            => 'none',
            'separator'          => 'before',
            'options'            => [
                                        'none'        => esc_html__( 'none', 'studio-fifty-core' ),
                                        'char'        => esc_html__( 'Character', 'studio-fifty-core' ),
                                        'word'        => esc_html__( 'Word', 'studio-fifty-core' ),
                                        'text_move'   => esc_html__( 'Text Move', 'studio-fifty-core' ),
                                        'text_reveal' => esc_html__( 'Text Reveal', 'studio-fifty-core' ),
                                        'text_invert' => esc_html__( 'Text Invert', 'studio-fifty-core' ),
                                        'text_spin'   => esc_html__( '3D Spin', 'studio-fifty-core' )
                                    ],
            'render_type'        => 'none',
            'prefix_class'       => 'mk-t-animation-',
            'frontend_available' => true,
        ]);

        $this->add_control('mk_text_animation_editor', [
            'label'              => esc_html__( 'Enable On Editor', 'studio-fifty-core' ),
            'description'        => esc_html__( 'For better performance in editor mode, keep the setting turned off.', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SWITCHER,
            'frontend_available' => true,
            'return_value'       => 'yes',
            'condition'          => [
                'mk_text_animation!' => 'none',
            ],
        ]);

        $this->add_control('play_image_animation', [
            'label' => esc_html__( 'Play Animation', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::BUTTON,
            'separator' => 'after',
            'button_type' => 'success',
            'text' => esc_html__( 'Play', 'studio-fifty-core' ),
            'event' => 'mk:editor:play_animation',
            'condition'          => [
                'mk_text_animation!' => 'none',
                'mk_text_animation_editor' => 'yes'
            ],
        ]);

        $this->add_control('text_delay', [
            'label'              => esc_html__( 'Delay', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::NUMBER,
            'min'                => 0,
            'max'                => 10,
            'step'               => 0.1,
            'default'            => 0.15,
            'condition'          => [
                'mk_text_animation' => [ 'char', 'word', 'text_reveal', 'text_move' ],
            ],
            'frontend_available' => true,
            'render_type'        => 'none',
        ]);

        $this->add_control('text_duration', [
            'label'              => esc_html__( 'Duration', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::NUMBER,
            'min'                => 0,
            'max'                => 10,
            'step'               => 0.1,
            'default'            => 1,
            'condition'          => [
                'mk_text_animation' => [ 'char', 'word', 'text_reveal', 'text_move' ],
            ],
            'frontend_available' => true,
            'render_type'        => 'none',
        ]);

        $this->add_control('text_stagger', [
            'label'              => esc_html__( 'Stagger', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::NUMBER,
            'min'                => 0,
            'max'                => 10,
            'step'               => 0.01,
            'default'            => 0.02,
            'condition'          => [
                'mk_text_animation' => [ 'char', 'word', 'text_reveal', 'text_move' ],
            ],
            'frontend_available' => true,
            'render_type'        => 'none',
        ]);

        $this->add_control('text_on_scroll', [
            'label'              => esc_html__( 'Animation on scroll', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SWITCHER,
            'label_on'           => esc_html__( 'Yes', 'studio-fifty-core' ),
            'label_off'          => esc_html__( 'No', 'studio-fifty-core' ),
            'return_value'       => 'yes',
            'default'            => 'yes',
            'condition'          => [
                'mk_text_animation' => [ 'char', 'word', 'text_reveal', 'text_move' ],
            ],
            'frontend_available' => true,
            'render_type'        => 'none',
        ]);

        $this->add_control('text_translate_x', [
            'label'              => esc_html__( 'Transform-X', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::NUMBER,
            'default'            => 20,
            'condition'          => [
                'mk_text_animation' => [ 'char', 'word' ],
            ],
            'frontend_available' => true,
            'render_type'        => 'none',
        ]);

        $this->add_control('text_translate_y', [
            'label'              => esc_html__( 'Transform-Y', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::NUMBER,
            'default'            => 0,
            'condition'          => [
                'mk_text_animation' => [ 'char', 'word' ],
            ],
            'frontend_available' => true,
            'render_type'        => 'none',
        ]);

        $this->add_control('text_rotation_di', [
            'label'              => esc_html__( 'Rotation Direction', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SELECT,
            'default'            => 'x',
            'separator'          => 'before',
            'options'            => [
                'x' => esc_html__( 'X', 'studio-fifty-core' ),
                'y' => esc_html__( 'Y', 'studio-fifty-core' ),
            ],
            'condition'          => [
                'mk_text_animation' => [ 'text_move' ],
            ],
            'frontend_available' => true,
            'render_type'        => 'none',
        ]);

        $this->add_control('text_rotation', [
            'label'              => esc_html__( 'Rotation Value', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::NUMBER,
            'default'            => '-80',
            'condition'          => [
                'mk_text_animation' => [ 'text_move' ],
            ],
            'frontend_available' => true,
            'render_type'        => 'none',
        ]);

        $this->add_control('text_transform_origin', [
            'label'              => esc_html__( 'transformOrigin', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::TEXT,
            'frontend_available' => true,
            'default'            => esc_html__( 'top center -50', 'studio-fifty-core' ),
            'placeholder'        => esc_html__( 'top center', 'studio-fifty-core' ),
            'condition'          => [
                'mk_text_animation' => [ 'text_move' ],
            ],
            'render_type'        => 'none',
        ]);

        //3d spin
        $this->add_control('spin_text_color', [
            'label'     => esc_html__( 'Spin Text Color', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .duplicate-text' => 'color: {{VALUE}} !important',
            ],
            'condition'          => [
                'mk_text_animation' => [ 'text_spin' ],
            ],
        ]);

        $this->add_control('spin_text_start', [
            'label'              => esc_html__( 'Start', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::TEXT,
            'frontend_available' => true,
            'default'            => esc_html__( 'top 50%', 'studio-fifty-core' ),
            'placeholder'        => esc_html__( 'top center', 'studio-fifty-core' ),
            'condition'          => [
                'mk_text_animation' => [ 'text_spin' ],
            ],
            'render_type'        => 'none',
        ]);

        $this->add_control('spin_text_end', [
            'label'              => esc_html__( 'End', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::TEXT,
            'frontend_available' => true,
            'default'            => esc_html__( 'bottom 30%', 'studio-fifty-core' ),
            'placeholder'        => esc_html__( 'bottom 30%', 'studio-fifty-core' ),
            'condition'          => [
                'mk_text_animation' => [ 'text_spin' ],
            ],
            'render_type'        => 'none',
        ]);

        $this->add_control('spin_text_scrub', [
            'label'              => esc_html__( 'Scrub', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SWITCHER,
            'frontend_available' => true,
            'return_value'       => 'yes',
            'condition'          => [
                'mk_text_animation' => [ 'text_spin' ],
            ],
        ]);

        $this->add_control('spin_text_toggle_action', [
            'label'              => esc_html__( 'toggleActions', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::TEXT,
            'frontend_available' => true,
            'default'            => esc_html__( 'play none none reverse', 'studio-fifty-core' ),
            'placeholder'        => esc_html__( 'play none none reverse', 'studio-fifty-core' ),
            'condition'          => [
                'mk_text_animation' => [ 'text_spin' ],
            ],
            'render_type'        => 'none',
        ]);

        //breakpoint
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

        $this->add_control('text_animation_breakpoint', [
            'label'              => esc_html__( 'Breakpoint', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SELECT,
            'description'        => esc_html__( 'Note: Choose at which breakpoint animation will work.', 'studio-fifty-core' ),
            'options'            => $dropdown_options,
            'frontend_available' => true,
            'render_type'        => 'none',
            'default'            => '',
            'condition'          => [
                'mk_text_animation!' => 'none',
            ],
        ]);

        $this->add_control('text_breakpoint_min_max', [
            'label'              => esc_html__( 'Breakpoint Min/Max', 'studio-fifty-core' ),
            'type'               => \Elementor\Controls_Manager::SELECT,
            'default'            => 'min',
            'options'            => [
                'min' => esc_html__( 'Min(>)', 'studio-fifty-core' ),
                'max' => esc_html__( 'Max(<)', 'studio-fifty-core' ),
            ],
            'frontend_available' => true,
            'render_type'        => 'none',
            'condition'          => [
                'mk_text_animation!'        => 'none',
                'text_animation_breakpoint!' => '',
            ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => esc_html__( 'Title', 'studio-fifty-core' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('title_color', [
            'label'     => esc_html__( 'Text Color', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .mk--animated-title' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'typography',
            'selector' => '{{WRAPPER}} .mk--animated-title',
        ]);

        $this->add_group_control(\Elementor\Group_Control_Text_Stroke::get_type(), [
            'name'     => 'text_stroke',
            'selector' => '{{WRAPPER}} .mk--animated-title',
        ]);

        $this->add_group_control(\Elementor\Group_Control_Text_Shadow::get_type(), [
            'name'     => 'text_shadow',
            'selector' => '{{WRAPPER}} .mk--animated-title',
        ]);

        $this->add_control('blend_mode', [
            'label'     => esc_html__( 'Blend Mode', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'options'   => [
                ''            => esc_html__( 'Normal', 'studio-fifty-core' ),
                'multiply'    => 'Multiply',
                'screen'      => 'Screen',
                'overlay'     => 'Overlay',
                'darken'      => 'Darken',
                'lighten'     => 'Lighten',
                'color-dodge' => 'Color Dodge',
                'saturation'  => 'Saturation',
                'color'       => 'Color',
                'difference'  => 'Difference',
                'exclusion'   => 'Exclusion',
                'hue'         => 'Hue',
                'luminosity'  => 'Luminosity',
            ],
            'selectors' => [
                '{{WRAPPER}} .mk--animated-title' => 'mix-blend-mode: {{VALUE}}',
            ],
            'separator' => 'none',
        ]);

        $this->add_control('title_outline_on',[
            'label' => esc_html__( 'Outline Effect', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'condition' => ['mk_text_animation!' => 'text_invert'],
            'return_value' => 'yes',
            'default'      => 'no',
        ]);

        $this->add_control('outline_color', [
            'label'     => esc_html__( 'Outline Color', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'condition' => ['title_outline_on' => 'yes', 'mk_text_animation!' => 'text_invert'],
            'default'   => '#000000',
            'selectors' => [
                '{{WRAPPER}} .mk--animated-title,
                {{WRAPPER}} .mk--animated-title > div,
                {{WRAPPER}} .mk--animated-title > div > div,
                {{WRAPPER}} .mk--animated-title > div > div > div' => 'background-image: linear-gradient(to right, {{VALUE}}, {{VALUE}}); background-clip: text;',
            ],
        ]);

        $this->add_responsive_control('outline_width',[
            'label'       => esc_html__( 'Outline Width', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::SLIDER,
            'size_units'  => [ 'px' ],
            'default' => ['size' => 1, 'unit' => 'px'],
            'condition' => ['title_outline_on' => 'yes', 'mk_text_animation!' => 'text_invert'],
            'range'       => ['px' => ['min' => 1, 'max' => 5, ] ],
            'selectors'   => [
                '{{WRAPPER}} .mk--animated-title,
                {{WRAPPER}} .mk--animated-title > div,
                {{WRAPPER}} .mk--animated-title > div > div,
                {{WRAPPER}} .mk--animated-title > div > div > div' => '-webkit-text-stroke-color: transparent; -webkit-text-stroke-width:{{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('outline_spacing',[
            'label'       => esc_html__( 'Text Spacing', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::SLIDER,
            'size_units'  => [ 'px' ],
            'default' => ['size' => 0, 'unit' => 'px'],
            'condition' => ['title_outline_on' => 'yes', 'mk_text_animation!' => ['text_invert','text_move']],
            'range'       => ['px' => ['min' => 0, 'max' => 10, ] ],
            'selectors'   => [
                '{{WRAPPER}} .mk--animated-title,
                {{WRAPPER}} .mk--animated-title > div,
                {{WRAPPER}} .mk--animated-title > div > div,
                {{WRAPPER}} .mk--animated-title > div > div > div' => 'padding:0 {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control('highlight', [
            'label'     => esc_html__( 'Highlight', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $this->add_control('highlight_color', [
            'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#f00000',
            'selectors' => [
                '{{WRAPPER}} .mk--animated-title .mk-title-highlight' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Background::get_type(), [
            'name'     => 'background',
            'types'    => [ 'classic', 'gradient' ],
            'selector' => '{{WRAPPER}} .mk--animated-title .mk-title-highlight',
        ]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'highlight_typography',
            'selector' => '{{WRAPPER}} .mk--animated-title .mk-title-highlight',
        ]);

        $this->add_group_control(\Elementor\Group_Control_Text_Stroke::get_type(), [
            'name'     => 'highlight_stroke',
            'selector' => '{{WRAPPER}} .mk--animated-title .mk-title-highlight',
        ]);

        $this->add_group_control(\Elementor\Group_Control_Text_Shadow::get_type(), [
            'name'     => 'highlight_shadow',
            'selector' => '{{WRAPPER}} .mk--animated-title .mk-title-highlight',
        ]);

        $this->add_control('highlight_blend_mode', [
            'label'     => esc_html__( 'Blend Mode', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'options'   => [
                ''            => esc_html__( 'Normal', 'studio-fifty-core' ),
                'multiply'    => 'Multiply',
                'screen'      => 'Screen',
                'overlay'     => 'Overlay',
                'darken'      => 'Darken',
                'lighten'     => 'Lighten',
                'color-dodge' => 'Color Dodge',
                'saturation'  => 'Saturation',
                'color'       => 'Color',
                'difference'  => 'Difference',
                'exclusion'   => 'Exclusion',
                'hue'         => 'Hue',
                'luminosity'  => 'Luminosity',
            ],
            'selectors' => [
                '{{WRAPPER}} .mk--animated-title .mk-title-highlight' => 'mix-blend-mode: {{VALUE}}',
            ],
            'separator' => 'none',
        ]);

        $this->add_control('title_outline_highlight_on',[
            'label' => esc_html__( 'Outline Effect', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'condition' => ['mk_text_animation!' => 'text_invert'],
            'return_value' => 'yes',
            'default'      => 'no',
        ]);

        $this->add_control('outline_highlight_color', [
            'label'     => esc_html__( 'Outline Color', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'condition' => ['title_outline_highlight_on' => 'yes', 'mk_text_animation!' => 'text_invert'],
            'default'   => '#000000',
            'selectors' => [
                '{{WRAPPER}} .mk--animated-title span.mk-title-highlight,
                {{WRAPPER}} .mk--animated-title span.mk-title-highlight > div,
                {{WRAPPER}} .mk--animated-title span.mk-title-highlight > div > div,
                {{WRAPPER}} .mk--animated-title span.mk-title-highlight > div > div > div' => 'background-image: linear-gradient(to right, {{VALUE}}, {{VALUE}}); background-clip: text;',
            ],
        ]);

        $this->add_responsive_control('outline_highlight_width',[
            'label'       => esc_html__( 'Outline Width', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::SLIDER,
            'size_units'  => [ 'px' ],
            'default' => ['size' => 1, 'unit' => 'px'],
            'condition' => ['title_outline_highlight_on' => 'yes', 'mk_text_animation!' => 'text_invert'],
            'range'       => ['px' => ['min' => 1, 'max' => 5, ] ],
            'selectors'   => [
                '{{WRAPPER}} .mk--animated-title span.mk-title-highlight,
                {{WRAPPER}} .mk--animated-title span.mk-title-highlight > div,
                {{WRAPPER}} .mk--animated-title span.mk-title-highlight > div > div,
                {{WRAPPER}} .mk--animated-title span.mk-title-highlight > div > div > div' => '-webkit-text-stroke-color: transparent; -webkit-text-stroke-width:{{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('outline_highlight_spacing',[
            'label'       => esc_html__( 'Text Spacing', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::SLIDER,
            'size_units'  => [ 'px' ],
            'default' => ['size' => 0, 'unit' => 'px'],
            'condition' => ['title_outline_on' => 'yes', 'mk_text_animation!' => ['text_invert','text_move']],
            'range'       => ['px' => ['min' => 0, 'max' => 10, ] ],
            'selectors'   => [
                '{{WRAPPER}} .mk--animated-title span.mk-title-highlight,
                {{WRAPPER}} .mk--animated-title span.mk-title-highlight > div,
                {{WRAPPER}} .mk--animated-title span.mk-title-highlight > div > div,
                {{WRAPPER}} .mk--animated-title span.mk-title-highlight > div > div > div' => 'padding:0 {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('title_margin', [
            'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'separator' => 'before',
            'selectors' => [
                '{{WRAPPER}} .mk--animated-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ]
        ]);

        $this->end_controls_section();

    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( '' === $settings['title'] ) {
            return;
        }

        $title = $settings['title'];
        preg_match_all( '/\[([^\]]*)\]/', $title, $matches );
        foreach ( $matches[0] as $key => $value ) {
            $title = str_replace( $value, '<span class="mk-title-highlight">' . $matches[1][ $key ] . '</span>', $title, );
        }

        $this->add_render_attribute( 'title', 'class', 'mk--animated-title' );

        $title_html = sprintf( '<%1$s %2$s>%3$s</%1$s>', \Elementor\Utils::validate_html_tag( $settings['header_size'] ), $this->get_render_attribute_string( 'title' ), $title );

        echo wp_kses_post( $title_html );
    }
}