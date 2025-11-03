<?php

/**
 * @package Bootscore Child
 *
 * @version 6.0.0
 */


// Exit if accessed directly
defined('ABSPATH') || exit;


/**
 * Enqueue scripts and styles
 */
add_action('wp_enqueue_scripts', 'bootscore_child_enqueue_styles');
function bootscore_child_enqueue_styles() {

  // Compiled main.css
  $modified_bootscoreChildCss = date('YmdHi', filemtime(get_stylesheet_directory() . '/assets/css/main.css'));
  wp_enqueue_style('main', get_stylesheet_directory_uri() . '/assets/css/main.css', array('parent-style'), $modified_bootscoreChildCss);

  // style.css
  wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
  
  // custom.js
  // Get modification time. Enqueue file with modification date to prevent browser from loading cached scripts when file content changes. 
  $modificated_CustomJS = date('YmdHi', filemtime(get_stylesheet_directory() . '/assets/js/custom.js'));
  wp_enqueue_script('custom-js', get_stylesheet_directory_uri() . '/assets/js/custom.js', array('jquery'), $modificated_CustomJS, false, true);
}


add_action('wp_head', 'myplugin_ajaxurl');

function myplugin_ajaxurl()
{

    echo '<script type="text/javascript">
           var ajaxurl = "' . admin_url('admin-ajax.php') . '";
         </script>';
}

/* Ajax Load More */

function ajax_load_more()
{
    $post_type = $_POST['post_type'];
    $cat = $_POST['post_cat'];

    $result_array = array();
    $posts_per_page = 9;
    $paged = 0;
    $args = array(
        'post_type' => $post_type,
        'posts_per_page' => $posts_per_page,
        'paged' => $paged,
        'post_status' => 'publish',
    );

    if (isset($_POST['page_number'])) {
        $paged = intval($_POST['page_number']);
        $args['paged'] = $paged; // set new page
    }

    if ( !empty($cat) ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'category',
                'field'    => 'slug', 
                'terms'    => $cat,
            ),
        );
    }

    $query = new WP_Query($args);
    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            get_template_part('template-parts/parts/loop', $post_type);
        }
        $result_array['posts'] = ob_get_clean();
        $result_array['found_posts'] = $query->found_posts;
        $result_array['page_num'] = $paged;
        $result_array['max_num_pages'] = $query->max_num_pages;
    } else {
        $result_array['found_posts'] = 0;
    }

    wp_reset_query();
    wp_send_json_success($result_array);

    exit;

}

add_action('wp_ajax_nopriv_load_more', 'ajax_load_more');
add_action('wp_ajax_load_more', 'ajax_load_more');