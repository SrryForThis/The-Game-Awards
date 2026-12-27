<?php
/**
 * Plugin Name: VIVES Nominee Catalog Import
 * Description: One-time, duplicate-safe import of the site's game nominees into the Games catalog.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) { exit; }

register_activation_hook(__FILE__, function () {
    if (!post_type_exists('videogames') || !taxonomy_exists('game_genre')) {
        wp_die('De bestaande Games-catalogus of de genre-taxonomie is niet beschikbaar.');
    }
    $normalize = static function ($title) {
        $title = html_entity_decode(wp_strip_all_tags($title), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $title = strtolower(remove_accents($title));
        $title = str_replace(array('’','‘','\'','“','”'), '', $title);
        $title = preg_replace('/\biii\b/u','3',$title);
        $title = preg_replace('/\bii\b/u','2',$title);
        $title = preg_replace('/[^a-z0-9]+/u',' ', $title);
        return trim($title);
    };
    $genre_data = json_decode(<<<'GENRES'
{"007 First Light":["Action","Adventure"],"Control Resonant":["Action","RPG"],"Grand Theft Auto VI":["Action","Open World"],"Phantom Blade Zero":["Action","RPG"],"Resident Evil Requiem":["Horror","Action"],"The Legend of Zelda: Ocarina of Time":["Adventure","Action"],"Pragmata":["Action","Adventure"],"The Blood of Dawnwalker":["RPG","Action"],"Mouse: P.I. For Hire":["Shooter","Action"],"Ace Combat 8: Wings of Theve":["Action","Simulation"],"Mixtape":["Adventure"],"Star Wars: Galactic Racer":["Racing"],"Marvel's Wolverine":["Action","Adventure"],"Saros":["Action","Shooter"],"Big Walk":["Adventure","Multiplayer","Family"],"Cairn":["Adventure"],"Forever Ago":["Adventure"],"Life is Strange: Reunion":["Adventure"],"Lily's World XD":["Horror","Adventure"],"Assassin's Creed Black Flag Resynced":["Action","Adventure"],"Forza Horizon 6":["Racing","Open World"],"Gears of War: E-Day":["Action","Shooter"],"Rhythm Heaven Groove":["Rhythm"],"Arc Raiders":["Shooter","Multiplayer"],"Final Fantasy XIV":["RPG","MMORPG"],"Fortnite":["Battle Royale","Shooter"],"No Man's Sky":["Adventure","Sandbox"],"The Witcher III: Wild Hunt":["RPG","Open World"],"Crimson Desert":["Action","Adventure"],"Helldivers II":["Shooter","Multiplayer"],"Warframe":["Action","Shooter"],"Denshattack":["Action"],"Mewgenics":["Strategy","RPG"],"Mina the Hollower":["Action","Adventure"],"Dressmaker":["Indie"],"Esoteric Ebb":["RPG"],"Orbitals":["Adventure","Multiplayer"],"Replaced":["Action","Platformer"],"Silver Pines":["Horror"],"Arknights Endfield":["RPG","Mobile"],"Monster Hunter Outlanders":["Action","Mobile"],"Neverness to Everness":["RPG","Mobile"],"Pokémon Champions":["Strategy","Mobile"],"Where Winds Meet":["RPG","Mobile"],"Forefront":["Shooter","VR"],"Into the Radius 2":["Shooter","VR"],"Little Nightmares VR: Altered Echoes":["Horror","VR"],"Teenage Mutant Ninja Turtles: Empire City":["Action","VR"],"Thief VR: Legacy of Shadow":["Adventure","VR"],"Onimusha: Way of the Sword":["Action"],"Final Fantasy Resonance":["RPG"],"Fire Emblem: Fortune's Weave":["RPG","Strategy"],"Monster Hunter Stories 3: Twisted Reflection":["RPG"],"Trails in the Sky 2nd Chapter":["RPG"],"2XKO":["Fighting"],"Avatar Legends: The Fighting Game":["Fighting"],"Invincible VS":["Fighting"],"Marvel Tōkon: Fighting Souls":["Fighting"],"My Hero Academia: All's Justice":["Fighting"],"Lego Batman: Legacy of the Dark Knight":["Action","Family"],"Nintendo Switch Sports Resort":["Sport","Family"],"Pokémon Pokopia":["Simulation","Family"],"Yoshi and the Mysterious Book":["Platformer","Family"],"Planet Zoo 2":["Simulation","Strategy"],"Slay the Spire II":["Strategy","Card Game"],"Star Wars Zero Company":["Strategy"],"EA Sports FC 27":["Sport"],"Screamer":["Racing"],"Call of Duty: Modern Warfare 4":["Shooter","Action"],"Marathon":["Shooter","Multiplayer"],"Meccha Chameleon":["Multiplayer"],"Counter-Strike 2":["Shooter","Multiplayer"],"Dota 2":["MOBA","Strategy"],"League of Legends":["MOBA","Strategy"],"Mobile Legends: Bang Bang":["MOBA","Mobile"],"Valorant":["Shooter","Multiplayer"],"Fable":["RPG"],"Final Fantasy VII Revelation":["RPG"],"God of War Laufey":["Action","Adventure"],"Resident Evil Veronica":["Horror"],"The Witcher IV":["RPG","Open World"]}
GENRES
    , true);
    $alias_data = json_decode(<<<'ALIASES'
{"Action":["Action","Actie"],"Adventure":["Adventure","Avontuur","Action-adventure"],"RPG":["RPG","Role Playing","Role-playing","Role Playing Game"],"Sport":["Sport","Sports"],"Shooter":["Shooter","FPS"],"Racing":["Racing","Race"],"Simulation":["Simulation","Simulator","Simulatie"],"Horror":["Horror"],"Open World":["Open World","Open-world"],"Strategy":["Strategy","Strategie"],"Battle Royale":["Battle Royale","Battle-royale"],"Multiplayer":["Multiplayer"],"Sandbox":["Sandbox"],"Family":["Family","Familie"],"Fighting":["Fighting"],"Mobile":["Mobile"],"VR":["VR","VR / AR"],"Platformer":["Platformer","Platform"],"Indie":["Indie"],"MOBA":["MOBA"],"MMORPG":["MMORPG"],"Rhythm":["Rhythm"],"Card Game":["Card Game"]}
ALIASES
    , true);
    $genres = array();
    foreach ($genre_data as $name=>$values) { $genres[$normalize($name)] = $values; }
    $terms = array();
    $existing_terms = get_terms(array('taxonomy'=>'game_genre','hide_empty'=>false));
    if (is_wp_error($existing_terms)) { wp_die('De bestaande genres konden niet gelezen worden.'); }
    foreach ($existing_terms as $term) { $terms[$normalize($term->name)] = (int)$term->term_id; $terms[$normalize($term->slug)] = (int)$term->term_id; }

    $existing = array();
    foreach (get_posts(array('post_type'=>'videogames','post_status'=>array('publish','draft','pending','private','future'),'numberposts'=>-1,'suppress_filters'=>true)) as $game) {
        $existing[$normalize($game->post_title)] = $game;
    }
    $rows = array();
    $source_ids = array_merge(range(178,200),array(205,207));
    foreach ($source_ids as $id) {
        $page = get_post($id);
        if (!$page || $page->post_type !== 'page' || $page->post_status !== 'publish') { wp_die('Een nominatiepagina ontbreekt: '.(int)$id); }
        $count = 0;
        foreach (parse_blocks($page->post_content) as $block) {
            if ($block['blockName'] !== 'core/group') { continue; }
            foreach ($block['innerBlocks'] as $card) {
                $name='';$image=0;$credit='';
                foreach ($card['innerBlocks'] as $part) {
                    if ($part['blockName']==='core/heading') { $name=trim(html_entity_decode(wp_strip_all_tags($part['innerHTML']),ENT_QUOTES|ENT_HTML5,'UTF-8')); }
                    if ($part['blockName']==='core/image') { $image=(int)($part['attrs']['id']??0); }
                    if ($part['blockName']==='core/paragraph' && $id===178) { $credit=trim(wp_strip_all_tags($part['innerHTML'])); }
                }
                if ($id===184 && preg_match('/\(([^()]*)\)\s*$/u',$name,$m)) { $name=$m[1]; }
                elseif ($id===184) { continue; }
                if ($name==='') { continue; }
                $key=$normalize($name);$count++;
                if (!isset($rows[$key])) { $rows[$key]=array('title'=>$name,'image'=>0,'credit'=>'','awards'=>array()); }
                if (!$rows[$key]['image'] && $image && wp_attachment_is_image($image)) { $rows[$key]['image']=$image; }
                if ($credit!=='') { $rows[$key]['credit']=$credit; }
                $rows[$key]['awards'][$id]=get_the_title($page);
            }
        }
        if ($count===0) { wp_die('Geen nominaties gevonden op pagina '.(int)$id); }
    }

    $created=0;$matched=0;$errors=array();$new_ids=array();
    foreach ($rows as $key=>$row) {
        $known=$existing[$key]??null;
        $genre_names=$genres[$key]??array();
        if ($known) {
            $matched++;
            $post_id=(int)$known->ID;
        } else {
            $intro='<p><strong>'.esc_html($row['title']).'</strong> staat in de nominaties van The Game Awards 2026.';
            if ($row['credit']!=='') { $intro.=' Studio / uitgever: '.esc_html($row['credit']).'.'; }
            $intro.='</p>';
            if ($genre_names) { $intro.='<p><strong>Genre:</strong> '.esc_html(implode(', ',$genre_names)).'.</p>'; }
            $links=array();
            foreach ($row['awards'] as $award_id=>$label) { $links[]='<a href="'.esc_url(get_permalink($award_id)).'">'.esc_html($label).'</a>'; }
            $content='<!-- wp:paragraph -->'.$intro.'<!-- /wp:paragraph -->';
            if ($genre_names) {
                $intro='<p><strong>'.esc_html($row['title']).'</strong> staat in de nominaties van The Game Awards 2026.';
                if ($row['credit']!=='') { $intro.=' Studio / uitgever: '.esc_html($row['credit']).'.'; }
                $intro.='</p>';
                $content='<!-- wp:paragraph -->'.$intro.'<!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>Genre:</strong> '.esc_html(implode(', ',$genre_names)).'.</p><!-- /wp:paragraph -->';
            }
            $content.='<!-- wp:paragraph --><p><strong>Genomineerd voor:</strong> '.implode(' · ',$links).'.</p><!-- /wp:paragraph -->';
            $post_id=wp_insert_post(array('post_type'=>'videogames','post_status'=>'publish','post_title'=>$row['title'],'post_content'=>$content,'comment_status'=>'open'),true);
            if (is_wp_error($post_id) || !$post_id) { $errors[]=$row['title']; continue; }
            $post_id=(int)$post_id;$created++;$new_ids[]=$post_id;
        }
        if ($row['image'] && !has_post_thumbnail($post_id)) { set_post_thumbnail($post_id,$row['image']); }
        if (!$known || !has_term('', 'game_genre', $post_id)) {
            $term_ids=array();
            foreach ($genre_names as $genre) {
                $term_id=0;
                foreach (($alias_data[$genre]??array($genre)) as $alias) {
                    if (isset($terms[$normalize($alias)])) { $term_id=$terms[$normalize($alias)]; break; }
                }
                if (!$term_id) {
                    $term=wp_insert_term($genre,'game_genre');
                    if (is_wp_error($term)) {
                        if ($term->get_error_code()==='term_exists') { $term_id=(int)$term->get_error_data(); }
                    } else { $term_id=(int)$term['term_id']; }
                    if ($term_id) { $terms[$normalize($genre)]=$term_id; }
                }
                if ($term_id) { $term_ids[]=$term_id; }
            }
            if ($term_ids) { wp_set_object_terms($post_id,array_values(array_unique($term_ids)),'game_genre',true); }
        }
    }
    update_option('vives_nominee_catalog_import_result',array('source_games'=>count($rows),'created'=>$created,'matched'=>$matched,'new_ids'=>$new_ids,'errors'=>$errors),false);
});
