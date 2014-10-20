<span style="background-color: #ffffff;">Hello English speaking forum members</span>

<span style="background-color: #ffffff;">I have saved a vito.xml and vcontrold.xml file in the files area which have English language names for the various tags in a Viessmann Vitola 200 (</span><span style="font-family: "Segoe UI",Helvetica,Arial,sans-serif; font-size: medium; line-height: 1.5;">V200KW2 ID=2098 Protokoll:KW).</span>
<span style="background-color: #ffffff;">These are a little easier to use, and have names like getOutsideTemp and setCurrentMode. Use with vclient e.g:</span>

*<span style="background-color: #ffffff;">vclient -h localhost -p 3002 -c getOutsideTemp 'setCurrentMode 5'</span>*

<span style="background-color: #ffffff;">will read the outdoor temperature and set the boiler into standby mode. Note that the single quotes seem to be necessary, otherwise the "5" is seen as another invalid command. maybe one of the moderators here can point out the correct format for writing a command with vclient?</span>

Simon


[vito.xml](files/vito.xml)[vcontrold.xml](files/vcontrold.xml)
----
Hier die vcontrold-Masterdateien für eine VT200WO1C (ID: 204D):
[vito_204D.xml](files/vito_204D.xml)[vcontrold_204D.xml](files/vcontrold_204D.xml)
(Nur Heizkreis 1 und kein Solar)
Grüße
[der_vitti](der_vitti)
----
<span style="background-color: #ffffff;">Hallo liebe Forum-Mitlgieder, </span>

<span style="background-color: #ffffff;">zuerst einmal ein großes Dankeschön für die vielen nützlichen Beiträge hier im Forum, mit deren Hilfe ich nun auch schon meine ersten Erfolgserlebnisse erleben durfte. </span>

<span style="background-color: #ffffff;">Meine Vitoladens 300C wird über eine VITOTRONIC 200 KW6B (VPlusHO1 = 20C8) gesteuert. Über den Optolink-Baustein (DANKE DIRK!) gehe ich über eine "USB Active Extension" und 20m Netzwerkkabel auf meinen Raspberry Pi, der dann über ein Speedport W701V mit dem PC (Windows 7 und 8, Debian 6.07, Knoppix 7.1, Ubuntu) verbunden ist. </span>

<span style="background-color: #ffffff;">Die Datenabfrage unter Windows (ohne den Raspberry) mit dem Programm v-control funktioniert, den häufigen Abstürzen wollte ich nicht näher nachgehen. </span>

<span style="background-color: #ffffff;">Früher oder später soll der Raspberry auch in den Keller zur Heizung, zur Zeit probiere ich noch aus, wie die Ergebnisse der bis jetzt ermittelten 14 Abfrageadressen auf dem Raspi abgespeichert werden können. </span>

<span style="background-color: #ffffff;">Nun zum Kern meines Beitrages: </span>

<span style="background-color: #ffffff;">Könnte nicht jeder, der eine vito.xml für "seinen Anlagentyp" ermittelt hat, diese hier im Forum mit dem Dateinamen (hier meine Beispieldatei:) "vito_20c8.xml" zur Verfügung stellen? </span>
<span style="background-color: #ffffff;">Für die vcontrold.xml wäre dann nur ganz unten einzutragen "include href="vito_20c8.xml" und schon sind die wichtigsten Daten für eine Abfrage vorhanden. </span>

<span style="background-color: #ffffff;">Damit könnte jedem Interessierten problemlos eine seiner Anlage angepasste vito.xml zur Verfügung gestellt werden. </span>
<span style="background-color: #ffffff;">Werden hier weitere Adressen "gefunden", wird die entsprechend ergänzte Datei wieder von anderen Nutzern zur Verfügung gestellt. </span>

<span style="background-color: #ffffff;">Als Anlage (hoffentlich funktioniert das) beigefügt "meine vito_20c8.xml". </span>

<span style="background-color: #ffffff;">Viele Grüße aus dem Frankenland </span>

<span style="background-color: #ffffff;">Franz </span>
<span style="background-color: #f3f3f3; display: block;">![vito_20c8.xml](http://c1.wikicdn.com/i/mime/32/text/xml.png)(file:openv/vito_20c8.xml)
 <span style="background-color: #aaffaa; color: #008800; text-decoration: inherit;">vito_20c8.xml </span>
* <span style="background-color: #aaffaa; color: #008800; text-decoration: inherit;">Details </span>
* <span style="background-color: #aaffaa; color: #008800; text-decoration: inherit;">Download </span>
* <span style="color: #666666;"> <span style="background-color: #aaffaa; color: #008800; text-decoration: inherit;">3 KB</span></span>
* 
</span>
