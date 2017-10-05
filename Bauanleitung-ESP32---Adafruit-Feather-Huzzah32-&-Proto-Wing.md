Anbei der Aufbau mit einem ESP32 - dem Adafruit Huzzah32 Feather auf dem Breadboard und unten mit dem Proto Feather Wing.
Der ESP32 hat den Vorteil zwei serielle Schnittstellen zu unterstützen, was das debugging etwas einfacher macht.
Da die SFH487-2 wohl mittlerweile End-of-Sales sind, habe ich den Aufbau auch mit den Vishay TSHA4401 getestet, und es funktioniert soweit einwandfrei.
Im finalen Setup soll der ESP32 regelmäßig die vordefinierten Daten Punkte auslesen und via MQTT bereitstellen. Auf diese Daten greift anschließend OpenHAB zu und lässt sie in die Heimautomation einfliesen.
Die integrierte Micro-USB Schnittstelle ist mit "Serial" verbunden, während die Dioden an Serial1 hängen. Dadurch genügt ein einfach USB Netzteil um den ESP32 ansonsten unabhängig zu betreiben und all zusätzliche Datenquelle in OpenHAB zu nutzen.
![vito-esp32_Steckplatine.png](files/vito-esp32_Steckplatine.png)
Als "Adapter" für die Anlage nutze ich einen Prototypen aus dem 3D-Drucker.
![vito.png](files/vito.png)
Anbei die OpenSCAD Datei als auch als "druckbare" STL.
[vito.stl](files/vito.stl)
[vito.scad](files/vito.scad)
Das Ergebnis sieht wie folgt aus:
![Aktuelle Version](files/IMG_4211.jpg)
