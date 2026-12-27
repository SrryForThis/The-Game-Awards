# Eigen plug-ins

Hier staan de 14 eigen plug-ins van mijn eindwerk die actief waren in WordPress bij de controle op 27 december 2026. De PHP-bestanden zijn rechtstreeks uit mijn WordPress-installatie gekopieerd.

| Bestand | Versie |
| --- | --- |
| `vives-award-categories.php` | 1.0.0 |
| `vives-award-winners-2026.php` | 1.0.0 |
| `vives-compact-game-genres.php` | 1.0.0 |
| `vives-game-details-fields.php` | 1.0.0 |
| `vives-games-catalog-style.php` | 1.0.0 |
| `vives-games-filter-style.php` | 1.0.0 |
| `vives-gaming-facts-heading.php` | 1.1.0 |
| `vives-gaming-quiz.php` | 1.1.0 |
| `vives-home-gaming-atmosphere.php` | 1.0.0 |
| `vives-quiz-visual-upgrade.php` | 1.0.0 |
| `vives-home-red-nominees.php` | 1.0 |
| `vives-website-afwerking.php` | 1.0.0 |
| `vives-winners-center.php` | 1.0.0 |
| `vives-winners-redesign.php` | 1.0.0 |

## Gebruiken bij herstel

- Zet de eigen PHP-bestanden rechtstreeks in `wp-content/plugins/` van WordPress (in de Docker-container: `/var/www/html/wp-content/plugins/`).
- Installeer ook de externe plug-ins die beschreven staan in het hoofdverslag, zoals CPT UI, ACF en Filter Everything.
- Bij herstel van de volledige databank en WordPress-volume worden de instellingen en actieve plug-ins normaal mee hersteld. Bij een nieuwe installatie moet je de nodige plug-ins zelf activeren.
- De drie Winners-plug-ins horen samen. Laat de gegevensplug-in `vives-award-winners-2026.php` aanwezig als je de redesign gebruikt.
- Verschillende uitbreidingen verwijzen naar bestaande WordPress-pagina's, afbeeldingen en gegevens. Daarom heb je ook de bijhorende databank en uploads nodig om mijn website volledig te herstellen.

Deze code alleen is dus geen volledige back-up van de website. De oudere importplug-ins staan apart in `tools/import-plugins/`. Die zijn niet meer actief en moet je niet opnieuw uitvoeren.
