<?php
/**
 * Plugin Name: VIVES Game Details Fields
 * Description: Populate confirmed game details and show ACF fields on single game pages.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) exit;
register_activation_hook(__FILE__,function(){
    if(!function_exists('update_field')) wp_die('ACF is not available.');
    $data=json_decode(<<<'DATA'
{"405":[69.99,"PC, PS5, Xbox Series X|S, Nintendo Switch 2","https://www.xbox.com/nl-BE/games/store/007-first-light-standard-edition/9npf9f0dcvks"],"406":[59.99,"PC, PS5, Xbox Series X|S","https://view.news.eu.nasdaq.com/view?id=b510e384a5efb86ccdc067967db984666&lang=en&src=listed"],"407":[null,"PS5, Xbox Series X|S","https://www.rockstargames.com/VI"],"408":[69.99,"PC, PS5","https://pillaojuegos.com/be/juego/phantom-blade-zero/"],"409":[69.99,"PC, PS5, Xbox Series X|S, Nintendo Switch 2","https://whichpass.com/nl-nl/game/resident-evil-requiem"],"411":[null,"PC, PS5, Xbox Series X|S, Nintendo Switch 2","https://www.mediamarkt.be/nl/product/_pragmata-ps5-2218863.html"],"412":[null,"PS5","https://www.playstation.com/nl-be/games/the-blood-of-dawnwalker/"],"414":[null,"PC, PS5, Xbox Series X|S","https://en.bandainamcoent.eu/ace-combat/ace-combat-8-wings-of-theve"],"415":[18.99,"PC, PS5, Xbox Series X|S, Nintendo Switch 2","https://www.xbox.com/nl-be/games/store/mixtape/9NH0MSG29X6L"],"417":[null,"PS5","https://www.playstation.com/nl-be/games/marvels-wolverine/"],"418":[79.99,"PS5","https://www.playstation.com/nl-be/games/saros/"],"420":[29.99,"PC, PS5","https://gocdkeys.com/cairn-prices"],"425":[69.99,"PC, Xbox Series X|S, PS5","https://support.forza.net/hc/en-us/articles/56161269430675-Forza-Horizon-6-on-PlayStation-5-FAQ"],"428":[39.99,"PC, PS5, Xbox Series X|S","https://www.xbox.com/nl-BE/games/store/arc-raiders/9NDF1F263RZ4"],"429":[null,"PC, Mac, PS4, PS5, Xbox Series X|S",""],"430":[null,"PC, Mac, PS4, PS5, Xbox One, Xbox Series X|S, Nintendo Switch",""],"431":[69.99,"PC, PS5, Xbox Series X|S","https://gamedeal.eu/games/crimson-desert"],"432":[39.99,"PC, PS5, Xbox Series X|S","https://www.playstation.com/nl-nl/games/helldivers-2/"],"433":[0,"PC, PlayStation, Xbox, Nintendo Switch, iOS","https://www.warframe.com/en/pwngames"],"435":[28.99,"PC","https://playprices.com/game/mewgenics"],"436":[null,"PC, PS5","https://store.playstation.com/nl-be/concept/10010918"],"440":[19.99,"PC, Xbox Series X|S","https://www.xbox.com/nl-BE/games/store/replaced/9NV3L234VGXD/0010"],"445":[0,"Nintendo Switch, Nintendo Switch 2, iOS, Android","https://pokemon.gamespress.com/Pokemon-Champions-Available-Now-on-iOS-and-Android-Devices"],"446":[0,"PC, PS5, Xbox, iOS, Android","https://store.steampowered.com/app/3564740/Where_Winds_Meet/"],"449":[29.99,"PC VR, Meta Quest, PS VR2","https://vrpricedrops.com/game/little-nightmares-vr-altered-echoes/"],"452":[null,"Xbox Series X|S","https://www.xbox.com/nl-BE/games/store/onimusha-way-of-the-sword/9PJMHTRC9WKB"],"457":[0,"PC, PS5, Xbox Series X|S",""],"464":[69.99,"Nintendo Switch 2","https://www.nintendo.com/nl-be/Nieuws/2026/Maart/Nintendo-eShop-hoogtepunten-05-03-2026-3040921.html"],"465":[null,"Nintendo Switch 2","https://www.nintendo.com/nl-be/Games/Nintendo-Switch-2-games/Yoshi-and-the-Mysterious-Book-2915259.html"],"467":[18.39,"PC","https://playprices.com/game/slay-the-spire-2"],"469":[null,"PC, Xbox One, Xbox Series X|S","https://www.xbox.com/nl-BE/games/store/ea-sports-fc-27-standard-edition-xbox-one-xbox-series-xs/9ph4m2j4680f"],"471":[39.99,"PC, PS5, Xbox Series X|S","https://www.xbox.com/nl-BE/games/store/marathon/9PB32DKQKZDQ"],"473":[0,"PC (Windows, Linux)",""],"474":[0,"PC (Windows, Linux, macOS)",""],"475":[0,"PC, Mac",""],"476":[0,"iOS, Android",""],"477":[0,"PC, PS5, Xbox Series X|S",""]}
DATA
    ,true);
    $counts=array('prices'=>0,'platforms'=>0);
    foreach($data as $id=>$row){
        if(get_post_type($id)!=='videogames') continue;
        $old=get_post_meta($id,'price',true);
        if($row[0]!==null && $old===''){
            update_field('field_6b0d7a2dfb1af',$row[0],$id);
            $counts['prices']++;
        }
        if($row[1]!=='' && get_post_meta($id,'platform',true)===''){
            update_field('field_6b0d7a6bfb1b0',$row[1],$id);
            $counts['platforms']++;
        }
        if($row[2]!=='') update_post_meta($id,'vives_game_details_source',esc_url_raw($row[2]));
    }
    update_option('vives_game_details_import_counts',$counts,false);
});
add_filter('render_block_core/post-content',function($html,$block,$instance){
    if(!is_singular('videogames')||!in_the_loop()&&is_admin())return $html;
    $id=get_queried_object_id();
    if(!$id||get_post_type($id)!=='videogames')return $html;
    if(preg_match('/<h[1-6][^>]*>\s*Game Details\s*<\/h[1-6]>/i',$html))return $html;
    $price=get_post_meta($id,'price',true);
    $platform=get_post_meta($id,'platform',true);
    $genres=get_the_term_list($id,'game_genre','',', ');
    $price_text=$price===''||!is_numeric($price)?'Nog niet bevestigd':((float)$price===0.0?'Gratis te spelen':'€'.number_format((float)$price,2,',','.'));
    $source=get_post_meta($id,'vives_game_details_source',true);
    return $html.'<section class="vives-acf-game-details" style="border-top:1px solid #444;margin-top:24px;padding-top:20px"><h2 class="wp-block-heading" style="font-size:24px">Game Details</h2><p><strong>Prijs:</strong> '.esc_html($price_text).'</p><p><strong>Platformen:</strong> '.esc_html($platform!==''?$platform:'Nog niet bevestigd').'</p><p><strong>Genre:</strong> '.(is_string($genres)?wp_kses_post($genres):'Nog niet bevestigd').'</p>'.($source?'<p style="font-size:12px;color:#bbb">De prijs kan verschillen per platform en winkel. <a href="'.esc_url($source).'" target="_blank" rel="noopener noreferrer">Bron</a></p>':'').'</section>';
},99,3);
