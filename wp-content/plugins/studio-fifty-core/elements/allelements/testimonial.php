<?php
if ( ! defined( 'ABSPATH' ) ) {exit; }

class Mk_Testimonial extends \Elementor\Widget_Base {

	public function get_name() { return 'mk_testimonial'; }
	public function get_title() { return esc_html__( 'Testimonial', 'studio-fifty-core' ); }
	public function get_icon() { return 'mk-el-icon eicon-testimonial'; }
	public function get_categories() { return [ 'mk-sliders-elements' ]; }
	public function get_keywords() { return [ 'testimonials', 'review', 'testimonial','testimonials' ]; }
	public function get_style_depends() { return [ 'mk-core-main' ]; }
    public function is_reload_preview_required() { return true; }

	protected function register_controls() {

		mk_elem_start_ctrl($this, 'testimonials_content', 'Testimonials');

    		$this->add_control('name', [
    			'label' => esc_html__( 'Name', 'studio-fifty-core' ),
    			'type' => \Elementor\Controls_Manager::TEXT,
    			'placeholder' => esc_html__( 'Enter Name', 'studio-fifty-core' ),
    			'default' => 'David Cumin',
    		  ]);

    		$this->add_control('position',[
    			'label' => esc_html__( 'Position', 'studio-fifty-core' ),
    			'type' => \Elementor\Controls_Manager::TEXT,
    			'placeholder' => esc_html__( 'Enter Position', 'studio-fifty-core' ),
    			'default' => 'Art Director',
    		  ]);

    		$this->add_control('comment', [
    			'label' => esc_html__( 'Comment', 'studio-fifty-core' ),
    			'type' => \Elementor\Controls_Manager::TEXTAREA,
                'rows' => 7,
    			'placeholder' => esc_html__( 'Enter Comment', 'studio-fifty-core' ),
    			'default' => 'Glaebam ipsam nunc at hic reponat nam dicta lius te est iriure in aut stante inceptos scandalum germania fioniam vincere risus quia',
    		  ]);

            $this->add_control('theme_image', [
                'label' => esc_html__( 'Image', 'studio-fifty-core' ),
                'type'  => \Elementor\Controls_Manager::MEDIA,
            ]);

            $this->add_group_control(\Elementor\Group_Control_Image_Size::get_type(), [
                'name'    => 'theme_image_size',
                'label'   => esc_html__( 'Image Size', 'studio-fifty-core' ),
                'separator' => 'before',
                'default' => 'full'
            ]);

            $this->add_control('ratings_on',[
                'label' => esc_html__( 'Ratings', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]);

            $this->add_responsive_control('rating_scale', [
                'label' => esc_html__( 'Rating Scale', 'studio-fifty-core' ),
                'type'  => \Elementor\Controls_Manager::SLIDER,
                'range' => ['px' => ['min' => 1, 'max' => 5 ] ],
                'default'     => ['size' => 5, ],
                'condition' => ['ratings_on' => 'yes']
            ]);

            $this->add_control('star_icon_on',[
                'label' => esc_html__( 'Star Icon Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['ratings_on' => 'yes']
            ]);

            $this->add_control('star_icon_color',[
                'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'condition' => ['ratings_on' => 'yes'],
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonial-star svg' => 'fill: {{VALUE}};',
                ],
            ]);

            $this->add_control('link', [
                'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'studio-fifty-core' ),
                'show_external' => true,
            ]);

		$this->end_controls_section();

        mk_elem_start_ctrl($this, 'content_style', 'Content');

            mk_elem_heading_ctrl($this, 'comment_heading', 'Comment', 'before' );

            $this->add_control('comment_style',[
                'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonial-comment' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'comment_typography',
                'selector' => '{{WRAPPER}} .mk-testimonial-comment',
            ]);

            mk_elem_heading_ctrl($this, 'name_style', 'Name', 'before' );

            $this->add_control('name_color',[
                'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonial-name,
                    {{WRAPPER}} .mk-testimonial-name a,
                    {{WRAPPER}} .mk-testimonial-name a:hover' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'name_typography',
                'selector' => '{{WRAPPER}} .mk-testimonial-name',
            ]);

            // Position
            mk_elem_heading_ctrl($this, 'position_style', 'Position', 'before' );

            $this->add_control('position_color',[
                'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonial-position,
                    {{WRAPPER}} .mk-testimonial-position a' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'position_typography',
                'selector' => '{{WRAPPER}} .mk-testimonial-position',
            ]);

            mk_elem_heading_ctrl($this, 'quote_icon_style', 'Quote Icon', 'before' );

            $this->add_control('quote_icon_on',[
                'label' => esc_html__( 'Quote Icon', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]);

            $this->add_control('quote_icon_color',[
                'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonial .mk-testimonial-arrow svg' => 'fill: {{VALUE}};',
                ],
            ]);

            mk_elem_heading_ctrl($this, 'content_box_style', 'Content Box', 'before' );

            $this->add_control('box_bg_1',[
                'label' => esc_html__( 'Background 1', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonial,
                    {{WRAPPER}} .mk-testimonial .mk-testimonial-arrow span.mk-testimonial-arrow-holder' => 'background: {{VALUE}};',
                ],
            ]);

            $this->add_control('box_bg_2',[
                'label' => esc_html__( 'Background 2', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'description' => esc_html__( 'Click the "Apply" button to see the changes.', 'studio-fifty-core' ),
                'selectors' => [
                    '{{WRAPPER}} .mk-testimonial-ratings' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .mk-testimonial .mk-testimonial-arrow span.mk-testimonial-arrow-holder' => 'border-color: {{VALUE}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'spacing', 'Spacing');

            $this->add_responsive_control('image_spacing',[
                'label'       => esc_html__( 'Image', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', '%', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 200, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-testimonial-image' => 'margin-bottom:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('comment_spacing',[
                'label'       => esc_html__( 'Comment', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', '%', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 200, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-testimonial-comment' => 'margin-bottom:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('name_spacing',[
                'label'       => esc_html__( 'Name', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', '%', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 200, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-testimonial-name' => 'margin-bottom:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('position_spacing',[
                'label'       => esc_html__( 'Position', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', '%', 'vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 200, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-testimonial-position' => 'padding-bottom:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('content_spacing',[
                'label'       => esc_html__( 'Content Box Both Sides', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px', 'em', '%', 'vw' ],
                'range'       => ['px' => ['min' => 0, 'max' => 200, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-testimonial' => 'padding-left:{{SIZE}}{{UNIT}}; padding-right:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings');
            mk_elem_hide_ctrl($this, 'name_responsive_hide', 'Hide Name At', 'none');
            mk_elem_hide_ctrl($this, 'position_responsive_hide', 'Hide Position At', 'none');
            mk_elem_hide_ctrl($this, 'ratings_responsive_hide', 'Hide Ratings At', 'none');
            mk_elem_hide_ctrl($this, 'image_responsive_hide', 'Hide Image At', 'none');
            mk_elem_hide_ctrl($this, 'quote_responsive_hide', 'Hide Quote Icon At', 'none');
        $this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();

            $imageTagHtml = $ratingsHTML = $ratingsStars = $imageHtml = $arrowIcon = $link_start = $link_end = $image_link = '';

            $link = $settings['link']['url'];

            $iconLink = '<a href="#">';

            if (!empty($link)) {
                $link_key = 'link_key';
                $this->add_link_attributes( $link_key, $settings['link'] );
                $iconLink = $link_start = '<a ' . $this->get_render_attribute_string( $link_key ) .'>';
                $link_end = '</a>';
                $image_link .= '<a class="mk-testimonial-link" ' . $this->get_render_attribute_string( $link_key ) .'></a>';
            }

            if (  $settings['theme_image_size_size'] == 'custom' ) {
                $imageTagHtml .= '<img '.mk_custom_image_size_html($this, $settings, $settings['theme_image'], $settings['theme_image']['id'], 'theme_image_size', 'theme_img').' />';
            } else {
                $imageTagHtml .= wp_get_attachment_image( $settings['theme_image']['id'], $settings['theme_image_size_size']);
            }

            $comment    = ( '' !== $settings['comment'] ) ? '<div class="mk-testimonial-comment">' . wp_kses( $settings['comment'],mk_kses_allowed_textarea() ) . '</div>' : '';
            $name = ( '' !== $settings['name']) ? '<div class="mk-testimonial-name swm-hide-'. $settings['name_responsive_hide'] . '">' . $link_start . esc_html($settings['name']) . $link_end . '</div>' : '';
            $position   = ( '' !== $settings['position'])  ? '<div class="mk-testimonial-position swm-hide-'. $settings['position_responsive_hide'] .'">' . $link_start . esc_html($settings['position']) . $link_end . '</div>' : '';

            if ( 'yes' === $settings['ratings_on'] ) {
                $i = 1;
                $ratings = $settings['rating_scale']['size'];

                for ($i = 1; $i<=5; $i++) {
                    $fillClass = ($ratings >= $i) ? ' star-filled': '';
                    $starClass = ($ratings >= $i) ? 'star': 'star-empty';
                    $ratingsStars .= '<span class="mk-testimonial-star' . $fillClass . '">'. mk_get_svg_icon( $starClass, 'mk-testimonials-rating-icon' ) .'</span>';
                }

                $ratingsHTML .= '<div class="mk-testimonial-ratings swm-hide-'. $settings['ratings_responsive_hide'] . '">' . $ratingsStars . '</div>';
            }

            $imageHtml = '<div class="mk-testimonial-image swm-hide-'. $settings['image_responsive_hide'] . '">' . $image_link . $ratingsHTML . $imageTagHtml . '</div>';
            $box_bg_2  = ( !empty($settings['box_bg_2'])  && '' !== $settings['box_bg_2'] ) ? $settings['box_bg_2'] : '#eeeeee';

               $styleHTML = '.elementor-element-' . $this->get_id() . ' .mk-testimonial { --mk-testimonial-arrow-bg:' . $box_bg_2 . '; };';
               echo '<style id="mk-portfolio-modern-styles-' . $this->get_id() . '" type="text/css">' . $styleHTML . '</style>';

            if ( 'yes' === $settings['quote_icon_on'] ) {
                $arrowIcon .= '<div class="mk-testimonial-arrow swm-hide-'. $settings['quote_responsive_hide'] . '">' . $image_link . '<span class="mk-testimonial-arrow-holder"><span class="swm-anim">' . mk_get_svg_icon( 'quote', 'swm-svg-portfolio-icon' ) . '</span></span></div>';
            }

            echo '<div class="mk-testimonial">
                    ' . $imageHtml . $comment . $name . $position . $arrowIcon . '
                </div>';

	}

}