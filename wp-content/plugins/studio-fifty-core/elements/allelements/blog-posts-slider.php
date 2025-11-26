<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Blog_Posts_Slider extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_blog_posts_slider'; }
    public function get_title()          { return esc_html__( 'Blog Posts Slider', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-slider-push'; }
    public function get_categories()     { return [ 'mk-sliders-elements' ]; }
    public function get_keywords()       { return [ 'theme','slider','blog','posts','news','articles' ]; }
    public function get_style_depends()  { return [ 'swiper','mk-core-main' ]; }
    public function get_script_depends() { return [ 'swiper','mk-widgets' ]; }
    public function is_reload_preview_required() { return true; }

    protected function register_controls() {

        mk_elem_start_ctrl($this, 'slider_items_settings', 'Slider Settings');

            mk_slider_controls( $this );

            $slides_per_view = range( 1, 5 );
            $slides_per_view = array_combine( $slides_per_view, $slides_per_view );

            $this->add_responsive_control('columns',[
                'type'           => \Elementor\Controls_Manager::NUMBER,
                'label'          => esc_html__( 'Slides Per View', 'studio-fifty-core' ),
                'options'        => $slides_per_view,
                'default'        => '3',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'step'           => 1,
                'min'            => 0,
                'max'            => 1000,
            ]);

            $this->add_control('space', [
                'label' => esc_html__( 'Slide Space', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 30,
                'step' => 1,
                'min' => 0,
                'max' => 1000,
            ]);

        $this->end_controls_section();

        $this->start_controls_section('post_query_section', [
            'label' => esc_html__( 'Query', 'gyan-elements' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

            $this->add_control('posts_per_page', [
                'label' => esc_html__( 'Number of Posts', 'gyan-elements' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => '6'
            ]);

            $this->add_control('orderby', [
                'label'   => esc_html__( 'Order by', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => mk_arrays('orderby')
            ]);

            $this->add_control('order', [
                'label'   => esc_html__( 'Order', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => mk_arrays('order')
            ]);

            $this->add_control('include_posts_cat',[
                'label'    => esc_html__( 'Include Categories', 'studio-fifty-core' ),
                'type'     => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options'  => mk_get_categories('category')
            ]);

            $this->add_control('exclude_posts_cat',[
                'label'    => esc_html__( 'Exclude Categories', 'studio-fifty-core' ),
                'type'     => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options'  => mk_get_categories('category')
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'post_metas', 'Post Metas');

            $this->add_control('show_metas',[
                'label'   => esc_html__( 'Show Meta Section', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]);

            $this->add_control('show_category',[
                'label'   => esc_html__( 'Show Category', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['show_metas' => 'yes']
            ]);

            $this->add_control('show_author',[
                'label'   => esc_html__( 'Show Author Name', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['show_metas' => 'yes']
            ]);

            $this->add_control('show_comment_count',[
                'label'   => esc_html__( 'Show Comment Count', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => ['show_metas' => 'yes']
            ]);

            $this->add_control('show_date',[
                'label'   => esc_html__( 'Show Date', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['show_metas' => 'yes']
            ]);

            $this->add_control('date_style',[
                'label'   => esc_html__( 'Date Style', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'box',
                'condition' => ['show_metas' => 'yes'],
                'options' => array('default' => 'Default', 'box' => 'Box', )
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'content_style', 'Content', true);

            $this->add_responsive_control('content_padding', [
                'label' => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .mk-blog-post-slider-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'after',
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'title_typography',
                'label'      => esc_html__( 'Title Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-blog-post-slider-title',
            ]);

            $this->add_control('title_color', [
                'label'     => esc_html__( 'Title Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'separator' => 'after',
                'selectors' => [
                    '{{WRAPPER}} .mk-blog-post-slider-title, {{WRAPPER}} .mk-blog-post-slider-title a' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'      => 'meta_typography',
                'label'     => esc_html__( 'Metas Typography', 'studio-fifty-core' ),
                'selector'  => '{{WRAPPER}} .mk-blog-post-slider-meta',
            ]);

            $this->add_control('meta_color', [
                'label'     => esc_html__( 'Metas Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'separator' => 'after',
                'selectors' => [
                    '{{WRAPPER}} .mk-blog-post-slider-meta, {{WRAPPER}} .mk-blog-post-slider-meta a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .mk-blog-post-slider-meta-separator:after' => 'background-color: {{VALUE}};',
                ],
            ]);

            $this->add_control('date_color', [
                'label'     => esc_html__( 'Datebox Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-blog-post-slider-date-box' => 'color: {{VALUE}};border-color: {{VALUE}};',
                    '{{WRAPPER}} .mk-blog-post-slider-item:hover .mk-blog-post-slider-date-box' => 'background-color: {{VALUE}};',
                ],
            ]);

            $this->add_control('date_hover_text_color', [
                'label'     => esc_html__( 'Datebox Hover Text Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-blog-post-slider-item:hover .mk-blog-post-slider-date-box' => 'color: {{VALUE}};',
                ],
            ]);


        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_image_style', 'Image', true);

           $this->add_control('image_hover_zoom',[
               'label'   => esc_html__( 'Hover Image Zoom Effect', 'studio-fifty-core' ),
               'type'    => \Elementor\Controls_Manager::SWITCHER,
               'default' => 'no',
               'prefix_class' => 'mk-post-slider-image-zoom-',
           ]);

            $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
                'name'    => 'slider_image_size',
                'label'   => esc_html__( 'Background Image Size', 'renix-core' ),
                'default' => 'full',
            ]);

            $this->add_responsive_control('image_radius', [
                    'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .mk-blog-post-slider-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );


        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'arrow_style', 'Arrow Navigation', true );

            $this->add_control('arrow_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                     '{{WRAPPER}} .mk-blog-post-slider-holder .mk-slider-pn' => 'fill: {{VALUE}}; border-color: {{VALUE}}',
                ],
            ]);

            $this->add_responsive_control('arrow_horizontal_offset',[
                'label'       => esc_html__( 'Horizontal Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => -1000, 'max' => 1000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-blog-post-slider-holder .swiper-button-next' => 'right:{{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .mk-blog-post-slider-holder .swiper-button-prev' => 'left:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('arrow_vertical_offset',[
                'label'       => esc_html__( 'Vertical Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => -500, 'max' => 500, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-blog-post-slider-holder .swiper-button-next,
                     {{WRAPPER}} .mk-blog-post-slider-holder .swiper-button-prev' => 'margin-top:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'dots_style', 'Dots Navigation', true );

            $this->add_control('nav_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-blog-post-slider-holder .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .mk-blog-post-slider-holder .swiper-pagination-bullet:before' => 'background-color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('nav_vertical_offset',[
                'label'       => esc_html__( 'Vertical Offset', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => -500, 'max' => 500, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-blog-post-slider-holder .swiper-pagination.swiper-pagination-bullets.swiper-pagination-horizontal' => 'bottom:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings', true);
            mk_elem_hide_ctrl($this, 'arrows_responsive_hide', 'Hide Arrows Navigation At', 'mobile');
            mk_elem_hide_ctrl($this, 'dots_responsive_hide', 'Hide Dot Navigation At', 'mobile');
            mk_elem_hide_ctrl($this, 'datebox_responsive_hide', 'Hide Datebox', 'none');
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

        $this->add_render_attribute( [
            'slider-attrs'  => [
                'class'         => [ 'mk-blog-post-slider','swm-swiper-container' ],
                'data-options'  => mk_swiper_slider_options($settings,$extra_options),
                'id'            => 'swiper-' .$this->get_id()
            ]
        ] );

        $slideHTML = '';

        $args = array(
            'post_type'        => 'post',
            'posts_per_page'   => intval($settings['posts_per_page']),
            'type'             => get_query_var('type'),
            'category__not_in' => $settings['exclude_posts_cat'],
            'cat'              => $settings['include_posts_cat'],
            'order'            => $settings['order'],
            'orderby'          => $settings['orderby']
        );

        $wp_query = new WP_Query( $args );

        while ($wp_query->have_posts()) : $wp_query->the_post();

            $imageHtml = $slideImage = $title = $metas = $date = $dateBox = '';

            $postid              = get_the_ID();
            $get_the_title       = get_the_title( $postid );
            $attached_image      = wp_get_attachment_url(get_post_thumbnail_id($postid));
            $post_thumbnail_id   = get_post_thumbnail_id($postid);
            $get_permalink       = esc_url(get_permalink($postid));

            if ( $post_thumbnail_id ) {

                if (  $settings['slider_image_size_size'] == 'full' ) {
                    $imageTagHtml = wp_get_attachment_image( $post_thumbnail_id, 'full');
                } else {
                    $imgUrl = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $post_thumbnail_id, 'slider_image_size', $settings );
                    if ( ! $imgUrl ) {
                        $imgUrl = $attached_image;
                    }
                    $imageTagHtml = '<img src="'.esc_url($imgUrl).'" alt="" />';
                }

                $imageHtml .= '<div class="mk-blog-post-slider-image">
                                <a href="' . $get_permalink . '">' . $imageTagHtml . '</a>
                            </div>';
            }

            if ( '' !== $get_the_title ) {
                $title .= '<div class="mk-blog-post-slider-title"><a href="' . $get_permalink . '">'. $get_the_title . '</a></div>';
            }

            if ( 'box' === $settings['date_style'] ) {
                $dateBox .= '<div class="mk-blog-post-slider-date-box swm-hide-'. $settings['datebox_responsive_hide'] .'"><a href="' . $get_permalink . '"></a><span class="mk-blog-post-slider-date-day">' . get_the_time('d') . '</span><span class="mk-blog-post-slider-date-month">' . get_the_time('M') . '</span></div>';
            }

            if ( 'yes' === $settings['show_metas'] ) {

                    $metas .= '<div class="mk-blog-post-slider-meta">';

                    if ( 'yes' === $settings['show_category'] ) {
                        $metas .= get_the_term_list( get_the_ID(), 'category', '', '<span class="mk-blog-post-slider-meta-cat-separator"></span>' ) . '<div class="mk-blog-post-slider-meta-separator"></div>';
                    }

                    if ( 'yes' === $settings['show_date'] && 'default' === $settings['date_style'] ) {
                        $metas .= '<span class="mk-blog-post-slider-meta-date">' . get_the_date() . '</span><div class="mk-blog-post-slider-meta-separator"></div>';
                    }

                    if ( 'yes' === $settings['show_author'] ) {
                        $post_author_before = '';
                        $metas .= '<span class="mk-blog-post-slider-meta-author"><a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) )) . '">' . apply_filters( 'mk_post_author_before_text',$post_author_before) . esc_html(get_the_author()) . '</a></span><div class="mk-blog-post-slider-meta-separator"></div>';
                    }

                    if ( 'yes' === $settings['show_comment_count'] ) {
                        $metas .= '<span class="mk-blog-post-slider-meta-comment"><a href="' . esc_url(get_comments_link()) . '">' . mk_get_comments_number() . '</a></span><div class="mk-blog-post-slider-meta-separator"></div>';
                    }

                    $metas .= '</div>';

            }

            $slideHTML .= '<div class="mk-blog-post-slider-item swiper-slide">'
                                . $imageHtml .
                                '<div class="mk-blog-post-slider-content">'
                                    . $dateBox . '
                                    <div class="mk-blog-post-slider-text">' . $metas . $title . '</div>
                                </div>
                            </div>';

        endwhile;

        echo '<div class="mk-blog-post-slider-holder">
                    <div ' . $this->get_render_attribute_string( 'slider-attrs' ) . '>
                        <div class="swiper-wrapper">' . $slideHTML . '</div>
                    </div>
                    ' . mk_theme_slider_navigation($settings['arrows'], $settings['dots'], $getUniqueID, $settings['arrows_responsive_hide'], $settings['dots_responsive_hide']) . '
            </div>';

    }

}