**Seite in Bearbeitung - hier entsteht in den nächsten Tagen eine Schritt-für-Schritt-Anleitung mit aktuellem build von v-controld.**
So lange ist eine teilweise Kopie des Textes unter Linux hier eingehängt.
Offene / zu prüfende Punkte in rot.
Stand 21.11.2011 ceteris paribus
Letzte Bearbeitung 24.09.2011

### Inhaltsverzeichnis: 
* Beschreibung
** Vcontrold
** XML-Konfiguration & Standardpfade
** Voraussetzungen
** 


* Installationsanleitung
  1. cygwin installieren
  1. cygwin konfigurieren
  1. Path in Windows editieren (cygwin hinzufügen)
  1. vcontrold-Verzeichnis aufbauen
  1. rrd-Datenbank erzeugen
  1. Manuel testen
  1. automatischen Betrieb mit Scheduler einrichten
  1. Watchdog für vcontrold und wichtige Dienste.

* Visualisierung mit Apachen und rrd einrichten


* Fehlersuche und "Stolperfallen".


# **Beschreibung** vcontrold - Linux Daemon für Vito Kommunikation 

**vcontrold** ist ein in C geschriebener Daemon, der die Kommunikation mit der Vito-Steuerung übernimmt.
Die Konfiguration erfolgt über XML-Dateien.
Der Daemon bietet eine ASCII-Socketschnittstelle, die mit telnet oder dem [vclient (Erklärung)](vclient) Programm angespochen werden kann.

Hier der Abzug des Archivs mit vcontrold.exe und vlient.exe vom 20.09.2011 zum direkten Download:
[vcontrold.zip](files/vcontrold.zip)
Anmerkung die enthaltene Version des vcontrold läuft nicht mit der vlient.exe des SVN sonder nur mit der im vcontrold.zip enthaltenen.

<span style="color: #ff0000;">Der Quelltext kann im <span class="wiki_link_ext">SVN</span> heruntergeladen werden.</span> **[SVN](https://vcontrold.svn.sourceforge.net/svnroot/vcontrold)**

## **Die Konfiguration** des Programms wird in zwei XML-Dateien vorgenommen: 
[ vcontrold.xml](vcontrold.xml) : Programmspezifische Definitionen
[ vito.xml](vito.xml): Definition der Kommandos und Devices.
Der Standardpfad für diese Dateien ist C:\vcontrold.


**XML-Dateien**
für
Vitotronic 200 VScotHO1und Vitotronic 200KW1
<span style="color: #ff0000; line-height: 0px; overflow: hidden;">﻿</span>
[universal_vito.xml](files/universal_vito.xml)
Nach dem Download bitte den prefix "universal_" im Dateinamen löschen!


# Voraussetzungen: 
* Hardware, am besten ein Notebook mit geringem Stromverbrauch und gutem Akku. (Getestet ist alles Beschriebene auf 2 Panasonic Toughbooks CF72 mit jeweils Intel PIII 843 MHz und 384MB RAM.)
* Internetzugang
* Dnydns-Client (und Konto)
* [Optolink-Adapter](Adapter-Eigenbau)
* Angelegtes Verzeichnis C:\vcontrold



# **INSTALLATIONSANLEITUNG:** 
1[. cygwin runterladen](http://cygwin.com/setup.exe) und installieren.
zusätzlich zum standart benötigte pakete: cygrunsrv und libxml2

2. cygserver einrichten:
dazu cygwin starten und eingeben:
> cygserver-config alle Fragen mit ja beantworten.
überprüfen ob der Server läuft mit
> net start | grep cyg CYGWIN cygserver <--- das ist die ausgabe wenn der server gestartet ist ansonsten mit
> net start cygserver starten. (das kann man auch in der Systemsteuerung machen unter Verwaltung->Dienste da taucht der cygserver dann natürlich auch auf)

3. Path in Windows editieren
wie hier beschrieben: [http://vlaurie.com/computers2/Articles/environment.htm](http://vlaurie.com/computers2/Articles/environment.htm)
den Pfad zum cygwin\bin Verzeichnis hinzufügen:
zum Beispiel C:\cygwin\bin

Bisher nur getestet unter Windows XP, andere sollten auch laufen wenn Cygwin unterstützt wird.

##  
==vcontrold-Verzeichnis aufbauen:== 
Im vcotrold-Verzeichnis befinden sich am Ende:
** die vcontrold.exe (von dieser Seite)
** vclient.exe (von dieser Seite)
** vcontrold.xml (von dieser Seite)
** vito.xml (von dieser Seite)
** rrdupdate.exe
** rrdcgi.exe

[rrdtool runterladen](http://www.gknw.net/mirror/rrdtool/rrdtool-1.2.30-bin-w32.zip) und ist vcontrold-Verzeichnis extrahieren.



## rrd-Datenbank erzeugen: 
==rrd:== 
Zunächst sollte man sich klar machen, was man darstellen möchte und wie rrd die Datenpunkte verwurstet.
<span style="color: #ff0000;"><hier noch geneuere Angaben mit spezifischen Beispielen , z.B. AT alle 5 Minuten, MIN, MAX usw.></span>

| RRA: | CF | xff | step | rows | Auflösung in Sec | Auflösung in h | Auflösung in d | Länge | Insgesamt Tage |
|----|----|----|----|----|----|----|----|----|----|
|   | AVERAGE |   | 30 | 1 | 3600 | 1 | 0,041666667 | 1 | 0,04 |
|   | MINIMUM |   | 360 | 1 | 43200 | 12 | 0,5 | 1 | 0,5 |
|   | MAXIMUM |   | 720 | 1 | 86400 | 24 | 1 | 1 | 1 |
|   | LAST |   | 720 | 31 | 86400 | 24 | 1 | 31 | 31 |
|   |   |   | 720 | 365 | 86400 | 24 | 1 | 365 | 365 |
|   |   |   | 1440 | 31 | 172800 | 48 | 2 | 31 | 62 |
|   |   |   | 2160 | 30 | 259200 | 72 | 3 | 30 | 90 |
|   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |
|   |   |   |   |   |   |   |   |   |   |
|   |   |   ||||||||||| Hier ist Step die Azahl RDPs (rawdatapoints, die einen cdp consolidated datapoint bilden) |   |
|   |   |   |   ||||| rows ist die Anzahl CDPs die gehalten werden |   |   |   |



**Rem** *RRA:AVERAGE:0.5:720:31 720 Werte (alle 120 Sekunden) 720x120 = 1Tag werden im Schnitt zu einem ConsolidatedDataPoint CDP verarbeitet*
**Rem** *Anwendung durchschnittliche Tagestemperatur.Einen Monat lang*

<span style="color: #ff0000;"><hier noch Batch zum Erzeugen und updaten, 2 Beispiele für Gas und Öl></span>

## Manuel testen 
Nachdem die datenbank erzeugt wurde, lässt man einige male den update-batch laufen.
Je nach Wahl der RRA kann es einge Durchläufe dauern, bis im Diagramm Werte angezeigt und Kurven gezeichnet werden.
<span style="color: #ff0000;"><hier noch geneuere Angaben mit spezifischen Test-Beispielen , Ergebnisse, Output, debug modus einschalten / ausschalten></span>

## automatischen Betrieb mit Scheduler einrichten: 
Weil man ja nicht die ganze Zeit klicken will, kann man den Betrieb automatisieren.
Ein freies Tool hierzu ist [System Scheduler Wincron](http://www.splinterware.com/products/wincron.htm).

<span style="color: #ff0000;"><hier noch geneuere Angaben mit spezifischen Beispielen welche Jobs wie oft.></span>



# Visualisierung mit Apachen und rrd einrichten: 
Installationspaket unter [Apche](http://www.apache.org/dyn/closer.cgi/httpd/binaries/win32/) herunterladen.
Installation starten.
<span style="color: #0000ff;">**Zielverzeichnis ändern zu C:\Apache (Keine Leerzeichen wg. batchbetrieb!)**</span>

htdocs Verzeichnis




# **Fehlersuche und "Stolperfallen":** 
§1 Sage Dir immer "Es kommt von UNIX her " das heißt Groß-/Kleinschreibung bei Befehlen und Kommandos beachten.
getWWtemp <span style="color: #ff0000;">**<>**</span>getWwtemp<span style="color: #ff0000;">**<>**</span>getwwtemp**<span style="color: #ff0000;"><></span>**getWWTemp<span style="color: #ff0000;">**<>**</span>getwWtemp

$2 in den batch-Dateien für rrd müssen Formatierungen und Zeilenumbrüche eingehalten werden.


___

Ein **kill -1 <pid>** bewirkt ein Neuladen der XML Dateien. Dies dient zum Laden geänderter Befehle und Protokolle, jedoch wird der Abschnitt <unix> nicht neu eingelesen.



Aufruf:
vcontrold [-x xml-file] [-d <device>] [-l <logfile>] [-p port] [-s] [-n] [-i] [-g]
-x Pfad zur XML Konfigurationsdatei (default /etc/vcontrold)
-d *Device*, entweder **serielles Device** oder **IP-Adresse:Port** bei Zugriff über [ser2net](http://sourceforge.net/projects/ser2net)
-l Log-Datei
-p TCP-Port, auf dem das CLI-Interface lauscht
-s Logging in syslog
-n kein fork, für Testzwecke
-i legt eine Datei /tmp/sim-<DevID>.ini an, die als Konfiguration für den Simulator vsim dient. Jeder Befehl wird im Format
***gesendete Bytes = empfangene Bytes***
protokolliert.
-g Debug Modus

**CLI-Kommandos:**
***device:*** Name und ID des konfigurierten Devices
***protocol*:** Name des Protokolls
***commands*:** Für das device in der XML-Datei definierte Kommandos
***detail <command>*:** Detailinformationen zum Kommando
***<command>*:** Führe Kommando aus
***close*:** schließe Kommunikationskanal zur Anlage (wird nach <command> offen gehalten)
***debug on|off*:**Zeigt Debug Meldungen (Kommunikation mit der Anlage) an und wieder ab.
***unit on|off*:** Schaltet implizite Umrechnung in die definierte Einheit aus und wieder an.
***reload:*** Neuladen der XML Konfig Dateien, dabei werden nicht die Werte unter <unix> neu ausgewertet
Bei Kommandos, die setaddr verwenden, können so die Hex Werte beim Aufruf mit angegeben werden.
```

vctrld>unit off
DEBUG:Sun Mar  2 14:44:32 2008 : Befehl: unit off
vctrld>settempWW 01 FF
DEBUG:Sun Mar  2 14:44:41 2008 : Befehl: settempWW 01 FF
DEBUG:Sun Mar  2 14:44:41 2008 : ClI Net: verbunden 192.168.1.112:3000 (FD:7)
DEBUG:Sun Mar  2 14:44:41 2008 : >SEND: 04
DEBUG:Sun Mar  2 14:44:41 2008 : Warte auf 05
DEBUG:Sun Mar  2 14:44:41 2008 : <RECV: 06
DEBUG:Sun Mar  2 14:44:44 2008 : <RECV: 05
DEBUG:Sun Mar  2 14:44:44 2008 : >SEND: 01
DEBUG:Sun Mar  2 14:44:44 2008 : >SEND: F4
DEBUG:Sun Mar  2 14:44:44 2008 : >SEND: 08
DEBUG:Sun Mar  2 14:44:44 2008 : >SEND: 04
DEBUG:Sun Mar  2 14:44:44 2008 : >SEND: 02
DEBUG:Sun Mar  2 14:44:44 2008 : >SEND: 01
DEBUG:Sun Mar  2 14:44:44 2008 : >SEND: FF






**Beispielsession:**

```

```

$ telnet 192.168.1.2 1234
Trying 192.168.1.2...
Connected to 192.168.1.2.
Escape character is '^]'.
vctrld>commands
gettempA: Ermittle die Aussentemeratur in Grad C
gettempWW: Ermittle die Warmwassertemepratur in Grad C
vctrld>detail gettempWW
gettempWW: SEND 04;WAIT 05;SEND 01 F7 08 04 02;RECV 02 UT
        Unit: Temperatur
        Type: short
        Calc:  V/10
        Einheit: Grad Celsius
vctrld>gettempWW
54.299999 Grad Celsius
vctrld>unit off
vctrld>gettempWW
1F 02
vctrld>debug on
vctrld>gettempWW
DEBUG:Mon Feb 25 19:44:33 2008 : Befehl: gettempWW
DEBUG:Mon Feb 25 19:44:33 2008 : >SEND: 04
DEBUG:Mon Feb 25 19:44:33 2008 : Warte auf 05
DEBUG:Mon Feb 25 19:44:33 2008 : <RECV: 06
DEBUG:Mon Feb 25 19:44:36 2008 : <RECV: 05
DEBUG:Mon Feb 25 19:44:36 2008 : >SEND: 01
DEBUG:Mon Feb 25 19:44:36 2008 : >SEND: F7
DEBUG:Mon Feb 25 19:44:36 2008 : >SEND: 08
DEBUG:Mon Feb 25 19:44:36 2008 : >SEND: 04
DEBUG:Mon Feb 25 19:44:36 2008 : >SEND: 02
DEBUG:Mon Feb 25 19:44:36 2008 : <RECV: 1F
DEBUG:Mon Feb 25 19:44:36 2008 : <RECV: 02
1F 02
DEBUG:Mon Feb 25 19:44:36 2008 : Empfangen: 1F 02
vctrld>close
DEBUG:Mon Feb 25 19:44:52 2008 : Befehl: close
192.168.1.112:3000 geschlossen
vctrld>quit
DEBUG:Mon Feb 25 19:44:54 2008 : Befehl: quit
good bye!
DEBUG:Mon Feb 25 19:44:54 2008 : Verbindung beendet (fd:6)
Connection closed by foreign host.


```

