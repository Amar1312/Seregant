<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Services_Slider extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_services_slider'; }
    public function get_title()          { return esc_html__( 'Services Slider', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-slider-push'; }
    public function get_categories()     { return [ 'mk-sliders-elements' ]; }
    public function get_keywords()       { return [ 'theme','slider','slide show','services','solutions' ]; }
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
                'default'     => esc_html__('ocean shine','studio-fifty-core')
            ]);

            $repeater->add_control('desc', [
                'label'       => esc_html__( 'Description', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
            ]);

            $repeater->add_control('counter_text', [
                'label'       => esc_html__( 'Counter', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '01',
            ]);

            $repeater->add_control('link', [
                'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'separator'   => 'before',
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
            ]);

            $repeater->add_control('service_image', [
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

            mk_slider_controls( $this );
            mk_slider_controls_columns( $this );

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'content_style', 'Content', true);

            $this->add_responsive_control('item_height',[
                'label'       => esc_html__( 'Item Height', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => 1, 'max' => 1000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-services-slider .mk-services-slider-item' => 'height:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('content_padding', [
                'label' => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-services-slider .mk-services-slider-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
                'name'        => 'content_border',
                'label'       => esc_html__( 'Border', 'studio-fifty-core' ),
                'selector'    => '{{WRAPPER}} .mk-services-slider .mk-services-slider-item',
                'separator' => 'after',
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'title_typography',
                'label'      => esc_html__( 'Title Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-services-slider .mk-services-slider-title',
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'      => 'description_typography',
                'label'     => esc_html__( 'Description Typography', 'studio-fifty-core' ),
                'selector'  => '{{WRAPPER}} .mk-services-slider .mk-services-slider-desc',
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'      => 'counter_typography',
                'label'     => esc_html__( 'Counter Typography', 'studio-fifty-core' ),
                'selector'  => '{{WRAPPER}} .mk-services-slider .mk-services-slider-counter',
            ]);

            $this->start_controls_tabs( 'icons_style' );

                $this->start_controls_tab('tab_icons_normal', [
                    'label' => esc_html__( 'Normal', 'studio-fifty-core' ),
                ]);

                    $this->add_control('title_color', [
                        'label'     => esc_html__( 'Title Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                             '{{WRAPPER}} .mk-services-slider-item .mk-services-slider-title,
                             {{WRAPPER}} .mk-services-slider-item .mk-services-slider-title a' => 'color: {{VALUE}}',
                        ],
                    ]);

                    $this->add_control('desc_color', [
                        'label'     => esc_html__( 'Description Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                             '{{WRAPPER}} .mk-services-slider-item .mk-services-slider-desc,
                             {{WRAPPER}} .mk-services-slider-item .mk-services-slider-desc a' => 'color: {{VALUE}}',
                        ],
                    ]);

                    $this->add_control('counter_color', [
                        'label'     => esc_html__( 'Counter Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                             '{{WRAPPER}} .mk-services-slider-item .mk-services-slider-counter' => 'color: {{VALUE}}',
                        ],
                    ]);

                    $this->add_control('bg_color', [
                        'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                             '{{WRAPPER}} .mk-services-slider .mk-services-slider-item' => 'background-color: {{VALUE}}',
                        ],
                    ]);

                $this->end_controls_tab();

                $this->start_controls_tab('tab_icons_hover',[
                    'label' => esc_html__( 'Hover', 'studio-fifty-core' ),
                ]);

                    $this->add_control('title_hover_color', [
                        'label'     => esc_html__( 'Title Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                             '{{WRAPPER}} .mk-services-slider-item:hover .mk-services-slider-title,
                             {{WRAPPER}} .mk-services-slider-item:hover .mk-services-slider-title a' => 'color: {{VALUE}}',
                        ],
                    ]);

                    $this->add_control('desc_hover_color', [
                        'label'     => esc_html__( 'Description Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                             '{{WRAPPER}} .mk-services-slider-item:hover .mk-services-slider-desc,
                             {{WRAPPER}} .mk-services-slider-item:hover .mk-services-slider-desc a' => 'color: {{VALUE}}',
                        ],
                    ]);

                    $this->add_control('counter_hover_color', [
                        'label'     => esc_html__( 'Counter Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                             '{{WRAPPER}} .mk-services-slider-item:hover .mk-services-slider-counter' => 'color: {{VALUE}}',
                        ],
                    ]);

                    $this->add_control('bg_hover_color', [
                        'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                             '{{WRAPPER}} .mk-services-slider .mk-services-slider-item:hover' => 'background-color: {{VALUE}}',
                        ],
                    ]);

                $this->end_controls_tab();
             $this->end_controls_tabs();


        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_image_style', 'Image', true);

        $this->add_responsive_control('image_width',[
            'label'       => esc_html__( 'Image Width', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::SLIDER,
            'size_units'  => [ 'px','%' ],
            'range'       => ['px' => ['min' => 1, 'max' => 1000, ] ],
            'selectors'   => [
                '{{WRAPPER}} .mk-services-slider-image img' => 'width:{{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('image_border_radius', [
            'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'selectors' => [
                '{{WRAPPER}} .mk-services-slider .mk-services-slider-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
            'name'                  => 'slider_image_size',
            'label'                 => esc_html__( 'Background Image Size', 'studio-fifty-core' ),
            'default'               => 'full',
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'arrow_style', 'Arrow Navigation', true );

            $this->add_control('arrow_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                     '{{WRAPPER}} .mk-services-slider-holder .mk-slider-pn' => 'fill: {{VALUE}}; border-color: {{VALUE}}; color: {{VALUE}}',
                ],
            ]);

            $this->add_responsive_control('arrow_horizontal_offset',[
                'label'       => esc_html__( 'Horizontal Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => -1000, 'max' => 1000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-services-slider-holder .swiper-button-next' => 'right:{{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .mk-services-slider-holder .swiper-button-prev' => 'left:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'dots_style', 'Dots Navigation', true );

            $this->add_control('nav_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-services-slider-holder .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .mk-services-slider-holder .swiper-pagination-bullet:before' => 'background-color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('nav_horizontal_offset',[
                'label'       => esc_html__( 'Vertical Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => -500, 'max' => 500, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-services-slider-holder .swiper-pagination.swiper-pagination-bullets.swiper-pagination-horizontal' => 'bottom:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings', true);
            mk_elem_hide_ctrl($this, 'arrows_responsive_hide', 'Hide Arrows Navigation At', 'mobile');
            mk_elem_hide_ctrl($this, 'dots_responsive_hide', 'Hide Dot Navigation At', 'mobile');
            mk_elem_hide_ctrl($this, 'title_responsive_hide', 'Hide Title Navigation At', 'none');
            mk_elem_hide_ctrl($this, 'desc_responsive_hide', 'Hide Desc Navigation At', 'none');
            mk_elem_hide_ctrl($this, 'arrow_button_responsive_hide', 'Hide Arrow Button At', 'mobile');
        $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();

        $getUniqueID = $this->get_id();

        $extra_options = array(
            'unique' => $getUniqueID,
            'data_id' => $getUniqueID,
            'outsideNavigation' => 'yes',
            'outsidePagination' => 'yes'
        );

        $this->add_render_attribute( [
            'slider-attrs'  => [
                'class'          => [ 'mk-services-slider','swm-swiper-container' ],
                'data-options'  => mk_swiper_slider_options($settings,$extra_options),
                'id'             => 'swiper-' .$this->get_id()
            ]
        ] );

        $slideHTML = '';

        $i = 1;

        foreach ( $settings['slider_items'] as $index => $item ) :

            $link_start = $link_end = $title = $desc = $counter = $imageTagHtml = '';

            // link
            if ( ! empty( $item['link']['url'] ) ) {
                $link_key = 'link_' . $i;
                $this->add_link_attributes( $link_key, $item['link'] );

                $link_start .= '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
                $link_end .= '</a>';
            }

            // image
            if (  $settings['slider_image_size_size'] == 'custom' ) {
                $imageGetTagHtml = '<img '.mk_custom_image_size_html($this, $settings, $item['service_image'], $item['service_image']['id'], 'slider_image_size', 'slider_img-'.$i).' />';
            } else {
                $imageGetTagHtml = wp_get_attachment_image( $item['service_image']['id'], $settings['slider_image_size_size']);
            }
            $imageTagHtml .= '<div class="mk-services-slider-image">' . $link_start . $imageGetTagHtml . $link_end . '</div>';

            if ( ! empty( $item['title_text'] ) ) {
                $title .= '<div class="mk-services-slider-title swm-hide-'. $settings['title_responsive_hide']  . '">' . $link_start . $item['title_text'] . $link_end . '</div>';
            }

            if ( ! empty( $item['desc'] ) ) {
                $desc .= '<div class="mk-services-slider-desc swm-hide-'. $settings['desc_responsive_hide']  . '">' . $link_start . $item['desc'] . $link_end . '</div>';
            }

            if ( ! empty( $item['counter_text'] ) ) {
                $counter .= '<div class="mk-services-slider-counter">' . $item['counter_text'] . '</div>';
            }

            $slideHTML .= '<div class="mk-services-slider-item swiper-slide">
                                <div class="mk-services-slider-content">' . $counter . '<div>' . $imageTagHtml . $title . $desc . '</div></div>
                            </div>';

            $i++;
        endforeach;

        echo '<div class="mk-services-slider-holder">
                    <div ' . $this->get_render_attribute_string( 'slider-attrs' ) . '>
                        <div class="swiper-wrapper">' . $slideHTML . '</div>
                    </div>
                    ' . mk_theme_slider_navigation($settings['arrows'], $settings['dots'], $getUniqueID, $settings['arrows_responsive_hide'], $settings['dots_responsive_hide']) . '
            </div>';

    }

}