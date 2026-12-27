<?php
/**
 * Plugin Name: VIVES Red Nominees Button
 * Version: 1.0
 */
if (!defined('ABSPATH')) exit;
add_action('wp_head',function(){
 if(!is_front_page())return;
 echo '<style>.gaming-hero .wp-block-buttons .wp-block-button:nth-child(2) .wp-block-button__link{background:#e83020!important;color:#fff!important;border:1px solid #e83020!important}.gaming-hero .wp-block-buttons .wp-block-button:nth-child(2) .wp-block-button__link:hover{background:#c82518!important;border-color:#c82518!important}</style>';
},130);
