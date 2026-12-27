<?php
/**
 * Plugin Name: VIVES Gaming Quiz
 * Description: Interactieve gamingquiz met een vragenbank en willekeurige rondes.
 * Version: 1.1.0
 */
if (!defined('ABSPATH')) { exit; }
add_shortcode('vives_gaming_quiz', function () {
    ob_start();
    ?>
    <style>
    .vgq{max-width:900px;margin:32px auto 64px;padding:clamp(20px,4vw,48px);background:#1b1b1b;color:#f5f5f5;border:1px solid #383838;border-radius:20px;box-sizing:border-box;font-family:inherit}
    .vgq *{box-sizing:border-box}.vgq .vgq-kicker{font-size:12px;letter-spacing:2px;font-weight:800;color:#ff6b5b;text-transform:uppercase;margin:0 0 12px}
    .vgq h2{color:#fff;font-size:clamp(25px,4vw,36px);line-height:1.2;margin:16px 0 24px}.vgq .vgq-meta{display:flex;justify-content:space-between;gap:12px;font-size:14px;color:#ccc;margin-bottom:12px}
    .vgq progress{display:block;width:100%;height:8px;accent-color:#e83020;margin-bottom:30px}
    .vgq .vgq-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
    .vgq button{font:inherit;cursor:pointer}.vgq .vgq-choice{display:block;text-align:left;width:100%;min-height:64px;border:1px solid #4a4a4a;background:#252525;color:#fff;padding:16px;border-radius:10px;font-weight:600;line-height:1.35}
    .vgq .vgq-choice:not(:disabled):hover,.vgq button:focus-visible{border-color:#ff6759;outline:2px solid #ff6759;outline-offset:3px}
    .vgq .vgq-choice:disabled{cursor:default;opacity:1}.vgq .vgq-choice.vgq-right{background:#173929;border-color:#59c88a}.vgq .vgq-choice.vgq-wrong{background:#492322;border-color:#ff6759}
    .vgq .vgq-feedback{margin:20px 0 10px;min-height:28px;line-height:1.6;color:#eee}.vgq .vgq-primary{background:#e83020;color:white;border:0;border-radius:8px;padding:13px 22px;font-weight:700}.vgq .vgq-primary:disabled{opacity:.5;cursor:default}
    .vgq .vgq-result{text-align:center;padding:32px 0}.vgq .vgq-score{font-size:clamp(44px,9vw,76px);font-weight:800;color:#ff6759;margin:12px 0}.vgq [hidden]{display:none!important}
    @media(max-width:600px){.vgq .vgq-options{grid-template-columns:1fr}}
    </style>
    <div class="vgq">
      <p class="vgq-kicker">The Game Awards &middot; 40 vragen &middot; 10 per ronde</p>
      <div class="vgq-play">
        <div class="vgq-meta"><span class="vgq-count"></span><span class="vgq-live-score"></span></div>
        <progress value="0" max="10" aria-label="Quizvoortgang"></progress>
        <h2 class="vgq-question" tabindex="-1"></h2>
        <div class="vgq-options"></div>
        <p class="vgq-feedback" role="status" aria-live="polite"></p>
        <button type="button" class="vgq-primary vgq-next" disabled>Volgende vraag &rarr;</button>
      </div>
      <div class="vgq-result" hidden>
        <p class="vgq-kicker">Ronde gespeeld!</p>
        <h2 tabindex="-1">Jouw resultaat</h2>
        <p class="vgq-score"></p><p class="vgq-summary"></p>
        <button type="button" class="vgq-primary vgq-restart">Speel opnieuw</button>
      </div>
      <noscript>Schakel JavaScript in om de quiz te spelen.</noscript>
    </div>
    <script>
    (function(){
      'use strict';
      const root=document.currentScript.previousElementSibling;
      const questions=[["Wie is de bekende loodgieter van Nintendo?",["Link","Mario","Sonic","Kirby"],1,"Mario is die bekende loodgieter van Nintendo."],["In welke game bouw je met blokken en kom je Creepers tegen?",["Terraria","Roblox","Minecraft","Fortnite"],2,"Creepers zijn herkenbare vijanden uit Minecraft."],["Hoe heet de held die je in The Legend of Zelda: Ocarina of Time bestuurt?",["Link","Zelda","Ganondorf","Tingle"],0,"Je speelt als Link."],["Welke studio maakte Grand Theft Auto V?",["Ubisoft","Capcom","Remedy Entertainment","Rockstar North"],3,"Rockstar North maakte GTA V."],["Welke game won Game of the Year tijdens The Game Awards 2023?",["Alan Wake 2","Baldur's Gate 3","Marvel's Spider-Man 2","Super Mario Bros. Wonder"],1,"Baldur's Gate 3 won de hoofdprijs in 2023."],["Welke studio ontwikkelde The Witcher 3: Wild Hunt?",["CD Projekt Red","Bethesda Game Studios","BioWare","FromSoftware"],0,"The Witcher 3 is ontwikkeld door CD Projekt Red."],["In welke game gebruik je een portal gun om puzzels op te lossen?",["Half-Life 2","Control","Portal","Titanfall 2"],2,"Met die portal gun los je puzzels op in Portal."],["Welke game won Game of the Year bij The Game Awards 2022?",["God of War Ragnarök","Horizon Forbidden West","Stray","Elden Ring"],3,"Elden Ring won in 2022."],["In welke gamereeks speelt Master Chief?",["Gears of War","Halo","Destiny","Mass Effect"],1,"Master Chief is een hoofdpersonage uit Halo."],["Welke uitgever brengt de Resident Evil-reeks uit?",["SEGA","Konami","Capcom","Square Enix"],2,"Resident Evil is een reeks van Capcom."],["Welke game won Game of the Year bij The Game Awards 2024?",["Balatro","Final Fantasy VII Rebirth","Metaphor: ReFantazio","Astro Bot"],3,"Astro Bot won de hoofdprijs in 2024."],["Welke game won Game of the Year bij The Game Awards 2018?",["God of War","Red Dead Redemption 2","Celeste","Marvel's Spider-Man"],0,"God of War won in 2018."],["Welke game won Game of the Year bij The Game Awards 2017?",["Persona 5","Super Mario Odyssey","The Legend of Zelda: Breath of the Wild","Horizon Zero Dawn"],2,"Breath of the Wild won in 2017."],["In welk jaar ging The Game Awards voor het eerst door?",["2010","2014","2016","2020"],1,"De eerste editie was in 2014."],["Welke game won Game of the Year bij The Game Awards 2021?",["Deathloop","Psychonauts 2","Resident Evil Village","It Takes Two"],3,"It Takes Two won in 2021."],["Welke game won Game of the Year bij The Game Awards 2019?",["Sekiro: Shadows Die Twice","Control","Death Stranding","Resident Evil 2"],0,"Sekiro: Shadows Die Twice won in 2019."],["Welke game won Game of the Year bij The Game Awards 2020?",["Hades","Ghost of Tsushima","The Last of Us Part II","Doom Eternal"],2,"The Last of Us Part II won in 2020."],["Hoe heet de broer van Mario?",["Wario","Luigi","Yoshi","Toad"],1,"Luigi is Mario's broer."],["In welke verzonnen stad speelt GTA V zich vooral af?",["Liberty City","Vice City","San Fierro","Los Santos"],3,"Los Santos is de belangrijkste stad in GTA V."],["Wie is het hoofdpersonage van Red Dead Redemption 2 tijdens het grootste deel van het verhaal?",["Arthur Morgan","John Marston","Dutch van der Linde","Micah Bell"],0,"Arthur Morgan is de hoofdrolspeler tijdens het grootste deel van het verhaal."],["Welke kleur heeft Sonic the Hedgehog?",["Rood","Groen","Blauw","Geel"],2,"Sonic is een blauwe egel."],["In welke gamereeks vind je de regio Kanto?",["Final Fantasy","Pokémon","Dragon Quest","Fire Emblem"],1,"Kanto is de oorspronkelijke Pokémon-regio."],["In welke game vind je een eiland met een Battle Bus?",["Apex Legends","PUBG","Warzone","Fortnite"],3,"De Battle Bus brengt spelers boven het eiland in Fortnite."],["Welke studio ontwikkelde Elden Ring?",["FromSoftware","Team Ninja","PlatinumGames","Capcom"],0,"Elden Ring is ontwikkeld door FromSoftware."],["Welke game draait rond de wetenschapper Gordon Freeman?",["Doom","Quake","Half-Life","BioShock"],2,"Gordon Freeman is de hoofdrolspeler van Half-Life."],["Hoe heet de onderwaterstad in de eerste BioShock?",["Columbia","Rapture","Night City","City 17"],1,"BioShock speelt zich af in Rapture."],["Welke game speelt zich grotendeels af in Night City?",["Watch Dogs","Deus Ex: Human Revolution","Control","Cyberpunk 2077"],3,"Cyberpunk 2077 speelt zich vooral af in Night City."],["Welke uitgever bracht de eerste PlayStation op de markt?",["Sony","Nintendo","SEGA","Microsoft"],0,"De PlayStation is ontwikkeld en uitgebracht door Sony."],["Welk bedrijf brengt de Xbox-consoles uit?",["Valve","Sony","Microsoft","Nintendo"],2,"Xbox is een merk van Microsoft."],["Welke handheld werd in 1989 door Nintendo uitgebracht?",["Nintendo DS","Game Boy","PS Vita","Game Gear"],1,"De oorspronkelijke Game Boy verscheen in 1989."],["In welke game speel je als een kat in een futuristische stad?",["Inside","Limbo","Little Nightmares","Stray"],3,"In Stray speel je als een zwerfkat."],["Welke game bevat de detective Cole Phelps?",["L.A. Noire","Mafia II","Max Payne 3","Sleeping Dogs"],0,"Cole Phelps is de detective in L.A. Noire."],["In welke reeks speelt Kratos de hoofdrol?",["Devil May Cry","Darksiders","God of War","Prince of Persia"],2,"Kratos is de centrale held van God of War."],["Welke voetbalgame kwam vanaf 2023 in de plaats van FIFA bij EA?",["eFootball","EA Sports FC","Football Manager","UFL"],1,"EA ging vanaf dan verder onder de naam EA Sports FC."],["Welke game combineert voetbal met raketauto's?",["Trackmania","Fall Guys","Forza Horizon","Rocket League"],3,"In Rocket League speel je voetbal met auto's."],["Wat betekent NPC in videogames?",["Non-player character","New player console","Network play control","Next power challenge"],0,"NPC staat voor non-player character."],["Wat betekent FPS als aanduiding voor een gamegenre?",["Fast play strategy","Free player server","First-person shooter","Fantasy puzzle simulator"],2,"FPS staat als genre voor first-person shooter."],["Welke game draait rond vallende blokken die je in lijnen plaatst?",["Puyo Puyo","Tetris","Pac-Man","Breakout"],1,"In Tetris probeer je volledige horizontale lijnen te vormen."],["In welke gamereeks speel je als Lara Croft?",["Uncharted","Horizon Zero Dawn","Mirror's Edge","Tomb Raider"],3,"Lara Croft is het hoofdpersonage van Tomb Raider."],["Welke studio ontwikkelde de game Hades?",["Supergiant Games","Team Cherry","Mojang Studios","Hazelight Studios"],0,"Hades werd ontwikkeld door Supergiant Games."]];
      const get=s=>root.querySelector(s);
      let index=0,score=0,answered=false,order=[],pool=[];
      const roundSize=10;
      function shuffle(a){for(let i=a.length-1;i>0;i--){const j=Math.floor(Math.random()*(i+1));[a[i],a[j]]=[a[j],a[i]];}return a;}
      function render(focus){
        answered=false;
        const q=order[index];
        get('.vgq-count').textContent='Vraag '+(index+1)+' / '+order.length;
        get('.vgq-live-score').textContent='Score: '+score;
        get('progress').max=order.length;get('progress').value=index;
        get('.vgq-question').textContent=q[0];
        const options=get('.vgq-options');options.replaceChildren();
        get('.vgq-feedback').textContent='';
        const next=get('.vgq-next');next.disabled=true;
        next.textContent=index===order.length-1?'Bekijk resultaat':'Volgende vraag →';
        shuffle(q[1].map((label,id)=>({label,id}))).forEach(o=>{
          const button=document.createElement('button');button.type='button';button.className='vgq-choice';button.textContent=o.label;
          button.dataset.answer=String(o.id);button.addEventListener('click',()=>choose(o.id,button));options.append(button);
        });
        if(focus)get('.vgq-question').focus();
      }
      function choose(id,button){
        if(answered)return;answered=true;
        const q=order[index];const correct=id===q[2];
        if(correct)score++;
        root.querySelectorAll('.vgq-choice').forEach(b=>{b.disabled=true;if(Number(b.dataset.answer)===q[2])b.classList.add('vgq-right');});
        if(!correct)button.classList.add('vgq-wrong');
        get('.vgq-feedback').textContent=(correct?'Juist! ':'Niet helemaal. Het juiste antwoord is '+q[1][q[2]]+'. ')+q[3];
        get('.vgq-live-score').textContent='Score: '+score;
        get('progress').value=index+1;get('.vgq-next').disabled=false;
      }
      function finish(){
        get('.vgq-play').hidden=true;get('.vgq-result').hidden=false;
        get('.vgq-score').textContent=score+' / '+order.length;
        get('.vgq-summary').textContent=score===10?'Amai, 10 op 10!':score>=7?'Goed gespeeld! Je kent er duidelijk iets van.':score>=4?'Goed geprobeerd! Kan je nog wat beter scoren?':'Probeer nog eens een ronde!';
        get('.vgq-result h2').focus();
      }
      function start(focus){
        if(pool.length<roundSize){
          const previous=new Set(order);
          const fresh=shuffle(questions.filter(q=>!previous.has(q)));
          pool=fresh.concat(shuffle(questions.filter(q=>previous.has(q))));
        }
        order=pool.splice(0,roundSize);score=0;index=0;get('.vgq-play').hidden=false;get('.vgq-result').hidden=true;render(focus);
      }
      get('.vgq-next').addEventListener('click',()=>{if(!answered)return;index++;if(index===order.length)finish();else render(true);});
      get('.vgq-restart').addEventListener('click',()=>start(true));
      start(false);
    })();
    </script>
    <?php
    return ob_get_clean();
});
