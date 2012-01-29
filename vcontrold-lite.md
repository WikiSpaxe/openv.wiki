_**In den kommenden Tagen möchte ich an dieser Stelle einen detaillierten Weg für den ambitionierten Laien beschreiben, wie Werte mittels vcontrold ausgelesen, in eine CSV geschrieben und einfach graphisch dargestellt werden können - eigentlich steht hier nicht wirklich viel Neues - ich möchte lediglich die vielen unterschiedlichen Quellen auf eine Seite zusammenführen!**_

_**Basis für die nachstehende Anleitung ist ein**_ 
- Windows XP (SP3) Notebook 
- Vitocal mit [KW-Protokoll]
- Optolink-Adapter Nachbau

_**Verwendete Software**_
  1. cygwin
  1. vcontrold
  1. diverese CMD-Skripte zum auslesen
  1. Zur Visualisierung verwende ich das Tool [csv-viewer](http://www.mikrocontroller.net/topic/179827#2523520) von Ingo Wender 

# Installation von vcontrold unter Windows 

<span style="color: #ff0000;">Erstmal vorneweg:</span>
<span style="color: #ff0000;">Ich als ambitionierter Laie habe ich mich lange schwer mit der Anschaffung des Adapters getan, weil ich Bedenken hatte etwas an meiner Heizung zu verstellen oder zu beschädigen.</span>
<span style="color: #ff0000;">Hierzu muss ich nach den gemachten Erfahrungen Entwarnung geben, da die Schnittstelle optisch getrennt ist und solange nur gelesen wird (also mit Type F7 gearbeitet wird) kein Werte zurückgeschrieben werden.</span>

_**1. Optolink-Installation**_
Nach dem Verbinden mit dem USB-Port wird die Hardware automatisch erkannt. Es wird kein Treiber gefunden, deshalb auf manuelles Suchen gehen und als Verzeichnis den Standort des [Treibers](http://www.ftdichip.com/Drivers/CDM/CDM20814_WHQL_Certified.zip) angeben. Genauere Infos zur Treiberinstallation (eigentlich nicht erforderlich) stehen im [Installations-PDF](http://www.ftdichip.com/Support/Documents/AppNotes/AN_104_FTDI_Drivers_Installation_Guide_for_WindowsXP(FT_000093).pdf).
Nach der Installation wird im Gerätemanager (Start/Systemsteuerung/System/Gerätemanager] ein neuer COM-Port angezeigt. Mittels rechte Maustaste/Eigenschaften kann an dieser Stelle die COM-Portbelegung auf einen anderen, freien Port umgelegt werden. Die Einstellungen des Ports (Übertragungsrate, Paritybit, ...) sind hier flüchtig, d.h. nach jedem anstecken sind dieser wieder auf dem Standardwert, daher muss hier nichts geändert werden.

_**2. Erster Test**_
Hierfür verwendet man am Besten das Tool [@voIdent](voIdent). Nach dem Starten muss hier nur der korrekte (unter Punkt 1 eingestellte) COM-Port ausgewählt werden. Nach dem Drücken auf den Play-Button vergehen 2-3 Sekunden und die Kennung der Viessmann-Anlage wird angezeigt.

Um erste "Gespräche" mit der Anlage zu führen ist das Tool [RS232Test](RS232-Test) sehr hilfreich. Hier muss der Com-Port ausgewählt werden. Zusätzlich noch die Port-Einstellungen (4800 8 2 E ohne) angeben. Nach dem Drücken auf "OPEN" sieht man im Ausgabefenster (Hex-Modus aktivieren) zyklisch ein 05 erscheinen. Im Senden-Feld ***F7 00 F8 02*** eingeben und gleich nach dem erscheinen einer 05 auf SENDEN drücken. Als Antwort erhält man die 4stellige Gerätekennung der Anlage (Also für´s erste die gleich Kennung wie bei voIdent)

_**3. Installation cygwin**_
Da vcontrold ein Unix-Tool ist muss als erstes eine Unix-Umgebung installiert werden. Das Tool hierfür heißt [cygwin](http://cygwin.com/setup.exe). Die Installation ist denkbar einfach. Ich habe die 26MB komplett-Version gewählt und alle im Installer alle Pakete angewählt. Wenn man das macht muss man sich nicht mit dem Auswahlmenü beschäftigen. Wer das möchte wählt die Pakete "cygrunsrv" und "libxml2" aus.

Nach der Installation erscheint auf dem Desktop ein neues Icon CYGWIN-Terminal. Dies Starten und dort ***cygserver-config*** starten. Alle Fragen mit "yes" beantworten. 
Hierdurch wird der cygwin-Dienst installiert und auch gleich gestartet. 
Die Einstellung ist auch so, dass bei jedem Systemstart der Dienst automatisch startet. Wer dies ändern möchte kann unter Start/Systemsteuerung/Dienst beim Dienst "cygserver" die Einstellung auf manuell stellen.

Test: 
Ob soweit alles sauber gelaufen ist kann über den Terminal-Befehl ***cat /dev/ttyS1*** ermittlet werden die 1 steht hierbei für COM2 - die Zählung des COM-Ports beginnt also unter Unix bei 0. Nach dem Drücken der "Enter"-Taste sollte nun zyklisch eine "~" erscheinen. Den Test kann man mit ***STRG-C*** abbrechen.

Das Terminal-Fenster kann nun geschlossen werden. 
Alle weiteren Aktionen werden in der Windows-CMD-Shell durchgeführt.

Zum Abschluss muss noch der CYGWIN Pfad in die Umgebungsvariable eingetragen werden. Hierzu einfach unter START/Einstellungen/Systemsteuerung/System/Erweitert/Umgebungsvariable/Systemvariable, Variable "Path" um ***;c:\cygwin\bin*** erweitern.

_**4. Konfiguration vcontrold**_



_**Soweit für heute - in den kommenden Tagen gibt es mehr - falls noch Interesse bestehen sollte!**_
