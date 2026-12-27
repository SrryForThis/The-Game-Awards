<?php
/**
 * Plugin Name: VIVES Games Catalog Style
 * Description: Responsive game archive and single game styling.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) { exit; }
add_action('wp_head', function () {
    if (!is_post_type_archive('videogames') && !is_tax('game_genre') && !is_singular('videogames')) { return; }
    ?>
    <style id="vives-games-catalog-style">
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-query .wp-block-post-template {
      display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px!important;align-items:stretch;padding:0!important;list-style:none!important;
    }
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-query .wp-block-post-template > li {
      margin:0!important;min-width:0;background:#1e1e1e;border:1px solid #363636;border-radius:14px;overflow:hidden;padding:0 0 18px!important;display:flex;flex-direction:column;transition:transform .18s,border-color .18s,box-shadow .18s;
    }
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-query .wp-block-post-template > li:hover {transform:translateY(-3px);border-color:#e83020;box-shadow:0 12px 28px #0005}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template .wp-block-post-featured-image {
      aspect-ratio:16/10;width:100%;margin:0 0 16px!important;overflow:hidden;border-radius:0!important;background:#282828;
    }
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template .wp-block-post-featured-image a {display:block;width:100%;height:100%}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template .wp-block-post-featured-image img {width:100%!important;height:100%!important;object-fit:cover!important;display:block;border-radius:0!important}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template :is(.wp-block-post-title,.wp-block-post-excerpt,.wp-block-post-terms,.wp-block-read-more,.wp-block-post-date) {margin:8px 17px!important}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template .wp-block-post-title {font-size:clamp(17px,1.5vw,22px)!important;line-height:1.28;overflow-wrap:anywhere}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template .wp-block-post-title a {text-decoration:none;color:#f5f5f5}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template .wp-block-post-title a:hover {color:#ff6759}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template .wp-block-post-excerpt {color:#c6c6c6;font-size:14px;line-height:1.5}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template .wp-block-post-excerpt__excerpt {display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:3;overflow:hidden}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template .wp-block-post-terms {font-size:12px;color:#ff796a;font-weight:650}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template .wp-block-post-terms a {color:inherit;text-decoration:none}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template .wp-block-post-date {font-size:12px;color:#a6a6a6}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-query-pagination {gap:12px;margin:36px 0!important;flex-wrap:wrap}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-query-pagination-numbers .page-numbers {display:inline-flex;align-items:center;justify-content:center;min-width:38px;min-height:38px;margin:3px;padding:5px 10px;border:1px solid #444;border-radius:8px;text-decoration:none}
    body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-query-pagination-numbers .current {background:#e83020;border-color:#e83020;color:white}
    body.single-videogames .vives-game-main {padding:clamp(24px,4vw,48px) 24px 64px!important}
    body.single-videogames .vives-game-cover {margin:0!important;background:#1c1c1c;border-radius:14px;overflow:hidden}
    body.single-videogames .vives-game-cover img {width:100%;height:auto;max-height:520px;object-fit:contain;display:block}
    body.single-videogames .vives-game-info,body.single-videogames .vives-game-reviews {border:1px solid #383838;background:#1c1c1c;border-radius:14px;padding:clamp(20px,3vw,34px)!important}
    body.single-videogames .vives-game-info .wp-block-post-terms a {display:inline-block;background:#352522;border:1px solid #693a32;color:#ff8c7d;padding:5px 12px;border-radius:20px;text-decoration:none;font-size:13px;font-weight:600;margin:3px 4px 3px 0}
    body.single-videogames .vives-game-info .wp-block-post-content {line-height:1.7;color:#ddd}
    body.single-videogames .vives-game-info .wp-block-post-content a {color:#ff8273}
    body.single-videogames .vives-game-reviews .comment-respond {padding:0!important;border:0!important;background:transparent!important}
    @media(max-width:1100px){body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-query .wp-block-post-template {grid-template-columns:repeat(3,minmax(0,1fr))}}
    @media(max-width:760px){body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-query .wp-block-post-template {grid-template-columns:repeat(2,minmax(0,1fr));gap:12px!important}}
    @media(max-width:400px){body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-query .wp-block-post-template {grid-template-columns:1fr}}
    @media(prefers-reduced-motion:reduce){body:is(.post-type-archive-videogames,.tax-game_genre) .wp-block-post-template > li {transition:none!important;transform:none!important}}
    </style>
    <?php
}, 99);
