## Grundsätzliche Vorraussetzungen 
vcontrold setzt eine Posix kompatible Umgebung vorraus. Desweiteren wird zum kompilieren libxml2 benötigt.
Um den Sourcecode aus dem SVN zu bekommen wird Subversion verwendet.


## Linux Debian/Ubuntu 
### Benötigte Pakete installieren:
Die Pakete können einfach über den Paketmanager bezogen werden:

`$ sudo apt-get install git build-essential cmake libxml2-dev`

Da sich diese Anleitung auf Debian und Ubuntu bezieht, können die Pakete in anderen Distributionen andere Namen besitzen.

### Quellcode aus dem git Repository laden 
Zuerst suchen wir uns ein Verzeichnis in dem wir die Sourcefiles ablegen.

`$ cd ~/mein_dev_verzeichnis/`

Nun wird der aktuelle Quellcode per git geholt:

`$ git clone https://github.com/openv/vcontrold.git`

Nun wechselt man in das Quellcode-Verzeichnis:

`$ cd vcontrold`

### Kompilieren 
Das Kompilieren von `vcontrold` und `vclient` erfolgt mit Hilfe von `cmake`.

Zunächst wird das Build-Verzeichnis erstellt, in dem die für das Kompilieren notwendigen Dateien landen.
Durch dieses _out-of-source build_ genannte Prinzip werden die Quelltextverzeichnisse nicht mit während des Kompilierens entstehenden Dateien vermischt.
Dann wechselt man in das genannte Verzeichnis:

`$ mkdir build ; cd build`

Nun erfolgt das Prüfen von Voraussetzungen und die Vorbereitung der Dateien für die Kompilierung:

`$ cmake ..`

Die Kompilierung/Erstellung der ausführbaren Programme erfolgt mittels

`$ cmake --build . `

Durch ein nachfolgendes 

`$ sudo make install`

können die Programme im System installiert werden.

Das `build` Verzeichnis kann danach wieder gelöscht werden.

## Windows + Cygwin 
Da Windows keine Posix kompatible Umgebung ist, muss diese mit Cygwin emuliert werden. Cygwin gibt es [HIER](http://cygwin.com/install.html).
Nach dem Download wird die Setup.exe gestartet. Zum Kompilieren werden bei der Paketauswahl folgende Pakete **zusätzlich** benötigt:
* gcc
* libxml2-devel
* git
* make
* cmake

Wenn die Installation fertiggestellt ist startet man die cygwin Shell (cygwin.bat im Installationsverzeichniss).

Das Kompilieren erfolgt analog der obigen Beschreibung.

_**Hinweis**_: Bitte an den cygserver denken!! siehe [vcontrold & cygwin](vcontrold-&-cygwin)

## Raspberry Pi / Linux SBC / Embedded Linux Cross Compilation 

Für Embedded Linux wie es auf vielen NAS Systemen und Routern eingesetzt wird, muss `vcontrold` für diese Zielplatform kompiliert werden.

Das Kompilieren geschieht entweder nativ auf dem entsprechenden System, per Cross-Compiling auf dem PC (sh. `cmake's CMAKE_TOOLCHAIN_FILE`) oder durch Kompilieren in einer emulierten Umgebung (`QEMU`).

**TODO**: Cross-Compiling beschreiben