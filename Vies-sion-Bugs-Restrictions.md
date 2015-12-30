### _Information (I), Einschränkungen (R), Fehler (B) und Workarounds (W)_ 

**Vies-sion V1.0**

* Exception (R): timing Problem (.net) bei Zugriff auf interne Properties. Program läuft aber normal weiter (W): Exception quittieren ohne das Programm zu beenden!
* Timer (B): <span style="background-color: #f3e53e;">UPDATE</span> Die Timer werden nicht richtig zurückgesetzt, wenn ('Ein' Zeit >= 'Aus' Zeit) (W): Zum Löschen eines Timer-Eintrags (WW, HK, Zirku), beide Werte (Ein und Aus) auf 00:00 setzen 
* Komfortzeit (B): Die bei der Auslieferung eingetragenen Default Zeiten funktionieren nicht (W): Alle Zeiten ändern, anschließend speichern, wieder zurückändern, speichern
* Feiertage (B): Es wird immer der nächst-folgende Feiertag für die Berechnung verwendet (W): kein, next Release.
* Feiertage (I,R): So-, Feiertags Funktion wird NUR gemeinsam mit Komfortzeit angewendet!
* Feiertage (B): Die Default Feiertage werden nicht richtig verarbeitet. (W): Den letzten 'Fixen Feiertag' überschreiben und abspeichern.

Im .Net gibt es Probleme mit den Default Properties von maskierten Feldern (Timing und Defaults). Drei der obigen Fehler sind eine Folge daraus. Derzeit ist der Workaround, die Default Daten zu überschreiben.
