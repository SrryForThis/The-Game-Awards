# Labo 6 – Test en verdedig je oplevering

## Wat was de bedoeling?

In dit labo moest ik mijn website testen alsof een andere student ermee aan de slag zou gaan. Ik heb vooral gekeken of een bezoeker een game kan vinden en openen.

## Bezoekerstaak

Ik heb gekozen om een game te zoeken in de catalogus en daarna de detailpagina te openen.

## Tests die ik gedaan heb

| Test | Wat heb ik gedaan? | Resultaat |
|---|---|---|
| Homepage | Website geopend op mijn laptop | Werkte |
| Smartphone | Website geopend via het IP-adres van mijn laptop | Werkte na de netwerkinstelling |
| Zoeken | Minecraft gezocht in Games | Minecraft verscheen |
| Detailpagina | Op Minecraft geklikt | Detailpagina opende |
| Geen resultaat | `ABC123` ingegeven | Er kwamen geen games uit |

## Smartphone en navigatie

Ik heb de website ook op mijn gsm getest via hetzelfde VIVES-netwerk. Eerst lukte dat niet. Daarna heb ik de firewall en het IP-adres gecontroleerd.

De homepage opende uiteindelijk wel. Enkele links gingen nog fout omdat ze naar `localhost` verwezen. Ik heb de links van Home en Games aangepast. Daarna werkten Home, Games, Blog en About Us op de gsm.

## Toegankelijkheid

Ik heb CSS toegevoegd om de toetsenbordfocus duidelijker te maken. Daardoor is beter te zien welke link of knop geselecteerd is wanneer je met Tab navigeert.

```css
a:focus-visible,
button:focus-visible,
input:focus-visible,
select:focus-visible,
textarea:focus-visible {
    outline: 4px solid #ffff00 !important;
    outline-offset: 6px !important;
}
```

## Herstelbewijs

De hersteltest van labo 5 toont dat de website teruggezet kon worden:

- De database en WordPress-bestanden werden geback-upt.
- De SHA256-controle gaf 5.597 overeenkomsten.
- De herstelkopie draaide op poort 8200.
- De originele website bleef op poort 8080 werken.
- De catalogus, afbeeldingen en filters werkten na het herstel.

## Wat moet ik nog verder aantonen?

Ik heb niet van elke test een apart bewijs of screenshot. De tablet- en desktoptest, de volledige toetsenbordroute en een vergelijking vóór en na van de verbetering moeten nog goed gedocumenteerd worden als de docent daar bewijs van vraagt.

## Korte volgorde voor de demonstratie

1. Homepage openen.
2. Naar Games gaan en Minecraft zoeken.
3. De detailpagina van Minecraft openen.
4. De filters tonen.
5. Het verschil tussen Editor en Subscriber bij reacties uitleggen.
6. De back-up en de herstelomgeving op poort 8200 tonen.

## Resultaat

De belangrijkste bezoekersroute naar Minecraft werkte. Ook de zoekopdracht zonder resultaat en de website op mijn gsm zijn getest. De back-up en herstelkopie tonen dat de website opnieuw kon worden opgebouwd.
