<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Portfolio_Slider extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_portfolio_slider'; }
    public function get_title()          { return esc_html__( 'Portfolio Slider', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-slider-push'; }
    public function get_categories()     { return [ 'mk-sliders-elements' ]; }
    public function get_keywords()       { return [ 'theme','slider','slide show','portfolio','gallery','horizontal' ]; }
    public function get_style_depends()  { return [ 'swiper','mk-core-main' ]; }
    public function get_script_depends() { return [ 'swiper','mk-widgets' ]; }
    public function is_reload_preview_required() { return true; }

    protected function register_controls() {

        mk_elem_start_ctrl($this, 'slider_items_heading', 'Slider Items');

            $repeater = new \Elementor\Repeater();

            $repeater->add_control('title_text', [
                'label'       => esc_html__( 'Title', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('Ocean Shine','studio-fifty-core')
            ]);

            $repeater->add_control('category', [
                'label'       => esc_html__( 'Category', 'studio-fifty-core' ),
                'default'     => esc_html__('Web Design'),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
            ]);

            $repeater->add_control('link', [
                'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'separator'   => 'before',
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
            ]);

            $repeater->add_control('project_image', [
                'label'     => esc_html__( 'Image', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::MEDIA,
            ]);

            $this->add_control('slider_items', [
                'label' => esc_html__( 'Slider Items', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ title_text }}}',
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_items_settings', 'Slider Settings');

        $this->add_control('centered_slides',[
            'label'   => esc_html__( 'Center Slide', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'no',
            'options' => array('yes' => 'Yes', 'no' => 'No', )
        ]);

        mk_slider_controls( $this );
        mk_slider_controls_columns( $this );
        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'items_style', 'Items', true);

            $this->add_responsive_control('hover_content_padding', [
                'label'      => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                        '{{WRAPPER}} .mk-portfolio-slider .mk-swiper-item .mk-portfolio-slider-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        '{{WRAPPER}} .mk-portfolio-slider .mk-swiper-item:nth-child(odd) .mk-portfolio-slider-wrapper' => 'padding-top:0;',
                        '{{WRAPPER}} .mk-portfolio-slider .mk-swiper-item:nth-child(even) .mk-portfolio-slider-wrapper' => 'padding-bottom:0;',
                ],
            ]);

            $this->add_control('items_border_radius',[
                'label'     => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px'],
                'range'     => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-slider .mk-swiper-item .mk-portfolio-slider-wrapper' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'title_style', 'Title / Category', true);

            $this->add_responsive_control('odd_items_padding', [
                'label'      => esc_html__( 'Odd Items Content Padding', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                        '{{WRAPPER}} .mk-portfolio-slider .mk-swiper-item:nth-child(odd) .mk-pf-slider-title-category' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('even_items_padding', [
                'label'      => esc_html__( 'Even Items Content Padding', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                        '{{WRAPPER}} .mk-portfolio-slider .mk-swiper-item:nth-child(even) .mk-pf-slider-title-category' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            mk_elem_heading_ctrl($this, 'title_heading', 'Title' );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'title_typography',
                'label'      => esc_html__( 'Title Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-pf-slider-title',
            ]);

            $this->add_control('title_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-pf-slider-title, {{WRAPPER}} .mk-pf-slider-title a' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('title_hover_color', [
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-pf-slider-title a:hover' => 'color: {{VALUE}};',
                ],
            ]);

            mk_elem_heading_ctrl($this, 'category_heading', 'Category' );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'category_typography',
                'selector' => '{{WRAPPER}} .mk-pf-slider-category',
            ]);

            $this->add_control('category_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-pf-slider-category, {{WRAPPER}} .mk-pf-slider-category a' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('category_hover_color', [
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-pf-slider-category a:hover' => 'color: {{VALUE}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_image_style', 'Image', true);

        $this->add_control('image_hover_zoom',[
            'label'   => esc_html__( 'Hover Image Zoom Effect', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'no',
            'prefix_class' => 'mk-portfolio-image-zoom-'
        ]);

        $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
            'name'                  => 'slider_image_size',
            'label'                 => esc_html__( 'Background Image Size', 'studio-fifty-core' ),
            'default'               => 'full',
        ]);

        $this->add_control('image_border_radius',[
            'label'     => esc_html__( 'Border Radius', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px'],
            'range'     => ['px' => ['min' => 0, 'max' => 100, ] ],
            'selectors' => [
                '{{WRAPPER}} .mk-portfolio-slider-img,{{WRAPPER}} .mk-portfolio-slider-img img' => 'border-radius: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_dots_style', 'Slider Navigation', true );

            $this->add_control('nav_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                     '{{WRAPPER}} .mk-portfolio-slider .mk-slider-pn' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .mk-portfolio-slider .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .mk-portfolio-slider .swiper-pagination-bullet:not(.swiper-pagination-bullet-active):before' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .mk-portfolio-slider .mk-slider-pn' => 'fill: {{VALUE}}; border-color:{{VALUE}}; color:{{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('nav_horizontal_offset',[
                'label'       => esc_html__( 'Dots Navigation Vertical Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'       => ['px' => ['min' => -100, 'max' => 100, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-portfolio-slider .swiper-pagination.swiper-pagination-bullets.swiper-pagination-horizontal' => 'bottom:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'counter_style', 'Counter / Arrow', true);

            $this->add_control('counter_on',[
                'label'   => esc_html__( 'Show Counter', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]);

            $this->add_control('counter_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['counter_on' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-pf-slider-counterArrow' => 'color: {{VALUE}};fill: {{VALUE}};',
                ],
            ]);

            $this->add_control('counter_bg_color', [
                'label'     => esc_html__( 'Background', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['counter_on' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-pf-slider-counterArrow' => 'background: {{VALUE}}',
                ],
            ]);

            $this->add_control('counter_border_color', [
                'label'     => esc_html__( 'Border Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['counter_on' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-pf-slider-counterArrow' => 'border-color: {{VALUE}}',
                    '{{WRAPPER}} .mk-portfolio-slider .mk-swiper-item .mk-pf-slider-counterArrow:after,
                    {{WRAPPER}} .mk-portfolio-slider .mk-swiper-item .mk-pf-slider-counterArrow:before' => 'box-shadow: 0 20px 0 0 {{VALUE}}',
                    '{{WRAPPER}} .mk-portfolio-slider .mk-swiper-item:nth-child(odd) .mk-pf-slider-counterArrow:after,
                    {{WRAPPER}} .mk-portfolio-slider .mk-swiper-item:nth-child(odd) .mk-pf-slider-counterArrow:before' => 'box-shadow: 0 -20px 0 0 {{VALUE}}',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings', true);
            mk_elem_hide_ctrl($this, 'arrows_responsive_hide', 'Hide Arrows Navigation At', 'mobile');
            mk_elem_hide_ctrl($this, 'dots_responsive_hide', 'Hide Dot Navigation At', 'tablet');
            mk_elem_hide_ctrl($this, 'counter_responsive_hide', 'Hide Counter At', 'mobile');
        $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();
        $extra_options = array('data_id' => $this->get_id());
        $counter_responsive_hide = 'swm-hide-'. $settings['counter_responsive_hide'];

        $this->add_render_attribute( [
            'slider-attrs'  => [
                'class'          => [ 'mk-portfolio-slider','swm-swiper-container' ],
                'data-options'  => mk_swiper_slider_options($settings,$extra_options),
                'id'             => 'swiper-' .$this->get_id()
            ]
        ] );

        $slideHTML = '';

        $i = 1;

        foreach ( $settings['slider_items'] as $index => $item ) :

            $desc = $project_image = $link_start = $link_end = $title = $category = $bg_image = $imageTagHtml = $sliderContent = $image_link = $counterArrow = '';

            $tabNo = ( $i < 10 ) ? '0' . $i : $i;

            // link
            if ( ! empty( $item['link']['url'] ) ) {
                $link_key = 'link_' . $i;
                $this->add_link_attributes( $link_key, $item['link'] );

                $link_start .= '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
                $link_end .= '</a>';

            }

            // image
            if (  $settings['slider_image_size_size'] == 'custom' ) {
                $imageGetTagHtml = '<img '.mk_custom_image_size_html($this, $settings, $item['project_image'], $item['project_image']['id'], 'slider_image_size', 'slider_img-'.$i).' />';
            } else {
                $imageGetTagHtml = wp_get_attachment_image( $item['project_image']['id'], $settings['slider_image_size_size']);
            }
            $imageTagHtml .= $link_start . $imageGetTagHtml . $link_end;

            if ( ! empty( $item['title_text'] ) ) {
                $title .= '<span class="mk-pf-slider-title">' . $link_start . $item['title_text'] . $link_end . '</span>';
            }

            if ( ! empty( $item['category'] ) ) {
                $category .= '<span class="mk-pf-slider-category">' . $link_start . $item['category'] . $link_end . '</span>';
            }


            if ( '' !== ( $settings['counter_on'] ) ) {

                if ( empty( $item['link']['url'] ) ) {
                    $counterLink = '<div class="mk-pf-slider-counterArrow empty-link ' . $counter_responsive_hide . '">';
                } else {
                    $counterLink = '<div class="mk-pf-slider-counterArrow ' . $counter_responsive_hide . '">';
                }

                $counterArrow .= $counterLink . '<div class="mk-pf-slider-counterArrow_holder">' . $link_start . $link_end . '
                                    <span class="mk-pf-slider-arrow">' . mk_get_svg_icon( 'arrow', 'swm-svg-pf-slider-arrow-icon' ) . '</span>
                                    <span class="mk-pf-slider-counter">' . $tabNo . '</span>
                                </div></div>';

            }

            $sliderContent .= '<div class="mk-pf-slider-content">
                                    <div class="mk-pf-slider-title-category">' . $title . $category . '</div>
                                </div>';

            $bg_image  .= '<div class="mk-portfolio-slider-img-holder">
                                <div class="mk-portfolio-slider-img">' . $imageTagHtml . '</div>'
                                . $sliderContent . '
                            </div>';
            $slideHTML .= '<div class="mk-swiper-item swiper-slide"><div class="mk-portfolio-slider-wrapper">' . $bg_image . $counterArrow . '</div></div>';

            $i++;
        endforeach;

        echo '<div class="mk-portfolio-slider-holder mk-pf-slider-counter-' . $settings['counter_on'] . '">
                <div ' . $this->get_render_attribute_string( 'slider-attrs' ) . '>
                    <div class="swiper-wrapper">' . $slideHTML . '</div>
                    ' . mk_theme_slider_navigation($settings['arrows'], $settings['dots'], $this->get_id(), $settings['arrows_responsive_hide'], $settings['dots_responsive_hide']) . '
                </div>
        </div>';

    }

}