<span style="font-size: 150%;">KM-Bus Interace</span>


_Logging:_

Mein erstes Ziel war das mitloggen von Temperaturen, Pumen- und Brennerstatus sowie Fehlerstati.

**1. Passiv:**

_Vorteile_:
* es muß nur gelesen werden
* kein Eingriff in den Bus
* geringer Hardware Aufwand
* geringer Software Aufwand

_Nachteile_:
* Es muß ein Gerät am Bus hängen, welches die notwendigen Daten erhält (z.B. eine Vitotrol)
* **es ist äußerst uncool !**

Ein ganz einfaches Interface (read only) sieht wie folgt aus:
![KMB_simple_IF2.JPG](files/KMB_simple_IF2.JPG)
Das war mein erstes Testinterface.
Der Anschluß KM-Bus mit mit dem Stecker 145 1,2 Verbunden (Polung beachten !)
VCC ist die Betriebsspannung meines Zielsystems.
Am Anschluß CPU kann ich direkt auf die UART eines Mikrocontrollers oder über einen Pegelwandler oder USB-Seriell Baustein an den PC gehen.

Wie auch immer: Mit 1200 8E1 bekomme ich alle Telegramme es Bus-Masters mit.

**2.Aktiv**

_Vorteile_:
* Mehr Möglichkeiten (z.B. Einstellungen änder am Steuergerät)
* Mehr Daten verfügbar (?)
* Kein weiterer KM-Bus Teilnehmer nötig
* Mehrere Geräte können Emuliert werden
* **Sehr cool ;-)**

_Nachteile_:
* höherer Hardware Aufwand
* höherer Software Aufwand
* Eingriff in den Bus

***Und da wir alle nicht hier sind weil das Leben einfach ist, ist die aktive Variante natürlich Mittel der Wahl !***

Ich verwende hierbei den ST-Baustein vom Funktionserweiterungsmodul. Neben dem ST-MBus-Interface sind auch noch 2 Optokoppler mit drauf.
Das ganze ist also schön galvanisch getrennt (und passt in eine Streichholzschachtel - wer sowas noch kennt).

Wie oben beschrieben sendet der Master ca. alle 5 Minuten Telegramme um die ID aller möglichen Teilnehmer abzufragen.
Wenn ein Teilnehmer angeschlossen ist muß er quasi sofort auf das Telegramm antworten.

Und hier sehe ich die Problematik: 

vermutlich ist es in einem "Nicht Echtzeit-Betriebssystem" (Windows, Linux) nicht immer möglich rechtzeitig zu antworten.
Ich verwende daher einen externen Mikrocontroller, der die Buskommunikation macht und zur Zeit zum PC hin eine Optolink Schnittstelle emuliert.
Somit ist es möglich, die Bestehende PC SW zu verwenden.

Prinzipieller
