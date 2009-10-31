Von den [vorgeschlagenen Schaltungen](Adapter-Eigenbau) wird hier Nr. 3 etwas modifiziert und in Form einer Aufbauanleitung genauer dargestellt. (Download des Stromlaufplans siehe unten).

![Optolink-RS232PC_Schema.gif](files/Optolink-RS232PC_Schema.gif)

**Hinweise zur Bauelementauswahl:**
Als Opto-Bauteile dienen Exemplare im 3mm-Allplast-Gehäuse - äußerlich aussehend wie entsprechende LED.
Als Infrarotempfänger dient hier der Fototransistor T41 (SFH 309FA). Der spektrale Vergleich mit dem Infrarot-Sender der Vitotronic (SFH 7222) sieht folgendermaßen aus:

![Vergleich_SFH7222_SFH309FA.gif](files/Vergleich_SFH7222_SFH309FA.gif) Beachte, dass der angegebene SFH 722**5** in [Schaltung Nr. 3](Adapter-Eigenbau#Schaltung-Nr.-3) als Sender nicht korrekt ist.
Einen gut funktionierenden Empfänger erkennt man daran, dass auch bei einigen Zentimeter Abstand zwischen Vitotronic und Optolink-Adapter der Empfang noch funktioniert (Checkmit [RS 232-Test](RS232-Test)).

Als Infrarotsender wird der SFH487 verwendet, er passt ebenfalls gut zur Empfindlichkeit des Empängers der Vitotronic:
![Vergleich_SFH331_SFH487.gif](files/Vergleich_SFH331_SFH487.gif)











Beachte, dass der angegebene SFH 48**5** in [Schaltung Nr. 3](Adapter-Eigenbau#Schaltung-Nr.-3) ein Typ mit 5mm Durchmesser ist.

Andere Opto-Bauteile sind bei Beachtung der Arbeitswellenlängen auch verwendbar. Siehe auch die Hinweise im [Stromlaufplan](Bauanleitung#Stromlaufplan).
Wird anstelle des hier angegebenen Fototransistors SFH309FA ein anderer Typ verwendet, muss ggf. R42 geändert werden.

**Hinweise zum Aufbau:**
Die Leiterplattenbilder einschl. Dokumentationen stehen hier zum Download bereit:
1. Leiterzugbild mit Platinenumriss [Brd-Plot.pdf](files/Brd-Plot.pdf)
2. Dito, aber gespiegelt [Brd-Plot-Mirr.pdf](files/Brd-Plot-Mirr.pdf)
3. Vorlage für Bohrhilfe [Brd-Drillmanuell.pdf](files/Brd-Drillmanuell.pdf)
4. Bestückungsplan [DokBestückung.pdf](files/DokBestückung.pdf)
5. Maßzeichnung [DokMaße.pdf](files/DokMaße.pdf)
6. Stromlaufplan [Optolink-RS232PC_Schema_CAM.pdf](files/Optolink-RS232PC_Schema_CAM.pdf)

Das angegebene Gehäuse stammt von der [Fa. TEKO](http://www.teko.it/de/home/), verfügbar bei [Reichelt](http://www.reichelt.de) . Datenblatt siehe [beim Hersteller](http://www.teko.it/multimedia/manuali/pdf/10006.pdf).

Zum maßstabsgerechten Ausdruck der PDF-Dateien die Option "Seitenanpassung" ausschalten!
Zu Dokumentationszwecken kann man sie aber auch mit "In Druckbereich einpassen" drucken.

Zur Selbstherstellung der Leiterplatten hat sich bewährt, das Leiterzugbild (Nr.1) mit einem Laserdrucker auf geeignete Folie zu drucken und damit das fotosensitive Platinenmaterial zu belichten. Ist die Tonerdeckung nicht ausreichend, kann man zusätzlich Datei Nr.2 ausdrucken, beide Folien mit der Schichtseite zusammenkleben und damit belichten.
Um sich das Bohren der Platine zu erleichtern, sollte in jedem Fall eine Folie mit Datei Nr. 3 für die Belichtung mit verwendet werden.
Weitere Hinweise zur Platinenherstellung sind in der [Elektronik-FAQ](http://dse-faq.elektronik-kompendium.de/dse-faq.htm#F.6) zu finden.
