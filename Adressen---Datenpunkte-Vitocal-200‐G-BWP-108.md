# Einleitung
Nach dem Bau einer Solaranlage kommt relativ rasch das Thema Energiemanagement zur Optimierung des Eigenverbrauchs im Haus auf. Der grösste Stromverbraucher ist dabei die Wärmepumpe. Vor allem im Winter. In diesem Zusammenhang war ich auf der Such nach einer Möglichkeit unsere Wärmepumpe vom Typ Viessmann Vitocal 200-G BWP 108 Jahrgang 2008 abhängig von der Solar Produktion und der Batterieladezyklen usw. durch die Home Automatisierung optimal steuern zu können. Im Wesentlichen wären das die folgenden Steuerungsfunktionen:

* Die Raumheizung
* * starten, wenn genügend Solar Produktion vorhanden ist, und möglichst viel Eigenverbrauch erreicht werden soll
* * stoppen, wenn die Solar Produktion unerwartet zusammenbricht
* * für eine Zeitspanne unterdrücken vor z.B. dem Kochen, wenn gerade noch genügend Solar Produktion vorhanden ist, um den Kochherd zu betreiben. Aber zu wendig um den kommenden Zyklus der Raumbeheizung noch ohne Batterie-Beanspruchung zu gewährleisten. (Optimierung der Anzahl Ladezyklen der Batterie)
 * Die Warmwasseraufbereitung abhängig von der Solar Produktion freigeben oder unterdrücken für den nächst folgenden Zyklus der Raumbeheizung

In der Community von https://github.com/openv/openv/wiki habe ich viele nützliche Tipps gefunden, wie die Wärmepumpe über einen Optolink Adapter an die Home Automatisierung angeschlossen werden kann und wie das Kommunikationsprotokoll darüber funktioniert. 

<img width="984" height="596" alt="image" src="https://github.com/user-attachments/assets/9fe6da5f-ac89-465f-9ee4-5b4ab5653aec" />

Vorrausetzung für die Steuerung der Wärmepumpe über die Home Automatisierung sind:
* ein Optolink Adapter, der die optische Optolink Schnittstelle der Wärmepumpe umsetzt
* die Einhaltung des Optoklink Protokolls bei der Kommunikation mit der Wärmepumpe

Da in der Community aber noch recht wenig über die etwas in die Jahre gekommene Wärmepumpe Vitocal 200-G BWP selbst zu finden war, musste ich selber umfangreiche Recherchen anstellen, um an die relevanten Datenpunkte der Wärmepumpe für eine externe Steuerung zu gelangen. In dieser Zusammenfassung möchte ich hier nun alle gesammelten Informationen dokumentieren.

# Viessmann Dokumentation
Die Bedienungsanleitung für Vitocal 200-G BWP kann hier heruntergeladen werden:
https://vibooks.viessmann-climatesolutions.com/ch/de
Erst Suche im Testfeld nach «Vitocal 200-G»

<img width="910" height="457" alt="image" src="https://github.com/user-attachments/assets/37e3fc85-5e44-4ad9-affe-01a71e0c8f53" />

dann in der Trefferleiste die Bedienungsanleitung für Vitocal 200-G BWP herunterladen.

<img width="508" height="195" alt="image" src="https://github.com/user-attachments/assets/5594322f-d678-45ca-8841-24a4b4023beb" />

Leider beinhaltet diese alte Generation von Bedienungsanleitung und auch eine im Netz gefundene «Montage- und Serviceanleitung für die Fachkraft» noch keinerlei Angaben zu den Optolink Adressen der für die Steuerung notwendigen Datenpunkte.

# Optolink Schnittstelle
Die Optolink Schnittstelle ist bei vielen Viessmann Geräten im Lieferzustand schon eingebaut. So auch bei der Vitocal 200G. Leicht zu erkennen mit dem grossen V, eingelassen in die Bedieneinheit.

<img width="619" height="313" alt="image" src="https://github.com/user-attachments/assets/b5b6ee51-6133-4678-8280-deb257dafeaf" />

Dabei fungiert die linke LED gleichzeitig als Störungsanzeige (rot bei Störung) und als Infrarot-Empfänger (Photo-Transistor), die rechte LED gleichzeitig als Betriebsanzeige (grün) und Infrarot-Sender. Es wird im Infrarotbereich mit einer Wellenlänge von 880nm gesendet. Die Schnittstelle wird immer mit 4800 Baud, 8 Bits, Even Parity und 2 Stoppbits (4800,8,E,2) betrieben.

Eine Einleitung zur Optolink Schnittstelle findet sich unter: https://github.com/openv/openv/wiki/Die-Optolink-Schnittstelle

Um die Optolink Schnittstelle für die Home Automatisierung nutzen zu können wird ein Adapter benötigt, die die Optolink Schnittstelle umsetzt. Hier finden sich einige Bauanleitungen für z.B. ESPHome Devices unter Home Assistant:
Instructions to connect a Viessmann Optolink heating to Home-Assistant using a PoE powered WT32-ETH01 EVO board based on ESP32-C3
https://github.com/JuergenLeber/home-assistant-optolink

ESPHome Optolink Microcontroller Wemos D1 mini
https://github.com/openv/openv/wiki/ESPHome-Optolink

Bauanleitung Optolink Adapter auf Basis ESP32 S3, C6 oder C3
https://github.com/openv/openv/wiki/Bauanleitung-Optolink-Adapter-auf-Basis-ESP32-S3,-C6-oder-C3

# Optolink Protokoll
Die Wärmepumpe Vitocal 200-G BWP 108 unterstützt das Optolink Protokoll KW. Siehe auch https://github.com/openv/openv/wiki/Protokoll-KW

Um das Optolink Protokoll einfach in Home Assistant umsetzen zu können, werden auf Github zwei ESPHome Komponenten (ESPHome Components) angeboten.
•	«Optolink» Component	https://github.com/openv/openv/wiki/ESPHome-Optolink
•	«esphome_vitoconnect» Component	https://github.com/dannerph/esphome_vitoconnect

Leider sind in der originalen Plattform vitoconnect keine text und number Components für Optolink möglich. Nur sensor und binary_sensor. Auch ist original kein Setzen / Schreiben von Werten möglich.

Man kann sich jedoch für das Schreiben von Werten mit einer abgeleiteten Version behelfen, die hier vorgestellt wird: https://github.com/dannerph/esphome_vitoconnect/issues/13.
Damit können auch number und select Components für die Plattform vitoconnect konfiguriert werden. Für beide wird schreiben unterstützt.

# Datenpunkte / Adressen
Die Wärmepumpe Vitocal 200-G BWP 108 ist leider noch nicht in den Adressen vom openv Wiki https://github.com/openv/openv/wiki/Adressen aufgeführt und wird auch nicht in der Viessmann eigenen Vitosoft Datenbank geführt. Siehe dazu auch [GitHub - sarnau/InsideViessmannVitosoft: Description of Optolink communication with Viessmann heating units and the XML files of the Vitosoft](https://github.com/sarnau/InsideViessmannVitosoft)
Das heisst praktisch alle Datenpunkte / Adressen mussten selber ausgetestet resp. gescannt und verifiziert werden.
Die Geräte Info und die Aussentemperatur sind gute Startpunkte, da sie in sehr vielen Viessmann Geräten unter den gleichen Adressen abrufbar sind.

Gefundene Adress-Bereiche:  
0x0800 - 0x08FF	Verschiedene Betriebsdaten wie Aussentemperatur, Boiler Temperatur, Pumpen usw.  
0x2700 - 0x2722	Daten zu Heizkreis 1 (Raumbeheizung)  
0x3700 - 0x3722	Daten zu Heizkreis 2 (nicht installiert)  
0x4700 - 0x4722	Daten zu weiterem Heizkreis oder Pufferspeicher (enthält praktisch gleiche Daten wie Heizkreis 1)  
0x5700 - 0x57FF	Daten zu Warmwasseraufbereitung  

<img width="1181" height="866" alt="image" src="https://github.com/user-attachments/assets/d15b50aa-c001-41bc-b70f-e305b2024b3a" />

## Temperaturwerte
Die Temperaturwerte für z.B. Aussentemperatur oder Boiler Temperatur usw. wie z.B. 20.4 °C sind in der Wärmepumpe als Ganzzahlen und nicht Gleitkommazahlen abgelegt. Über die Optolink Schnittstelle wird dann z.B. für 20.4 °C der Werte 204 geliefert. Für Auswertungen sind also die gelieferten Temperaturwerte mit dem Faktor 0.1 zu multiplizieren.

## Byte Reihenfolge
Alle über die Optolink Schnittstelle gelieferten Daten werden in der umgekehrten Byte-Reihenfolge geliefert. Höherwertiges Byte zuerst, niederwertiges Byte zuletzt. 
Bsp.: Aussentemperatur: gelieferte Daten in Hex: 4500, umgekehrte Byte-Reihenfolge: 0045 -->  in Dez: 69, effektiver Wert 6.9 °C

## Geräte Info
Die vollständige Geräte Info setzt sich aus insgesamt 8 Bytes zusammen.
Aus Vitocal 200-G gelesene Geräteinfo: Adresse: 0x00F8, 8Bytes: 20:00:45:00:04:00:16:00

<img width="1181" height="504" alt="image" src="https://github.com/user-attachments/assets/dfd7f315-0864-433f-bce0-3b7612648f8c" />

## Betriebsart
Die Betriebsart an der Adresse: 0x087C widerspiegelt einerseits die Stellung des Schalters der Bedieneinheit der Wärmepumpe, aber auch den intern gemanagten Status der Wärmepumpe. D.h. die interne Betriebsart kann von der aussen an der Bedieneinheit gesetzten Schalterstellung abweichen. Da bei dieser Generation der Wärmepumpe die Betriebsart noch über den mechanischen Drehschalter gesteuert wird, ist ein externes Setzen der Betriebsart über die Optolink Schnittstelle nicht wirklich sinnvoll.

<img width="889" height="293" alt="image" src="https://github.com/user-attachments/assets/dae0d160-71d6-4dfd-aa4e-42a1c1705bf7" />

## Vorlauf Soll Temperatur (berechnet)
Die Vorlauf Soll Temperatur scheint eine berechnete Grösse zu sein. Sie basiert wahrscheinlich auf der Normal Temperatur plus Korrektur Normal Temperatur plus Einbezug der Heizkennlinie. Sie ist deshalb nicht geeignet die Wärmepumpe zu steuern.

## System Uhr
Der Datenpunkt zur System Uhr liefert insgesamt Datum, Wochentag und Uhrzeit.
Bsp.: 20:26:01:27:02:11:30:59 --> Datum:2026.01.27, Wochentag:2, Uhrzeit: 11:30:59

## Warmwasser Temperatur
Die Warmwasser Temperatur (Soll-Wert Vorgabe) für die Warmwasseraufbereitung ist in mehreren Adressen ersichtlich:
0x576D, 0x 578C, 0x 57AB, 0x 57CA und 0x57E9	zeigen alle den gleichen Wert.
0x576D und 0x578C, 0x57AB usw. können auch gesetzt werden, die anderen Datenpunkte ziehen danach jeweils nach.
Auf der Bedieneinheit der Wärmepumpe können nur Werte zwischen 10 und 50 Grad eingestellt werden.
Für die Steuerung der Warmwasseraufbereitung durch die Home Automatisierung wird aktuell die erste Adresse 0x576D verwendet.

## Normal Temperatur und Reduzierte Temperatur
In der «Grundanzeige» der Bedieneinheit werden die Vorgaben für Normal Temperatur und Reduzierte Temperatur immer inkl. Korrektur angezeigt. Die Korrektur wird ja bekanntlich über die beiden Drehregler an der Bedieneinheit +- 5 Grad eingestellt.

<img width="744" height="524" alt="image" src="https://github.com/user-attachments/assets/3991f630-5f81-44f0-ac6f-6ed8c5a230f9" />

Für die Steuerung durch die Home Automatisierung empfiehlt es sich die die Drehregler für die Korrektur in eine neutrale Stellung, also 0, zu bringen, damit die Vorgaben durch die Home Automatisierung immer 1:1 in die Steuerung einfliessen, ohne manuelle Korrekturen am Gerät.

# Steuerung Raumbeheizung
Die Steuerung der Raumbeheizung durch die Home Automatisierung über die Optolink Schnittstelle kann mittels Setzens der Normal Temperatur erreicht werden.
•	Soll die Raumbeheizung nicht anlaufen oder, wenn sie schon am Laufen ist, gestoppt werden, so kann die Normal Temperatur auf einen viel tieferen Wert gesetzt werden. Z.B. von Standardwert 20 Grad auf 10 Grad.
•	Soll die Raumbeheizung nach dem Tiefersetzen wieder anlaufen, so kann die Normal Temperatur wieder auf den ursprünglichen Standardwert gesetzt werden.
•	Soll die Raumbeheizung ausserhalb des normalen Zyklus anlaufen, so kann die Normal Temperatur auf einen höheren Wert gesetzt werden. Z.B. 2 Graf über dem Standardwert.

Die Korrektur der Normal Temperatur sollte bei dieser Fernsteuerung auf 0 (neutral) gesetzt werden, damit die Normal Temperatur transparent ohne Verzerrung gesteuert werden kann.
Zudem sollte die Betriebsart «Raumbeheizung mit normaler Raumtemperatur» eingestellt sein, damit irgendwelche Zeitpläne nicht dazwischenfunken.

<img width="169" height="152" alt="image" src="https://github.com/user-attachments/assets/b99fade2-cb0a-407a-a03f-b549e688ef9c" />

Vgl. Bedienungsanleitung Seite 13

# Steuerung Warmwasseraufbereitung
Die Steuerung der Warmwasseraufbereitung durch die Home Automatisierung über die Optolink Schnittstelle kann mittels Setzens der Warmwasser Temperatur erreicht werden. Dazu müssen aber entsprechende Zeit-Fenster an der Wärmepumpe hinterlegt werden.
Aktuell wird mit zwei Zeit-Fenstern gearbeitet:
Menü Bedieneinheit: Geräteeinstellungen --> Programmieren --> Warmwasser --> Temp. Programm WW
Vgl. Bedienungsanleitung Seite 24

<img width="681" height="457" alt="image" src="https://github.com/user-attachments/assets/b0f24c3d-8c34-488f-93cd-f5c71c2e23ca" />

NO=Normal

Das erste Zeit-Fenster dient zur automatischen Warmwasseraufbereitung in der Nacht zwischen 3:00-6:00 Uhr durch die Wärmepumpe selbst. Wenn z.B. über den Tag keine Solar Energie zur Verfügung stand, um bereits tagsüber aufzuheizen. Damit die automatischen Warmwasseraufbereitung auch anspringt, muss innerhalb dieses Zeit-Fensters die Vorgabe der Warmwasser Temperatur (Sollwert) auf z.B. 50 Grad gesetzt sein.

Das zweite Zeit-Fenster zwischen 9 und 18:30 Uhr dient für das Energiemanagement in Zusammenhang mit der Solar Produktion über den Tag, wenn die Sonne scheint. Innerhalb dieses Zeit-Fensters kann bei genügender Solar Produktion die Warmwasseraufbereitung gesteuert werden. Soll die Warmwasseraufbereitung nicht starten, wird die Vorgabe der Warmwasser Temperatur (Sollwert) sehr tief gehalten z.B. 10 Grad.
Steht für mindestens 1 Stunden genügend Solar Produktion zur Verfügung, kann die Warmwasseraufbereitung durch die Vorgabe der Warmwasser Temperatur (Sollwert) z.B. 50 Grad gestartet werden.

Ausserhalb dieser beiden Zeit-Fenster ist die Warmwasseraufbereitung von der Wärmepumpe her ausgeschaltet (AUS).

Hinweis 1: Eine neue Vorgabe der Warmwasser Temperatur wird erst beim nächsten Starten der zyklischen Raumbeheizung berücksichtig und ist abhängig von den Einstellungen der Zeit-Fenster unter Temp. Programm WW. Hier muss die in Frage kommende Zeitspanne aktiviert sein (z.B. NO=Normal).

Hinweis 2: Die Warmwasseraufbereitung startet nur, wenn die Boiler Temperatur auch genügend tiefer gesunken ist als die Vorgabe der Warmwasser Temperatur (Sollwert).

Hinweis 3: Die unter Temp. Programm WW definierten Zeit-Fenster inkl. der Vorgabe der Warmwasser Temperatur (Sollwert) kann mit dem Datenpunkt 0x0895 nachverfolgt werden. Der Datenpunkt zeigt die Vorgabe der Warmwasser Temperatur (Sollwert) z.B. 50 Grad an, wenn Temp. Programm WW auf NORMAL gesetzt ist, wenn AUS, 10 Grad.

# Weitere Community Beiträge
In der Community finden sich weitere Beiträge zur Vitocal 200-G. Z.B. 
Vitocal 200-G, Anfängerprobleme · Issue #201
https://github.com/openv/openv/issues/201

# Austesten / Verifizieren weiterer Adressen
Im Rahmen des umfangreichen Austestens resp. Scannens und Verifizierens von Adressen ist ein kleines Testtool entstanden, das unter Home Assistant ESPHome implementiert wurde.
https://github.com/openv/openv/wiki/Austesten-Optolink-Adressen-mit-ESPHome-Device

Interessant zu finden wären noch die ganzen Zähler für Betriebsstunden, Anzahl Einschaltungen usw. Diese sind zwar nicht wichtig für die Steuerung der Heizung, wären aber trotzdem interessant zur Anzeige in der Home Automatisierung.


