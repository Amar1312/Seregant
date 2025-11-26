<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Services_Accordion extends \Elementor\Widget_Base {

	public function get_name()           { return 'mk_services_accordion'; }
	public function get_title()          { return esc_html__( 'Services Accordion', 'studio-fifty-core' ); }
	public function get_icon()           { return 'mk-el-icon eicon-accordion'; }
	public function get_categories()     { return ['mk-general-elements']; }
	public function get_keywords()       { return [ 'service list', 'service', 'list', 'accordion','services' ]; }
	public function get_style_depends()  { return ['mk-core-main']; }
    public function is_reload_preview_required() { return true; }

    protected function register_controls() {

        mk_elem_start_ctrl($this, 'section_accordion_tabs', 'Tabs');

            $repeater = new \Elementor\Repeater();

            $repeater->add_control('unique_id', [
                'label'   => esc_html__( 'Unique Tab Id', 'studio-fifty-core' ),
                'label_block' => false,
                'type'    => \Elementor\Controls_Manager::TEXT,
            ]);

            $repeater->add_control('tab_title', [
                'label'   => esc_html__( 'Title', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
                'default' => 'Ocean Blue',
            ]);

            $repeater->add_control('category', [
                'label'       => esc_html__( 'Category', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default' => 'Web design, Graphics',
            ]);

            $repeater->add_control('link', [
                'label'    => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'     => \Elementor\Controls_Manager::URL,
                'default'  => [
                    'url'         => '#',
                    'is_external' => '',
                ],
            ]);

            $repeater->add_control('image', [
                'label'     => esc_html__( 'Image', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::MEDIA,
            ]);

            $repeater->add_control('accordion_tab_default_active',[
                'label' => esc_html__( 'Active as Default', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
            ]);

            $this->add_control('tabs', [
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                                    [ 'unique_id' => 'id1' , 'tab_title' => 'Ocean Blue', 'category' => 'Web design, Graphics','accordion_tab_default_active' => 'yes' ],
                                    [ 'unique_id' => 'id2' , 'tab_title' => 'Velvet Aqua', 'category' => 'Web design, Graphics' ],
                                    [ 'unique_id' => 'id3' , 'tab_title' => 'Titan Spark', 'category' => 'Web design, Graphics' ]
                                ],
                'title_field' => '{{tab_title}}',
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'box_style', 'Accordion Box', true);

            $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
                'name'        => 'box_border',
                'label'       => esc_html__( 'Box Border', 'studio-fifty-core' ),
                'selector'    => '{{WRAPPER}} .mk-services-accordion',
            ]);

            $this->add_responsive_control('box_border_radius', [
                'label'                 => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type'                  => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units'            => [ 'px', 'em', '%' ],
                'selectors'             => [
                        '{{WRAPPER}} .mk-services-accordion' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'items_style', 'Items', true);

            $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
                'name'        => 'items_border',
                'label'       => esc_html__( 'Items Border', 'studio-fifty-core' ),
                'selector'    => '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-item',
            ]);

            $this->add_responsive_control('items_margin', [
                'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);

            $this->add_responsive_control('items_pading', [
                'label' => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'title_style', 'Title', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .mk-services-accordion-title',
            ]);

            $this->add_control( 'title_tag', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Title HTML Tag', 'studio-fifty-core' ),
                'options'    => mk_arrays('title_tag'),
                'default' => 'h4',
                'selectors' => [
                    '{{WRAPPER}} {{VALUE}}.mk-services-accordion-title' => 'margin:0;',
                ],
            ]);

            $this->add_control('title_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-services-accordion-title' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('title_margin', [
                    'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'selectors' => [
                        '{{WRAPPER}} .mk-services-accordion-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'category_style', 'Category', true);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'category_typography',
                'selector' => '{{WRAPPER}} .mk-services-accordion-category',
            ]);

            $this->add_control('category_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-services-accordion-category' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('category_margin', [
                    'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'selectors' => [
                        '{{WRAPPER}} .mk-services-accordion-category' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_button_style', 'Arrow Button', true);

            $this->add_responsive_control('circle_size',[
                'label'       => esc_html__( 'Circle Size', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-button a' => 'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('arrow_size',[
                'label'       => esc_html__( 'Arrow Size', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px' ],
                'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-button a' => 'font-size:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->start_controls_tabs( 'button_tab_style' );

                $this->start_controls_tab('tab_normal', [
                    'label' => esc_html__( 'Normal', 'studio-fifty-core' ),
                ]);

                    $this->add_control('arrow_color', [
                        'label'     => esc_html__( 'Arrow Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-button a' => 'fill: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('border_color', [
                        'label'     => esc_html__( 'Border Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-button a' => 'border-color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('button_bg', [
                        'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-button a' => 'background: {{VALUE}};',
                        ],
                    ]);

                $this->end_controls_tab();

                $this->start_controls_tab('tab_hover', [
                    'label' => esc_html__( 'Hover', 'studio-fifty-core' ),
                ] );

                    $this->add_control('arrow_hover_color', [
                        'label'     => esc_html__( 'Arrow Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-button a:hover' => 'fill: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('border_hover_color', [
                        'label'     => esc_html__( 'Border Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-button a:hover' => 'border-color: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('button_hover_bg', [
                        'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-button a:hover' => 'background: {{VALUE}};',
                        ],
                    ]);

                $this->end_controls_tab();

            $this->end_controls_tabs();

        $this->end_controls_section();


        mk_elem_start_ctrl($this, 'image_style', 'Image', true);

            $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
                'name'      => 'image_size',
                'label'     => esc_html__( 'Image Size', 'studio-fifty-core' ),
                'default'   => 'full',
            ]);

            $this->add_responsive_control('image_max_height',[
                'label'       => esc_html__( 'Image Max Height', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%','em','vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-image' => 'max-height:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_control('image_position', [
                'label'       => esc_html__( 'Image Position', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::CHOOSE,
                'label_block' => false,
                'default'     => 'top',
                'options'     => [ 'top' => ['title' => esc_html__( 'Top', 'studio-fifty-core' ), 'icon' => 'eicon-v-align-top', ],
                                    'bottom' => ['title' => esc_html__( 'Bottom', 'studio-fifty-core' ),  'icon' => 'eicon-v-align-bottom', ],
                                ],
                'selectors_dictionary'  => [
                    'top'          => 'flex-start',
                    'bottom'       => 'flex-end',
                ],
            ]);

            $this->add_responsive_control('image_border_radius', [
                'label'                 => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type'                  => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units'            => [ 'px', 'em', '%' ],
                'selectors'             => [
                        '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $this->add_responsive_control('image_spacing',[
                'label'       => esc_html__( 'Spacing', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'size_units'  => [ 'px','%','em','vh' ],
                'range'       => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors'   => [
                    '{{WRAPPER}} .mk-services-accordion .mk-services-accordion-item.mk-services-accordion-item-active' => 'gap:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'services_responsive_settings', 'Responsive Settings', true);
            mk_elem_hide_ctrl($this, 'category_responsive_hide', 'Hide Category At', 'none' );
            mk_elem_hide_ctrl($this, 'arrow_responsive_hide', 'Hide Arrow Button At', 'none' );
        $this->end_controls_section();

    }

    protected function render() {

        $settings   = $this->get_settings_for_display();
        $id_int     = substr( $this->get_id_int(), 0, 3 );

        $this->add_render_attribute( 'accordion', [
            'class'             => 'mk-services-accordion mk-services-accordion-img-' . $settings['image_position'],
            'id'                => 'mk-services-accordion-'.esc_attr( $this->get_id() ),
            'data-accordion-id' => esc_attr( $this->get_id() )
        ] );

        $itemHtml = '';
        $i = 1;

        foreach( $settings['tabs'] as $index => $item ) {

            $linkStart = $arrowHtml = $linkEnd = '';

            $tab_count = $index+1;
            $tab_title_setting_key = $this->get_repeater_setting_key('tab_title', 'tabs', $index);
            $tab_content_setting_key = $this->get_repeater_setting_key('accordion_content', 'tabs', $index);

            $tab_title_class    = ['mk-services-accordion-tab-title'];
            $tab_content_class  = ['mk-services-accordion-tab-content'];

            if ( $item['accordion_tab_default_active'] == 'yes' ) {
                $tab_title_class[]      = 'mk-services-accordion-tab-active-default';
                $tab_content_class[]    = 'mk-services-accordion-tab-active-default';
            }

            $this->add_render_attribute( $tab_title_setting_key, [
                'id'                => 'mk-services-accordion-tab-title-' . $id_int . $tab_count,
                'class'             => $tab_title_class,
                'tabindex'          => $id_int . $tab_count,
                'data-tab'          => $tab_count,
                'role'              => 'tab',
                'aria-controls'     => 'mk-services-accordion-tab-content-' . $id_int . $tab_count,
            ]);

            $this->add_render_attribute( $tab_content_setting_key, [
                'id'                => 'mk-services-accordion-tab-content-' . $id_int . $tab_count,
                'class'             => $tab_content_class,
                'data-tab'          => $tab_count,
                'role'              => 'tabpanel',
                'aria-labelledby'   => 'mk-services-accordion-tab-title-' . $id_int . $tab_count,
            ] );

            $unique_id = ( '' != $item['unique_id'] ) ? ' id="'.$item['unique_id'].'"' : '';

            $titleTagSelector = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h4';

            $titleHtml      = ( '' !== $item['tab_title'] ) ? '<'.$titleTagSelector.' class="mk-services-accordion-title">' . $linkStart . $item['tab_title'] . $linkEnd . '</'.$titleTagSelector . '>' : '';
            $categoryHtml   = ( '' !== $item['category'] ) ? '<div class="mk-services-accordion-category swm-hide-'. $settings['category_responsive_hide'] .'">' . $linkStart . $item['category'] . $linkEnd . '</div>' : '';

            if (!empty($item['link']['url'])) {
                $link_key = 'link_' . $i;
                $this->add_link_attributes( $link_key, $item['link'] );
                $linkStart = '<a ' . $this->get_render_attribute_string($link_key) . '>';
                $linkEnd = '</a>';
                $arrowHtml .= '<div class="mk-services-accordion-button swm-hide-'. $settings['arrow_responsive_hide'] .'">' . $linkStart . mk_get_svg_icon( 'arrow', 'swm-svg-services-accordion-icon' ) . $linkEnd . '</div>';
            }

            if (  $settings['image_size_size'] == 'custom' ) {
                $imageTagHtml = '<img '.mk_custom_image_size_html($this, $settings, $item['image'], $item['image']['id'], 'image_size','mk-services-accordion-img-' . $i).' />';
            } else {
                $imageTagHtml = wp_get_attachment_image( $item['image']['id'], $settings['image_size_size']);
            }

            $imageHtml = '<div ' . $this->get_render_attribute_string($tab_content_setting_key) . '><div class="mk-services-accordion-image swm-anim">' . $linkStart . $imageTagHtml . $linkEnd . '</div></div>';

            $content = '<div ' . $this->get_render_attribute_string($tab_title_setting_key) . '>
                                        <div class="mk-services-accordion-title-subtitle">' . $titleHtml . $categoryHtml . '</div>
                                        ' . $arrowHtml . '
                                    </div>';

            if ( $settings['image_position'] === 'top' ) {
                $item_content = $imageHtml . $content;
            } else {
                $item_content = $content . $imageHtml;
            }

            $itemHtml .= '<div class="mk-services-accordion-item swm-anim"' . $unique_id . '>' . $item_content . '</div>';

            $i++;
        }

        echo '<div ' . $this->get_render_attribute_string('accordion') . '>' . $itemHtml . '</div>';

    }


}