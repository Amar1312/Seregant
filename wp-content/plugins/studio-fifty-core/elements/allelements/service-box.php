<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Service_Box extends \Elementor\Widget_Base {

	public function get_name()           { return 'mk_service_box'; }
	public function get_title()          { return esc_html__( 'Service Box', 'studio-fifty-core' ); }
	public function get_icon()           { return 'mk-el-icon eicon-post-list'; }
	public function get_categories()     { return ['mk-general-elements']; }
	public function get_keywords()       { return [ 'service list', 'service', 'list', 'info','content','services','simple' ]; }
	public function get_style_depends()  { return ['mk-core-main']; }

    protected function register_controls() {

        mk_elem_start_ctrl($this, 'section_list', 'List Items');

        $this->add_control('title_text',	[
			'label'       => esc_html__( 'Title', 'studio-fifty-core' ),
			'label_block' => true,
			'type'        => \Elementor\Controls_Manager::TEXT,
            'dynamic'     => ['active'  => true, ],
            'default'     => esc_html__('Web & Hosting','studio-fifty-core')
		]);

        $this->add_control('desc', [
            'label' => esc_html__( 'Description', 'studio-fifty-core' ),
            'label_block' => true,
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'placeholder' => esc_html__( 'Enter Summery Text', 'studio-fifty-core' ),
            'default' => 'Fusce accumsan tincidunt erat allis risus ullamcoer euoled vehicula massa a massa cursus bibendum accumsan tincidunt erat allis risus ullamcoer euoled massa.',
        ]);

        $this->add_control('counter',    [
            'label'       => esc_html__( 'Counter', 'studio-fifty-core' ),
            'label_block' => true,
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => '[01]'
        ]);

        $this->add_control('link',	[
			'label'   => esc_html__( 'Link', 'studio-fifty-core' ),
			'type'    => \Elementor\Controls_Manager::URL,
            'dynamic' => ['active'  => true, ],
			'label_block' => true,
			'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
            'default'     => ['url' => '#' ],
		]);

        $this->add_control('service_image', [
            'label'       => esc_html__( 'Image', 'studio-fifty-core' ),
            'label_block' => true,
            'type'        => \Elementor\Controls_Manager::MEDIA,
            'default'     => [
                'url' => \Elementor\Utils::get_placeholder_image_src(),
             ],
        ]);

        $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
            'name'     => 'image',
            'label'    => esc_html__( 'Image Size', 'studio-fifty-core' ),
            'default'  => 'full',
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'sbox_styles', 'Service Box', true);

            $this->add_responsive_control('sbox_height', [
                'label'     => esc_html__( 'Service Box Height', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','em','%','vw' ],
                'range'     => ['px' => ['min' => 0, 'max' => 1000 ] ],
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box' => 'height: {{SIZE}}{{UNIT}};',
                ]
            ]);

            $this->add_control('sbox_bg', [
                'label'     => esc_html__( 'Background', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box-top-bg,
                    {{WRAPPER}} .mk-service-box-top-bg:before,
                    {{WRAPPER}} .mk-service-box-text,
                    {{WRAPPER}} .mk-service-box-side-bg,
                    {{WRAPPER}} .mk-service-box-side-bg:after' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .mk-service-box-top-bg:after' => 'box-shadow: 0 30px 0 0 {{VALUE}};'
                ],
            ]);

            $this->add_responsive_control('sbox_padding', [
                'label' => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('sbox_border_radius', [
                'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'title_styles', 'Title', true);

            $this->add_responsive_control('title_maxwidth', [
                'label'     => esc_html__( 'Max Width', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','em','%','vw' ],
                'range'     => ['px' => ['min' => 0, 'max' => 1000 ] ],
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box-title' => 'max-width: {{SIZE}}{{UNIT}};',
                ]
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .mk-service-list-simple-title,
                {{WRAPPER}} .mk-service-box-title',
            ]);

            $this->add_control( 'title_tag', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Title HTML Tag', 'studio-fifty-core' ),
                'options'    => mk_arrays('title_tag'),
                'default' => 'h4',
            ]);

            $this->add_control('title_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box-title,
                    {{WRAPPER}} .mk-service-box-title a' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('title_hover_color', [
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box-title a:hover' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('title_margin', [
                'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'desc_styles', 'Description', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'desc_typography',
                'selector' => '{{WRAPPER}} .mk-service-box-desc',
            ]);

            $this->add_control('desc_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box-desc' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('desc_margin', [
                'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'counter_styles', 'Counter', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'counter_typography',
                'selector' => '{{WRAPPER}} .mk-service-box-counter',
            ]);

            $this->add_control('counter_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box-counter' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('counter_margin', [
                'label' => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box-counter' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('sbox_width', [
                'label'     => esc_html__( 'Service Box Width', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'     => ['px' => ['min' => 0, 'max' => 200 ] ],
                'selectors' => [
                    '{{WRAPPER}} .mk-service-box-counter' => 'width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .mk-service-box-top-bg' => 'width:calc(100% - {{SIZE}}{{UNIT}});'
                ]
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings', true);
            mk_elem_hide_ctrl($this, 'desc_responsive_hide', 'Hide Description At', 'none' );
        $this->end_controls_section();

    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $title = $imgUrl = $link_start = $link_end = '';

        if ( ! empty( $settings['link']['url'] ) ) {
            $this->add_link_attributes( 'sbox_link', $settings['link'] );
            $link_start = '<a ' . $this->get_render_attribute_string( 'sbox_link' ) . '>';
            $link_end = '</a>';
        }

        if ( ! empty( $settings['link']['url'] ) ) {
            $this->add_link_attributes('service_link', $settings['link'] );
        }

        // title
        if ( ! empty( $settings['title_text'] ) ) {
            $titleTagSelector = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h4';
            $title .= '<'.$titleTagSelector.' class="mk-service-box-title">' . $link_start . $settings['title_text'] . $link_end . '</'.$titleTagSelector . '>';
        }

        $desc = ( '' !== $settings['desc'] ) ? '<div class="mk-service-box-desc swm-hide-'. $settings['desc_responsive_hide'] .'">' . $settings['desc'] . '</div>' : '';
        $counter = ( '' !== $settings['counter'] ) ? '<span class="mk-service-box-counter">' . $settings['counter'] . '</span>' : '';

        // image
        $imgUrl .= \Elementor\Group_Control_Image_Size::get_attachment_image_src( $settings['service_image']['id'], 'image', $settings );
        $imageBlock = ('' != $imgUrl) ? '<div class="mk-service-box-image" style="background-image:url(' . $imgUrl . ');"></div>' : '';

        echo '<div class="mk-service-box">
                ' . $imageBlock . '
                <div class="mk-service-box-content">
                    <div class="mk-service-box-content-top">' . $counter . '<span class="mk-service-box-top-bg"></span></div>
                    <div class="mk-service-box-text">' . $title . $desc . '</div>
                    <span class="mk-service-box-side-bg"></span>
                </div></div>';

    }

}