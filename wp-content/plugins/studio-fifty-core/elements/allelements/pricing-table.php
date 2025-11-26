<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Pricing_Table extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_pricing_table'; }
    public function get_title()          { return esc_html__( 'Price Table', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-price-table'; }
    public function get_categories()     { return [ 'mk-general-elements' ]; }
    public function get_keywords()       { return [ 'price table','pricing', 'price', 'table','box','package' ]; }
    public function get_style_depends()  { return ['mk-core-main']; }

    protected function register_controls() {

        mk_elem_start_ctrl($this, 'section_title', 'Title');

        $this->add_control('table_title', [
            'label'       => esc_html__( 'Title', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => esc_html__( 'Begginer', 'studio-fifty-core' ),
            'title'       => esc_html__( 'Enter table title', 'studio-fifty-core' ),
            'label_block' => 'true'
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_pricing', 'Pricing');

		$this->add_control('currency_symbol', [
			'label'                 => esc_html__( 'Currency Symbol', 'studio-fifty-core' ),
			'type'                  => \Elementor\Controls_Manager::SELECT,
			'options'               => [
				'none'             => esc_html__( 'None', 'studio-fifty-core' ),
				'dollar'       => '&#36; ' . esc_html__( 'Dollar', 'studio-fifty-core' ),
				'euro'         => '&#128; ' . esc_html__( 'Euro', 'studio-fifty-core' ),
				'baht'         => '&#3647; ' . esc_html__( 'Baht', 'studio-fifty-core' ),
				'franc'        => '&#8355; ' . esc_html__( 'Franc', 'studio-fifty-core' ),
				'guilder'      => '&fnof; ' . esc_html__( 'Guilder', 'studio-fifty-core' ),
				'krona'        => 'kr ' . esc_html__( 'Krona', 'studio-fifty-core' ),
				'lira'         => '&#8356; ' . esc_html__( 'Lira', 'studio-fifty-core' ),
				'peseta'       => '&#8359 ' . esc_html__( 'Peseta', 'studio-fifty-core' ),
				'peso'         => '&#8369; ' . esc_html__( 'Peso', 'studio-fifty-core' ),
				'pound'        => '&#163; ' . esc_html__( 'Pound Sterling', 'studio-fifty-core' ),
				'real'         => 'R$ ' . esc_html__( 'Real', 'studio-fifty-core' ),
				'ruble'        => '&#8381; ' . esc_html__( 'Ruble', 'studio-fifty-core' ),
				'rupee'        => '&#8360; ' . esc_html__( 'Rupee', 'studio-fifty-core' ),
				'indian_rupee' => '&#8377; ' . esc_html__( 'Rupee (Indian)', 'studio-fifty-core' ),
				'shekel'       => '&#8362; ' . esc_html__( 'Shekel', 'studio-fifty-core' ),
				'yen'          => '&#165; ' . esc_html__( 'Yen/Yuan', 'studio-fifty-core' ),
				'won'          => '&#8361; ' . esc_html__( 'Won', 'studio-fifty-core' ),
				'custom'       => esc_html__( 'Custom', 'studio-fifty-core' ),
			],
			'default'               => 'dollar',
		]);

        $this->add_control('currency_symbol_custom', [
            'label'                 => esc_html__( 'Custom Currency Symbol', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::TEXT,
            'dynamic'               => [
                'active'   => true,
            ],
            'condition'             => [
                'currency_symbol'  => 'custom',
            ],
        ]);

        $this->add_control('currency_symbol_position', [
            'label'                 => esc_html__( 'Currency Symbol Position', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::SELECT,
            'options'               => [
                'before'             => esc_html__( 'Before Price', 'studio-fifty-core' ),
                'after'             => esc_html__( 'After Price', 'studio-fifty-core' )
            ],
            'default'               => 'before',
            'condition'             => [
                'currency_symbol!'   => 'none',
            ],
        ]);

        $this->add_control('table_price', [
            'label'                 => esc_html__( 'Price', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::TEXT,
			'dynamic'               => [
				'active'   => true,
			],
            'default'               => '285',
        ]);

        $this->add_control('table_duration', [
            'label'       => esc_html__( 'Duration', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'placeholder' => esc_html__( '/monthly', 'studio-fifty-core' ),
            'default' => 'monthly',
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_features', 'Features');

        $repeater = new \Elementor\Repeater();

        $repeater->add_control('feature_text', [
			'label'               => esc_html__( 'Text', 'studio-fifty-core' ),
			'type'                => \Elementor\Controls_Manager::TEXT,
            'dynamic'             => [
                'active'   => true,
            ],
			'placeholder'         => esc_html__( 'Feature', 'studio-fifty-core' ),
			'default'             => esc_html__( 'Feature', 'studio-fifty-core' ),
		]);

        $repeater->add_control('exclude',[
            'label'   => esc_html__( 'Exclude', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'no',
        ]);

        $repeater->add_control('feature_icon', [
			'label'               => esc_html__( 'Icon', 'studio-fifty-core' ),
			'type'                => \Elementor\Controls_Manager::ICONS,
		]);

		$repeater->add_control('feature_icon_color', [
			'label'               => esc_html__( 'Icon Color', 'studio-fifty-core' ),
			'type'                => \Elementor\Controls_Manager::COLOR,
            'selectors'           => [
                '{{WRAPPER}} {{CURRENT_ITEM}} .fa' => 'color: {{VALUE}}',
            ],
            'selectors'             => [
                '{{WRAPPER}} {{CURRENT_ITEM}} .mk-pricing-table-fature-icon' => 'color: {{VALUE}}',
                '{{WRAPPER}} {{CURRENT_ITEM}} .mk-pricing-table-fature-icon svg' => 'fill: {{VALUE}}',
            ],
		]);

		$repeater->add_control('feature_text_color', [
			'label'               => esc_html__( 'Text Color', 'studio-fifty-core' ),
			'type'                => \Elementor\Controls_Manager::COLOR,
	        'default'             => '',
            'selectors'           => [
                '{{WRAPPER}} {{CURRENT_ITEM}}' => 'color: {{VALUE}}',
            ],
		]);

		$repeater->add_control('feature_bg_color', [
			'label'               => esc_html__( 'Background Color', 'studio-fifty-core' ),
			'type'                => \Elementor\Controls_Manager::COLOR,
	        'default'             => '',
            'selectors'           => [
                '{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}}',
            ],
		]);

        $this->add_control('table_features', [
            'label' => esc_html__( 'Features Text', 'studio-fifty-core' ),
    		'type' => \Elementor\Controls_Manager::REPEATER,
    		'fields' => $repeater->get_controls(),
    		'default'               => [
				[
					'feature_text'        => esc_html__( 'Veritatis rtrdr modimodi', 'studio-fifty-core' ),
				],
				[
					'feature_text'        => esc_html__( 'Similique rgjhu pariatur', 'studio-fifty-core' ),
				],
				[
					'feature_text'        => esc_html__( 'Commodi oklgy facilisra', 'studio-fifty-core' ),
				],
                [
                    'feature_text'        => esc_html__( 'Reidis umkol noiupus', 'studio-fifty-core' ),
                ],
			],
    		'title_field' => '{{{ feature_text }}}',
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_ribbon', 'Ribbon');

        $this->add_control('show_ribbon',[
            'label'   => esc_html__( 'Ribbon', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'no',
        ]);

        $this->add_control('ribbon_style', [
            'label'                => esc_html__( 'Style', 'studio-fifty-core' ),
            'type'                 => \Elementor\Controls_Manager::SELECT,
            'default'              => '1',
            'options'              => [
                '1'         => esc_html__( 'Default', 'studio-fifty-core' ),
                '2'         => esc_html__( 'Circle', 'studio-fifty-core' ),
                '3'         => esc_html__( 'Flag', 'studio-fifty-core' ),
            ],
			'condition'             => [
				'show_ribbon'  => 'yes',
			],
        ]);

        $this->add_control('ribbon_title', [
            'label'                 => esc_html__( 'Title', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::TEXT,
			'dynamic'               => [
				'active'   => true,
			],
            'default'               => '<i class="fas fa-solid fa-star"></i><i class="fas fa-solid fa-star"></i><i class="fas fa-solid fa-star"></i>',
			'condition'             => [
				'show_ribbon'  => 'yes',
			],
        ]);

        $this->add_responsive_control('ribbon_size', [
            'label'                 => esc_html__( 'Size', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::SLIDER,
            'size_units'            => [ 'px', 'em' ],
            'range'                 => [
                'px' => [
                    'min'   => 1,
                    'max'   => 200,
                ],
                'em' => [
                    'min'   => 1,
                    'max'   => 15,
                ],
            ],
			'default'               => [
				'size'      => 4,
				'unit'      => 'em',
			],
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-ribbon-2' => 'min-width: {{SIZE}}{{UNIT}}; min-height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
            ],
			'condition'             => [
				'show_ribbon'  => 'yes',
				'ribbon_style' => [ '2' ],
			],
        ]);

        $this->add_responsive_control('top_distance', [
            'label'                 => esc_html__( 'Distance from Top', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::SLIDER,
            'size_units'            => [ 'px', '%' ],
            'range'                 => [
                'px' => [
                    'min'   => 1,
                    'max'   => 200,
                ],
            ],
			'default'               => [
				'size'      => 20,
				'unit'      => '%',
			],
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-ribbon' => 'top: {{SIZE}}{{UNIT}};',
            ],
			'condition'             => [
				'show_ribbon'  => 'yes',
				'ribbon_style' => [ '2', '3' ],
			],
        ]);

        $ribbon_distance_transform = is_rtl() ? 'translateY(-50%) translateX({{SIZE}}{{UNIT}}) rotate(-45deg)' : 'translateY(-50%) translateX(-50%) translateX({{SIZE}}{{UNIT}}) rotate(-45deg)';

		$this->add_responsive_control('ribbon_distance', [
			'label'                 => esc_html__( 'Distance', 'studio-fifty-core' ),
			'type'                  => \Elementor\Controls_Manager::SLIDER,
			'range' => [
				'px' => [
					'min' => 0,
					'max' => 50,
				],
			],
			'selectors'             => [
				'{{WRAPPER}} .mk-pricing-table-ribbon-inner' => 'margin-top: {{SIZE}}{{UNIT}}; transform: ' . $ribbon_distance_transform,
			],
			'condition'             => [
				'show_ribbon'  => 'yes',
				'ribbon_style' => [ '1' ],
			],
		]);

        $this->add_responsive_control('ribbon_position', [
            'label'   => esc_html__( 'Position', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'default' => 'right',
            'options' => mk_arrays('align_left_right'),
            'condition' => [
                'show_ribbon'  => 'yes',
                'ribbon_style' => [ '1', '2', '3' ],
            ],
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_button', 'Button');

        $this->add_control('table_button_text', [
            'label'                 => esc_html__( 'Button Text', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::TEXT,
			'dynamic'               => [
				'active'   => true,
			],
            'default'               => esc_html__( 'Order Now', 'studio-fifty-core' ),
        ]);

        $this->add_control('link', [
            'label'                 => esc_html__( 'Link', 'studio-fifty-core' ),
			'label_block'           => false,
            'type'                  => \Elementor\Controls_Manager::URL,
			'dynamic'               => [
				'active'   => true,
			],
            'placeholder'           => 'https://www.your-link.com',
            'default'               => [
                'url' => '#',
            ],
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'marquee_text_section', 'Marquee Text');

        $this->add_control('marquee_text_on',[
            'label'   => esc_html__( 'Marquee Text', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $repeater_text = new \Elementor\Repeater();

        $repeater_text->add_control('marquee_text', [
            'label'       => esc_html__( 'Text', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => esc_html__( 'Popular', 'studio-fifty-core' ),
            'label_block' => 'true',
        ]);

        $this->add_control('marquee_text_titles', [
            'label' => esc_html__( 'Marquee Text', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater_text->get_controls(),
            'default' => [
                [ 'marquee_text' => esc_html__( 'Popular', 'studio-fifty-core' )],
                [ 'marquee_text' => esc_html__( 'Best Value', 'studio-fifty-core' )],
            ],
            'title_field' => '{{{ marquee_text }}}',
        ]);

        $this->add_control('separator_icon', [
            'label' => esc_html__( 'Separator Icon', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::ICONS,
            'condition'   => ['marquee_text_on' => 'yes']
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_pricing_table_style', 'Pricing Table', true);

        $this->add_responsive_control('pricing_table_border_radius', [
            'label'                 => esc_html__( 'Border Radius', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::SLIDER,
            'range'                 => [
                'px' => ['min' => 0, 'max' => 40, 'step' => 1, ],
            ],
            'size_units'            => [ 'px', '%' ],
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-content' => 'border-radius: {{SIZE}}{{UNIT}}',
                '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-footer,
                {{WRAPPER}} .mk-pricing-table .mk-pricing-table-footer:after' => 'border-radius:0 0 {{SIZE}}{{UNIT}} {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Background::get_type(), [
            'name' => 'pricing_table_bg',
            'types' => [ 'classic', 'gradient' ],
            'selector' => '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-content,{{WRAPPER}} .mk-pricing-table-footer:after',
        ]);

		$this->add_responsive_control('table_padding', [
			'label'                 => esc_html__( 'Padding', 'studio-fifty-core' ),
			'type'                  => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units'            => [ 'px', '%' ],
			'selectors'             => [
				'{{WRAPPER}} .mk-pricing-table .mk-pricing-table-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; padding-top:0;',
			],
		]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_title_style', 'Title', true);

        mk_elem_heading_ctrl($this, 'table_title_heading', 'Title', 'before', 'condition' );

        $this->add_control('table_title_color', [
            'label'                 => esc_html__( 'Color', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::COLOR,
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-title span' => 'color: {{VALUE}}',
            ],
        ]);

        $this->add_control('table_title_bg_color', [
            'label'                 => esc_html__( 'Background Color', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::COLOR,
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-title span' => 'background-color: {{VALUE}}',
                '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-title span:before,
                {{WRAPPER}} .mk-pricing-table .mk-pricing-table-title span:after' => 'box-shadow: 0 -20px 0 0 {{VALUE}}'
            ],
        ]);

        $this->add_control('table_title_border_color', [
            'label'                 => esc_html__( 'Border Color', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::COLOR,
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-title span' => 'border-color: {{VALUE}}',
            ],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'table_title_typography',
            'selector' => '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-title span',
        ]);

        $this->add_control('title_tag', [
            'label'   => esc_html__( 'Title HTML Tag', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'div',
            'options' => [
                'h1'   => esc_html__( 'H1', 'studio-fifty-core' ),
                'h2'   => esc_html__( 'H2', 'studio-fifty-core' ),
                'h3'   => esc_html__( 'H3', 'studio-fifty-core' ),
                'h4'   => esc_html__( 'H4', 'studio-fifty-core' ),
                'h5'   => esc_html__( 'H5', 'studio-fifty-core' ),
                'h6'   => esc_html__( 'H6', 'studio-fifty-core' ),
                'p'    => esc_html__( 'p', 'studio-fifty-core' ),
            ],
        ]);

        $this->add_responsive_control('pricing_title_margin', [
            'label'                 => esc_html__( 'padding', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units'            => [ 'px', '%' ],
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-title span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('title_bottom_spacing', [
            'label'                 => esc_html__( 'Bottom Spacing', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::SLIDER,
            'range'                 => [
                'px' => ['min' => 0, 'max' => 100, 'step' => 1, ],
            ],
            'size_units'            => [ 'px', '%' ],
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-title' => 'margin-bottom: {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_table_pricing_style', 'Pricing', true);

        mk_elem_heading_ctrl($this, 'table_price_heading', 'Price', 'before' );

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name'       => 'table_pricing_typography',
            'label'      => esc_html__( 'Typography', 'studio-fifty-core' ),
            'selector'   => '{{WRAPPER}} .mk-pricing-table-price-number-duration',
            'separator'  => 'before',
        ]);

        $this->add_control('table_price_color_normal', [
            'label'                 => esc_html__( 'Color', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::COLOR,
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-price-prefix,
                {{WRAPPER}} .mk-pricing-table .mk-pricing-table-price-value' => 'color: {{VALUE}}',
            ],
        ]);

		$this->add_responsive_control('table_price_margin', [
			'label'                 => esc_html__( 'Margin', 'studio-fifty-core' ),
			'type'                  => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units'            => [ 'px', '%' ],
			'selectors'             => [
				'{{WRAPPER}} .mk-pricing-table-price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			],
		]);

        mk_elem_heading_ctrl($this, 'table_curreny_heading', 'Currency Symbol', 'before' );

		$this->add_control('currency_vertical_position', [
			'label'                 => esc_html__( 'Vertical Position', 'studio-fifty-core' ),
			'type'                  => \Elementor\Controls_Manager::CHOOSE,
			'label_block'           => false,
			'options'               => mk_arrays('vertical_alignment'),
			'default'               => 'middle',
			'selectors_dictionary'  => [
				'top'      => 'flex-start',
				'middle'   => 'center',
				'bottom'   => 'flex-end',
			],
			'selectors'             => [
				'{{WRAPPER}} .mk-pricing-table-price-prefix' => 'align-self: {{VALUE}}',
			],
		]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'table_currency_symbol_typography',
            'selector' => '{{WRAPPER}} .mk-pricing-table-price-prefix',
        ]);

        $this->add_responsive_control('table_currency_symbol_margin', [
            'label'                 => esc_html__( 'Margin', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units'            => [ 'px', '%' ],
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-price-prefix' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        mk_elem_heading_ctrl($this, 'table_duration_heading', 'Duration', 'before' );

        $this->add_control('duration_text_color', [
            'label'                 => esc_html__( 'Color', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::COLOR,
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-price-duration' => 'color: {{VALUE}}',
            ],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'table_price_duration_typography',
            'selector' => '{{WRAPPER}} .mk-pricing-table-price-duration',
        ]);

        $this->add_responsive_control('table_price_duration_padding', [
            'label'                 => esc_html__( 'Padding', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units'            => [ 'px', 'em', '%' ],
            'condition'             => [
                'table_button_text!' => '',
            ],
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-price-duration' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);


        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_table_features_style', 'Features', true);

        $this->add_control('table_features_text_color', [
            'label'                 => esc_html__( 'Text Color', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::COLOR,
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-features' => 'color: {{VALUE}}',
            ],
        ]);

		$this->add_responsive_control('table_features_padding', [
			'label'                 => esc_html__( 'Padding', 'studio-fifty-core' ),
			'type'                  => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units'            => [ 'px', '%' ],
			'selectors'             => [
				'{{WRAPPER}} .mk-pricing-table-features' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			],
		]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'table_features_typography',
            'selector' => '{{WRAPPER}} .mk-pricing-table-feature-text',
        ]);

        mk_elem_heading_ctrl($this, 'table_features_icon_heading', 'Icon', 'before' );

        $this->add_control('table_features_icon_color', [
            'label'                 => esc_html__( 'Color', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::COLOR,
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-fature-icon' => 'color: {{VALUE}}',
                '{{WRAPPER}} .mk-pricing-table-fature-icon svg' => 'fill: {{VALUE}}',
            ],
        ]);

        $this->add_responsive_control('table_features_icon_size', [
            'label'                 => esc_html__( 'Size', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::SLIDER,
            'range'                 => [
                'px' => [
                    'min'   => 5,
                    'max'   => 100,
                    'step'  => 1,
                ],
            ],
            'size_units'            => [ 'px', 'em' ],
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-features li i,
                {{WRAPPER}} .mk-pricing-table .mk-pricing-table-features li .mk-pricing-table-fature-icon' => 'font-size: {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->add_responsive_control('table_features_icon_spacing', [
            'label'                 => esc_html__( 'Spacing', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::SLIDER,
            'range'                 => [
                'px' => [
                    'min'   => 0,
                    'max'   => 100,
                    'step'  => 1,
                ],
            ],
            'size_units'            => [ 'px' ],
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-fature-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
            ],
        ]);

        mk_elem_heading_ctrl($this, 'table_features_rows_heading', 'Rows', 'before' );

        $this->add_responsive_control('table_features_spacing', [
            'label'                 => esc_html__( 'Spacing', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::SLIDER,
            'range'                 => [
                'px' => [
                    'min'   => 0,
                    'max'   => 100,
                    'step'  => 1,
                ],
            ],
            'size_units'            => [ 'px' ],
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-features li:not(:last-child)' => 'margin-bottom: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control('table_features_alternate',[
            'label'   => esc_html__( 'Striped Rows', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'no',
        ]);

        $this->add_control('table_minimum_width_rows',[
            'label'   => esc_html__( 'Minimum Width Rows', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'no',
        ]);

		$this->add_responsive_control('table_features_rows_padding', [
			'label'                 => esc_html__( 'Padding', 'studio-fifty-core' ),
			'type'                  => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units'            => [ 'px', '%' ],
			'selectors'             => [
				'{{WRAPPER}} .mk-pricing-table-features li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			],
			'condition'             => [
				'table_features_alternate' => 'yes',
			],
		]);

        $this->start_controls_tabs( 'tabs_features_style' );

        $this->start_controls_tab('tab_features_even', [
            'label'                 => esc_html__( 'Even', 'studio-fifty-core' ),
			'condition'             => [
				'table_features_alternate' => 'yes',
			],
        ]);

        $this->add_control('table_features_bg_color_even', [
            'label'                 => esc_html__( 'Background Color', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::COLOR,
            'default'               => '',
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-features li:nth-child(even)' => 'background-color: {{VALUE}}',
            ],
			'condition'             => [
				'table_features_alternate' => 'yes',
			],
        ]);

        $this->add_control('table_features_text_color_even', [
            'label'                 => esc_html__( 'Text Color', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::COLOR,
            'default'               => '',
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-features li:nth-child(even)' => 'color: {{VALUE}}',
            ],
			'condition'             => [
				'table_features_alternate' => 'yes',
			],
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('tab_features_odd', [
            'label'                 => esc_html__( 'Odd', 'studio-fifty-core' ),
			'condition'             => [
				'table_features_alternate' => 'yes',
			],
        ]);

        $this->add_control('table_features_bg_color_odd', [
            'label'                 => esc_html__( 'Background Color', 'studio-fifty-core' ),
            'type'                  => \Elementor\Controls_Manager::COLOR,
            'default'               => '',
            'selectors'             => [
                '{{WRAPPER}} .mk-pricing-table-features li:nth-child(odd)' => 'background-color: {{VALUE}}',
            ],
			'condition'             => [
				'table_features_alternate' => 'yes',
			],
        ]);

        $this->add_control('table_features_text_color_odd', [
            'label'      => esc_html__( 'Text Color', 'studio-fifty-core' ),
            'type'       => \Elementor\Controls_Manager::COLOR,
            'default'    => '',
            'selectors'  => [
                '{{WRAPPER}} .mk-pricing-table-features li:nth-child(odd)' => 'color: {{VALUE}}',
            ],
			'condition' => [
				'table_features_alternate' => 'yes',
			],
        ]);

        $this->end_controls_tab();

        $this->end_controls_tabs();

        mk_elem_heading_ctrl($this, 'table_divider_heading', 'Divider', 'before' );

		$this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
			'name'         => 'table_feature_divider',
			'label'        => esc_html__( 'Divider', 'studio-fifty-core' ),
			'placeholder'  => '1px',
			'default'      => '1px',
			'selector'     => '{{WRAPPER}} .mk-pricing-table-features li',
		]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_table_ribbon_style', 'Ribbon', true);

        $this->add_control('ribbon_text_color', [
            'label'      => esc_html__( 'Text Color', 'studio-fifty-core' ),
            'type'       => \Elementor\Controls_Manager::COLOR,
            'default'    => '#ffffff',
            'selectors'  => [
                '{{WRAPPER}} .mk-pricing-table-ribbon .mk-pricing-table-ribbon-inner' => 'color: {{VALUE}}',
            ],
        ]);

		$this->add_control('ribbon_bg_color', [
			'label'      => esc_html__( 'Background Color', 'studio-fifty-core' ),
			'type'       => \Elementor\Controls_Manager::COLOR,
            'default'    => '#000000',
			'selectors'  => [
				'{{WRAPPER}} .mk-pricing-table-ribbon .mk-pricing-table-ribbon-inner' => 'background-color: {{VALUE}}',
				'{{WRAPPER}} .mk-pricing-table-ribbon-3.mk-pricing-table-ribbon-right:before' => 'border-left-color: {{VALUE}}',
			],
		]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'ribbon_typography',
            'selector' => '{{WRAPPER}} .mk-pricing-table-ribbon .mk-pricing-table-ribbon-inner',
        ]);

		$this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
			'name'      => 'ribbon_box_shadow',
			'selector'  => '{{WRAPPER}} .mk-pricing-table-ribbon .mk-pricing-table-ribbon-inner',
		]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_button_style', 'Button', true);

            $this->add_control('button_bg_color', [
                'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-footer' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .mk-pricing-table-arrow:after,
                    {{WRAPPER}} .mk-pricing-table-arrow:before' => 'box-shadow:0 20px 0 0 {{VALUE}};',
                    '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-arrow span' => 'border-color: {{VALUE}};',
                ],
            ]);

            mk_elem_heading_ctrl($this, 'button_text_style', 'Button Text' );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'button_typography',
                'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-button a',
            ]);

            $this->add_control('button_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-button a' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('button_hover_color', [
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-button a:hover' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('button_margin', [
                'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);

            $this->add_responsive_control('button_padding', [
                'label' => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-button a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);


            mk_elem_heading_ctrl($this, 'arrow_icon_style', 'Arrow Icon' );

            $this->start_controls_tabs( 'tabs_icon_style' );

                $this->start_controls_tab('arrow_icon_color_normal', [
                    'label' => esc_html__( 'Normal', 'studio-fifty-core' ),
                ]);

                    $this->add_control('arrow_icon_bg_color', [
                        'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'selectors' => [
                            '{{WRAPPER}} .mk-pricing-table-arrow span' => 'background-color: {{VALUE}}',
                        ],
                    ]);

                    $this->add_control('arrow_icon_border_color', [
                        'label'     => esc_html__( 'Border Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'selectors' => [
                            '{{WRAPPER}} .mk-pricing-table-arrow span:before' => 'border-color: {{VALUE}}',
                        ],
                    ]);

                    $this->add_control('arrow_icon_color', [
                        'label'     => esc_html__( 'Arrow Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'selectors' => [
                            '{{WRAPPER}} .mk-pricing-table-arrow span' => 'color: {{VALUE}}; fill: {{VALUE}}',
                        ],
                    ]);

                $this->end_controls_tab();

                $this->start_controls_tab('arrow_icon_hover_color', [
                    'label'     => esc_html__( 'Hover', 'studio-fifty-core' ),
                ]);

                    $this->add_control('arrow_icon_bg_color_hover', [
                        'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'selectors' => [
                            '{{WRAPPER}} .mk-pricing-table-arrow span:hover' => 'background-color: {{VALUE}}',
                        ],
                    ]);

                    $this->add_control('arrow_icon_border_color_hover', [
                        'label'     => esc_html__( 'Border Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'selectors' => [
                            '{{WRAPPER}} .mk-pricing-table-arrow span:hover:before' => 'border-color: {{VALUE}}',
                        ],
                    ]);

                    $this->add_control('arrow_icon_color_hover', [
                        'label'     => esc_html__( 'Arrow Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'default'   => '',
                        'selectors' => [
                            '{{WRAPPER}} .mk-pricing-table-arrow span:hover' => 'color: {{VALUE}}; fill: {{VALUE}}',
                        ],
                    ]);

                $this->end_controls_tab();

            $this->end_controls_tabs();


        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'marquee_text_style', 'Marquee Text', true, ['marquee_text_on' => 'yes']);

            $this->add_control('duration', [
                'label' => esc_html__( 'Animation Duration (Seconds)', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 15,
                'step' => 1,
                'min' => 1,
                'max' => 999,
            ]);

            $this->add_control('reverse_direction', [
                'label'        => esc_html__( 'Reverse Direction', 'studio-fifty-core' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'selectors_dictionary' => [
                    'yes' => 'animation:mk-move-horizontal-reverse-text-marquee',
                    '' => 'animation:mk-move-horizontal-normal-text-marquee',
                ],
                'selectors' => [
                    '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-tm-text.mk-text--original' => '{{VALUE}} {{duration.VALUE}}s linear infinite',
                    '{{WRAPPER}} .mk-pricing-table .mk-pricing-table-tm-text.mk-text--copy'     => '{{VALUE}}-copy {{duration.VALUE}}s linear infinite',
                ],
            ]);

            $this->add_control('color', [
                'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-pricing-table-tm-text-item' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name' => 'item_typography',
                'selector' => '{{WRAPPER}} .mk-pricing-table-tm-text-item',
            ]);

            $this->add_control('icon_color', [
                'label' => esc_html__( 'Icon Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-pricing-table .mk-icon-holder' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('icon_size',[
                'label'     => esc_html__( 'Icon Size', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'     => ['px' => ['min' => 0, 'max' => 100, ], ],
                'selectors' => [
                    '{{WRAPPER}} .mk-pricing-table .mk-icon-holder' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('space_between_items',[
                'label'     => esc_html__( 'Space Between Items', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range'     => ['px' => ['min' => 0, 'max' => 500, ], ],
                'selectors' => [
                    '{{WRAPPER}} .mk-pricing-table-tm-text-item' => 'padding-right: calc({{SIZE}}{{UNIT}}/2); padding-left: calc({{SIZE}}{{UNIT}}/2);',
                ],
            ]);

            $this->add_responsive_control('bottom_popular_distance', [
                'label'                 => esc_html__( 'Distance from Bottom', 'studio-fifty-core' ),
                'type'                  => \Elementor\Controls_Manager::SLIDER,
                'size_units'            => [ 'px', '%' ],
                'range'                 => [ 'px' => ['min'   => -100, 'max'   => 100, ] ],
                'selectors'             => [
                    '{{WRAPPER}} .mk-pricing-table-text-marquee' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

    }

	private function get_currency_symbol( $symbol_name ) {
		$symbols = [
			'dollar'         => '&#36;',
			'euro'           => '&#128;',
			'franc'          => '&#8355;',
			'pound'          => '&#163;',
			'ruble'          => '&#8381;',
			'shekel'         => '&#8362;',
			'baht'           => '&#3647;',
			'yen'            => '&#165;',
			'won'            => '&#8361;',
			'guilder'        => '&fnof;',
			'peso'           => '&#8369;',
			'peseta'         => '&#8359',
			'lira'           => '&#8356;',
			'rupee'          => '&#8360;',
			'indian_rupee'   => '&#8377;',
			'real'           => 'R$',
			'krona'          => 'kr',
		];
		return isset( $symbols[ $symbol_name ] ) ? $symbols[ $symbol_name ] : '';
	}

    protected function render() {
        $settings = $this->get_settings_for_display();
		$symbol = '';

		if ( 'none' != $settings['currency_symbol'] ) {
			if ( 'custom' !== $settings['currency_symbol'] ) {
				$symbol = $this->get_currency_symbol( $settings['currency_symbol'] );
			} else {
				$symbol = $settings['currency_symbol_custom'];
			}
		}

        $this->add_inline_editing_attributes( 'table_title', 'none' );
        $this->add_render_attribute( 'table_title', 'class', 'mk-pricing-table-title' );

        $this->add_inline_editing_attributes( 'table_price', 'none' );
        $this->add_render_attribute( 'table_price', 'class', 'mk-pricing-table-price-value' );

        $this->add_inline_editing_attributes( 'table_duration', 'none' );
        $this->add_render_attribute( 'table_duration', 'class', 'mk-pricing-table-price-duration' );

        $this->add_render_attribute( 'pricing-table', 'class', 'mk-pricing-table' );

        if ( $settings['table_minimum_width_rows'] == 'yes' ) {
            $this->add_render_attribute( 'pricing-table', 'class', 'mk-pricing-table-min-row' );
        }

        $this->add_render_attribute( 'pricing-table-duration', 'class', 'mk-pricing-table-price-duration' );

        $this->add_render_attribute( 'feature-list-item', 'class', '' );

        $titleTagSelector = !empty($settings['title_tag']) ? $settings['title_tag'] : 'div';

        $titleHtml = ( ! empty( $settings['table_title'] ) ) ? '<'.$titleTagSelector.' ' . $this->get_render_attribute_string( 'table_title' ) . '><span>' . $settings['table_title'] . '</span></'.$titleTagSelector . '>' : '';

        $currencySymbol = ( ! empty( $symbol ) ) ? '<span class="mk-pricing-table-price-prefix">' . $symbol . '</span>' : '';

        $tablePrice = ( ! empty( $settings['table_price'] ) ) ? '<span ' . $this->get_render_attribute_string( 'table_price' ) . '>' . $settings['table_price'] . '</span>' : '';

        $currencyBefore =  $currencyAfter = '';

        if ( ! empty( $symbol ) ) {
            if ( $settings['currency_symbol_position'] == 'before' ) { $currencyBefore = $currencySymbol; }
            if ( $settings['currency_symbol_position'] == 'after' ) { $currencyAfter = $currencySymbol; }
        }

        $tableDuration = ( ! empty( $settings['table_duration'] ) ) ? '<span ' . $this->get_render_attribute_string( 'table_duration' ) . '>' . $settings['table_duration'] . '</span>' : '';

        $tablePriceHtml = '';
        if ( ! empty( $settings['table_price'] ) ) {
            $tablePriceHtml .= '<div class="mk-pricing-table-price-wrap">
                        <div class="mk-pricing-table-price">
                            ' . $tableDuration . '
                            <div class="mk-pricing-table-price-number-duration">
                                ' . $currencyBefore . $tablePrice . $currencyAfter . '
                            </div>
                        </div>
                </div>
                <div class="clear"></div>';
        }

        // features
        $featureItems = '';
        foreach ( $settings['table_features'] as $index => $item ) :

            $feature_key = $this->get_repeater_setting_key( 'feature_text', 'table_features', $index );
            $this->add_render_attribute( $feature_key, 'class', 'mk-pricing-table-feature-text' );
            $this->add_inline_editing_attributes( $feature_key, 'none' );
            $pa_class =  ( $item['exclude'] == 'yes' ) ? $pa_class .= ' excluded' : '';
            $featuredText = ( $item['feature_text'] ) ? '<span ' . $this->get_render_attribute_string( $feature_key ) . '>' . $item['feature_text'] . '</span>' : '';

            ob_start();
            \Elementor\Icons_Manager::render_icon( $item['feature_icon'], [ 'aria-hidden' => 'true' ] );
            $button_icon = ob_get_clean();

            $featureIcon = ( !empty($button_icon) ) ? '<span class="mk-pricing-table-fature-icon mk-icon">' . $button_icon . '</span>' : '';

            $featureItems .= '<li class="elementor-repeater-item-' . $item['_id'] . $pa_class . '">' . $featureIcon . $featuredText . '</li>';

        endforeach;

        if ( ! empty( $settings['link']['url'] ) ) {
            $this->add_link_attributes( 'table_button_attrs', $settings['link'] );
        }

        // Arrow
        $arrowHtml = '<div class="mk-pricing-table-arrow"><a ' . $this->get_render_attribute_string( 'table_button_attrs' ) . '><span>' . mk_get_svg_icon( 'arrow', 'swm-svg-off-canvas-close-icon' ) . '</span></a></div>';

        // Button
        $buttonHtml = '';
        if ( ! empty( $settings['table_button_text'] ) ) {
            $buttonHtml   = ( '' !== $settings['table_button_text'] ) ? '<div class="mk-pricing-table-button"><a ' . $this->get_render_attribute_string( 'table_button_attrs' ) . '>' . $settings['table_button_text'] . '</a></div>' : '';
        }

        // ribbon
        $ribbonHtml = '';
        if ( $settings['show_ribbon'] == 'yes' && $settings['ribbon_title'] != '' ) {

            $ribbon_position = !empty($settings['ribbon_position']) ? $settings['ribbon_position'] : 'right';

            $classes = [
                'mk-pricing-table-ribbon',
                'mk-pricing-table-ribbon-' . $settings['ribbon_style'],
                'mk-pricing-table-ribbon-' . $ribbon_position,
            ];
            $this->add_render_attribute( 'ribbon', 'class', $classes );

            $ribbonHtml .= '<div ' .$this->get_render_attribute_string( 'ribbon' ) . '>
                <div class="mk-pricing-table-ribbon-inner">
                    <div class="mk-pricing-table-ribbon-title">' . $settings['ribbon_title'] . '</div>
                </div>
            </div>';
        }

        $textMarquee = '';

        if ( $settings['marquee_text_on'] == 'yes' ) {

            $icon_html = $marquee_text = '';
            $separator_icon = $settings['separator_icon'];

            if ( isset( $separator_icon ) && ! empty( $separator_icon['value'] ) ) {
                ob_start();
                echo '<span class="mk-icon-holder">';
                    \Elementor\Icons_Manager::render_icon( $separator_icon, array( 'aria-hidden' => 'true' ) );
                echo '</span>';
                $icon_html = ob_get_clean();
            }

            foreach ( $settings['marquee_text_titles'] as $item ) {
                $marquee_text .= '<span class="mk-pricing-table-tm-text-item elementor-repeater-item-'.$item['_id'].'">'.wp_kses( $item['marquee_text'], array( 'span' => array( 'style' => true ) ) ).'</span>'.$icon_html;
            }

            $textMarquee .= '<div class="mk-pricing-table-text-marquee">
                                <div class="mk-pricing-table-tm-text mk-text--original">'.$marquee_text.'</div>
                                <div class="mk-pricing-table-tm-text mk-text--copy">'.$marquee_text.'</div>
                            </div>';

        }

        echo '<div class="mk-pricing-table-container">
            <div ' . $this->get_render_attribute_string( 'pricing-table' ) . '>

                <div class="mk-pricing-table-content">
                    ' . $titleHtml . $tablePriceHtml . '

                    <div class="mk-pricing-table-text">
                        <ul class="mk-pricing-table-features">' . $featureItems . '</ul>
                    </div>
                </div>
                <div class="mk-pricing-table-footer">' . $arrowHtml . $buttonHtml . $textMarquee . '</div>

            </div>
            ' . $ribbonHtml . '
        </div>';

    }

}