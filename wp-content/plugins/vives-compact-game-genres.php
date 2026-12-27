<?php
/**
 * Plugin Name: VIVES Compact Game Genres
 * Description: Collapsible genre filters on the Games archive, preserving Filter Everything.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) exit;
add_action('wp_head', function(){
    if (!is_post_type_archive('videogames') && !is_tax('game_genre')) return;
    ?>
    <style id="vives-compact-game-genres">
    .wpc-filters-main-wrap .vives-genre-section{padding:0!important;margin:8px 0 20px!important;width:100%!important;min-width:0!important}
    .wpc-filters-main-wrap .vives-genre-section .vives-genre-original-title{display:none!important}
    .vives-genre-toggle{box-sizing:border-box;display:flex;align-items:center;justify-content:space-between;gap:14px;width:100%;padding:13px 17px;background:#1e1e1e;border:1px solid #444;border-radius:12px;color:#f5f5f5;font:inherit;font-weight:600;cursor:pointer;text-align:left;min-height:48px}
    .vives-genre-toggle:hover,.vives-genre-toggle[aria-expanded=true]{border-color:#e83020;background:#252020}
    .vives-genre-toggle-end{display:flex;align-items:center;gap:12px;color:#b8b8b8;font-size:12px;font-weight:400}
    .vives-genre-chevron{width:8px;height:8px;border-right:2px solid #ff6759;border-bottom:2px solid #ff6759;transform:rotate(45deg);margin:0 3px 4px 0}
    .vives-genre-toggle[aria-expanded=true] .vives-genre-chevron{transform:rotate(225deg);margin-bottom:0}
    .vives-genre-section.vives-genre-closed > :not(.vives-genre-toggle){display:none!important}
    .wpc-filters-main-wrap .vives-genre-section .wpc-filters-ul-list{display:grid!important;grid-template-columns:repeat(auto-fit,minmax(min(150px,100%),1fr));gap:7px!important;justify-content:stretch!important;padding:12px 0 0!important;margin:0!important}
    .wpc-filters-main-wrap .vives-genre-section li.wpc-term-item{width:auto!important;margin:0!important;padding:8px 12px!important;font-size:13px!important;border-radius:8px!important;background:#222!important;border:1px solid #383838!important;min-width:0;box-sizing:border-box}
    .wpc-filters-main-wrap .vives-genre-section li.wpc-term-item:hover{background:#302321!important;border-color:#e83020!important}
    .wpc-filters-main-wrap .vives-genre-section li.wpc-term-item:has(input:checked),.wpc-filters-main-wrap .vives-genre-section li.wpc-term-item.wpc-term-selected{background:#9e291e!important;border-color:#e83020!important}
    .vives-genre-section input[type=checkbox]{accent-color:#e83020}
    .vives-genre-section .wpc-term-item label{cursor:pointer;overflow-wrap:anywhere}
    @media(max-width:600px){.wpc-filters-main-wrap .vives-genre-section .wpc-filters-ul-list{grid-template-columns:repeat(2,minmax(0,1fr))}}
    </style>
    <?php
}, 120);
add_action('wp_footer',function(){
    if (!is_post_type_archive('videogames') && !is_tax('game_genre')) return;
    ?>
    <script>
    (function(){
      let expanded=false;
      function update(){
        document.querySelectorAll('.wpc-filters-section').forEach(section=>{
          if(!section.closest('.wpc-filters-main-wrap,.wpc-filters-widget-content'))return;
          const title=section.querySelector('.wpc-filter-title');
          const list=section.querySelector('.wpc-filters-ul-list');
          if(!title||!list||!(/^(game\s*)?genres?\s*$/i.test(title.textContent.trim())||section.className.includes('game_genre')))return;
          let btn=section.querySelector(':scope > .vives-genre-toggle');
          if(!btn){
            section.classList.add('vives-genre-section');
            title.classList.add('vives-genre-original-title');
            btn=document.createElement('button');btn.type='button';btn.className='vives-genre-toggle';
            btn.innerHTML='<span>Filter op genre</span><span class="vives-genre-toggle-end"><span class="vives-genre-count"></span><span class="vives-genre-chevron" aria-hidden="true"></span></span>';
            btn.addEventListener('click',()=>{expanded=!expanded;update();});
            section.prepend(btn);
          }
          const count=section.querySelectorAll('input[type="checkbox"]:checked').length;
          const label=count?count+' gekozen':'Kies genres';
          const counter=btn.querySelector('.vives-genre-count');
          if(counter.textContent!==label)counter.textContent=label;
          btn.setAttribute('aria-expanded',String(expanded));
          section.classList.toggle('vives-genre-closed',!expanded);
        });
      }
      update();
      document.addEventListener('change',e=>{if(e.target.closest('.vives-genre-section'))update();});
      let queued=false;
      const observer=new MutationObserver(records=>{
        if(queued||!records.some(r=>Array.from(r.addedNodes).some(n=>n.nodeType===1&&(n.matches('.wpc-filters-section,.wpc-filters-main-wrap,.wpc-filters-widget-content')||n.querySelector('.wpc-filters-section')))))return;
        queued=true;requestAnimationFrame(()=>{queued=false;update();});
      });
      observer.observe(document.body,{childList:true,subtree:true});
    })();
    </script>
    <?php
}, 99);
