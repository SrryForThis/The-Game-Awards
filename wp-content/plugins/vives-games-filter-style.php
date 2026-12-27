<?php
/**
 * Plugin Name: VIVES Games Filter Style
 * Description: Styles the existing game search and genre filters without changing their behaviour.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) { exit; }
add_action('wp_head', function () {
    if (!is_post_type_archive('videogames')) { return; }
    ?>
    <style id="vives-games-filter-style">
    body.post-type-archive-videogames .wpc-filters-widget-content {
      --vgs-red:#e83020; --vgs-border:#424242; --vgs-surface:#202020;
      box-sizing:border-box; color:#f5f5f5;
    }
    body.post-type-archive-videogames .wpc-filters-widget-content .wpc-filters-section {
      min-width:0;
    }
    body.post-type-archive-videogames .wpc-filter-search-form {
      margin:0; width:100%;
    }
    body.post-type-archive-videogames .wpc-search-field-wrapper {
      position:relative; border:1px solid var(--vgs-border,#424242);
      background:#191919; border-radius:12px; min-height:54px;
      display:flex; align-items:center; box-shadow:0 4px 16px #0002;
      transition:border-color .18s,box-shadow .18s;
    }
    body.post-type-archive-videogames .wpc-search-field-wrapper:focus-within {
      border-color:#ff6759;box-shadow:0 0 0 3px #e8302026;
    }
    body.post-type-archive-videogames .wpc-search-field-wrapper input:not([type=hidden]):not([type=submit]) {
      box-sizing:border-box!important; width:100%!important; min-width:0;
      min-height:52px!important; padding:12px 42px 12px 46px!important;
      font-family:inherit!important; font-size:15px!important; line-height:1.5!important;
      background:transparent!important; color:#fff!important; border:0!important;
      border-radius:11px!important; box-shadow:none!important;
    }
    body.post-type-archive-videogames .wpc-search-field-wrapper input::placeholder {color:#b4b4b4!important;opacity:1}
    body.post-type-archive-videogames .wpc-search-field-wrapper:before {
      content:""; position:absolute; z-index:1; pointer-events:none; left:17px; top:50%;
      width:15px;height:15px;border:2px solid #ff6759;border-radius:50%;
      transform:translateY(-60%);box-sizing:border-box;
    }
    body.post-type-archive-videogames .wpc-search-field-wrapper:after {
      content:"";position:absolute;z-index:1;pointer-events:none;left:29px;top:calc(50% + 5px);
      width:7px;height:2px;background:#ff6759;transform:rotate(45deg);border-radius:1px;
    }
    body.post-type-archive-videogames .wpc-search-field-wrapper .wpc-search-icon,
    body.post-type-archive-videogames .wpc-search-field-wrapper .wpc-search-icon-wrapper {
      opacity:0;
    }
    body.post-type-archive-videogames .wpc-filters-widget-content select,
    body.post-type-archive-videogames .wpc-filters-widget-content .select2-container--default .select2-selection--single {
      box-sizing:border-box!important;min-height:54px!important; height:auto!important;
      background:#202020!important;color:#f5f5f5!important;border:1px solid #424242!important;
      border-radius:12px!important;font-family:inherit!important;font-size:15px!important;
    }
    body.post-type-archive-videogames .wpc-filters-widget-content select {padding:12px 34px 12px 16px!important;max-width:100%}
    body.post-type-archive-videogames .wpc-filters-widget-content select:focus {outline:2px solid #ff6759;outline-offset:2px}
    body.post-type-archive-videogames .wpc-filters-widget-content select option {background:#202020;color:#fff}
    body.post-type-archive-videogames .wpc-filters-widget-content .select2-selection__rendered {color:#f5f5f5!important;line-height:52px!important;padding-left:16px!important;padding-right:32px!important}
    body.post-type-archive-videogames .wpc-filters-widget-content .select2-selection__arrow {height:52px!important;right:9px!important}
    body.post-type-archive-videogames .select2-dropdown {background:#202020;color:#f5f5f5;border:1px solid #424242;border-radius:8px;overflow:hidden}
    body.post-type-archive-videogames .select2-results__option--highlighted[aria-selected] {background:#e83020!important;color:#fff!important}
    body.post-type-archive-videogames .select2-results__option[aria-selected=true] {background:#383838;color:#fff}
    body.post-type-archive-videogames .select2-search__field {background:#161616;color:#fff;border:1px solid #555!important;border-radius:6px}
    body.post-type-archive-videogames .wpc-filters-widget-content .wpc-filter-title {font-size:13px;font-weight:700;color:#e5e5e5;letter-spacing:.02em;margin-bottom:8px}
    body.post-type-archive-videogames .wpc-filters-widget-content .wpc-filter-search-field {border-radius:8px;background:#191919;color:#fff;border-color:#424242}
    body.post-type-archive-videogames .wpc-filters-widget-content .wpc-filters-submit-button,
    body.post-type-archive-videogames .wpc-filters-widget-content .wpc-filters-reset-button {border-radius:8px}
    @media(min-width:781px) {
      body.post-type-archive-videogames .wpc-filters-widget-content .wpc-filters-section {margin-bottom:16px}
    }
    @media(max-width:600px) {
      body.post-type-archive-videogames .wpc-search-field-wrapper input:not([type=hidden]):not([type=submit]),
      body.post-type-archive-videogames .wpc-filters-widget-content select {font-size:16px!important}
    }
    </style>
    <?php
}, 99);
