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

<span style="color: #404040;">*vclient -h*</span><span style="color: #c0c0c0;"> *127.0.0.1*</span><span style="color: #404040;">*<span style="color: #c0c0c0;">:3002</span> -c getSystemTime,^*</span>
<span style="color: #404040;">*getBetriebArt,^*</span>
<span style="color: #404040;">*getBetriebArtM2,^*</span>
<span style="color: #404040;">*getTempWWsoll*</span>
<span style="color: #404040;">*pause*</span>

Hier die gewuenschten Abfragen erweitern, Zeichen ^ schließt in Windows CMD / bat Dateien fuer einen Zeilenumbruch direkt ans Komma an.
----
**Beispiel-Erweiterung**:
[vito_XML-erweiterungen](http://heizmon.homeip.net/vito_XMLerweiterung.htm)
Einige Erweiterungen nuetzlicher Adressen zum Fernsteuern ueber batch.

Anmerkung zu Adresse 6300:
Den get Befehl fuer WWSoll muss man zeitverzoegert ausfuehren. Es funktioniert mit dem Setzen, den Erfolg sieht man erst nach ca. einer Minute.

*<command name='getTempWWsoll' protocmd='setaddr'>*
*<addr>6300</addr>*
*<len>1</len>*
*<unit>UT1</unit>*
*<description>Ermittle die Warmwassersolltemperatur in Grad C</description>*
*<device ID="2053"/>*
*</command>*
*<command name='setTempWWsoll' protocmd='setaddr'>*
*<addr>6300</addr>*
*<len>1</len>*
*<unit>UT1</unit>*
*<description>Setze die Warmwassersolltemperatur in Grad C</description>*
*<device ID="2053"/>*
*</command>*

<span style="color: #404040;"> </span>
vclient -h <span style="color: #c0c0c0;">127.0.0.1:3002</span> -c 'detail setTempWWsoll,debug on,setTempWWsoll 52.0'
vclient -h <span style="color: #c0c0c0;">127.0.0.1:3002</span> -c 'detail setTempKOffset,debug on,setTempKOffset 12.0'
<span style="color: #404040;"> </span>
