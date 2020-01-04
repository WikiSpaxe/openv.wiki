**Ziel:**

* Konfiguration und Wartung unserer Vitoladens 300-C, welche mit der Vitotronic 200-kw6b ausgestattet ist. 
  Softwareumgebung ist die Viessmann eigene Software "Vitosoft 300"

* sammeln von Informationen aus diesem Forum um dessen hervorragende Ideen für mich persönlich weiterzuentwickeln.
  
* Das Gehäuse soll aus 3D-Druckteilen hergestellt werden und das Projekt somit optisch aufwerten. Zudem muss das Gehäuse 
  so designed werden, das mein Adapter wie das Original unter der Steuerungsabdeckung unsichtbar verschwindet. 
             
* Mein Ergebnis soll nicht wie "Pfusch" auf jemanden wirken, es soll Hand und Fuß haben. Somit auch ein geschlossenes             Gehäuse welches die Elektronik in sich verbirgt.


**benötigte Materialien:**
*  1 x SFH487-2 Infrarot-LED 
*  1 x SFH309FA Infrarot-Fototransistor
*  1 x 330 Ohm Widerstand 
*  3 x 10k Ohm Widerstand 
*  1 x BC547A NPN Transistor 
*  2 x 2N3906 PNP Transistor
*  1 x USB-TTL Serial-Adapter (in meinem Fall mit PL2032 Chip, muss evtl. der Benötigte Treiber installiert werden!) [Ebay-Link!](https://www.ebay.de/itm/USB-TTL-Konverter-Adapter-Modul-PL2303-UART-RS232-Arduino-PL2303HX/252852933050?_trkparms=aid%3D111001%26algo%3DREC.SEED%26ao%3D1%26asc%3D20170511121231%26meid%3D7d28f723ab7e4d18a89791eae59249ce%26pid%3D100675%26rk%3D4%26rkt%3D15%26mehot%3Dpp%26sd%3D192507572565%26itm%3D252852933050%26pmt%3D0%26noa%3D1%26pg%3D2380057&_trksid=p2380057.c100675.m4236&_trkparms=pageci%3A5a4870bc-2e8b-11ea-b5c9-74dbd180c416%7Cparentrq%3A6e02a15d16f0ac3e258c973eff920814%7Ciid%3A1)
*  3D-Drucker (optional) 
*  bisschen Kabel (für die Verbindung auf der Platine sowie Verbindung zum TTL Adapter, optimal ist dort 4Polig)


**Meine Vorgehensweise:**

1. *  Download vom Schaltplan hier aus dem Wiki [(Downloadlink)](https://raw.githubusercontent.com/wiki/openv/openv/files/opto_usb.png)


   * Besorgung aller Bauteile bei Conrad
  

***


2.  Zunächst ging es daran einen Prototyp zu entwickeln, das Gehäuse wurde aus der [Bauanleitung USB](https://github.com/openv/openv/wiki/Bauanleitung-USB) entnommen.
   

Der Testaufbau wurde genau wie im Schaltplan beschrieben zusammengebaut und funktionierte nach kleinen Problemen 
    mit meinem nicht Übersichtigen Layout ohne Probleme:

![Prototyp](https://user-images.githubusercontent.com/59373365/71757728-5558a180-2e98-11ea-9e9d-23817dd05f42.jpg)


***


3.  Nun wo das Konzept klar war widmete ich mich dem Layout sowie dem Gehäuse. Also Entwarf ich ein komplett neues 
    CAD-Gehäuse, welches meinen Anforderungen genügte. (Ich brauchte mehrere Versuche bis ich mich zufriedengab!)
    Nun folgen ein paar Bilder, welche die einzelnen "Entwicklungstadien" dokumentieren. (Ich habe nicht jedes mal 
    eine Platine angefertigt!)


![CAD-Version1](https://user-images.githubusercontent.com/59373365/71758081-bd5cb700-2e9b-11ea-90a2-bba98beb39a3.jpg)
weiter mit Nut für den Deckel sowie Kabelführung:
![CAD-Version 2&3](https://user-images.githubusercontent.com/59373365/71758102-0f054180-2e9c-11ea-8622-6a044e277b3c.jpg)
Produktion des finalen Gehäuses:
![CAD-Produktion](https://user-images.githubusercontent.com/59373365/71758148-994da580-2e9c-11ea-8796-5148a71687af.jpg)
Das Endprodukt der Mühe:
![CAD-Version 4](https://user-images.githubusercontent.com/59373365/71758133-791de680-2e9c-11ea-812c-722cc6eb8f77.jpg)


***

4.  Nächster Arbeitsschritt war die finale Entwicklung des Layouts auf Lochrasterplatinen Basis. Schaltplan ist identisch zum Prototyp! Endresultat kann sich sehen lassen:

![Platine Layout final](https://user-images.githubusercontent.com/59373365/71758261-b20a8b00-2e9d-11ea-9306-33c58fe561c3.jpg)
![Platine Layout final 2pic](https://user-images.githubusercontent.com/59373365/71758272-d4040d80-2e9d-11ea-9901-4b8e48e2430b.jpg)

***
5.  Noch den Deckel zur optischen Abrundung entworfen:
![Deckel final](https://user-images.githubusercontent.com/59373365/71758303-378e3b00-2e9e-11ea-8032-863602abe59f.jpg)


***

Fertig war der Viessmann Adapter nach besonderem Vorbild von [Bauanleitung USB](https://github.com/openv/openv/wiki/Bauanleitung-USB) sowie [Bauanleitung 3.3V TTL](https://github.com/openv/openv/wiki/Bauanleitung-3.3V-TTL) und Unzähligen anderen Beiträgen aus diesem Wiki.
![20200104_030837](https://user-images.githubusercontent.com/59373365/71758411-b0da5d80-2e9f-11ea-9401-37e9f6c0f7cc.jpg)

**Vorgehen beim Nachbau:**

1.  Download vom Schaltplan hier aus dem Wiki [(Downloadlink)](https://raw.githubusercontent.com/wiki/openv/openv/files/opto_usb.png)


2.  Benötigte Bauteile sind oben im Beitrag schon aufgeführt.


3.  3D-Gehäuse downloaden und drucken [(Downloadlink)](https://mega.nz/#F!qgczGABC!deazFWet-EB93tkaRQe0eA)


4.  Ausarbeiten der Platine mit Fräse oder wie in meinem Fall mit Lochrasterplatine. Anschließendes bestücken und   verdrahten des Adapters


***

Fertig ist der Viessmann nachbau Optolink Adapter mit USB-Serial Adapter (TTL). Aufwand zum Selbstbau je nach Fingerfertigkeit und "Erfahrung" dürfte das ganze binnen **eines Tages** erledigt sein. 

Der Entwicklungsaufwand war natürlich dementsprechend höher.

Viel **Spaß** beim Nachbauen





