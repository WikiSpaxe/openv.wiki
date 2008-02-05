Die Kommunikation zwischen der Vitotronic und einem PC oder anderem Gerät findet über die Optolink Schnittstelle statt.

Dies ist eine einfache Serielle Schnittstelle auf der die RS232 Datenleitungen direkt in 880nm Infrarotsignale umgesetzt werden.

Ein Adapterkabel ist von Viessmann erhältlich kann aber auch [selbst gebaut](Adapter-Eigenbau) werden.

Die Speisung des Infrarotadapters erfolgt üblicherweise über die RS232 Schnittstelle des PC.
Damit das funktioniert ist es wichtig das Anwendungen beim Öffnen der Schnittstelle die "Data Terminal Ready" Leitung auf high setzen. Hierdurch wird die Spannung an den Adapter angelegt.

Die Schnittstelle wird immer mit 4800 bps, 8 Bits, Even Parity, 2 Stopbits (4800,8,E,2) betrieben.

Hardware Handshake wird nicht unterstützt.
Software Handshake (XON/XOFF) wird nicht unterstützt und muss abgeschaltet werden, da sonst eine Datenbyte das zufällig dem XOFF Zeichen entspricht das Handshake stoppen könnte.


Internet Shops die den original Optolink Adapter anbieten:
[Löbbeshop](http://www.loebbeshop.de/viessmann/pd2014575903.htm)
[HKS Haustechnik](http://www.hkshaustechnik.de/shop/viessmann/viessmann-zubehoer/viessmann-fernbedienungen/viessmann-diagnose-adapter-optolink.html)
