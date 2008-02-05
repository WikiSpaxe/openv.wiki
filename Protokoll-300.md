Protokollbeschreibung 300

Diese Protokoll wird von den neueren Vitotronic Steuerungen unterstützt.
Gegenüber dem KW Protokoll bietet es einige Vorteile:
* Anfragen können zu jeder Zeit an die Anlage gesendet werden, keine Warten auf 0x05, damit können auch mehrere Abfragen in kurzer Zeit gesendet werden.
* Weitgehend fehlerfreie Übetragung dank CRC checksum.

Soweit bekannt, sind alle Steurungen die das Protokoll 300 unterstützen abwärtskompatibel zum [KW Protokoll](Protokoll-KW) und können auch über diese Protokoll angesprochen werden.
<span style="color: black">
</span>
<span style="color: black">**Serielle Schnittstelle (Optolink):**
</span>
<span style="color: black"> 4800 8 E 2, ohne Handshake Protokoll </span>
**<span style="color: black">Initialisierung der Kommunikation </span>**<span style="color: black">(alle Werte in Hex) </span>
<span style="color: black"> Vitotronic sendet periodisch 0x05
</span>
<span style="color: black"> Darauf sofort Antwort geben mit 0x16 0x00 0x00 </span>
<span style="color: black"> Vitotronic antwortet mit 0x06 </span>
<span style="color: black"> Das periodische Senden von 0x05 hört damit auf </span>
<span style="color: black"> Fazit: solange 0x16 0x00 0x00 senden, bis Steuerung mit 0x06 antwortet. </span>
**<span style="color: black">Beenden der Kommunikation</span>**
<span style="color: black"> Durch Senden von 0x04 wird Vitotonic wieder zurückgesetzt und sendet periodisch 0x05.</span>
<span style="color: black"> Es empfiehlt sich beim Start einer Anwendung zunächst ein 0x04 zu senden um eine definierten Anfangszustand zu erhalten.</span>
**<span style="color: black">Antworten von Vitotronic </span>**
<span style="color: black"> 0x15 Error </span>
<span style="color: black"> 0x05 not init </span>
<span style="color: black"> 0x06 init ok (Antwort auf 0x16 0x00 0x00) </span>
**<span style="color: black">
Telegrammdetails: </span>**
<span style="font-size: 11pt; font-family: Courier; color: black"> 41 Telegramm-Start-Byte </span>
<span style="font-size: 11pt; font-family: Courier; color: rgb(127, 0, 127)"> 05 Länge der Nutzdaten </span>
<span style="font-size: 11pt; font-family: Courier; color: black"> 00 00 = Anfrage, 01 = Antwort, 03 = Fehler </span>
<span style="font-size: 11pt; font-family: Courier; color: blue"> 01 01 = ReadData, 02 = WriteData, 07 = Function Call </span>
<span style="font-size: 11pt; font-family: Courier; color: blue"> XX XX 2 byte Adresse der Daten oder Prozedur </span>
<span style="font-size: 11pt; font-family: Courier; color: blue"> XX Anzahl der Bytes, die in der Antwort erwartet werden </span>
<span style="font-size: 11pt; font-family: Courier; color: black"> XX Prüfsumme = Summe der Werte ab dem 2 Byte (ohne 41) </span>
**<span style="color: black">
Beispiel Aussentemperatur abfragen (Vitotronic 333) </span>**
<span style="color: black"> Senden </span><span style="font-size: 11pt; font-family: Courier; color: black">41 </span><span style="font-size: 11pt; font-family: Courier; color: rgb(127, 0, 127)">05 </span><span style="font-size: 11pt; font-family: Courier; color: black">00 </span><span style="font-size: 11pt; font-family: Courier; color: blue">01 55 25 02 </span><span style="font-size: 11pt; font-family: Courier; color: black">82 </span>
<span style="color: black"> Empfangen </span><span style="font-size: 11pt; font-family: Courier; color: black">06 41 </span><span style="font-size: 11pt; font-family: Courier; color: rgb(127, 0, 127)">07 </span><span style="font-size: 11pt; font-family: Courier; color: black">01 </span><span style="font-size: 11pt; font-family: Courier; color: red">01 55 25 02 </span>**<span style="font-size: 11pt; font-family: Courier; color: black">07 01 </span>**<span style="font-size: 11pt; font-family: Courier; color: black">8D  </span>
<span style="font-size: 11pt; font-family: Courier; color: black"> Antwort: </span><span style="color: black">0x0107 = 263 = 26.3° </span>
<span style="color: black"> </span>
<span style="color: black">Die Liste der Adressen für die verschiedenen Steuerungen findet ihr hier.</span><span style="color: black"> </span>
<span style="color: black">
</span>
<span style="color: black">**Beispiel Geräte Kennung abfragen** </span>
<span style="color: black"> Senden </span><span style="font-size: 11pt; font-family: Courier; color: black">41 05 00 </span><span style="font-size: 11pt; font-family: Courier; color: blue">01 00 F8 02 </span><span style="font-size: 11pt; font-family: Courier; color: black">00 </span>
<span style="color: black"> Empfangen </span><span style="font-size: 11pt; font-family: Courier; color: black">06 41 07 01 01 00 F8 02 **20 B8** DB
</span>
<span style="font-size: 11pt; font-family: Courier; color: black"> 0x20B8 = V333MW1</span>
<span style="color: black">
</span>
<span style="color: black">Die Liste der Steuerungen findet ihr hier.</span>
<span style="font-size: 11pt; font-family: Courier; color: black"> </span>
<span style="color: black">
</span>
<span style="color: black">**Beispiel Vitodens 333 Betriebsart Schreiben:** </span>
<span style="color: black"> Senden </span><span style="font-size: 11pt; font-family: Courier; color: black">41 06 00 </span><span style="font-size: 11pt; font-family: Courier; color: blue">02 23 23 01 </span>**<span style="font-size: 11pt; font-family: Courier; color: black">XY </span>**<span style="font-size: 11pt; font-family: Courier; color: black">xx  </span>
<span style="color: black"> Empfangen </span><span style="font-size: 11pt; font-family: Courier; color: black">06 41 06 01 02 23 23 01 **XY** xx XY: </span>
<span style="font-size: 11pt; font-family: Courier; color: black"> 0 = Abschalten </span>
<span style="font-size: 11pt; font-family: Courier; color: black"> 1 = nur WW </span>
<span style="font-size: 11pt; font-family: Courier; color: black"> 2 = Heizen mit WW </span>
<span style="font-size: 11pt; font-family: Courier; color: black"> 3 = immer Reduziert </span>
<span style="font-size: 11pt; font-family: Courier; color: black"> 4 = immer Normal </span>
<span style="color: black"> </span>
