## Allgemeines ##
Im Unterschied zur Schaltung Nr. 3 kommuniziert dieses Board über USB mit dem PC. Da der USB Baustein nur im SMD Gehäuse erhältlich ist kann man auch gleich den gesamten Adapter in SMD Technik ausführen. Der Vorteil, man braucht kaum Bohrlöcher. Die IR-Sender bzw. Empfängerbauteile haben sog. reverse gull-wing Gehäuse, d.h. sie schauen durch eine Bohrung in der Platine durch diese hindurch.

## Bauanleitung für Schaltung Nr. 4 neue Variante mit kleineren Abmessungen ##
Für die Gas-Wandgeräte ist die Standard Leiterplatte ggfs. zu groß. Es gibt mit dem Stecker Probleme. Deshalb gibt es eine neue Version, die außerdem statt des FT232RL den CH340G USB Controller verwendet. Der CH340G wird auf den meissten Arduino Clones verwendet. Treiber bringt Raspian für Raspberry PI ab Werk mit. Es sind also keine Kompatibilitätsprobleme zu befürchten. Für Windows 7 & 10 gibt es auch Treiber: Am einfachsten auf die Hersteller Seite gehen. Ich habe ihn testweise vom Hersteller hier [CH340G Treiber](http://www.wch-ic.com/downloads/CH341SER_ZIP.html) runtergeladen und ausprobiert.

![Neue Version](http://www.rf-link.de/vitolink_schmal_v2.jpg)

Wer sich die SMD Löterei nicht zutraut kann den Adapter bei mir bestellen. Die neue Variante mit CH340G kostet 21,-€ zzgl. Versandkosten. Näheres unter ![Optolink.png](files/Optolink.png) . Ein 3D gedrucktes Gehäuse könnt Ihr ebenfalls erwerben oder selbst drucken.
Die größere Version ist leider vergriffen, wer sie haben möchte muss selbst zum Ätzbad und Lötkolben greifen.

## Bauanleitung für Schaltung Nr. 4 ##
In den Pads dieser beiden Bauteile befinden sich Markierungen für Bohrlöcher, so daß sie bei Beschaffungsproblemen durch Durchsteckbauelemente (Bezeichnung s. z.B. Schaltung Nr. 3) ersetzt werden könnten. Das PDF-Dokument enthält alle nötigen Files zum Aufbau.

![Vitolink normale Version](http://www.rf-link.de/vitolink_breit_1.jpg)

## Design Unterlagen ##
### Optolink mit CH340G "neue Variante" ###
[Schaltplan neue Version](http://www.rf-link.de/vitotronic_link_v5.pdf)

[Halter für neue Version](http://www.rf-link.de/optolink_ch340.zip)

### Optolink mit FT232RL "normale Variante" ###
[Schaltplan / Layout](files/USB_optolink_v2_All.pdf)

[Gehaeuse normale Version](files/Viessmann_Gehaese.zip)

## Bilder ##

### Neue Version ###
Es gibt auch ein Gehäuse für die schmale Version.
Die Leiterplatte passt bündig ins Gehäuse und kann ggfs. mit etwas Heißkleber/UHU Plus im 3D Druck gehäuse fixiert werden.

![Schmale Version an einer Vitotronic 200 KW2](http://www.rf-link.de/vitolink_schmal_halter_v2.jpg)

### Normale Version ###
Alternativ kann mit einem 3D Drucker das Gehäuse mit Hilfe des angefügten STL Model selbst gedruckt werden. Abhängig von der Toleranz des verwendeten Drucker müssen am "V" noch Nacharbeiten erfolgen.

Das fertig ausgedruckte Gehäuse für die normale Version sieht dann wie folgt aus:

![Vitolink normale Version. Leiterplatte und Gehäuse](http://www.rf-link.de/vitolink_breit_2.jpg)

