# Labo 3 – Games-catalogus

## Wat was de bedoeling?

Een aparte catalogus maken waar ik games kan toevoegen en tonen op de website.

## Wat heb ik gedaan?

1. Ik heb **Custom Post Type UI 1.19.3** geinstalleerd en geactiveerd.
2. Eerst wou ik de slug `games` gebruiken, maar die naam was al gebruikt door mijn gewone Games-pagina.
3. Daarom heb ik het custom post type de slug `videogames` gegeven. De naam die bezoekers zien is Games.
4. Ik heb een genre-taxonomie gemaakt en gekoppeld aan de games. De slug daarvan is `game_genre`.
5. Ik kreeg eerst de fout `Invalid taxonomy`. Dat heb ik opgelost door de taxonomieslug aan te passen, de termen te migreren en de permalinks opnieuw op te slaan.
6. Ik heb de Games-archiefpagina aangepast zodat de games automatisch getoond worden.
7. Ik heb de weergave aangepast naar drie kolommen en korte beschrijvingen toegevoegd.
8. Ik heb games toegevoegd, onder andere Minecraft, Fortnite, Call of Duty: Warzone, Rocket League en Star Wars Battlefront II.
9. Ik heb extra gamegegevens toegevoegd via de groep **Game Details**, zoals Price, Platform en URL.

## Resultaat

De games verschenen op de Games-pagina en konden apart geopend worden. De genre-taxonomie werkte na de aanpassing.

De catalogus is bereikbaar via:

`http://localhost:8080/?post_type=videogames`

## Opmerking

Het veld dat eerst **Number** heette, heb ik later aangepast naar **Price**, zodat duidelijker is wat daar ingevuld moet worden.
