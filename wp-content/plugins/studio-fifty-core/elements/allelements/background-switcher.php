<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Background_Switcher extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_background_switcher'; }
    public function get_title()          { return esc_html__( 'Background Switcher', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-background'; }
    public function get_categories()     { return [ 'mk-general-elements' ]; }
    public function get_keywords()       { return [ 'mk', 'theme', 'background', 'switcher', 'gallery', 'services' ]; }
    public function get_style_depends()  { return ['mk-core-main']; }
    public function get_script_depends() { return [ 'mk-widgets' ]; }

    protected function register_controls() {

        mk_elem_start_ctrl($this, 'general_settings', 'General Content');

            $repeater = new \Elementor\Repeater();

            $repeater->add_control('title_text', [
                'label'       => esc_html__( 'Title', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('Title','studio-fifty-core')
            ]);

            $repeater->add_control('category', [
                'label'       => esc_html__( 'Category', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('Photography','studio-fifty-core')
            ]);

            $repeater->add_control('content_text', [
                'label'       => esc_html__( 'Text', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
            ]);

            $repeater->add_control('list_image', [
                'label'       => esc_html__( 'Image', 'studio-fifty-core' ),
                'label_block' => true,
                'type'        => \Elementor\Controls_Manager::MEDIA,
                'separator'             => 'before',
                'default'     => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                 ],
            ]);

            $repeater->add_control('link', [
                'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'label_block' => true,
                'separator'   => 'before',
                'placeholder' => esc_html__( 'http://your-link.com', 'studio-fifty-core' ),
            ]);

            $repeater->add_control('set_active_item',[
                'label'   => esc_html__( 'Set Active Item', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
            ]);

            $this->add_control('list_items', [
                'label' => esc_html__( 'List Items', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['title_text' => "Creative", 'category' => "Images", 'set_active_item' => 'no', 'content_text' => 'Fusce accumsan tincint erat ersallis risus ullamcoer are euoled vehicula massa cursus bibendum msan '],
                    ['title_text' => "Shooting", 'category' => "Animation", 'set_active_item' => 'no', 'content_text' => 'Fusce accumsan tincint erat ersallis risus ullamcoer are euoled vehicula massa cursus bibendum msan '],
                    ['title_text' => "Branding", 'category' => "Videos", 'set_active_item' => 'yes', 'content_text' => 'Fusce accumsan tincint erat ersallis risus ullamcoer are euoled vehicula massa cursus bibendum msan '],
                    ['title_text' => "Portraits", 'category' => "Designing", 'set_active_item' => 'no', 'content_text' => 'Fusce accumsan tincint erat ersallis risus ullamcoer are euoled vehicula massa cursus bibendum msan '],
                    ['title_text' => "Printing", 'category' => "Marketing", 'set_active_item' => 'no', 'content_text' => 'Fusce accumsan tincint erat ersallis risus ullamcoer are euoled vehicula massa cursus bibendum msan '],
                ],
                'title_field' => '{{{ title_text }}}',
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_items_style', 'Background Images', true);

            $this->add_responsive_control('row_height',[
                'label'     => esc_html__( 'Background Section Height', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'vh' ],
                'default' => ['unit' => 'vh', 'size' => 70, ],
                'range'     => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'selectors' => [
                    '{{WRAPPER}} .mk-background-switcher .bg-switcher-images' => 'height:{{SIZE}}{{UNIT}};',
                    '(tablet){{WRAPPER}} .mk-background-switcher .bg-switcher-items .bg-switcher-item' => 'height:{{SIZE}}{{UNIT}};',
                    '(mobile){{WRAPPER}} .mk-background-switcher .bg-switcher-items .bg-switcher-item' => 'height:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
                'name'                  => 'image',
                'label'                 => esc_html__( 'Image Size', 'studio-fifty-core' ),
                'default'               => 'full',
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'tab_items_style', 'Tabs', true);

            $this->add_control('items_width',[
                'label'     => esc_html__( 'Width', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'vh','%' ],
                'range'     => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'default' => ['size' => 385, 'unit' => 'px'],
                'selectors' => [
                    '{{WRAPPER}} .mk-background-switcher .bg-switcher-item' => 'width:{{SIZE}}{{UNIT}}; max-width:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_control('tabs_padding',[
                'label'     => esc_html__( 'Left and Right Space', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'vh','%' ],
                'range'     => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'selectors' => [
                    '{{WRAPPER}} .mk-background-switcher .bg-switcher-items' => 'width:calc(100% - {{SIZE}}{{UNIT}});',
                ],
            ]);

            $this->add_control('tabs_bottom_space',[
                'label'     => esc_html__( 'Bottom Space', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'vh','%' ],
                'range'     => ['px' => ['min' => 0, 'max' => 1000, ] ],
                'selectors' => [
                    '{{WRAPPER}} .mk-background-switcher .bg-switcher-items' => 'margin-bottom:{{SIZE}}{{UNIT}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_titles_style', 'Title', true);

            $this->add_control('heading_title_style', [
                'label'      => esc_html__( 'Title', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::HEADING,
                'separator'  => 'before',
            ]);

            $this->add_responsive_control('tab_title_max_width',[
                'label'     => esc_html__( 'Tab Title Max Width', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px'],
                'default' => ['unit' => 'px', 'size' => 150, ],
                'range'     => ['px' => ['min' => 0, 'max' => 2000, ] ],
                'selectors' => [
                    '{{WRAPPER}} .bg-switcher-title' => 'max-width:{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(),
                [
                    'name'     => 'title_typography',
                    'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                    'selector' => '{{WRAPPER}} .bg-switcher-title',
                ]
            );

            $this->add_control( 'title_tag', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Title HTML Tag', 'studio-fifty-core' ),
                'options'    => mk_arrays('title_tag'),
                'default' => 'h4',
                'selectors' => [
                    '{{WRAPPER}} {{VALUE}}.bg-switcher-title' => 'margin:0;',
                ],
            ]);

            $this->add_control('title_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .bg-switcher-title,{{WRAPPER}} .bg-switcher-title a' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('title_active_color', [
                'label'     => esc_html__( 'Active Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .bg-switcher-item:hover .bg-switcher-title,
                    {{WRAPPER}} .bg-switcher-item:hover .bg-switcher-title a,
                    {{WRAPPER}} .bg-switcher-item.active-item .bg-switcher-title,
                    {{WRAPPER}} .bg-switcher-item.active-item .bg-switcher-title a' => 'color: {{VALUE}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_categorys_style', 'Category', true);

            $this->add_control('heading_category_style', [
                'label'      => esc_html__( 'Category', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::HEADING,
                'separator'  => 'before',
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(),
                [
                    'name'     => 'category_typography',
                    'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                    'selector' => '{{WRAPPER}} .bg-switcher-category',
                ]
            );

            $this->add_control('category_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .bg-switcher-category,{{WRAPPER}} .bg-switcher-category a' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('category_active_color', [
                'label'     => esc_html__( 'Active Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .bg-switcher-item:hover .bg-switcher-category,
                    {{WRAPPER}} .bg-switcher-item:hover .bg-switcher-category a,
                    {{WRAPPER}} .bg-switcher-item.active-item .bg-switcher-category,
                    {{WRAPPER}} .bg-switcher-item.active-item .bg-switcher-category a' => 'color: {{VALUE}};',
                ],
            ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'section_content_style', 'Text', true);

            $this->add_control('text_height', [
                'label'        => esc_html__( 'Height', 'studio-fifty-core' ),
                'type'         => \Elementor\Controls_Manager::SELECT,
                'default'      => 'custom',
                'prefix_class' => 'bd-switcher-text-height-',
                'options' => [  'auto' => esc_html__( 'Auto', 'studio-fifty-core' ),
                                'custom' => esc_html__( 'Custom', 'studio-fifty-core' )
                             ]
            ]);

            $this->add_control('text_custom_height',[
                'label'     => esc_html__( 'Custom Height', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px'],
                'default' => ['unit' => 'px', 'size' => 137, ],
                'range'     => ['px' => ['min' => 0, 'max' => 500, ] ],
                'condition' => [ 'text_height' => 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .bg-switcher-content-bottom' => 'height: {{SIZE}}{{UNIT}}; max-height: {{SIZE}}{{UNIT}}; top: -{{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_control('text_custom_width',[
                'label'     => esc_html__( 'Custom Width', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px'],
                'default' => ['unit' => 'px', 'size' => 345, ],
                'range'     => ['px' => ['min' => 0, 'max' => 500, ] ],
                'condition' => [ 'text_height' => 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .bg-switcher-content-bottom' => 'width: {{SIZE}}{{UNIT}}; max-width: {{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'content_typography',
                'label'    => esc_html__( 'Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-background-switcher .bg-switcher-text',
            ]);

            $this->add_control('content_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-background-switcher .bg-switcher-text' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_responsive_control('hover_content_padding', [
                'label'      => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                        '{{WRAPPER}} .mk-background-switcher .bg-switcher-content-bottom .bg-switcher-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $this->add_control('hover_content_bg_color', [
                'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-background-switcher .bg-switcher-item .bg-switcher-content-bottom' => 'background: {{VALUE}};',
                ],
            ]);

            $this->add_control('text_border_radius',[
                'label'     => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px'],
                'range'     => ['px' => ['min' => 0, 'max' => 100, ] ],
                'selectors' => [
                    '{{WRAPPER}} .mk-background-switcher .bg-switcher-item .bg-switcher-content-bottom' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]);


        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'counter_style', 'Counter / Arrow', true);

        $this->add_control('counter_on',[
            'label'   => esc_html__( 'Show Counter', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('counter_color', [
            'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'condition' => ['counter_on' => 'yes'],
            'selectors' => [
                '{{WRAPPER}} .mk-background-switcher .bg-switcher-item .bg-switcher-counter,
                {{WRAPPER}} .mk-background-switcher .bg-switcher-item .bg-switcher-counterLink,
                {{WRAPPER}} .mk-background-switcher .bg-switcher-item .bg-switcher-counterLink a,
                {{WRAPPER}} .mk-background-switcher .bg-switcher-item .bg-switcher-counterLink.empty-link .bg-switcher-counter' => 'color: {{VALUE}}; fill: {{VALUE}};',
                '{{WRAPPER}} .mk-background-switcher .bg-switcher-counterLink' => 'border-color: {{VALUE}};'
            ],
        ]);

        $this->add_control('counter_active_color', [
            'label'     => esc_html__( 'Active Item - Color', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'condition' => ['counter_on' => 'yes'],
            'selectors' => [
                '{{WRAPPER}} .mk-background-switcher .bg-switcher-item.active-item .bg-switcher-counterLink,
                {{WRAPPER}} .mk-background-switcher .bg-switcher-item.active-item .bg-switcher-counterLink a,
                {{WRAPPER}} .mk-background-switcher .bg-switcher-item:hover .bg-switcher-counterLink,
                {{WRAPPER}} .mk-background-switcher .bg-switcher-item:hover .bg-switcher-counterLink a,
                {{WRAPPER}} .mk-background-switcher .bg-switcher-item.active-item .bg-switcher-counterLink.empty-link .bg-switcher-counter' => 'color: {{VALUE}}; fill: {{VALUE}};'
            ],
        ]);

        $this->add_control('counter_bg', [
            'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'condition' => ['counter_on' => 'yes'],
            'selectors' => [
                '{{WRAPPER}} .mk-background-switcher .bg-switcher-item.active-item .bg-switcher-counterLink,
                {{WRAPPER}} .mk-background-switcher .bg-switcher-item:hover .bg-switcher-counterLink' => 'background: {{VALUE}}; border-color: {{VALUE}}',
            ],
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'slider_responsive_settings', 'Responsive Settings', true);

            $this->add_control('title_responsive_hide', [
                'label'        => esc_html__( 'Hide Title At', 'studio-fifty-core' ),
                'type'         => \Elementor\Controls_Manager::SELECT,
                'default'      => 'none',
                'options' => mk_arrays('responsive_support')
            ]);

            $this->add_control('counter_responsive_hide', [
                'label'        => esc_html__( 'Hide Counter At', 'studio-fifty-core' ),
                'type'         => \Elementor\Controls_Manager::SELECT,
                'default'      => 'none',
                'options' => mk_arrays('responsive_support')
            ]);

            $this->add_control('text_responsive_hide', [
                'label'        => esc_html__( 'Hide Text At', 'studio-fifty-core' ),
                'type'         => \Elementor\Controls_Manager::SELECT,
                'default'      => 'mobile',
                'options' => mk_arrays('responsive_support')
            ]);

        $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();
        $i = 1;

        $articles_list = $bg_images = '';

        $title_responsive_hide   = 'swm-hide-'. $settings['title_responsive_hide'];
        $counter_responsive_hide = 'swm-hide-'. $settings['counter_responsive_hide'];
        $text_responsive_hide    = 'swm-hide-'. $settings['text_responsive_hide'];

        foreach ( $settings['list_items'] as $index => $item ) :

            $link_start = $link_end = $title = $category = $switcher_link = $tabArrow = $couterCircle = '';

            $tabNo = ( $i < 10 ) ? '0' . $i : $i;

            if ( ! empty( $item['link']['url'] ) ) {

                $link_key = 'link_' . $i;

                $this->add_render_attribute( $link_key, 'href', $item['link']['url'] );

                if ( $item['link']['is_external'] ) {
                    $this->add_render_attribute( $link_key, 'target', '_blank' );
                }

                if ( $item['link']['nofollow'] ) {
                    $this->add_render_attribute( $link_key, 'rel', 'nofollow' );
                }

                $link_start = '<a ' . $this->get_render_attribute_string( $link_key ) . '>';
                $link_end   = '</a>';

                $this->add_render_attribute( $link_key, 'class', 'bg-switcher-link' );

                $switcher_link = '<span class="bg-switcher-link"><a ' . $this->get_render_attribute_string( $link_key ) . '">' . mk_get_svg_icon( 'arrow', 'swm-svg-bg-switcher-link-icon' ) . '</a></span>';

            }

            if ( empty( $item['link']['url'] ) ) {
                $counterLink = '<div class="bg-switcher-counterLink empty-link ' . $counter_responsive_hide . '">';
            } else {
                $counterLink = '<div class="bg-switcher-counterLink ' . $counter_responsive_hide . '">';
            }

            if ( '' !== ( $settings['counter_on'] ) ) {
                $tabArrow = '<span class="bg-swither-counter">' . $tabNo . '</span>';
                $couterCircle =  $counterLink . '<span class="bg-switcher-counter">' . $tabArrow . '</span>' . $switcher_link . '</div>';
            }

            if ( ! empty( $item['title_text'] ) ) {

                $titleTagSelector = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h4';

                $title = '<'.$titleTagSelector.' class="bg-switcher-title">' . $link_start . $item['title_text'] . $link_end . '</'.$titleTagSelector . '>';
            }

            if ( ! empty( $item['category'] ) ) {
                $category = '<div class="bg-switcher-category">' . $link_start . $item['category'] . $link_end . '</div>';
            }

            $active_item = ('yes' == $item['set_active_item']) ? ' active-item' : '';

            $imgUrl = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $item['list_image']['id'], 'image', $settings );

            if ('' != $imgUrl) {
                $bg_images .= '<div id="tab-'.$i.'" class="bg-switcher-image'.$active_item.'" style="background-image:url('.$imgUrl.');"></div>';
            }

            $articles_list .= '<article class="bg-switcher-item' . $active_item . '" data-index="tab-'.$i.'">

                                    <div class="bg-switcher-item-image" style="background-image:url('.$imgUrl.');"></div>

                                    <div class="bg-switcher-content">
                                        <div class="bg-switcher-content-top">
                                            ' . $couterCircle . '
                                            <div class="bg-switcher-titleSubtitle ' . $title_responsive_hide . '">' . $title . $category . '</div>
                                        </div>
                                    </div>

                                    <div class="bg-switcher-content-bottom ' . $text_responsive_hide . '">
                                        <div class="bg-switcher-text">' . $item['content_text'] . '</div>
                                    </div>

                                </article>';
            $i++;
        endforeach;
        ?>
        <div class="mk-background-switcher">
            <div class="bg-switcher-items">
                <?php echo $articles_list; ?>
            </div>
            <div class="bg-switcher-images">
                <?php echo $bg_images; ?>
            </div>
        </div>
        <?php

    }

}