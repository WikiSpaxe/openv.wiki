## **Linux Software** 

Motivation war die Nutzung einer embedded Lösung wie den [NSLU2](http://www.nslu2-linux.org/) für die Kommunikation und Sammlung von Messwerten.
In Rahmen dieses Projektes sind zur Zeit zwei C-Programme enstanden, die sich auf jedem beliebigen Linux kompilieren lassen sollten.
**Daemon**: [vcontrold](vcontrold)
**Client:** [vclient](vclient)

Die Kommunikation erfolgt über eine Programm-unabhängige [XML Konfiguration](vito.xml), die in Zukunft auch von anderen Lösungen genutzt werden soll und so eine einmalige Pflege der Befehle ermöglicht.

Das Projekt steht noch ganz am Anfang. Die Kommunikation mit der Anlage funktioniert nun fehlerfrei und das Definitionsformat der XML-Datei ist festgelegt worden.


**VIESSualize** - Datenauswertung per Weboberfläche (PHP/mySQL)
