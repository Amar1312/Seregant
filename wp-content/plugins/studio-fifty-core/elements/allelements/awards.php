<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Awards extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_awards'; }
    public function get_title()          { return esc_html__( 'Awards', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-call-to-action'; }
    public function get_categories()     { return [ 'mk-general-elements' ]; }
    public function get_keywords()       { return [ 'mk', 'theme', 'awards', 'list','links' ]; }
    public function get_style_depends()  { return [ 'mk-core-main' ]; }
    public function get_script_depends() { return [ 'gsap', 'mk-widgets' ]; }

    protected function register_controls() {

        $this->start_controls_section('general_settings', [
            'label' => esc_html__( 'General', 'studio-fifty-core' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

            $repeater = new \Elementor\Repeater();

            $repeater->add_control('title_text', [
                'label'       => esc_html__( 'Title', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('digital infinity awards','studio-fifty-core')
            ]);

            $repeater->add_control('subtitle_text', [
                'label'       => esc_html__( 'Sub Title', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('best animation','studio-fifty-core')
            ]);

            $repeater->add_control('link', [
                'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
            ]);

            $repeater->add_control('set_active_item',[
                'label'   => esc_html__( 'Set Active Item', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
            ]);

            $repeater->add_control('list_image', [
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
                    ['title_text' => "Design Mastery",  'subtitle_text' => "/ 2024, Graphic Design", 'set_active_item' => 'yes',  'link' =>  ['url' => '#']],
                    ['title_text' => "Artistic Brilliance",  'subtitle_text' => "/ 2023, Photography", 'set_active_item' => 'no',  'link' =>  ['url' => '#']],
                    ['title_text' => "Capture Legend", 'subtitle_text' => "/ 2022, Creative Work", 'set_active_item' => 'no',  'link' =>  ['url' => '#']],
                    ['title_text' => "Studio Leaders", 'subtitle_text' => "/ 2020, Info Graphic", 'set_active_item' => 'no',  'link' =>  ['url' => '#']],
                    ['title_text' => "Visual Honors", 'subtitle_text' => "/ 2018, Website Design", 'set_active_item' => 'no',  'link' =>  ['url' => '#']],
                ],
                'title_field' => '{{{ title_text }}}',
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_items_style', 'Items', true);

            $this->add_responsive_control('item_bottom_spacing', [
                'label' => esc_html__( 'Space Between Items', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', '%' ],
                'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors' => [
                    '{{WRAPPER}} .mk-awards .mk-awards-items-list-holder' => 'gap: {{SIZE}}{{UNIT}};',
                ]
            ]);

            $this->add_responsive_control('item_left_margin', [
                'label' => esc_html__( 'Left Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', '%' ],
                'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors' => [
                    '{{WRAPPER}} .mk-awards .mk-awards-item' => 'margin-left: {{SIZE}}{{UNIT}};',
                ]
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_titles_style', 'Title', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'title_typography',
                'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-awards .mk-awards-item .mk-awards-title',
            ]);

            $this->add_control('title_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-awards .mk-awards-item .mk-awards-title' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('active_title_color', [
                'label'     => esc_html__( 'Active Title Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-awards .mk-awards-item.active-item .mk-awards-title,
                    {{WRAPPER}} .mk-awards .mk-awards-item .mk-awards-title:before' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('title_margin', [
                'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-awards .mk-awards-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);

            $this->add_control( 'title_tag', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Title HTML Tag', 'studio-fifty-core' ),
                'options'    => mk_arrays('title_tag'),
                'default' => 'h4',
                'selectors' => [
                    '{{WRAPPER}} {{VALUE}}.mk-awards-title' => 'margin:0;',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_subtitles_style', 'Sub Title', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'subtitle_typography',
                'label'    => esc_html__( 'Subtitle Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-awards-subtitle',
            ]);

            $this->add_control('subtitle_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-awards .mk-awards-item .mk-awards-subtitle' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('subtitle_active_color', [
                'label'     => esc_html__( 'Active Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-awards .mk-awards-item.active-item .mk-awards-subtitle' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('subtitle_margin', [
                'label' => esc_html__( 'Subtitle Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-awards .mk-awards-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                'label'       => esc_html__( 'Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', '%','vw'  ],
                'range'       => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-awards .mk-awards-image,
                    {{WRAPPER}} .mk-awards .mk-awards-images,
                    {{WRAPPER}} .mk-awards .mk-awards-media-image,
                    {{WRAPPER}} .mk-awards-image-mobile,
                    {{WRAPPER}} .mk-awards-media-image-mobile' => 'width:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('image_height',[
                'label'       => esc_html__( 'Height', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', '%','vh'  ],
                'range'       => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-awards .mk-awards-image,
                    {{WRAPPER}} .mk-awards .mk-awards-images,
                    {{WRAPPER}} .mk-awards .mk-awards-media-image,
                    {{WRAPPER}} .mk-awards-image-mobile,
                    {{WRAPPER}} .mk-awards-media-image-mobile' => 'height:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('image_left_margin', [
                'label' => esc_html__( 'Right Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', '%','vw' ],
                'range'       => ['px' => ['min' => 0, 'max' => 500, ] ],
                'selectors' => [
                    '{{WRAPPER}} .mk-awards .mk-awards-images,
                    {{WRAPPER}} .mk-awards-media-image-mobile' => 'right: {{SIZE}}{{UNIT}};',
                ]
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings', true);
            mk_elem_hide_ctrl($this, 'subtitle_responsive_hide', 'Hide Subtitle At', 'none' );
            mk_elem_hide_ctrl($this, 'image_responsive_hide', 'Hide Image At', 'none' );
        $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();
        $i = 1;

        $articles_list = $awardsImages = '';

        foreach ( $settings['list_items'] as $index => $item ) :

            $linkHTML = $titleSubtitle = $title = $subTitle = $link_start = $link_end = $morphImageHtml = $randomNum = $awardsImageMobile = '';

            // Image
            $imageAnimationLink = '<a href="#" class="mk-awards-media-image">';
            $imageAnimationLinkMobile = '<a href="#" class="mk-awards-media-image">';

            // Link
            if ( ! empty( $item['link']['url'] ) ) {

                $link_key = 'link_' . $i;

                $this->add_link_attributes( $link_key, $item['link'] );

                $imageAnimationLink = '<a ' . $this->get_render_attribute_string( $link_key ) . ' class="mk-awards-media-image">';
                $imageAnimationLinkMobile = '<a ' . $this->get_render_attribute_string( $link_key ) . ' class="mk-awards-media-image-mobile">';

                $this->add_render_attribute( $link_key, 'class', 'mk-awards-link' );

                $linkHTML = '<a ' . $this->get_render_attribute_string( $link_key ) . '></a>';
                $link_start .= '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
                $link_end .= '</a>';

            }

            // Image
            $pathId = 'mk-'.$i.'-'. rand(100,1000);
            $pathIdMobile = 'mk-'.$i.'-'. rand(1000,10000);

            $morphHolder = '<div class="mk-awards-svg-morph-holder">
                                <svg class="mk-awards-svg--clip-morph-shape" xmlns="http://www.w3.org/2000/svg" width="1000" height="1000" viewBox="0 0 1000 1000">
                                    <clipPath id="' . $pathId . '" clipPathUnits="objectBoundingBox" style="transform: scale(0.001, 0.001);">
                                        <path d></path>
                                    </clipPath>
                                </svg>
                            </div>';

            $morphHolderMobile = '<div class="mk-awards-svg-morph-holder">
                                <svg class="mk-awards-svg--clip-morph-shape" xmlns="http://www.w3.org/2000/svg" width="1000" height="1000" viewBox="0 0 1000 1000">
                                    <clipPath id="' . $pathIdMobile . '" clipPathUnits="objectBoundingBox" style="transform: scale(0.001, 0.001);">
                                        <path d></path>
                                    </clipPath>
                                </svg>
                            </div>';

            $morphImageUrl = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $item['list_image']['id'], 'image', $settings );
            $morphImageAlt = get_post_meta( $item['list_image']['id'], '_wp_attachment_image_alt', true);

            if ('' != $morphImageUrl) {
                $morphImageHtml = '<img decoding="async" src="' . $morphImageUrl . '" alt="' . $morphImageAlt . '" loading="lazy" style="clip-path:url(#' . $pathId . ');" />';
                $morphImageHtmlMobile = '<img decoding="async" src="' . $morphImageUrl . '" alt="' . $morphImageAlt . '" loading="lazy" style="clip-path:url(#' . $pathIdMobile . ');" />';
            }

            $tabNo = ( $i < 10 ) ? '0' . $i : $i;

            if ( ! empty( $item['title_text'] ) ) {

                $titleTagSelector = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h4';
                $title .= '<'.$titleTagSelector.' class="mk-awards-title swm-anim">' . $item['title_text'] . '</'.$titleTagSelector . '>';
            }

            $subTitle .= ( ! empty( $item['subtitle_text'] ) ) ? '<span class="mk-awards-subtitle swm-anim swm-hide-'. $settings['subtitle_responsive_hide'] .'">' . $item['subtitle_text'] . '</span>' : '';

            $active_item = ('yes' == $item['set_active_item']) ? ' active-item' : '';

            if ('' != $morphImageUrl) {
                $awardsImages .= '<div id="tab-'.$i.'" class="swm-hide-'. $settings['image_responsive_hide'] .' mk-awards-image'.$active_item.'">' . $morphHolder . $imageAnimationLink . $morphImageHtml . '</a></div>';
                $awardsImageMobile .= '<div class="swm-hide-'. $settings['image_responsive_hide'] .' mk-awards-image-mobile'.$active_item.'">' . $morphHolderMobile . $imageAnimationLinkMobile . $morphImageHtmlMobile . '</a></div>';
            }

            // List Text
            $articles_list .= '<article class="mk-awards-item swm-anim' . $active_item . '" data-index="tab-'.$i.'">
                                    ' . $linkHTML . $awardsImageMobile. '
                                    <div class="mk-awards-content swm-anim">
                                        <div class="mk-awards-titleSubtitle">
                                            ' . $title . $subTitle . '
                                        </div>
                                    </div>
                                </article>';
            $i++;
        endforeach;

        echo '<div class="mk-awards-container">
                <div class="mk-awards">

                    <div class="mk-awards-items">
                        <div class="mk-awards-items-list">
                            <div class="mk-awards-items-list-holder">
                            ' . $articles_list . '
                            </div>
                        </div>
                    </div>

                    <div class="mk-awards-images swm-hide-'. $settings['image_responsive_hide'] .'">
                        <div class="mk-awards-images-holder">
                            ' . $awardsImages . '
                        </div>
                    </div>

                </div>
            </div>';

    }

}