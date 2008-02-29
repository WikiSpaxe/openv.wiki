Die Konfiguration des Daemons erfolgt mit XML-Dateien.
Programmspezifische Konfigurationen sind in der datei **vcontrold.xml** angelegt, kommandospezifische Konfigurationen finden sich in der Datei [vito.xml](vito.xml).
vcontrold.xml inkludiert die Datei vito.xml mittels XInclude.

Die Datei gliedert sich in drei Hauptabschnitte:
**<unix>:** Maschinennahe Konfigurationen
**<units>**: Einheiten zur implizierten Umrechnung, hierauf wird in der vito.xml mit dem **<unit> Tag** des Kommandos verwiesen.
**<protocols>**: Protokoll-spezifische Definition der **protocmd-Kommados** (in vito.xml). Hier werden die verschiedenen Definitionen für die Kommandos getaddr (und später setaddr) definiert).

### **Abschnitt unix:**=== 
```xml

<unix>
     <config>
        <serial>
                <tty>192.168.1.112:3000</tty>
        </serial>
        <net>
                <port>1234</port>
        </net>
        <logging>
                <file>/tmp/vcontrold.log</file>
                <syslog>y</syslog>
                <debug>y</debug>
        </logging>
        <device ID="2098"/>
     </config>
  </unix>


```

===**Abschnitt units:** 
**abbrev:** Abkürzung der unit, auf dieses Abkürzung wird mit dem <unit> Tag in <comand> der vito.xml referenziert.
**calc:** Hier können arithmetische Ausdrücke zur Umrechnung angegeben werden. Zur Zeit sind + - * / ( ) in beliebiger Schachtelung möglich. Als Variablen stehen zur Verfügung:
* B0...B9 -> zurückgelieferte Bytes der Abfrage
* V -> Value unter Berücksichtigung des Types <type>
**type:** Typ der zurückgelieferten Bytes. Zur zeit sind implementiert:
* char -> 1 Byte, intern signed char
* uchar -> 1 Byte, intern unsigned char
* short -> 2 Bytes, intern signed short
* ushort -> 2 Bytes, intern unsigned short
* int -> 4 Bytes, intern signed int
* uint -> 4 Bytes, intern unsigned int
* später: date für 8 byte Datum
* ...
**entity:**
Zusatztext, der hinter dem Ergebnis ausgegeben wird
```xml

<units>
        <unit name='Temperatur'>
           <abbrev>UT</abbrev>
           <calc> V/10 </calc>
           <type>short</type>
           <entity>Grad Celsius</entity>
        </unit>
  </units>


```

Es können beliebige Units definiert werden.
### Abschnitt protocols: 

**macro**: Definition von zu sendenden Befehlen, die unter dem Makro Name in <send> des Kommandos in diesem Abschnitt angegeben werden können.
**commands:** Defintion von Protokoll-Kommandos, die zur direkten Kommunikation mit der Anlage genutzt werden
**send:** Zu sendende Byte-Kommandos. Hier können die Makro Defintionen des Protokolls genutzt werden.
Folgende Kommandos stehen zur Verfügung:
* SEND <BYTES in Hex>
* WAIT <BYTES in Hex>
* RECV <Anzahl Bytes> <optional Unit aus <unit><abbrev>>
* PAUSE <ms>>
Als Variablen aus dem command Abschnitt der vito.xml stehen zur Verfügung:
* $addr -> vito.xml-><command><addr>
* $len ->vito.xml-><command><len>
* $unit >vito.xml-><command><unit>
```xml

<protocols>
      <protocol name='KW2'>
          <macros>
                <macro name='SYNC'>
                    <command>SEND 04;WAIT 05</command>
                </macro>
                <macro name='GETADDR'>
                    <command>SEND 01 F7</command>
                </macro>
          </macros>
          <commands>
                <command name="getaddr">
                     <send>SYNC;GETADDR $addr $len;RECV $len $unit</send>
                </command>
          </commands>
      </protocol>
</protocols>

```

