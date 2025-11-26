<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Team extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_team'; }
    public function get_title()          { return esc_html__( 'Team Members', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-person'; }
    public function get_categories()     { return [ 'mk-general-elements' ]; }
    public function get_keywords()       { return [ 'mk', 'theme','team member','team','member','person','staff' ]; }
    public function get_style_depends()  { return ['mk-core-main']; }

    protected function register_controls() {

        $this->start_controls_section('general_settings', [
            'label' => esc_html__( 'General', 'studio-fifty-core' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

            $repeater = new \Elementor\Repeater();

            $repeater->add_control('name', [
                'label'       => esc_html__( 'Name', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('John Doe','studio-fifty-core')
            ]);

            $repeater->add_control('position', [
                'label'       => esc_html__( 'Position', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('Web Designer','studio-fifty-core')
            ]);

            $repeater->add_control('button_text', [
                'label'       => esc_html__( 'Button Text', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('About Him','studio-fifty-core')
            ]);

            $repeater->add_control('link', [
                'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
            ]);

            $repeater->add_control('person_image', [
                'label'       => esc_html__( 'Person Image', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::MEDIA,
                'default'     => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                 ],
            ]);

            mk_elem_heading_ctrl($repeater, 'icons_heading', 'Social Media Icons', 'before' );

            $repeater->add_control('social_icons', [
                'label'        => esc_html__( 'Social Icons', 'studio-fifty-core' ),
                'type'         => \Elementor\Controls_Manager::SELECT,
                'default' => 'yes',
                'options' => [  'yes' => esc_html__( 'Yes', 'studio-fifty-core' ),
                                'no' => esc_html__( 'No', 'studio-fifty-core' ),
                             ]
            ]);

            $repeater->add_control('sm_icon_1',[
                'label' => esc_html__( 'Social Media Icon 1', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => ['value' => 'fab fa-facebook', 'library' => 'fa-brands', ],
                'exclude_inline_options' => [ 'svg' ],
                'skin' => 'inline',
                'condition' => ['social_icons' => 'yes']
            ]);

            $repeater->add_control('sm_icon_link_1', [
                'label'       => esc_html__( 'Social Media Link 1', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
                'separator' => 'after',
                'condition' => ['social_icons' => 'yes']
            ]);

            $repeater->add_control('sm_icon_2',[
                'label' => esc_html__( 'Social Media Icon 2', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => ['value' => 'fab fa-instagram', 'library' => 'fa-brands', ],
                'exclude_inline_options' => [ 'svg' ],
                'skin' => 'inline',
                'condition' => ['social_icons' => 'yes']
            ]);

            $repeater->add_control('sm_icon_link_2', [
                'label'       => esc_html__( 'Social Media Link 2', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
                'separator' => 'after',
                'condition' => ['social_icons' => 'yes']
            ]);

            $repeater->add_control('sm_icon_3',[
                'label' => esc_html__( 'Social Media Icon 3', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => ['value' => 'fab fa-pinterest', 'library' => 'fa-brands', ],
                'exclude_inline_options' => [ 'svg' ],
                'skin' => 'inline',
                'condition' => ['social_icons' => 'yes']
            ]);

            $repeater->add_control('sm_icon_link_3', [
                'label'       => esc_html__( 'Social Media Link 3', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
                'separator' => 'after',
                'condition' => ['social_icons' => 'yes']
            ]);

            $repeater->add_control('sm_icon_4',[
                'label' => esc_html__( 'Social Media Icon 4', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => ['value' => 'fab fa-dribbble', 'library' => 'fa-brands', ],
                'exclude_inline_options' => [ 'svg' ],
                'skin' => 'inline',
                'condition' => ['social_icons' => 'yes']
            ]);

            $repeater->add_control('sm_icon_link_4', [
                'label'       => esc_html__( 'Social Media Link 4', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
                'separator' => 'after',
                'condition' => ['social_icons' => 'yes']
            ]);

            $this->add_control('list_items', [
                'label' => esc_html__( 'List Items', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['name' => 'David Cooper', 'position' => '/ App Developer', 'button_text' => 'About Him'  ],
                    ['name' => 'Jessica Rose', 'position' => '/ Web Designer', 'button_text' => 'About Her' ],
                    ['name' => 'Brian Cumin', 'position' => '/ Creative Director', 'button_text' => 'About Him' ],
                    ['name' => 'Robert Thor', 'position' => '/ Branch Manager', 'button_text' => 'About Him' ],
                ],
                'title_field' => '{{{ name }}}',
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'content_box_style', 'Items', true);

            $this->add_control('content_box_bg', [
                'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-team' => 'background-color: {{VALUE}};',
                ],
            ]);

            $this->add_control('item_bg_hover_color', [
                'label'     => esc_html__( 'Hover Background Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-team .mk-team-item:hover' => 'background-color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('contentbox_radius', [
                'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-team' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .mk-team .mk-team-item:first-child' => 'border-top-left-radius:{{TOP}}{{UNIT}}; border-top-right-radius:{{RIGHT}}{{UNIT}};',
                    '{{WRAPPER}} .mk-team .mk-team-item:last-child' => 'border-bottom-left-radius:{{LEFT}}{{UNIT}}; border-bottom-right-radius:{{BOTTOM}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('contentbox_padding', [
                'label' => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-team .mk-team-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);

            $this->end_controls_section();

            mk_elem_start_ctrl($this, 'section_content_style', 'Title / Position / Icons', true);

            $this->start_controls_tabs( 'team_style' );
                $this->start_controls_tab('team_title', ['label' => esc_html__( 'Title', 'studio-fifty-core' )]);

                    $this->add_control('title_color', [
                        'label'     => esc_html__( 'Title Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-team .mk-team-item .mk-team-name,
                            {{WRAPPER}} .mk-team .mk-team-item .mk-team-name a' => 'color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('title_hover_color', [
                        'label'     => esc_html__( 'Title Hover Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-team .mk-team-item:hover .mk-team-name,
                            {{WRAPPER}} .mk-team .mk-team-item:hover .mk-team-name a' => 'color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                        'name'     => 'title_typography',
                        'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                        'selector' => '{{WRAPPER}} .mk-team .mk-team-name',
                    ]);

                    $this->add_responsive_control('title_margin', [
                        'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                        'type' => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', 'em', '%' ],
                        'selectors' => [
                            '{{WRAPPER}} .mk-team .mk-team-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ]
                    ]);

                    $this->add_control( 'title_tag', [
                        'type'       => \Elementor\Controls_Manager::SELECT,
                        'label'      => esc_html__( 'Title HTML Tag', 'studio-fifty-core' ),
                        'options'    => mk_arrays('title_tag'),
                        'default' => 'h4',
                        'selectors' => [
                            '{{WRAPPER}} {{VALUE}}.mk-team .mk-team-name' => 'margin:0;',
                        ],
                    ]);

                $this->end_controls_tab();

                $this->start_controls_tab('team_position', ['label' => esc_html__( 'Position', 'studio-fifty-core' )]);

                    $this->add_control('position_color', [
                        'label'     => esc_html__( 'Position Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-team .mk-team-item .mk-team-position' => 'color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                        'name'     => 'position_typography',
                        'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                        'selector' => '{{WRAPPER}} .mk-team .mk-team-position',
                    ]);

                    $this->add_responsive_control('position_margin', [
                        'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                        'type' => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', 'em', '%' ],
                        'selectors' => [
                            '{{WRAPPER}} .mk-team .mk-team-position-icons' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ]
                    ]);

                $this->end_controls_tab();

                $this->start_controls_tab('team_icons', ['label' => esc_html__( 'Icons', 'studio-fifty-core' )]);

                    $this->add_control('icons_color', [
                        'label'     => esc_html__( 'Icons Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-team .mk-team-item .mk-team-icons a' => 'color: {{VALUE}};fill: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('icons_hover_color', [
                        'label'     => esc_html__( 'Icons Hover Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-team .mk-team-item .mk-team-icons a:hover' => 'color: {{VALUE}};fill: {{VALUE}};',
                        ],
                    ]);

                    $this->add_responsive_control('icon_size',[
                        'label'       => esc_html__( 'Icon Size', 'studio-fifty-core' ),
                        'type'        => \Elementor\Controls_Manager::SLIDER,
                        'size_units'  => [ 'px','em' ],
                        'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                        'selectors'   => [
                            '{{WRAPPER}} .mk-team .mk-team-icons a' => 'font-size:{{SIZE}}{{UNIT}};',
                        ],
                    ]);

                    $this->add_responsive_control('icon_margin', [
                        'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                        'type' => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', 'em', '%' ],
                        'selectors' => [
                            '{{WRAPPER}} .mk-team .mk-team-icons a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ]
                    ]);

                $this->end_controls_tab();

            $this->end_controls_tabs();

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_button_style', 'Button', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'button_typography',
                'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-team .mk-team-button a',
            ]);

            $this->add_control('button_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-team .mk-team-item .mk-team-button a' => 'color: {{VALUE}}; fill: {{VALUE}};',
                ],
            ]);

            $this->add_control('button_hover_color', [
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-team .mk-team-item:hover .mk-team-button a' => 'color: {{VALUE}}; fill: {{VALUE}};',
                ],
            ]);


            $this->add_responsive_control('arrow_icon_size',[
                'label'       => esc_html__( 'Icon Size', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-team .mk-team-button a svg' => 'font-size:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('icon_space',[
                'label'       => esc_html__( 'Circle and Text Spacing', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-team .mk-team-button a' => 'gap:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_image_style', 'Image', true);


            $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
                'name'    => 'image',
                'label'   => esc_html__( 'Image Size', 'studio-fifty-core' ),
                'default' => 'full',
            ]);

            $this->add_responsive_control('reel_image_width',[
                'label'       => esc_html__( 'Width', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'       => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-team .mk-team-image' => 'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('reel_image_right',[
                'label'       => esc_html__( 'Right Distance', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ '%','px' ],
                'range'       => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-team .mk-team-image' => 'right:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('reel_image_top',[
                'label'       => esc_html__( 'Top Distance', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%' ],
                'range'       => ['px' => ['min' => -300, 'max' => 300, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-team .mk-team-image' => 'top:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('img_radius', [
                'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-team .mk-team-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);


        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings', true);
            mk_elem_hide_ctrl($this, 'position_responsive_hide', 'Hide Position At', 'none' );
            mk_elem_hide_ctrl($this, 'icons_responsive_hide', 'Hide Social Icons At', 'none' );
            mk_elem_hide_ctrl($this, 'button_responsive_hide', 'Hide Button At', 'none' );
        $this->end_controls_section();

    }

    public function social_icon($item, $icon, $link, $i) {

        $link_start = '<a href="#">';
        $link_end = '</a>';

        if ( ! empty( $item[$link]['url'] ) ) {
            $link_key = $link . $i;
            $this->add_link_attributes( $link_key, $item[$link] );
            $link_start = '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
        }

        $iconHtml = '';
        ob_start();
        \Elementor\Icons_Manager::render_icon( $item[$icon], [ 'aria-hidden' => 'true' ] );
        $iconHtml = ob_get_clean();

        $sm_icon_1 = ( '' !== $iconHtml ) ? $link_start . $iconHtml . $link_end : '';

        return $sm_icon_1;

    }

    protected function render() {

        $settings = $this->get_settings_for_display();
        $i = 1;

        $articles_list = '';

        foreach ( $settings['list_items'] as $index => $item ) :

            $linkStart = $linkEnd = $imgUrl = $title = $social_icons = $positionText = '';
            $buttonLinkStart = '<a href="#" >';

            // Image
            if (  $settings['image_size'] == 'custom' ) {
                $imgUrl = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $item['person_image']['id'], 'image', $settings );
                $img_alt = get_post_meta( $item['person_image']['id'], '_wp_attachment_image_alt', true);

                if ('' != $imgUrl) {
                    $slideImageHtml = '<div class="mk-team-image-holder"><div class="mk-team-image"><img src="' . $imgUrl . '" alt="' . $img_alt . '" loading="lazy" /></div></div>';
                }

            } else {
                $slideImageHtml = '<div class="mk-team-image-holder"><div class="mk-team-image">' . wp_get_attachment_image( $item['person_image']['id'], $settings['image_size'] ) . '</div></div>';
            }

            // Link
            if ( ! empty( $item['link']['url'] ) ) {
                $link_key = 'link_' . $i;
                $this->add_render_attribute( $link_key, 'class', 'mk-team-link' );
                $this->add_link_attributes( $link_key, $item['link'] );
                $linkStart .= '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
                $buttonLinkStart = '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
                $linkEnd .= '</a>';
            }

            if ( 'yes' === $item['social_icons'] ) {
                $social_icons .=  '<div class="mk-team-icons swm-hide-'. $settings['icons_responsive_hide'] .'">'
                                    . $this->social_icon($item, 'sm_icon_1', 'sm_icon_link_1', $i)
                                    . $this->social_icon($item, 'sm_icon_2', 'sm_icon_link_2', $i)
                                    . $this->social_icon($item, 'sm_icon_3', 'sm_icon_link_3', $i)
                                    . $this->social_icon($item, 'sm_icon_4', 'sm_icon_link_4', $i)
                                    . '</div>';
            }

            $tabNo = ( $i < 10 ) ? '0' . $i : $i;

            $titleTagSelector = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h4';

            $name       = ( '' !== $item['name'] ) ? '<' . $titleTagSelector . ' class="mk-team-name">' . $linkStart . $item['name'] . $linkEnd . '</' . $titleTagSelector . '>' : '';
            $position   = ( '' !== $item['position'] ) ? '<span class="mk-team-position swm-hide-'. $settings['position_responsive_hide'] .'">' . $item['position'] . '</span>' : '';
            $button     = ( '' !== $item['button_text'] ) ? '<span class="mk-team-button swm-hide-'. $settings['button_responsive_hide'] .'">' . $buttonLinkStart . $item['button_text'] . mk_get_svg_icon( 'arrow', 'swm-svg-team-button-icon' ) . '</a></span>' : '';

            if ( '' !== $position || '' !== $social_icons ) {
                $positionText .= '<div class="mk-team-position-icons">' . $position . $social_icons . '</div>';
            }

            $articles_list .= '<div class="mk-team-item mk-team-sm-' . $item['social_icons'] . '">
                                    <div class="mk-team-content">
                                        <div class="mk-team-text">'
                                            . $name . $positionText .
                                        '</div>'
                                        . $button .
                                    '</div>'
                                    . $slideImageHtml .
                                '</div>';
            $i++;
        endforeach;

        echo '<div class="mk-team">
                ' . $articles_list . '
            </div>';

    }

}