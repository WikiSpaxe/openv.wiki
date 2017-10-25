### _Information (I), Einschränkungen (R), Fehler (B) und Workarounds (W)_ 

**Vies-sion V1.2**

* Dateien (B): Unter 'Extras - Options - Dateien' wird als Data path 0800 eingetragen. Das führt im Betrieb zu unvorhersehbaren Anzeigen. 
> (**W**): Data path auf C:\Users\Public\Documents\ umstellen und abspeichern
* Parameter (R): Unter 'Extras - Options - Parameter - Temperatur-Parameter' ist bei Komfortabsenkung '1' eingetragen. In manchen Fällen funktioniert diese Einstellung nicht. 
> (**W**): Den Wert auf mindestens 2 erhöhen.
* Anlage (B): Unter 'Extras - Options - Anlage - Installation+Brennstoff' wird eine andere Heizart als 'Fußbodenheizung' nicht permanent gespeichert. Kein (W) vorhanden
* Steuerung (I): Die Anzeige in 'Brenner Limit' ist für 2 Stellen ausgelegt, der Wert 100 wird nicht komplett angezeigt. Die Funktion ist nicht beeinträchtigt.

**Gelöst**:
* Help (I): .chm files werden aus 'Sicherheitsgründen' unter IE10 und/oder Win10 nicht angezeigt.
> (**I**): Microsoft hat die .chm mit Release 1511 wieder freigegeben. Funktioniert wie erwartet
* Anlagewerte ändern (B): Die Anlagezeit wird auch bei nicht aktivierter Steuerung gesetzt
> (**I**): Anlagezeit wird nur bei aktivierter Steuerung mit dem PC synchronisiert

Visual Studio 2010 produziert beim 'Auto coding' Fehler. Der Umstieg auf die neueste Version ist geplant. Es sind anschließend intensive Tests aller Funktionen erforderlich. Da im Moment keine Heizperiode ist, wird es bis zur kompletten Freigabe nur speziell gekennzeichnete Beta Releases geben. Der Unterschied zu normalen Releases ist die Einschränkung, dass der Programmteil, der für die Heizung (Steuerung) zuständig ist, nur durch meine Modultests aber nicht durch einen vollständigen Betriebstest laufen wird.

**Vies-sion V1.1**

* Help (I): .chm files werden aus 'Sicherheitsgründen' unter IE10 und/oder Win10 nicht angezeigt. 
> (**W**): Das .chm File unter Win 7 öffnen oder das .pdf verwenden.
* Anlagewerte ändern (B): Die Anlagezeit wird auch bei nicht aktivierter Steuerung gesetzt
> 
**Gelöst**::
* Feiertage (B): Es wird immer der nächst-folgende Feiertag für die Berechnung verwendet
> (**I**): Bis zum Ablauf der letzten Komfortzeit wird der aktuelle (Feier)Tag für die Berechnung verwendet
* Timer (B): UPDATE Die Timer werden nicht richtig zurückgesetzt, wenn ('Ein' Zeit >= 'Aus' Zeit)
> (**I**): Timer werden richtig zurück gesetzt

**Vies-sion V1.0**

* Exception (R): timing Problem (.net) bei Zugriff auf interne Properties. Program läuft aber normal weiter 
> (**W**): Exception quittieren ohne das Programm zu beenden!
* Timer (B): <span style="background-color: #f3e53e;">UPDATE</span> Die Timer werden nicht richtig zurückgesetzt, wenn ('Ein' Zeit >= 'Aus' Zeit) 
> (**W**): Zum Löschen eines Timer-Eintrags (WW, HK, Zirku), beide Werte (Ein und Aus) auf 00:00 setzen
* Komfortzeit (B): Die bei der Auslieferung eingetragenen Default Zeiten funktionieren nicht
> (**W**): Alle Zeiten ändern, anschließend speichern, wieder zurückändern, speichern
* Feiertage (B): Es wird immer der nächst-folgende Feiertag für die Berechnung verwendet 
> (**W**): kein, next Release.
* Feiertage (I,R): So-, Feiertags Funktion wird NUR gemeinsam mit Komfortzeit angewendet!
* Feiertage (B): Die Default Feiertage werden nicht richtig verarbeitet. 
> (**W**): Den letzten 'Fixen Feiertag' überschreiben und abspeichern.

Im .Net gibt es Probleme mit den Default Properties von maskierten Feldern (Timing und Defaults). Drei der obigen Fehler sind eine Folge daraus. Derzeit ist der Workaround, die Default Daten zu überschreiben.
