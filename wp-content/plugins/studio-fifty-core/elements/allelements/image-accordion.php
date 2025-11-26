<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Image_Accordion extends \Elementor\Widget_Base {

    public function get_name()       { return 'mk_image_accordion'; }
    public function get_title()      { return esc_html__( 'Image Accordion', 'studio-fifty-core' ); }
    public function get_icon()       { return 'mk-el-icon eicon-accordion'; }
    public function get_categories() { return ['mk-general-elements']; }
    public function get_keywords()   { return ['mk', 'theme','image','photo','image accordion','accordion' ]; }
    public function get_style_depends() { return [ 'mk-image-accordion' ]; }
    public function get_script_depends() { return [ 'mk-widgets' ]; }

    protected function register_controls() {

        mk_elem_start_ctrl($this, 'content_section', 'Items');

                $this->add_control('layout', [
                    'label' => esc_html__( 'Layout', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::SELECT,
                    'default' => 'horizontal',
                    'options' => [
                        'horizontal' => esc_html__( 'Horizontal', 'studio-fifty-core' ),
                        'vertical'   => esc_html__( 'Vertical', 'studio-fifty-core' ),
                    ],
                ]);

                $repeater = new \Elementor\Repeater();

                $repeater->add_control('image', [
                    'label' => __( 'Choose Image', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::MEDIA,
                    'default' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ]);

                $repeater->add_control('link', [
                    'label' => esc_html__( 'Link', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::URL,
                    'placeholder' => esc_html__( 'https://your-link.com', 'studio-fifty-core' ),
                    'show_external' => true,
                    'default' => [
                        'url' => '',
                        'is_external' => true,
                        'nofollow' => true,
                    ],
                ]);

                $this->add_control('accordion_list',   [
                    'type'    => \Elementor\Controls_Manager::REPEATER,
                    'fields'  => $repeater->get_controls(),
                ]);

            $this->end_controls_section();

            // Additional Option
            mk_elem_start_ctrl($this, 'content_additional_option', 'Settings');

                $this->add_responsive_control('accordion_item_spacing', [
                    'label'   => esc_html__( 'Item Spacing', 'studio-fifty-core' ),
                    'type'    => \Elementor\Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 250,
                        ],
                        '%' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'size_units' => [ 'px','vh' ],
                    'selectors'  => [
                        '{{WRAPPER}} .mk-image-accordion-horizontal .mk-image-accordion-item + .mk-image-accordion-item' => 'margin-left: {{SIZE}}{{UNIT}};',
                        '{{WRAPPER}} .mk-image-accordion-vertical .mk-image-accordion-item + .mk-image-accordion-item' => 'margin-top: {{SIZE}}{{UNIT}};',
                    ],
                ]);

                $this->add_control('accordion_item_data_grow', [
                    'label'   => esc_html__( 'Data Expandable column', 'studio-fifty-core' ),
                    'type'    => \Elementor\Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 250,
                        ],
                    ],
                    'size_units' => [ 'px' ],
                ]);

                $this->add_control('active_item_number', [
                    'label' => __( 'Active Item No', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::NUMBER,
                    'min' => 1,
                    'step' => 1,
                ]);

                $this->add_responsive_control('slider_height', [
                    'label'   => esc_html__( 'Height', 'studio-fifty-core' ),
                    'type'    => \Elementor\Controls_Manager::SLIDER,
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 2000,
                        ],
                        '%' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'size_units' => [ '%', 'px' ],
                    'selectors'  => [
                        '{{WRAPPER}} .mk-image-accordion' => 'height: {{SIZE}}{{UNIT}};',
                    ],
                ]);

                $this->add_responsive_control('image_radius', [
                    'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .mk-image-accordion .mk-image-accordion-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]);


            $this->end_controls_section();

        }

        protected function render( $instance = [] ) {
            $settings   = $this->get_settings_for_display();
            $accordion_list = $this->get_settings_for_display('accordion_list');
            $activenum = (!empty( $settings['active_item_number'] ) ? $settings['active_item_number'] : 1 );
            $datagrow = ( !empty( $settings['accordion_item_data_grow']['size'] ) ? $settings['accordion_item_data_grow']['size'] : 2 );

            $this->add_render_attribute( 'area_attr', 'class', 'mk-image-accordion mk-image-accordion-'.$settings['layout'] );
            $this->add_render_attribute( 'area_attr', 'data-grow', $datagrow );

                echo '<div ' . $this->get_render_attribute_string( 'area_attr' ) . '>';

                    $i = 0;
                    foreach ( $accordion_list as $accordion ) {
                        $bg_image = !empty( $accordion['image']['url'] ) ? 'style=background-image:url('.$accordion['image']['url'].')' : '';
                        $i++;
                        $active = ( $i == $activenum ) ? 'active' : '';
                        $item_link = '';

                        if ( ! empty( $accordion['link']['url'] ) ) {
                            $link_key = 'link_' . $i;

                            $this->add_link_attributes( $link_key, $accordion['link'] );

                            $item_link .= '<a class="mk-image-accordion-link" ' . $this->get_render_attribute_string( $link_key ) . '></a>';
                        }

                        echo '<div class="mk-image-accordion-item ' . esc_attr( $active ) . '">
                            <div class="mk-image-accordion-item-inner" ' . esc_attr( $bg_image ) . '>' . $item_link . '
                            </div>
                        </div>';

                    }

                echo '</div>';
        }

}