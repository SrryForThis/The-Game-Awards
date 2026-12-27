<?php
/**
 * Plugin Name: VIVES Winners Center Layout
 * Description: Center the Winners page layout, without changing its content.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) exit;
add_action('wp_footer',function(){
 if(!is_page(523))return;
 ?>
 <style id="vives-winners-center">
 body.page-id-523 .wp-site-blocks main {
   box-sizing:border-box;
   width:100%!important;
   max-width:100%!important;
   margin-inline:auto!important;
 }
 body.page-id-523 main .wp-block-post-title {
   width:100%;
   max-width:1260px!important;
   margin-inline:auto!important;
   text-align:center;
 }
 body.page-id-523 main .wp-block-post-content,
 body.page-id-523 main .entry-content {
   box-sizing:border-box;
   width:100%!important;
   max-width:1320px!important;
   margin-inline:auto!important;
   align-self:center;
   min-width:0;
 }
 body.page-id-523 .wp-block-post-content > .wp-block-shortcode,
 body.page-id-523 .entry-content > .wp-block-shortcode{
   width:100%!important;
   max-width:none!important;
   margin-inline:auto!important;
 }
 body.page-id-523 .vw-new.alignwide {
   box-sizing:border-box;
   width:100%!important;
   max-width:1260px!important;
   margin:24px auto 70px!important;
   padding-inline:clamp(12px,2.4vw,30px)!important;
   float:none!important;
   align-self:center;
   text-align:left;
 }
 body.page-id-523 .vw-new > .vw-eyebrow,
 body.page-id-523 .vw-new > .vw-intro,
 body.page-id-523 .vw-new > .vw-heading{
   text-align:center;
   margin-inline:auto!important;
 }
 body.page-id-523 .vw-new > .vw-intro{max-width:760px!important}
 body.page-id-523 .vw-new > .vw-heading{margin-top:42px}
 body.page-id-523 .vw-new .vw-banner,
 body.page-id-523 .vw-new .vw-stats,
 body.page-id-523 .vw-new .vw-leaders,
 body.page-id-523 .vw-new .vw-toolbar,
 body.page-id-523 .vw-new .vw-section{
   width:100%;
   max-width:none!important;
   margin-inline:auto!important;
 }
 body.page-id-523 .vw-new .vw-leaders{
   display:flex;
   flex-wrap:wrap;
   justify-content:center;
 }
 body.page-id-523 .vw-new .vw-leader{flex:0 1 calc((100% - 24px)/3);min-width:min(100%,245px)}
 body.page-id-523 .vw-new .vw-stat{text-align:center}
 body.page-id-523 .vw-new .vw-tabs{justify-content:center}
 body.page-id-523 .vw-new .vw-found{text-align:center}
 body.page-id-523 .vw-new .vw-grid{
   display:flex;
   flex-wrap:wrap;
   justify-content:center;
   align-items:stretch;
 }
 body.page-id-523 .vw-new .vw-card{
   flex:0 1 calc((100% - 36px)/3);
   max-width:calc((100% - 36px)/3);
   text-align:left;
 }
 body.page-id-523 .vw-new .vw-section-title{justify-content:center;text-align:center}
 body.page-id-523 .vw-new .vw-section-title:before{content:"";height:1px;flex:1;background:linear-gradient(90deg,transparent,#665336)}
 body.page-id-523 .vw-new .vw-source{text-align:center}
 @media(max-width:900px){
   body.page-id-523 .vw-new .vw-card{flex-basis:calc((100% - 18px)/2);max-width:calc((100% - 18px)/2)}
   body.page-id-523 .vw-new .vw-leader{flex-basis:calc((100% - 12px)/2)}
 }
 @media(max-width:620px){
   body.page-id-523 .vw-new .vw-card,
   body.page-id-523 .vw-new .vw-leader{flex-basis:100%;max-width:100%;min-width:0}
   body.page-id-523 .vw-new .vw-banner-copy{text-align:center}
 }
 </style>
 <?php
},130);
