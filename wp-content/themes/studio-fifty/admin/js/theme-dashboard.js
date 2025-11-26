(function ($) { $(document).ready(function() {

    'use strict';

    $(".swm-dashboard-setup-box").each( function () {
        if($(this).attr('data-id') === 'closed') {
            $(this).accordion({ header: '.swm-dashboard-toggle-title', collapsible: true, active: false, heightStyle: 'content'  });
        } else {
            $(this).accordion({ header: '.swm-dashboard-toggle-title', collapsible: true, heightStyle: 'content'});
        }
    });

    $('.swm-system-requirements ul > li').each( function () {
        if ( $(this).hasClass('error') ) {
            $('.toplevel_page_swm-theme-panel ul li.wp-first-item').addClass('swm_error_update_systems');
        }
    });

}); })(jQuery);