<?php
/**
 * Plugin Name: VIVES Home Gaming Atmosphere
 * Description: Home page styling for the awards spotlight and gaming challenge.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) exit;
add_action('wp_head',function(){
 if(!is_front_page()) return;
 ?>
 <style id="vives-home-gaming-atmosphere">
 .gaming-hero{position:relative;overflow:hidden;background:radial-gradient(ellipse at 10% 45%,#45201d 0%,#1d1515 40%,#131313 75%)!important;border-bottom:1px solid #5b2b26;isolation:isolate}
 .gaming-hero .wp-block-media-text__content{padding:clamp(28px,5vw,76px)!important;position:relative;z-index:2}
 .gaming-hero .wp-block-media-text__content h1{font-size:clamp(2.6rem,6vw,5.5rem)!important;line-height:1.04;letter-spacing:-.045em}
 .gaming-hero .wp-block-media-text__content > p:first-child{letter-spacing:.14em;font-size:12px;font-weight:800;color:#ff796a!important}
 .gaming-hero .wp-block-media-text__media{position:relative;height:100%;min-height:320px}
 .gaming-hero .wp-block-media-text__media img{display:block;width:100%;height:100%;object-fit:cover;border-radius:0}
 .gaming-hero .wp-block-media-text__media:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,#1d1515 0%,transparent 34%);pointer-events:none}
 .gaming-hero .wp-block-button__link{transition:box-shadow .2s,transform .2s}
 .gaming-hero .wp-block-button__link:hover{box-shadow:0 6px 25px #e8302050;transform:translateY(-2px)}
 .gaming-hero .wp-block-button:nth-child(2) .wp-block-button__link{background:transparent!important;border:1px solid #e83020;color:#fff}
 .vives-home-nominees{background:radial-gradient(ellipse at 50% 0%,#271a19,#131313 52%)}
 .vives-home-nominee-grid{gap:20px!important}
 .vives-home-nominee-card{display:flex;flex-direction:column;overflow:hidden;position:relative;padding:0 0 18px!important;transition:transform .22s,border-color .22s,box-shadow .22s}
 .vives-home-nominee-card > :not(.wp-block-image){margin-left:18px!important;margin-right:18px!important;max-width:none!important}
 .vives-home-nominee-card > .wp-block-image{width:100%;overflow:hidden;margin:0 0 12px!important}
 .vives-home-nominee-card > .wp-block-image img{display:block;width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:0!important;transition:transform .3s}
 .vives-home-nominee-card:hover,.vives-home-nominee-card:focus-within{transform:translateY(-4px);border-color:#e83020!important;box-shadow:0 10px 24px #0005}
 .vives-home-nominee-card:hover img{transform:scale(1.035)}
 .vives-home-nominee-card h3 a{text-decoration:none;color:#f5f5f5}
 .vives-home-nominee-card h3 a:hover{color:#ff796a}
 .vives-home-game-link{margin-top:auto!important;padding-top:12px;font-size:14px;font-weight:650}
 .vives-home-game-link a{color:#ff796a;text-decoration:none}
 .vives-home-quiz{box-sizing:border-box;margin:24px auto!important;padding:clamp(24px,4vw,48px)!important;border:1px solid #61342d;border-radius:16px;background:linear-gradient(120deg,#30201f,#1b1b1b 65%);text-align:center}
 .vives-home-quiz-kicker{color:#ff796a;letter-spacing:.12em;font-size:12px;font-weight:700}
 .vives-home-quiz h2{font-size:clamp(2rem,4vw,3rem);margin:10px auto}
 .vives-home-quiz p a{display:inline-block;background:#c82f25;color:#fff;text-decoration:none;padding:5px 12px;border-radius:8px;font-weight:700}
 @media(max-width:700px){.gaming-hero .wp-block-media-text__media{min-height:0}.gaming-hero .wp-block-media-text__media img{height:auto}.gaming-hero .wp-block-media-text__media:after{background:linear-gradient(0deg,#1d1515,transparent 30%)}.vives-home-quiz{margin:20px 16px!important}}
 @media(prefers-reduced-motion:reduce){.gaming-hero .wp-block-button__link,.vives-home-nominee-card,.vives-home-nominee-card img{transition:none!important;transform:none!important}}
 </style>
 <?php
},110);