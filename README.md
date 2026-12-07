# The Game Awards

Dit is mijn WordPress-project voor de labo's. Het is een gamingwebsite waar bezoekers games kunnen bekijken, zoeken en filteren op genre. Bij elke game is er ook een detailpagina met extra info.

## Website en gebruikte dingen

- Website: `http://localhost:8080`
- CMS: WordPress
- Database: MariaDB
- Containers: Docker Compose

## Bestanden

- [Labo 1](labo-1.md) – eerste opzet van de website
- [Labo 2](labo-2.md) – homepage, blog en navigatie
- [Labo 3](labo-3.md) – games-catalogus
- [Labo 4](labo-4.md) – zoeken, filters en reacties
- [Labo 5](labo-5.md) – back-up en herstel
- [Labo 6](labo-6.md) – testen en oplevering

## Wat heb je nodig?

- Docker Desktop
- Docker Compose
- De projectbestanden
- Een lokaal `.env`-bestand met de databasegegevens

Het `.env`-bestand bevat wachtwoorden en staat daarom niet op GitHub. Daarin moeten de waarden voor `DB_NAME`, `DB_USER`, `DB_PASSWORD` en `DB_ROOT_PASSWORD` ingevuld zijn.

## Website starten

1. Docker Desktop openen.
2. PowerShell openen in de projectmap waar het compose-bestand staat.
3. Controleren of het `.env`-bestand aanwezig is.
4. De containers starten:

```powershell
docker compose up -d
```

5. Controleren of ze draaien:

```powershell
docker compose ps
```

6. Daarna kan je de website openen via `http://localhost:8080`.

## Docker

Er zijn twee services:

- `wordpress`: WordPress met PHP 8.3 en Apache. Deze is bereikbaar via poort 8080.
- `db`: MariaDB 11.4. WordPress maakt intern verbinding via `db:3306`.

De databasepoort wordt niet apart naar buiten opengezet.

## Opslag

Docker gebruikt twee volumes:

- `wp_data`: de WordPress-bestanden, thema's, plugins en uploads.
- `db_data`: de databasegegevens van MariaDB.

Om de containers te stoppen:

```powershell
docker compose down
```

De volumes blijven dan normaal bestaan. Gebruik dus niet zomaar `docker compose down -v`, want daarmee verwijder je ook de volumes.

## Openen op een tweede toestel

Een tweede toestel moet op hetzelfde netwerk zitten als de computer met Docker. Gebruik het IPv4-adres van die computer en poort 8080, bijvoorbeeld:

`http://<IP-adres>:8080`

Als het op de laptop wel werkt maar niet op een gsm, kan de Windows Firewall of het wifi-netwerk de verbinding tegenhouden. In mijn test moest ik ook de navigatielinks aanpassen zodat ze niet naar `localhost` bleven verwijzen.

## Back-up en herstel

In labo 5 heb ik een aparte back-up gemaakt van de database en de WordPress-bestanden. De databaseback-up was ongeveer 8,43 MB en de WordPress-bestanden ongeveer 182 MB.

De SHA256-controle gaf 5.597 bestanden die overeenkwamen. Alle controles gaven `True`.

Daarna heb ik een aparte herstelomgeving gemaakt op poort 8200. De originele website bleef op poort 8080 draaien. De herstelkopie kreeg eigen Docker-volumes. Na het terugzetten werkten de catalogus, afbeeldingen, ACF-velden en filters.

Meer uitleg staat in [labo 5](labo-5.md).
