# Mijn eindwerk herstellen – The Game Awards

**Milan Vermaut – VIVES, Internet of Things**

Met deze handleiding kan je mijn afgewerkte WordPress-website opnieuw opstarten in Docker. Ik heb deze manier zelf getest op 2 januari 2027 met de back-up van 27 december 2026.

## 1. Wat heb je nodig?

- Docker Desktop met Docker Compose.
- `worldpressproject_db_data.tar.gz` (9,42 MB).
- `worldpressproject_wp_data.tar.gz` (152 MB).
- [docker-compose.herstel.yaml](docker-compose.herstel.yaml).
- Het lokale `.env`-bestand met de databankinstellingen die bij de back-up horen.

De twee archieven bevatten de eigenlijke website en databank. GitHub alleen bevat dus niet de volledige website. De back-up en eventuele lokale toegangsgegevens worden apart en privé doorgegeven; ze horen niet op publieke GitHub. Gebruik geen persoonlijke wachtwoorden of API-keys in gedeelde projectbestanden.

## 2. De back-up importeren

1. Start Docker Desktop.
2. Open **Volumes**.
3. Maak twee nieuwe lege volumes aan: `tga-hersteltest_db_data` en `tga-hersteltest_wp_data`.
4. Klik op het nieuwe databankvolume en kies **Import**, dan **Local file**.
5. Selecteer `worldpressproject_db_data.tar.gz` en importeer het bestand.
6. Herhaal dit voor het nieuwe WordPress-volume met `worldpressproject_wp_data.tar.gz`.

| Volume | Bestand |
| --- | --- |
| `tga-hersteltest_db_data` | `worldpressproject_db_data.tar.gz` |
| `tga-hersteltest_wp_data` | `worldpressproject_wp_data.tar.gz` |

Importeren vervangt de bestaande inhoud van een volume. Gebruik daarom alleen de nieuwe, lege volumes en nooit de originele volumes van een werkende installatie. De export- en importfunctie is in de klassieke Docker Desktop-weergave te vinden. Log indien nodig in bij Docker Desktop.

## 3. Projectmap maken

Zet `docker-compose.herstel.yaml` en het bij de back-up horende lokale `.env`-bestand in dezelfde map, bijvoorbeeld `The-Game-Awards-hersteltest`. De `.env.example` op GitHub toont alleen welke variabelen er nodig zijn; het is geen werkend wachtwoordenbestand.

Open een terminal in die map en start de twee containers:

```powershell
docker compose -p tga-hersteltest -f docker-compose.herstel.yaml up -d
```

Controleer of ze draaien:

```powershell
docker compose -p tga-hersteltest -f docker-compose.herstel.yaml ps
```

Open [http://localhost:8300](http://localhost:8300).

De gewone website kan tegelijkertijd op poort 8080 blijven draaien. De hersteltest gebruikt aparte volumes en poort 8300 en is alleen lokaal bereikbaar. Als poort 8300 al in gebruik is, maak die vrij of pas zowel de poortmapping als de twee WordPress-URL's in het herstelbestand aan.

## 4. Controleren

- Open Home en de Games-catalogus.
- Probeer een game te zoeken en de genrefilters te gebruiken.
- Open Winners, Gaming Facts, Gaming Quiz en About Us.
- Kijk of de afbeeldingen en gamegegevens geladen worden.
- Controleer bij het doorklikken dat het adres op poort 8300 blijft staan.

Als een link terugstuurt naar 8080, zit er mogelijk nog een oud absoluut adres in de databank of een template. Controleer dan eerst de URL en de herstelde installatie. Verander niet per ongeluk de originele website.

## 5. Mijn testresultaat

| Controle | Resultaat |
| --- | --- |
| Exporten van 27 december 2026 | Beide archieven aanwezig (ongeveer 161 MB samen). |
| Databank importeren | De MariaDB-bestanden waren zichtbaar in het nieuwe volume. |
| WordPress importeren | De WordPress-bestanden en wp-content waren zichtbaar in het nieuwe volume. |
| Opstarten op 2 januari 2027 | De herstelwebsite op poort 8300 startte op. |
| Pagina's en functies | Bij mijn controle werkten Home, Games/genrefilters, Winners, Gaming Facts, Gaming Quiz, About Us en de afbeelding- en prijsweergave. |
| Origineel project | De aparte volumes en poort zorgen dat de originele installatie niet overschreven wordt. |

Ik heb niet elke gamefiche apart gecontroleerd of een apart screenshot van elke test opgeslagen. De hersteltest is wel geslaagd volgens mijn eigen controle.

## 6. Herstelomgeving stoppen

```powershell
docker compose -p tga-hersteltest -f docker-compose.herstel.yaml stop
```

Zo stopt de herstelomgeving zonder de gegevens in de volumes te verwijderen. De back-upbestanden blijven ook gewoon behouden.

## Oplevering

Mijn GitHub-repository: https://github.com/SrryForThis/The-Game-Awards

De eigenlijke back-up bewaar ik apart. Ik zet de databank en volledige WordPress-bestanden niet op publieke GitHub, omdat daarin onder andere accounts en gevoelige instellingen kunnen zitten.
