# Labo 5 – Back-up en herstel

## Wat was de bedoeling?

In dit labo moest ik tonen dat ik mijn WordPress-site kon back-uppen en daarna terugzetten als er iets misloopt.

## Back-up maken

1. Ik heb een aparte map gemaakt voor de back-up.
2. De WordPress-bestanden heb ik uit de container gekopieerd met `docker cp`.
3. De MariaDB-database heb ik geëxporteerd met `mariadb-dump`.
4. De databaseback-up was ongeveer **8,43 MB**.
5. De WordPress-bestanden waren ongeveer **182 MB**.
6. Ik heb SHA256-controlewaarden gemaakt en in een CSV-bestand gezet.

## Back-up controleren

1. Ik heb de SHA256-waarden opnieuw berekend.
2. Daarna heb ik de nieuwe waarden vergeleken met de CSV.
3. Bij de volledige controle kwamen **5.597 bestanden** overeen.
4. Alle resultaten waren `True`.

## Herstel uitvoeren

1. Ik heb een aparte herstelomgeving gemaakt met de naam `labo5-herstel`.
2. De originele website bleef op poort **8080** draaien.
3. De herstelomgeving kreeg eigen WordPress- en MariaDB-volumes en draaide op poort **8200**.
4. De WordPress-bestanden zijn teruggezet.
5. De database is opnieuw ingelezen.
6. De WordPress-adressen zijn aangepast naar `http://localhost:8200`.

## Herstel testen

Na het herstel heb ik gekeken of de catalogus, afbeeldingen, ACF-velden en filters werkten.

Ik heb ook Minecraft op de herstelkopie aangepast naar **Minecraft.test**. Die wijziging was enkel zichtbaar op poort 8200. De originele website op poort 8080 bleef hetzelfde.

## Resultaat

De back-up kon teruggezet worden in een aparte omgeving. De SHA256-controle was in orde en de originele website bleef behouden.
