<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Portfolio_Accordion extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_portfolio_accordion'; }
    public function get_title()          { return esc_html__( 'Portfolio Accordion', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-accordion'; }
    public function get_categories()     { return [ 'mk-general-elements' ]; }
    public function get_keywords()       { return [ 'mk', 'theme', 'showcase','accordion','work','portfolio','project','services' ]; }
    public function get_style_depends()   { return ['mk-core-main']; }
    public function get_script_depends() { return [ 'mk-widgets' ]; }

    protected function register_controls() {

        $this->start_controls_section('general_settings', [
            'label' => esc_html__( 'General', 'studio-fifty-core' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

            $repeater = new \Elementor\Repeater();

            $repeater->add_control('title', [
                'label'       => esc_html__( 'Title', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('John Doe','studio-fifty-core')
            ]);

            $repeater->add_control('year', [
                'label'       => esc_html__( 'Year', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('About Him','studio-fifty-core')
            ]);

            $repeater->add_control('subtitle', [
                'label'       => esc_html__( 'Sub Title', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Creative Excellence Recognized'
            ]);

            $repeater->add_control('text', [
                'label'       => esc_html__( 'Text', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'Duis aute ire dolor in henderit sint ocaecat lorem non proent sun irem frinilla massa dignssim aute ire dolor in henderit  inolua sint '
            ]);

            $repeater->add_control('button_text', [
                'label'       => esc_html__( 'Button Text', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Read More'
            ]);

            $repeater->add_control('link', [
                'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
            ]);

            $repeater->add_control('project_image', [
                'label'       => esc_html__( 'Image', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::MEDIA,
                'default'     => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                 ],
            ]);

            $this->add_control('list_items', [
                'label' => esc_html__( 'List Items', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['title' => 'Infinite Canvas', 'subtitle' => 'Key Project Elements', 'year' => '(2024)',  'text' => 'Duis aute ire dolor in henderit sint ocaecat lorem non proent sun irem frinilla massa dignssim aute ire dolor in henderit  inolua sint ', ],
                    ['title' => 'Prime Insights', 'subtitle' => 'Key Project Elements', 'year' => '(2023)', 'text' => 'Duis aute ire dolor in henderit sint ocaecat lorem non proent sun irem frinilla massa dignssim aute ire dolor in henderit  inolua sint ', ],
                    ['title' => 'Elysian Fields', 'subtitle' => 'Key Project Elements', 'year' => '(2022)', 'text' => 'Duis aute ire dolor in henderit sint ocaecat lorem non proent sun irem frinilla massa dignssim aute ire dolor in henderit  inolua sint ', ],
                    ['title' => 'Cosmic Pulse',  'subtitle' => 'Key Project Elements','year' => '(2020)', 'text' => 'Duis aute ire dolor in henderit sint ocaecat lorem non proent sun irem frinilla massa dignssim aute ire dolor in henderit  inolua sint ', ],
                ],
                'title_field' => '{{{ title }}}',
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_items_style', 'Items', true);

            $this->add_responsive_control('items_max_height',[
                'label'       => esc_html__( 'Active Item Max Height', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'       => ['px' => ['min' => 0, 'max' => 2000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-portfolio-accordion article.mk--active .mk-portfolio-accordion-animate' => 'max-height:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_control('item_bg_color', [
                'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion article' => 'background-color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('items_padding', [
                'label' => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion article' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);

            $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
                'name'        => 'all_border',
                'label'       => esc_html__( 'Border', 'studio-fifty-core' ),
                'selector'    => '{{WRAPPER}} .mk-portfolio-accordion article',
            ]);

            mk_elem_heading_ctrl($this, 'content_heading', 'Content', 'before' );

            $this->add_control( 'align_items', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Vertical Alignment', 'studio-fifty-core' ),
                'options'    => mk_arrays('align_flex_tmb'),
                'default' => 'flex-end',
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-text' => 'justify-content:{{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('image_space',[
                'label'       => esc_html__( 'Spacing', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-content' => 'gap:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('content_margin', [
                'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);


        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_image_style', 'Image', true);

            $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
                'name'    => 'image',
                'label'   => esc_html__( 'Image Size', 'studio-fifty-core' ),
                'default' => 'full',
            ]);

            $this->add_responsive_control('image_width',[
                'label'       => esc_html__( 'Image Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%','vh','em' ],
                'range'       => ['px' => ['min' => 0, 'max' => 2000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-content .mk-portfolio-accordion-image' => 'width:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('image_max_width',[
                'label'       => esc_html__( 'Image Section Max Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ '%' ],
                'default' => ['size' => 40, 'unit' => '%'],
                'range'       => ['px' => ['min' => 0, 'max' => 2000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-image' => 'max-width:{{SIZE}}{{UNIT}};',
                ],
            ]);


            $this->add_responsive_control('image_radius', [
                'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-content .mk-portfolio-accordion-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_name_style', 'Title', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'title_typography',
                'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-title',
            ]);

            $this->add_responsive_control('title_margin', [
                'label' => esc_html__( 'Title Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);

            $this->add_control( 'title_tag', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Title HTML Tag', 'studio-fifty-core' ),
                'options'    => mk_arrays('title_tag'),
                'default' => 'h4',
                'selectors' => [
                    '{{WRAPPER}} {{VALUE}}.mk-portfolio-accordion .mk-portfolio-accordion-title' => 'margin:0;',
                ],
            ]);

            $this->add_control('title_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-title a,
                    {{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-counter' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('title_active_color', [
                'label'     => esc_html__( 'Active Title Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion article.mk--active .mk-portfolio-accordion-title a,
                    {{WRAPPER}} .mk-portfolio-accordion article.mk--active .mk-portfolio-accordion-counter' => 'color: {{VALUE}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_year_style', 'Year', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'year_typography',
                'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-year',
            ]);

            $this->add_control('year_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-year' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('year_active_color', [
                'label'     => esc_html__( 'Active Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion article.mk--active .mk-portfolio-accordion-year' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('year_margin', [
                'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-year' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_counter_style', 'Counter', true);

            $this->add_control('counter_on',[
                'label' => esc_html__( 'Counter', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
                'separator' => 'before'
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'counter_typography',
                'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                'condition' => ['counter_stroke_on' => 'yes'],
                'selector' => '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-counter',
            ]);

            $this->add_control('counter_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-counter' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('active_counter_color', [
                'label'     => esc_html__( 'Active Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion article.mk--active .mk-portfolio-accordion-counter' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('counter_stroke_on',[
                'label' => esc_html__( 'Inactive Items Strock Effect', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]);

            $this->add_control('counter_stroke_color', [
                'label'     => esc_html__( 'Stroke Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['counter_stroke_on' => 'yes'],
                'default'   => '#000000',
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion article:not(.mk--active) .mk-portfolio-accordion-counter' => 'background-image: linear-gradient(to right, {{VALUE}}, {{VALUE}}); background-clip: text;',
                ],
            ]);

            $this->add_responsive_control('counter_stroke_width',[
                'label'       => esc_html__( 'Stroke Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'default' => ['size' => 1, 'unit' => 'px'],
                'condition' => ['counter_stroke_on' => 'yes'],
                'range'       => ['px' => ['min' => 0, 'max' => 3, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-portfolio-accordion article:not(.mk--active) .mk-portfolio-accordion-counter' => '-webkit-text-stroke-color: transparent; -webkit-text-stroke-width:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'inactive_counter_typography',
                'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                'condition' => ['counter_stroke_on' => 'yes'],
                'selector' => '{{WRAPPER}} .mk-portfolio-accordion article:not(.mk--active) .mk-portfolio-accordion-counter',
            ]);


        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_subtitle_style', 'Sub title', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'subtitle_typography',
                'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-sub-title',
            ]);

            $this->add_control('subtitle_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-sub-title' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('subtitle_margin', [
                'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-sub-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_text_style', 'Text', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'text_typography',
                'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-text',
            ]);

            $this->add_control('text_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-text' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('text_margin', [
                'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);

            $this->add_responsive_control('text_max_width',[
                'label'       => esc_html__( 'Max Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => ['px,','vw','%' ],
                'range'       => ['px' => ['min' => 0, 'max' => 2000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-text' => 'max-width:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_button_style', 'Button', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'button_typography',
                'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-button a',
            ]);

            $this->add_control('button_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-button a,
                    {{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-button' => 'color: {{VALUE}}; fill: {{VALUE}};',
                ],
            ]);

             $this->add_control('button_hover_color', [
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-button a:hover' => 'color: {{VALUE}};fill: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('arrow_size',[
                'label'       => esc_html__( 'Arrow Size', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-button a svg' => 'font-size:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('button_margin', [
                'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-accordion .mk-portfolio-accordion-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);


        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings', true);
            mk_elem_hide_ctrl($this, 'year_responsive_hide', 'Hide Year At', 'none' );
            mk_elem_hide_ctrl($this, 'subtitle_responsive_hide', 'Hide Subtitle At', 'none' );
            mk_elem_hide_ctrl($this, 'text_responsive_hide', 'Hide Text At', 'none' );
            mk_elem_hide_ctrl($this, 'button_responsive_hide', 'Hide Button At', 'none' );
        $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();
        $i = 1;

        $articles_list = '';

        foreach ( $settings['list_items'] as $index => $item ) :

            $linkStart = $linkEnd = $imgUrl = $title = $slideImageHtml = '';
            $linkStart = '<a href="#" >';
            $linkEnd = '</a>';

            // Link
            if ( ! empty( $item['link']['url'] ) ) {
                $link_key = 'link_' . $i;
                $this->add_render_attribute( $link_key, 'class', 'mk-interactive-links-link' );
                $this->add_link_attributes( $link_key, $item['link'] );
                $linkStart = '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
            }

            // Image
            if (  $settings['image_size'] == 'custom' ) {
                $imgUrl = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $item['project_image']['id'], 'image', $settings );
                $img_alt = get_post_meta( $item['project_image']['id'], '_wp_attachment_image_alt', true);

                if ('' != $imgUrl) {
                    $slideImageHtml = '<div class="mk-portfolio-accordion-image">' . $linkStart . '<img src="' . $imgUrl . '" alt="' . $img_alt . '" loading="lazy" />' . $linkEnd . '</div>';
                }

            } else {
                $slideImageHtml = '<div class="mk-portfolio-accordion-image">' . $linkStart . wp_get_attachment_image( $item['project_image']['id'], $settings['image_size'] ) . $linkEnd . '</div>';
            }

            $tabNo = ( $i < 10 ) ? '0' . $i : $i;

            $titleTagSelector = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h4';

            $title       = ( '' !== $item['title'] ) ? '<' . $titleTagSelector . ' class="mk-portfolio-accordion-title">' . $linkStart . $item['title'] . $linkEnd . '</' . $titleTagSelector . '>' : '';

            $year     = ( '' !== $item['year'] ) ? '<div class="mk-portfolio-accordion-year swm-hide-'. $settings['year_responsive_hide'] .'">' . $item['year'] . '</div>' : '';

            $counter    = ( 'yes' === $settings['counter_on'] ) ? '<span class="mk-portfolio-accordion-counter">' . $tabNo . '</span>' : '';

            $subtitle = ( '' !== $item['subtitle'] ) ? '<div class="mk-portfolio-accordion-sub-title swm-hide-'. $settings['subtitle_responsive_hide'] .'">' . $item['subtitle'] . '</div>' : '';

            $text     = ( '' !== $item['text'] ) ? '<div class="mk-portfolio-accordion-text swm-hide-'. $settings['text_responsive_hide'] .'">' . $item['text'] . '</div>' : '';

            $button   = ( '' !== $item['button_text'] ) ? '<div class="mk-portfolio-accordion-button swm-hide-'. $settings['button_responsive_hide'] .'">' . $linkStart . $item['button_text'] . mk_get_svg_icon( 'arrow', 'swm-portfolio-accordion-arrow-icon' ) . $linkEnd . '</div>' : '';

            $articles_list .= '<article class="mk-portfolio-accordion-item">
                                    <div class="mk-portfolio-accordion-title-section"><div class="mk-portfolio-accordion-title-holder">' . $title . $year . '</div>' . $counter . '</div>
                                    <div class="mk-portfolio-accordion-animate">
                                        <div class="mk-portfolio-accordion-content">
                                            ' . $slideImageHtml . '
                                            <div class="mk-portfolio-accordion-text">' . $subtitle .  $text . $button . '</div>
                                        </div>
                                    </div>
                                </article>';
        $i++;
        endforeach;

        echo '<div class="mk-portfolio-accordion">
                <div class="mk-portfolio-accordion-inner">
                    ' . $articles_list . '
                </div>
            </div>';

    }

}