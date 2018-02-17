## Bauanleitung für Schaltung Nr. 4 ##
Im Unterschied zur Schaltung Nr. 3 kommuniziert dieses Board über USB mit dem PC. Da der USB Baustein nur im SMD Gehäuse erhältlich ist kann man auch gleich den gesamten Adapter in SMD Technik ausführen. Der Vorteil, man braucht kaum Bohrlöcher. Die IR-Sender bzw. Empfängerbauteile haben sog. reverse gull-wing Gehäuse, d.h. sie schauen durch eine Bohrung in der Platine durch diese hindurch. In den Pads dieser beiden Bauteile befinden sich Markierungen für Bohrlöcher, so daß sie bei Beschaffungsproblemen durch Durchsteckbauelemente (Bezeichnung s. z.B. Schaltung Nr. 3) ersetzt werden könnten. Das PDF-Dokument enthält alle nötigen Files zum Aufbau.
![vitolink_offen.jpg](files/vitolink_offen.jpg)

## Bauanleitung für Schaltung Nr. 4 schmale (low cost) Variante ##
Für die Gas-Wandgeräte ist die Standard Leiterplatte ggfs. zu breit so, daß es mit dem Stecker Probleme gibt. Es gibt eine neue Version, die außerdem statt des FT232RL den CH340G USB Controller verwendet. Der CH340G wird auf den meissten Arduino Clones verwendet. Treiber bringt Raspian für Raspberry PI und Windows 10 ab Werk mit. Es sind also keine Kompatibilitätsprobleme zu befürchten. Für Windows 7 gibt es auch Treiber am einfachten nach "CH340 Win7" suchen.
Einen 3D druckbaren Halter dafür gibt es auch. 
![Vitolink schmale Version](http://www.rf-link.de/vitolink_schmal.jpg)

Wer sich die SMD Löterei nicht zutraut kann den Adapter bei mir bestellen. Ein fertig aufgebauter Adapter mit FT232RL kostet 29,80€, die schmale Variante 16,90€, beides jeweil zzgl. Versandkosten. Näheres unter ![Optolink.png](files/Optolink.png) . Ein 3D gedrucktes Gehäuse könnt Ihr ebenfalls erwerben oder selbst drucken.

## Design Unterlagen ##
### Optolink mit FT232RL "normale Variante" ###
[USB_optolink_v2_All.pdf](files/USB_optolink_v2_All.pdf)
### Optolink mit CH340G "schmale Variante" ###
[Halter für schmale Version](http://www.rf-link.de/viessmann_Halter_V3.STL)
[Schaltplan schmale Version](http://www.rf-link.de/vitotronic_link_v5.pdf)




![vitolink_front.jpg](files/vitolink_front.jpg)

**<span style="font-family: Arial; line-height: normal; webkit-border-horizontal-spacing: 1px; webkit-border-vertical-spacing: 1px; white-space: pre;"> Bild 2: Platine im Gehäuse mit Bohrungen für die Zentrierung im "V"</span>**

**<span style="color: #ff0000;">WICHTIG!</span>** **Da die beiden Opto Bauelemente sich auf Höhe der Platinenrückseite befinden, spiegeln sich die Infrarotstrahlen an der Gehäuseinnenwand. Es muss mit einer Trennwand im Gehäuse, z.B. schwarze Pappe, dafür gesorgt werden, daß kein optischer Kurzschluß zwischen den Bauteilen entsteht. Sonst gibt es Empfangsprobleme.**

![Adapter.jpg](files/Adapter.jpg)
**Bild 3: Alternative Abdeckung aus 2 mm Birkensperrholz mit direkt aufgeklebter Platine**

Das "V" ist aus Modellbauleisten und geht durch die Platine.

Alternativ kann mit einem 3D Drucker das Gehäuse mit Hilfe des angefügten STL Model selbst gedruckt werden. Abhängig von der Toleranz des verwendeten Drucker müssen am "V" noch Nacharbeiten erfolgen.

[Viessmann_Gehaese.zip](files/Viessmann_Gehaese.zip)

Das fertig ausgedruckte Gehäuse sieht dann wie folgt aus:
![Ansicht_mit_Elektronik_01.png](files/Ansicht_mit_Elektronik_01.png)
**Bild 4: Alternative Abdeckung aus Kunststoff, gedruckt mit einem 3D Drucker (Vorlage siehe Viessmann_Gehaeuse.zip)**
![Ansicht_ohne_Elektronik_01.png](files/Ansicht_ohne_Elektronik_01.png)
**Bild 5: Mit 3D-Drucker erstelltes Gehäuse, Vorlage siehe Viessmann_Gehaeuse.zip**
