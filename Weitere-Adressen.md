**Datenpunkte**
[Optolink_Datenpunkte_Logger_v4](http://heizmon.homeip.net/Optolink_Datenpunkte_Logger_v4.htm)
Enthaelt viele Erweiterungen (pastellgruen) fuer VScotHO1 (z.B. Vitodens 200 mit Viototronic 200) 
<span style="color: #008000;">Danke an hgy fuer die Starthilfe.</span>
----

**Meine Vorgehensweise**:
Erstmal versuchen, mit der Adresse einen Wert auszulesen, die bei mehreren Modellen gleich ist.
Gibt es keinen Eintrag in der vito.xml, dann erweitern.
Hierzu "setze ich mich" in die Nähe einer ähnlichen Adressen und baue die Section analog auf, aendere dann die gewuenschte Adresse.

Den (Winows)-Deamon killen, damit die xml neu gelesen wird und mittels einer Testdatei die einsprechende Abfrage im vclient testen.

<span style="color: #404040;">*vclient -h 192.168.41.72:3002 -c getSystemTime,^*</span>
<span style="color: #404040;">*getBetriebArt,^*</span>
<span style="color: #404040;">*getBetriebArtM2,^*</span>
<span style="color: #404040;">*getTempWWsoll*</span>
<span style="color: #404040;">*pause*</span>

Hier die gewuenschten Abfragen erweitern, Zeichen ^ schließt in Windows CMD / bat Dateien fuer einen Zeilenumbruch direkt ans Komma an.
----
**Beispiel-Erweiterung**:
[vito_XML-erweiterungen](http://heizmon.homeip.net/vito_XMLerweiterung.htm)
Einige Erweiterungen nuetzlicher Adressen zum Fernsteuern ueber batch.
