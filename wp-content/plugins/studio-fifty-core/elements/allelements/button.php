<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
class Mk_Button extends \Elementor\Widget_Base {

	public function get_name()           { return 'mk_button'; }
	public function get_title()          { return esc_html__( 'Button', 'studio-fifty-core' ); }
	public function get_icon()           { return 'mk-el-icon eicon-button'; }
	public function get_categories()     { return ['mk-general-elements']; }
	public function get_keywords()       { return [ 'theme','buttons', 'buttons', 'link','icon']; }
	public function get_style_depends()  { return ['mk-core-main']; }

	protected function register_controls() {

		mk_elem_start_ctrl($this, 'section_buttons', 'Button');

			$this->add_control('button_text', [
				'label'       => esc_html__( 'Text', 'studio-fifty-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Click Me', 'studio-fifty-core' ),
			]);

			$this->add_control('button_link', [
				'label'    => esc_html__( 'Link', 'studio-fifty-core' ),
				'type'     => \Elementor\Controls_Manager::URL,
				'default'  => [
					'url'         => '#',
					'is_external' => '',
				],
			]);

			$this->add_control('button_icon', [
				'label' => esc_html__( 'Icon', 'studio-fifty-core' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-star',
					'library' => 'fa-solid',
				],
			]);

			$this->add_control('icon_align', [
				'label'     => esc_html__( 'Icon Position', 'studio-fifty-core' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'left',
                'prefix_class' => 'mk-button-align-',
				'options'   => [
					'left'  => esc_html__( 'Before', 'studio-fifty-core' ),
					'right' => esc_html__( 'After', 'studio-fifty-core' ),
				],
			]);

		$this->end_controls_section();

		mk_elem_start_ctrl($this, 'general_colors', 'Styling', true);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'btn_text_typography',
                'selector' => '{{WRAPPER}} a.mk-button',
            ]);

            $this->add_responsive_control('padding', [
               'label'      => esc_html__( 'Padding', 'studio-fifty-core' ),
               'type'       => \Elementor\Controls_Manager::DIMENSIONS,
               'size_units' => [ 'px', 'em', '%' ],
               'selectors'  => [
                   '{{WRAPPER}} a.mk-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
               ],
            ]);

            $this->add_responsive_control('icon_indent', [
                    'label'     => esc_html__( 'Icon Spacing', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::SLIDER,
                    'range'     => [
                        'px' => ['max' => 100, ], ],
                    'selectors' => [
                        '{{WRAPPER}}.mk-button-align-right a.mk-button .mk-button-icon' => 'margin-left: {{SIZE}}{{UNIT}};',
                        '{{WRAPPER}}.mk-button-align-left a.mk-button .mk-button-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_responsive_control('icon_size', [
                'label'      => esc_html__( 'Icon Size', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => ['min'  => 1, 'max'  => 200, 'step' => 1 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .mk-button .mk-button-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .mk-button .mk-button-icon svg' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('rotate_icon_style', [
                'label'      => esc_html__( 'Rotate Icon', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => ['min'  => 0, 'max'  => 360, 'step' => 1 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .mk-button .mk-button-icon i,
                     {{WRAPPER}} .mk-button .mk-button-icon svg' => 'transform: rotate({{SIZE}}deg);',
                ],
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
							'{{WRAPPER}} a.mk-button' => 'color: {{VALUE}};',
							'{{WRAPPER}} a.mk-button svg' => 'fill: {{VALUE}};',
						],
					]);

					$this->add_control('all_background_color', [
						'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
						'type'      => \Elementor\Controls_Manager::COLOR,
						'selectors' => [
							'{{WRAPPER}} a.mk-button' => 'background-color: {{VALUE}};',
						],
					]);

                    $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
                        'name'        => 'all_border',
                        'label'       => esc_html__( 'Border', 'studio-fifty-core' ),
                        'selector'    => '{{WRAPPER}} a.mk-button',
                    ]);

					$this->add_control('all_border_radius', [
						'label'      => esc_html__( 'Border Radius', 'studio-fifty-core' ),
						'type'       => \Elementor\Controls_Manager::DIMENSIONS,
						'size_units' => [ 'px', '%' ],
						'selectors'  => [
							'{{WRAPPER}} a.mk-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						],
					]);

					$this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
						'name'     => 'all_button_box_shadow',
						'selector' => '{{WRAPPER}} a.mk-button',
					]);

				$this->end_controls_tab();

				$this->start_controls_tab('all_button_hover', [
                    'label' => esc_html__( 'Hover', 'studio-fifty-core' ),
                ] );

					$this->add_control('all_hover_color', [
						'label'     => esc_html__( 'Text Color', 'studio-fifty-core' ),
						'type'      => \Elementor\Controls_Manager::COLOR,
						'selectors' => [
							'{{WRAPPER}} a.mk-button:hover' => 'color: {{VALUE}};',
							'{{WRAPPER}} a.mk-button:hover svg' => 'fill: {{VALUE}};',
						],
					]);

					$this->add_control('all_background_hover_color', [
						'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
						'type'      => \Elementor\Controls_Manager::COLOR,
						'selectors' => [
							'{{WRAPPER}} a.mk-button:hover' => 'background-color: {{VALUE}};',
						],
					]);

					$this->add_control('all_border_hover_color', [
						'label'     => esc_html__( 'Border Hover Color', 'studio-fifty-core' ),
						'type'      => \Elementor\Controls_Manager::COLOR,
						'default'   => '',
						'selectors' => [
							'{{WRAPPER}} a.mk-button:hover' => 'border-color: {{VALUE}};',
						],
					]);

					$this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
						'name'      => 'all_button_hover_box_shadow',
						'selector'  => '{{WRAPPER}} a.mk-button:hover',
					]);

				$this->end_controls_tab();

			$this->end_controls_tabs();

            mk_elem_heading_ctrl($this, 'curve_corner_heading', 'Button Corners Curve - Styling', 'before' );

            $this->add_control('curve_corner_on',[
                'label'   => esc_html__( 'Corners Curve', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'prefix_class' => 'mk-curver-corner-',
                'default' => 'no',
            ]);

            $this->add_control('curver_corner', [
                'label'     => esc_html__( 'Curve Corner', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'default'   => 'left-top',
                'prefix_class' => 'mk-curver-corner-align-',
                'condition' => ['curve_corner_on' => 'yes'],
                'options'   => [
                    'left-top'    => esc_html__( 'Left Corner Top, Right Corner Bottom', 'studio-fifty-core' ),
                    'left-bottom' => esc_html__( 'Left Corner Bottom, Right Corner Top', 'studio-fifty-core' ),
                ],
            ]);

            $this->add_responsive_control('curver_corner_left_h_align', [
                'label'      => esc_html__( 'Left Curver Horizontal Alignment', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'condition' => ['curve_corner_on' => 'yes'],
                'range'      => [
                    'px' => ['min'  => -100, 'max'  => 100, 'step' => 1 ],
                ],
                'selectors' => [
                    '{{WRAPPER}}.mk-curver-corner-align-left-top a.mk-button:before' => 'left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}}.mk-curver-corner-align-left-bottom a.mk-button:before' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('curver_corner_left_v_align', [
                'label'      => esc_html__( 'Left Curver Vertical Alignment', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'condition' => ['curve_corner_on' => 'yes'],
                'range'      => [
                    'px' => ['min'  => -100, 'max'  => 100, 'step' => 1 ],
                ],
                'selectors' => [
                    '{{WRAPPER}}.mk-curver-corner-align-left-top a.mk-button:before' => 'top: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}}.mk-curver-corner-align-left-bottom a.mk-button:before' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('curver_corner_right_h_align', [
                'label'      => esc_html__( 'Right Curver Horizontal Alignment', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => ['min'  => -100, 'max'  => 100, 'step' => 1 ],
                ],
                'condition' => ['curve_corner_on' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}}.mk-curver-corner-align-left-top a.mk-button:after' => 'right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}}.mk-curver-corner-align-left-bottom a.mk-button:after' => 'right: {{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('curver_corner_right_v_align', [
                'label'      => esc_html__( 'Right Curver Vertical Alignment', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => ['min'  => -100, 'max'  => 100, 'step' => 1 ],
                ],
                'condition' => ['curve_corner_on' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}}.mk-curver-corner-align-left-top a.mk-button:after' => 'bottom: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}}.mk-curver-corner-align-left-bottom a.mk-button:after' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_control('curve_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['curve_corner_on' => 'yes'],
            ]);

            $this->add_responsive_control('curver_corner_radius', [
                'label'      => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'condition' => ['curve_corner_on' => 'yes'],
                'range'      => [
                    'px' => ['min'  => 1, 'max'  => 100, 'step' => 1 ],
                ],
                'selectors' => [
                    '{{WRAPPER}}.mk-curver-corner-yes.mk-curver-corner-align-left-top a.mk-button:before'    => 'border-top-left-radius: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}}.mk-curver-corner-yes.mk-curver-corner-align-left-top a.mk-button:after'     => 'border-bottom-right-radius: {{SIZE}}{{UNIT}};',

                    '{{WRAPPER}}.mk-curver-corner-yes.mk-curver-corner-align-left-bottom a.mk-button:before' => 'border-bottom-left-radius: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}}.mk-curver-corner-yes.mk-curver-corner-align-left-bottom a.mk-button:left'   => 'border-top-right-radius: {{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('curver_corner_size', [
                'label'      => esc_html__( 'Size', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'condition' => ['curve_corner_on' => 'yes'],
                'range'      => [
                    'px' => ['min'  => 1, 'max'  => 200, 'step' => 1 ],
                ],
                'selectors' => [
                    '{{WRAPPER}}.mk-curver-corner-yes.mk-curver-corner-align-left-top a.mk-button:before' => 'width: {{SIZE}}{{UNIT}}; height: calc(2 * {{SIZE}}{{UNIT}}); box-shadow: 0 calc(-1 * {{SIZE}}{{UNIT}}) 0 0 var(--mk-button-shadow);',
                    '{{WRAPPER}}.mk-curver-corner-yes.mk-curver-corner-align-left-top a.mk-button:after' => 'width: {{SIZE}}{{UNIT}}; height: calc(2 * {{SIZE}}{{UNIT}}); box-shadow: 0 {{SIZE}}{{UNIT}} 0 0 var(--mk-button-shadow);',

                    '{{WRAPPER}}.mk-curver-corner-yes.mk-curver-corner-align-left-bottom a.mk-button:before' => 'width: {{SIZE}}{{UNIT}}; height: calc(2 * {{SIZE}}{{UNIT}}); box-shadow: 0 {{SIZE}}{{UNIT}} 0 0 var(--mk-button-shadow);',
                    '{{WRAPPER}}.mk-curver-corner-yes.mk-curver-corner-align-left-bottom a.mk-button:after' => 'width: {{SIZE}}{{UNIT}}; height: calc(2 * {{SIZE}}{{UNIT}}); box-shadow: 0 calc(-1 * {{SIZE}}{{UNIT}}) 0 0 var(--mk-button-shadow);'
                ],
            ]);

		$this->end_controls_section();


	}

	protected function render() {

		 $settings = $this->get_settings_for_display();

         if (!empty($settings['button_link']['url'])) {
            $this->add_link_attributes( 'btn_link', $settings['button_link'] );
         }

         if ( !empty($settings['curve_color']) ) {
            $styleHTML = '.elementor-element-' . $this->get_id() . ' .mk-button { --mk-button-shadow:' . $settings['curve_color'] . ' }';
            echo '<style id="mk-button-custom-styles-' . $this->get_id() . '" type="text/css">' . $styleHTML . '</style>';
         }

         $this->add_render_attribute( 'btn_link', 'class', 'mk-button' );

         $buttonText = ( !empty( $settings['button_text'] ) ) ? '<span class="mk-button-text">' . $settings['button_text'] . '</span>' : '';
         $buttonIcon = mk_get_elementor_icons($settings['button_icon']);
         $buttonIcon = ( !empty( $buttonIcon ) ) ? '<span class="mk-button-icon">' . $buttonIcon . '</span>' : '';

        echo '<a ' . $this->get_render_attribute_string('btn_link') . '>' . $buttonIcon . $buttonText . '</a>';

	}

}