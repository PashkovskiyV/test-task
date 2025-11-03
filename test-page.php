<?php
/**
 * Template name: test page
 */

// Exit if accessed directly
defined('ABSPATH') || exit;

get_header();
$num_posts = wp_count_posts()->publish;
$max_pages = $num_posts / 9;


$categories = get_terms(array(
    'taxonomy' => 'category',
    'hide_empty' => false,
    'exclude' => get_cat_ID('Uncategorized'),
));

$active_cat = isset($_GET['category']) ? sanitize_text_field($_GET['category']) : '';


?>
    <main id="primary" class="all-blogs test-page">
        <div class="container">
            <h1><?php echo get_the_title(); ?></h1>
            <div class="buttons-wrapper">
                <div class="button-item"
                    data-cat="">
                    ALL
                </div>
                <?php foreach ($categories as $cat) : ?>
                    <div class="button-item  <?php echo ($cat->slug === $active_cat) ? 'active' : '' ;?>"
                        data-cat="<?php echo esc_html($cat->slug); ?>">
                        <?php echo esc_html($cat->name); ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="blogs-wrapper" id="blog_wrap" data-page="1" data-post="post"
                data-max-pages="<?php echo ceil($max_pages); ?>">
                <div class="blogs-inner" id="blog-result"></div>
                <div class="load-more">
                    <a class="link-btn" href="#">Load More Posts</a>
                </div>
            </div>
        </div>
    </main>

<?php
get_footer();
