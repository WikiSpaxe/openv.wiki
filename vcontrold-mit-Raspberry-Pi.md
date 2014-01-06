# <span style="font-family: Arial,Helvetica,sans-serif; font-size: 16px;">vcontrold mit Raspberry Pi</span> 
<span style="line-height: 1.5;">Der Raspberry Pi eignet sich nicht nur als stromsparendes Embedded System zum Erfassen der Heizungsdaten, sondern bietet auch die Möglichkeit der grafischen Darstellung und Auswertung.</span>

In der Heizung ist bei mir immer noch ein alter Windows XP PC im Einsatz. Nicht nur dass dieser unnötig viel Energie verbraucht: im Frühling 2014 ist auch das Aus von Windows XP gegeben.
Weil es die Synology USB Station 2 nicht bis in die Heizung geschafft hat und ich schon seit Sommer 2012 zwei Raspi’s habe (Rev. 1 mit 256MB RAM), soll jetzt ein Raspi für vcontrold eingerichtet werden. Ich hatte das schon vor langem einmal durchgespielt, doch nun soll alles von Anbeginn dokumentiert werden und auch bisherige Diskussionen aus dem Forum berücksichtigt werden.

<span style="font-family: Arial,Helvetica,sans-serif; font-size: 16px; line-height: 1.5;">**Voraussetzungen**</span>
Hardware:
* <span style="line-height: 1.5;">Raspberry Pi Model A oder Model B (mit Tastatur, Bildschirm)</span>
* <span style="line-height: 1.5;">Netzwerkverbindung oder WLAN Dongle</span>
* <span style="line-height: 1.5;">Netzteil (Wichtig stabile Stromversorgung, min 1A)</span>
* <span style="line-height: 1.5;">4GB SD Karte (oder grösser)</span>
* <span style="line-height: 1.5;">Optolink Adapter mit USB (Optolink über GPIO wäre auch möglich, wird hier aber nicht weiter verfolgt)</span>
* <span style="line-height: 1.5;">Vitotronic-Steuerung, welche von vcontrold unterstützt wird (hier mit Vitotronic 200 KW2 verifiziert)</span>
<span style="line-height: 1.5;">Software:</span>
* <span style="line-height: 1.5;">Raspbian (Für Raspberry Pi angepasstes Debian 7 aka Wheezy)</span>
* <span style="line-height: 1.5;">SW zum Bilden von vcontrold</span>
* <span style="line-height: 1.5;">Weitere SW nach Bedarf (rrd, munin, …<tbd>)</span>

Solange es kein fertiges vcontrold image zur Installation gibt, ist es am einfachsten, vcontrold auf dem Raspberry Pi selber zu bilden.
*<span style="line-height: 1.5;">vcontrold ist so schlank, dass sich ein Cross-Compiling auf einem PC nicht lohnt.</span>*

----
# Schritt für Schritt Anleitung 

===1. Inbetriebnahme Raspberry Pi=== 
Ich verwende hier Raspbian (De**bian** Wheezy for **Rasp**berry) und zwar direkt das Raspbian Image. Bei Installation von Raspbian via NOOBS reicht eine 4GB Speicherkarte nicht mehr (Dez. 2013).
<span style="line-height: 1.5;">Aktuelles Raspbian Image herunterladen und mit Win32DiskImager (Windows) oder dd (Linux) auf die SD Karte übertragen</span>
Vor dem Entfernen der Speicherkarte evtl. /boot/config.txt anpassen <span style="line-height: 1.5;">z.B.</span>
> <span style="line-height: 1.5;">disable_overscan=1 (vermeidet schwarzen Rand)</span>
> hdmi_force_hotplug=1 (HDMI auch dann aktiv, wenn beim booten noch <span style="line-height: 1.5;">nicht angeschlossen)</span>

Ich mache auch immer einen Kommentar in die config.txt Datei und setzte ein Disk-Label, damit ich die SD-Karten (es liegen einige solche herum) mit jedem PC identifizieren kann.

Nach dem ersten Start mit der neu ausgesetzten SD Karte die übliche Einstellungen vornehmen mit „sudo raspi-config“:
* <span style="line-height: 1.5;">Passwort für user pi ändern</span>
* <span style="line-height: 1.5;">Tastaturlayout und Zeitzone anpassen</span>
* <span style="line-height: 1.5;">Filesystem expandieren (Neustart nötig)</span>

Beim Neustart wird das Filesystem erweitert, so dass die gesamte Grösse der SD Karte genutzt wird.
Ein Neustart kann auf der Kommandozeile jederzeit mit <span style="font-family: 'Courier New',Courier,monospace;">"sudo shutdown –r now"</span> gemacht werden.
Vor dem Ausschalten muss mit <span style="font-family: 'Courier New',Courier,monospace;">"sudo shutdown –h now"</span> das System sauber heruntergefahren werden. Sonst kann es passieren, dass das System nicht mehr hochfährt und auch die Daten nicht wiederhergestellt werden können (Einmaliges Backup des neuen Image und regelmässiges Backup der Daten sind wichtig).

Nach dem Neustart System aktualisieren mit:
```

sudo apt-get update
sudo apt-get upgrade

```

Falls Pakete als “not upgraded” aufgezählt werden, können diese mit sudo apt-get dist-upgrade aktualisiert werden.

Weitere Tipps:
* <span style="line-height: 1.5;">Um den Raspi mit SSH (PuTTY) zu administrieren oder generell um ihn im Netz zu finden empfiehlt sich eine fixe IP Adresse zu vergeben. Am besten wird im DHCP Server (Router) eine feste Adresse eingestellt (die MAC Adresse, wenn nicht im Router ersichtlich) kann im Raspi mit ifconfig auf der Kommandozeile ermittelt werden (HWaddr).</span>
* <span style="line-height: 1.5;">Unter Windows kann mit dem Win32DiskImager auch ein Image von einer SD Karte erstellt werden.</span>

### 2. Zusätzliche Software installieren 
<span style="line-height: 1.5;">Bevor folgende Pakete installiert werden, kann auch mit dpkg –l | grep <packet > in den bereits installierten Paketen nach <packet> gesucht werden.</span>
* subversion
* automake
* autoconf
* build-essential (schon installiert, Dez. 2013)
* libxml2-dev
* telnet
```

sudo apt-get install subversion automake autoconf telnet libxml2-dev

```


### 3. vcontrold erstellen 
Als user pi einloggen
Ein Unterverzeichnis erstellen z.B. /home/pi/openv
Source mit svn holen:
```

svn checkout svn://svn.code.sf.net/p/vcontrold/code/trunk vcontrold-code

```

Ins Verzeichnis wechseln, build mit folgenden Commands durchführen:
```

cd vcontrold-code/vcontrold

chmod +x auto-build.sh
./auto-build.sh

./configure

make

sudo make install

```

Wenn alles erfolgreich durchgeführt wurde, dann sind die ausführbaren Dateien vcontrold, vclient und vsim erstellt worden.
vcontrold und vclient sind in /usr/local/bin kopiert worden und deshalb von überall her ausführbar

### 4. Schnittstelle prüfen 
Den Optolink Adapter anschliessen und mit lsusb prüfen, ob er erkannt worden ist, z.B:
```

pi@raspberrypi ~/openv/vcontrold-code/vcontrold $ lsusb
Bus 001 Device 002: ID 0424:9512 Standard Microsystems Corp.
Bus 001 Device 001: ID 1d6b:0002 Linux Foundation 2.0 root hub
Bus 001 Device 007: ID 046d:c31d Logitech, Inc.
Bus 001 Device 008: ID 045e:00cb Microsoft Corp. Basic Optical Mouse v2.0
Bus 001 Device 003: ID 0424:ec00 Standard Microsystems Corp.
Bus 001 Device 004: ID 05e3:0608 Genesys Logic, Inc. USB-2.0 4-Port HUB
Bus 001 Device 005: ID 0403:6001 Future Technology Devices International, Ltd FT232 USB-Serial (UART) IC
Bus 001 Device 006: ID 05e3:0608 Genesys Logic, Inc. USB-2.0 4-Port HUB

```

Mit dmesg die Schnittstelle ermitteln z.B:
```

pi@raspberrypi ~/openv/vcontrold-code/vcontrold $ dmesg | grep "now attached"
usb 1-1.3.1: FTDI USB Serial Device converter now attached to ttyUSB0

```


### 5. vcontrold konfigurieren 
Konfiguration der Schnittstelle in vcontrold.xml unter <unix> eintragen (hier für ttyUSB0):
```html4strict

<config>
   <serial>
      <tty>/dev/ttyUSB0</tty>
   </serial>
   <net>
   ...

```

Die beiden XML-Konfigurationsdateien ins Verzeichnis /etc/vcontrold kopieren:
```

sudo mkdir /etc/vcontrold
sudo cp vito.xml /etc/vcontrold/
sudo cp vcontrold.xml /etc/vcontrold/

```

Wenn diese Dateien auf einem anderen Rechner aktualisiert werden, dann müssen diese auf den Raspberry Pi kopiert werden.
Dazu gibt es unterschiedliche Verfahren:
* <span style="line-height: 1.5;">Zugriff auf den Raspi mittels ftp, scp (WinSCP) oder ähnliches</span>
* <span style="line-height: 1.5;">vom PC auf die FAT-Partition (boot) der SD Karte kopieren (dazu muss aber jedesmal der Raspi heruntergefahren werden)</span>

Vollständige Konfiguration vcontrold.xml unter <unix>:
```html4strict

<config>
   <serial>
      <tty>/dev/ttyUSB0</tty>
   </serial>
   <net>
      <port>3002</port>
      <allow ip='127.0.0.1'/>
      <allow ip='192.168.0.0/24'/>
   </net>
   <device ID="2098"/>
</config>

```

Wichtig ist vor allem, dass die richtige Steuerung eingetragen ist. (hier ID=“2098“ für die V200 KW2).
Die zweite „allow ip“ Einstellung muss dem eigenen Netz angepasst werden. Das ist nur nötig, wenn das telnet-Interface von anderen Rechnern aus genutzt werden soll. Es kann auch ein einziger externer PC konfiguriert werden (mit /24 wird im Beispiel allen Rechnern im 192.168.0.* Netz Zugang gewährt).

### 6. Service starten (inkl. automatischer Start) 
Zuerst sollte der vcontrold mit dem Parameter –n (no fork) aufgerufen werden, um zu verifizieren, dass er korrekt starten kann. vcontrold kann nach dem Start mit Ctrl-C abgebrochen werden und bleibt nicht im Speicher.
Startup script "/etc/init.d/vcontrol" erstellen
Bsp:
```

<tbd>

```

Startup script registrieren:
```

cd /etc/init.d/
sudo update-rc.d vcontrol start 99 2 3 4 5 . stop 99 0 1 6 .

```


### 7. Test 
Wenn die obigen Schritte erfolgreich durchgeführt wurden, dann ist nach Aufruf von "/etc/init.d/vcontrol start" der vcontrold-Server bereit.

Am besten wird das System einmal neu gestartet, damit man sicher ist, dass alles funktioniert.
Es empfiehlt sich, alle Dateien, welche man für das System angepasst hat auf dem Arbeits-PC zu sichern.
Die Einstellungen werden verloren gehen, wenn einmal die SD Karte nicht mehr lesbar ist, was z.B. durch ein unkontrolliertes Ausschalten des Raspi passieren kann.

Am einfachsten ist es, die Telnet Schnittstelle mit PuTTY zu testen.

PuTTY Telnet-Session Einstellungen:
* <span style="line-height: 1.5;">Connection type = Telnet</span>
* <span style="line-height: 1.5;">Host = ip Adresse des Raspberry Pi</span>
* <span style="line-height: 1.5;">Port = 3002</span>
* <span style="line-height: 1.5;">Bei den Terminal Einstellungen sollte noch die Option „Implicit CR in every LF“ gesetzt werden, damit die Zeilenenden richtig interpretiert werden</span>
* <span style="line-height: 1.5;">Bei den Einstellungen unter „Connection – Telnet“ den Negitiation Mode = Passiv setzen
> (andernfalls werden negotiation commands an vcontrold geschickt, welche von diesem nicht verarbeitet werden. Das führt bei der ersten Eingabe immer zu einem Command not found Fehler).</span>

Man kann auch den SSH Zugang verwenden und in der Shell des Raspis das Command „telnet localhost 3002“ aufrufen.

Wenn der Kommando-Prompt <span style="font-family: 'Courier New',Courier,monospace;">vctrld></span> erscheint, dann hat alles geklappt!

Durch Eingabe von <span style="font-family: 'Courier New',Courier,monospace;">help</span> werden die gültigen Befehle aufgelistet.

<span style="font-family: 'Courier New',Courier,monospace;">version</span> zeigt die vcontrold Version an.
<span style="font-family: 'Courier New',Courier,monospace;">device</span> den in vcontrold.xml konfigurierten device.

<span style="font-family: 'Courier New',Courier,monospace;">commands</span> zeigt alle Befehle für die entsprechende Steuerung an.

Wenn nun <span style="font-family: 'Courier New',Courier,monospace;">getTempA</span> oder <span style="font-family: 'Courier New',Courier,monospace;">getDevType</span> funktioniert, dann ist auch die serielle Kommunikation in Ordnung.

Gratulation, du hast es geschafft!

[user:vitoopen](user:vitoopen)

----
TODO:
* <span style="line-height: 1.5;">Beschreibung der Datenauswertung mit rrdtool</span>
* <span style="line-height: 1.5;">Webserver auf dem Raspberry Pi mit Website zur Darstellung der Daten</span>
* <span style="line-height: 1.5;">Auswertung mit munin</span>
* <span style="line-height: 1.5;">Messdaten in Datenbank speichern</span>
* <span style="line-height: 1.5;">...</span>

Bei Bedarf kann diese Anleitung von jedermann erweitert werden.
