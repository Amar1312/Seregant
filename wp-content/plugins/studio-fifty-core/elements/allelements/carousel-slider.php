<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Carousel_Slider extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_carousel_slider'; }
    public function get_title()          { return esc_html__( 'Carousel Slider', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-slider-push'; }
    public function get_categories()     { return [ 'mk-sliders-elements' ]; }
    public function get_keywords()       { return [ 'theme','slider','slide show' ]; }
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
                'default'     => esc_html__('Title','studio-fifty-core')
            ]);

            $repeater->add_control('subtitle_text', [
                'label'       => esc_html__( 'Sub Title', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('Subtitle','studio-fifty-core')
            ]);

            $repeater->add_control('bg_image', [
                'label'     => esc_html__( 'Background Image', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::MEDIA,
            ]);

            $repeater->add_control('link', [
                'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
            ]);

            $repeater->add_control('video_slide_on',[
                'label'   => esc_html__( 'Video Slide', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
            ]);

            $repeater->add_control('mp4_video_url', [
                'label'       => esc_html__( 'MP4 - Video URL', 'studio-fifty-core' ),
                'label_block' => true,
                'condition'   => ['video_slide_on' => 'yes'],
                'type'        => \Elementor\Controls_Manager::TEXT,
            ]);

            $repeater->add_control('webm_video_url', [
                'label'       => esc_html__( 'WebM File URL', 'studio-fifty-core' ),
                'label_block' => true,
                'condition'   => ['video_slide_on' => 'yes'],
                'type'        => \Elementor\Controls_Manager::TEXT,
            ]);

            $this->add_control('slider_items', [
                'label' => esc_html__( 'Slider Items', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['title_text' => "Title", 'subtitle_text' => "Sub Title", 'link' => '#' ],
                    ['title_text' => "Title", 'subtitle_text' => "Sub Title", 'link' => '#' ],
                    ['title_text' => "Title", 'subtitle_text' => "Sub Title", 'link' => '#' ],
                ],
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

        $this->add_responsive_control('sliderheight',[
            'label'       => esc_html__( 'Slider Height', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::SLIDER,
            'size_units'  => [ 'px', 'em', 'vh' ],
            'default'     => ['unit' => 'vh', 'size' => 50, ],
            'range'       => ['px' => ['min' => 0, 'max' => 1000, ] ],
            'separator'  => 'after',
            'selectors'   => [
                '{{WRAPPER}} .mk-carousel-slider-holder' => 'height:{{SIZE}}{{UNIT}};',
            ],
        ]);

        mk_slider_controls( $this );
        mk_slider_controls_columns( $this );

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_slider_style', 'Slider Holder', true);

            $this->add_control('slider_background', [
                'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-carousel-slider' => 'background: {{VALUE}};',
                ],
            ]);

            $this->add_control('slider_overlay', [
                'label'     => esc_html__( 'Overlay Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-carousel-slider-overlay' => 'background: {{VALUE}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'arrow_style', 'Arrow Navigation', true );

            $this->add_control('arrow_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                     '{{WRAPPER}} .mk-carousel-slider-holder .mk-slider-pn' => 'fill: {{VALUE}}; border-color: {{VALUE}}; color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('arrow_horizontal_offset',[
                'label'       => esc_html__( 'Horizontal Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => -1000, 'max' => 1000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-carousel-slider-holder .swiper-button-next' => 'right:{{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .mk-carousel-slider-holder .swiper-button-prev' => 'left:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'dots_style', 'Dots Navigation', true );

            $this->add_control('nav_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-carousel-slider-holder .swiper-pagination-bullets .swiper-pagination-bullet,
                    {{WRAPPER}} .mk-carousel-slider-holder .swiper-pagination-bullets .swiper-pagination-bullet-active:before' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .mk-carousel-slider-holder .swiper-pagination-bullets .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
                ],
            ]);


            $this->add_responsive_control('nav_horizontal_offset',[
                'label'       => esc_html__( 'Vertical Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => -500, 'max' => 500, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-carousel-slider-holder :where(.swiper-container-horizontal)~.swiper-pagination-bullets' => 'bottom:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();


        mk_elem_start_ctrl($this, 'section_image_style', 'Image', true);

        $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
            'name'                  => 'slider_image_size',
            'label'                 => esc_html__( 'Background Image Size', 'studio-fifty-core' ),
            'default'               => 'full',
        ]);

        $this->add_responsive_control('image_border_radius', [
            'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'selectors' => [
                '{{WRAPPER}} .mk-swiper-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_content_style', 'Content Section', true);

            $this->add_control('content_location', [
                'label'        => esc_html__( 'Content Location', 'studio-fifty-core' ),
                'type'         => \Elementor\Controls_Manager::SELECT,
                'default'      => 'center',
                'prefix_class' => 'mk-carousel-slider-content-',
                'options' => [  'top' => esc_html__( 'Top', 'studio-fifty-core' ),
                                'center' => esc_html__( 'Center', 'studio-fifty-core' ),
                                'bottom' => esc_html__( 'Bottom', 'studio-fifty-core' ),
                             ]
            ]);

            $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
                'name'        => 'content_border',
                'label'       => esc_html__( 'Border', 'studio-fifty-core' ),
                'selector'    => '{{WRAPPER}} .mk-carousel-slider-content',
            ]);

            $this->add_responsive_control('content_border_radius', [
                'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-carousel-slider-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('content_padding', [
                    'label' => esc_html__( 'Padding', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .mk-carousel-slider-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_responsive_control('content_margin', [
                    'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .mk-carousel-slider-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_control('content_background', [
                'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-carousel-slider-content' => 'background-color: {{VALUE}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'title_style', 'Title', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .mk-carousel-slider-title',
            ]);

            $this->add_control( 'title_tag', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Title HTML Tag', 'studio-fifty-core' ),
                'options'    => mk_arrays('title_tag'),
                'default' => 'h4',
                'selectors' => [
                    '{{WRAPPER}} {{VALUE}}.mk-carousel-slider-title' => 'margin:0;',
                ],
            ]);

            $this->add_control('title_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-carousel-slider-title a,{{WRAPPER}} .mk-carousel-slider-title' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('title_hover_color', [
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-carousel-slider-title:hover a,{{WRAPPER}} .mk-carousel-slider-title:hover' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('title_margin', [
                    'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'selectors' => [
                        '{{WRAPPER}} .mk-carousel-slider-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'subtitle_style', 'Sub Title', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'subtitle_typography',
                'selector' => '{{WRAPPER}} .mk-carousel-slider-subtitle',
            ]);

            $this->add_control('subtitle_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-carousel-slider-subtitle' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('subtitle_margin', [
                    'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'selectors' => [
                        '{{WRAPPER}} .mk-carousel-slider-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings', true);
            mk_elem_hide_ctrl($this, 'title_responsive_hide', 'Hide Title At', 'none' );
            mk_elem_hide_ctrl($this, 'subtitle_responsive_hide', 'Hide Subtitle At', 'none' );
            mk_elem_hide_ctrl($this, 'arrows_responsive_hide', 'Hide Arrows Navigation At', 'mobile' );
            mk_elem_hide_ctrl($this, 'dots_responsive_hide', 'Hide Dot Navigation At', 'mobile' );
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
                'class'          => [ 'mk-carousel-slider','swm-swiper-container' ],
                'data-options'  => mk_swiper_slider_options($settings,$extra_options),
                'id'             => 'swiper-' .$this->get_id()
            ]
        ] );

        $sliderNavigation = $slideHTML = '';
        $i = 1;

        foreach ( $settings['slider_items'] as $index => $item ) :

            $bg_image = $link_start = $link_end = $title = $video = '';

            if ( ! empty( $item['link']['url'] ) ) {
                $link_key = 'link_' . $i;

                $this->add_link_attributes( $link_key, $item['link'] );

                $link_start = '<a ' . $this->get_render_attribute_string( $link_key ) . '">';
            }

            if ( ! empty( $item['title_text'] ) ) {

                $titleTagSelector = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h4';

                $title = '<'.$titleTagSelector.' class="mk-carousel-slider-title swm-hide-'. $settings['title_responsive_hide'] .'">' . $link_start . $item['title_text'] . $link_end . '</'.$titleTagSelector . '>';
            }

            $subtitle = ( ! empty( $item['subtitle_text'] ) ) ? '<div class="mk-carousel-slider-subtitle swm-hide-'. $settings['subtitle_responsive_hide'] .'">' . $item['subtitle_text'] . '</div>' : '';

            if (  $settings['slider_image_size_size'] == 'custom' ) {
                $imageTagHtml = '<img '.mk_custom_image_size_html($this, $settings, $item['bg_image'], $item['bg_image']['id'], 'slider_image_size', 'slider_img-'.$i).' />';
            } else {
                $imageTagHtml = wp_get_attachment_image( $item['bg_image']['id'], $settings['slider_image_size_size']);
            }
            $bg_image .= '<div class="mk-carousel-slider-img-holder"><div class="mk-carousel-slider-img">'.$imageTagHtml.'</div></div>';

            if ( 'yes' == $item['video_slide_on'] ) {
                $video .= '<video muted autoplay loop playsinline>';

                if ( !empty($item['mp4_video_url']) ) {
                    $video .= '<source src="'.$item['mp4_video_url'].'" type="video/mp4">';
                }

                if ( !empty($item['webm_video_url']) ) {
                    $video .= '<source src="'.$item['webm_video_url'].'" type="video/webm">';
                }

                $video .= '</video>';
            }
            $slideHTML .= '<div class="mk-swiper-item swiper-slide">
                    <div class="mk-carousel-slider-overlay"></div>
                        ' . $bg_image . $video . '
                        <div class="mk-carousel-slider-content-wrap">
                            <div class="mk-carousel-slider-content">
                            ' . $title . $subtitle . '
                            </div>
                        </div>
                </div>';

            $i++;
        endforeach;

        echo '<div class="mk-carousel-slider-holder">
                    <div ' . $this->get_render_attribute_string( 'slider-attrs' ) . '>
                        <div class="swiper-wrapper">' . $slideHTML . '</div>
                    </div>
                    ' . mk_theme_slider_navigation($settings['arrows'], $settings['dots'], $getUniqueID, $settings['arrows_responsive_hide'], $settings['dots_responsive_hide']) . '
            </div>';

    }

}