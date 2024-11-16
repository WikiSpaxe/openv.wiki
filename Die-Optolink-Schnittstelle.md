Die Kommunikation zwischen der Vitotronic und einem PC oder anderem Gerät findet über die Optolink-Schnittstelle statt.

![Optolink Adapter an einer Heizung](files/optolink_hzg.jpg?320)

Die Vitotronic benutzt dazu ihre Status-LEDs zwischen Manometer und Reset-Knopf.<br />
Dabei fungiert die linke LED (rot) zusätzlich zur Störungsanzeige als Infrarot-Empfänger, die rechte LED (grün) als Betriebsanzeige und Infrarotsender. Die Vitotronic sendet im Infrarotbereich mit einer Wellenlänge von 880nm, der Empfänger hat sein Empfindlichkeitsmaximum bei 860nm. Letzterer besitzt aber kein Infrarotfilter, weshalb der Empfänger auch auf Umgebungslicht (störend) reagiert.

Technisch müssen von einem Adapter PC <-> Vitotronic elektrische Signale in Infrarot und zurück gewandelt werden.<br />
Adapter sind leicht selber zu bauen, aber auch kommerziell erhältlich (s.u.).

Die Schnittstelle wird immer mit 4800 bps, 8 Bits, Even Parity (gerade Parität) und 2 Stopbits (4800,8,E,2) betrieben.<br />
Hardware-Handshake wird nicht unterstützt.<br />
Software-Handshake (XON/XOFF) wird nicht unterstützt und muss abgeschaltet werden, da sonst eine Datenbyte, dass zufällig dem XOFF Zeichen entspricht, das Handshake stoppen könnte.

### Selbstbauadapter

Die ersten dokumentierten Eigenbauten waren folgende Adapter, sie sind aufgrund der Schnittstelle (RS232) oder des Aufwandes (teurer FTDI232 IC) meist nicht geeignet für den Nachbau, aber aufgrund der guten Dokumentation dennoch hier genannt:
  * [Adapter Eigenbau](Adapter-Eigenbau)
  * [Bauanleitung RS232](Bauanleitung)
  * [Bauanleitung USB](Bauanleitung-USB).

#### Adapter für direkten Anschluss an TTL-Pegel (3,3V oder 5V; z.B. Raspi, ESP8266) oder an USB-seriell Adapter (FTDI, CP2102, ...)

Diese Adapter ähneln sich alle sehr.<br />
An die Bauteile werden keine großen Ansprüche gestellt, so dass durchaus auch andere IR-Dioden und IR-Phototransistoren (z.B. ausgeschlachtet aus alten Mäusen oder Druckern) Verwendung finden können.

  * [LAN/USB Kombiadapter](LAN-Ethernet-&-USB-Kombiadapter)
  * [Bauanleitung LAN-Ethernet](Bauanleitung-LAN-Ethernet)
  * [Bauanleitung 3.3V TTL](Bauanleitung-3.3V-TTL)
  * [Weiterentwicklung 3.3V TTL + 3D Teile](https://github.com/openv/openv/wiki/Weiterentwicklung-3.3V-TTL-mit-3D-Gehäuse) :new:
  * [Bauanleitung LEGO](Bauanleitung-LEGO)™
  * [Bauanleitung Raspberry Pi](Bauanleitung-RaspberryPi)
  * [Bauanleitung CAN](Bauanleitung-CAN)
  * [Bauanleitung ESP8266](Bauanleitung-ESP8266)
  * [Bauanleitung OptoPi](Bauanleitung-OptoPi) 
  * [openHab Integration](openHab-Integration)
  * [Bauanleitung Hovilink](Hovilink)
  * [Bauanleitung ESP32](Bauanleitung-ESP32-Adafruit-Feather-Huzzah32-and-Proto-Wing)
  * [Bauanleitung USB-Duo/Sniffer](Bauanleitung-USB_Duo-Sniffer) :new:
  * [Bauanleitung ESP32+Ethernet+PoE+HA](https://github.com/JuergenLeber/home-assistant-optolink) :new:

### Kauflösungen

Die ersten Optolink-Adapter waren für den gewerblichen Einsatz gedacht und (wahrscheinlich immer noch) entsprechend teuer.

#### Vitoconnect
Mit [Vitoconnect 100](Vitoconnect-100) brachte Viessmann 2016 ein neues Modul auf den Markt, das Daten über die Optolink Schnittstelle ausliesst und via WLAN ins Internet (auf Server von Viessmann) überträgt.<br />
Damit wird zusätzlich die Garantie für die Anlage auf 5 Jahre erweitert. Viessmann stellt Apps für die Fernüberwachung und Fernbedienung zur Verfügung. Auch wenn Vitoconnect nicht mit allen (älteren) Steuerungen funktioniert, ist das immerhin ein Bekenntnis des Herstellers, dass die Optolink Schnittstelle nicht nur für Inbetriebnahme und Service taugt.

Der [Vitoconnect 100](Vitoconnect-100) liegt ein USB-Optolink-Adapter bei, der auch "normal" am USB-Port eines Rechners verwendet werden kann.