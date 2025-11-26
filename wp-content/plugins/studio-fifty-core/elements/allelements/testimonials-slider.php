<?php
if ( ! defined( 'ABSPATH' ) ) {exit; }

class Mk_Testimonials_Slider extends \Elementor\Widget_Base {

	public function get_name() { return 'mk_testimonials_slider'; }
	public function get_title() { return esc_html__( 'Testimonials Slider', 'studio-fifty-core' ); }
	public function get_icon() { return 'mk-el-icon eicon-testimonial-carousel'; }
	public function get_categories()     { return [ 'mk-sliders-elements' ]; }
	public function get_keywords() { return [ 'testimonials', 'review', 'testimonial','testimonials', 'slider' ]; }
	public function get_style_depends() { return ['swiper', 'mk-core-main' ]; }
    public function get_script_depends() { return [ 'swiper','mk-widgets' ]; }
    public function is_reload_preview_required() { return true; }

	protected function register_controls() {

		    mk_elem_start_ctrl($this, 'testimonials_content', 'Testimonials');

    		$repeater = new \Elementor\Repeater();

    		$repeater->add_control('name', [
    			'label' => esc_html__( 'Name', 'studio-fifty-core' ),
    			'type' => \Elementor\Controls_Manager::TEXT,
    			'placeholder' => esc_html__( 'Enter Name', 'studio-fifty-core' ),
    			'default' => 'Roseline Gray',
    		  ]);

    		$repeater->add_control('position',[
    			'label' => esc_html__( 'Position', 'studio-fifty-core' ),
    			'type' => \Elementor\Controls_Manager::TEXT,
    			'placeholder' => esc_html__( 'Enter Position', 'studio-fifty-core' ),
    			'default' => 'web designer',
    		  ]);

    		$repeater->add_control('comment', [
    			'label' => esc_html__( 'Comment', 'studio-fifty-core' ),
    			'type' => \Elementor\Controls_Manager::TEXTAREA,
                'rows' => 7,
    			'placeholder' => esc_html__( 'Enter Comment', 'studio-fifty-core' ),
    			'default' => 'Sed fringilla massa dignissim fringilla dignissim donec faucibus enim vitae ornare gravida phasellus',
    		  ]);

    		$this->add_control('testimonials',[
    			'label' => esc_html__( 'Add Testimonial', 'studio-fifty-core' ),
    			'type' => \Elementor\Controls_Manager::REPEATER,
    			'fields' => $repeater->get_controls(),
    			'title_field' => '{{{ name }}}',
    		]);

		$this->end_controls_section();

		// Slider Settings
        mk_elem_start_ctrl($this, 'slider_settings', 'Slider Settings');

            $this->add_control('direction',[
                'label'   => esc_html__( 'Direction', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'vertical',
                'options' => array('horizontal' => 'Horizontal', 'vertical' => 'Vertical', ),
            ]);

            mk_slider_controls( $this );

        $this->end_controls_section();

        // Comment
        mk_elem_start_ctrl($this, 'content_style', 'Content');

            $this->add_responsive_control('content_max_width',[
                'label'       => esc_html__( 'Max Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => 100, 'max' => 2000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-testimonials-slider-item .mk-testimonials-slider-text' => 'max-width:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('items_padding', [
                'label' => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'condition'   => [ 'direction' => 'horizontal' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonials-slider-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            mk_elem_heading_ctrl($this, 'comment_heading', 'Comment', 'before' );

            $this->add_control('comment_color',[
                'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonials-slider-text' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'comment_typography',
                'selector' => '{{WRAPPER}} .mk-testimonials-slider-text',
            ]);

            mk_elem_heading_ctrl($this, 'name_headings', 'Name', 'before' );

            $this->add_control('name_color',[
                'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonials-slider-name' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'name_typography',
                'selector' => '{{WRAPPER}} .mk-testimonials-slider-name',
            ]);

            // Position
            mk_elem_heading_ctrl($this, 'position_icon', 'Position', 'before' );

            $this->add_control('position_color',[
                'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonials-slider-position' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'position_typography',
                'selector' => '{{WRAPPER}} .mk-testimonials-slider-position',
            ]);

        $this->end_controls_section();

        // Arrow
        mk_elem_start_ctrl($this, 'nav_style', 'Navigation');

            $this->add_control('dot_color',[
                'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'condition'   => [ 'direction' => 'vertical' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonials-slider .swiper-pagination-bullets .swiper-pagination-bullet,
                    {{WRAPPER}} .mk-testimonials-slider .swiper-pagination-bullet.swiper-pagination-bullet-active:before' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .mk-testimonials-slider .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .mk-testimonials-slider .mk-slider-pn' => 'fill: {{VALUE}};'
                ],
            ]);

            $this->start_controls_tabs( '_button_style' );

                $this->start_controls_tab('_button_normal', [
                    'label' => esc_html__( 'Normal', 'studio-fifty-core' ),
                    'condition'   => [ 'direction' => 'horizontal' ],
                ]);

                    $this->add_control('arrow_color', [
                        'label'     => esc_html__( 'Arrow Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'condition'   => [ 'direction' => 'horizontal' ],
                        'selectors' => [
                            '{{WRAPPER}} .mk-slider-pn-h' => 'fill: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('border_color', [
                        'label'     => esc_html__( 'Border Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'condition'   => [ 'direction' => 'horizontal' ],
                        'selectors' => [
                            '{{WRAPPER}} .mk-slider-pn-h' => 'border-color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('bg_color', [
                        'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'condition'   => [ 'direction' => 'horizontal' ],
                        'selectors' => [
                            '{{WRAPPER}} .mk-slider-pn-h' => 'background-color: {{VALUE}};',
                        ],
                    ]);

                $this->end_controls_tab();

                $this->start_controls_tab('all_button_hover', [
                    'label' => esc_html__( 'Hover', 'studio-fifty-core' ),
                    'condition'   => [ 'direction' => 'horizontal' ],
                ] );

                    $this->add_control('arrow_hover_color', [
                        'label'     => esc_html__( 'Arrow Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'condition'   => [ 'direction' => 'horizontal' ],
                        'selectors' => [
                            '{{WRAPPER}} .mk-slider-pn-h:hover' => 'fill: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('border_hover_color', [
                        'label'     => esc_html__( 'Border Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'condition'   => [ 'direction' => 'horizontal' ],
                        'selectors' => [
                            '{{WRAPPER}} .mk-slider-pn-h:hover' => 'border-color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('bg_hover_color', [
                        'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'condition'   => [ 'direction' => 'horizontal' ],
                        'selectors' => [
                            '{{WRAPPER}} .mk-slider-pn-h:hover' => 'background-color: {{VALUE}};',
                        ],
                    ]);

                $this->end_controls_tab();
            $this->end_controls_tabs();

            $this->add_responsive_control('arrow_vertical_offset',[
                'label'       => esc_html__( 'Vertical Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => -500, 'max' => 500, ] ],
                'condition'   => [ 'direction' => 'horizontal' ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-slider-pn-h' => 'top:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('arrow_horizontal_offset',[
                'label'       => esc_html__( 'Horizontal Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => -1000, 'max' => 1000, ] ],
                'condition'   => [ 'direction' => 'horizontal' ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-slider-pn-h.mk-slider-prev' => 'left:{{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .mk-slider-pn-h.mk-slider-next' => 'right:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings');
            mk_elem_hide_ctrl($this, 'name_responsive_hide', 'Hide Name At', 'none');
            mk_elem_hide_ctrl($this, 'position_responsive_hide', 'Hide Position At', 'none');
            mk_elem_hide_ctrl($this, 'dot_nav_responsive_hide', 'Hide Dot Navigation At', 'mobile');
            mk_elem_hide_ctrl($this, 'arrow_nav_responsive_hide', 'Hide Arrow Navigation At', 'none');
        $this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();  ?>

        <div class="mk-testimonials-slider">
            <?php

            $getUniqueID = $this->get_id();

            $extra_options = array(
                'unique'            => $getUniqueID,
                'data_id'           => $getUniqueID,
                'outsideNavigation' => 'yes',
                'outsidePagination' => 'yes'
            );

            $this->add_render_attribute( [
                'slider-attrs'  => [
                    'class'          => [ 'mk-testimonials-slider-content','swm-swiper-container','swm-ts-' . $settings['direction'] ],
                    'data-options'   => mk_swiper_slider_options($settings,$extra_options),
                    'id'             => 'swiper-' .$this->get_id()
                ]
            ] );

            $sliderItem = '';

            foreach ($settings['testimonials'] as $index => $item) :

                    $clientName = $position = $comment = '';

                    if ( '' !== $item['comment'] ) {
                        $comment .= '<div class="mk-testimonials-slider-text">' . wp_kses( $item['comment'],mk_kses_allowed_textarea() ) . '</div>';
                    }

                    if ( '' !== $item['name']) {
                        $clientName .= '<div class="mk-testimonials-slider-name swm-hide-'. $settings['name_responsive_hide'] . '">' . esc_html($item['name']) . '</div>';
                    }

                    if ( '' !== $item['position']) {
                        $position .= '<div class="mk-testimonials-slider-position swm-hide-'. $settings['position_responsive_hide'] .'">' . esc_html($item['position']) . '</div>';
                    }

                $sliderItem .= '<div class="swiper-slide mk-testimonials-slider-item mk-vertical-slide">
                        <div class="mk-testimonials-slider-item-wrapper">
                            ' . $comment . '
                            <div class="mk-testimonials-slider-name-section">' . $clientName . $position . '</div>
                        </div>
                    </div>';

            endforeach;

            $dotNav = $arrows = $leftArrow = $rightArrow = '';

            if ( $settings['dots'] == 'yes' ) {
                $dotNav .= '<div class="swiper-pagination swiper-pagination-' . $getUniqueID . ' swm-hide-'. $settings['dot_nav_responsive_hide'] . '"></div>';
            }

             if ( $settings['arrows'] == 'yes' ) {

                if ( $settings['direction'] == 'vertical' ) {
                    $arrows .= '<div class="mk-slider-next-prev swm-hide-'. $settings['arrow_nav_responsive_hide'] . '">
                        <span class="mk-slider-prev swm-ficon mk-slider-pn swiper-button-prev-' . $getUniqueID . '">' . mk_get_svg_icon( 'arrow', 'swm-svg-testimonials-arrow' ) . '</span>
                        <span class="mk-slider-next swm-ficon mk-slider-pn swiper-button-next-' . $getUniqueID . '">' . mk_get_svg_icon( 'arrow', 'swm-svg-testimonials-arrow' ) . '</span>
                    </div>';
                }

                if ( $settings['direction'] == 'horizontal' ) {
                    $leftArrow = '<span class="mk-slider-prev mk-slider-pn-h swm-ficon mk-slider-pn swiper-button-prev-' . $getUniqueID . ' swm-hide-'. $settings['arrow_nav_responsive_hide'] . '">' . mk_get_svg_icon( 'arrow', 'swm-svg-testimonials-arrow' ) . '</span>';
                    $rightArrow = '<span class="mk-slider-next mk-slider-pn-h swm-ficon mk-slider-pn swiper-button-next-' . $getUniqueID . ' swm-hide-'. $settings['arrow_nav_responsive_hide'] . '">' . mk_get_svg_icon( 'arrow', 'swm-svg-testimonials-arrow' ) . '</span>';
                }

            }

            echo '<div ' . $this->get_render_attribute_string( 'slider-attrs' ) . '>
                    <div class="swiper-wrapper">' . $sliderItem . '</div>
                    ' . $dotNav . '
                    </div>
                    ' . $arrows . $leftArrow . $rightArrow . '
                </div>';

	}

}