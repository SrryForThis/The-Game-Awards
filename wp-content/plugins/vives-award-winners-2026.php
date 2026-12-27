<?php
/**
 * Plugin Name: VIVES Award Winners 2026
 * Description: Winner overview for the 2026 awards.
 * Version: 1.0.0
 */
if(!defined('ABSPATH'))exit;
function vives_winners_2026_data(){
 return json_decode(<<<'DATA'
[[178,"Game of the Year","Grand Theft Auto VI",407],[179,"Best Game Direction","Grand Theft Auto VI",407],[180,"Best Narrative","Grand Theft Auto VI",407],[181,"Best Art Direction","The Legend of Zelda: Ocarina of Time Remake",410],[182,"Best Score and Music","Grand Theft Auto VI",407],[183,"Best Audio Design","Grand Theft Auto VI",407],[184,"Best Performance","Manni L. Perez — Lucia (GTA VI)",407,213],[185,"Games for Impact","Big Walk",419],[186,"Innovation in Accessibility","Marvel’s Wolverine",417],[187,"Best Ongoing","The Witcher 3: Wild Hunt",153],[188,"Best Community Support","Crimson Desert",431],[189,"Best Independent Game","Mina the Hollower",436],[190,"Best Debut Indie Game","Orbitals",439],[191,"Best Mobile Game","Where Winds Meet",446],[192,"Best VR / AR","Little Nightmares VR: Altered Echoes",449],[193,"Best Action Game","Phantom Blade Zero",408],[194,"Best Action / Adventure","Grand Theft Auto VI",407],[195,"Best Role Playing","The Blood of Dawnwalker",412],[196,"Best Fighting","Marvel Tōkon: Fighting Souls",460],[197,"Best Family","Pokémon Pokopia",464],[198,"Best Sim / Strategy","Pokémon Pokopia",464],[199,"Best Sports / Racing","Star Wars: Galactic Racer",416],[200,"Best Multiplayer","Big Walk",419],[201,"Best Adaptation","Resident Evil",0,361],[202,"Best User Creation","A Dream of Silence: Revamped",0,374],[203,"Content Creator of the Year","IShowSpeed",0,373],[204,"Best Esports Athlete","Yatoro",0,371],[205,"Best Esports Game","League of Legends",475],[206,"Best Esports Team","Team Vitality (Counter-Strike 2)",0,383],[207,"Most Anticipated Game","The Witcher IV",482],[0,"Players' Voice","Grand Theft Auto VI",407]]
DATA
 ,true);
}
register_activation_hook(__FILE__,function(){
 $page=get_page_by_path('winners');
 if(!$page){$id=wp_insert_post(array('post_title'=>'Winners','post_name'=>'winners','post_type'=>'page','post_status'=>'publish','post_content'=>'<!-- wp:shortcode -->[vives_winners_2026]<!-- /wp:shortcode -->'),true);if(is_wp_error($id))wp_die(esc_html($id->get_error_message()));}
 else $id=$page->ID;
 $result=array('page_id'=>$id,'menu_updated'=>false,'footer_updated'=>false,'awards'=>count(vives_winners_2026_data()));
 $theme=get_stylesheet();
 $header=get_block_template($theme.'//header','wp_template_part');
 if($header&&!empty($header->wp_id)){
 $p=get_post($header->wp_id);$blocks=parse_blocks($p->post_content);$changed=false;$found=false;
 $walk=function(&$b)use(&$walk,&$changed,&$found,$id){
   if($b['blockName']==='core/navigation' && empty($b['attrs']['ref'])&&!$found){
    $found=true;
    foreach($b['innerBlocks'] as $link){if(($link['attrs']['label']??'')==='Winners')return;}
    $link=array('blockName'=>'core/navigation-link','attrs'=>array('label'=>'Winners','type'=>'page','id'=>$id,'url'=>get_permalink($id),'kind'=>'post-type'),'innerBlocks'=>array(),'innerHTML'=>'','innerContent'=>array());
    $pos=count($b['innerBlocks']);
    foreach($b['innerBlocks'] as $i=>$c){if(($c['attrs']['label']??'')==='Award Categories'){$pos=$i+1;break;}}
    array_splice($b['innerBlocks'],$pos,0,array($link));
    $seen=0;$at=count($b['innerContent']);foreach($b['innerContent'] as $i=>$part){if($part===null){if($seen===$pos){$at=$i;break;}$seen++;}}
    array_splice($b['innerContent'],$at,0,array(null));$changed=true;return;
   }
   foreach($b['innerBlocks'] as &$c)$walk($c);unset($c);
 };
 foreach($blocks as &$b)$walk($b);unset($b);
 if($changed){$saved=wp_update_post(array('ID'=>$p->ID,'post_content'=>wp_slash(serialize_blocks($blocks))),true);$result['menu_updated']=!is_wp_error($saved);}
 }
 update_post_meta($id,'vives_winners_setup',$result);
});
add_shortcode('vives_winners_2026',function(){
 $rows=vives_winners_2026_data();ob_start();
 ?>
 <style>
 .vw26{max-width:1260px;margin:0 auto 60px;padding:12px clamp(12px,2vw,24px);color:#f5f5f5}
 .vw26 .vw-intro{color:#c6c6c6;max-width:720px;margin:8px 0 28px}
 .vw26 .vw-hero{display:grid;grid-template-columns:1fr 1.25fr;align-items:stretch;overflow:hidden;border:1px solid #9a783d;border-radius:20px;background:linear-gradient(130deg,#35291b,#181818);margin-bottom:38px;box-shadow:0 12px 45px #0005}
 .vw26 .vw-hero-copy{padding:clamp(24px,4vw,48px);align-self:center}
 .vw26 .vw-gold{color:#f2ca78;text-transform:uppercase;letter-spacing:.11em;font-size:12px;font-weight:800}
 .vw26 .vw-hero h2{font-size:clamp(30px,5vw,56px);line-height:1.04;margin:14px 0}
 .vw26 .vw-hero img{width:100%;height:100%;min-height:240px;object-fit:cover;display:block}
 .vw26 .vw-count{font-size:20px;color:#f2ca78;font-weight:700}
 .vw26 .vw-link{display:inline-block;background:#e83020;color:#fff;text-decoration:none;padding:12px 18px;border-radius:9px;font-weight:700}
 .vw26 .vw-heading{font-size:clamp(24px,3vw,34px);margin:38px 0 18px}
 .vw26 .vw-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,250px),1fr));gap:18px}
 .vw26 .vw-card{display:flex;flex-direction:column;overflow:hidden;border:1px solid #514533;border-radius:13px;background:#202020;transition:transform .2s,border-color .2s}
 .vw26 .vw-card:hover{transform:translateY(-3px);border-color:#e4bd70}
 .vw26 .vw-card img{display:block;width:100%;aspect-ratio:16/9;object-fit:cover}
 .vw26 .vw-card-copy{padding:16px;flex:1;display:flex;flex-direction:column;gap:8px}
 .vw26 .vw-card h3{font-size:20px;line-height:1.3;margin:0}
 .vw26 .vw-card h3 a{color:inherit;text-decoration:none}
 .vw26 .vw-card h3 a:hover{color:#f2ca78}
 .vw26 .vw-nominees{font-size:13px;color:#d4bd96;margin-top:auto;text-decoration:none}
 .vw26 .vw-source{color:#aaa;font-size:13px;margin-top:24px}
 @media(max-width:680px){.vw26 .vw-hero{grid-template-columns:1fr}.vw26 .vw-hero img{min-height:0;aspect-ratio:16/9}.vw26 .vw-grid{grid-template-columns:repeat(auto-fit,minmax(min(100%,180px),1fr))}}
 @media(prefers-reduced-motion:reduce){.vw26 .vw-card{transition:none}}
 </style>
 <section class="vw26">
 <p class="vw-gold">THE GAME AWARDS · 10 DECEMBER 2026</p>
 <p class="vw-intro">De prijzen zijn uitgedeeld! Hier zie je wie er dit jaar gewonnen heeft, van Game of the Year tot de beste esportsspeler.</p>
 <div class="vw-hero">
 <div class="vw-hero-copy"><span class="vw-gold">★ Game of the Year 2026</span><h2>Grand Theft Auto VI</h2><p class="vw-count">8 awards gewonnen</p><p>GTA VI is de grote winnaar van dit jaar. De game van Rockstar Games won onder andere de prijs voor het beste verhaal en Players' Voice.</p><a class="vw-link" href="<?php echo esc_url(get_permalink(407)); ?>">Bekijk de game</a></div>
 <?php echo wp_get_attachment_image(213,'large',false,array('loading'=>'eager','alt'=>'Grand Theft Auto VI')); ?>
 </div>
 <?php
 $sections=array('Game &amp; Creative Awards'=>array_slice($rows,1,13),'Gameplay Awards'=>array_slice($rows,14,9),'Community &amp; Esports'=>array_slice($rows,23));
 foreach($sections as $title=>$items){
 echo '<h2 class="vw-heading">'.$title.'</h2><div class="vw-grid">';
 foreach($items as $r){
 $cat=(int)$r[0];$game=(int)$r[3];$img=(int)($r[4]??0);
 if(!$img&&$game)$img=get_post_thumbnail_id($game);
 if(!$img)$img=36;
 echo '<article class="vw-card">'.wp_get_attachment_image($img,'large',false,array('loading'=>'lazy','alt'=>$r[2])).'<div class="vw-card-copy"><span class="vw-gold">★ '.esc_html($r[1]).'</span><h3>';
 if($game&&get_post_status($game)==='publish')echo '<a href="'.esc_url(get_permalink($game)).'">'.esc_html($r[2]).'</a>';else echo esc_html($r[2]);
 echo '</h3>';
 if($cat)echo '<a class="vw-nominees" href="'.esc_url(get_permalink($cat)).'">Bekijk nominaties →</a>';
 echo '</div></article>';
 }
 echo '</div>';
 }
 ?>
 <p class="vw-source">Uitslagen van The Game Awards 2026 · <a href="https://thegameawards.com/winners/game-of-the-year" target="_blank" rel="noopener noreferrer">Officiële website</a></p>
 </section>
 <?php return ob_get_clean();
});
