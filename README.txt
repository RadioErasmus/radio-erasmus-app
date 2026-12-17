Radio Erasmus App - versie 9

Aanpassing: wit randje/gloed om het Radio Erasmus-logo voor betere zichtbaarheid op de blauwe achtergrond.

RADIO ERASMUS WEBAPP - VERSIE 5

Bestanden:
- index.html: de app
- radio-erasmus-logo.png: logo
- manifest.webmanifest, icon.svg, sw.js: PWA-installatiebestanden

Gebruik:
1. Upload alle bestanden uit deze map samen naar dezelfde map op je webhosting.
2. Open index.html via je website (HTTPS aanbevolen).
3. Op een telefoon kun je in de browser kiezen voor 'Toevoegen aan startscherm' of 'App installeren'.

Inbegrepen:
- Live streamspeler
- Dynamische begroeting op basis van tijdstip
- WhatsApp-link naar de studio
- Metadata-check voor artiest/titel met verversing om de 15 seconden
- Mini-player en volume-instelling

BELANGRIJK OVER METADATA:
De app probeert enkele gebruikelijke Icecast/Shoutcast-statusadressen op de streamhost te lezen. Deze adressen zijn kandidaten en niet bevestigd. De browser kan de gegevens alleen lezen als het endpoint bestaat en CORS-toegang toestaat. Als de metadata niet verschijnt, moet de juiste status-URL bij Streampakket worden opgevraagd of moet een kleine server-side proxy worden ingesteld. De live audiostream kan wel werken terwijl metadata ontbreekt.


Versie 7 - songinformatie
De app gebruikt nu de Centova Cast streaminfo-widget op basis van de aangeleverde code: data-type="song" en data-username="radioomr". De widget wordt geladen via https://caster04.streampakket.com:2199/system/streaminfo.js en ingesteld op verversen om de 15 seconden. Als Streampakket voor deze account een andere control-panelhost gebruikt, moet alleen het adres van streaminfo.js worden aangepast.

V7: blauw verloop van boven tot onder, grote WhatsApp-knop onder de begroeting, ronde illustratie en vier informatievlakken verwijderd.

Versie 52: Google Cast-knop gebruikt nu de officiële google-cast-launcher voor het apparaatkeuzemenu; stream wordt gestart na het verbinden.

Gedraaid: de app leest de afspeelgeschiedenis via played-proxy.php. Upload dit PHP-bestand naast index.html op de webhosting. De hosting moet PHP ondersteunen en uitgaand HTTP-verkeer toestaan. De lijst wordt bij openen geladen en daarna elke minuut vernieuwd.

Versie 61: Shoutcast Played History wordt gelezen volgens de getoonde twee-kolomsindeling (tijd + artiest - titel).


Versie 62: Mini-player fallback-logo is rechtstreeks in index.html ingebed als data-afbeelding. Hierdoor is de fallback niet afhankelijk van het pad naar radio-erasmus-logo.png. Service-worker cache vernieuwd naar v62.

Versie 91: lokale ingebouwde programmering en vijf afbeeldingen uit de PDF. Geen externe PDF-koppeling of programmering-proxy nodig.

V92: GitHub HEAD PDF, publieke repository vereist. Lokale reserve; vijf afbeeldingen in bestaande volgorde. Online test vereist.

V93: PDF-status en handmatige ophaalknop verwijderd uit de gids; automatische GitHub-verversing blijft actief.
