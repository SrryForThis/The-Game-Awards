<?php
/**
 * Plugin Name: VIVES Verified Game Data Batch
 * Version: 1.0
 */
if(!defined('ABSPATH'))exit;
register_activation_hook(__FILE__,function(){
 if(!function_exists('update_field'))wp_die('ACF unavailable');
 $rows=json_decode(<<<'DATA'
{"410":[59.99,"Nintendo Switch 2","https://ntdeals.net/be-store/game/1183320/the-legend-of-zelda-ocarina-of-time"],"411":[59.99,"PC, PS5, Xbox Series X|S, Nintendo Switch 2","https://steamdb.info/sub/1188354/"],"412":[69.99,"PC, PS5, Xbox Series X|S","https://steamdb.info/app/3751260/"],"413":[29.99,"PC, PS5, Xbox Series X|S","https://store.playstation.com/nl-be/product/UP2430-PPSA26578_00-PLYXFUMIMOUSEPS5/"],"414":[69.99,"PC, PS5, Xbox Series X|S","https://steamdb.info/app/2288340/"],"419":[18.99,"PC","https://steamdb.info/app/1478500/"],"420":[29.99,null,"https://steamdb.info/app/1588550/"],"421":[18.99,"PC","https://steamdb.info/sub/420825/apps/"],"422":[39.99,"PC","https://steamdb.info/sub/941500/apps/"],"423":[12.25,"PC","https://steamdb.info/app/3195580/"],"434":[19.99,"PC, Nintendo Switch 2","https://steamdb.info/app/2524850/"],"436":[20.49,null,"https://steamdb.info/sub/675280/bundles/"],"438":[24.99,"PC","https://steamdb.info/app/2057760/"],"447":[27.99,"PC VR","https://steamdb.info/app/2981220/"],"448":[38.99,"PC VR","https://steamdb.info/app/2307350/"],"452":[69.99,"PC, Xbox Series X|S","https://steamdb.info/app/2638890/"],"454":[69.99,"Nintendo Switch 2","https://ntdeals.net/be-store/publisher/nintendo"],"455":[69.99,"PC","https://steamdb.info/sub/1496202/apps/"],"456":[59.99,"PC","https://steamdb.info/sub/1479596/apps/"],"462":[69.99,"PC","https://steamdb.info/app/2215200/"],"463":[49.99,"Nintendo Switch 2","https://ntdeals.net/be-store/publisher/nintendo"],"466":[49.99,"PC","https://steamdb.info/app/3219030/"],"470":[59.99,"PC","https://steamdb.info/app/2814990/"]}
DATA
 ,true);
 foreach($rows as $id=>$row){
 if(get_post_type($id)!=='videogames')continue;
 if($row[0]!==null)update_field('field_6b0d7a2dfb1af',$row[0],$id);
 if($row[1]!==null)update_field('field_6b0d7a6bfb1b0',$row[1],$id);
 update_post_meta($id,'vives_game_details_source',esc_url_raw($row[2]));
 }
});