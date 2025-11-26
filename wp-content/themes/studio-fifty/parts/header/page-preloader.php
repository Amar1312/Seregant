<?php

if ( swm_customizer_metabox_onoff('swm_page_preloader_on','swm_meta_page_preloader_on','off','default') == 'on' ) {

    $swm_page_preloader_style   = get_theme_mod('swm_page_preloader_style','flow-dots');
    $swm_meta_page_preloader_style = get_post_meta( swm_get_queried_object_id(), 'swm_meta_page_preloader_style', true );
    $swm_meta_page_preloader_on = get_post_meta( swm_get_queried_object_id(), 'swm_meta_page_preloader_on', true );

    if ( !empty($swm_meta_page_preloader_on) && isset($swm_meta_page_preloader_on) && $swm_meta_page_preloader_on != 'default' ) {
        if ( !empty($swm_meta_page_preloader_style) && isset($swm_meta_page_preloader_style) ) {
            $swm_page_preloader_style  = $swm_meta_page_preloader_style;
        }
    }

    get_template_part('parts/loader/' . $swm_page_preloader_style);

}