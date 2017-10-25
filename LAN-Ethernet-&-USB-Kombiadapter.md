Nach einiger Bastelarbeit gibt es jetzt einen USB Adapter mit zusätzlichem Ethernet LAN Interface.
Die Grundschaltung basiert auf Schaltung 4. Der Schaltungsteil, der mit der Steuerung optisch kommuniziert ist gleich geblieben. Im Wesentlichen entspricht auch der USB Teil dem von [Bauanleitung USB](Bauanleitung-USB). Neu hinzugekommen ist das LAN Interface, welches mit Hilfe eines Lantronix XPORT Adapters realisiert ist. Versorgt wird das ganze über die USB Buchse. Entweder vom Rechner oder mittels USB Netzteil. Hier kann jedes Handynetzteil neuerer Generation mit micro-USB Steckverbinder verwendet werden.

**Prototyp**
![Optolink Ethernet/USB Kombiadapter](files/optolink_usb_LAN.jpg)

Der Optoelektronik Teil, der mit der Steuerung kommuniziert kann durch absägen der linken Platinenhälfte dicht am Stecker auf eine Größe gebracht werden so, daß er auch auf die neueren Steuerungen passt. Beide Platinen passen in ein handelsübliches Gehäuse der Fa. TEKO, wie man es z.B. auch bei Reichelt kaufen kann.

**Schaltung**
![Schematics optolink USB/LAN](files/optolink_USB-LAN-SCH.png)

**Nutzung unter Windows:**
Den Treiber (COM-Port Redirector) für das LAN Interface findet Ihr hier: [XPORT COM-Redirector](http://www.lantronix.com/device-networking/utilities-tools/com-port-redirector.html). Den einen Link für den USB Treiber gibt es hier: [Bauanleitung USB](Bauanleitung-USB).

**Nutzung unter Linux:**
Ein Beispiel gibt es in diesem Artikel: [c't Artikel zum XPORT](http://heise.de/-289414)

Der Adapter ist noch ein Einzelstück, wer Interesse hat kann sich gerne bei mir melden (e-Mail Adresse im Bild), bei genug Interessenten gibt es eine Kleinserie. Der Stückpreis beträgt ca. 120€, alleine der XPORT LAN Adapter kostet ca. 60€, im Unterschied zum USB Adapter sind es jetzt 2 doppelseitige Leiterplatten.
