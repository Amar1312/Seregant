<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Full_Screen_Menu extends \Elementor\Widget_Base {

    public function get_name()       { return 'mk_full_screen_menu'; }
    public function get_title()      { return esc_html__( 'Full Screen Menu', 'studio-fifty-core' ); }
    public function get_icon()       { return 'mk-el-icon eicon-menu-toggle'; }
    public function get_categories() { return ['mk-sections-elements']; }
    public function get_keywords()   { return [ 'theme','menu','navigation','mega','dropdown','overlay','mobile' ]; }
    public function get_style_depends() { return ['mk-core-main']; }
    public function get_script_depends() { return [ 'mk-widgets' ]; }

    protected function register_controls() {

        // menu
        mk_elem_start_ctrl($this, 'main_links_style', 'Main Links');

            $this->add_control('menu_list_select', [
                'label' => esc_html__( 'Select Menu', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => mk_wp_menu_names_list(),
            ]);

            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name' => 'main_links_typography',
                'label' => esc_html__( 'Typography', 'studio-fifty-core' ),
                'selector' => '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li > a,
                {{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li',
            ]);

            $this->add_responsive_control('main_links_space', [
                'label' => esc_html__( 'Space Between Two Items', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px','em','%' ],
                'range'      => ['px' => ['min'  => 0, 'max'  => 100, 'step' => 1]],
                'selectors' => [
                    '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li > a' => 'margin-top: {{SIZE}}{{UNIT}}; margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]);

            $this->add_control('links_color',[
                'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li > a' => 'color: {{VALUE}};',
                ],
            ]);

            $this->add_control('links_hover_color',[
                'label' => esc_html__( 'Hover/Active Color', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li:hover > a,
                     {{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li.swm-m-active > a,
                     {{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li.mk-fs-active > a' => 'color: {{VALUE}};',
                ],
            ]);

        $this->end_controls_section();

         mk_elem_start_ctrl($this, 'sublinks_style', 'Sub Links');

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'sub_links_typography',
            'label' => esc_html__( 'Typography', 'studio-fifty-core' ),
            'selector' => '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list ul li > a',
        ]);

        $this->add_responsive_control('sublinks_space', [
            'label' => esc_html__( 'Space', 'studio-fifty-core' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px','em','%' ],
            'range'      => ['px' => ['min'  => 0, 'max'  => 100, 'step' => 1]],
            'selectors' => [
                '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list ul li > a' => 'margin-top: {{SIZE}}{{UNIT}}; margin-bottom: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control('sublinks_color',[
            'label' => esc_html__( 'Color', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list ul li > a' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('sublinks_hover_color',[
            'label' => esc_html__( 'Hove/Active Color', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list ul li:hover > a,
                 {{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list ul li.active a,
                 {{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li.swm-m-active li.current-menu-item a' => 'color: {{VALUE}};',
            ],
        ]);

        $this->end_controls_section();

        mk_elem_start_ctrl($this, 'dropdown_indicator_style', 'Dropdown Indicator');

            $this->add_control('indicator_on', [
                'label'        => esc_html__( 'Dropdown Indicator', 'renix-core' ),
                'type'         => \Elementor\Controls_Manager::SELECT,
                'default'      => 'no',
                'options' => [  'yes' => esc_html__( 'Yes', 'renix-core' ),
                                'no' => esc_html__( 'No', 'renix-core' ),
                             ]
            ]);

            $this->start_controls_tabs( 'menu_links_indicator_tab_styles' );

                $this->start_controls_tab('menu_links_indicator_tab', [ 'label' => esc_html__( 'Main Links', 'studio-fifty-core' ), 'condition'  => ['indicator_on' => 'yes'] ]);

                    $this->add_responsive_control('main_links_indicator_size', [
                        'label'      => esc_html__( 'Size', 'studio-fifty-core' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => [ 'px','em' ],
                        'range'      => ['px' => ['min'  => 0, 'max'  => 150, 'step' => 1]],
                        'condition'  => ['indicator_on' => 'yes'],
                        'selectors'  => ['{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list li a.menu-indicator-icon span span svg.swm-svg-submenu-indicator' => 'font-size: {{SIZE}}{{UNIT}};'],
                    ]);

                    $this->add_responsive_control('indicator_margin', [
                        'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                        'type' => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', 'em', '%' ],
                        'condition'  => ['indicator_on' => 'yes'],
                        'selectors' => [
                            '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list li a.menu-indicator-icon span span svg.swm-svg-submenu-indicator' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                    ]);

                    $this->add_control('overlay_indicator_color',[
                        'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li > a.menu-indicator-icon span span svg.swm-svg-submenu-indicator' => 'fill: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('overlay_indicator_hover_color',[
                        'label' => esc_html__( 'Hover/Active Color', 'studio-fifty-core' ),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li:hover > a.menu-indicator-icon span span svg.swm-svg-submenu-indicator,
                             {{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li.swm-m-active > a.menu-indicator-icon span span svg.swm-svg-submenu-indicator,
                             {{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list > li.mk-fs-active > a.menu-indicator-icon span span svg.swm-svg-submenu-indicator' => 'fill: {{VALUE}};',
                        ],
                    ]);

                $this->end_controls_tab();

                $this->start_controls_tab('sub_links_indicator_tab', [ 'label' => esc_html__( 'Sub Links', 'studio-fifty-core' ), 'condition'  => ['indicator_on' => 'yes'] ]);

                    $this->add_responsive_control('sub_links_indicator_size', [
                        'label'      => esc_html__( 'Size', 'studio-fifty-core' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => [ 'px','em' ],
                        'range'      => ['px' => ['min'  => 0, 'max'  => 150, 'step' => 1]],
                        'condition'  => ['indicator_on' => 'yes'],
                        'selectors'  => ['{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list ul li.menu-item-has-children a.menu-indicator-icon span span svg.swm-svg-submenu-indicator' => 'font-size: {{SIZE}}{{UNIT}};'],
                    ]);

                    $this->add_responsive_control('indicator_sublevel_margin', [
                        'label' => esc_html__( 'Margin', 'studio-fifty-core' ),
                        'type' => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', 'em', '%' ],
                        'condition'  => ['indicator_on' => 'yes'],
                        'selectors' => [
                            '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list ul li.menu-item-has-children a.menu-indicator-icon span span svg.swm-svg-submenu-indicator' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                    ]);

                    $this->add_control('overlay_indicator_sub_color',[
                        'label' => esc_html__( 'Color', 'studio-fifty-core' ),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list ul li.menu-item-has-children > a.menu-indicator-icon span span svg.swm-svg-submenu-indicator' => 'fill: {{VALUE}};',
                        ],
                    ]);

                    $this->add_control('overlay_indicator_sub_hover_color',[
                        'label' => esc_html__( 'Hover/Active Color', 'studio-fifty-core' ),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list ul li:hover > a.menu-indicator-icon span span svg.swm-svg-submenu-indicator,
                             {{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list ul li.swm-m-active > a.menu-indicator-icon span span svg.swm-svg-submenu-indicator,
                             {{WRAPPER}} .mk-fullscreen-menu ul.mk-fullscreen-menu-list ul li.mk-fs-active > a.menu-indicator-icon span span svg.swm-svg-submenu-indicator' => 'fill: {{VALUE}};',
                        ],
                    ]);

                $this->end_controls_tab();

            $this->end_controls_tabs();

          $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();

            $menu_list_items = $settings['menu_list_select'];

            if ( $menu_list_items != '' ) {

                $nav_menu = ! empty( $settings['menu_list_select'] ) ? wp_get_nav_menu_object( $settings['menu_list_select'] ) : false;
                if ( ! $nav_menu ) { return; }

                $nav_menu_args = array(
                    'fallback_cb' => '',
                    'menu_class'  => 'mk-fullscreen-menu-list',
                    'menu'        => $nav_menu,
                    'depth'       => 0,
                    'echo'        => false,
                    'link_before' => '<span><span>',
                    'link_after' => '</span></span>'
                );

                echo '<div class="mk-fullscreen-menu mk-fullscreen-menu-indicator-' . $settings['indicator_on'] . '">' . wp_nav_menu( $nav_menu_args ) . '</div>';

            }

    }

}