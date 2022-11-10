## Einleitung 

Mit einer Bridge, die regelmäßig Werte beim [vControld](vcontrold) abfragt und dann via [REST](https://de.wikipedia.org/wiki/Representational_State_Transfer) publiziert, lässt sich relativ leicht eine Anbindung der Viesmann Heizung an [openHAB](http://www.openhab.org/) realisieren. OpenHAB ist eine open source Heimautomatisierungs-Software, die eine Vielzahl von Protokollen für verschiedene Hersteller von Schaltern, Smart-TVs, Thermostaten etc. mitbringt. Dabei lassen sich sehr einfach Daten visualisieren und Web-Frontends zum setzen von Parametern generieren. Eine Datenbank Anbindung ermöglicht späteres Auswerten der Daten. OpenHAB bietet ein REST-Interface an, über welches in diesem Fall Daten von vControld über die Bridge gesendet werden. Ein setzen von Parametern ist auch möglich, bisher aber in der Bridge noch nicht implementiert.

# Architektur 

Eine Übersicht über die Gesamtarchitektur bietet folgedes Bild:

![Viessman](files/Viessman)

# Funktionsweise 

Das Programm vMon liest die Daten über das vControl Telnet Interface aus und schreibt sie über das REST Interface an openHAB. Über den commands Befehl werden beim Start von vMon alle möglichen Kommandos abgefragt und dann zyklisch aufgerufen. Die Ergebnisse werden dann als REST-Post eine beliebige REST-Schnittstelle gesendet.Die Ressource - im Falle von OpenHAB das Item - heißt dabei so wie das vcontrold Kommando.

## Ablauf 

Der Ablauf kann also so aussehen:

* vcontrold> comands
** getTempA
** getTempWWist
** getTempKist
** ...
* vcontrold>getTempA
** 33.542000
* https://localhost:4430/openhab/rest/items/getTempA HTTP-POST 33.542

## OpenHAB Integration 
### Items
In Openhab werden für die einzelnen Temperatur-Werte sog. Items angelegt. Dafür gibt es eine eigene config Datei, in diesem Fall vMon.items:

```

Number getTempKist "Kessel ist [%.1f °C]" <temperature>
Number getTempA "Aussen [%.1f °C]" <temperature>
Number getTempWWist "Warmwasser [%.1f °C]" <temperature>
Number getBrennerH "Brennerstunden [%f] h"

```

### Sitemap
Mit Hilfe einer Sitemap lässt sich dann die Darstellung definieren. In diesem Fall heizung.sitemap:
```

sitemap heizung label="Heizung"
{
Frame label="Heizung"
{
 Text item=getTempKist
 Text item=getTempA
 Text item=getTempWWist
 Text item=getBrennerH
 Text item=getBrennerStarts
 }
}

```


Das würde dann so aussehen:
![openHabHeizung.PNG](files/openHabHeizung.PNG)

### Datenbank 
OpenHAB bietet eine Anbindung von Mysql an. Dazu muss das Mysql Bindung installiert werden, was [hier](https://github.com/openhab/openhab/wiki/MySQL-Persistence) sehr gut erklärt ist. Nach der Installation des Bindings muss noch definiert werden, was in die DB geschrieben wird und wann. Für eine einfache Auswertung reicht es, wenn jeder Werte bei einer Änderung in die DB geschrieben wird. Das wird inder Datei mysql.perist beschrieben. Für diesen Fall sieht die Datei so aus:

```

Strategies {
 everyHour : "0 0 * * * ?"
 everyDay : "0 0 0 * * ?"
default = everyChange
}
Items {
* : strategy = everyChange, everyDay, restoreOnStartup
}

```


Dabei bekommt jedes Item eine eigene Table. In der Table 'Items' ist die Zuordnung beschrieben.

### Darstellung als Zeitreihe 
Um die Entwicklung der Werte zu beobachten bietet sich die Darstellung als Zeireihe an. In diesem Beispiel wird dazu die Kesseltemperatur, die Außentemperatur und der Brenner-Zustand (an/aus) über der Zeit aufgetragen.
Der Brennerzustand lässt sich nicht direkt abfragen. Aber in der Table des Item getBrennerH stehen nur Werte mit Zeitstempeln bei denen sich die Laufzeit des Brenners verändert hat - also Zeiten zu denen der Brenner lief. Zu diesen Zeitpunkten wird einfach eine horizontale Linie aufgetragen.
Die Darstellung im Browser erfolgt mit [canvas.js](http://canvasjs.com/), die Daten werden per PHP aus der Datenbank gelesen. Das Script plotHeizung.php findet sich im Anhang.
So sieht es dann aus:
![heizungMonitor.png](files/heizungMonitor.png)

# ToDo 
Das ist alles in allem ein erster Schuss. Folgende Dinge stehen nun an:

  1. Einrichtung eines GitHub Projektes für vMon.jar - gibt es hier: https://github.com/sbsUlm/vMon
  1. Setzen von Parametern implementieren
  1. Aktives Filtern von vcontrold Lesefiltern
  1. Bugfixes
  1. Seit openHab 3 verlangt openHab Http Authentifizierung. 
     Hier: https://github.com/chriskloe/vMon gibt es einen Fork, der http Authentifizierung unterstützt. 
     Binaries der Version 1.1: https://github.com/chriskloe/vMon/releases/download/V1.1/vMon-jar-with-dependencies.jar
  
# Dateien 

Benutzte vito.xml (für Vitotronic 200 KO1B
[vito.xml](files/vito.xml)

Programm vMon.jar
[vMon.jar](files/vMon.jar)
Parameter: <host von vcontrold> <port vcontrold> <Rest Interface>
Zu starten mit java -jar vMon.jar
java -jar vMon.jar localhost 3002 http://localhost:8080/rest/items/


Darstellung der Zeitreihen:
[plotHeizung.php](files/plotHeizung.php)
