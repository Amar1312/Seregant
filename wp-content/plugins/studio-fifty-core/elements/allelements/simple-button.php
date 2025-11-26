<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
class Mk_Simple_Button extends \Elementor\Widget_Base {

	public function get_name()           { return 'mk_simple_button'; }
	public function get_title()          { return esc_html__( 'Simple Button', 'studio-fifty-core' ); }
	public function get_icon()           { return 'mk-el-icon eicon-button'; }
	public function get_categories()     { return ['mk-general-elements']; }
	public function get_keywords()       { return [ 'theme','simple','buttons', 'buttons', 'link','icon']; }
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

             $this->add_control('button_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-simple-button a,
                    {{WRAPPER}} .mk-simple-button a:hover' => 'color: {{VALUE}};fill: {{VALUE}};',
                ],
            ]);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'btn_text_typography',
                'selector' => '{{WRAPPER}} .mk-simple-button a',
            ]);

            $this->add_responsive_control('button_arrow_size', [
                'label'     => esc_html__( 'Arrow Size', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => ['px' => ['min' => 0, 'max' => 100, ], ],
                'selectors' => [
                    '{{WRAPPER}} .mk-simple-button a svg' => 'font-size: {{SIZE}}{{UNIT}};',
                ]
            ]);

            $this->add_responsive_control('padding', [
               'label'      => esc_html__( 'Padding', 'studio-fifty-core' ),
               'type'       => \Elementor\Controls_Manager::DIMENSIONS,
               'size_units' => [ 'px', 'em', '%' ],
               'selectors'  => [
                   '{{WRAPPER}} .mk-simple-button a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
               ],
            ]);

            $this->add_responsive_control('accordion_items_border_radius', [
                'label'                 => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type'                  => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units'            => [ 'px', 'em', '%' ],
                'selectors'             => [
                        '{{WRAPPER}} .mk-simple-button a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);


		$this->end_controls_section();

	}

	protected function render() {

		$settings = $this->get_settings_for_display();

        if (!empty($settings['button_link']['url'])) {
            $this->add_link_attributes( 'btn_link', $settings['button_link'] );
        }

        if ( !empty( $settings['button_text'] ) ) {

            echo '<div class="mk-simple-button"><a ' . $this->get_render_attribute_string('btn_link') . '>' . wp_kses( $settings['button_text'],swm_kses_allowed_text() ) . mk_get_svg_icon( 'arrow', 'mk-simple-button-arrow' ) . '</a></div>';

        }

	}

}