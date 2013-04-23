Hallo liebe Forum-Mitlgieder,

zuerst einmal ein großes Dankeschön für die vielen nützlichen Beiträge hier im Forum, mit deren Hilfe ich nun auch schon meine ersten Erfolgserlebnisse erleben durfte.

Meine Vitoladens 300C wird über eine VITOTRONIC 200 KW6B (VPlusHO1 = 20C8) gesteuert. Über den Optolink-Baustein (DANKE DIRK!) gehe ich über eine "USB Active Extension" und 20m Netzwerkkabel auf meinen Raspberry Pi, der dann über ein Speedport W701V mit dem PC (Windows 7 und 8, Debian 6.07, Knoppix 7.1, Ubuntu) verbunden ist.

Die Datenabfrage unter Windows (ohne den Raspberry) mit dem Programm v-control funktioniert, den häufigen Abstürzen wollte ich nicht näher nachgehen.

Früher oder später soll der Raspberry auch in den Keller zur Heizung, zur Zeit probiere ich noch aus, wie die Ergebnisse der bis jetzt ermittelten 14 Abfrageadressen auf dem Raspi abgespeichert werden können.

Nun zum Kern meines Beitrages:

Könnte nicht jeder, der eine vito.xml für "seinen Anlagentyp" ermittelt hat, diese hier im Forum mit dem Dateinamen (hier meine Beispieldatei:) "vito_20c8.xml" zur Verfügung stellen?
Für die vcontrold.xml wäre dann nur ganz unten einzutragen "include href="vito_20c8.xml" und schon sind die wichtigsten Daten für eine Abfrage vorhanden.

Damit könnte jedem Interessierten problemlos eine seiner Anlage angepasste vito.xml zur Verfügung gestellt werden.
Werden hier weitere Adressen "gefunden", wird die entsprechend ergänzte Datei wieder von anderen Nutzern zur Verfügung gestellt.

Als Anlage (hoffentlich funktioniert das) beigefügt "meine vito_20c8.xml".

Viele Grüße aus dem Frankenland
Franz

[vito_20c8.xml](files/vito_20c8.xml)
