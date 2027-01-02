[README.md](https://github.com/user-attachments/files/36898211/README.md)
# The Game Awards – Eindproject Appontwikkeling

**Naam:** Milan Vermaut  
**Opleiding:** Internet of Things – VIVES  
**Vak:** Appontwikkeling  
**Project:** WordPress-website  
**Duur:** 6 weken  
**Laatste update van dit verslag:** 2 januari 2027

## Inleiding

Voor mijn eindwerk heb ik een website gemaakt rond The Game Awards. Ik game zelf graag en vind het altijd tof om te zien welke games er in de prijzen vallen. Vandaar dat ik dit onderwerp gekozen heb.

De bedoeling was om een site te maken waar je niet alleen de nominaties en winnaars kan bekijken, maar ook wat meer te weten komt over de games zelf. Je kan de games opzoeken, kijken op welke platformen ze beschikbaar zijn, de prijs bekijken en een review achterlaten. Daarnaast heb ik nog een pagina met weetjes en een quiz toegevoegd.

Ik wou vooral dat het een website werd die logisch in elkaar zit en die je ook echt zou kunnen gebruiken. De site is een schoolproject en geen officiële website van The Game Awards.

## Inhoud

- [Overzicht van de website](#overzicht-van-de-website)
- [Gebruikte technieken](#gebruikte-technieken)
- [Verloop van de zes weken](#verloop-van-de-zes-weken)
- [Extra functies](#extra-functies)
- [Eigen plug-ins](#eigen-plug-ins)
- [Afwerking van de website](#afwerking-van-de-website)
- [Problemen die ik ben tegengekomen](#problemen-die-ik-ben-tegengekomen)
- [Website opstarten](#website-opstarten)
- [Back-up en GitHub](#back-up-en-github)
- [Wat heb ik getest?](#wat-heb-ik-getest)
- [Wat heb ik geleerd?](#wat-heb-ik-geleerd)

## Overzicht van de website

Ik heb de namen in het menu in het Engels gehouden, omdat dat goed past bij het onderwerp. De meeste uitleg en beschrijvingen op de website zijn in het Nederlands geschreven.

| Pagina | Wat kan je er doen? |
| --- | --- |
| Home | Een eerste indruk krijgen van de website en doorklikken naar de games of nominaties. |
| Games | De games bekijken, opzoeken en filteren op genre. |
| Award Categories | De verschillende categorieën en hun genomineerden bekijken. |
| Winners | De uitslagen bekijken die in de website zijn opgenomen. |
| Gaming Facts | Weetjes lezen over games en hun geschiedenis. |
| Gaming Quiz | Tien vragen beantwoorden en je score bekijken. |
| About Us | Meer te weten komen over wie de website gemaakt heeft en waarom. |

### Links

Dit zijn de adressen die in mijn lokale project gebruikt worden:

| Pagina | Adres |
| --- | --- |
| Home | `/` |
| Games | `/?post_type=videogames` |
| Award Categories | `/categories/` |
| Winners | `/winners/` |
| Gaming Facts | `/blog-2/` |
| Gaming Quiz | `/gaming-quiz/` |
| About Us | `/about-us/` |

Lokaal staat voor deze adressen altijd `http://localhost:8080`.

### Enkele cijfers van het project

Bij de eerdere controles stonden deze aantallen in WordPress:

- 90 games in de catalogus.
- 30 pagina's met nominatiecategorieën.
- 155 nominatiekaarten verspreid over de categorieën. Sommige games komen meerdere keren voor.
- 31 uitslagen in de gegevens van de Winners-pagina.
- 40 vragen in de quiz, waarvan je er telkens 10 krijgt.
- 12 gamingweetjes en 4 games uit de coronaperiode.

De gegevens over prijzen, platformen en awards zijn de gegevens die in mijn schoolproject staan. Dit is geen bevestiging dat ze allemaal nog actueel of officieel juist zijn.

## Gebruikte technieken

| Techniek | Waarvoor heb ik die gebruikt? |
| --- | --- |
| WordPress | De website en de inhoud beheren. |
| Twenty Twenty-Five | Het basisthema van de website. |
| WordPress-blokeditor | Pagina's, templates, header en footer aanpassen. |
| Docker en Docker Compose | WordPress en de databank lokaal laten draaien. |
| MariaDB | De pagina's, games, instellingen en reviews bewaren. |
| CPT UI | Een apart berichttype en genres voor de games aanmaken. |
| Advanced Custom Fields (ACF) | Extra velden toevoegen aan de games. |
| Filter Everything | De catalogus doorzoekbaar maken en filteren op genre. |
| PHP | Extra functies toevoegen aan WordPress. |
| HTML | De inhoud en structuur van de extra onderdelen opbouwen. |
| CSS | De layout, kleuren, kaarten en mobiele weergave aanpassen. |
| JavaScript | De quiz en interactieve filters laten werken. |
| GitHub | De projectbestanden en laboverslagen bijhouden. |
| WSP MCP en tunnelclient | Vanuit ChatGPT verbinding maken met mijn lokale WordPress. |

Code Snippets was ook aanwezig in de WordPress-omgeving. Voor de grotere uitbreidingen heb ik aparte PHP-plug-ins laten toevoegen, zodat het originele thema niet aangepast moest worden.

## Verloop van de zes weken

### Week 1 – WordPress opzetten (labo 1)

Ik ben begonnen met WordPress lokaal op te zetten. Daarvoor heb ik Docker gebruikt. Zo hoefde ik de webserver en de databank niet allemaal apart te installeren op mijn computer.

Er zijn twee belangrijke containers:

- **wordpress:** hier draait de website op.
- **db:** hier draait MariaDB, de databank van WordPress.

De containers kunnen elkaar vinden via het interne Docker-netwerk. WordPress maakt verbinding met MariaDB via `db:3306`.

De website is bereikbaar op poort 8080. Docker stuurt die door naar poort 80 van de WordPress-container. Via Docker-volumes blijven de bestanden en gegevens bewaard als ik de containers stop.

### Week 2 – Pagina's en thema (labo 2)

In het tweede labo ben ik begonnen met de layout en de structuur van de website. Ik heb het thema Twenty Twenty-Five gebruikt en met de blokeditor gewerkt.

Ik heb onder andere:

- De Home-pagina en de blogpagina opgebouwd.
- Een menu gemaakt waarmee je naar de verschillende pagina's kan gaan.
- De header en footer aangepast.
- De kleuren, afbeeldingen en tekst op elkaar afgestemd.
- Een About Us-pagina voorzien.
- De templates aangepast zodat de pagina's hetzelfde uitzicht hebben.

In het begin stonden niet alle onderdelen van de header op de juiste plaats. Dat heb ik aangepast in de templates. Het voordeel van templates is dat ik bijvoorbeeld de header maar op één plaats moet aanpassen.

De blogpagina is later veranderd naar Gaming Facts.

### Week 3 – Games en catalogus (labo 3)

Ik wou niet voor elke game een gewone pagina maken. Daarom heb ik met Custom Post Type UI een apart berichttype aangemaakt voor de games.

De naam in WordPress is Games en de technische naam is `videogames`. Eerst wou ik `games` gebruiken, maar dat gaf een conflict met de bestaande Games-pagina. Vandaar de andere slug.

Daarna heb ik een taxonomie aangemaakt voor genres met de slug `game_genre`. Hiermee kan ik games indelen per genre, zoals Action, Adventure of Racing.

Met Advanced Custom Fields heb ik de veldengroep Game Details gemaakt.

| Veld | Technische naam | Type |
| --- | --- | --- |
| Prijs | `price` | Number |
| Platformen | `platform` | Text |
| Trailer | `trailer` | URL |

Het trailerveld is voorzien, maar dat betekent niet dat er bij elke game een trailer ingevuld of zichtbaar is.

Voor de catalogus heb ik een archieftemplate gebruikt en voor de aparte gamepagina's een single-template:

- `archive-videogames`: het overzicht van de games.
- `single-videogames`: de detailpagina van één game.

Op het overzicht staan de games in kaarten met een afbeelding en titel. Als je op een game klikt, krijg je meer uitleg over die game zelf. De prijs, platformen en genres worden uit WordPress gehaald, zoals de gegevens die met ACF ingevuld zijn.

Later zijn er 78 extra games geïmporteerd bij de 12 games die er al stonden. Daarmee kwam de catalogus op 90 games. Tijdens de import is er ook gekeken of games al bestonden, zodat dezelfde game niet gewoon twee keer toegevoegd werd.

### Week 4 – Zoeken, filteren en reviews (labo 4)

Met 90 games wordt het lastig om een bepaalde game terug te vinden als je alleen maar naar beneden kan scrollen. Daarom heb ik Filter Everything gebruikt.

De filter werkt met het berichttype `videogames` en de taxonomie `game_genre`. Ik heb deze toegevoegd aan het gamesoverzicht via de shortcode:

```text
[fe_widget]
```

Eerst had ik een zoekveld met een dropdown voor de genres. Later is de layout aangepast met inklapbare genreknoppen, omdat dat beter past bij de rest van de website. De aantallen naast de genres staan uit.

Ik heb ook reviews toegevoegd via de gewone reacties van WordPress. Een bezoeker kan een reactie achterlaten bij een game. De beheerder kan die nakijken en modereren. Er is geen apart systeem met sterren voorzien.

Hierbij heb ik ook gekeken naar de verschillende gebruikersrollen. Niet iedereen moet zomaar pagina's of reacties kunnen beheren.

### Week 5 – Back-up en herstel (labo 5)

In dit labo was het de bedoeling om te kunnen terugvallen op een back-up als er iets misloopt met de website.

Een WordPress-back-up bestaat uit meer dan alleen de pagina's. Ik heb zowel de databank als de WordPress-bestanden nodig:

- MariaDB: de inhoud, gamegegevens, reacties en instellingen.
- `wp-content/uploads/`: de afbeeldingen en andere uploads.
- `wp-content/plugins/`: de plug-ins en eigen uitbreidingen.
- `wp-content/themes/`: de themabestanden.

Voor het herstel heb ik een aparte Docker Compose-omgeving opgezet met MariaDB 11.4 en WordPress met PHP 8.3 en Apache.

Er waren problemen met een aantal poorten op Windows. Poorten 8081 tot 8180 waren uitgesloten. Daarom heb ik poort 8080 gebruikt. Op een later moment was er ook een aparte herstelcontainer op poort 8200.

Ik heb de herstelde WordPress-website kunnen openen. Ik heb niet elke game en elk bestand afzonderlijk na het herstel gecontroleerd.

### Week 6 – GitHub en overdracht (labo 6)

In het laatste labo heb ik gewerkt rond de overdracht van mijn project. De bedoeling is dat niet alles alleen op mijn eigen computer staat en dat ik de website later opnieuw kan opzetten.

De repository heet **The-Game-Awards**. Hierbij zijn de README, de Docker Compose-configuratie, de laboverslagen en de eigen code belangrijk. De back-up was te groot om gewoon naar GitHub te uploaden.

Ik heb ook geprobeerd om de site op mijn gsm te openen. Dat ging in het begin niet. Op mijn computer werkt localhost, maar op mijn gsm verwijst localhost naar de gsm zelf. Via het lokale IP-adres van de computer en poort 8080 is het wel gelukt.

Daarnaast heb ik via de WSP MCP-connector en een tunnel verbinding gemaakt tussen ChatGPT en mijn lokale WordPress. Zo konden pagina's, blokken en eigen plug-ins aangepast worden. Die tunnel dient voor de connector en is niet automatisch een openbare website voor bezoekers.

## Extra functies

### Award Categories

Op deze pagina staan de verschillende awardcategorieën. Je kan een categorie openen en bekijken welke games daarin genomineerd zijn.

Omdat er veel categorieën zijn, is er een apart overzicht gemaakt met afbeeldingen en een zoekfunctie. De categorieën worden met PHP uit WordPress gehaald. Hierdoor moet het overzicht niet volledig opnieuw geschreven worden als er een categorie bijkomt.

De shortcode op deze pagina is:

```text
[vives_award_categories]
```

### Winners

Ik vond dat alleen de nominaties niet genoeg waren voor een website rond The Game Awards. Daarom is er later nog een aparte Winners-pagina bijgekomen.

Bovenaan staat er een groter gedeelte voor Game of the Year. Daaronder staan de games met de meeste awards en de uitslagen per categorie.

De gegevens worden bijgehouden in een PHP-functie. PHP telt per game hoeveel awards er in de lijst staan en sorteert ze voor het onderdeel Most Awards. Ik hoef die aantallen dus niet allemaal handmatig in te vullen.

Met JavaScript kan je zoeken en filteren in de uitslagen zonder de pagina opnieuw te laden. De zoekgegevens staan bij de kaarten zelf in HTML-attributen.

```text
[vives_winners_2026]
```

De pagina is later nog eens aangepast omdat de kaarten te veel links stonden. De breedtes en de uitlijning zijn aangepast zodat alles beter in het midden staat. Voor de winnaars worden ook gouden accenten gebruikt.

De uitslagen die in de PHP-lijst staan, moeten nog eens vergeleken worden met de officiële resultaten voor de website publiek gebruikt wordt.

### Gaming Facts

Ik wou ook iets op de website hebben voor mensen die niet alleen naar de nominaties komen kijken.

Gaming Facts bestaat uit drie delen:

- Games die veel gespeeld werden tijdens corona, zoals Minecraft, Fortnite, Warzone en Rocket League.
- **Game History:** weetjes over de geschiedenis van games.
- **Did You Know?:** andere korte gamingweetjes.

Eerst stonden de geschiedenis en de andere weetjes wat door elkaar. Ik heb die daarna in aparte onderdelen gezet en meer ruimte tussen de blokken voorzien.

### Gaming Quiz

De quiz is een van de interactieve onderdelen van het project. Er zitten 40 vragen in de vragenlijst. Elke ronde krijg je 10 vragen met telkens 4 mogelijke antwoorden.

De werking is als volgt:

1. JavaScript kiest tien vragen en zet ze in een willekeurige volgorde.
2. Je kiest een antwoord.
3. Bij een juist antwoord wordt het groen, bij een fout antwoord rood.
4. Je kan je antwoord niet opnieuw kiezen nadat je geantwoord hebt.
5. Na tien vragen krijg je je score op tien.
6. Je kan opnieuw spelen met een andere reeks vragen.

De score wordt niet opgeslagen in de databank. Dat is voor deze quiz ook niet nodig. De quiz houdt tijdens dezelfde sessie rekening met eerder gebruikte vragen.

Later is de quiz nog visueel aangepast, met duidelijkere antwoordknoppen en een voortgangsaanduiding.

```text
[vives_gaming_quiz]
```

### About Us – Behind the Games

Op About Us leg ik uit waarom ik deze website gemaakt heb, wat je erop kan vinden en dat het een schoolproject is voor VIVES.

De eerste versie bestond vooral uit tekst die wat verloren stond op een donkere achtergrond. Bij de afwerking is er een duidelijker gedeelte bovenaan gemaakt met een afbeelding van de trofee, twee knoppen en aparte blokken met uitleg.

De tekst is ook herschreven naar gewone Vlaamse taal. Ik wou niet dat het klonk alsof het door een bedrijf geschreven was, aangezien dit mijn eigen eindwerk voor school is.

## Eigen plug-ins

Voor de extra functies zijn er PHP-bestanden toegevoegd in `wp-content/plugins/`. Hierdoor hoef ik geen code in de originele bestanden van het thema te veranderen.

| Bestand | Functie |
| --- | --- |
| `vives-award-categories.php` | Overzicht van de awardcategorieën. |
| `vives-compact-game-genres.php` | Inklapbare genrefilters. |
| `vives-game-details-fields.php` | Prijs, platformen en genre tonen bij een game. |
| `vives-games-catalog-style.php` | Opmaak van de gamekaarten en detailpagina's. |
| `vives-games-filter-style.php` | Opmaak van de zoekbalk en filters. |
| `vives-gaming-facts-heading.php` | De juiste weergave van Gaming Facts. |
| `vives-gaming-quiz.php` | Vragen, antwoorden en score van de quiz. |
| `vives-home-gaming-atmosphere.php` | De sfeer en hover-effecten op Home. |
| `vives-quiz-visual-upgrade.php` | Extra opmaak van de quiz. |
| `vives-home-red-nominees.php` | De rode Nominees-knop op Home. |
| `vives-award-winners-2026.php` | De gegevens van de Winners-pagina. |
| `vives-winners-redesign.php` | De aangepaste layout en werking van Winners. |
| `vives-winners-center.php` | De uitlijning op Winners. |
| `vives-website-afwerking.php` | De laatste opmaak van de website en About Us. |

De eerste dertien plug-ins waren actief bij de controle op 16 december. De laatste afwerkingsplug-in is op 25 december toegevoegd en geactiveerd.

Er zijn ook tijdelijke importplug-ins gebruikt om games, teksten, prijzen en platformen in de databank in te vullen. Die moeten niet opnieuw geactiveerd worden om de opgeslagen inhoud zichtbaar te maken. De gewone functie- en stijlplug-ins zijn wel nodig voor hun werking.

### Hoe hangt dit samen?

Een shortcode is een korte verwijzing die je in een WordPress-pagina zet. WordPress roept op die plaats de bijhorende PHP-functie op. Daardoor krijg ik bijvoorbeeld de volledige quiz te zien, zonder alle HTML van de quiz in de blokeditor te moeten zetten.

Een klein voorbeeld van hoe een shortcode werkt (vereenvoudigd, niet de echte quizcode):

```php
function vives_voorbeeld() {
    return '<p>Welkom op mijn website!</p>';
}

add_shortcode('vives_voorbeeld', 'vives_voorbeeld');
```

Met `[vives_voorbeeld]` in een pagina zou WordPress die tekst dan weergeven.

De CSS wordt onder andere toegevoegd via WordPress-hooks zoals `wp_head` en `wp_footer`. Zo kan de opmaak op bepaalde pagina's toegepast worden. JavaScript zorgt voor de onderdelen die reageren wanneer je ergens op klikt.

## Afwerking van de website

Na de zes labo's heb ik nog een aantal zaken aangepast. Ik vond dat de website niet alleen moest werken, maar er ook wat proper uit moest zien.

- De donkere achtergrond en rode accenten zijn behouden.
- De homepage heeft meer sfeer gekregen, met grotere afbeeldingen en duidelijke knoppen.
- De gamekaarten en zoekfilters zijn meer op elkaar afgestemd.
- De beschrijvingen van de games gaan over de game zelf, niet alleen over de nominatie.
- De prijs en platformen zijn zo veel mogelijk ingevuld. Bij de laatste controle waren 89 van de 90 prijzen en 89 van de 90 platformen ingevuld. Voor The Witcher IV stond nog geen bevestigde prijs vast.
- Game History en Did You Know? zijn duidelijker gescheiden.
- De Winners-pagina is uitgebreider en beter gecentreerd.
- De footer is eenvoudiger gemaakt. Gaming Quiz is uit de footer gehaald en Winners is toegevoegd. De quiz blijft bereikbaar via het hoofdmenu en de Home-pagina.
- Behind the Games en de rest van About Us zijn op 25 december opnieuw opgebouwd en nadien ook qua tekst aangepast.
- De teksten op meerdere pagina's en in de catalogus zijn minder formeel gemaakt, in gewone Vlaamse taal.
- Er is rekening gehouden met kleinere schermen via CSS-mediaqueries.

De laatste afwerking is in WordPress opgeslagen en opnieuw uitgelezen. Ik moet de volledige website met die laatste wijzigingen nog eens op verschillende schermgroottes bekijken.

## Problemen die ik ben tegengekomen

| Probleem | Oplossing |
| --- | --- |
| De naam `games` gaf een conflict in WordPress. | Het berichttype veranderd naar `videogames`. |
| Bij de genres kreeg ik de melding Invalid taxonomy. | De taxonomie aangepast naar `game_genre`. |
| De header was niet overal hetzelfde. | De templates en de gedeelde header aangepast. |
| De aanpassingen aan de filters waren niet zichtbaar. | Het juiste filterset in Filter Everything aangepast. |
| De reviews waren op een bepaald moment niet meer zichtbaar. | De weergave van de reacties opnieuw aangepast. |
| Sommige poorten waren niet beschikbaar op Windows. | Poort 8080 gebruikt voor de lokale opstelling. |
| Op mijn gsm kon ik localhost niet openen. | Het lokale IP-adres van de computer en poort 8080 gebruikt. |
| Links gingen terug naar localhost bij gebruik van een ander adres. | De URL-instellingen en de links in het menu aangepast. |
| Op Winners stond veel te veel links uitgelijnd. | De breedtes en centrering aangepast met CSS. |
| De tekst en blokken op About Us stonden nogal dicht op elkaar. | De pagina opnieuw opgebouwd en meer ruimte voorzien. |

## Website opstarten

### Wat heb je nodig?

- Docker Desktop of Docker met Docker Compose.
- De projectbestanden.
- Een eigen `.env`-bestand met de juiste databankgegevens.
- De meest recente back-up van de databank en WordPress-bestanden als je mijn volledige website wil herstellen.

### Opstarten via Docker

Open een terminal in de map waar het Compose-bestand staat.

```bash
docker compose up -d
```

Controleer of de containers draaien:

```bash
docker compose ps
```

Open daarna:

- Website: http://localhost:8080/
- WordPress-beheer: http://localhost:8080/wp-admin/

Om de containers te stoppen zonder de gegevens te verwijderen:

```bash
docker compose stop
```

Gebruik niet zomaar `docker compose down -v`, want daarmee kan je ook de volumes met de gegevens verwijderen.

**Belangrijk:** met alleen een nieuw Compose-bestand krijg je nog geen kopie van mijn volledige website. Bij een nieuwe installatie moeten ook de databank en WordPress-bestanden van mijn project hersteld worden.

### Docker Compose

Hieronder staat een vereenvoudigd voorbeeld van de opstelling die ik bij het herstel gebruikt heb. Het is geen letterlijke kopie van het huidige Compose-bestand in de repository.

```yaml
services:
  db:
    image: mariadb:11.4
    environment:
      MARIADB_DATABASE: ${DB_NAME}
      MARIADB_USER: ${DB_USER}
      MARIADB_PASSWORD: ${DB_PASSWORD}
      MARIADB_ROOT_PASSWORD: ${DB_ROOT_PASSWORD}
    volumes:
      - db_data:/var/lib/mysql

  wordpress:
    image: wordpress:php8.3-apache
    ports:
      - "8080:80"
    environment:
      WORDPRESS_DB_HOST: db:3306
      WORDPRESS_DB_NAME: ${DB_NAME}
      WORDPRESS_DB_USER: ${DB_USER}
      WORDPRESS_DB_PASSWORD: ${DB_PASSWORD}
    volumes:
      - wp_data:/var/www/html
    depends_on:
      - db

volumes:
  db_data:
  wp_data:
```

Bij dit voorbeeld hoort een eigen `.env`-bestand. Een voorbeeldbestand voor GitHub kan er zo uitzien:

```dotenv
DB_NAME=wordpress
DB_USER=wordpress
DB_PASSWORD=VUL_HIER_EEN_EIGEN_WACHTWOORD_IN
DB_ROOT_PASSWORD=VUL_HIER_EEN_ANDER_WACHTWOORD_IN
```

De echte wachtwoorden en de API-key van de tunnel zet ik niet op GitHub.

## Back-up en GitHub

De projectcode, Docker-configuratie, het verslag en de zes laboverslagen staan op GitHub. De 14 actieve eigen plug-ins staan in `wp-content/plugins/`. De vijf oudere importplug-ins staan apart in `tools/import-plugins/`, omdat ze niet meer opnieuw uitgevoerd moeten worden.

```text
The-Game-Awards/
├── README.md
├── HERSTEL.md
├── docker-compose.yaml
├── docker-compose.herstel.yaml
├── .env.example
├── .gitignore
├── labo-1.md t/m labo-6.md
├── wp-content/plugins/
└── tools/import-plugins/
```

De databank en WordPress-bestanden bewaar ik apart, omdat die niet automatisch op GitHub terechtkomen wanneer ik iets in WordPress aanpas. De volledige back-up bevat gegevens die niet publiek mogen staan, zoals accounts en lokale instellingen.

### Laatste back-up – 27 december 2026

Ik heb beide volumes van mijn werkende site via Docker Desktop geëxporteerd naar lokale bestanden:

| Bestand | Grootte |
| --- | ---: |
| `worldpressproject_db_data.tar.gz` | 9,42 MB |
| `worldpressproject_wp_data.tar.gz` | 152 MB |

De back-up staat in de map `The-Game-Awards-backup` bij mijn documenten. Voor het herstel is ook het bijhorende lokale `.env`-bestand nodig. De echte wachtwoorden of API-keys zet ik niet op GitHub.

### Hersteltest van de eindversie – 2 januari 2027

Ik heb in Docker Desktop twee nieuwe volumes gemaakt: `tga-hersteltest_db_data` en `tga-hersteltest_wp_data`. Daarin heb ik de twee back-upbestanden geïmporteerd. Daarna heb ik een aparte Compose-configuratie gebruikt om de website op poort 8300 op te starten.

Met die herstelkopie kon ik de website openen. Ik heb de verschillende pagina's, de genrefilters, de quiz, afbeeldingen en prijsweergave nagekeken en bevestigd dat alles werkte. Het originele project werd daarbij niet overschreven. Er is geen afzonderlijk testlogboek van elke klik of elke game gemaakt.

De test is beschreven in [HERSTEL.md](HERSTEL.md). De bijhorende configuratie staat in [docker-compose.herstel.yaml](docker-compose.herstel.yaml).

## Wat heb ik getest?

Hieronder staan de controles die tijdens het project of bij de laatste aanpassingen effectief vastgelegd zijn.

| Onderdeel | Resultaat |
| --- | --- |
| Docker | WordPress draaide op poort 8080. |
| WordPress | De lokale website en de connector waren bereikbaar. |
| Catalogus | Bij de controle stonden er 90 games in de databank. |
| Nominaties | De 30 categoriepagina's waren aanwezig. |
| Zoeken en filteren | De eerdere zoek- en filterversie werkte. |
| Reviews | De weergave is na een probleem opnieuw zichtbaar gemaakt. |
| Quiz | De oorspronkelijke quiz was zichtbaar tijdens het spelen. |
| Gsm | De site is via het lokale IP-adres en poort 8080 geopend. |
| Herstel | Op 2 januari 2027 is de eindversie opnieuw opgestart vanuit de back-up op poort 8300. De pagina's en de belangrijkste functies werkten volgens mijn controle. |
| Winners | De pagina, shortcode en aanpassingen zijn opgeslagen. |
| Laatste afwerking | De aangepaste About Us-pagina en de afwerkingsplug-in zijn in WordPress opgeslagen en opnieuw gecontroleerd via de connector. |
| PHP | Bij verschillende nieuwe of aangepaste plug-ins is een syntaxcontrole uitgevoerd. |

### Nog na te kijken voor de verdediging

- [ ] Alle zeven menulinks op pc en gsm openen.
- [ ] Een game zoeken, genres selecteren en de filters opnieuw wissen.
- [ ] Een game openen en de afbeelding, beschrijving, prijs, platformen en review controleren.
- [ ] Een review plaatsen en controleren of de moderatie werkt.
- [ ] De vernieuwde quiz uitspelen en een nieuwe ronde starten.
- [ ] De zoekfunctie en filters op Winners testen.
- [ ] De laatste afwerking visueel controleren op een klein scherm.
- [ ] Prijzen, platformen, weetjes, nominaties en winnaars nakijken aan de hand van betrouwbare bronnen.
- [x] Een nieuwe volledige back-up maken en de herstelprocedure testen (27 december 2026 en 2 januari 2027).
- [ ] Nakijken of alle nodige bestanden in GitHub staan en of er geen wachtwoorden of API-keys in staan.

### Als ik de site later echt online wil zetten

De lokale website is bedoeld als eindwerk. Als ik ze publiek wil zetten, zou ik eerst een vaste domeinnaam, hosting en HTTPS voorzien. Ook moet ik de databank en URL's correct overzetten, gebruikers en plug-ins beveiligen, de privacy rond reacties nakijken en controleren of ik alle gebruikte afbeeldingen en logo's publiek mag gebruiken.

De lokale MCP-tunnel is daarvoor niet nodig. Die is alleen gebruikt om wijzigingen aan mijn WordPress-site te kunnen doen.

## Wat heb ik geleerd?

Voor dit project kende ik WordPress nog niet zo goed. Ik heb geleerd hoe je meer kan doen dan gewoon pagina's aanmaken en tekst toevoegen.

Ik begrijp nu beter hoe een custom post type werkt, hoe je extra gegevens bij een game kan opslaan en hoe je met templates dezelfde layout kan gebruiken voor meerdere games. Ook heb ik gezien hoe belangrijk het is om de databank en bestanden apart te begrijpen als je een back-up wil maken.

Voor de extra code, het uitzoeken van problemen en het herschrijven van teksten heb ik gebruikgemaakt van ChatGPT. Een aantal PHP-, CSS- en JavaScript-uitbreidingen zijn met die hulp gemaakt en via de WordPress-connector toegevoegd. Voor mijn verdediging is het belangrijk dat ik zelf kan uitleggen waarvoor die onderdelen dienen en hoe ze samenwerken.

Ik ben tevreden met het verschil tussen de eerste versie en de versie die er nu staat. Er zijn nog zaken die ik verder zou kunnen verbeteren, maar ik heb na zes weken een website waar je games kan bekijken, filteren, nominaties en winnaars kan opzoeken, weetjes kan lezen en een quiz kan spelen.

---

Schoolproject – Milan Vermaut – VIVES, Internet of Things.
