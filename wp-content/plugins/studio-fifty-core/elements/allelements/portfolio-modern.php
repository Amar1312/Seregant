<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Portfolio_Modern extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_portfolio_modern'; }
    public function get_title()          { return esc_html__( 'Portfolio - Main', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-gallery-grid'; }
    public function get_categories()     { return [ 'mk-general-elements' ]; }
    public function get_keywords()       { return [ 'theme','grid', 'portfolio','gallery','images','portfolio grid','portfolio modern','photo' ]; }
    public function get_style_depends()  { return ['mk-core-main']; }
    public function get_script_depends() { return [ 'mk-gsap','mk-scroll-trigger','mk-modernizr','isotope','packery','mk-widgets' ]; }
    public function is_reload_preview_required() { return true; }

    protected function register_controls() {

        mk_elem_start_ctrl($this, 'general_settings', 'General Settings');

            $this->add_control('content_position', [
                'label'              => esc_html__( 'Content Position', 'studio-fifty-core' ),
                'type'               => \Elementor\Controls_Manager::SELECT,
                'default'            => 'below',
                'frontend_available' => true,
                'options'            => array(
                                            'below' => 'Below Image',
                                            'over'  => 'Over Image',
                                            'hover-over' => 'Over on Hover Image'
                                        )
            ]);

            $this->add_responsive_control('columns', [
                'label'              => esc_html__( 'Columns', 'studio-fifty-core' ),
                'type'               => \Elementor\Controls_Manager::SELECT,
                'default'            => '3',
                'tablet_default'     => '2',
                'mobile_default'     => '1',
                'prefix_class'       => 'elementor-grid%s-',
                'frontend_available' => true,
                'options'            => mk_arrays('columns8'),
            ]);

            $this->add_control('masonry_on',[
                'label'     => esc_html__( 'Masonry', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SWITCHER,
                'default'   => 'no',
                'condition' => ['columns!' => '1']
            ]);

            $portfolio_single_start = '<a href="edit.php?post_type=portfolio" target="_blank">';
            $portfolio_single_end = '</a>';

            $this->add_control('custom_top_padding_on',[
                'label'        => esc_html__( 'Custom Padding', 'studio-fifty-core' ),
                'description'  => sprintf( esc_html__( 'Apply custom portfolio items padding which you set in Admin > %sPortfolio%s > Portfolio Item > "Portfolio Options" metabox > Custom Padding.', 'studio-fifty-core' ),$portfolio_single_start, $portfolio_single_end ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'no',
                'condition'    => ['masonry_on' => 'yes']
            ]);

            $this->add_responsive_control('column_gap',[
                'label'     => esc_html__( 'Columns Gap', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'default'   => ['size' => 40, ],
                'size_units' => [ 'px', '%' ],
                'range'     => ['px' => ['min' => 0, 'max' => 100, ], ],
                'condition'  => ['join_items_on!' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-grid-item-wrap' => 'padding-right: calc( {{SIZE}}{{UNIT}}/2 ); padding-left: calc( {{SIZE}}{{UNIT}}/2 );',
                    '{{WRAPPER}} .mk-grid-inner' => 'margin-left: calc( -{{SIZE}}{{UNIT}}/2 ); margin-right: calc( -{{SIZE}}{{UNIT}}/2 );',
                ],
            ]);

            $this->add_responsive_control('row_gap',[
                'label'     => esc_html__( 'Rows Gap', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'default'   => ['size' => 70, ],
                'range'     => ['px' => ['min' => 0, 'max' => 100, ], ],
                'condition'  => ['join_items_on!' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-grid-item-wrap' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ]
            ]);

            $this->add_control('join_items_on',[
                'label'   => esc_html__( 'Join Items', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'prefix_class' => 'join-items-'
            ]);

            $this->add_responsive_control('pf_item_padding', [
                'label'      => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'condition'  => ['join_items_on' => 'yes'],
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .mk-grid-item-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $this->add_control('pf_item_border', [
                'label'     => esc_html__( 'Border Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition'  => ['join_items_on' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-grid-item-wrap' => 'border:1px solid {{VALUE}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'posts_query_section', 'Query');

            $this->add_control('posts_per_page', [
                'label' => esc_html__( 'Posts Per Page', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
                'step' => 1,
                'min' => 1,
                'max' => 1000,
            ]);

            $this->add_control('orderby', [
                'label'   => esc_html__( 'Order by', 'renix-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => mk_arrays('orderby')
            ]);

            $this->add_control('order', [
                'label'   => esc_html__( 'Order', 'renix-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => mk_arrays('order')
            ]);

            $this->add_control('additional_params', [
                'label'   => esc_html__( 'Additional Params', 'renix-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => mk_arrays('additional_params')
            ]);

            $this->add_control('include_posts_cat',[
                'label'    => esc_html__( 'Categories', 'renix-core' ),
                'type'     => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options'  => mk_get_categories('portfolio_category'),
                'condition'=> ['additional_params' => 'category']
            ]);

            $this->add_control('include_posts',[
                'label'    => esc_html__( 'Posts', 'renix-core' ),
                'type'     => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options'  => mk_portfolio_posts_list(),
                'condition'=> ['additional_params' => 'posts']
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'image_style', 'Image' );

            $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
                'name'      => 'post_img',
                'label'     => esc_html__( 'Image Size', 'studio-fifty-core' ),
                'condition'  => [ 'masonry_on!' => 'yes' ],
                'default'   => 'full',
            ]);

            $this->add_control( 'masonry_img', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Image Size', 'studio-fifty-core' ),
                'default'    => 'original',
                'condition'  => [ 'masonry_on' => 'yes' ],
                'description' => esc_html__( 'You can set "Packery" image sizes for each portfolio item from  Admin > Portfolio > Edit Portfolio Item > "Portfolio Options" metabox > "Image Orientation" meta field.', 'studio-fifty-core' ),
                'options'    => [ 'original' => 'Original', 'packery' => 'Packery' ],
            ]);

            $this->add_responsive_control('image_radius',[
                'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-image,
                    {{WRAPPER}} .mk-portfolio-image img,
                    {{WRAPPER}} .mk-portfolio-modern .content-position--over .mk-portfolio-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'content_style', 'Content Box' );

            $this->add_control('content_width', [
                'label'        => esc_html__( 'Content Box Width', 'studio-fifty-core' ),
                'type'         => \Elementor\Controls_Manager::SELECT,
                'default'      => 'fullwidth',
                'prefix_class' => 'mk-portfolio-c-width-',
                'options' => [  'fullwidth' => esc_html__( 'Full Width', 'studio-fifty-core' ),
                                'custom'    => esc_html__( 'Custom', 'studio-fifty-core' ),
                             ]
            ]);

            $this->add_responsive_control('content_custom_width', [
                'label'     => esc_html__( 'Custom Width', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => ['px' => ['min' => 0, 'max' => 1000, ], ],
                'default'   => ['size' => 200, ],
                'condition' => ['content_width' => 'custom', 'content_position!' => 'hover-over' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-content' => 'width: {{SIZE}}{{UNIT}};',
                ]
            ]);

            $this->add_responsive_control('content_custom_height', [
                'label'     => esc_html__( 'Content Box Height', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => ['px' => ['min' => 0, 'max' => 1000, ], ],
                'condition' => ['content_position!' => 'hover-over' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-content' => 'height: {{SIZE}}{{UNIT}};',
                ]
            ]);

            $this->add_responsive_control('content_padding', [
                'label'      => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'separator' => 'before',
                'selectors'  => [
                    '{{WRAPPER}} .mk-portfolio-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $this->add_control('content_bg',[
                'label'     => esc_html__( 'Background', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['content_position!' => ['hover-over','over']],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-content' => 'background: {{VALUE}};',
                ],
            ]);

            $this->add_control('content_bg_hover',[
                'label'     => esc_html__( 'Background', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['content_position' => ['hover-over','over']],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-modern .content-position--hover-over .mk-portfolio-content:after,
                    {{WRAPPER}} .mk-portfolio-modern .content-position--over .mk-portfolio-content' => 'background: {{VALUE}};',
                ],
            ]);

            $this->add_control('content_bg_blur_level', [
                'label'      => esc_html__( 'Background Blur Level', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'condition' => ['content_position' => ['over']],
                'range'      => ['px' => ['min'  => 0, 'max'  => 50, 'step' => 1]],
                'selectors'  => ['
                    {{WRAPPER}} .mk-portfolio-modern .content-position--over .mk-portfolio-content' => '-webkit-backdrop-filter: blur({{SIZE}}px); backdrop-filter: blur({{SIZE}}px);',
                ],
            ]);

            $this->add_responsive_control('content_radius',[
                'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'condition' => ['content_position' => 'below'],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'title_styling', 'Title' );

            $this->add_control( 'title_tag', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Title Tag', 'renix-core' ),
                'options'    => mk_arrays('title_tag'),
                'default' => 'h3',
            ]);

            $this->add_control('title_length', [
                'label'     => esc_html__( 'Title Text Length', 'renix-core' ),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => '100',
            ]);

            $this->add_control('title_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-content .mk-portfolio-title,{{WRAPPER}} .mk-portfolio-content .mk-portfolio-title a' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('title_hover_color',[
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-content .mk-portfolio-title a:hover' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('title_space',[
                'label'     => esc_html__( 'Space', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => ['px' => ['min' => 0, 'max' => 100, ], ],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ]
            ]);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .mk-portfolio-content .mk-portfolio-title',
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'subtitle_styling', 'Subtitle' );

            $this->add_control('show_subtitle',[
                'label'   => esc_html__( 'Show Subtitle', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]);

            $this->add_control('subtitle_type', [
                'label'   => esc_html__( 'Subtitle Type', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'category',
                'condition' => ['show_subtitle' => 'yes'],
                'prefix_class' => 'mk-pf-excerpt-',
                'options' => array(
                                'category' => 'Category',
                                'excerpt' => 'Excerpt'
                            ),
            ]);

            $this->add_control('excerpt_length', [
                'label'     => esc_html__( 'Excerpt Text Length', 'renix-core' ),
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => '107',
                'condition' => ['subtitle_type' => 'excerpt'],
            ]);

            $this->add_control('excerpt_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['show_subtitle' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-content .mk-portfolio-subtitle' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'      => 'excerpt_typography',
                'condition' => ['show_subtitle' => 'yes'],
                'selector' => '{{WRAPPER}} .mk-portfolio-content .mk-portfolio-subtitle',
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'arrow_styling', 'Arrow Icon' );

            $this->add_control('show_arrow',[
                'label'   => esc_html__( 'Show Subtitle', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]);

            $this->add_control('arrow_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['show_arrow' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-modern .mk-portfolio-arrow span.mk-portfolio-arrow-holder a' => 'fill: {{VALUE}};border-color: {{VALUE}};',
                ],
            ]);

            $this->add_control('hover_arrow_color', [
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['show_arrow' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-modern .mk-portfolio-wrap:hover .mk-portfolio-arrow span.mk-portfolio-arrow-holder a' => 'fill: {{VALUE}};',
                ],
            ]);

            $this->add_control('hover_arrow_bg_color', [
                'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['show_arrow' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-modern .mk-portfolio-wrap:hover .mk-portfolio-arrow span.mk-portfolio-arrow-holder a' => 'background: {{VALUE}};border-color: {{VALUE}};',
                ],
            ]);

            $this->add_control('arrow_border_color',[
                'label'     => esc_html__( 'Border Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['show_arrow' => 'yes'],
                'description' => esc_html__( 'Click the "Apply" button to see the changes.', 'studio-fifty-core' ),
                'selectors' => [
                    '{{WRAPPER}} .mk-portfolio-modern .mk-portfolio-arrow span.mk-portfolio-arrow-holder' => 'background: {{VALUE}}; border-color: {{VALUE}};',
                ],
            ]);

        $this->end_controls_section();

        // Filter Styles
        mk_posts_filter_styles($this,false);

        // Pagination Styles
        mk_posts_pagination_styles($this,false);

    }

    public function get_holder_classes( $atts ) {

        $holder_classes   = array();
        $holder_classes[] = 'mk-p-grid';
        $holder_classes[] = 'mk-portfolio-modern';

        if ( isset($atts['masonry_on']) && 'yes' === $atts['masonry_on'] ) {
            $holder_classes[] = 'mk-p-masonry-on';
            if ( isset($atts['masonry_img']) && 'packery' === $atts['masonry_img'] ) {
                $holder_classes[] = 'mk-items--packery';
            }
        }

        if ( isset($atts['enable_filter']) && 'yes' === $atts['enable_filter'] ) {
            $holder_classes[] = 'mk-filter--on';
        }

        if ( ! empty( $atts['pagination_type'] ) ) {
            if ( 'no-pagination' === $atts['pagination_type'] ) {
                $holder_classes[] = 'mk--no-bottom-space';
                $holder_classes[] = 'mk-pagination--off';
            } else {
                $holder_classes[] = 'mk-pagination--on';
                $holder_classes[] = 'mk-pagination-type--' . $atts['pagination_type'];
            }
        }

        $holder_classes = implode( ' ', $holder_classes );

        return $holder_classes;
    }

    protected function render() {

        $settings = $this->get_settings_for_display();
        $atts = array();


        if ( !empty($settings['arrow_border_color']) ) {
           $styleHTML = '.elementor-element-' . $this->get_id() . ' .mk-portfolio-arrow { --mk-portfolio-arrow-bg:' . $settings['arrow_border_color'] . ' };';
           echo '<style id="mk-portfolio-modern-styles-' . $this->get_id() . '" type="text/css">' . $styleHTML . '</style>';
        }

        $atts['portfolio_type'] = 'modern';

        if ( '' !== $settings['masonry_on'] ) {
            $atts['masonry_on']  = $settings['masonry_on'];
            $atts['masonry_img'] = $settings['masonry_img'];
        } else {
            $atts['masonry_on'] = 'off';
        }

        if ( '' !== $settings['enable_filter'] ) {
            $atts['enable_filter']   = $settings['enable_filter'];
            $atts['filter_all_text'] = $settings['filter_all_text'];
        }

        $atts['pagination_type'] = $settings['pagination_type'];
        $atts['loadmore_button_text'] = ( isset($settings['loadmore_button_text']) && '' !== $settings['loadmore_button_text'] ) ? $settings['loadmore_button_text'] : '';

        // content
        $atts['title_tag']      = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h3';
        $atts['title_length']   = $settings['title_length'];

        if ( 'yes' === $settings['show_subtitle'] ) {
            $atts['show_subtitle']     = $settings['show_subtitle'];
            $atts['subtitle_type']     = $settings['subtitle_type'];
            $atts['excerpt_length']    = $settings['excerpt_length'];
        }

        if ( 'yes' === $settings['show_arrow'] ) {
            $atts['show_arrow'] = $settings['show_arrow'];
        }

        // image
        $atts['post_img_size']             = $settings['post_img_size'];
        $atts['post_img_custom_dimension'] = $settings['post_img_custom_dimension'];

        // query
        $atts['post_type']             = 'portfolio';
        $atts['taxonomy_filter']       = 'portfolio_category'; // tax_query [taxonomy => 'xxx']
        $atts['orderby']               = $settings['orderby'];
        $atts['order']                 = $settings['order'];
        $atts['posts_per_page']        = $settings['posts_per_page'];

        $atts['additional_params']     = $settings['additional_params'];
        $atts['include_posts_cat']     = $settings['include_posts_cat'];
        $atts['include_posts']         = $settings['include_posts'];

        $atts['custom_top_padding_on'] = $settings['custom_top_padding_on'];
        $atts['content_position']      = $settings['content_position'];
        $atts['additional_query_args'] = array();

        $atts['holder_classes']        = $this->get_holder_classes($atts); //$holder_classes;
        $atts['query_result']          = new \WP_Query( mk_get_query_params( $atts ) );
        $atts['data_attr']             = mk_get_pagination_data( 'post', $atts );
        $atts['this_shortcode']        = $this;

        mk_list_sc_template_part( 'grid/portfolio-main.php', $atts, true );

        if ( \Elementor\Plugin::instance()->editor->is_edit_mode() && 'yes' === $settings['masonry_on'] ) {
            $this->render_editor_script();
        }
    }

    protected function render_editor_script() { ?>
        <script type="text/javascript">
        (function ($) {
            "use strict";
            $(document).ready(function() {

                $('body').find('.mk-p-grid').each(function () {
                    var $this = $(this);
                    $this.find('.mk-grid-item').resize( function() {
                        mk.mkMasonryLayout.reInit();
                    });
                });

            });
        })(jQuery);
        </script>
            <?php
    }

}