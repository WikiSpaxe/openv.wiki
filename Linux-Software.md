Motivation war die Nutzung einer embedded Lösung wie den [NSLU2](http://www.nslu2-linux.org/) für die Kommunikation und Sammlung von Messwerten.
In Rahmen dieses Projektes sind zur Zeit zwei C-Programme enstanden, die sich auf jedem beliebigen Linux kompilieren lassen sollten

**Daemon**: [vcontrold](vcontrold)

**Client:** [vclient](vclient)

Die Kommunikation erfolgt über eine Programm-unabhängige [XML Konfiguration](vito.xml), die in Zukunft auch von anderen Lösungen genutzt werden soll und so eine einmalige Pflege der Befehle ermöglicht.

Die Kommunikation mit der Anlage funktioniert nun fehlerfrei und das Definitionsformat der XML-Datei ist festgelegt worden.
Für das KW2 und GWG Protokoll sind schon etliche Befehle definiert worden (siehe im [vcontrold Repository](https://github.com/openv/vcontrold/tree/master/xml)).

Eine **Auswertung** der Messwerte mit Hilfe von **RRDB** ist [hier](Datenauswertung-mit-RRDB)beschrieben.

**VIESSualize** - Datenauswertung per Weboberfläche (PHP/mySQL)

Ein anderer [blog](http://blog.bubux.de/) zeigt auch eine PHP / mySQL Implementierung.

[OpenV4J](https://sourceforge.net/projects/openv4j/) - eine in Java geschriebene Software zum Loggen via Optolink. Sourcen unter freier Lizenz, leider keine Entwickleraktivität seit 2 Jahren.

[pyvcontrol](https://github.com/joppi588/pyvcontrol) - Python-Paket zur Viessmann-Steuerung via Optolink

[pyvcontrold-net](https://github.com/tsvsj/pyvcontrold-net) - Python Library um Daten über das Netzwerk via vcontrold abzufragen.