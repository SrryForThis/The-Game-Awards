<?php
/**
 * Plugin Name: VIVES Gaming Facts Heading
 * Description: Uses the saved Gaming Facts page content with the shared header and footer, instead of the old blog template.
 * Version: 1.1.0
 */
if (!defined('ABSPATH')) { exit; }

function vives_gaming_facts_is_view() {
    return is_page(57) || (is_home() && (int) get_option('page_for_posts') === 57);
}

add_shortcode('vives_gaming_facts_content', function () {
    if (!vives_gaming_facts_is_view()) { return ''; }
    $page = get_post(57);
    if (!$page || $page->post_type !== 'page' || $page->post_status !== 'publish' || post_password_required($page)) {
        return '';
    }
    return do_blocks($page->post_content);
});

add_filter('template_include', function ($template) {
    if (is_admin() || is_feed() || is_embed() || !vives_gaming_facts_is_view() || !wp_is_block_theme()) {
        return $template;
    }
    $canvas = ABSPATH . WPINC . '/template-canvas.php';
    if (!is_readable($canvas)) { return $template; }

    global $_wp_current_template_content;
    $_wp_current_template_content = <<<'BLOCKS'
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->
<!-- wp:group {"tagName":"main","align":"full","layout":{"type":"constrained"},"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"32px","bottom":"40px","left":"24px","right":"24px"},"blockGap":"0"}}} -->
<main class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:32px;padding-right:24px;padding-bottom:40px;padding-left:24px">
<!-- wp:heading {"level":1,"align":"wide","style":{"typography":{"fontSize":"clamp(2rem,4vw,3rem)","fontWeight":"700"}}} -->
<h1 class="wp-block-heading alignwide" style="font-size:clamp(2rem,4vw,3rem);font-weight:700">Gaming Facts</h1>
<!-- /wp:heading -->
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:shortcode -->
[vives_gaming_facts_content]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->
<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
BLOCKS;
    return $canvas;
}, 99);
