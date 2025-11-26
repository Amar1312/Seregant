<?php
if ( get_theme_mod('swm_reading_progressbar_on','on') == 'on' ) {

    $swm_display_progressbar = 'hide';
    $swm_progressbar_view = get_theme_mod('swm_reading_progressbar_view','global');

    if ( $swm_progressbar_view == 'global' ) {
        $swm_display_progressbar = 'show';
    } elseif ( ('post' === $swm_progressbar_view && is_single()) ) {
        $swm_display_progressbar = 'show';
    } elseif ( ('page' === $swm_progressbar_view && is_page()) ) {
        $swm_display_progressbar = 'show';
    }

    if ( $swm_display_progressbar == 'show' ) {

        echo '<div class="swm-reading-progress-bar-container">
                <div class="swm-reading-progress-bar swm-mybar" id="swm-mybar" style="height:' . intval(get_theme_mod('swm_reading_progressbar_height','5')) . 'px;background-color:var('.get_theme_mod('swm_reading_progressbar_color','--swm-color-dark-1').');"></div>
            </div>';
    }

}