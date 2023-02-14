## Datenpunkte

### Vitosoft 300
Die Software [Vitosoft 300 (Demo)](https://connectivity.viessmann.com/content/dam/vi-micro/CONNECTIVITY/Vitosoft/Vitosoft300SID1_Setup.exe/_jcr_content/renditions/original.media_file.download_attachment.file/Vitosoft300SID1_Setup.exe) enthält eine sehr vollständige Liste an Datenpunkten. Dazu muss die Software nicht installiert werden; Das Installationsprogramm kann mit einem Entpacker wie z.B. [7-Zip](https://de.wikipedia.org/wiki/7z) geöffnet werden.

Aus lizenzrechtlichen Gründen kann der Inhalt hier nicht verlinkt werden. Die Daten sind so zu extrahieren:
1. `Vitosoft300SID1_Setup.exe` mit 7-Zip öffnen.
2. Im geöffneten Archiv nach einem Verzeichnis suchen, das etliche XML-Dateien enthält. Aktuell ist dies `data\OFFLINE\3C8BB38F\67C8D997`.
3. Die Dateien `ecnDataPointType.xml` und `ecnEventType.xml` extrahieren.
4. Den konkreten Anlagentypen in `ecnDataPointType.xml` finden.
5. Im Knoten `<EventTypeList>` befindet sich eine lange, mit Semikolon getrennte Liste.<br>
   Diese per Copy & Paste in eine neue Textdatei übertragen.
6. In der Textdatei jedes Semikolon durch einen Zeilenvorschub ersetzen.

Fertig ist die Liste der passenden Adressen!

Die Zugehörigen Kommunikationsdetails befinden sich in `ecnEventType.xml`.<br>
Einige Datenpunkte sind nur über "Physical_READ" erreichbar. Auch das ist mit vcontrold möglich, s.u.

### Optolink Datenpunkte Logger
[Optolink_Datenpunkte_Logger_v4](http://heizmon.homeip.net/Optolink_Datenpunkte_Logger_v4.htm)
Enthaelt viele Erweiterungen (pastellgruen) fuer VScotHO1 (z.B. Vitodens 200 mit Viototronic 200)
[Link kaputt? Hat hier jemand ein Update? --quadrilateral]
<span style="color: #008000;">Danke an hgy fuer die Starthilfe.</span>

### Vitogate
<span style="color: #008000;">Also take a look at </span>
http://www.viessmann.de/de/software/vitogate-200-eib-info/vitogate-200-eib_en.html
This is the official Viessmann documentation on addresses in almost all of their boilers.

## Meine Vorgehensweise:
Erstmal versuchen, mit der Adresse einen Wert auszulesen, die bei mehreren Modellen gleich ist.
Gibt es keinen Eintrag in der vito.xml, dann erweitern.
Hierzu "setze ich mich" in die Nähe einer ähnlichen Adressen und baue die Section analog auf, aendere dann die gewuenschte Adresse.

Den (Windows)-Deamon killen, damit die xml neu gelesen wird und mittels einer Testdatei die einsprechende Abfrage im vclient testen.

```
vclient -h 127.0.0.1:3002 -c getSystemTime,^
getBetriebArt,^
getBetriebArtM2,^
getTempWWsoll
pause
```
Hier die gewuenschten Abfragen erweitern, Zeichen `^` schließt in Windows CMD / bat Dateien fuer einen Zeilenumbruch direkt ans Komma an.

Für Linux/Unix shell:<br>
`vclient -h 127.0.0.1:3002 -c "getSystemTime,getBetriebArt,getBetriebArtM2,getTempWWsoll"`

## Beispiel-Erweiterung:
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


<span style="color: #0000ff;">*vclient -h 127.0.0.1:3002 -c 'detail setTempWWsoll,debug on,setTempWWsoll 60.0'*</span>
<span style="color: #0000ff;">*vclient -h 127.0.0.1:3002 -c 'detail setTempKOffset,debug on,setTempKOffset 12.0'*</span>
<span style="color: #0000ff;">*pause*</span>
<span style="color: #0000ff;">*vclient -h 127.0.0.1:3002 -c 'detail getTempWWsoll'*</span>
<span style="color: #0000ff;">*vclient -h 127.0.0.1:3002-c 'detail getTempKOffset'*</span>

----
Anbei die Adressliste meiner Anlage aus dem Abnahmeprotokoll mit Werten. VT200 W01C ID: 204D Wärmepumpensteuerung.
Vielleicht findet Ihr ja ein paar Werte, die man gebrauchen kann.


[Adressen VT200 W01C Wärmepumpe.txt](files/Adressen-VT200-W01C-Wärmepumpe.txt)

## vcontrold Units für Physical_READ

### 1. Protokolleinträge in `vcontrold.xml` hinzufügen, z.B.:
```xml
		<protocol name='P300'>
			<pid>41</pid>
			<macros>
				<macro name='GETADDR'>
					<command>SEND 00 01</command>
				</macro>
<!-- Neu: -->
				<macro name='GETADDR_PHYS'>
					<command>SEND 00 03</command>
				</macro>
<!-- -->
				<macro name='SETADDR'>
					<command>SEND 00 02</command>
				</macro>
			</macros>
			<commands>
				<command name="getaddr">
					<send>GETADDR $addr $hexlen;RECV $len $unit</send>
				</command>
<!-- Neu: -->
				<command name="getaddr_phys">
					<send>GETADDR_PHYS $addr $hexlen;RECV $len $unit</send>
				</command>
<!-- -->
				<command name="setaddr">
					<send>SETADDR $addr $hexlen;SEND BYTES $unit;RECV 1 SR</send>
				</command>
			</commands>
		</protocol>
```
### 2. `protocmd` in `vito.xml` verwenden
```xml
		<command name='SomeDataPoint' protocmd='getaddr_phys'>
			<addr>003A</addr>
			<len>1</len>
			<unit>SOMEUNIT</unit>
			<description>GWG_HKB_Schaltuhr</description>
		</command>
```
