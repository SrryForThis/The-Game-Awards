<?php
/**
 * Plugin Name: VIVES Award Categories
 * Description: Responsive overview of award categories with live filtering and nominee artwork.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) { exit; }

add_shortcode('vives_award_categories', function () {
    $groups = array(
        array('01', 'Hoofdprijzen', 'De belangrijkste prijzen van de avond.', array(178,179,180,181,182,183,184)),
        array('02', 'Impact & community', 'Originele games, toegankelijkheid en contact met spelers.', array(185,186,187,188,189,190,191,192)),
        array('03', 'Gamegenres', 'Van actie en avontuur tot sport en strategie.', array(193,194,195,196,197,198,199,200)),
        array('04', 'Entertainment & esports', 'Van films en series over games tot esports.', array(201,202,203,204,205,206,207))
    );
    $rows = array(); $used = array(); $total = 0;
    foreach ($groups as $group) {
        foreach ($group[3] as $id) {
            $page = get_post($id);
            if (!$page || $page->post_type !== 'page' || $page->post_status !== 'publish' || post_password_required($page)) { continue; }
            $images = array(); $names = array(); $count = 0;
            foreach (parse_blocks($page->post_content) as $block) {
                if ($block['blockName'] !== 'core/group') { continue; }
                foreach ($block['innerBlocks'] as $card) {
                    $name = ''; $image = 0;
                    foreach ($card['innerBlocks'] as $part) {
                        if ($part['blockName'] === 'core/heading') { $name = trim(wp_strip_all_tags($part['innerHTML'])); }
                        if ($part['blockName'] === 'core/image') { $image = (int) ($part['attrs']['id'] ?? 0); }
                    }
                    if ($name !== '') { $names[] = $name; $count++; }
                    if ($image && wp_attachment_is_image($image)) { $images[] = $image; }
                }
            }
            $cover = $images[0] ?? 0;
            foreach ($images as $image) {
                if (!isset($used[$image])) { $cover = $image; break; }
            }
            if ($cover) { $used[$cover] = true; }
            $rows[$id] = array('title'=>get_the_title($page), 'url'=>get_permalink($page), 'image'=>$cover, 'count'=>$count, 'names'=>implode(' ', $names));
            $total += $count;
        }
    }
    $uid = wp_unique_id('vac-');
    ob_start();
    ?>
    <style>
    .vac{color:#f5f5f5;max-width:1340px;margin:0 auto 60px;font-family:inherit}.vac *{box-sizing:border-box}.vac [hidden]{display:none!important}.vac a{color:inherit;text-decoration:none}.vac a:focus-visible,.vac button:focus-visible,.vac input:focus-visible{outline:2px solid #ff6759;outline-offset:4px}
    .vac .vac-kicker{display:block;color:#ff6759;font-size:12px;font-weight:800;letter-spacing:2px;text-transform:uppercase;margin:0 0 10px}.vac .vac-intro{display:flex;align-items:end;justify-content:space-between;gap:24px;padding:4px 0 24px}.vac h2,.vac h3{color:#fff;margin:0;line-height:1.2}.vac .vac-intro h2{font-size:clamp(2rem,4vw,3.8rem);letter-spacing:-.04em}.vac p{color:#c8c8c8;line-height:1.6;margin:8px 0 0}.vac .vac-stats{display:flex;gap:28px;flex-shrink:0}.vac .vac-stat strong{display:block;color:#fff;font-size:30px;line-height:1.1}.vac .vac-stat span{color:#aaa;font-size:12px;text-transform:uppercase;letter-spacing:.07em}
    .vac .vac-feature{display:grid;grid-template-columns:1fr 1.25fr;align-items:stretch;min-height:300px;background:#1c1c1c;border:1px solid #64362d;border-radius:16px;overflow:hidden;margin:6px 0 28px}.vac .vac-feature-copy{padding:clamp(24px,4vw,48px);display:flex;flex-direction:column;justify-content:center;align-items:flex-start}.vac .vac-feature h3{font-size:clamp(2rem,4vw,3.4rem);letter-spacing:-.03em}.vac .vac-feature-art{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));min-height:250px;overflow:hidden;gap:4px;background:#131313}.vac .vac-feature-art img{width:100%;height:100%;min-height:250px;object-fit:cover;display:block;margin:0}.vac .vac-cta{background:#e83020;color:#fff;display:inline-block;padding:12px 18px;font-size:14px;font-weight:700;border-radius:8px;margin-top:22px}
    .vac .vac-tools{display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:space-between;margin:16px 0 30px;padding:18px;background:#1b1b1b;border:1px solid #363636;border-radius:12px}.vac .vac-search{flex:1 1 270px;min-width:0}.vac input{width:100%;padding:12px 14px;background:#121212;color:#fff;border:1px solid #4a4a4a;border-radius:8px;font:inherit}.vac input::placeholder{color:#b4b4b4}.vac .vac-filters{display:flex;gap:7px;flex-wrap:wrap}.vac button{background:#272727;border:1px solid #414141;color:#eee;font:inherit;font-size:13px;font-weight:600;padding:9px 13px;border-radius:7px;cursor:pointer}.vac button[aria-pressed="true"]{background:#e83020;color:white;border-color:#e83020}.vac button:hover{border-color:#ff6759}
    .vac .vac-section{margin:0 0 48px;scroll-margin-top:24px}.vac .vac-section-head{display:flex;justify-content:space-between;align-items:end;gap:18px;padding:0 0 18px;border-bottom:1px solid #333;margin-bottom:20px}.vac .vac-section-head h2{font-size:clamp(1.5rem,3vw,2.1rem)}.vac .vac-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}.vac .vac-card{display:flex;flex-direction:column;min-width:0;background:#202020;border:1px solid #383838;border-radius:12px;overflow:hidden;transition:border-color .2s,transform .2s,box-shadow .2s}.vac .vac-card:hover,.vac .vac-feature:hover{border-color:#e83020;box-shadow:0 10px 24px #0005}.vac .vac-card:hover{transform:translateY(-3px)}.vac .vac-cover{aspect-ratio:16/9;overflow:hidden;background:#272727}.vac .vac-cover img{width:100%;height:100%;object-fit:cover;display:block;margin:0;transition:transform .3s}.vac .vac-card:hover img{transform:scale(1.035)}.vac .vac-card-copy{display:flex;flex:1;flex-direction:column;padding:15px 16px 17px;gap:10px}.vac .vac-card-copy h3{font-size:17px;font-weight:700}.vac .vac-card-foot{display:flex;justify-content:space-between;align-items:center;gap:6px;margin-top:auto;color:#b9b9b9;font-size:12px}.vac .vac-arrow{color:#ff6759;font-size:20px;line-height:1}.vac .vac-section[data-group="01"] .vac-card:first-child,.vac .vac-section[data-group="01"] .vac-card:nth-child(2){grid-column:span 2}.vac .vac-section[data-group="01"] .vac-card:first-child .vac-cover,.vac .vac-section[data-group="01"] .vac-card:nth-child(2) .vac-cover{aspect-ratio:21/9}.vac .vac-section[data-group="01"] .vac-card:first-child h3,.vac .vac-section[data-group="01"] .vac-card:nth-child(2) h3{font-size:22px}.vac .vac-empty{padding:35px;border:1px solid #444;border-radius:12px;text-align:center}.vac .vac-results{font-size:13px;color:#b9b9b9;margin:0 0 20px}
    @media(max-width:1000px){.vac .vac-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.vac .vac-section[data-group="01"] .vac-card:first-child,.vac .vac-section[data-group="01"] .vac-card:nth-child(2){grid-column:span 1}}
    @media(max-width:720px){.vac .vac-intro{align-items:flex-start;flex-direction:column}.vac .vac-feature{grid-template-columns:1fr}.vac .vac-feature-art{min-height:150px;grid-row:1}.vac .vac-feature-art img{min-height:150px;max-height:210px}.vac .vac-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.vac .vac-section-head{align-items:start;flex-direction:column;gap:0}.vac .vac-card-copy{padding:12px}.vac .vac-card-copy h3{font-size:15px}.vac .vac-tools{padding:12px}.vac .vac-section[data-group="01"] .vac-card:first-child h3,.vac .vac-section[data-group="01"] .vac-card:nth-child(2) h3{font-size:15px}}
    @media(max-width:370px){.vac .vac-grid{grid-template-columns:1fr}}
    @media(prefers-reduced-motion:reduce){.vac .vac-card,.vac .vac-cover img{transition:none}.vac .vac-card:hover{transform:none}}
    </style>
    <div id="<?php echo esc_attr($uid); ?>" class="vac">
        <div class="vac-intro">
            <div><span class="vac-kicker">The Game Awards 2026</span><h2>Explore the Awards</h2><p>Hier vind je alle categorieën en wie ervoor genomineerd was.</p></div>
            <div class="vac-stats"><div class="vac-stat"><strong><?php echo count($rows); ?></strong><span>Categorieën</span></div><div class="vac-stat"><strong><?php echo (int) $total; ?></strong><span>Nominaties</span></div></div>
        </div>
        <?php if (isset($rows[178])) : $featured = $rows[178]; ?>
        <a class="vac-feature" href="<?php echo esc_url($featured['url']); ?>" data-group="01" data-search="<?php echo esc_attr($featured['title'].' '.$featured['names']); ?>">
            <div class="vac-feature-copy"><span class="vac-kicker">De hoofdprijs · 2026</span><h3>Game of the Year</h3><p><?php echo (int)$featured['count']; ?> genomineerden voor de grootste prijs van de avond.</p><span class="vac-cta">Bekijk de nominaties &rarr;</span></div>
            <div class="vac-feature-art" aria-hidden="true"><?php foreach (array(211,214,215) as $art) { echo wp_get_attachment_image($art,'large',false,array('alt'=>'','loading'=>'eager')); } ?></div>
        </a>
        <?php endif; ?>
        <div class="vac-tools"><div class="vac-search"><label for="<?php echo esc_attr($uid.'-search'); ?>" class="screen-reader-text">Zoek categorie of game</label><input id="<?php echo esc_attr($uid.'-search'); ?>" type="search" placeholder="Zoek een categorie of game..." autocomplete="off"></div>
            <div class="vac-filters" role="group" aria-label="Filter categorieën">
                <?php foreach (array('all'=>'Alles','01'=>'Hoofdprijzen','02'=>'Community','03'=>'Genres','04'=>'Esports & meer') as $key=>$label) : ?>
                <button type="button" data-filter="<?php echo esc_attr($key); ?>" aria-pressed="<?php echo $key==='all'?'true':'false'; ?>"><?php echo esc_html($label); ?></button>
                <?php endforeach; ?>
            </div>
        </div>
        <p class="vac-results" role="status" aria-live="polite"><?php echo count($rows); ?> categorieën</p>
        <?php foreach ($groups as $group) : ?>
        <section class="vac-section" data-group="<?php echo esc_attr($group[0]); ?>">
            <div class="vac-section-head"><div><span class="vac-kicker">/ <?php echo esc_html($group[0]); ?></span><h2><?php echo esc_html($group[1]); ?></h2></div><p><?php echo esc_html($group[2]); ?></p></div>
            <div class="vac-grid">
            <?php foreach ($group[3] as $id) : if ($id===178 || !isset($rows[$id])) {continue;} $row=$rows[$id]; ?>
                <a class="vac-card" href="<?php echo esc_url($row['url']); ?>" data-search="<?php echo esc_attr($row['title'].' '.$row['names']); ?>">
                    <div class="vac-cover"><?php if ($row['image']) { echo wp_get_attachment_image($row['image'],'medium_large',false,array('alt'=>'','loading'=>'lazy')); } ?></div>
                    <div class="vac-card-copy"><h3><?php echo esc_html($row['title']); ?></h3><div class="vac-card-foot"><span><?php echo (int)$row['count']; ?> nominaties</span><span class="vac-arrow" aria-hidden="true">&rarr;</span></div></div>
                </a>
            <?php endforeach; ?>
            </div>
        </section>
        <?php endforeach; ?>
        <div class="vac-empty" hidden>Geen categorie gevonden. Probeer eens een andere zoekterm.</div>
    </div>
    <script>
    (function(){
        const root=document.getElementById(<?php echo wp_json_encode($uid); ?>);
        if(!root)return;
        const input=root.querySelector('input'), buttons=Array.from(root.querySelectorAll('button[data-filter]')), sections=Array.from(root.querySelectorAll('.vac-section')), featured=root.querySelector('.vac-feature');
        let active='all';
        function normalize(s){return s.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim();}
        function apply(){
            const terms=normalize(input.value).split(/\s+/).filter(Boolean);
            const match=el=>terms.every(t=>normalize(el.dataset.search||'').includes(t));
            let count=0;
            if(featured){featured.hidden=!(match(featured)&&(active==='all'||active==='01'));if(!featured.hidden)count++;}
            sections.forEach(section=>{
                let visible=0;section.querySelectorAll('.vac-card').forEach(card=>{card.hidden=!(match(card)&&(active==='all'||active===section.dataset.group));if(!card.hidden){visible++;count++;}});
                section.hidden=visible===0;
            });
            root.querySelector('.vac-results').textContent=count+(count===1?' categorie':' categorieën');
            root.querySelector('.vac-empty').hidden=count!==0;
        }
        input.addEventListener('input',apply);
        buttons.forEach(b=>b.addEventListener('click',()=>{active=b.dataset.filter;buttons.forEach(x=>x.setAttribute('aria-pressed',String(x===b)));apply();}));
    })();
    </script>
    <?php
    return ob_get_clean();
});
