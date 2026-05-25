<?php

/*

 * petrikor FUNCTIONS

 * @PACKAGE petrikor

 * 

 * TABLE OF CONTENT:

 * ----------------

 * 1. petrikor SETUP

 * 

 * *****************************************************************************

 * ****************************** 1. petrikor SETUP ********************************

 * ************************************************************************** */

$template_directory = get_template_directory() . '/';



require $template_directory . 'inc/functions-admin.php';





/* *******redirections **************************************************** */

function redirect_page()
{



    if (
        isset($_SERVER['HTTPS']) &&

        ($_SERVER['HTTPS'] == 'on' || $_SERVER['HTTPS'] == 1) ||

        isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&

        $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https'
    ) {

        $protocol = 'https://';
    } else {

        $protocol = 'http://';
    }



    $currenturl = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

    $currenturl_relative = wp_make_link_relative($currenturl);



    switch ($currenturl_relative) {



        case '/portfolio':

            $urlto = home_url('/all-portfolio');

            break;



        default:

            return;
    }



    if ($currenturl != $urlto)

        exit(wp_redirect($urlto));
}

add_action('template_redirect', 'redirect_page');

// add_filter('single_template', function ($single) {
//     global $post;
//     if ($post->post_type === 'case_studies' && $post->ID == 3099) {
//         return get_stylesheet_directory() . '/single-case_studies-3099.php';
//     }
//     return $single;
// });

add_filter('single_template', function ($single) {
    global $post;

    if ($post->post_type === 'case_studies') {
        if ($post->ID == 3099) {
            return get_stylesheet_directory() . '/single-case_studies-3099.php';
        }
        if ($post->ID == 3166) {
            return get_stylesheet_directory() . '/single-case_studies-3166.php';
        }
        if ($post->ID == 3217) {
            return get_stylesheet_directory() . '/single-case_studies-3217.php';
        }
        if ($post->ID == 3239) {
            return get_stylesheet_directory() . '/single-case_studies-3239.php';
        }
        if ($post->ID == 3269) {
            return get_stylesheet_directory() . '/single-case_studies-3269.php';
        }
    }
    if ($post->post_type === 'services') {
        if ($post->ID == 3301) {
            // eng
            return get_stylesheet_directory() . '/single-services-3301.php';
        }
        if ($post->ID == 3303) {
            // ar
            return get_stylesheet_directory() . '/single-services-3303.php';
        }
    }

    return $single;
});
/**
 * Case Studies Schema (manual per post)
 * - Adds a meta box to case_studies edit screen
 * - Outputs JSON-LD only on single case_studies
 */

add_action('add_meta_boxes', function () {
    add_meta_box(
        'cs_schema_box',
        'Case Study Schema (JSON-LD)',
        function ($post) {
            wp_nonce_field('cs_schema_save', 'cs_schema_nonce');
            $value = get_post_meta($post->ID, '_cs_schema_jsonld', true);

            echo '<p style="margin:0 0 8px;">Paste JSON only (no <code>&lt;script&gt;</code> tag).</p>';
            echo '<textarea style="width:100%;min-height:260px;font-family:monospace;" name="cs_schema_jsonld">'
                . esc_textarea($value) .
                '</textarea>';
            echo '<p style="margin-top:8px;color:#666;">Tip: Use valid JSON. This will be printed in the page head.</p>';
        },
        'case_studies',
        'normal',
        'high'
    );
});

add_action('save_post_case_studies', function ($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!isset($_POST['cs_schema_nonce']) || !wp_verify_nonce($_POST['cs_schema_nonce'], 'cs_schema_save')) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $json = isset($_POST['cs_schema_jsonld']) ? trim(wp_unslash($_POST['cs_schema_jsonld'])) : '';

    // Save as-is (manual)
    update_post_meta($post_id, '_cs_schema_jsonld', $json);
});

add_action('wp_head', function () {
    if (!is_singular('case_studies')) return;

    $post_id = get_queried_object_id();
    $json = trim((string) get_post_meta($post_id, '_cs_schema_jsonld', true));

    if ($json === '') return;

    // Optional: basic validation (don’t break page if invalid)
    $decoded = json_decode($json, true);
    if (json_last_error() !== JSON_ERROR_NONE) return;

    echo '<script type="application/ld+json">' .
        wp_json_encode($decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
        "</script>\n";
}, 20);
