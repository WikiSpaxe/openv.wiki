----
----
### *********** Bei neuen Anfragen bitte IMMER 'Add Discussion' verwenden - sonst passiert es, dass ich Anfragen übersehe **************** 

_Aufgrund der eingegangenen Fragen poste ich hier ein paar Allgemeine Punkte (im Manual gibt es mehr Details):_

**Vies-sion V1.x gibt es nur fertig kompiliert!**

_Voraussetzung für die Verwendung:_
* Die Software kann mit **'jeder'** Heizung von Viessmann mit **KW300 Protokoll** verwendet werden (Liste der Geräte gibt es [hier)](openv_Geräte)
* Windows PC ab Windows 7, **.Net 4.6.1**
* USB Optolink Adapter

_**Eigene Anpassungen beschränken sich auf die Adressen der Anlage Parameter! Das mit 2 Schritten erledigt**_
* Datei Namen 'Viess-ion_**CB**.xml' mit eigener ID umbenennen (zB: **CB** durch **98** ersetzen)
* Adressen der Anlage-Parameter anpassen! **ACHTUNG**! Anlagen haben auch innerhalb des gleichen ID (zB: CB) unterschiedliche Adressen. Die Ursachen sind:
*** Version der Anlage (interne Steuerungs-Software)
*** Ausführung: Verwendete Heizkreise, Anschluss der Fernbedienung (Raumthermostat), Mischerventil, HK-Pumpe...
Am Beginn kann meine Parameter Datei verwendet werden. Danach sollte man in den verschiedene Gruppen überprüfen ob im Werte Fenster ein Wert steht. Bei Sensoren muss der Wert auf Sinnhaftigkeit überprüft werden. Eine erweiterte Adresssammlung gibt es weiter unten unter Vitodens 300 und [hier ](openv_Weitere-Adressen)

_Ausblick auf die nächste Version:_
* Die Funktionen werden getrennt (Collector, Monitor, Chart, Controller). 
** Collector und Controller müssen am Rechner mit dem Optolink laufen. Werden als Services 
** Monitor kann 
*** im lokalen Netzwerk oder im Internet laufen (Security bei Internet Zugriff beachten) 
*** für jedes beliebige Betriebssystem erstellt werden
** Chart (bisher Graph) sollte in der aktuellen Version, aus Performance- und Ressource-Gründen, dort laufen, wo die Daten gespeichert werden

Für Alle, die gerne selber etwas basteln (anderes OS, anderes Protokoll oder überhaupt andere Geräte -KWL?), wird es diese Version auch mit Sourcen geben.

Der Zeitplan ist, aufgrund meiner sonstigen Tätigkeiten, etwas länger - die erste public Release plane ich im August (2017 ;-))
---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------


**Aktuelle Version: <span style="color: #f6062b; font-size: 150%;">[Vies-sion V1.2.0.4](files/Viess-ion_1204.zip)</span>**

**Release Date:** **<span style="font-size: 120%;">1.November 2016</span>**

**[Known Errors and Restrictions](Vies-sion-Bugs-Restrictions)**

**Dokumentation:** [Help-File](files/Viess-ion-(Monitor).chm), [PDF-Manual](files/openv_Vies-sion-(Monitor).pdf), [Features List](openv_Vies-sion-Features).

**<span style="font-size: 120%;">Wichtig</span>**:
**Windows Help (.chm) funktioniert wieder seit dem letzten Update von Windows 10 (1511). Der Aufruf des Help-files aus dem Programm ist wieder möglich.**

**Verbesserungen**:
* Nur mehr ein zip File - enthält Graph V1.0
* zusätzliche Haus Graphiken

**Neuheiten**:
* Keine

**Fehlerbehebung**:
* Millennium Bug behoben: Keine Aufzeichnung seit Ende Oktober
* Serial Port locked: COM Port wird nach dem Lesen vom Adressbereich wieder freigegeben

----
----

Die mir heute bekannten Adressen von Anlage-Parameter habe ich einer Liste zusammengestellt. <span style="background-color: #04fb05;">Grüne </span>Felder sind verifiziert, <span style="background-color: #f8061e; color: #ffffff;">rote</span> sind unbekannt, werden aber im Betrieb verändert (Sensoren, Timer, Stellwerte, Status...). <span style="background-color: #dff61a;">Gelb </span>bedeutet, das die Information ziemlich sicher stimmt, die **restlichen Farben** haben keine Bedeutung. Erweiterungen sind willkommen.

[Vitodens 300](files/openv_ParameterV300.xlsx)


![Vies-sion](files/Vies-sion)
<span style="display: block; text-align: center;">
</span><span style="display: block; text-align: left;">Die erste Version ist jetzt bereit. Die Features List und das Help-File sind jetzt am letzten Stand. Zur Installation **das neue Help-File** aus dem .zip extrahieren und nach Anleitung installieren! System Voraussetzungen sind unter 'Erste Schritte - PC und Optolink'.
</span><span style="display: block; text-align: left;">
 **<span class="rvts14">Hardware und Betriebssystem</span>**

<span class="rvts20">_System Anforderungen_:</span>
</span>
** <span class="rvts6">Windows 7, Windows 8.1, Windows 10</span>
** <span class="rvts6">.NET Framework 4.5.2</span>

** <span class="rvts6">Min. 2 GB Hauptspeicher</span>
** <span class="rvts6">Min. 50 MB Disk space (C:) für </span>*<span class="rvts21">Vies-sion </span>*<span class="rvts6">+ Daten</span>

_<span class="rvts20">Eingesetzte Hardware für </span>*<span class="rvts32">Vies-sion</span>*_<span class="rvts20"> _(Beispiel)_:</span>
** <span class="rvts6">Optolink Adapter (USB), Nachbau aus dem Internet (ca. 30€)</span>
** <span class="rvts6">Dell Venue 8 Pro incl. Windows 8.1 (99€), Tablet od. Notebook von Vorteil, da Stromausfälle überbrückt werden</span>
** <span class="rvts6">Dell 470-ABES Micro USB Dongle (20€), </span><span class="rvts34">gleichzeitiger</span><span class="rvts20"> Anschluss von Optolink und einem Ladegerät notwendig</span><span class="rvts6">!</span>

_<span class="rvts20">Remote Access (Optional):</span>_
<span class="rvts6">Für Remote Access (zB: TightVNC, TeamViewer...) sind die Sicherheitseinstellungen für alle Komponenten bis inklusive dem Internetanschluss zu überprüfen und einzustellen. </span><span class="rvts20">Es sind alle drei Ebenen (Netzwerk/Internetanschluss, PC und Applikation) abzusichern! </span><span class="rvts6">Einschlägige Artikel (Firewall, Port Forwarding...) sind dazu im Internet zu finden. </span>
<span style="display: block; text-align: left;">
</span><span style="display: block; text-align: left;">**[Vies-sion Version 1.0](files/Vies-sion_V1.0.zip)**
</span><span style="display: block; text-align: left;">
</span><span style="display: block; text-align: left;">----------------------------------------------------------
</span><span style="display: block; text-align: left;">**Release 1.1 ist im Test.**
</span><span style="display: block; text-align: left;">
</span><span style="display: block; text-align: left;">_Change log:_
</span><span style="display: block; text-align: left;">
</span>
* User Interface Updates:
** Options Kennwerte: Neu angeordnet, neue Parameter addiert,
*** Brennerleistungs-Berechnungsmodell (linear) für Radiatorheizung (und geringer Wärmekapazität) hinzugefügt.
*** Gebäude Kennwerte werden jetzt für Leistungsbedarfsrechnung verwendet
*** Anpassungen am Model um starke AT Schwankungen zu kompensieren
** Options Kommunikation: Parameter für serial Port addiert
** Options Anzeige (früher Steuerung): Adresseingabe neues User-Interface
** Options Einstellungen: Automatische Lernfunktion ist noch nicht aktiviert, Tests laufen noch
** Options Kennwerte:
* Fehler Behebung (Known Errors und Restrictions V1.0):
** Timer (B): UPDATE Die Timer werden nicht richtig zurückgesetzt,... **Fehler behoben**
** Feiertage (B): Es wird immer der nächst-folgende Feiertag ... **Fehler behoben**
** Feiertage (B): Die Default Feiertage werden nicht richtig verarbeitet ... **Fehler behoben**
** Timer Änderung führt zu Exception: **Fehler behoben**
** Nach einer Neu-installation kann es beim ersten Aufruf zu einer Exception kommen. Das liegt an einem fehlenden Default Wert. Das sollte nach einmaligen Abspeichern behoben sein. **Fehler nicht behoben**
** Help kann unter Win 10 nicht aufgerufen werden: Security Feature von Microsoft - Änderungen notwendig. **In Planung**
<span style="display: block; text-align: left;">
</span><span style="display: block; text-align: left;">**----------Neue Version 13.2.2016------------**</span><span style="display: block; text-align: left;">
**[Vies-sion Version 1.1](files/Vies-sion_V1.1.zip)**

_System Anforderung (neu):_
</span>
** Win 7, 8.1, 10
** .net 4.6.1 (nur unter Win 10 vorhanden - auf anderen Win Versionen ist das Package händisch nachzuinstallieren)

_Information, Tipps:_
**.net** kann in jeder Version nachinstalliert werden! Es können gleichzeitig mehrere Versionen davon installiert sein. Es ist nicht notwendig eine Version zu deinstallieren! Unter Win 10 sind bereits eine Menge an .net Versionen vorinstalliert, jedoch sind sie nicht aktiviert. (Control Panel - Programs and Features - Turn Windows features on or off). Für Win 7 und 8.1 gibt es packages zum nachinstallieren - ist nicht automatisch!

**Microsoft Help files** (.chm) können lt. Microsoft aus Sicherheitsgründen nicht mehr verwendet werden (ab Win 10, IE 10). Eine alternative sind Standard HTML files. Bis ich das umgesetzt habe, funktioniert die Helpfunktion nicht. Im .zip file gibt es nun ein .pdf file.

**Autoupdate** (Windows) abdrehen und auf 'Benachrichtigung' umstellen. Mit Win 10 werden die reboots nämlich automatisch in der Nacht durchgeführt. Danach läuft die Anlage ohne *Vies-sion!* Keine Aufzeichnung, keine Komfortzeiten - also Standard Einstellungen. Ärgerlich ist es, wenn das während des Urlaubs passiert.

---------------------------------------- **5. Mai 2016** ---------
**<span style="color: #1c60d2; font-size: 110%;">[Vies-sion V1.2](files/Vies-sion_V1.2.zip)</span>** und **<span style="color: #1c60d2; font-size: 110%;">[Vies-sion Graph V1.0](files/Vies-sion-Graph_V1.0.zip)</span>**

**Verbesserungen:**
* Komfortzeit: Modell (Differenzial Regelung) verbessert, höhere Brennerleistung wenn RTsoll im Komfortwindow nicht erreicht ist
* Kalkulation: RTist Wert stabilisiert, damit es nicht zu Taktung kommt
* Fernbedienung: Spar wird nicht mehr zur Steuerung verwendet - nur noch max. Brennerleistung und RTsoll
* Sicherheit: Transparenter Lockscreen um Fehlbedienung zu vermeiden
* Optionen: Parameter neu sortiert und gruppiert

**Neuheiten:**
* Komfortzeit: Lineares Modell hinzugefügt
* Lernfunktion: automatisches nachjustieren der Vorheizzeit
* Kalender: Berechnung der Osterfeiertage auch nach dem Julianischen Kalender
* Steuerung: Aktivierung der Steuerungsfunktionen bis zu 15 min nach einem Neustart oder der Unterbrechung der Kommunikation (zB: Stromausfall)
* Graphik: Zusatzprogramm - 'Vies-sion Graph' - CSV-Viewer für Daten von Vies-sion (Monitor)

**Fehlerbehebung:**
* Zeitsynchronisation: wird nur durchgeführt wenn 'Steuerung' aktiviert ist
* Kalender: Anzeige des nächsten Feiertags erst nach dem Ende des aktuellen
----
