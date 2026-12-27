<?php
/**
 * Plugin Name: VIVES Website Afwerking
 * Description: Gemeenschappelijke CSS voor het VIVES-eindwerk, zonder wijzigingen aan data of functionaliteit.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) exit;
add_action('wp_head',function () {
    ?>
<style id="vives-site-afwerking">
/*
 * The Game Awards – eindwerk VIVES
 * Aanvullende CSS: werkt bovenop de bestaande WordPress-blokken en plugins.
 * De kleuren staan bovenaan, zodat je ze makkelijk zelf kan aanpassen.
 * Algemene vormgeving; behoudt de oorspronkelijke blokken en plugins.
 */
:root {
    --vives-bg: #151515;
    --vives-panel: #202020;
    --vives-border: #383838;
    --vives-text: #f5f5f5;
    --vives-muted: #c1c1c1;
    --vives-red: #ed493b;
    --vives-red-hover: #c82d22;
    --vives-radius: 12px;
}

/* Algemene leesbaarheid en vaste stijl */
body {
    background-color: var(--vives-bg);
    color: var(--vives-text);
}
.wp-site-blocks {
    overflow-wrap: break-word;
}
.wp-site-blocks p {
    line-height: 1.65;
}
.wp-site-blocks h1,
.wp-site-blocks h2,
.wp-site-blocks h3 {
    line-height: 1.22;
    text-wrap: balance;
}
.wp-site-blocks h1 { font-size: clamp(2rem, 4vw, 3.25rem); }
.wp-site-blocks h2 { font-size: clamp(1.5rem, 3vw, 2.25rem); }
.wp-site-blocks a:focus-visible,
.wp-site-blocks button:focus-visible,
.wp-site-blocks input:focus-visible {
    outline: 3px solid #ff8e83;
    outline-offset: 3px;
}

/* Navigatie: dezelfde ruimte en actieve link op elke pagina */
.wp-block-navigation .wp-block-navigation-item__content {
    padding: .5rem .15rem;
    text-underline-offset: .3em;
}
.wp-block-navigation .current-menu-item > .wp-block-navigation-item__content,
.wp-block-navigation .current-menu-ancestor > .wp-block-navigation-item__content,
.wp-block-navigation .wp-block-navigation-item__content[aria-current="page"] {
    color: #ff7568;
    font-weight: 700;
}
.wp-block-navigation .wp-block-navigation-item__content:hover {
    color: #ff7568;
}
.wp-block-navigation__responsive-container.is-menu-open {
    background: var(--vives-bg) !important;
    color: var(--vives-text) !important;
}
.wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation-item__content {
    min-height: 44px;
    display: flex;
    align-items: center;
}

/* Knoppen: één vorm, voldoende ruimte en duidelijke hover */
.wp-block-button__link,
.vw-btn,
.vgq-primary {
    border-radius: 8px !important;
    min-height: 44px;
    padding: .75rem 1.2rem !important;
    font-weight: 650;
    line-height: 1.3;
}
.wp-block-button__link:hover,
.vw-btn:hover,
.vgq-primary:not(:disabled):hover {
    filter: brightness(1.12);
}

/* Home / uitgelichte nominaties */
.gaming-hero {
    min-height: min(460px, 65vh);
    align-items: center;
}
.gaming-hero .wp-block-media-text__content {
    padding: clamp(24px, 5vw, 70px);
}
.gaming-hero .wp-block-media-text__content p:not(:first-child) {
    max-width: 46ch;
}
.gaming-hero .wp-block-media-text__media img {
    width: 100%;
    height: auto;
    object-fit: cover;
}
.vives-home-nominees {
    padding-block: clamp(32px, 5vw, 64px) !important;
}
.vives-home-nominee-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px !important;
    align-items: stretch;
}

/* Herbruikbare kaarten: zelfde rand, afronding en beeldverhouding */
.vives-home-nominee-card,
.vac-card,
.vw-card,
.vw-leader {
    border: 1px solid var(--vives-border) !important;
    border-radius: var(--vives-radius) !important;
    background: var(--vives-panel) !important;
    box-shadow: none !important;
    overflow: hidden;
}
.vives-home-nominee-card {
    display: flex !important;
    flex-direction: column;
    gap: 12px;
    margin: 0 !important;
    min-width: 0;
}
.vives-home-nominee-card p,
.vives-home-nominee-card h3,
.vives-home-nominee-card figure {
    margin: 0 !important;
}
.vives-home-game-link {
    margin-top: auto !important;
    padding-top: 6px;
}
.vives-home-nominee-card img,
.vac-cover img,
.vw-card-image img {
    display: block;
    width: 100%;
    aspect-ratio: 16 / 9;
    object-fit: cover;
}
.vives-home-nominee-card img { border-radius: 7px; }
.vives-home-nominee-card:hover,
.vac-card:hover,
.vw-card:hover,
.vw-leader:hover {
    border-color: var(--vives-red) !important;
}
.vives-home-game-link a,
.vw-nominee-link {
    color: #ff786b !important;
    text-underline-offset: .2em;
}
.vives-home-quiz {
    border: 1px solid var(--vives-border);
    border-radius: var(--vives-radius);
    padding: clamp(24px, 4vw, 40px);
    margin-block: 36px !important;
}

/* Games: catalogus en detailpagina */
body.post-type-archive-videogames .wp-block-post-template,
body.tax-game_genre .wp-block-post-template {
    gap: 24px !important;
}
body.post-type-archive-videogames .wp-block-post-template > li,
body.tax-game_genre .wp-block-post-template > li {
    min-width: 0;
    border: 1px solid var(--vives-border);
    border-radius: var(--vives-radius);
    overflow: hidden;
}
body.post-type-archive-videogames .wp-block-post-featured-image img,
body.tax-game_genre .wp-block-post-featured-image img {
    aspect-ratio: 16 / 9;
    width: 100%;
    object-fit: cover;
}
.vives-game-main {
    padding-inline: clamp(16px, 4vw, 40px) !important;
    padding-block: clamp(24px, 4vw, 48px);
}
.vives-game-cover img {
    border-radius: var(--vives-radius);
}
.vives-game-info,
.vives-game-reviews {
    min-width: 0;
}
.vives-acf-game-details {
    padding-block: 22px 4px !important;
}
.vives-acf-game-details p {
    margin-block: 8px;
}

/* Categorieën en winnaars: ruimte tussen zoekveld, filters en kaarten */
.vac,
.vw-new {
    max-width: 1200px;
    margin-inline: auto;
}
.vac-grid,
.vw-grid {
    gap: 20px !important;
}
.vac-card-copy,
.vw-card-copy {
    padding: 18px !important;
}
.vac-card-copy h3,
.vw-card-copy h4 {
    overflow-wrap: anywhere;
}
.vac-tools,
.vw-toolbar {
    margin-block: 26px !important;
}
.vac-search input,
.vw-search,
.wpc-search-field-wrapper input {
    min-height: 44px;
    background: #232323 !important;
    color: var(--vives-text) !important;
    border: 1px solid #555 !important;
    border-radius: 8px !important;
}
.vac-search input::placeholder,
.vw-search::placeholder,
.wpc-search-field-wrapper input::placeholder {
    color: var(--vives-muted) !important;
}
.vac-filters button,
.vw-tab,
.vives-genre-toggle {
    min-height: 44px;
    border-radius: 8px !important;
}
.vac-filters button[aria-pressed="true"],
.vw-tab[aria-pressed="true"] {
    background: #c92f25 !important;
    border-color: #ed493b !important;
    color: white !important;
}
/* De bestaande zoek- en filterfunctionaliteit blijft bepalen wat zichtbaar is. */
.vac [hidden],
.vw-new [hidden],
.vgq [hidden] {
    display: none !important;
}

/* Quiz: duidelijke antwoordknoppen en voldoende ruimte op gsm */
.vgq {
    max-width: 840px;
    margin-inline: auto;
}
.vgq-choice {
    min-height: 50px;
    border-radius: 8px !important;
    text-align: left;
}
.vgq-choice:focus-visible {
    outline-offset: 3px;
}
.vgq-primary:disabled {
    cursor: not-allowed;
}
.vgq-feedback {
    min-height: 1.5em;
}
.vgq progress {
    accent-color: var(--vives-red);
}

/* Tablet en gsm */
@media (max-width: 900px) {
    .vives-home-nominee-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 600px) {
    .gaming-hero {
        min-height: auto;
        margin-top: 0 !important;
    }
    .gaming-hero .wp-block-media-text__content {
        padding: 25px 20px !important;
    }
    .gaming-hero .wp-block-buttons {
        gap: 10px;
        flex-wrap: wrap;
    }
    .vives-home-nominee-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 16px !important;
    }
    body.post-type-archive-videogames .wp-block-post-template,
    body.tax-game_genre .wp-block-post-template {
        grid-template-columns: minmax(0, 1fr) !important;
    }
    .vac-grid,
    .vw-grid {
        grid-template-columns: minmax(0, 1fr) !important;
    }
    .vac-search input,
    .vw-search {
        width: 100%;
        box-sizing: border-box;
    }
    .vac-filters,
    .vw-tabs {
        flex-wrap: wrap;
        gap: 8px;
    }
    .vgq-choice {
        font-size: 1rem;
    }
}
@media (prefers-reduced-motion: reduce) {
    .vives-home-nominee-card,
    .vac-card,
    .vw-card,
    .vgq-choice {
        transition: none !important;
        animation: none !important;
    }
}
/* About Us: verwijder de overdreven lege ruimte van de paginatemplate. */
body.page-id-67 .wp-site-blocks > main {
    margin-top: 0 !important;
}
body.page-id-67 .wp-site-blocks > main > .wp-block-group {
    padding-top: 20px !important;
    padding-bottom: 24px !important;
}
.vives-about {
    max-width: 1200px;
    margin-inline: auto !important;
}
.vives-about-hero .wp-block-image img {
    display: block;
    margin-inline: auto;
    max-height: 310px;
    width: 100%;
    object-fit: contain;
}
.vives-about .wp-block-columns > .wp-block-column > .wp-block-group {
    box-sizing: border-box;
    height: 100%;
}
.vives-about .wp-block-columns {
    margin-block: 0;
}
.vives-about-hero .wp-block-button.is-style-outline .wp-block-button__link {
    color: #ff7568;
    border-color: #ff7568;
}
@media (max-width: 781px) {
    .vives-about-hero {
        padding: 22px !important;
    }
    .vives-about-hero .wp-block-image img { max-height: 240px; }
}

</style>
<?php
},150);
