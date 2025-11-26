<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Basic_Slider extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_basic_slider'; }
    public function get_title()          { return esc_html__( 'Basic Slider', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-slider-push'; }
    public function get_categories()     { return ['mk-sliders-elements']; }
    public function get_keywords()       { return ['theme','slider','slide show','basic','full screen','showcase']; }
    public function get_style_depends()  { return ['swiper','mk-core-main']; }
    public function get_script_depends() { return ['swiper','mk-widgets']; }

    protected function register_controls() {

        mk_elem_start_ctrl($this, 'slider_items_heading', 'Slider Items');

            $repeater = new \Elementor\Repeater();

            $repeater->add_control('title_text', [
                'label'       => esc_html__( 'Title', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('Bringing Life Into Focus','studio-fifty-core')
            ]);

            $repeater->add_control('link', [
                'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
            ]);

            $repeater->add_control('bg_image', [
                'label'     => esc_html__( 'Background Image', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::MEDIA,
            ]);

            $repeater->add_control('icon_image', [
                'label'     => esc_html__( 'Icon Image', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::MEDIA,
            ]);

            $repeater->add_responsive_control('icon_image_hor_offset_repeat',[
                'label'       => esc_html__( 'Icon Image Horizontal Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => -300, 'max' => 300, ] ],
                'selectors'   => [
                        '{{WRAPPER}} .mk-basic-slider {{CURRENT_ITEM}}.mk-swiper-item .mk-bs-icon' => 'right:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $repeater->add_responsive_control('icon_image_ver_offset_repeat',[
                'label'       => esc_html__( 'Icon Image Vertical Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => -300, 'max' => 300, ] ],
                'selectors'   => [
                        '{{WRAPPER}} .mk-basic-slider {{CURRENT_ITEM}}.mk-swiper-item .mk-bs-icon' => 'top:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $repeater->add_responsive_control('icon_image_width_repeat',[
                'label'       => esc_html__( 'Icon Image Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'selectors'   => [
                        '{{WRAPPER}} .mk-basic-slider {{CURRENT_ITEM}}.mk-swiper-item .mk-bs-icon' => 'width:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $repeater->add_control('icon_animation_repeat', [
                    'label'   => esc_html__( 'Icon Animation', 'studio-fifty-core' ),
                    'type'    => \Elementor\Controls_Manager::SELECT,
                    'default' => 'none',
                    'separator' => 'before',
                    'options' => [
                        'none'       => esc_html__( 'None', 'studio-fifty-core' ),
                        'hang'       => esc_html__( 'Hang', 'studio-fifty-core' ),
                        'pulse'      => esc_html__( 'Pulse', 'studio-fifty-core' ),
                        'scale'      => esc_html__( 'Scale', 'studio-fifty-core' ),
                        'swing1'     => esc_html__( 'Swing 1', 'studio-fifty-core' ),
                        'swing2'     => esc_html__( 'Swing 2', 'studio-fifty-core' ),
                        'spin2'      => esc_html__( 'Spin - Fast', 'studio-fifty-core' ),
                        'spin2-slow' => esc_html__( 'Spin - Slow', 'studio-fifty-core' ),
                        'spin'       => esc_html__( 'Spin - Alternate', 'studio-fifty-core' ),
                        'wave'       => esc_html__( 'Wave', 'studio-fifty-core' ),
                        'tilt'       => esc_html__( 'Tilt', 'studio-fifty-core' ),
                        'bounce'     => esc_html__( 'Bounce', 'studio-fifty-core' ),
                        'wiggle'     => esc_html__( 'Wiggle', 'studio-fifty-core' ),
                        'shake'      => esc_html__( 'Shake', 'studio-fifty-core' ),

                    ],
                ]
            );

            $repeater->add_control('video_slide_on',[
                'label' => esc_html__( 'Video Slide', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'separator'   => 'before',
            ]);

            $repeater->add_control('mp4_video_url', [
                'label'       => esc_html__( 'MP4 File URL', 'studio-fifty-core' ),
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
                    ['title_text' => "Bringing Life Into Focus", 'link' =>  ['url' => '#'] ],
                ],
                'title_field' => '{{{ title_text }}}',
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_items_settings', 'Slider Settings');

        $this->add_responsive_control('sliderheight',[
            'label'       => esc_html__( 'Slider Height', 'studio-fifty-core' ),
            'type'        => \Elementor\Controls_Manager::SLIDER,
            'size_units'  => [ 'px', 'em', 'vh' ],
            'default'     => ['unit' => 'vh', 'size' => 80, ],
            'range'       => ['px' => ['min' => 0, 'max' => 1000, ] ],
            'selectors'   => [
                '{{WRAPPER}} .mk-basic-slider' => 'height:{{SIZE}}{{UNIT}};',
            ],
        ]);

        mk_slider_controls( $this );

        $this->add_control('slideAnimation', [
            'label'        => esc_html__( 'Effect', 'studio-fifty-core' ),
            'type'         => \Elementor\Controls_Manager::SELECT,
            'default'      => 'slide',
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

        $this->add_control('drag_icon_on',[
            'label'   => esc_html__( 'Hover Drag Icon', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'no',
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'title_style', 'Title', true);

            $this->add_responsive_control('title_max_width',[
                'label'       => esc_html__( 'Max Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 2000, ] ],
                'selectors'   => [
                        '{{WRAPPER}} .mk-basic-slider .mk-bs-title' => 'width:{{SIZE}}{{UNIT}}; max-width:100%;',
                ],
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .mk-basic-slider .mk-bs-title,
                {{WRAPPER}} .mk-basic-slider .mk-bs-title a',
            ]);

            $this->add_control( 'title_tag', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Title HTML Tag', 'studio-fifty-core' ),
                'options'    => mk_arrays('title_tag'),
                'default' => 'h4',
                'selectors' => [
                    '{{WRAPPER}} {{VALUE}}.mk-bs-title' => 'margin:0;',
                ],
            ]);

            $this->add_control('title_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-bs-title a,
                     {{WRAPPER}} .mk-bs-title' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('title_hover_color', [
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-bs-title:hover a,
                     {{WRAPPER}} .mk-bs-title:hover' => 'color: {{VALUE}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_image_style', 'Background Image', true);

            $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
                'name'                  => 'image',
                'label'                 => esc_html__( 'Background Image Size', 'studio-fifty-core' ),
                'default'               => 'full',
            ]);

            $this->add_control('slide_img_animation', [
                'label'        => esc_html__( 'Animation', 'studio-fifty-core' ),
                'type'         => \Elementor\Controls_Manager::SELECT,
                'prefix_class' => 'mk-bs-img-',
                'default' => 'none',
                'condition' => [ 'slideAnimation' => 'slide','parallax!' => 'yes' ],
                'options' => [  'none'       => esc_html__( 'None', 'studio-fifty-core' ),
                                'zoom-in'    => esc_html__( 'Zoom In', 'studio-fifty-core' ),
                                'zoom-out-1' => esc_html__( 'Zoom Out - Style 1', 'studio-fifty-core' ),
                                'zoom-out-2' => esc_html__( 'Zoom Out - Style 2', 'studio-fifty-core' ),
                             ]
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'icon_image_style', 'Icon Image', true);

            $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
                'name'    => 'icon_image_size',
                'label'   => esc_html__( 'Icon Image Size', 'studio-fifty-core' ),
                'default' => 'full',
            ]);

            $this->add_responsive_control('icon_image_hor_offset',[
                'label'       => esc_html__( 'Icon Image Horizontal Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => -300, 'max' => 300, ] ],
                'selectors'   => [
                        '{{WRAPPER}} .mk-basic-slider .mk-bs-icon' => 'right:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('icon_image_ver_offset',[
                'label'       => esc_html__( 'Icon Image Vertical Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => -300, 'max' => 300, ] ],
                'selectors'   => [
                        '{{WRAPPER}} .mk-basic-slider .mk-bs-icon' => 'top:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('icon_image_width',[
                'label'       => esc_html__( 'Icon Image Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'selectors'   => [
                        '{{WRAPPER}} .mk-basic-slider .mk-swiper-item .mk-bs-icon' => 'width:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_nav_style', 'Navigation', true );

            $this->add_control('nav_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#000000',
                'selectors' => [
                    '{{WRAPPER}} .mk-basic-slider .swiper-pagination-bullets .swiper-pagination-bullet,
                    {{WRAPPER}} .mk-basic-slider .swiper-pagination-bullet.swiper-pagination-bullet-active:before' => 'border-color:{{VALUE}};',
                    '{{WRAPPER}} .mk-basic-slider .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'background:{{VALUE}};',
                    '{{WRAPPER}} .mk-basic-slider .mk-slider-pn' => 'fill: {{VALUE}}; color:{{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('nav_horizontal_space',[
                'label'       => esc_html__( 'Horizontal Spacing', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 300, ] ],
                'selectors'   => [
                        '{{WRAPPER}} .mk-basic-slider .mk-bs-navigation' => 'padding:0 {{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('nav_vertical_space',[
                'label'       => esc_html__( 'Vertical Spacing', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 300, ] ],
                'selectors'   => [
                        '{{WRAPPER}} .mk-basic-slider .mk-bs-navigation' => 'height:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_control('next_text', [
                'label'       => esc_html__( 'Next Text', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'NEXT'
            ]);

            $this->add_control('prev_text', [
                'label'       => esc_html__( 'Prev Text', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'PREV'
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'nextprev_typography',
                'selector' => '{{WRAPPER}} .mk-basic-slider .mk-slider-pn',
            ]);

            $this->add_responsive_control('arrow_icon_size',[
                'label'       => esc_html__( 'Arrow Size', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'selectors'   => [
                        '{{WRAPPER}} .mk-basic-slider .mk-slider-pn svg' => 'font-size:{{SIZE}}{{UNIT}};',
                ],
            ]);


        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings', true);
            mk_elem_hide_ctrl($this, 'title_responsive_hide', 'Hide Title At', 'none' );
            mk_elem_hide_ctrl($this, 'icon_image_responsive_hide', 'Hide Icon Image At', 'tablet' );
            mk_elem_hide_ctrl($this, 'dot_nav_responsive_hide', 'Hide Dot Navigation At', 'tablet');
            mk_elem_hide_ctrl($this, 'arrow_nav_responsive_hide', 'Hide Arrow Navigation At', 'mobile');
        $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();

        $getUniqueID = $this->get_id();

        $extra_options = array(
            'unique'            => $getUniqueID,
            'data_id'           => $getUniqueID,
            'outsideNavigation' => 'yes',
            'outsidePagination' => 'yes'
        );

        $slideHTML = $parallax_data = '';

        $slider_classes = [ 'mk-basic-slider','swm-swiper-container','swm-ts-horizontal-' . $settings['dots'], 'swm-bs-effect-' . $settings['slideAnimation'] ];
        $slider_classes[] .= ( 'yes' === $settings['drag_icon_on'] ) ? ' mk--drag-cursor' : '';
        $slider_classes[] .= ( 'yes' === $settings['parallax'] ) ? ' mk-col-num--1' : '';

        if ('yes' === $settings['parallax'] && 'slide' === $settings['slideAnimation']) {
            $parallax_data = ' data-swiper-parallax-x="50%"';
        }

        $this->add_render_attribute([
            'slider-attrs'  => [
                'class'        => $slider_classes,
                'data-options' => mk_swiper_slider_options($settings,$extra_options),
                'id'           => 'swiper-' .$this->get_id()
            ]
        ]);

        $i = 1;

        foreach ( $settings['slider_items'] as $index => $item ) :

            $imgUrl = $category = $bg_image = $link_start = $link_end = $title = $video = $mp4Video = $webmVideo = '';

            // video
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

            // link
            if ( ! empty( $item['link']['url'] ) ) {

                $link_key = 'link_' . $i;

                if (!empty($item['link']['url'])) {
                   $this->add_link_attributes( $link_key, $item['link'] );
                }

                $link_start .= '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
                $link_end .= '</a>';
            }

            // image
            $imgUrl .= \Elementor\Group_Control_Image_Size::get_attachment_image_src( $item['bg_image']['id'], 'image', $settings );

            if ('' != $imgUrl) {
                $bg_image .= '<div class="mk-bs-img"' . $parallax_data . ' style="background-image:url(' . $imgUrl . ');">' . $link_start . $link_end . '</div>';
            }

            if (  $settings['icon_image_size_size'] == 'custom' ) {

                $iconUrl = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $item['icon_image']['id'], 'icon_image_size', $settings );
                $iconImg_alt = get_post_meta( $item['icon_image']['id'], '_wp_attachment_image_alt', true);

                if ('' != $iconUrl) {
                    $iconImageHtml = '<div class="mk-bs-icon mk-bs-icon-animation-' . $item['icon_animation_repeat'] . ' swm-hide-'. $settings['icon_image_responsive_hide'] .'"><img src="' . $iconUrl . '" alt="' . $iconImg_alt . '" loading="lazy" /></div>';
                }

            } else {
                $iconImageHtml = '<div class="mk-bs-icon mk-bs-icon-animation-' . $item['icon_animation_repeat'] . ' swm-hide-'. $settings['icon_image_responsive_hide'] .'">' . wp_get_attachment_image( $item['icon_image']['id'], $settings['icon_image_size_size'] ) . '</div>';
            }

            $titleTagSelector = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h4';

            // title
            if ( ! empty( $item['title_text'] ) ) {

                $titleText = $item['title_text'];

                $split_text = explode( ' ', $titleText );

                foreach ( $split_text as $key => $value ) {
                    $split_text[ $key ] = '<span class="mk-ac-word-holder">' . $value . '</span>';
                }

                $titleText = implode( ' ', $split_text );



                $title .= '<'.$titleTagSelector.' class="mk-bs-title swm-hide-'. $settings['title_responsive_hide'] .'">' . $link_start . $item['title_text'] . $link_end . $iconImageHtml . '</'.$titleTagSelector . '>';
            }

            $slideHTML .= '<div class="mk-swiper-item swiper-slide elementor-repeater-item-' . $item['_id'] .'">
                                <div class="slide-inner">
                                    ' . $bg_image . $video . '
                                </div>
                                <div class="mk-bs-content">' . $title . '</div>
                            </div>';

            $i++;
        endforeach;

        $navigation = $dotNav = $arrowsLeft = $arrowsRight = '';

        $nextText = ( $settings['next_text'] != '' ) ? $settings['next_text'] : '';
        $prevText = ( $settings['prev_text'] != '' ) ? $settings['prev_text'] : '';

        if ( $settings['dots'] == 'yes' ) {
            $dotNav .= '<div class="swiper-pagination swiper-pagination-' . $getUniqueID . ' swm-hide-'. $settings['dot_nav_responsive_hide'] . '"></div>';
        }

        if ( $settings['arrows'] == 'yes' ) {
            $arrowsLeft .= '<span class="mk-slider-prev mk-slider-pn swiper-button-prev-' . $getUniqueID . ' swm-hide-'. $settings['arrow_nav_responsive_hide'] . '">' . mk_get_svg_icon( 'arrow', 'swm-svg-bs-slider-arrow' ) . $prevText . '</span>';
            $arrowsRight .= '<span class="mk-slider-next mk-slider-pn swiper-button-next-' . $getUniqueID . ' swm-hide-'. $settings['arrow_nav_responsive_hide'] . '">' . mk_get_svg_icon( 'arrow', 'swm-svg-bs-slider-arrow' ) . $nextText . '</span>';
        }

        if ( $settings['dots'] == 'yes' || $settings['arrows'] == 'yes' ) {
            $navigation .= '<div class="mk-bs-navigation mk-bs-arrow-' . $settings['arrows'] . '">' . $arrowsLeft . $dotNav . $arrowsRight . '</div>';
        }

        echo '<div ' . $this->get_render_attribute_string( 'slider-attrs' ) . '>
                    <div class="swiper-wrapper">
                        ' . $slideHTML . '
                    </div>
                    ' . $navigation . '
            </div>';

    }

}