<?php
/**
 * Plugin Name: VIVES Winners Redesign
 * Description: A new visual layout for the existing award winners data.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) exit;
add_action('init',function(){
 if(!function_exists('vives_winners_2026_data')) return;
 remove_shortcode('vives_winners_2026');
 add_shortcode('vives_winners_2026',function(){
 $rows=vives_winners_2026_data();
 if(!is_array($rows)||empty($rows)) return '<p>Er zijn nog geen uitslagen beschikbaar.</p>';
 $featured=$rows[0];$counts=array();$labels=array();
 foreach($rows as $r){
   $game=(int)($r[3]??0);
   if($game&&get_post_type($game)==='videogames'){
     $counts[$game]=($counts[$game]??0)+1;
     $labels[$game]=get_the_title($game);
   }
 }
 arsort($counts);
 $game=(int)($featured[3]??0);$img=$game?get_post_thumbnail_id($game):0;
 if(!$img)$img=(int)($featured[4]??36);
 $sections=array('creative'=>'Game & Creative Awards','gameplay'=>'Gameplay Awards','community'=>'Community & Esports');
 $group=function($r){$id=(int)$r[0];return $id>=178&&$id<=192?'creative':($id>=193&&$id<=200?'gameplay':'community');};
 ob_start();
 ?>
 <style id="vives-winners-redesign">
 body.page-id-523 .wp-site-blocks main .wp-block-post-content{max-width: min(1320px,100%)!important;width:100%!important}
 body.page-id-523 .vw-new{box-sizing:border-box;width:100%;max-width:1260px!important;margin:24px auto 70px!important;padding:0 clamp(12px,2.4vw,30px);color:#f4f1ed;--gold:#e5bc70;--muted:#bbb5aa}
 .vw-new *{box-sizing:border-box}
 .vw-new .vw-eyebrow{font-size:11px;letter-spacing:.18em;text-transform:uppercase;font-weight:750;color:var(--gold);margin:0 0 10px}
 .vw-new .vw-intro{font-size:16px;line-height:1.6;color:var(--muted);max-width:760px;margin:0 0 24px}
 .vw-new .vw-banner{display:grid;grid-template-columns: minmax(0, .9fr) minmax(0,1.25fr);min-height:360px;position:relative;overflow:hidden;border:1px solid #8a7047;border-radius:20px;background:radial-gradient(ellipse at 12% 0%,#4a3520,#201b16 68%);box-shadow:0 15px 48px #0005}
 .vw-new .vw-banner-copy{padding:clamp(24px,4.2vw,56px);align-self:center;position:relative;z-index:2}
 .vw-new .vw-banner h2{font-size:clamp(32px,5vw,62px);letter-spacing:-.045em;line-height:1.03;margin:16px 0;color:#fff4dc;overflow-wrap:anywhere}
 .vw-new .vw-banner p:not(.vw-eyebrow){color:#e0d6c6;line-height:1.6}
 .vw-new .vw-banner-art{position:relative;min-width:0;min-height:240px}
 .vw-new .vw-banner-art img{width:100%;height:100%;display:block;position:absolute;inset:0;object-fit:cover}
 .vw-new .vw-banner-art:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,#201b16 0%,transparent 34%);pointer-events:none}
 .vw-new .vw-award-count{display:inline-flex;align-items:center;gap:7px;border:1px solid #9c7d47;border-radius:7px;background:#ffffff08;color:#f5d69c;font-weight:700;font-size:15px;padding:8px 12px;margin:0 0 12px}
 .vw-new .vw-btn{display:inline-flex;align-items:center;justify-content:center;text-decoration:none;background:#d9ae61;color:#17120c!important;font-size:14px;font-weight:750;padding:12px 18px;border-radius:8px;border:1px solid #e8c788;transition:background .15s}
 .vw-new .vw-btn:hover{background:#f2d594}
 .vw-new .vw-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:20px 0 42px}
 .vw-new .vw-stat{padding:17px 18px;border:1px solid #3c3730;border-radius:12px;background:#1f1e1b;display:flex;flex-direction:column;gap:4px}
 .vw-new .vw-stat strong{font-size:27px;color:#edcc8c;line-height:1.1}
 .vw-new .vw-stat span{font-size:13px;color:var(--muted)}
 .vw-new .vw-heading{font-size:clamp(24px,3vw,34px);line-height:1.2;letter-spacing:-.025em;margin:0 0 10px}
 .vw-new .vw-leaders{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:20px 0 48px}
 .vw-new .vw-leader{display:flex;align-items:center;gap:12px;border:1px solid #493e30;border-radius:12px;padding:12px;background:#201e1a;text-decoration:none;color:#f7f3eb;min-width:0}
 .vw-new .vw-leader:hover{border-color:var(--gold)}
 .vw-new .vw-leader img{width:66px;aspect-ratio:1;object-fit:cover;border-radius:7px;flex-shrink:0}
 .vw-new .vw-leader-copy{min-width:0;display:grid;gap:3px}
 .vw-new .vw-leader-copy strong{font-size:15px;line-height:1.3;overflow-wrap:anywhere}
 .vw-new .vw-leader-copy span{font-size:13px;color:var(--gold)}
 .vw-new .vw-toolbar{margin:18px 0 30px;padding:16px;border:1px solid #453d32;border-radius:13px;background:#1e1c19}
 .vw-new .vw-search{width:100%;box-sizing:border-box;border:1px solid #54483a;border-radius:9px;background:#141414;color:#fff;padding:13px 15px;font:inherit;outline-offset:3px}
 .vw-new .vw-search::placeholder{color:#a8a39b}
 .vw-new .vw-tabs{display:flex;flex-wrap:wrap;gap:8px;margin-top:12px}
 .vw-new .vw-tab{cursor:pointer;background:#2c2924;color:#e3ddd2;border:1px solid #49433a;border-radius:8px;font:inherit;font-size:13px;padding:9px 13px}
 .vw-new .vw-tab[aria-pressed=true]{background:#d9ae61;color:#1b160d;border-color:#e8c788;font-weight:700}
 .vw-new .vw-tab:hover{border-color:var(--gold)}
 .vw-new .vw-found{font-size:13px;color:var(--muted);margin:12px 0 0}
 .vw-new .vw-section{margin:34px 0 44px}
 .vw-new .vw-section-title{display:flex;align-items:center;gap:14px;font-size:clamp(21px,2.5vw,28px);margin:0 0 18px}
 .vw-new .vw-section-title:after{content:"";height:1px;flex:1;background:linear-gradient(90deg,#665336,transparent)}
 .vw-new .vw-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
 .vw-new .vw-card{display:flex;flex-direction:column;min-width:0;overflow:hidden;border:1px solid #463c2f;border-radius:13px;background:#201f1d;transition:transform .18s,border-color .18s}
 .vw-new .vw-card:hover,.vw-new .vw-card:focus-within{transform:translateY(-3px);border-color:#b99554}
 .vw-new .vw-card-image{position:relative;display:block;aspect-ratio:16/9;overflow:hidden;background:#27231d}
 .vw-new .vw-card-image img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .3s}
 .vw-new .vw-card:hover img{transform:scale(1.035)}
 .vw-new .vw-image-winner{position:absolute;top:10px;left:10px;background:#17130fe8;color:#f1d294;font-weight:800;font-size:10px;letter-spacing:.11em;border:1px solid #a68a56;border-radius:5px;padding:6px 9px}
 .vw-new .vw-card-copy{padding:17px;display:flex;flex:1;flex-direction:column;gap:9px}
 .vw-new .vw-category{font-size:11px;letter-spacing:.07em;color:#e5bc70;text-transform:uppercase;font-weight:750}
 .vw-new .vw-card h4{font-size:19px;line-height:1.3;margin:0;color:#fff;overflow-wrap:anywhere}
 .vw-new .vw-card h4 a{color:inherit;text-decoration:none}
 .vw-new .vw-card h4 a:hover{color:var(--gold)}
 .vw-new .vw-nominee-link{color:#e0cba5;font-size:13px;margin-top:auto;padding-top:8px;text-decoration:none}
 .vw-new .vw-nominee-link:hover{text-decoration:underline}
 .vw-new [hidden]{display:none!important}
 .vw-new .vw-empty{border:1px dashed #665336;padding:25px;border-radius:12px;text-align:center;color:#ddd}
 .vw-new .vw-source{color:#a9a39a;font-size:12px;margin-top:20px}
 .vw-new .vw-source a{color:#cdb589}
 @media(max-width:900px){.vw-new .vw-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.vw-new .vw-leaders{grid-template-columns:1fr}}
 @media(max-width:620px){.vw-new .vw-banner{grid-template-columns:1fr}.vw-new .vw-banner-art{min-height:200px;aspect-ratio:16/9}.vw-new .vw-banner-art:after{background:linear-gradient(180deg,#201b16,transparent 30%)}.vw-new .vw-stats{gap:7px}.vw-new .vw-stat{padding:12px 8px}.vw-new .vw-stat strong{font-size:22px}.vw-new .vw-stat span{font-size:11px}.vw-new .vw-grid{grid-template-columns:1fr}}
 @media(prefers-reduced-motion:reduce){.vw-new *{transition:none!important;transform:none!important}}
 </style>
 <section class="vw-new alignwide">
 <p class="vw-eyebrow">The Game Awards · 2026</p>
 <p class="vw-intro">Wie heeft er dit jaar gewonnen? Hier kan je alle winnaars terugvinden en doorklikken naar de games.</p>
 <div class="vw-banner">
 <div class="vw-banner-copy"><p class="vw-eyebrow">★ Game of the Year</p><h2><?php echo esc_html($featured[2]); ?></h2>
 <?php if(isset($counts[$game])){?><div class="vw-award-count"><?php echo (int)$counts[$game]; ?> prijzen</div><?php }?>
 <p>De game die de belangrijkste prijs van de avond won.</p>
 <?php if($game&&get_post_status($game)==='publish'){?><a class="vw-btn" href="<?php echo esc_url(get_permalink($game)); ?>">Bekijk de game →</a><?php }?>
 </div><div class="vw-banner-art"><?php echo wp_get_attachment_image($img,'large',false,array('loading'=>'eager','alt'=>$featured[2])); ?></div>
 </div>
 <div class="vw-stats">
 <div class="vw-stat"><strong><?php echo count($rows); ?></strong><span>Awardcategorieën</span></div>
 <div class="vw-stat"><strong><?php echo count($counts); ?></strong><span>Games met een prijs</span></div>
 <div class="vw-stat"><strong>2026</strong><span>The Game Awards</span></div>
 </div>
 <h2 class="vw-heading">Most Awards</h2><p class="vw-intro">Deze games wonnen de meeste prijzen van de avond.</p>
 <div class="vw-leaders">
 <?php $shown=0;$last=null;$rank=0;$pos=0;foreach($counts as $gid=>$amount){$pos++;if($last!==$amount)$rank=$pos;$last=$amount;if($rank>3||$shown>=6)break;$shown++;?>
 <a class="vw-leader" href="<?php echo esc_url(get_permalink($gid)); ?>"><?php echo get_the_post_thumbnail($gid,'thumbnail',array('alt'=>'','loading'=>'lazy')); ?><span class="vw-leader-copy"><strong><?php echo esc_html($labels[$gid]); ?></strong><span>#<?php echo $rank; ?> · <?php echo $amount; ?> <?php echo $amount===1?'prijs':'prijzen'; ?></span></span></a>
 <?php }?>
 </div>
 <h2 class="vw-heading">All Winners</h2><p class="vw-intro">Op zoek naar een bepaalde winnaar? Zoek op game of kies een categorie.</p>
 <div class="vw-toolbar"><input class="vw-search" type="search" aria-label="Zoek een winnaar of award" placeholder="Zoek een winnaar of prijs..."><div class="vw-tabs" role="group" aria-label="Awardcategorieën">
 <button class="vw-tab" type="button" data-filter="all" aria-pressed="true">Alle prijzen</button>
 <?php foreach($sections as $key=>$name){?><button class="vw-tab" type="button" data-filter="<?php echo esc_attr($key); ?>" aria-pressed="false"><?php echo esc_html($name); ?></button><?php }?>
 </div><p class="vw-found" role="status"><?php echo count($rows); ?> prijzen</p></div>
 <?php foreach($sections as $key=>$name){?>
 <div class="vw-section" data-group="<?php echo esc_attr($key); ?>"><h3 class="vw-section-title"><?php echo esc_html($name); ?></h3><div class="vw-grid">
 <?php foreach($rows as $r){if($group($r)!==$key)continue;
 $cat=(int)$r[0];$gid=(int)($r[3]??0);$im=(int)($r[4]??0);
 if(!$im&&$gid)$im=get_post_thumbnail_id($gid);if(!$im)$im=36;
 $url=$gid&&get_post_status($gid)==='publish'?get_permalink($gid):'';
 ?>
 <article class="vw-card" data-search="<?php echo esc_attr($r[1].' '.$r[2]); ?>">
 <?php echo $url?'<a class="vw-card-image" href="'.esc_url($url).'" aria-label="'.esc_attr($r[2]).'">':'<div class="vw-card-image">'; ?>
 <?php echo wp_get_attachment_image($im,'large',false,array('loading'=>'lazy','alt'=>$r[2])); ?><span class="vw-image-winner">★ WINNAAR</span><?php echo $url?'</a>':'</div>'; ?>
 <div class="vw-card-copy"><span class="vw-category"><?php echo esc_html($r[1]); ?></span><h4><?php echo $url?'<a href="'.esc_url($url).'">'.esc_html($r[2]).'</a>':esc_html($r[2]); ?></h4>
 <?php if($cat&&get_post_status($cat)==='publish'){?><a class="vw-nominee-link" href="<?php echo esc_url(get_permalink($cat)); ?>">Bekijk nominaties →</a><?php }?>
 </div></article>
 <?php }?>
 </div></div>
 <?php }?>
 <p class="vw-empty" hidden>Geen winnaars gevonden. Probeer eens een andere zoekterm.</p>
 <p class="vw-source">Uitslagenoverzicht van het studentenproject · <a href="https://thegameawards.com/" target="_blank" rel="noopener noreferrer">The Game Awards</a></p>
 </section>
 <script>
 (function(){
 const root=document.querySelector('.vw-new');if(!root)return;
 const input=root.querySelector('.vw-search'),tabs=[...root.querySelectorAll('.vw-tab')],sections=[...root.querySelectorAll('.vw-section')],found=root.querySelector('.vw-found'),empty=root.querySelector('.vw-empty');
 let filter='all';
 function apply(){
   const query=input.value.toLocaleLowerCase().trim();let count=0;
   sections.forEach(section=>{
     let visible=0;section.querySelectorAll('.vw-card').forEach(card=>{
       const show=(filter==='all'||filter===section.dataset.group)&&(card.dataset.search||'').toLocaleLowerCase().includes(query);
       card.hidden=!show;if(show){visible++;count++;}
     });section.hidden=visible===0;
   });
   found.textContent=count+(count===1?' prijs gevonden':' prijzen gevonden');empty.hidden=count!==0;
 }
 tabs.forEach(tab=>tab.addEventListener('click',()=>{filter=tab.dataset.filter;tabs.forEach(t=>t.setAttribute('aria-pressed',String(t===tab)));apply();}));
 input.addEventListener('input',apply);
 })();
 </script>
 <?php return ob_get_clean();
 });
},99);
