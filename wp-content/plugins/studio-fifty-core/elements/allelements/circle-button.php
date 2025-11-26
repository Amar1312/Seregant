<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
class Mk_Circle_Button extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_circle_button'; }
    public function get_title()          { return esc_html__( 'Circle Button', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-circle-o'; }
    public function get_categories()     { return ['mk-general-elements']; }
    public function get_keywords()       { return [ 'theme','buttons', 'buttons', 'link', 'icon', 'circle']; }
    public function get_style_depends()  { return ['mk-core-main']; }

    protected function register_controls() {

        mk_elem_start_ctrl($this, 'section_buttons', 'Circle Button');

            $this->add_control('button_text', [
                'label'       => esc_html__( 'Text', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( 'Start Now', 'studio-fifty-core' ),
            ]);

            $this->add_control('button_link', [
                'label'    => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'     => \Elementor\Controls_Manager::URL,
                'default'  => [
                    'url'         => '#',
                    'is_external' => '',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'general_colors', 'Styling');

            $this->add_responsive_control('circle_size', [
                'label'     => esc_html__( 'Size', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'     => ['px' => ['min' => 10, 'max' => 300 ] ],
                'selectors' => [
                    '{{WRAPPER}} a.mk-circle-button' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .mk-circle-button:hover span.mk-circle-button-dot' => 'width: calc(5 * {{SIZE}}{{UNIT}});height: calc(5 * {{SIZE}}{{UNIT}});',
                ]
            ]);

            $this->add_responsive_control('text_width', [
                'label'     => esc_html__( 'Text Max Width', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'     => ['px' => ['min' => 10, 'max' => 300 ] ],
                'selectors' => [
                    '{{WRAPPER}} a.mk-circle-button span.mk-circle-button-text' => 'max-width: {{SIZE}}{{UNIT}};',
                ]
            ]);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'btn_text_typography',
                'selector' => '{{WRAPPER}} a.mk-circle-button',
            ]);

            $this->start_controls_tabs( '_button_style' );

                $this->start_controls_tab('_button_normal', [
                    'label' => esc_html__( 'Normal', 'studio-fifty-core' ),
                ]);

                    $this->add_control('all_text_color', [
                        'label'     => esc_html__( 'Text Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'selectors' => [
                            '{{WRAPPER}} a.mk-circle-button' => 'color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('all_background_color', [
                        'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} a.mk-circle-button' => 'background-color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
                        'name'        => 'all_border',
                        'label'       => esc_html__( 'Border', 'studio-fifty-core' ),
                        'selector'    => '{{WRAPPER}} a.mk-circle-button',
                    ]);

                    $this->add_control('all_border_radius', [
                        'label'      => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', '%' ],
                        'selectors'  => [
                            '{{WRAPPER}} a.mk-circle-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                    ]);

                    $this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
                        'name'     => 'all_button_box_shadow',
                        'selector' => '{{WRAPPER}} a.mk-circle-button',
                    ]);

                $this->end_controls_tab();

                $this->start_controls_tab('all_button_hover', [
                    'label' => esc_html__( 'Hover', 'studio-fifty-core' ),
                ] );

                    $this->add_control('all_hover_color', [
                        'label'     => esc_html__( 'Text Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} a.mk-circle-button:hover' => 'color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('all_background_hover_color', [
                        'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} a.mk-circle-button span.mk-circle-button-dot' => 'background-color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('all_border_hover_color', [
                        'label'     => esc_html__( 'Border Hover Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'selectors' => [
                            '{{WRAPPER}} a.mk-circle-button:hover' => 'border-color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
                        'name'      => 'all_button_hover_box_shadow',
                        'selector'  => '{{WRAPPER}} a.mk-circle-button:hover',
                    ]);

                $this->end_controls_tab();
            $this->end_controls_tabs();

        $this->end_controls_section();

    }

    protected function render() {

         $settings = $this->get_settings_for_display();

         if (!empty($settings['button_link']['url'])) {
            $this->add_link_attributes( 'btn_link', $settings['button_link'] );
         }

         $this->add_render_attribute( 'btn_link', 'class', 'mk-button' );

         $buttonText = ( !empty( $settings['button_text'] ) ) ? '<span class="mk-circle-button-text">' . $settings['button_text'] . '</span>' : '';

        echo '<a class="mk-circle-button" ' . $this->get_render_attribute_string('btn_link') . '><span class="mk-circle-button-dot"></span>' . $buttonText . '</a>';

    }

}