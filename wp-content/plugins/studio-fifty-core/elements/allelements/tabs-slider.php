<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Tabs_Slider extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_tabs_slider'; }
    public function get_title()          { return esc_html__( 'Tabs Slider', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-slider-push'; }
    public function get_categories()     { return [ 'mk-sliders-elements' ]; }
    public function get_keywords()       { return [ 'theme','slider','slide show','tabs','thumbnail' ]; }
    public function get_style_depends()  { return [ 'swiper','mk-core-main']; }
    public function get_script_depends() { return [ 'mk-tweenmax','swiper','mk-widgets']; }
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

            $repeater->add_control('bg_image', [
                'label'       => esc_html__( 'Background Image', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::MEDIA,
                'default'     => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                 ],
            ]);

            $repeater->add_control('thumb_image', [
                'label'       => esc_html__( 'Thumbnail Image', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::MEDIA,
                'default'     => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                 ],
            ]);

            $repeater->add_control('link', [
                'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'default'  => [
                                'url'         => '#',
                                'is_external' => '',
                            ],
                'separator'   => 'before',
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
            ]);

            $repeater->add_control('video_slide_on',[
                'label' => esc_html__( 'Video Slide', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'no',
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
                    ['title_text' => 'Designed with You First' ],
                    ['title_text' => 'Bringing Life into Focus'],
                    ['title_text' => 'Innovation in Every Detail'],
                ],
                'title_field' => '{{{ title_text }}}',
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_items_settings', 'Slider Settings');

            $this->add_control('arrows',[
                'label'   => esc_html__( 'Arrow Navigation', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'no',
                'options' => array('yes' => 'Yes', 'no' => 'No', )
            ]);

            $this->add_control('slider_loop',[
                'label'   => esc_html__( 'Continuous Loop', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'yes',
                'options' => array('yes' => 'Yes', 'no' => 'No', )
            ]);

            $this->add_control('mousewheel',[
                'label'   => esc_html__( 'Mousewheel Control', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'no',
                'options' => array('yes' => 'Yes', 'no' => 'No', )
            ]);

            $this->add_control('slider_autoplay',[
                'label'   => esc_html__( 'Auto Play', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'yes',
                'options' => array('yes' => 'Yes', 'no' => 'No', )
            ]);

            $this->add_control('hover_pause',[
                'label'   => esc_html__( 'Pause on Hover', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'no',
                'options' => array('yes' => 'Yes', 'no' => 'No', ),
                'condition' => ['slider_autoplay' => 'yes']
            ]);

            $this->add_control('slideAnimation', [
                'label'        => esc_html__( 'Effect', 'studio-fifty-core' ),
                'type'         => \Elementor\Controls_Manager::SELECT,
                'default'      => 'fade',
                'options' => [  'fade' => esc_html__( 'Fade', 'studio-fifty-core' ),
                                'slide' => esc_html__( 'Slide', 'studio-fifty-core' ),
                             ]
            ]);

            $this->add_control('parallax',[
                'label'   => esc_html__( 'Parallax Effects', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => [ 'slideAnimation' => 'slide' ],
            ]);

            $this->add_control('slider_speed', [
                'label' => esc_html__( 'Delay', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 5000,
                'step' => 100,
                'min' => 100,
                'max' => 15000,
            ]);

            $this->add_control('slider_speed_animation', [
                'label' => esc_html__( 'Animation Speed', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 1000,
                'step' => 100,
                'min' => 100,
                'max' => 5000,
            ]);

            $this->add_control('cursor_on',[
                'label'   => esc_html__( 'Hover Cursor', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => [ 'slideAnimation' => 'fade' ],
                'description' => esc_html__( 'When you add a new slide or enable/disable the Cursor, click the "Apply" button to refresh the settings and clear the cookies.', 'orbius-core' ),
            ]);

            $this->add_control('cursor_text', [
                'label'       => esc_html__( 'Cursor Text', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('View Project * View Project *','studio-fifty-core'),
                'condition' => [ 'cursor_on' => 'yes','slideAnimation' => 'fade' ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_slider_style', 'Slider Holder', true);

            $this->add_responsive_control('slider_height',[
                'label'       => esc_html__( 'Height', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 2000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-tabs-slider' => 'height:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('slider_top_spacing',[
                'label'       => esc_html__( 'Top Margin', 'orbius-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 300, ] ],
                'description' => esc_html__( 'If the slider height is set in "vh", utilize top margin adjustment for full-screen display optimization.', 'orbius-core' ),
                'selectors'   => [
                    '{{WRAPPER}} .mk-tabs-slider' => 'height:calc(100vh - {{SIZE}}{{UNIT}});',
                ],
            ]);

            $this->add_responsive_control('icon_border_radius', [
                'label'      => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .mk-tabs-slider' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_image_style', 'Background Images', true);

            $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
                'name'    => 'image',
                'label'   => esc_html__( 'Background Image Size', 'studio-fifty-core' ),
                'default' => 'full',
            ]);

        $this->end_controls_section();


        mk_elem_start_ctrl($this, 'thumbnails_style', 'Thumbnails', true);

            $this->add_control('dots',[
                'label'   => esc_html__( 'Thambnails', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'yes',
                'options' => array('yes' => 'Yes', 'no' => 'No', )
            ]);

            $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
                'name'    => 'thumb_image_size',
                'label'   => esc_html__( 'Thumbnail Image Size', 'studio-fifty-core' ),
                'default' => 'full',
                'condition' => ['dots' => 'yes']
            ]);

            $this->add_control('thumbnail_bg', [
                'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-tabs-slider-holder .swiper-pagination,
                    {{WRAPPER}} .swiper-pagination-bullet .mk-tabs-slider-thumb-image span' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .mk-tabs-slider-holder .swiper-pagination:after,
                    {{WRAPPER}} .mk-tabs-slider-holder .swiper-pagination:before' => 'box-shadow: 0 20px 0 0 {{VALUE}};',
                    '{{WRAPPER}} .swiper-pagination-bullet.swiper-pagination-bullet-active .mk-tabs-slider-thumb-image span:after,
                    {{WRAPPER}} .swiper-pagination-bullet.swiper-pagination-bullet-active .mk-tabs-slider-thumb-image span:before' => 'box-shadow: 0 10px 0 0 {{VALUE}};'
                ],
            ]);

            $this->add_responsive_control('thumb_width',[
                'label'       => esc_html__( 'Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', '%' ],
                'range'       => ['px' => ['min' => 0, 'max' => 250, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-tabs-slider-holder .swiper-pagination-bullets .swiper-pagination-bullet' => 'width:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('thumb_height',[
                'label'       => esc_html__( 'Height', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', '%' ],
                'range'       => ['px' => ['min' => 0, 'max' => 250, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-tabs-slider-holder .swiper-pagination-bullets .swiper-pagination-bullet' => 'height:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('thumb_spacing',[
                'label'       => esc_html__( 'Spacing', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', '%' ],
                'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-tabs-slider-holder .swiper-pagination' => 'gap:{{SIZE}}{{UNIT}}; padding:{{SIZE}}{{UNIT}}; margin-right:-{{SIZE}}{{UNIT}}; margin-bottom:-{{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .mk-tabs-slider-holder .swiper-pagination:before' => 'right:{{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .mk-tabs-slider-holder .swiper-pagination:after' => 'bottom:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('thumb_border_radius', [
                'label'      => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .mk-tabs-slider-holder .swiper-pagination-bullets .swiper-pagination-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'title_style', 'Title', true);

            $this->add_responsive_control('content_width',[
                'label'       => esc_html__( 'Maximum Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em' ],
                'default'     => ['unit' => 'px', 'size' => 510, ],
                'range'       => ['px' => ['min' => 0, 'max' => 1920, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-tabs-slider-title' => 'max-width:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_control('box_alignment', [
                    'label'                 => esc_html__( 'Alignment', 'studio-fifty-core' ),
                    'type'                  => \Elementor\Controls_Manager::CHOOSE,
                    'options'   => mk_arrays('horizontal_alignment'),
                    'default'  => 'center',
                    'selectors'   => ['{{WRAPPER}} .mk-tabs-slider .mk-tabs-slider-content' => 'justify-content:{{VALUE}};'],
                ]
            );

            $this->add_control('text_align', [
                    'label'                 => esc_html__( 'Text Aligh', 'studio-fifty-core' ),
                    'type'                  => \Elementor\Controls_Manager::CHOOSE,
                    'options'               => [
                        'left'      => [
                            'title' => esc_html__( 'Left', 'studio-fifty-core' ),
                            'icon'  => 'eicon-text-align-left',
                        ],
                        'center'    => [
                            'title' => esc_html__( 'Center', 'studio-fifty-core' ),
                            'icon'  => 'eicon-text-align-center',
                        ],
                        'right'     => [
                            'title' => esc_html__( 'Right', 'studio-fifty-core' ),
                            'icon'  => 'eicon-text-align-right',
                        ],
                    ],
                    'default'  => 'center',
                    'selectors'   => [
                                        '{{WRAPPER}} .mk-tabs-slider .mk-tabs-slider-content' => 'text-align:{{VALUE}};',
                                    ],
                ]
            );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(),[
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .mk-tabs-slider-title',
            ]);

            $this->add_control( 'title_tag', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Title HTML Tag', 'studio-fifty-core' ),
                'options'    => mk_arrays('title_tag'),
                'default' => 'h4',
                'selectors' => [
                    '{{WRAPPER}} {{VALUE}}.mk-tabs-slider-title' => 'margin:0;',
                ],
            ]);

            $this->add_control('title_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-tabs-slider-title a,{{WRAPPER}} .mk-tabs-slider-title' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('title_hover_color', [
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-tabs-slider-title:hover a,{{WRAPPER}} .mk-tabs-slider-title:hover' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('title_margin', [
                    'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'selectors' => [
                        '{{WRAPPER}} .mk-tabs-slider-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_nav_style', 'Navigation', true, ['arrows' => 'yes'] );
            $this->add_control('nav_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#000000',
                'condition' => ['arrows' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-tabs-slider-holder .mk-slider-pn' => 'color:{{VALUE}}; border-color:{{VALUE}}; fill:{{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('nav_horizontal_space',[
                'label'       => esc_html__( 'Horizontal Spacing', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 300, ] ],
                'condition' => ['arrows' => 'yes'],
                'selectors'   => [
                        '{{WRAPPER}} .mk-tabs-slider-holder .mk-slider-pn.mk-slider-prev' => 'left:{{SIZE}}{{UNIT}};',
                        '{{WRAPPER}} .mk-tabs-slider-holder .mk-slider-pn.mk-slider-next' => 'right:{{SIZE}}{{UNIT}};',
                ],
            ]);
        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'cursor_style', 'Cursor', true, ['cursor_on' => 'yes','slideAnimation' => 'fade']);

            $this->add_responsive_control('cursor_circle_size',[
                'label'       => esc_html__( 'Circle Size', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 300, ] ],
                'condition' => [ 'cursor_on' => 'yes','slideAnimation' => 'fade' ],
                'selectors'   => [
                    '.mk-tabs-slider-cursor-{{ID}}' => 'width:{{SIZE}}{{UNIT}}; height:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('cursor_arrow_size',[
                'label'       => esc_html__( 'Arrow Size', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                'condition' => [ 'cursor_on' => 'yes','slideAnimation' => 'fade' ],
                'selectors'   => [
                    '.mk-tabs-slider-cursor-{{ID}} .mk-tabs-slider-cursor-icon svg' => 'font-size:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(),[
                'name'     => 'cursor_typography',
                'selector' => '.mk-tabs-slider-cursor-{{ID}} .mk-tabs-slider-cursor-text svg',
                'condition' => [ 'cursor_on' => 'yes','slideAnimation' => 'fade' ],
            ]);

            $this->add_control('cursor_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => [ 'cursor_on' => 'yes','slideAnimation' => 'fade' ],
                'selectors' => [
                    '.mk-tabs-slider-cursor-{{ID}}' => 'fill:{{VALUE}} !important; color:{{VALUE}} !important;',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings', true);
            mk_elem_hide_ctrl($this, 'title_responsive_hide', 'Hide Title At', 'none' );
            mk_elem_hide_ctrl($this, 'tab_image_responsive_hide', 'Hide Thumbs Images At', 'none' );
            mk_elem_hide_ctrl($this, 'arrow_nav_responsive_hide', 'Hide Arrow Navigation At', 'mobile');
        $this->end_controls_section();

    }

    protected function render() {

        $settings                    = $this->get_settings_for_display();
        $sliderContent               = '';
        $tabImage                    = array();
        $title_tag                   = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h4';

        $getUniqueID = $this->get_id();

        $extra_options = array(
            'unique'            => $getUniqueID,
            'data_id'           => $getUniqueID,
            'outsideNavigation' => 'yes',
            'outsidePagination' => 'yes'
        );

        $slideHTML = $parallax_data = '';

        if ('yes' === $settings['parallax'] && 'slide' === $settings['slideAnimation']) {
            $parallax_data = ' data-swiper-parallax-x="50%"';
        }

        $slider_classes = [ 'mk-tabs-slider','swm-swiper-container', 'swm-ts-effect-' . $settings['slideAnimation'] ];
        $slider_classes[] .= ( 'yes' === $settings['parallax'] ) ? ' mk-col-num--1' : '';
        $slider_classes[] .= ( 'yes' === $settings['cursor_on'] && 'fade' === $settings['slideAnimation'] ) ? ' mk-ts-curson-on' : '';

        $i = 1;

        foreach ( $settings['slider_items'] as $index => $item ) :

            $link_start = $link_end = $title = $video = $mp4Video = $webmVideo = $thumbImage = $imgUrl = $thumbImgUrl = $slide_image = $thumbImageURL = $cursorText = $svgHtml = $sliderLink = '';

            // Images
            $imageID = $item['bg_image']['id'];
            $thumbImageID = $item['thumb_image']['id'];

            if ( '' !== $imageID ) {
                $slideImageURL = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $imageID, 'image', $settings );
            }

            if ('' !== $slideImageURL) {
                $slide_image .= '<div class="mk-tabs-slider-img"' . $parallax_data . ' style="background-image:url(' . $slideImageURL . ');"></div>';
            }

            if ( '' !== $thumbImageID ) {
                $thumbImageURL .= \Elementor\Group_Control_Image_Size::get_attachment_image_src( $thumbImageID, 'thumb_image_size', $settings );
            }

            if ('' !== $thumbImageURL) {
                $tabImage[$i] = $thumbImageURL;
            } elseif ('' !== $slideImageURL) {
                $slideImageURL = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $imageID, 'thumb_image_size', $settings );
                $tabImage[$i] = $slideImageURL;
            }

            // link
            if ( ! empty( $item['link']['url'] ) ) {
                $link_key = 'link_' . $i;

                if (!empty($item['link']['url'])) {
                   $this->add_link_attributes( $link_key, $item['link'] );
                }

                $sliderLink = '<a class="mk-tabs-slider-item-link" ' . $this->get_render_attribute_string( $link_key ) . '></a>';

                $link_start .= '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
                $link_end .= '</a>';

            }

            if ( ! empty( $item['title_text'] ) ) {
                $title .= '<'.$title_tag.' class="mk-tabs-slider-title swm-hide-'. $settings['title_responsive_hide'] . '">' . $link_start . $item['title_text'] . $link_end . '</'.$title_tag . '>';
            }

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

            $sliderContent .= '<div class="mk-swiper-item swiper-slide">
                    <div class="slide-inner">
                        ' . $sliderLink . '
                        <div class="mk-tabs-slider-content">' . $title .'</div>
                        ' . $slide_image . $video . '
                    </div>
                </div>';

            $i++;
        endforeach;

        if ( $settings['cursor_on'] === 'yes' && $settings['cursor_text'] !== '' ) {
            $cursorText = $settings['cursor_text'];

            $svgHtml = '<div class="mk-tabs-slider-cursor-svg-html"><span class="mk-tabs-slider-cursor-icon">' . mk_get_svg_icon( 'arrow', 'swm-svg-bs-slider-arrow' ) . '</span><span class="mk-tabs-slider-cursor-text"><svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="100%" height="100%" viewBox="0 0 180 180" enable-background="new 0 0 180 180" xml:space="preserve">
                <defs><path id="circlePath" d="M 90, 90 m -60, 0 a 60,60 0 0,1 120,0 a 60,60 0 0,1 -120,0 "></path></defs>
                <circle cx="90" cy="90" r="75" fill="none"></circle>
                <g><use xlink:href="#circlePath" fill="none"></use><text><textPath xlink:href="#circlePath">' . $cursorText . '</textPath></text></g>
            </svg></span></div>';
        }

        $this->add_render_attribute([
            'slider-attrs' => [
                'class'           => $slider_classes,
                'data-options'    => mk_swiper_slider_options($settings,$extra_options),
                'data-tabimage'   => json_encode( $tabImage ),
                'data-cursorText' => $cursorText,
                'id'              => 'swiper-' .$this->get_id()
            ]
        ]);

        $arrowsLeft = $arrowsRight = '';

        if ( $settings['arrows'] == 'yes' ) {
            $arrowsLeft .= '<span class="mk-slider-prev mk-slider-pn swiper-button-prev-' . $getUniqueID . ' swm-hide-'. $settings['arrow_nav_responsive_hide'] . '">' . mk_get_svg_icon( 'arrow', 'swm-svg-bs-slider-arrow' ) . '</span>';
            $arrowsRight .= '<span class="mk-slider-next mk-slider-pn swiper-button-next-' . $getUniqueID . ' swm-hide-'. $settings['arrow_nav_responsive_hide'] . '">' . mk_get_svg_icon( 'arrow', 'swm-svg-bs-slider-arrow' ) . '</span>';
        }

        $navigation = ( $settings['dots'] == 'yes' ) ? '<div class="swiper-pagination swm-hide-'. $settings['tab_image_responsive_hide'] . ' swiper-pagination-' . $getUniqueID . '"></div>' : '' ;


        echo '<div class="mk-tabs-slider-holder">
                <div ' . $this->get_render_attribute_string( 'slider-attrs' ) . '>
                    <div class="swiper-wrapper">' . $sliderContent . '</div>
                </div>
                ' . $arrowsLeft . $arrowsRight . $navigation . $svgHtml . '
            </div>';

    }

}